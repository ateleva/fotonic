// What a record form does when a new copy of its record arrives (another window or device saved it, or the data
// was simply asked again). No React here, so a node test runs it.
import { fingerprint } from './leaveGuard.js'

// `_key` is the row key a form makes for itself (delivery rows): new at every reading, never saved.
const saved = (value) => JSON.parse(JSON.stringify(value ?? null, (key, v) => (key === '_key' ? undefined : v)))
export const sameCopy = (a, b) => fingerprint(saved(a)) === fingerprint(saved(b))

// The server returns null for a text it cannot read (Vault locked, or a key that does not match).
export function losesText(had, now) {
  if (now === null) return typeof had === 'string' && had !== ''
  if (!had || typeof had !== 'object' || !now || typeof now !== 'object') return false
  return Object.keys(had).some((key) => losesText(had[key], now[key]))
}

/**
 * base = the values the form was loaded with, next = those of the new copy, current = what the form holds now.
 * dirty = the form's own flag; left out, `current` is compared with `base`.
 * 'load' = take it silently, 'update' = take it and say so, 'ask' = keep the edits and ask, 'none' = leave all as is.
 */
export function recordAction({ sameRecord, base, next, current, dirty }) {
  if (!sameRecord) return 'load'
  if (sameCopy(base, next) || losesText(base, next)) return 'none'
  if (sameCopy(current, next)) return 'load'
  return (dirty ?? !sameCopy(current, base)) ? 'ask' : 'update'
}

/** A save the site refused without writing: the record changed elsewhere, or is gone. The dialog says it, not the form. */
export const stoppedSave = (error) => error?.code === 'ftnc_changed' || error?.status === 404
