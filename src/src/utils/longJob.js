// Tells whether a running job (restore, encryption of existing data) is likely to last more than the 15 minutes of
// the inactivity limit, from its real pace. Only then the screen asks the person to keep an eye on it.

const LONG_MS = 15 * 60 * 1000
const MIN_SAMPLE_MS = 30 * 1000
const SLOW_SAMPLE_MS = 90 * 1000
const ALREADY_LONG_MS = 12 * 60 * 1000

export function createLongJobEstimator() {
  let first = null
  let base = null // Where the pace is measured from: a first step that shows no progress (safety backup) does not count.
  let long = false
  return {
    update({ percent = 0, etaSeconds = null, now = Date.now() }) {
      if (!first) first = { at: now, percent }
      if (percent <= first.percent) base = { at: now, percent: first.percent }
      if (long) return true
      const elapsed = now - first.at
      const sample = now - base.at
      const gained = percent - base.percent
      if (typeof etaSeconds === 'number') long = elapsed >= MIN_SAMPLE_MS && elapsed + etaSeconds * 1000 > LONG_MS
      else if (elapsed >= ALREADY_LONG_MS && percent < 100) long = true
      // The percentage is a whole number: one step in half a minute says too little.
      else if ((gained >= 2 && sample >= MIN_SAMPLE_MS) || (gained >= 1 && sample >= SLOW_SAMPLE_MS)) {
        long = elapsed + ((100 - percent) * sample) / gained > LONG_MS
      }
      return long
    },
  }
}
