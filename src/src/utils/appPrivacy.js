// Customer data out of memory and off the screen. Asked for by a component that provides
// window.FotonicAuth.clearDataOnLock; without it (the default) nothing here changes anything.
const STATUS_KEY = 'vault-status'
const OFFLINE_MS = 5 * 60 * 1000
const HUNG_MS = 30 * 1000

const isData = (query) => query.queryKey[0] !== STATUS_KEY

export function isEnabled() {
  return window.FotonicAuth?.clearDataOnLock === true
}

export async function clearCachedData(queryClient) {
  // Cancel first: an answer on its way must not fill the cache again.
  await queryClient.cancelQueries({ predicate: isData })
  queryClient.removeQueries({ predicate: isData })
  queryClient.getMutationCache().clear()
}

/** Why the screen has to lock after a failed status check, or null. lastAnswerAt: last time the site answered. */
export function lockReason(error, lastAnswerAt, now) {
  if (!isEnabled()) return null
  if (error?.status === 401 || error?.status === 403) return 'session'
  if (!error?.status && now - lastAnswerAt >= OFFLINE_MS) return 'offline'
  return null
}

/**
 * Same question while a status check is still waiting, started at startedAt. One just sent says nothing yet:
 * after a sleep the last answer is old, and the answer on its way may tell that the session ended.
 */
export function hungReason(startedAt, lastAnswerAt, now) {
  return now - startedAt < HUNG_MS ? null : lockReason(null, lastAnswerAt, now)
}

// The cached status too: the gate reads it, and would open again on an "unlocked" left there.
export async function showLockedStatus(queryClient) {
  await queryClient.cancelQueries({ queryKey: [STATUS_KEY] })
  queryClient.setQueryData([STATUS_KEY], { setup: true, unlocked: false })
}

/**
 * For the provider of window.FotonicAuth: the person locked ('lock') or left ('logout'). Sends nothing to the site.
 * lockScreen shows the lock screen.
 */
export function createEndSession(queryClient, lockScreen) {
  return async (reason) => {
    if (!isEnabled()) return
    await showLockedStatus(queryClient)
    lockScreen()
    await clearCachedData(queryClient)
    if (reason === 'logout') window.FotonicAuth.onSessionLost?.()
  }
}
