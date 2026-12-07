import { Suspense } from 'react'
import Modal from './Modal'
import Spinner from './Spinner'
import { lazyPage } from '../utils/lazyImport'
import useAppAreaStyle from '../hooks/useAppAreaStyle'

const PdfViewer = lazyPage(() => import('./PdfViewer'))

const spinner = (
  <div className="flex items-center justify-center h-full">
    <Spinner />
  </div>
)

/**
 * Preview window for a PDF the caller has already fetched. Shared with Eleva CRM Pro
 * (window.FotonicShared), so pdf.js stays in this bundle only.
 * `data` is an ArrayBuffer, null while loading. pdf.js takes ownership of it: pass a new one at every opening.
 */
export default function PdfPreviewModal({ title, data, onClose, headerAction }) {
  const style = useAppAreaStyle()
  return (
    <Modal open onClose={onClose} title={title} size="full" headerAction={headerAction} style={style}>
      {data ? (
        <Suspense fallback={spinner}>
          <PdfViewer data={data} />
        </Suspense>
      ) : (
        spinner
      )}
    </Modal>
  )
}
