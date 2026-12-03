/**
 * The year a list opens on: the current year when some work is in it, otherwise the nearest year that has
 * works (a tie goes to the earlier year). No year at all: the current one.
 *
 * @param {string[]} years       Years that have at least one work, as strings.
 * @param {number}   currentYear Today's year.
 * @returns {string}
 */
export function pickDefaultYear(years, currentYear) {
  const now = String(currentYear)
  const list = (years ?? []).map(String).filter((y) => /^\d{4}$/.test(y))
  if (list.length === 0 || list.includes(now)) return now
  let best = list[0]
  for (const y of list) {
    const d = Math.abs(Number(y) - currentYear)
    const bd = Math.abs(Number(best) - currentYear)
    if (d < bd || (d === bd && Number(y) < Number(best))) best = y
  }
  return best
}

/**
 * The year the list shows: the person's choice ('' = every year), otherwise the default one. While the years are
 * still loading the current year is assumed, so the works can be asked for at once.
 */
export function listYear(choice, years, currentYear) {
  if (choice !== null) return choice
  return years ? pickDefaultYear(years, currentYear) : String(currentYear)
}

/** The years of the menu, newest first. The one on screen is always among them. */
export function yearOptions(years, shown) {
  const list = years ?? []
  return shown && !list.includes(shown) ? [...list, shown].sort().reverse() : list
}

/**
 * An empty result that may still be replaced: the year is a guess and the years are not here yet, or the rows on
 * screen belong to the previous request. The list keeps loading instead of saying there are no works.
 */
export function waitingForRows({ choice, years, yearsFailed, total, stale }) {
  if (total !== 0) return false
  return stale || (choice === null && !years && !yearsFailed)
}
