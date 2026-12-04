import { test } from 'node:test'
import assert from 'node:assert/strict'
import { parseStyle, isBoldWeight, isItalicStyle, hasUnderline, cleanHref, hasStrike, cleanTableStyle, pasteSettings, EDITOR_FORMATS } from '../../src/src/components/pasteClean.js'

test('parseStyle reads declarations, lower-cases names and ignores junk', () => {
  assert.deepEqual(parseStyle('Font-Weight: 700; color:red ;;margin'), { 'font-weight': '700', color: 'red' })
  assert.deepEqual(parseStyle('font-weight:bold !important'), { 'font-weight': 'bold' })
  assert.deepEqual(parseStyle(''), {})
  assert.deepEqual(parseStyle(null), {})
})

test('isBoldWeight: keywords and numeric weights from 600 up', () => {
  assert.equal(isBoldWeight('bold'), true)
  assert.equal(isBoldWeight('700'), true)
  assert.equal(isBoldWeight('600'), true)
  assert.equal(isBoldWeight('500'), false)
  assert.equal(isBoldWeight('normal'), false)
  assert.equal(isBoldWeight('400'), false)
  assert.equal(isBoldWeight(undefined), false)
})

test('isItalicStyle and hasUnderline read the style values', () => {
  assert.equal(isItalicStyle('italic'), true)
  assert.equal(isItalicStyle('oblique 10deg'), true)
  assert.equal(isItalicStyle('normal'), false)
  assert.equal(hasUnderline('underline'), true)
  assert.equal(hasUnderline('underline dotted red'), true)
  assert.equal(hasUnderline('none'), false)
  assert.equal(hasUnderline(undefined), false)
})

test('cleanHref keeps real addresses and drops unusable or dangerous ones', () => {
  assert.equal(cleanHref(' https://example.com/a '), 'https://example.com/a')
  assert.equal(cleanHref('mailto:a@b.it'), 'mailto:a@b.it')
  assert.equal(cleanHref('#_Toc123'), '')
  assert.equal(cleanHref(''), '')
  assert.equal(cleanHref(null), '')
  assert.equal(cleanHref('javascript:alert(1)'), '')
  assert.equal(cleanHref('  JaVa\tScript:alert(1)'), '')
  assert.equal(cleanHref('data:text/html,x'), '')
})

test('cleanHref unwraps the Google redirect used by Google Docs links', () => {
  assert.equal(
    cleanHref('https://www.google.com/url?q=https://example.com/portfolio&sa=D&source=editors&usg=x'),
    'https://example.com/portfolio',
  )
  assert.equal(cleanHref('https://www.google.com/url?sa=D'), 'https://www.google.com/url?sa=D')
  assert.equal(cleanHref('https://www.google.com/url?q=javascript:alert(1)'), 'https://www.google.com/url?q=javascript:alert(1)')
})

test('hasStrike reads the decoration value', () => {
  assert.equal(hasStrike('line-through'), true)
  assert.equal(hasStrike('underline line-through red'), true)
  assert.equal(hasStrike('underline'), false)
  assert.equal(hasStrike(undefined), false)
})

test('cleanTableStyle keeps shape and borders, never a colour', () => {
  assert.equal(cleanTableStyle('width: 100%; border-collapse: collapse; padding-left: 4px; vertical-align: top; text-align: center'),
    'width: 100%; border-collapse: collapse; padding-left: 4px; vertical-align: top; text-align: center')
  assert.equal(cleanTableStyle('border: 1px solid #ff0000'), 'border: 1px solid')
  assert.equal(cleanTableStyle('border-top: thin dashed rgb(1, 2, 3)'), 'border-top: thin dashed')
  assert.equal(cleanTableStyle('border: 0.5pt solid windowtext'), 'border: 0.5pt solid')
  assert.equal(cleanTableStyle('border-color: red; background-color: yellow; color: blue; font-size: 30px; font-family: Arial; margin: 3px'), '')
  assert.equal(cleanTableStyle('width: url(x); height: expression(1)'), '')
  assert.equal(cleanTableStyle(null), '')
})

test('pasteSettings lets the table styles reach the clean-up only where tables are kept', () => {
  assert.match(pasteSettings({ allowTables: true }).paste_webkit_styles, /border-collapse/)
  assert.doesNotMatch(pasteSettings({ allowTables: false }).paste_webkit_styles, /border/)
})

test('the editor buttons write u and s, and still recognise the old styled span', () => {
  assert.equal(EDITOR_FORMATS.underline[0].inline, 'u')
  assert.equal(EDITOR_FORMATS.strikethrough[0].inline, 's')
  assert.equal(EDITOR_FORMATS.underline[1].styles.textDecoration, 'underline')
})
