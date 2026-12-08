import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { Pencil, UserPlus } from 'lucide-react'
import { useCustomers } from '../../api/customers'
import PageHeader from '../../components/PageHeader'
import Button from '../../components/Button'
import Table from '../../components/Table'
import Spinner from '../../components/Spinner'
import Pagination from '../../components/Pagination'
import { PAGE_SIZE } from '../../utils/pagination'
import { __ } from '../../utils/i18n'
import { titleOr } from '../../utils/titles'
import { leadSourceText } from '../../utils/leadSources'

function useDebounce(value, delay = 300) {
  const [debounced, setDebounced] = useState(value)
  useEffect(() => {
    const timer = setTimeout(() => setDebounced(value), delay)
    return () => clearTimeout(timer)
  }, [value, delay])
  return debounced
}

const GENDER_LETTER = { male: 'M', female: 'F' }
const GENDER_LIST_MAX = 4

// One entry per person in order ("M F"); past GENDER_LIST_MAX people it becomes counts ("5 M, 3 F").
// People without a choice show as "·" (counts omit them). null when nobody has a gender.
function genderSummary(people) {
  const list = (people ?? []).map((p) => (p?.gender === 'male' || p?.gender === 'female' ? p.gender : ''))
  if (!list.some(Boolean)) return null
  if (list.length <= GENDER_LIST_MAX) {
    return {
      text: list.map((g) => GENDER_LETTER[g] ?? '·').join(' '),
      parts: list,
    }
  }
  const counts = ['male', 'female']
    .map((g) => [g, list.filter((x) => x === g).length])
    .filter(([, n]) => n > 0)
  return {
    text: counts.map(([g, n]) => `${n} ${GENDER_LETTER[g]}`).join(', '),
    parts: list,
  }
}

function genderTitle(parts) {
  return parts
    .map((g) =>
      g === 'male'
        ? __('Male', 'eleva-crm-for-photographers')
        : g === 'female'
          ? __('Female', 'eleva-crm-for-photographers')
          : __('Not specified', 'eleva-crm-for-photographers')
    )
    .join(', ')
}

export default function CustomerList() {
  const navigate = useNavigate()
  const [search, setSearch] = useState('')
  const debouncedSearch = useDebounce(search)
  const [page, setPage] = useState(1)

  const { data, isLoading, isError, refetch } = useCustomers({
    page,
    per_page: PAGE_SIZE,
    ...(debouncedSearch ? { search: debouncedSearch } : {}),
  })

  const customers = Array.isArray(data) ? data : data?.data ?? []

  const columns = [
    {
      key: 'title',
      label: __('Title', 'eleva-crm-for-photographers'),
      render: (row) => (
        <button
          type="button"
          className="border-0 bg-transparent p-0 text-left font-medium text-fotonic-primary underline cursor-pointer hover:opacity-80"
          onClick={() => navigate(`/customers/${row.id}`)}
        >
          {titleOr(row.title, 'customer', row.id)}
        </button>
      ),
    },
    {
      key: 'email',
      label: __('Email', 'eleva-crm-for-photographers'),
      render: (row) => {
        const main = (row.people ?? []).find((p) => p.is_main)
        return main?.email ? (
          <span className="text-gray-600">{main.email}</span>
        ) : (
          <span className="text-gray-400">-</span>
        )
      },
    },
    {
      key: 'phone',
      label: __('Phone', 'eleva-crm-for-photographers'),
      render: (row) => {
        const main = (row.people ?? []).find((p) => p.is_main)
        return main?.phone ? (
          <span className="text-gray-600">{main.phone}</span>
        ) : (
          <span className="text-gray-400">-</span>
        )
      },
    },
    {
      key: 'gender',
      label: __('Gender', 'eleva-crm-for-photographers'),
      render: (row) => {
        const g = genderSummary(row.people)
        if (!g) return <span className="text-gray-400">-</span>
        return (
          <span className="text-gray-600 whitespace-nowrap" title={genderTitle(g.parts)}>
            {g.text}
          </span>
        )
      },
    },
    {
      key: 'lead_source',
      label: __('Source', 'eleva-crm-for-photographers'),
      render: (row) => {
        const text = leadSourceText(row)
        return text ? <span className="text-gray-600">{text}</span> : <span className="text-gray-400">-</span>
      },
    },
    {
      key: 'actions',
      label: __('Actions', 'eleva-crm-for-photographers'),
      render: (row) => (
        <div className="flex items-center gap-2">
          <Button
            variant="secondary"
            size="sm"
            onClick={() => navigate(`/customers/${row.id}`)}
            aria-label={__('Edit customer', 'eleva-crm-for-photographers')}
          >
            <Pencil size={14} />
            {__('Edit', 'eleva-crm-for-photographers')}
          </Button>
        </div>
      ),
    },
  ]

  return (
    <div className="p-6">
      <PageHeader
        helpSection="customers"
        title={__('Customers', 'eleva-crm-for-photographers')}
        trashType="ftnc_customer"
        action={
          <Button onClick={() => navigate('/customers/new')}>
            <UserPlus size={15} />
            {__('Add Customer', 'eleva-crm-for-photographers')}
          </Button>
        }
      />

      <div className="mb-4">
        <input
          type="search"
          value={search}
          onChange={(e) => { setSearch(e.target.value); setPage(1) }}
          placeholder={__('Search customers...', 'eleva-crm-for-photographers')}
          className="w-full max-w-sm rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        />
      </div>

      {isLoading ? (
        <div className="flex justify-center py-12">
          <Spinner />
        </div>
      ) : isError && window.FotonicApp?.app ? (
        // A refused request must not read as "you have no customers".
        <div role="alert" className="py-12 text-center text-sm text-gray-600">
          <p className="mb-3">{__('Could not load the customers.', 'eleva-crm-for-photographers')}</p>
          <Button onClick={() => refetch()}>{__('Try again', 'eleva-crm-for-photographers')}</Button>
        </div>
      ) : (
        <Table
          columns={columns}
          data={customers}
          emptyMessage={__('No customers found. Add your first customer.', 'eleva-crm-for-photographers')}
        />
      )}

      <Pagination page={page} pages={data?.pages ?? 1} total={data?.total ?? 0} size={PAGE_SIZE} onPage={setPage} />

    </div>
  )
}
