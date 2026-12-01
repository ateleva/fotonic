// The "Quick choice" select of the restore comparison shows what applies to the whole group. Run: node tests/js/restore-bulk.test.mjs
globalThis.window = { FotonicApp: {} }
const { bulkValue, resolveBulk } = await import('../../src/src/features/restore/restoreChoices.js')

let failures = 0
const eq = (label, expected, actual) => {
  if (JSON.stringify(expected) !== JSON.stringify(actual)) { failures++; console.log(`  FAIL ${label}: expected ${JSON.stringify(expected)}, got ${JSON.stringify(actual)}`) }
}
const options = ['keep', 'backup', 'copy', 'skip'].map((value) => ({ value }))
const item = (id, status = 'different', candidates = []) => ({ dataset: 'ftnc_memory_card', backup_id: id, status, candidates })
const key = (i) => `${i.dataset}:${i.backup_id}`
const all = (items, bulk) => Object.fromEntries(items.map((i) => [key(i), resolveBulk(i, bulk)]))
const two = [item(1), item(2)]

eq('untouched different records are kept', 'keep', bulkValue(two, {}, options))
for (const bulk of ['backup', 'copy', 'skip']) eq(`all set to ${bulk}`, bulk, bulkValue(two, all(two, bulk), options))
eq('mixed choices show nothing', '', bulkValue(two, { ...all(two, 'backup'), [key(two[0])]: 'keep' }, options))
const maybe = [item(3, 'possible', [{ id: 7 }]), item(4, 'possible', [{ id: 8 }])]
eq('possible records without a choice show nothing', '', bulkValue(maybe, {}, options))
eq('possible records set together', 'backup', bulkValue(maybe, all(maybe, 'backup'), options))
eq('another candidate picked by hand is not the quick choice', '', bulkValue(maybe, { ...all(maybe, 'keep'), [key(maybe[0])]: 'keep:99' }, options))

console.log(failures ? `${failures} failure(s)` : 'all passed')
process.exit(failures ? 1 : 0)
