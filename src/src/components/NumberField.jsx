import { useState } from 'react'
import { Minus, Plus } from 'lucide-react'
import { __ } from '../utils/i18n'
import { numberMessage, siteLocale } from '../utils/numberMessage'
import { checkNumber, readTyped, showNumber, stepNumber } from '../utils/numberInput'

// Only the two separators readNumber() understands.
function decimalSeparator() {
  try {
    return new Intl.NumberFormat(siteLocale()).formatToParts(1.5).find((p) => p.type === 'decimal')?.value === ',' ? ',' : '.'
  } catch {
    return '.'
  }
}

const STEP_BUTTON = 'shrink-0 inline-flex items-center justify-center w-7 self-stretch rounded-md border border-solid border-gray-300 bg-white p-0 text-gray-600 cursor-pointer hover:bg-gray-50 disabled:opacity-40 disabled:cursor-default'
const INPUT = 'rounded-md border border-gray-300 px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500'

// A number typed as text, read by us and not by the browser: onChange gets a dot string (decimals in excess cut,
// see readTyped()), or the text itself when it cannot be read. It is called only when the person types or uses minus
// and plus, never on focus or blur. `pad` = decimals always shown (2 for amounts).
export default function NumberField({
  id, value, onChange, onBlur, limits, pad = 0, required = false, disabled = false, placeholder, className = INPUT, inputRef,
  'aria-label': ariaLabel,
}) {
  const [typed, setTyped] = useState(null) // the text as written, only while the field has the focus
  const decimalSep = decimalSeparator()
  const shown = showNumber(value, { pad, decimalSep })
  // "12," on the way to "12,5" is not worth a red message yet (the value is still refused on save).
  const halfWritten = typed !== null && /^-?\d+[.,]$/.test(typed)
  const code = halfWritten ? null : checkNumber(value, { ...limits, required })
  const errorId = id ? `${id}-error` : undefined
  const down = stepNumber(value, -1, limits)
  const up = stepNumber(value, 1, limits)

  function step(next) {
    if (disabled || next === null) return
    setTyped(null)
    onChange(next)
  }

  function type(text) {
    setTyped(text)
    onChange(readTyped(text, { decimalSep, decimals: limits.decimals }))
  }

  function onKeyDown(e) {
    if (e.key !== 'ArrowUp' && e.key !== 'ArrowDown') return
    e.preventDefault()
    step(e.key === 'ArrowUp' ? up : down)
  }

  // Pressing a button must not take the focus away from the field.
  const keepFocus = (e) => e.preventDefault()

  return (
    <div className="ftnc-number min-w-0">
      <div className="flex items-stretch gap-1">
        <button type="button" tabIndex={-1} className={STEP_BUTTON} disabled={disabled || down === null} onMouseDown={keepFocus} onClick={() => step(down)} aria-label={__('Decrease by one', 'eleva-crm-for-photographers')}>
          <Minus size={14} aria-hidden="true" />
        </button>
        <input
          id={id}
          ref={inputRef}
          type="text"
          inputMode={limits.decimals === 0 ? 'numeric' : 'decimal'}
          autoComplete="off"
          value={typed ?? shown}
          onChange={(e) => type(e.target.value)}
          onBlur={() => { setTyped(null); onBlur?.() }}
          onKeyDown={onKeyDown}
          disabled={disabled}
          placeholder={placeholder}
          className={`flex-1 w-full min-w-0 ${className}`}
          aria-label={ariaLabel}
          aria-invalid={code ? 'true' : 'false'}
          aria-describedby={code ? errorId : undefined}
        />
        <button type="button" tabIndex={-1} className={STEP_BUTTON} disabled={disabled || up === null} onMouseDown={keepFocus} onClick={() => step(up)} aria-label={__('Increase by one', 'eleva-crm-for-photographers')}>
          <Plus size={14} aria-hidden="true" />
        </button>
      </div>
      {code && <p id={errorId} className="text-xs text-red-600 mt-1 mb-0">{numberMessage(code, limits)}</p>}
    </div>
  )
}
