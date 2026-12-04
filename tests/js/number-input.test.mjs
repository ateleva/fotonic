// Run: node --test tests/js/number-input.test.mjs (from the plugin root). Reading and checking typed numbers.
import { test } from 'node:test'
import assert from 'node:assert/strict'
import { readFileSync } from 'node:fs'
import { readNumber, readTyped, checkNumber, showNumber, stepNumber, numberLimits } from '../../src/src/utils/numberInput.js'

const cases = JSON.parse(readFileSync(new URL('../fixtures/number-cases.json', import.meta.url), 'utf8'))

test('readNumber: what is typed or pasted becomes a dot string, or stays as it is', () => {
  for (const [typed, read] of cases.read) assert.equal(readNumber(typed), read, JSON.stringify(typed))
})

test('readNumber while editing a shown value: the separator the field wrote stays the decimal one', () => {
  for (const [typed, kept, read] of cases.edit) assert.equal(readNumber(typed, kept), read, `${typed} ${kept}`)
  // A saved 12.345 shown as "12,345" must not become twelve thousand when it is touched.
  assert.equal(readNumber(showNumber('12.345', { pad: 2, decimalSep: ',' }), ','), '12.345')
})

test('readTyped: the separator of the site is the decimal one, decimals in excess are cut (never rounded)', () => {
  for (const [typed, decimalSep, decimals, read] of cases.typed) {
    assert.equal(readTyped(typed, { decimalSep, decimals }), read, `${typed} ${decimalSep} ${decimals}`)
  }
})

test('checkNumber', () => {
  for (const [value, limits, required, out] of cases.check) {
    assert.equal(checkNumber(value, { ...numberLimits[limits], required }), out, `${JSON.stringify(value)} ${limits}`)
  }
  assert.equal(checkNumber(Infinity, numberLimits.amount), 'unreadable')
})

test('stepNumber: one whole unit, never outside the limits', () => {
  for (const [value, delta, limits, out] of cases.step) {
    assert.equal(stepNumber(value, delta, numberLimits[limits]), out, `${JSON.stringify(value)} ${delta} ${limits}`)
  }
})

test('showNumber', () => {
  for (const [value, pad, decimalSep, out] of cases.show) {
    assert.equal(showNumber(value, { pad, decimalSep }), out, JSON.stringify(value))
  }
})

test('numberLimits', () => {
  assert.deepEqual(numberLimits, {
    amount: { min: 0, max: 999999.99, decimals: 2 },
    expense: { min: 0.01, max: 999999.99, decimals: 2 },
    percent: { min: 0, max: 100, decimals: 2 },
    count: { min: 0, max: 999999, decimals: 0 },
    gb: { min: 0, max: 999999.99, decimals: 2 },
    digits: { min: 1, max: 8, decimals: 0 },
    offsetDays: { min: 0, max: 999, decimals: 0 },
    backupDays: { min: 1, max: 30, decimals: 0 },
    backupKeep: { min: 1, max: 10, decimals: 0 },
    rows: { min: 1, max: 24, decimals: 0 },
    cols: { min: 1, max: 8, decimals: 0 },
  })
})
