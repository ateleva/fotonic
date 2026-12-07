import { ArrowLeft } from 'lucide-react'
import { useNavigate } from 'react-router-dom'
import { __ } from '../utils/i18n'
import Button from './Button'
import TrashShortcut from './TrashShortcut'
import HelpShortcut from './HelpShortcut'

// `helpSection`: a Help section key; a small "?" next to the title opens the Help on it.
// `stackActions`: for a header with many buttons: when they do not fit next to the title, the whole
// group goes under it, on the left, and no label breaks.
// `trashType`: a record type; when one is in the Bin, a small Bin button appears after `action` (always the rightmost).
export default function PageHeader({ title, action, backTo, backLabel, onDelete, separator = true, trashType, helpSection, stackActions }) {
  const navigate = useNavigate()
  return (
    <div className={`flex items-center gap-4 mb-6 ftnc-head-wrap${stackActions ? ' flex-wrap' : ''}${separator ? '' : ' ftnc-head-nosep'}`}>
      {backTo && (
        <Button variant="secondary" size="sm" onClick={() => navigate(backTo)}>
          <ArrowLeft size={14} aria-hidden="true" />
          {backLabel ?? __('Back', 'eleva-crm-for-photographers')}
        </Button>
      )}
      {helpSection ? (
        <div className={`flex items-baseline gap-2 min-w-0${stackActions ? ' mr-auto' : ''}`}>
          <h1 className="text-xl font-semibold text-gray-900">{title}</h1>
          <HelpShortcut section={helpSection} />
        </div>
      ) : (
        <h1 className="text-xl font-semibold text-gray-900">{title}</h1>
      )}
      {(action || trashType) && (
        <div className={`${stackActions ? 'whitespace-nowrap' : 'ml-auto'} ftnc-head-actions flex flex-wrap items-center justify-end gap-2`}>
          {action}
          {trashType && <TrashShortcut type={trashType} />}
        </div>
      )}
      {onDelete && (
        <Button variant="danger" size="sm" className="ml-auto" onClick={onDelete}>
          {__('Delete', 'eleva-crm-for-photographers')}
        </Button>
      )}
    </div>
  )
}
