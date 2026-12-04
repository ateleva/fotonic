// Titles and names: at most 200 characters. The inputs have no maxLength on purpose: it would cut a pasted text
// without saying so. The field shows the error and the form does not save.
import { __, sprintf } from './i18n.js'

export const TITLE_MAX = 200

// Counted as code points, like mb_strlen on the server (an emoji is one character).
export function tooLong(value, max = TITLE_MAX) {
  return typeof value === 'string' && [...value].length > max
}

export function tooLongMessage(max = TITLE_MAX) {
  return sprintf(__('Use at most %s characters.', 'eleva-crm-for-photographers'), String(max))
}
