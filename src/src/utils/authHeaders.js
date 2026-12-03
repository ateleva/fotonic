// The headers that authenticate a REST request. Read on every request, never cached: a component that provides
// window.FotonicAuth.headers() may change them while the app is running. By default, the WordPress REST nonce.
export function authHeaders() {
  if (typeof window.FotonicAuth?.headers === 'function') return window.FotonicAuth.headers()
  return { 'X-WP-Nonce': window.FotonicApp?.nonce ?? '' }
}
