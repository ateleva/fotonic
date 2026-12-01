import { normalizeLink } from '../../utils/link'

let lastKey = 0

/**
 * A delivery as the form keeps it. `id` is the server's (null for a new row), `_key` identifies the row on screen.
 * `notes` and `password` are null when the Vault cannot read them, and stay null until something is typed.
 */
export function deliveryRow(saved) {
  lastKey += 1
  if (!saved) return { _key: lastKey, id: null, title: '', date: '', url: '', expires: '', notes: '', password: '' }
  return {
    _key: lastKey,
    id: saved.id,
    title: saved.title ?? '',
    date: saved.date ?? '',
    url: saved.url ?? '',
    expires: saved.expires ?? '',
    notes: saved.notes ?? null,
    password: saved.password ?? null,
  }
}

/** Something is written in the link field and it is not a web address. */
export function isBadLink(url) {
  return !!url?.trim() && normalizeLink(url) === null
}
