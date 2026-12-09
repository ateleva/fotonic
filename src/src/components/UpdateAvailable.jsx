import { useRef } from 'react'
import { ArrowUpCircle } from 'lucide-react'
import Modal from './Modal'
import Button from './Button'
import { __ } from '../utils/i18n'
import { pendingUpdates } from '../utils/updates'

// The button of the rail. It is a `.ftnc-navlink` like Settings and Help, so it sits in the same column and has the
// same height with the rail open or collapsed (the label folds away with the others); `.ftnc-update-btn` in index.css
// only adds the moving glow that makes it hard to miss.
export function UpdateButton({ className, count = 1, onOpen, tipProps }) {
  const label = count > 1 ? __('Updates available', 'eleva-crm-for-photographers') : __('Update available', 'eleva-crm-for-photographers')
  // A mouse or finger press opens it on release (pointer up), a keyboard press through the click it makes. A press on a
  // page that repaints a lot (charts) could lose the click event, never the pointer one; the click that follows a
  // pointer press is ignored, so it never opens twice.
  const lastPointer = useRef(0)
  const press = (event) => {
    if (event.button !== 0) return
    lastPointer.current = Date.now()
    onOpen()
  }
  const click = (event) => {
    if (event.detail !== 0 && Date.now() - lastPointer.current < 800) return
    onOpen()
  }
  return (
    <button
      type="button"
      onPointerUp={press}
      onClick={click}
      className={`${className} ftnc-update-btn cursor-pointer w-full text-left`}
      aria-label={label}
      {...tipProps(label)}
    >
      <ArrowUpCircle size={16} />
      <span>{label}</span>
    </button>
  )
}

export function UpdateModal({ open, onClose }) {
  const items = pendingUpdates()
  const url = window.FotonicApp?.updates?.url ?? ''
  // The installed web app points at its own Updates page (a hash route), not at wp-admin.
  const inApp = url.startsWith('#')
  const notes = items.map((i) => i.note).filter(Boolean)
  return (
    <Modal open={open} onClose={onClose} title={__('A gestionale update is available', 'eleva-crm-for-photographers')} size="md" closeProminent>
      <ul className="space-y-2 mb-4">
        {items.map((i) => (
          <li key={i.id} className="flex items-baseline justify-between gap-3 text-sm">
            <span className="font-semibold text-gray-900">{i.name}</span>
            <span className="text-gray-500">{i.current} → {i.latest}</span>
          </li>
        ))}
      </ul>
      <p className="text-sm text-gray-700 mb-2">
        {inApp
          ? __('Updating is quick: press Go to updates and follow the steps.', 'eleva-crm-for-photographers')
          : __('Updating is quick: in the page that opens, find the plugin in the list and press Update now.', 'eleva-crm-for-photographers')}
      </p>
      {notes.map((n) => (
        <p key={n} className="text-sm text-gray-700 mb-2">{n}</p>
      ))}
      <div className="flex justify-end gap-2 mt-5">
        <Button variant="secondary" onClick={onClose}>{__('Not now', 'eleva-crm-for-photographers')}</Button>
        <Button variant="primary" onClick={() => { if (inApp) onClose(); window.location.href = url }}>{__('Go to updates', 'eleva-crm-for-photographers')}</Button>
      </div>
    </Modal>
  )
}
