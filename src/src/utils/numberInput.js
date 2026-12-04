// Reading and checking the numbers typed in the forms. The value a form keeps is a string with a dot
// ("1234.56"), or whatever was typed when it cannot be read: nothing is ever rounded or limited here.

const PLAIN = /^-?\d+(\.\d+)?$/

export const numberLimits = {
  amount: { min: 0, max: 999999.99, decimals: 2 },
  expense: { min: 0.01, max: 999999.99, decimals: 2 },
  percent: { min: 0, max: 100, decimals: 2 },
  count: { min: 0, max: 999999, decimals: 0 },
  gb: { min: 0, max: 999999.99, decimals: 2 },
  digits: { min: 1, max: 8, decimals: 0 },
  offsetDays: { min: 0, max: 999, decimals: 0 },
  backupDays: { min: 1, max: 30, decimals: 0 },
  backupKeep: { min: 1, max: 10, decimals: 0 },
  rows: { min: 1, max: 24, decimals: 0 },
  cols: { min: 1, max: 8, decimals: 0 },
}

const isEmpty = (value) => value === '' || value === null || value === undefined

// "1.234.567" with separator "." gives "1234567"; null when the groups are not groups of thousands.
function joinGroups(text, sep) {
  const groups = text.split(sep)
  const ok = /^[1-9]\d{0,2}$/.test(groups[0]) && groups.slice(1).every((g) => /^\d{3}$/.test(g))
  return ok ? groups.join('') : null
}

function toDotted(body) {
  const dot = body.lastIndexOf('.')
  const comma = body.lastIndexOf(',')
  if (dot < 0 && comma < 0) return body
  if (dot >= 0 && comma >= 0) {
    // Both separators: the last one is the decimal one, the other one groups the thousands.
    const decimal = dot > comma ? '.' : ','
    const at = Math.max(dot, comma)
    const whole = joinGroups(body.slice(0, at), decimal === '.' ? ',' : '.')
    return whole === null ? null : `${whole}.${body.slice(at + 1)}`
  }
  const sep = dot >= 0 ? '.' : ','
  const parts = body.split(sep)
  if (parts.length > 2) return joinGroups(body, sep)
  // One separator before exactly three digits groups the thousands ("1.234"); "0,125" does not.
  return joinGroups(body, sep) ?? parts.join('.')
}

// What was typed or pasted, as a dot string; unreadable text comes back as it is. With `decimalSep` (the separator
// of the site) a number that has only that one separator is always a decimal number: "24,555" is not twenty four
// thousand on an Italian site, while "1.234" there is still one thousand two hundred thirty four.
export function readNumber(text, decimalSep = null) {
  const clean = String(text ?? '').replace(/[\s€]/g, '')
  if (clean === '') return ''
  if (decimalSep) {
    const dotted = clean.replace(decimalSep, '.')
    if (clean.includes(decimalSep) && PLAIN.test(dotted)) return dotted
  }
  const sign = clean.startsWith('-') ? '-' : ''
  const body = clean.slice(sign.length)
  if (!/^\d[\d.,]*$/.test(body)) return text
  const dotted = toDotted(body)
  return dotted !== null && PLAIN.test(sign + dotted) ? sign + dotted : text
}

// What a field keeps while the person writes: decimals in excess are cut, never rounded. A field of whole numbers
// cuts nothing, it shows the error. Values already saved do not go through here: they change only when edited.
export function readTyped(text, { decimalSep, decimals }) {
  const value = readNumber(text, decimalSep)
  if (!decimals || !PLAIN.test(value)) return value
  const [whole, fraction] = value.split('.')
  return fraction && fraction.length > decimals ? `${whole}.${fraction.slice(0, decimals)}` : value
}

export function checkNumber(value, { min, max, decimals, required } = {}) {
  if (isEmpty(value)) return required ? 'required' : null
  const text = String(value)
  if (!PLAIN.test(text)) return 'unreadable'
  if ((text.split('.')[1]?.length ?? 0) > decimals) return 'decimals'
  if (Number(text) < min) return 'below'
  if (Number(text) > max) return 'above'
  return null
}

export function showNumber(value, { pad = 0, decimalSep = '.' } = {}) {
  if (isEmpty(value)) return ''
  const text = String(value)
  if (!PLAIN.test(text)) return text
  const [whole, fraction = ''] = text.split('.')
  const shown = fraction.padEnd(pad, '0')
  return shown ? `${whole}${decimalSep}${shown}` : whole
}

// Plus and minus: one whole unit, the decimals stay. From a value outside the limits the button that points back
// inside goes to the nearest limit. null = the step is not possible.
export function stepNumber(value, delta, { min, max }) {
  if (isEmpty(value)) return delta > 0 ? String(Math.max(1, min)) : null
  const text = String(value)
  if (!PLAIN.test(text)) return null
  if (Number(text) < min) return delta > 0 ? String(min) : null
  if (Number(text) > max) return delta < 0 ? String(max) : null
  const [whole, fraction = ''] = text.split('.')
  // Whole numbers only while adding, so no float noise (1.1 - 1 would give 0.10000000000000009).
  const scale = 10 ** fraction.length
  const scaled = Number(whole + fraction) + delta * scale
  if (!Number.isSafeInteger(scaled)) return null
  const digits = String(Math.abs(scaled)).padStart(fraction.length + 1, '0')
  const cut = digits.length - fraction.length
  const rest = digits.slice(cut).replace(/0+$/, '')
  const next = `${scaled < 0 ? '-' : ''}${digits.slice(0, cut)}${rest ? `.${rest}` : ''}`
  return Number(next) < min || Number(next) > max ? null : next
}
