// Run: node tests/js/shots-history.test.mjs
import { filterHistory, historyTotals, hasPhoto, hasVideo } from '../../src/src/utils/shotsHistory.js'

let failures = 0
const eq = (label, expected, actual) => {
  const e = JSON.stringify(expected), a = JSON.stringify(actual)
  if (e !== a) { failures++; console.log(`  FAIL ${label}\n       expected: ${e}\n       actual:   ${a}`) }
}
const row = (id, shots_taken, shots_delivered, video_gb, video_minutes) => ({ id, shots_taken, shots_delivered, video_gb, video_minutes })
const rows = [row(1, 100, 20, null, null), row(2, null, null, 0.1, null), row(3, 0, null, 0.2, 5), row(4, null, null, null, 0)]
const ids = (kind) => filterHistory(rows, kind).map((r) => r.id)

eq('all keeps every row', [1, 2, 3, 4], ids('all'))
eq('photo: any photo number, 0 counts', [1, 3], ids('photo'))
eq('video: any video number, 0 counts', [2, 3, 4], ids('video'))
eq('a work with both is in both', [true, true], [hasPhoto(rows[2]), hasVideo(rows[2])])
eq('totals, GB without float noise', { works: 4, taken: 100, delivered: 20, gb: 0.3, minutes: 5 }, historyTotals(rows))
eq('empty list', { works: 0, taken: 0, delivered: 0, gb: 0, minutes: 0 }, historyTotals([]))

console.log(failures ? `${failures} failure(s)` : 'all passed')
process.exit(failures ? 1 : 0)
