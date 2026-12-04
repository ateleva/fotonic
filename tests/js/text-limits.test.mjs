// Run: node --test tests/js/text-limits.test.mjs (from the plugin root). Titles and names up to 200 characters.
import { test } from 'node:test'
import assert from 'node:assert/strict'
import { TITLE_MAX, tooLong, tooLongMessage } from '../../src/src/utils/textLimits.js'

test('characters are counted as the server counts them (code points)', () => {
  assert.equal(TITLE_MAX, 200)
  assert.equal(tooLong('📷'.repeat(200)), false)
  assert.equal(tooLong('a'.repeat(200)), false)
  assert.equal(tooLong('a'.repeat(201)), true)
  assert.equal(tooLong('📷'.repeat(201)), true)
})

test('a value that is missing or unreadable is not long', () => {
  assert.equal(tooLong(null), false)
  assert.equal(tooLong(undefined), false)
  assert.equal(tooLong(''), false)
})

test('another limit', () => {
  assert.equal(tooLong('abcd', 3), true)
})

test('the sentence names the limit', () => {
  assert.equal(tooLongMessage(), 'Use at most 200 characters.')
})
