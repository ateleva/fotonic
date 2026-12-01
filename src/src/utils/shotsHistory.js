// The Photo & Video History list: which works each filter shows, and their totals. A 0 was typed, so it counts.
const filled = (v) => v !== null && v !== undefined

export const hasPhoto = (row) => filled(row.shots_taken) || filled(row.shots_delivered)
export const hasVideo = (row) => filled(row.video_gb) || filled(row.video_minutes)

/** @param {'all'|'photo'|'video'} kind */
export function filterHistory(rows, kind) {
  if (kind === 'photo') return rows.filter(hasPhoto)
  if (kind === 'video') return rows.filter(hasVideo)
  return rows
}

export function historyTotals(rows) {
  const sum = (key) => rows.reduce((total, row) => total + Number(row[key] ?? 0), 0)
  return {
    works: rows.length,
    taken: sum('shots_taken'),
    delivered: sum('shots_delivered'),
    gb: Math.round(sum('video_gb') * 100) / 100,
    minutes: sum('video_minutes'),
  }
}
