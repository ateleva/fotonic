import { useEffect, useRef, useState } from 'react'
import { useQuery, useQueryClient } from '@tanstack/react-query'
import { RouterProvider } from 'react-router-dom'
import { Smartphone } from 'lucide-react'
import { useVault } from '../../context/VaultContext'
import { fetchVaultStatus, vaultTotpPending, vaultTotpConfirm } from '../../api/vault'
import Spinner from '../../components/Spinner'
import Button from '../../components/Button'
import VaultLock from './VaultLock'
import RecoveryKitWizard from './RecoveryKitWizard'
import VaultChoiceScreen from './VaultChoiceScreen'
import EncryptExistingScreen from './EncryptExistingScreen'
import EncryptPausedBar from './EncryptPausedBar'
import FingerprintInvite from './FingerprintInvite'
import { showChoice, encryptView, readDismissed, writeDismissed } from '../../utils/vaultFlow'
import TotpEnroll from './TotpEnroll'
import { __ } from '../../utils/i18n'
import GateScreen, { GateCard } from '../../components/GateScreen'
import { isHeldLocked } from '../../utils/appAuth'

// ---------------------------------------------------------------------------
// PendingTotpScreen - shown after a recovery until the new authenticator is
// confirmed. The pending secret is (re)staged once on mount.
// ---------------------------------------------------------------------------

export function PendingTotpScreen() {
  const queryClient = useQueryClient()
  const [qrUri, setQrUri] = useState(null)
  const [error, setError] = useState(null)
  const [attempt, setAttempt] = useState(0)
  const startedRef = useRef(-1)

  useEffect(() => {
    if (startedRef.current === attempt) return
    startedRef.current = attempt
    vaultTotpPending()
      .then((data) => setQrUri(data.qr_uri))
      .catch((err) => setError(err.message || __('Could not prepare the new authenticator. Please try again.', 'eleva-crm-for-photographers')))
  }, [attempt])

  async function handleConfirm(otp) {
    try {
      await vaultTotpConfirm({ otp })
    } catch (err) {
      return { error: err.message || __('Invalid code. Check your authenticator app.', 'eleva-crm-for-photographers') }
    }
    await queryClient.invalidateQueries({ queryKey: ['vault-status'] })
    return {}
  }

  return (
    <GateScreen>
      <GateCard
        size="md"
        icon={Smartphone}
        title={__('Set up your new authenticator', 'eleva-crm-for-photographers')}
        subtitle={__('Your password was reset. Add the vault to your authenticator app again to finish recovery.', 'eleva-crm-for-photographers')}
        footer={error ? (
          <Button variant="secondary" onClick={() => { setError(null); setAttempt((a) => a + 1) }}>
            {__('Try again', 'eleva-crm-for-photographers')}
          </Button>
        ) : null}
      >
        {error && <p className="text-sm text-red-600">{error}</p>}

        {!error && !qrUri && (
          <div className="flex justify-center py-8"><Spinner size="lg" /></div>
        )}

        {!error && qrUri && (
          <TotpEnroll qrUri={qrUri} onConfirm={handleConfirm} />
        )}
      </GateCard>
    </GateScreen>
  )
}

// ---------------------------------------------------------------------------
// VaultGate
// ---------------------------------------------------------------------------

export default function VaultGate({ router }) {
  const { silentReopen, isUnlocked, markUnlocked } = useVault()
  const [isTryingReopen, setIsTryingReopen] = useState(false)
  const [reopenDone, setReopenDone]         = useState(false)
  // "Cancel and continue later" on a failed encryption hides its screen until the page is reloaded.
  const [encryptDismissed, setEncryptDismissed] = useState(readDismissed)

  // A failure right after a sign in has been seen now and then: three more tries, a little apart, before the screen gives up.
  const { data, isLoading, isError, error, refetch } = useQuery({
    queryKey: ['vault-status'],
    queryFn: fetchVaultStatus,
    refetchOnWindowFocus: true,
    retry: 3,
    retryDelay: (attempt) => Math.min(1000 * 2 ** attempt, 4000),
  })

  // Once we have status and vault is set-up-but-locked, attempt silent reopen
  useEffect(() => {
    if (!data) return
    if (data.setup !== true || data.unlocked !== false) return
    if (reopenDone) return

    let cancelled = false
    // eslint-disable-next-line react-hooks/set-state-in-effect
    setIsTryingReopen(true)
    silentReopen().then(() => {
      // On success silentReopen() flips context isUnlocked → true itself.
      if (cancelled) return
      setReopenDone(true)
      setIsTryingReopen(false)
    })

    return () => { cancelled = true }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [data])

  // Sync VaultContext when the SERVER reports the vault open but context doesn't
  // know. Only fresh server data may open the gate — never stale local state,
  // otherwise an explicit lock would be immediately resurrected.
  useEffect(() => {
    if (data?.unlocked === true && !isUnlocked) markUnlocked()
  }, [data, isUnlocked, markUnlocked])

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-gray-50">
        <Spinner size="lg" />
      </div>
    )
  }

  // A failed background refetch keeps the previous data: only block when there is none,
  // otherwise an open wizard would be torn down and its in-state secrets lost.
  if (isError && !data) {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center gap-3 bg-gray-50">
        <p className="text-sm text-red-600">
          {__('Could not reach the vault. Please reload the page.', 'eleva-crm-for-photographers')}
        </p>
        <Button variant="secondary" onClick={() => refetch()}>
          {__('Try again', 'eleva-crm-for-photographers')}
        </Button>
        {/* What the site answered, so that a report says more than "it did not work". */}
        <p className="text-xs text-gray-400">{error?.code ?? error?.status ?? 'network'}</p>
      </div>
    )
  }

  // No Vault and the person was never asked: the first-run choice. Once answered ("Not now"), or after a
  // reset, the app opens and the Vault can be turned on from Settings.
  if (showChoice(data)) {
    return <VaultChoiceScreen />
  }
  if (data?.setup === false) {
    return <RouterProvider router={router} />
  }

  // Vault set up but locked. Wait for the initial silent-reopen attempt to
  // settle (avoids flashing the lock screen on load), then gate on the
  // reconciled context state — isUnlocked is the single source of truth.
  if (data?.setup === true && !isUnlocked) {
    // Held locked, there is no reopening to wait for.
    if ((isTryingReopen || !reopenDone) && !isHeldLocked()) {
      return (
        <div className="min-h-screen flex items-center justify-center bg-gray-50">
          <Spinner size="lg" />
        </div>
      )
    }
    return <VaultLock />
  }

  // Vault unlocked - context is the single source of truth (silentReopen /
  // markUnlocked / unlock all set isUnlocked from the server status).
  // Every branch returns a stable element type so a focus refetch never
  // resets wizard state.
  if (isUnlocked && data?.totp_pending) return <PendingTotpScreen />

  // Data entered before the Vault (or before a release added protected fields) is encrypted first, then the
  // recovery kit. A paused job leaves the app open under a floating bar.
  const encView = isUnlocked ? encryptView(data, encryptDismissed) : null
  if (encView === 'modal') {
    return (
      <EncryptExistingScreen
        encrypt={data.encrypt}
        onDismiss={() => { writeDismissed(); setEncryptDismissed(true) }}
      />
    )
  }

  return (
    <>
      {isUnlocked && data?.kit_ok === false ? <RecoveryKitWizard /> : <RouterProvider router={router} />}
      {encView === 'bar' && <EncryptPausedBar encrypt={data.encrypt} />}
      {isUnlocked && data?.kit_ok !== false && !encView && <FingerprintInvite />}
    </>
  )
}
