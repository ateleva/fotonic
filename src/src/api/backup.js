import { apiFetch } from './client'
import { authHeaders } from '../utils/authHeaders'

const BASE  = window.FotonicApp?.restUrl ?? '/wp-json/fotonic/v1/'

export const fetchBackupStatus = () => apiFetch('backup/status')

export const createBackup = () =>
  apiFetch('backup/create', { method: 'POST', body: JSON.stringify({}) })

/**
 * Streams the archive as a blob. Must go through fetch() with the auth headers,
 * never a plain <a href>: an anchor navigation can't send the header, so
 * wp_verify_nonce() would always fail. Same pattern as fetchFileBlob in files.js.
 */
export async function fetchBackupBlob(token) {
  const res = await fetch(`${BASE}backup/download/${token}`, {
    headers: authHeaders(),
  })
  if (!res.ok) {
    const body = await res.json().catch(() => ({}))
    throw new Error(body.message ?? `HTTP ${res.status}`)
  }
  return res.blob()
}
