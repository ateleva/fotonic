import { useEffect } from 'react'
import { RefreshCw } from 'lucide-react'
import Button from './Button'
import { __ } from '../utils/i18n'

// Same place and look as the "Unsaved changes" bar, one layer below it. `ask` = the form has edits: it stays
// until the person chooses. Otherwise it only says the record was updated, and goes away by itself.
export default function RecordSyncBar({ ask, onReload, onClose }) {
  useEffect(() => {
    if (ask) return undefined
    const timer = window.setTimeout(onClose, 6000)
    return () => window.clearTimeout(timer)
  }, [ask, onClose])

  return (
    <div
      role="status"
      className="fixed left-1/2 -translate-x-1/2 z-[99980] flex flex-wrap items-center gap-3 rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-lg"
      style={{ top: 'calc(var(--wp-admin--admin-bar--height, 32px) + 12px)', maxWidth: 'calc(100vw - 32px)' }}
    >
      <span className="flex items-center gap-2 text-sm font-medium text-gray-800">
        <RefreshCw size={16} className="text-fotonic-primary" aria-hidden="true" />
        {ask
          ? __('This was also changed elsewhere.', 'eleva-crm-for-photographers')
          : __('Updated with the latest changes.', 'eleva-crm-for-photographers')}
      </span>
      {ask && (
        <span className="flex flex-wrap items-center gap-2">
          <Button size="sm" type="button" onClick={onClose}>{__('Keep editing', 'eleva-crm-for-photographers')}</Button>
          <Button size="sm" type="button" variant="secondary" onClick={onReload}>{__('Reload and lose my changes', 'eleva-crm-for-photographers')}</Button>
        </span>
      )}
    </div>
  )
}
