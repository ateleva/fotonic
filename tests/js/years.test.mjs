// Run: node --test tests/js/years.test.mjs (from the plugin root). The year the Works list opens on.
import { test } from 'node:test'
import assert from 'node:assert/strict'
import { pickDefaultYear, listYear, yearOptions, waitingForRows } from '../../src/src/utils/years.js'

test('the current year when it has works', () => {
  assert.equal(pickDefaultYear(['2026', '2025'], 2026), '2026')
})

test('the nearest year when the current one is empty', () => {
  assert.equal(pickDefaultYear(['2025', '2023'], 2026), '2025')
  assert.equal(pickDefaultYear(['2028'], 2026), '2028')
})

test('a tie goes to the past year', () => {
  assert.equal(pickDefaultYear(['2027', '2025'], 2026), '2025')
})

test('no years at all: the current year', () => {
  assert.equal(pickDefaultYear([], 2026), '2026')
  assert.equal(pickDefaultYear(undefined, 2026), '2026')
})

// The list asks for its works without waiting for the years: until they arrive it assumes the current year.
test('the list year: the choice wins, then the default, then the current year while the years load', () => {
  assert.equal(listYear('', ['2025'], 2026), '')
  assert.equal(listYear('2024', ['2025'], 2026), '2024')
  assert.equal(listYear(null, ['2025'], 2026), '2025')
  assert.equal(listYear(null, undefined, 2026), '2026')
})

test('the year menu always holds the year on screen, also before the years arrive', () => {
  assert.deepEqual(yearOptions(undefined, '2026'), ['2026'])
  assert.deepEqual(yearOptions(['2025', '2023'], '2025'), ['2025', '2023'])
  assert.deepEqual(yearOptions(['2027', '2025'], '2026'), ['2027', '2026', '2025'])
  assert.deepEqual(yearOptions(['2025'], ''), ['2025'])
})

test('no "no works" message while an empty result may still be replaced', () => {
  const base = { choice: null, years: ['2025'], yearsFailed: false, total: 0, stale: false }
  assert.equal(waitingForRows({ ...base, years: undefined }), true, 'guessed year, years not here yet')
  assert.equal(waitingForRows({ ...base, stale: true }), true, 'empty rows of the previous request still on screen')
  assert.equal(waitingForRows(base), false, 'a real empty result')
  assert.equal(waitingForRows({ ...base, years: undefined, yearsFailed: true }), false, 'the years cannot be read')
  assert.equal(waitingForRows({ ...base, years: undefined, choice: '2026' }), false, 'the person chose the year')
  assert.equal(waitingForRows({ ...base, years: undefined, total: 3 }), false, 'there are rows to show')
})
