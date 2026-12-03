// Run: node --test tests/js/auth-headers.test.mjs (from the plugin root). The headers that authenticate a request.
import { test } from 'node:test'
import assert from 'node:assert/strict'
import { authHeaders } from '../../src/src/utils/authHeaders.js'

test('by default: the WordPress REST nonce', () => {
  globalThis.window = { FotonicApp: { nonce: 'abc' } }
  assert.deepEqual(authHeaders(), { 'X-WP-Nonce': 'abc' })
})

test('no app data: an empty nonce, as before', () => {
  globalThis.window = {}
  assert.deepEqual(authHeaders(), { 'X-WP-Nonce': '' })
})

test('a provider replaces the headers', () => {
  globalThis.window = { FotonicApp: { nonce: 'abc' }, FotonicAuth: { headers: () => ({ 'X-Custom': '1' }) } }
  assert.deepEqual(authHeaders(), { 'X-Custom': '1' })
})

test('the provider is asked on every request', () => {
  let n = 0
  globalThis.window = { FotonicAuth: { headers: () => ({ 'X-Custom': String(++n) }) } }
  assert.deepEqual(authHeaders(), { 'X-Custom': '1' })
  assert.deepEqual(authHeaders(), { 'X-Custom': '2' })
})

test('FotonicAuth without a function: the default', () => {
  globalThis.window = { FotonicApp: { nonce: 'abc' }, FotonicAuth: { headers: 'nope' } }
  assert.deepEqual(authHeaders(), { 'X-WP-Nonce': 'abc' })
})
