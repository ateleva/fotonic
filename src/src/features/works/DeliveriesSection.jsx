import { Trash2, PlusCircle } from 'lucide-react'
import Button from '../../components/Button'
import CopyButton from '../../components/CopyButton'
import FormField from '../../components/FormField'
import RowReorder from '../../components/RowReorder'
import { moveRow } from '../../utils/moveRow'
import { buildDeliveryMessage } from '../../utils/deliveryMessage'
import { deliveryRow, isBadLink } from './deliveryRows'
import { __, sprintf } from '../../utils/i18n'

const INPUT = 'rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full'

/**
 * value = rows made by `deliveryRow`; onChange = (value) => void. `clientName` greets the client in the copied
 * message, `showErrors` marks the bad links after a refused save and `inputRef` (the form's) goes to the first of
 * them, so the refused save scrolls there.
 */
export default function DeliveriesSection({ value = [], onChange, clientName, showErrors, inputRef }) {
  const rows = value ?? []
  const firstBad = rows.findIndex((row) => isBadLink(row.url))

  function update(idx, col, val) {
    onChange(rows.map((row, i) => (i === idx ? { ...row, [col]: val } : row)))
  }

  return (
    <div className="ftnc-fields">
      {rows.map((row, idx) => {
        const id = (col) => `delivery_${row._key}_${col}`
        const message = buildDeliveryMessage({ name: clientName, url: row.url, password: row.password, expires: row.expires })
        const input = (col, props) => (
          <input
            id={id(col)}
            className={INPUT}
            value={row[col] ?? ''}
            onChange={(e) => update(idx, col, e.target.value)}
            {...props}
          />
        )
        return (
          // One card per delivery, the same look as an installment card, so one is told from the next.
          <div key={row._key} className="rounded-lg border border-gray-200 bg-white p-4 ftnc-fields">
            <div className="flex items-center justify-between gap-2">
              <span className="text-sm font-semibold text-gray-700">
                {sprintf(__('Delivery %d', 'eleva-crm-for-photographers'), idx + 1)}
              </span>
              <span className="flex items-center">
                <RowReorder index={idx} count={rows.length} onMove={(i, dir) => onChange(moveRow(rows, i, dir))} />
                <Button
                  type="button"
                  variant="danger"
                  size="sm"
                  onClick={() => onChange(rows.filter((_, i) => i !== idx))}
                  aria-label={__('Remove delivery', 'eleva-crm-for-photographers')}
                  title={__('Remove delivery', 'eleva-crm-for-photographers')}
                >
                  <Trash2 size={14} />
                </Button>
              </span>
            </div>

            {/* Row 1: title (40%), delivery date and notes (60%). */}
            <div className="flex flex-wrap gap-4">
              <div className="min-w-[12rem]" style={{ flex: '2 1 0' }}>
                <FormField label={__('Delivery title', 'eleva-crm-for-photographers')} htmlFor={id('title')}>
                  {input('title', { type: 'text', placeholder: __('e.g. Photo gallery, video teaser', 'eleva-crm-for-photographers') })}
                </FormField>
              </div>
              <div className="w-44 shrink-0">
                <FormField label={__('Delivery date', 'eleva-crm-for-photographers')} htmlFor={id('date')}>
                  {input('date', { type: 'date' })}
                </FormField>
              </div>
              <div className="min-w-[14rem]" style={{ flex: '3 1 0' }}>
                <FormField label={__('Delivery notes', 'eleva-crm-for-photographers')} htmlFor={id('notes')}>
                  {input('notes', { type: 'text' })}
                </FormField>
              </div>
            </div>

            {/* Row 2: link, expiry date (the smallest) and password, with the copy button on the right. */}
            <div className="flex flex-wrap items-end gap-4">
              <div className="min-w-[14rem]" style={{ flex: '2 1 0' }}>
                <FormField
                  label={__('Link', 'eleva-crm-for-photographers')}
                  htmlFor={id('url')}
                  error={showErrors && isBadLink(row.url)
                    ? __('This does not look like a web address. Use something like gallery.example.com', 'eleva-crm-for-photographers')
                    : undefined}
                >
                  {input('url', { type: 'text', inputMode: 'url', placeholder: 'https://', ref: idx === firstBad ? inputRef : undefined })}
                </FormField>
              </div>
              <div className="w-44 shrink-0">
                <FormField label={__('Link expiry date', 'eleva-crm-for-photographers')} htmlFor={id('expires')}>
                  {input('expires', { type: 'date' })}
                </FormField>
              </div>
              <div className="min-w-[11rem]" style={{ flex: '1 1 0' }}>
                <FormField label={__('Password', 'eleva-crm-for-photographers')} htmlFor={id('password')}>
                  {input('password', { type: 'text', autoComplete: 'off' })}
                </FormField>
              </div>
              <div className="ml-auto shrink-0">
                {message ? (
                  <CopyButton text={message} label={__('Copy message', 'eleva-crm-for-photographers')} buttonVariant="primary" className="" />
                ) : (
                  <Button
                    type="button"
                    disabled
                    title={__('Add a link to prepare the message for your client.', 'eleva-crm-for-photographers')}
                  >
                    {__('Copy message', 'eleva-crm-for-photographers')}
                  </Button>
                )}
              </div>
            </div>
          </div>
        )
      })}

      <div>
        <Button type="button" variant="secondary" size="sm" onClick={() => onChange([...rows, deliveryRow()])}>
          <PlusCircle size={14} />
          {__('Add delivery', 'eleva-crm-for-photographers')}
        </Button>
      </div>
    </div>
  )
}
