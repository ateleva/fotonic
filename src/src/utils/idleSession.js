// The browser side of the 15 minute inactivity limit. The server enforces it (the session cookie carries the last
// activity); this decides what counts as activity, when to warn and when to tell the server. The stamps live in
// localStorage so that all the tabs of one browser share them: an idle tab must not lock the one in use.

export const IDLE_WARN_MS = 13 * 60 * 1000
export const IDLE_LOCK_MS = 15 * 60 * 1000
export const IDLE_CHECK_MS = 5 * 1000
export const TOUCH_EVERY_MS = 30 * 1000

export function createIdleSession({ storage, now = Date.now, scope = '' }) {
  const ACTIVITY = 'ftnc_vault_activity:' + scope
  const TOUCH = 'ftnc_vault_touch:' + scope
  const memory = {}
  const read = (key) => {
    try {
      const value = storage.getItem(key)
      if (value !== null) return JSON.parse(value)
    } catch { /* private window or blocked storage: this tab keeps its own */ }
    return memory[key] ?? null
  }
  const write = (key, value) => {
    memory[key] = value
    try { storage.setItem(key, JSON.stringify(value)) } catch { /* see above */ }
  }

  const idleMs = () => Math.max(0, now() - (read(ACTIVITY) ?? 0))
  const state = () => {
    const idle = idleMs()
    if (idle >= IDLE_LOCK_MS) return 'expired'
    return idle >= IDLE_WARN_MS ? 'warn' : 'active'
  }
  const mark = () => write(ACTIVITY, now())

  return {
    ACTIVITY,
    idleMs,
    state,
    // A fresh unlock, or the app opening on a session the server still holds.
    start() {
      mark()
      write(TOUCH, null)
    },
    // Mouse, keys, scroll. Checked before counting: the first event after a sleep must lock, not reset. While the
    // warning is up they do not count: only its button does.
    passive() {
      const current = state()
      if (current === 'active' && idleMs() >= 1000) mark() // Not on every pixel the mouse moves.
      return current
    },
    // The warning's button and the steps of a long job. False when it is too late.
    keep() {
      if (state() === 'expired') return false
      mark()
      return true
    },
    // The idle time to report to the server when a report is due, otherwise null. Claiming it stops the other tabs.
    claimTouch(force = false) {
      const activity = read(ACTIVITY)
      const last = read(TOUCH)
      if (!force && last && (activity <= last.activity || now() - last.at < TOUCH_EVERY_MS)) return null
      write(TOUCH, { at: now(), activity })
      return idleMs()
    },
    releaseTouch() {
      write(TOUCH, null)
    },
  }
}
