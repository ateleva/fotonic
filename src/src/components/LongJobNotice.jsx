import { useEffect, useRef, useState } from 'react'
import { createLongJobEstimator } from '../utils/longJob'
import { __ } from '../utils/i18n'

/** Mount it while a job runs. It stays empty unless the job looks likely to last more than 15 minutes. */
export default function LongJobNotice({ percent, etaSeconds = null, className = '' }) {
  const [estimator] = useState(createLongJobEstimator)
  const [long, setLong] = useState(false)
  const latest = useRef({ percent, etaSeconds })
  useEffect(() => { latest.current = { percent, etaSeconds } }, [percent, etaSeconds])

  useEffect(() => {
    const look = () => setLong(estimator.update(latest.current))
    look()
    const timer = setInterval(look, 5000)
    return () => clearInterval(timer)
  }, [estimator])

  if (!long) return null
  return (
    <p role="status" className={'rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-700 ' + className}>
      {__('This may take more than 15 minutes. Stay near the computer and check that it keeps going: keep this tab open and do not let the computer go to sleep.', 'eleva-crm-for-photographers')}
    </p>
  )
}
