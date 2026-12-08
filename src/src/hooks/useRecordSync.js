import { createElement, useCallback, useEffect, useLayoutEffect, useRef, useState } from 'react'
import RecordSaveDialog from '../components/RecordSaveDialog'
import RecordSyncBar from '../components/RecordSyncBar'
import { losesText, recordAction, sameCopy } from '../utils/recordSync'

// Fills a react-hook-form record form, and refills it without ever dropping edits that are not saved.
// `toValues(record)` gives the form values of a record. Returns `bar` (render it) and `version`, which grows each
// time the form is filled: a form without react-hook-form passes its own setter as `reset`, leaves `isDirty` out and
// restarts its dirty check on `version`. Also used by Eleva CRM Pro (window.FotonicShared), so keep this signature.
//
// Save check: `save(send, done)` calls `send(rev)` with the counter of the copy the form holds (the request sends it
// as `_rev`) and then `done()`. When the site refuses, `bar` shows the dialog; `refetch` (the record query's) is what
// its Reload reads. A refused save rejects: the form hides that error with `stoppedSave()`.
export default function useRecordSync({ record, toValues, reset, getValues, isDirty, refetch }) {
  const loaded = useRef(null) // { id, values, rev, record } of the copy the form was filled with
  const form = useRef({})
  useLayoutEffect(() => { form.current = { toValues, reset, getValues, isDirty, refetch } })
  const [notice, setNotice] = useState(null) // null | { id, reload: function or null }

  const [version, setVersion] = useState(0)
  const [stopped, setStopped] = useState(null) // a refused save: { id, gone } or { id, overwrite, reload, problem }

  // Grows when the dialog is closed or a new save starts: a Reload still waiting then must not replace anything.
  const asked = useRef(0)

  const take = useCallback((values, record) => {
    loaded.current = { id: String(record.id), values, rev: record._rev, record }
    form.current.reset(values)
    setVersion((n) => n + 1)
  }, [])

  useEffect(() => {
    if (!record) return
    const id = String(record.id)
    const next = form.current.toValues(record)
    const had = loaded.current
    // Asked of the records as read: `toValues` turns the null of an unreadable text into ''.
    const locked = had?.id === id && losesText(had.record, record)
    const action = locked ? 'none' : recordAction({
      sameRecord: had?.id === id,
      base: had?.values,
      next,
      current: form.current.getValues(),
      dirty: form.current.isDirty,
    })
    if (action === 'load' || action === 'update') take(next, record)
    // Same content under a newer counter: take the counter, or the next save would be refused for nothing.
    // Never from a copy with a locked Vault, whose content differs.
    else if (action === 'none' && !locked && sameCopy(had.values, next)) had.rev = record._rev
    if (action !== 'none') {
      const reload = () => { take(next, record); setNotice(null) }
      setNotice(action === 'load' ? null : { id, reload: action === 'ask' ? reload : null })
    }
  }, [record, take])

  const close = useCallback(() => setNotice(null), [])

  const reloadStopped = useCallback(async () => {
    const turn = ++asked.current
    const failed = (problem) => setStopped((state) => state && { ...state, problem }) // The dialog stays and says why.
    // Offline the request would wait for the connection and replace the form much later: say so now.
    if (!navigator.onLine) return failed('unread')
    // A failed refetch still resolves, with the last copy read as `data`: that one must not be taken.
    const { data, isError } = (await form.current.refetch?.()) ?? {}
    if (turn !== asked.current) return
    if (isError || !data) return failed('unread')
    const next = form.current.toValues(data)
    if (losesText(loaded.current?.record, data)) return failed('locked') // Never in place of what was read.
    take(next, data)
    setNotice(null)
    setStopped(null)
  }, [take])

  const save = useCallback(async function attempt(send, done, rev = loaded.current?.rev) {
    const id = loaded.current?.id
    asked.current++
    setStopped(null)
    let answer
    try {
      answer = await send(rev)
    } catch (error) {
      if (error?.code === 'ftnc_changed') {
        // The form shows any other error of this second try; a new refusal opens the dialog again.
        const overwrite = () => { attempt(send, done, error.data?.rev).catch(() => {}) }
        setStopped({ id, overwrite, reload: reloadStopped })
      } else if (error?.status === 404) {
        setStopped({ id, gone: true })
      }
      throw error
    }
    if (loaded.current && answer?._rev != null) loaded.current.rev = answer._rev
    done?.(answer)
  }, [reloadStopped])

  const here = (state) => state && record && state.id === String(record.id)
  let bar = null
  if (here(stopped)) {
    bar = createElement(RecordSaveDialog, { gone: stopped.gone, problem: stopped.problem, onOverwrite: stopped.overwrite, onReload: stopped.reload, onClose: () => { asked.current++; setStopped(null) } })
  } else if (here(notice)) {
    bar = createElement(RecordSyncBar, { ask: !!notice.reload, onReload: notice.reload, onClose: close })
  }
  return { bar, version, save }
}
