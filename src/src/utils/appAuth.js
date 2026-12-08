// What a component that provides window.FotonicAuth may take over, all of it optional. Without it (the default,
// the WordPress dashboard) every function here answers as if it did not exist.

/** Resolves when the app may start. */
export function whenReady() {
  return Promise.resolve(window.FotonicAuth?.ready)
}

/** Lock the Vault. `scope` is 'device' only from an idle timer; anything else (a click event) means "everywhere". */
export function lockRequest(scope, vaultLock) {
  const wanted = scope === 'device' ? 'device' : undefined
  if (typeof window.FotonicAuth?.lock === 'function') return window.FotonicAuth.lock(wanted)
  return vaultLock(wanted)
}

/**
 * Name of the browser's shared activity record. A provider with its own headers has its own Vault cookie: its tabs
 * and those of the WordPress dashboard must not count, or report, each other's activity.
 */
export function sessionScope(restUrl) {
  return typeof window.FotonicAuth?.headers === 'function' ? 'app:' + restUrl : restUrl
}

/** True while nothing but an unlock made by hand may open the app again. */
export function isHeldLocked() {
  return window.FotonicAuth?.holdLocked?.() === true
}

/** Whether the app may open: `byHand` true for an unlock the person just made, which always passes. */
export function mayReopen(byHand) {
  return byHand === true || !isHeldLocked()
}

/** Run once the screen has locked: `clear` (may be null) first, then the provider is told. */
export async function afterLock(clear) {
  try {
    if (clear) await clear()
  } finally {
    window.FotonicAuth?.onLocked?.()
  }
}

/** Entries of the provider for the sidebar and the lock screen: `{ id, label, onSelect }`. */
export function extraActions() {
  const list = window.FotonicAuth?.actions
  if (!Array.isArray(list)) return []
  return list.filter((a) => a?.id && a.label && typeof a.onSelect === 'function')
}

export const canRecoverVault = () => window.FotonicApp?.features?.vaultRecovery !== false

export const canRestore = () => window.FotonicApp?.features?.restore !== false

/** Address of the plugin in the WordPress dashboard, given only where the interface runs outside of it. */
export function dashboardUrl(route = '') {
  const url = window.FotonicApp?.dashboardUrl
  return url ? url + (route && `#/${route}`) : ''
}

/** Where the plugins are updated, for an interface that runs outside of the dashboard: empty inside it. */
export const siteUpdatesUrl = () => (dashboardUrl() && window.FotonicApp.updates?.url) || ''
