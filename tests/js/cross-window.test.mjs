import test from 'node:test'
import assert from 'node:assert/strict'
import { QueryClient, QueryObserver } from '../../src/node_modules/@tanstack/query-core/build/modern/index.js'
import { createCrossWindow } from '../../src/src/utils/crossWindow.js'

const DATA = [['works', 1], ['customers', { page: 1 }], ['dashboard-stats'], ['quote', '5'], ['company']]
const LOCAL = [
  ['vault-status'], ['vault-fingerprint'], ['restore-job'], ['restore-job-error'], ['restore-job-finished'],
  ['restore-backups'], ['restore-sources'], ['license-status'], ['connection-status'], ['help'], ['changelog'], ['whats-new'],
]

const tick = () => new Promise((resolve) => setTimeout(resolve, 20))

let n = 0
function setup(t, { visible = true } = {}) {
  const name = `ftnc-test-${++n}`
  const open = () => {
    const client = new QueryClient()
    const channel = new BroadcastChannel(name)
    let sent = 0
    const post = channel.postMessage.bind(channel)
    channel.postMessage = (m) => { sent++; post(m) }
    const cw = createCrossWindow({ queryClient: client, channel, isVisible: () => visible })
    t.after(() => { channel.close(); client.clear() })
    return { client, cw, sent: () => sent }
  }
  return { a: open(), b: open() }
}

const stale = (client, key) => client.getQueryState(key).isInvalidated

test('a save marks the record data of the other window as old', async (t) => {
  const { a, b } = setup(t)
  DATA.forEach((key) => b.client.setQueryData(key, 1))
  a.client.setQueryData(['works', 1], 1)
  a.cw.afterMutation({ meta: undefined })
  await tick()
  DATA.forEach((key) => assert.equal(stale(b.client, key), true, String(key[0])))
  assert.equal(stale(a.client, ['works', 1]), false, 'the sender is left to its own refresh')
})

test('local state of the other window is left alone', async (t) => {
  const { a, b } = setup(t)
  LOCAL.forEach((key) => b.client.setQueryData(key, 1))
  a.cw.notify()
  await tick()
  LOCAL.forEach((key) => assert.equal(stale(b.client, key), false, key[0]))
})

test('the receiver never answers', async (t) => {
  const { a, b } = setup(t)
  b.client.setQueryData(['works', 1], 1)
  a.cw.notify()
  await tick()
  assert.equal(b.sent(), 0)
})

test('a write marked broadcast: false says nothing', async (t) => {
  const { a } = setup(t)
  a.cw.afterMutation({ meta: { broadcast: false } })
  assert.equal(a.sent(), 0)
})

test('the message carries no data', async (t) => {
  const { a } = setup(t)
  const seen = []
  const spy = new BroadcastChannel(`ftnc-test-${n}`)
  spy.onmessage = (e) => seen.push(e.data)
  t.after(() => spy.close())
  a.cw.notify()
  await tick()
  assert.deepEqual(seen, ['changed'])
})

for (const visible of [true, false]) {
  test(`a ${visible ? 'visible window asks again at once' : 'hidden window sends no request'}`, async (t) => {
    const { a, b } = setup(t, { visible })
    let calls = 0
    const observer = new QueryObserver(b.client, { queryKey: ['works'], queryFn: () => ++calls, staleTime: 30_000 })
    t.after(observer.subscribe(() => {}))
    await tick()
    a.cw.notify()
    await tick()
    assert.equal(calls, visible ? 2 : 1)
  })
}

test('without BroadcastChannel nothing happens', () => {
  const cw = createCrossWindow({ queryClient: new QueryClient(), channel: null })
  cw.notify()
  cw.afterMutation({})
})
