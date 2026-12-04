import test from 'node:test'
import assert from 'node:assert/strict'
import { createIdleSession, IDLE_LOCK_MS, IDLE_WARN_MS, TOUCH_EVERY_MS } from '../../src/src/utils/idleSession.js'

const MIN = 60000

function setup(storage = memory()) {
  const clock = { t: 1_000_000_000 }
  const make = () => createIdleSession({ storage, now: () => clock.t, scope: 'site' })
  return { clock, make, storage }
}
function memory() {
  const m = new Map()
  return { getItem: (k) => (m.has(k) ? m.get(k) : null), setItem: (k, v) => m.set(k, String(v)) }
}

test('active, then warning at 13 minutes, then expired at 15', () => {
  const { clock, make } = setup()
  const s = make(); s.start()
  clock.t += IDLE_WARN_MS - 1
  assert.equal(s.state(), 'active')
  clock.t += 1
  assert.equal(s.state(), 'warn')
  clock.t += IDLE_LOCK_MS - IDLE_WARN_MS
  assert.equal(s.state(), 'expired')
})

test('mouse and keys count while active, not while the warning is up', () => {
  const { clock, make } = setup()
  const s = make(); s.start()
  clock.t += 5 * MIN
  assert.equal(s.passive(), 'active')
  assert.equal(s.idleMs(), 0)
  clock.t += 14 * MIN
  assert.equal(s.passive(), 'warn')
  assert.equal(s.idleMs(), 14 * MIN)
})

test('the first event after a gap of 15 minutes or more (sleep) expires, it does not reset', () => {
  const { clock, make } = setup()
  const s = make(); s.start()
  clock.t += 16 * MIN
  assert.equal(s.passive(), 'expired')
  assert.equal(s.state(), 'expired')
  assert.equal(s.keep(), false)
  assert.equal(s.state(), 'expired')
})

test('the button and long jobs count even while the warning is up', () => {
  const { clock, make } = setup()
  const s = make(); s.start()
  clock.t += 14 * MIN
  assert.equal(s.keep(), true)
  assert.equal(s.state(), 'active')
})

test('tabs of one browser share activity', () => {
  const { clock, make } = setup()
  const idle = make(), busy = make()
  idle.start(); busy.start()
  for (let i = 0; i < 20; i++) { clock.t += MIN; busy.passive() }
  assert.equal(idle.state(), 'active')
})

test('another site on the same origin does not share it', () => {
  const { clock, storage } = setup()
  const a = createIdleSession({ storage, now: () => clock.t, scope: 'a' })
  const b = createIdleSession({ storage, now: () => clock.t, scope: 'b' })
  a.start(); b.start()
  clock.t += 14 * MIN
  b.keep()
  assert.equal(a.state(), 'warn')
})

test('touch: at once after a start, then at most every 30 s and only after activity, one tab for all', () => {
  const { clock, make } = setup()
  const a = make(), b = make()
  a.start()
  assert.equal(a.claimTouch(), 0)
  assert.equal(b.claimTouch(), null)
  clock.t += TOUCH_EVERY_MS * 2
  assert.equal(a.claimTouch(), null, 'no activity since the last one')
  a.passive()
  clock.t += 4000
  assert.equal(b.claimTouch(), 4000, 'seconds of idle are reported as milliseconds')
  assert.equal(a.claimTouch(), null)
  clock.t += 2000
  a.passive()
  assert.equal(a.claimTouch(), null, 'too soon')
  clock.t += TOUCH_EVERY_MS
  assert.notEqual(a.claimTouch(), null)
})

test('a failed touch is sent again', () => {
  const { clock, make } = setup()
  const s = make(); s.start()
  assert.notEqual(s.claimTouch(), null)
  s.releaseTouch()
  clock.t += 5000
  assert.notEqual(s.claimTouch(), null)
})

test('storage that throws falls back to memory', () => {
  const broken = { getItem() { throw new Error('no') }, setItem() { throw new Error('no') } }
  const { clock, make } = setup(broken)
  const s = make(); s.start()
  clock.t += 14 * MIN
  assert.equal(s.state(), 'warn')
})

test('two scopes on one storage: activity and reports of one never count for the other', () => {
  const clock = { t: 1_000_000_000 }
  const storage = memory()
  const make = (scope) => createIdleSession({ storage, now: () => clock.t, scope })
  const admin = make('site'), app = make('app:site')
  admin.start()
  app.start()
  clock.t += 14 * MIN
  app.keep()
  assert.equal(admin.idleMs(), 14 * MIN)
  assert.equal(admin.claimTouch(), 14 * MIN)
  assert.equal(app.claimTouch(), 0)
})
