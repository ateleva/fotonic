// Some hosts refuse "GET .../customers" at the web server when the request has no WordPress login cookie, which the
// web app never has (Hostinger, 403 before WordPress runs). The same read sent as a POST that WordPress turns back
// into a GET gets through. WordPress checks access exactly as for a GET. Only the web app: wp-admin is unchanged.
export function hostSafe(path, options, app = Boolean(globalThis.window?.FotonicApp?.app)) {
  if (!app || options.method || !/^customers(\?|$)/.test(path)) return options
  return { ...options, method: 'POST', headers: { ...options.headers, 'X-HTTP-Method-Override': 'GET' } }
}
