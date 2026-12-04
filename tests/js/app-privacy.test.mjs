// Run: node --test tests/js/app-privacy.test.mjs (from the plugin root). Customer data leaves memory and screen
// when a component that provides window.FotonicAuth asks for it.
import { test, beforeEach } from 'node:test'
import assert from 'node:assert/strict'
import { QueryClient, QueryObserver } from '../../src/node_modules/@tanstack/query-core/build/modern/index.js'
import { isEnabled, clearCachedData, lockReason, hungReason, showLockedStatus, createEndSession } from '../../src/src/utils/appPrivacy.js'

let lost
beforeEach(() => {
  lost = 0
  globalThis.window = { FotonicAuth: { clearDataOnLock: true, onSessionLost: () => { lost++ } } }
})

const LOCKED = { setup: true, unlocked: false }

async function filledClient() {
  const client = new QueryClient()
  client.setQueryData(['vault-status'], { setup: true, unlocked: true })
  client.setQueryData(['customers'], [{ name: 'a' }])
  client.setQueryData(['work', 3], { title: 'b' })
  await client.getMutationCache().build(client, { mutationFn: async (v) => v }).execute({ email: 'c' })
  return client
}
const keys = (client) => client.getQueryCache().getAll().map((q) => q.queryKey)

test('enabled only when asked with true', () => {
  assert.equal(isEnabled(), true)
  for (const value of [{}, { FotonicAuth: {} }, { FotonicAuth: { clearDataOnLock: 'yes' } }]) {
    globalThis.window = value
    assert.equal(isEnabled(), false)
  }
})

test('after clearing only the Vault status stays, and no mutation', async () => {
  const client = await filledClient()
  assert.equal(client.getMutationCache().getAll().length, 1)
  await clearCachedData(client)
  assert.deepEqual(keys(client), [['vault-status']])
  assert.equal(client.getMutationCache().getAll().length, 0)
})

test('a request in flight does not fill the cache again', async () => {
  const client = new QueryClient()
  let answer, signal
  const queryFn = (context) => { signal = context.signal; return new Promise((resolve) => { answer = resolve }) }
  const observer = new QueryObserver(client, { queryKey: ['customers'], queryFn })
  const stop = observer.subscribe(() => {})
  await clearCachedData(client)
  answer([{ name: 'late' }])
  await new Promise((resolve) => setTimeout(resolve, 0))
  assert.equal(client.getQueryData(['customers']), undefined)
  assert.deepEqual(keys(client), [])
  assert.equal(signal.aborted, true)
  stop()
})

test('a session that ended locks at once', () => {
  assert.equal(lockReason({ status: 401 }, 0, 1), 'session')
  assert.equal(lockReason({ status: 403 }, 0, 1), 'session')
})

test('a site that does not answer locks after 5 minutes', () => {
  assert.equal(lockReason(new TypeError('network'), 1000, 1000 + 299999), null)
  assert.equal(lockReason(new TypeError('network'), 1000, 1000 + 300000), 'offline')
})

test('a request just started is not a silent site, however old the last answer', () => {
  assert.equal(hungReason(900000, 0, 900000), null)
  assert.equal(hungReason(900000, 0, 900000 + 29999), null)
})

test('a request that never ends is a silent site', () => {
  assert.equal(hungReason(900000, 900000, 900000 + 30000), null)
  assert.equal(hungReason(900000, 900000, 900000 + 300000), 'offline')
  assert.equal(hungReason(900000, 0, 900000 + 30000), 'offline')
  globalThis.window = {}
  assert.equal(hungReason(900000, 0, 900000 + 300000), null)
})

test('other answers of the site lock nothing', () => {
  assert.equal(lockReason({ status: 500 }, 0, 900000), null)
})

test('without the provider nothing locks', () => {
  globalThis.window = {}
  assert.equal(lockReason({ status: 401 }, 0, 900000), null)
  assert.equal(lockReason({ status: 403 }, 0, 900000), null)
  assert.equal(lockReason(new TypeError('network'), 0, 900000), null)
})

test('the locked status replaces an unlocked one, even with an older request in flight', async () => {
  const client = new QueryClient()
  client.setQueryData(['vault-status'], { setup: true, unlocked: true })
  let answer
  const running = client.fetchQuery({ queryKey: ['vault-status'], queryFn: () => new Promise((resolve) => { answer = resolve }) }).catch(() => {})
  await showLockedStatus(client)
  answer({ setup: true, unlocked: true })
  await running
  assert.deepEqual(client.getQueryData(['vault-status']), LOCKED)
})

for (const [reason, calls] of [['lock', 0], ['logout', 1]]) {
  test(`endSession ${reason}: screen locked, cache empty, session lost called ${calls} times`, async () => {
    const client = await filledClient()
    let screen = 0
    await createEndSession(client, () => { screen++ })(reason)
    assert.equal(screen, 1)
    assert.deepEqual(keys(client), [['vault-status']])
    assert.deepEqual(client.getQueryData(['vault-status']), LOCKED)
    assert.equal(client.getMutationCache().getAll().length, 0)
    assert.equal(lost, calls)
  })
}

test('endSession without the provider does nothing', async () => {
  const client = await filledClient()
  globalThis.window = {}
  let screen = 0
  await createEndSession(client, () => { screen++ })('logout')
  assert.equal(screen, 0)
  assert.equal(keys(client).length, 3)
  assert.equal(client.getMutationCache().getAll().length, 1)
})
