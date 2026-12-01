import { useState } from 'react'
import { Link } from 'react-router-dom'
import { AlertTriangle } from 'lucide-react'
import { useShotsHistory } from '../../api/backup-locations'
import Table from '../../components/Table'
import Spinner from '../../components/Spinner'
import Pagination from '../../components/Pagination'
import { usePagedItems } from '../../utils/pagination'
import { formatDate } from '../../utils/date'
import { filterHistory, historyTotals } from '../../utils/shotsHistory'
import FilterPills from './FilterPills'
import { __ } from '../../utils/i18n'

const fmt = (n) => (n == null
  ? null
  : Number(n).toLocaleString((window.FotonicApp?.locale ?? 'en_US').replace('_', '-')))

export default function ShotsHistory() {
  const [year, setYear] = useState('')
  const [kind, setKind] = useState('all')
  const { data, isLoading } = useShotsHistory(year)
  const allRows = data?.data ?? []
  const kindRows = filterHistory(allRows, kind)
  const paged = usePagedItems(kindRows)
  const rows = paged.pageItems
  const years = data?.years ?? []
  const totals = historyTotals(kindRows)
  const showPhoto = kind !== 'video'
  const showVideo = kind !== 'photo'

  const dash = <span className="text-gray-400">-</span>

  const filters = [
    { key: 'all', label: __('All', 'eleva-crm-for-photographers'), count: allRows.length },
    { key: 'photo', label: __('Photo', 'eleva-crm-for-photographers'), count: filterHistory(allRows, 'photo').length },
    { key: 'video', label: __('Video', 'eleva-crm-for-photographers'), count: filterHistory(allRows, 'video').length },
  ]

  const photoColumns = [
    {
      key: 'shots_taken',
      label: __('Shots taken', 'eleva-crm-for-photographers'),
      render: (row) => fmt(row.shots_taken) ?? dash,
    },
    {
      key: 'shots_delivered',
      label: __('Photos delivered', 'eleva-crm-for-photographers'),
      render: (row) => {
        const over = row.shots_taken != null && row.shots_delivered != null && row.shots_delivered > row.shots_taken
        return (
          <span className="inline-flex items-center gap-1.5">
            {fmt(row.shots_delivered) ?? dash}
            {over && (
              <span
                className="inline-flex text-amber-600"
                role="img"
                title={__('More photos delivered than taken. Check the two numbers in the work.', 'eleva-crm-for-photographers')}
                aria-label={__('More photos delivered than taken. Check the two numbers in the work.', 'eleva-crm-for-photographers')}
              >
                <AlertTriangle size={14} />
              </span>
            )}
          </span>
        )
      },
    },
  ]

  const videoColumns = [
    {
      key: 'video_gb',
      label: __('Video (GB)', 'eleva-crm-for-photographers'),
      render: (row) => fmt(row.video_gb) ?? dash,
    },
    {
      key: 'video_minutes',
      label: __('Video (minutes)', 'eleva-crm-for-photographers'),
      render: (row) => fmt(row.video_minutes) ?? dash,
    },
  ]

  const columns = [
    {
      key: 'title',
      label: __('Work', 'eleva-crm-for-photographers'),
      render: (row) => (
        <Link to={`/works/${row.id}`} className="font-medium text-fotonic-primary underline hover:opacity-80">
          {row.title || __('(no title)', 'eleva-crm-for-photographers')}
        </Link>
      ),
    },
    {
      key: 'event_date',
      label: __('Date', 'eleva-crm-for-photographers'),
      render: (row) => formatDate(row.event_date),
    },
    ...(showPhoto ? photoColumns : []),
    ...(showVideo ? videoColumns : []),
  ]

  const totalItems = [
    { label: __('Works', 'eleva-crm-for-photographers'), value: totals.works },
    ...(showPhoto ? [
      { label: __('Shots taken', 'eleva-crm-for-photographers'), value: totals.taken },
      { label: __('Photos delivered', 'eleva-crm-for-photographers'), value: totals.delivered },
    ] : []),
    ...(showVideo ? [
      { label: __('Video (GB)', 'eleva-crm-for-photographers'), value: totals.gb },
      { label: __('Video (minutes)', 'eleva-crm-for-photographers'), value: totals.minutes },
    ] : []),
  ]

  return (
    <>
      <div className="mb-4 flex flex-wrap items-center gap-3">
        <FilterPills options={filters} value={kind} onChange={(k) => { setKind(k); paged.setPage(1) }} />
        <label className="flex items-center gap-2 text-sm text-gray-600">
          {__('Year', 'eleva-crm-for-photographers')}
          <select
            value={year}
            onChange={(e) => { setYear(e.target.value); paged.setPage(1) }}
            className="rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            style={{ width: 'auto', minWidth: 'max-content', paddingRight: '2rem' }}
          >
            <option value="">{__('All years', 'eleva-crm-for-photographers')}</option>
            {years.map((y) => (
              <option key={y} value={y}>{y}</option>
            ))}
          </select>
        </label>
      </div>
      <p className="mb-4 flex flex-wrap gap-x-5 gap-y-1 text-sm text-gray-600">
        {totalItems.map(({ label, value }) => (
          <span key={label}>{label}: <strong className="text-gray-900">{fmt(value)}</strong></span>
        ))}
      </p>

      {isLoading ? (
        <div className="flex justify-center py-12">
          <Spinner />
        </div>
      ) : (
        <Table
          columns={columns}
          data={rows}
          emptyMessage={__('Nothing here yet. Add the numbers in the Shots and video section of a work.', 'eleva-crm-for-photographers')}
        />
      )}

      <Pagination page={paged.page} pages={paged.pages} total={paged.total} size={paged.size} onPage={paged.setPage} />
    </>
  )
}
