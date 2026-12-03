import { authHeaders } from '../utils/authHeaders'

const BASE  = window.FotonicApp?.restUrl ?? '/wp-json/fotonic/v1/'

export async function apiFetch(path, options = {}) {
  const res = await fetch(BASE + path, {
    headers: {
      'Content-Type': 'application/json',
      ...authHeaders(),
      ...options.headers,
    },
    ...options,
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
