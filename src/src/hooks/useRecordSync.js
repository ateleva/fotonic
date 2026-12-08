import { createElement, useCallback, useEffect, useLayoutEffect, useRef, useState } from 'react'
import RecordSyncBar from '../components/RecordSyncBar'
import { recordAction } from '../utils/recordSync'

// Fills a react-hook-form record form, and refills it without ever dropping edits that are not saved.
// `toValues(record)` gives the form values of a record. Returns `bar` (render it) and `version`, which grows each
// time the form is filled: a form without react-hook-form passes its own setter as `reset`, leaves `isDirty` out and
// restarts its dirty check on `version`. Also used by Eleva CRM Pro (window.FotonicShared), so keep this signature.
export default function useRecordSync({ record, toValues, reset, getValues, isDirty }) {
  const loaded = useRef(null) // { id, values } of the copy the form was filled with
  const form = useRef({})
  useLayoutEffect(() => { form.current = { toValues, reset, getValues, isDirty } })
  const [notice, setNotice] = useState(null) // null | { id, reload: function or null }

  const [version, setVersion] = useState(0)

  const take = useCallback((id, values) => {
    loaded.current = { id, values }
    form.current.reset(values)
    setVersion((n) => n + 1)
  }, [])

  useEffect(() => {
    if (!record) return
    const id = String(record.id)
    const next = form.current.toValues(record)
    const had = loaded.current
    const action = recordAction({
      sameRecord: had?.id === id,
      base: had?.values,
      next,
      current: form.current.getValues(),
      dirty: form.current.isDirty,
    })
    if (action === 'load' || action === 'update') take(id, next)
    if (action !== 'none') {
      const reload = () => { take(id, next); setNotice(null) }
      setNotice(action === 'load' ? null : { id, reload: action === 'ask' ? reload : null })
    }
  }, [record, take])

  const close = useCallback(() => setNotice(null), [])

  const shown = notice && record && notice.id === String(record.id)
  const bar = shown ? createElement(RecordSyncBar, { ask: !!notice.reload, onReload: notice.reload, onClose: close }) : null
  return { bar, version }
}
