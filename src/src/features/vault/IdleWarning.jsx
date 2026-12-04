import * as Dialog from '@radix-ui/react-dialog'
import Button from '../../components/Button'
import { __ } from '../../utils/i18n'

/**
 * Shown on any screen after 13 minutes of inactivity. Only its buttons answer it: no close X, and neither Escape
 * nor a click outside. It sits above every other window of the app.
 */
export default function IdleWarning({ onKeep, onLock }) {
  return (
    <Dialog.Root open>
      <Dialog.Portal container={document.getElementById('fotonic-app-root')}>
        <Dialog.Overlay className="fixed inset-0 bg-black/50 z-[200000]" />
        <Dialog.Content
          onEscapeKeyDown={(e) => e.preventDefault()}
          onPointerDownOutside={(e) => e.preventDefault()}
          onInteractOutside={(e) => e.preventDefault()}
          className="fixed z-[200001] left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[90vw] max-w-md rounded-lg bg-white p-6 shadow-xl"
        >
          <Dialog.Title className="text-base font-semibold text-gray-900">
            {__('Are you still there?', 'eleva-crm-for-photographers')}
          </Dialog.Title>
          <Dialog.Description className="mt-3 text-sm text-gray-700">
            {__("You've been idle for 13 minutes. The vault will lock in 2 minutes.", 'eleva-crm-for-photographers')}
          </Dialog.Description>
          <p className="mt-2 text-sm text-gray-700">
            {__('Changes you have not saved will be lost.', 'eleva-crm-for-photographers')}
          </p>
          <div className="mt-5 flex flex-wrap justify-end gap-2">
            <Button variant="secondary" onClick={onLock}>{__('Lock Vault', 'eleva-crm-for-photographers')}</Button>
            <Button onClick={onKeep}>{__('Yes, keep it unlocked', 'eleva-crm-for-photographers')}</Button>
          </div>
        </Dialog.Content>
      </Dialog.Portal>
    </Dialog.Root>
  )
}
