import { __ } from '../utils/i18n'
import { dashboardUrl } from '../utils/appAuth'

/** A new window: the dashboard must not load inside this one. Nothing where no address is given. */
export default function DashboardLink({ route, className = '' }) {
  const url = dashboardUrl(route)
  if (!url) return null
  return (
    <a href={url} target="_blank" rel="noopener noreferrer" className={`inline-block rounded-md border border-fotonic-primary px-3 py-1.5 text-xs text-fotonic-primary hover:opacity-80 ${className}`}>
      {__('Open the WordPress dashboard', 'eleva-crm-for-photographers')}
    </a>
  )
}
