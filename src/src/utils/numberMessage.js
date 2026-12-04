import { __, sprintf } from './i18n'

export const siteLocale = () => (window.FotonicApp?.locale ?? 'en_US').split('_').slice(0, 2).join('-')

function inSiteFormat(number) {
  try {
    return new Intl.NumberFormat(siteLocale()).format(number)
  } catch {
    return String(number)
  }
}

// The sentence for a code of checkNumber(); '' when there is nothing to say.
export function numberMessage(code, limits) {
  if (!code) return ''
  if (code === 'required') return __('Fill in this field.', 'eleva-crm-for-photographers')
  if (code === 'unreadable') return __('This is not a number.', 'eleva-crm-for-photographers')
  if (code === 'decimals') {
    return limits.decimals === 0
      ? __('Enter a whole number.', 'eleva-crm-for-photographers')
      : sprintf(__('Use at most %s decimals.', 'eleva-crm-for-photographers'), String(limits.decimals))
  }
  return sprintf(__('Enter a number from %1$s to %2$s.', 'eleva-crm-for-photographers'), inSiteFormat(limits.min), inSiteFormat(limits.max))
}
