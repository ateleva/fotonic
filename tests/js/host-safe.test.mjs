import { test } from 'node:test'
import assert from 'node:assert/strict'
import { hostSafe } from '../../src/src/utils/hostSafe.js'

const override = { method: 'POST', headers: { 'X-HTTP-Method-Override': 'GET' } }

test('in the web app the list of customers is asked as a POST that WordPress reads as GET', () => {
  for (const path of ['customers', 'customers?search=a&per_page=20']) {
    assert.deepEqual(hostSafe(path, {}, true), override)
  }
})

test('everything else, and wp-admin, stay as they are', () => {
  const create = { method: 'POST', body: '{}' }
  assert.equal(hostSafe('customers', create, true), create)
  for (const [path, app] of [['customers', false], ['customers/5', true], ['collaborators', true]]) {
    const options = {}
    assert.equal(hostSafe(path, options, app), options)
  }
})
