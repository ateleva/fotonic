import Modal from './Modal'
import Button from './Button'
import { __ } from '../utils/i18n'

// Shown when a save was refused and nothing was written: the record changed elsewhere (reload or overwrite), or it
// is not there any more (`gone`). Closing it always leaves the form as it is, with its edits.
// `problem` says why the last Reload did nothing: 'locked' (Vault) or 'unread'.
export default function RecordSaveDialog({ gone, problem, onOverwrite, onReload, onClose }) {
  return (
    <Modal
      open
      onClose={onClose}
      title={gone
        ? __('This is no longer here', 'eleva-crm-for-photographers')
        : __('This was also changed elsewhere.', 'eleva-crm-for-photographers')}
    >
      <p className="text-sm text-gray-600 mb-6">
        {gone
          ? __('It was deleted elsewhere, so your changes have not been saved. If you find it in the Bin, restore it and save again.', 'eleva-crm-for-photographers')
          : __('Your changes have not been saved. Save them over the other version, or reload to see that one.', 'eleva-crm-for-photographers')}
      </p>
      {problem && (
        <p role="alert" className="text-sm font-medium text-gray-900 mb-6">
          {problem === 'locked'
            ? __('The other version cannot be read while the Vault is locked. Close this window, unlock the Vault and save again.', 'eleva-crm-for-photographers')
            : __('The other version could not be read. Check the connection and try again.', 'eleva-crm-for-photographers')}
        </p>
      )}
      <div className="flex flex-wrap justify-end gap-3">
        {gone ? (
          <Button type="button" onClick={onClose}>{__('OK', 'eleva-crm-for-photographers')}</Button>
        ) : (
          <>
            <Button type="button" onClick={onOverwrite}>{__('Save my changes anyway', 'eleva-crm-for-photographers')}</Button>
            <Button type="button" variant="secondary" onClick={onReload}>{__('Reload and lose my changes', 'eleva-crm-for-photographers')}</Button>
          </>
        )}
      </div>
    </Modal>
  )
}
