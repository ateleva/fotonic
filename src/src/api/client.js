import { authHeaders } from '../utils/authHeaders.js'
import { hostSafe } from '../utils/hostSafe.js'

const BASE  = window.FotonicApp?.restUrl ?? '/wp-json/fotonic/v1/'

export async function apiFetch(path, options = {}) {
  // Headers of the caller are added to the ones that authenticate the request, never in their place.
  const { headers, ...rest } = hostSafe(path, options)
  const res = await fetch(BASE + path, {
    headers: {
      'Content-Type': 'application/json',
      ...authHeaders(),
      ...headers,
    },
    ...rest,
  })
  if (!res.ok) {
    const err = await res.json().catch(() => ({}))
    const error = new Error(err.message ?? `HTTP ${res.status}`)
    error.status = res.status
    error.code = err.code
    error.data = err.data
    throw error
  }
  return res.json()
}
