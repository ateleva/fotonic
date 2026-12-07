import DashboardLink from '../../components/DashboardLink'
import { __ } from '../../utils/i18n'

/** Shown in place of the restore where it is switched off. */
export default function RestoreElsewhere() {
  return (
    <div className="ftnc-fields">
      <h3 className="text-sm font-semibold text-gray-800">{__('Restore from a backup', 'eleva-crm-for-photographers')}</h3>
      <p className="text-sm text-gray-500">{__('To restore a backup, use the WordPress dashboard.', 'eleva-crm-for-photographers')}</p>
      <div><DashboardLink route="restore" /></div>
    </div>
  )
}
