import test from 'node:test'
import assert from 'node:assert/strict'
import { recordAction } from '../../src/src/utils/recordSync.js'

const base = { title: 'Anna', owner_id: 4, people: [{ phone: '333' }] }
const next = { ...base, title: 'Anna e Luca' }
const action = (over = {}) => recordAction({ sameRecord: true, base, next, current: base, dirty: false, ...over })

test('the first copy, or another record, is loaded without a word', () => {
  assert.equal(action({ sameRecord: false, dirty: true }), 'load')
})
test('a copy with the same values changes nothing, edits included', () => {
  assert.equal(action({ next: structuredClone(base), current: next, dirty: true }), 'none')
})
test('an untouched form takes the new copy and says so', () => {
  assert.equal(action(), 'update')
})
test('a form with edits keeps them and asks', () => {
  assert.equal(action({ current: { ...base, title: 'Mario' }, dirty: true }), 'ask')
})
test('a copy equal to what the form holds (its own save) is taken without a word', () => {
  assert.equal(action({ current: structuredClone(next), dirty: true }), 'load')
})
test('a locked Vault copy never replaces text already read', () => {
  const locked = { ...base, people: [{ phone: null }] }
  assert.equal(action({ next: locked }), 'none')
  assert.equal(action({ next: locked, dirty: true }), 'none')
})
test('a number going to null is a real change, not a locked copy', () => {
  assert.equal(action({ next: { ...base, owner_id: null } }), 'update')
})
test('row keys made by the form are not a difference', () => {
  const rows = (k) => ({ deliveries: [{ _key: k, id: 'a' }] })
  assert.equal(recordAction({ sameRecord: true, base: rows(1), next: rows(2), current: rows(1), dirty: true }), 'none')
})
test('a form that keeps no dirty flag is compared with what it was loaded with', () => {
  assert.equal(action({ dirty: undefined }), 'update')
  assert.equal(action({ dirty: undefined, current: { ...base, title: 'Mario' } }), 'ask')
})
