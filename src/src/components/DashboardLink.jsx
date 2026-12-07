import { __ } from '../utils/i18n'
import { dashboardUrl } from '../utils/appAuth'
import { OUTLINE } from './outline'

/** A new window: the dashboard must not load inside this one. Nothing where no address is given. */
export default function DashboardLink({ route, className = '' }) {
  const url = dashboardUrl(route)
  if (!url) return null
  return (
    <a href={url} target="_blank" rel="noopener noreferrer" className={`${OUTLINE} ${className}`}>
      {__('Open the dashboard on the site', 'eleva-crm-for-photographers')}
    </a>
  )
}
