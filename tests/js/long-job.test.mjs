import test from 'node:test'
import assert from 'node:assert/strict'
import { createLongJobEstimator } from '../../src/src/utils/longJob.js'

const S = 1000
const run = (points, eta) => {
  const e = createLongJobEstimator()
  return points.map(([sec, percent]) => e.update({ percent, etaSeconds: eta, now: sec * S }))
}

test('a quick job never warns', () => {
  assert.deepEqual(run([[0, 0], [30, 20], [60, 40], [150, 99]]), [false, false, false, false])
})

test('a slow job warns once the pace says more than 15 minutes in total', () => {
  assert.deepEqual(run([[0, 0], [10, 0], [40, 2]]), [false, false, true])
})

test('too early to tell: nothing in the first 30 seconds', () => {
  assert.deepEqual(run([[0, 0], [20, 0]], 5000), [false, false])
})

test('the server estimate is used when there is one', () => {
  assert.deepEqual(run([[0, 5], [40, 6]], 1000), [false, true])
  assert.deepEqual(run([[0, 5], [40, 6]], 100), [false, false])
})

test('one percent in a short time is not enough to judge, but it is after 90 seconds', () => {
  assert.deepEqual(run([[0, 0], [31, 1], [91, 1]]), [false, false, true])
})

test('a long first step without progress does not by itself mean a long job', () => {
  assert.deepEqual(run([[0, 0], [200, 0], [205, 0], [240, 10]]), [false, false, false, false])
})

test('with a server estimate, 12 minutes in with one left is not a long job', () => {
  assert.deepEqual(run([[0, 0], [720, 90]], 60), [false, false])
})

test('a job already running for 12 minutes warns, and the warning stays', () => {
  assert.deepEqual(run([[0, 0], [720, 90], [730, 99]]), [false, true, true])
})
