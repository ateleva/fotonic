// Run: node --test tests/js/app-auth.test.mjs (from the plugin root). What a component that provides
// window.FotonicAuth may take over. Without it, everything behaves as in the WordPress dashboard.
import { test, beforeEach } from 'node:test'
import assert from 'node:assert/strict'
import { whenReady, lockRequest, sessionScope, isHeldLocked, mayReopen, afterLock, extraActions, canRecoverVault, canRestore, dashboardUrl, siteUpdatesUrl } from '../../src/src/utils/appAuth.js'

let sent
globalThis.window = { FotonicApp: { nonce: 'abc', restUrl: 'https://example.test/api/' } }
globalThis.fetch = async (url, init) => { sent.push([url, init]); return { ok: true, json: async () => ({}) } }
const { apiFetch } = await import('../../src/src/api/client.js')

beforeEach(() => {
  sent = []
  globalThis.window = { FotonicApp: { nonce: 'abc', features: { calendar: true, restore: true } } }
})

test('ready at once without a provider, or with one that gives no promise', async () => {
  for (const auth of [undefined, {}]) {
    window.FotonicAuth = auth
    let done = false
    whenReady().then(() => { done = true })
    await null
    await null
    assert.equal(done, true)
  }
})

test('ready when the provider says so', async () => {
  let open
  window.FotonicAuth = { ready: new Promise((resolve) => { open = resolve }) }
  let done = false
  const waiting = whenReady().then(() => { done = true })
  await null
  await null
  assert.equal(done, false)
  open()
  await waiting
  assert.equal(done, true)
})

test('lock: the plain Vault lock by default, with the device scope only for the idle timer', async () => {
  const calls = []
  const vaultLock = async (scope) => { calls.push(scope) }
  await lockRequest('device', vaultLock)
  await lockRequest(undefined, vaultLock)
  await lockRequest({ type: 'click' }, vaultLock)
  assert.deepEqual(calls, ['device', undefined, undefined])
})

test('lock: the provider takes the place of the Vault lock', async () => {
  const calls = []
  window.FotonicAuth = { lock: async (scope) => { calls.push(['provider', scope]) } }
  const vaultLock = async () => { calls.push(['vault']) }
  await lockRequest('device', vaultLock)
  await lockRequest({ type: 'click' }, vaultLock)
  assert.deepEqual(calls, [['provider', 'device'], ['provider', undefined]])
})

test('the activity record is shared only by tabs that authenticate the same way', () => {
  assert.equal(sessionScope('https://site/api/'), 'https://site/api/')
  window.FotonicAuth = { lock: async () => {} }
  assert.equal(sessionScope('https://site/api/'), 'https://site/api/')
  window.FotonicAuth = { headers: () => ({}) }
  assert.equal(sessionScope('https://site/api/'), 'app:https://site/api/')
})

test('held locked only when the provider answers true', () => {
  for (const auth of [undefined, {}, { holdLocked: () => false }, { holdLocked: () => 'yes' }]) {
    window.FotonicAuth = auth
    assert.equal(isHeldLocked(), false)
  }
  window.FotonicAuth = { holdLocked: () => true }
  assert.equal(isHeldLocked(), true)
})

test('while held locked, only an unlock made by hand opens', () => {
  assert.equal(mayReopen(), true)
  window.FotonicAuth = { holdLocked: () => true }
  assert.deepEqual([mayReopen(), mayReopen({ type: 'x' }), mayReopen(true)], [false, false, true])
})

test('after a lock the provider is told once the data is cleared', async () => {
  const order = []
  const clear = async () => { await null; order.push('cleared') }
  window.FotonicAuth = { onLocked: () => order.push('told') }
  await afterLock(clear)
  await afterLock(null)
  assert.deepEqual(order, ['cleared', 'told', 'told'])
})

test('extra actions: none by default, only complete ones from the provider', () => {
  assert.deepEqual(extraActions(), [])
  const good = { id: 'exit', label: 'Exit', onSelect: () => {} }
  window.FotonicAuth = { actions: [good, { id: 'x', label: 'X' }, null] }
  assert.deepEqual(extraActions(), [good])
  window.FotonicAuth = { actions: 'nope' }
  assert.deepEqual(extraActions(), [])
})

test('recovery and restore are available unless switched off with false', () => {
  assert.deepEqual([canRecoverVault(), canRestore()], [true, true])
  window.FotonicApp.features = { vaultRecovery: false, restore: false }
  assert.deepEqual([canRecoverVault(), canRestore()], [false, false])
  window.FotonicApp = undefined
  assert.deepEqual([canRecoverVault(), canRestore()], [true, true])
})

test('requests without a provider: as before', async () => {
  await apiFetch('vault/status')
  await apiFetch('vault/lock', { method: 'POST', body: '{}' })
  assert.deepEqual(sent[0][1], { headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': 'abc' } })
  assert.deepEqual(sent[1][1], { headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': 'abc' }, method: 'POST', body: '{}' })
})

test('own headers are added to the authentication ones', async () => {
  window.FotonicAuth = { headers: () => ({ 'X-Custom': 's' }) }
  await apiFetch('x', { method: 'POST', headers: { 'X-Own': '1' } })
  assert.deepEqual(sent[0][1], { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Custom': 's', 'X-Own': '1' } })
})

test('fingerprint prompt: opens by itself on a fresh page, unless the provider says it follows a lock', async () => {
  const { autoPromptAllowed } = await import('../../src/src/features/vault/vaultSession.js')
  globalThis.window = {}
  assert.equal(autoPromptAllowed(), true)
  globalThis.window.FotonicAuth = { autoPrompt: () => true }
  assert.equal(autoPromptAllowed(), true)
  globalThis.window.FotonicAuth = { autoPrompt: () => false }
  assert.equal(autoPromptAllowed(), false)
})

test('the dashboard address exists only where it is given', () => {
  window.FotonicApp = {}
  assert.equal(dashboardUrl('restore'), '')
  window.FotonicApp = { dashboardUrl: 'https://x.test/wp-admin/admin.php?page=fotonic' }
  assert.equal(dashboardUrl(), 'https://x.test/wp-admin/admin.php?page=fotonic')
  assert.equal(dashboardUrl('restore'), 'https://x.test/wp-admin/admin.php?page=fotonic#/restore')
})

test('outside the dashboard an update is made on the site', () => {
  window.FotonicApp = { updates: { url: 'https://x.test/wp-admin/update-core.php' } }
  assert.equal(siteUpdatesUrl(), '') // In the dashboard nothing changes.
  window.FotonicApp = { dashboardUrl: 'https://x.test/wp-admin/admin.php?page=fotonic', updates: { url: 'https://x.test/wp-admin/plugins.php' } }
  assert.equal(siteUpdatesUrl(), 'https://x.test/wp-admin/plugins.php')
})
