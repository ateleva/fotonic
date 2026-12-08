import { createContext, useCallback, useContext, useEffect, useRef, useState } from 'react'
import { useQueryClient } from '@tanstack/react-query'
import { fetchVaultStatus, vaultUnlock, vaultLock, vaultTouch } from '../api/vault'
import { noteUnlockedHere } from '../features/vault/vaultSession'
import { isEnabled, clearCachedData, lockReason, hungReason, showLockedStatus, createEndSession } from '../utils/appPrivacy'
import { lockRequest, mayReopen, afterLock, sessionScope } from '../utils/appAuth'
import { markStatusLocked } from '../utils/lockedStatus'
import { createIdleSession, IDLE_CHECK_MS } from '../utils/idleSession'
import IdleWarning from '../features/vault/IdleWarning'

// A real default (not null) so any render that happens outside VaultProvider,
// or in the brief window before it commits, degrades to "vault appears
// locked, actions are safe no-ops" instead of throwing on destructure. Seen
// in practice as an intermittent crash on Settings (both a bare
// `Cannot destructure property 'idleWarning' of null` and, once, a
// downstream React DOM reconciliation error) that a fresh page load can hit
// during the error-boundary recovery cycle. Shape must match VaultProvider's
// real `value` below.
const VAULT_CONTEXT_DEFAULT = {
  isUnlocked: false,
  idleWarning: false,
  unlock: async () => ({ error: 'no_provider', message: 'Vault is not available yet.' }),
  silentReopen: async () => false,
  lock: async () => {},
  markUnlocked: () => {},
  resetIdle: () => {},
}

const VaultContext = createContext(VAULT_CONTEXT_DEFAULT)

const ACTIVITY_EVENTS = ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'wheel'] // wheel: the app scrolls inside a pane, and `scroll` does not bubble

export function VaultProvider({ children }) {
  const [isUnlocked, setIsUnlocked] = useState(false)
  const queryClient = useQueryClient()
  const [idleWarning, setIdleWarning] = useState(false)

  const [session] = useState(() => createIdleSession({
    // Reading window.localStorage itself throws when storage is blocked.
    storage: { getItem: (k) => window.localStorage.getItem(k), setItem: (k, v) => window.localStorage.setItem(k, v) },
    scope: sessionScope(window.FotonicApp?.restUrl ?? ''),
  }))
  const timerRef   = useRef(null) // Set only while this tab holds an unlocked session.
  const touchRef   = useRef(null) // The report on its way to the server.
  const lockingRef = useRef(0)

  // ---------------------------------------------------------------------------
  // Idle timer helpers
  // ---------------------------------------------------------------------------

  const stopIdleTimer = useCallback(() => {
    if (timerRef.current) {
      clearInterval(timerRef.current)
      timerRef.current = null
    }
  }, [])

  const lockRef = useRef(null)
  const lockSeqRef = useRef(0) // Moves when a lock starts and ends: a status asked before it is out of date.

  // The server says the session is over: show the lock screen, without clearing a cookie another tab may have just set.
  const showLocked = useCallback(async () => {
    lockSeqRef.current += 1
    stopIdleTimer()
    await markStatusLocked(queryClient)
    setIsUnlocked(false)
    setIdleWarning(false)
  }, [stopIdleTimer, queryClient])

  // Tell the server about recent activity, when a report is due. `force` is the warning's button: it cannot wait.
  const sendTouch = useCallback(async (force = false) => {
    if (touchRef.current) {
      if (!force) return
      await touchRef.current
    }
    if (lockingRef.current || !timerRef.current) return
    const idle = session.claimTouch(force)
    if (idle === null) return
    const seq = lockSeqRef.current
    touchRef.current = vaultTouch(Math.floor(idle / 1000))
      .catch((err) => {
        if (seq !== lockSeqRef.current) return undefined
        if (err?.status === 423) return showLocked()
        session.releaseTouch() // Network trouble: try again at the next check.
        return undefined
      })
      .finally(() => { touchRef.current = null })
    await touchRef.current
  }, [session, showLocked])

  const tick = useCallback(() => {
    if (!timerRef.current) return
    const state = session.state()
    if (state === 'expired') {
      lockRef.current?.('device')
      return
    }
    setIdleWarning(state === 'warn')
    sendTouch()
  }, [session, sendTouch])

  const startIdleTimer = useCallback(() => {
    stopIdleTimer()
    session.start()
    timerRef.current = setInterval(tick, IDLE_CHECK_MS)
    sendTouch()
  }, [session, stopIdleTimer, tick, sendTouch])

  // ---------------------------------------------------------------------------
  // Activity listeners
  // ---------------------------------------------------------------------------

  const noteActivity = useCallback(() => {
    if (!timerRef.current) return
    const state = session.passive()
    if (state === 'expired') lockRef.current?.('device')
    else if (state === 'warn') setIdleWarning(true)
  }, [session])

  useEffect(() => {
    if (!isUnlocked) return undefined
    ACTIVITY_EVENTS.forEach((ev) => window.addEventListener(ev, noteActivity, { passive: true }))
    // Back from sleep or from another tab, or another tab wrote the shared activity: judge at once.
    window.addEventListener('focus', tick)
    window.addEventListener('storage', tick)
    document.addEventListener('visibilitychange', tick)

    // What is typed inside a rich text editor stays in its own frame and never reaches the window.
    const mce = window.tinymce
    const EDITOR_EVENTS = 'keydown mousedown mousemove touchstart'
    const watch = (editor) => editor?.on(EDITOR_EVENTS, noteActivity)
    const onAdd = (e) => watch(e.editor)
    const editors = () => Array.from(mce?.editors ?? [])
    editors().forEach(watch)
    mce?.on?.('AddEditor', onAdd)

    return () => {
      ACTIVITY_EVENTS.forEach((ev) => window.removeEventListener(ev, noteActivity))
      window.removeEventListener('focus', tick)
      window.removeEventListener('storage', tick)
      document.removeEventListener('visibilitychange', tick)
      mce?.off?.('AddEditor', onAdd)
      editors().forEach((editor) => editor.off(EDITOR_EVENTS, noteActivity))
    }
  }, [isUnlocked, noteActivity, tick])

  const lockScreen = useCallback(() => {
    lockSeqRef.current += 1
    stopIdleTimer()
    setIsUnlocked(false)
    setIdleWarning(false)
  }, [stopIdleTimer])

  // ---------------------------------------------------------------------------
  // Customer data out of memory, only when asked for (utils/appPrivacy).
  // ---------------------------------------------------------------------------

  // Whatever locked the screen: an effect runs once the pages are gone, so nothing asks for the data again.
  const wasUnlockedRef = useRef(false)
  useEffect(() => {
    if (wasUnlockedRef.current && !isUnlocked) afterLock(isEnabled() ? () => clearCachedData(queryClient) : null)
    wasUnlockedRef.current = isUnlocked
  }, [isUnlocked, queryClient])

  useEffect(() => {
    const end = createEndSession(queryClient, lockScreen)
    const endSession = (reason) => {
      if (isEnabled()) lockSeqRef.current += 1 // Before the first await: a late status must not undo this.
      return end(reason)
    }
    // For an add-on whose request just locked the Vault on the site: the lock screen at once, in the dashboard too.
    const showLocked = async () => {
      lockSeqRef.current += 1
      await showLockedStatus(queryClient)
      lockScreen()
    }
    window.FotonicShared = { ...window.FotonicShared, endSession, showLocked }
  }, [queryClient, lockScreen])

  // ---------------------------------------------------------------------------
  // lock
  // ---------------------------------------------------------------------------

  // `scope` is 'device' only from the idle timer; a click handler passes an event, which means "everywhere".
  const lock = useCallback(async (scope) => {
    if (scope === 'device' && lockingRef.current) return
    lockingRef.current += 1
    lockSeqRef.current += 1
    stopIdleTimer()
    try {
      // A report still on its way would answer with a fresh cookie after the lock and open the Vault again.
      await touchRef.current
      try { await lockRequest(scope, vaultLock) } catch { /* ignore network errors on lock */ }
      await markStatusLocked(queryClient)
      lockSeqRef.current += 1
      setIsUnlocked(false)
      setIdleWarning(false)
      queryClient.invalidateQueries({ queryKey: ['vault-status'] })
    } finally {
      lockingRef.current -= 1
    }
  }, [stopIdleTimer, queryClient])

  // eslint-disable-next-line react-hooks/refs
  lockRef.current = lock

  // ---------------------------------------------------------------------------
  // unlock(password, otp)
  // Calls POST vault/unlock; returns {ok:true} on success or {error:string}.
  // ---------------------------------------------------------------------------

  const unlock = useCallback(async (password, otp) => {
    try {
      await vaultUnlock({ password, otp })
      noteUnlockedHere()
      setIsUnlocked(true)
      setIdleWarning(false)
      startIdleTimer()
      return { ok: true }
    } catch (err) {
      return { error: 'invalid_credentials', message: err.message }
    }
  }, [startIdleTimer])

  // ---------------------------------------------------------------------------
  // silentReopen() — check server status after page refresh
  // ---------------------------------------------------------------------------

  const silentReopen = useCallback(async () => {
    const seq = lockSeqRef.current
    try {
      const data = await fetchVaultStatus()
      if (seq === lockSeqRef.current && data?.unlocked === true && mayReopen()) {
        noteUnlockedHere()
        setIsUnlocked(true)
        setIdleWarning(false)
        startIdleTimer()
        return true
      }
      return false
    } catch {
      return false
    }
  }, [startIdleTimer])

  // ---------------------------------------------------------------------------
  // markUnlocked() — sync isUnlocked when server reports vault open
  // ---------------------------------------------------------------------------

  // `byHand`: the person has just unlocked.
  const markUnlocked = useCallback((byHand) => {
    if (!mayReopen(byHand)) return
    noteUnlockedHere()
    setIsUnlocked(true)
    startIdleTimer()
  }, [startIdleTimer])

  // ---------------------------------------------------------------------------
  // resetIdle
  // ---------------------------------------------------------------------------

  // A step of a long job (restore, encryption): it counts as activity even with nobody at the computer.
  const resetIdle = useCallback(() => {
    if (!timerRef.current) return
    if (!session.keep()) {
      lockRef.current?.('device')
      return
    }
    setIdleWarning(false)
  }, [session])

  const keepUnlocked = useCallback(() => {
    resetIdle()
    sendTouch(true)
  }, [resetIdle, sendTouch])

  // ---------------------------------------------------------------------------
  // Locked from elsewhere: another tab, browser or device pressed Lock (or the Vault epoch changed:
  // password change, recovery, reset). Most reads do not fail when the Vault is locked, they just
  // return empty personal details, so the SPA asks the server every 30 seconds and when the tab
  // gets the focus back, and shows the lock screen as soon as the server says locked.
  // ---------------------------------------------------------------------------

  useEffect(() => {
    if (!isUnlocked) return undefined
    let busy = false
    let startedAt = 0
    let gone = false
    let lastAnswerAt = Date.now()
    // Session over, or the site silent for too long: only when asked for, otherwise lockReason is always null.
    const lockOut = async (reason) => {
      if (!reason || gone) return
      gone = true
      lockSeqRef.current += 1 // A status already on its way is out of date from here on.
      await showLockedStatus(queryClient)
      lockScreen()
      if (reason === 'session') window.FotonicAuth?.onSessionLost?.()
    }
    const check = async () => {
      // A request that never ends is a silent site too.
      if (busy) return lockOut(hungReason(startedAt, lastAnswerAt, Date.now()))
      busy = true
      startedAt = Date.now()
      const seq = lockSeqRef.current
      try {
        const data = await fetchVaultStatus()
        // An answer that arrives after the screen locked must not put "unlocked" back.
        if (seq !== lockSeqRef.current || (gone && isEnabled())) return
        lastAnswerAt = Date.now()
        // Fresh server truth goes into the status query too: VaultGate re-opens the gate from that
        // cache (markUnlocked) and would undo the lock below with a stale "unlocked".
        queryClient.setQueryData(['vault-status'], data)
        if (data?.setup === true && data?.unlocked === false) {
          stopIdleTimer()
          setIsUnlocked(false)
          setIdleWarning(false)
        }
      } catch (err) {
        /* network error: keep the screen as it is, unless there is a reason to lock */
        const reason = lockReason(err, lastAnswerAt, Date.now())
        if (err?.status) lastAnswerAt = Date.now()
        await lockOut(reason)
      } finally {
        busy = false
      }
    }
    const onVisible = () => { if (document.visibilityState === 'visible') check() }
    const timer = setInterval(check, 30 * 1000)
    window.addEventListener('focus', check)
    document.addEventListener('visibilitychange', onVisible)
    return () => {
      gone = true
      clearInterval(timer)
      window.removeEventListener('focus', check)
      document.removeEventListener('visibilitychange', onVisible)
    }
  }, [isUnlocked, stopIdleTimer, lockScreen, queryClient])

  // ---------------------------------------------------------------------------
  // Cleanup on unmount
  // ---------------------------------------------------------------------------

  useEffect(() => {
    return () => { stopIdleTimer() }
  }, [stopIdleTimer])

  // ---------------------------------------------------------------------------
  // Context value
  // ---------------------------------------------------------------------------

  const value = {
    isUnlocked,
    idleWarning,
    unlock,
    silentReopen,
    lock,
    markUnlocked,
    resetIdle,
  }

  return (
    <VaultContext.Provider value={value}>
      {children}
      {isUnlocked && idleWarning && <IdleWarning onKeep={keepUnlocked} onLock={lock} />}
    </VaultContext.Provider>
  )
}

// eslint-disable-next-line react-refresh/only-export-components
export const useVault = () => useContext(VaultContext)
