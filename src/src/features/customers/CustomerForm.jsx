import { useState } from 'react'
import { useParams, useNavigate, Link } from 'react-router-dom'
import useLeaveGuard from '../../hooks/useLeaveGuard'
import useRecordSync from '../../hooks/useRecordSync'
import { stoppedSave } from '../../utils/recordSync'
import { useForm, useWatch, Controller } from 'react-hook-form'
import { useCustomer, useCreateCustomer, useUpdateCustomer, useDeleteCustomer } from '../../api/customers'
import { useWorks } from '../../api/works'
import { apiFetch } from '../../api/client'
import PageHeader from '../../components/PageHeader'
import FormField from '../../components/FormField'
import Button from '../../components/Button'
import Spinner from '../../components/Spinner'
import ConfirmDialog from '../../components/ConfirmDialog'
import Modal from '../../components/Modal'
import BlockedReason from '../../components/BlockedReason'
import PeopleRepeater from './PeopleRepeater'
import LeadSourceFields from './LeadSourceFields'
import { takesLeadDetail } from '../../utils/leadSources'
import SectionHeading from '../../components/SectionHeading'
import { tooLong, tooLongMessage } from '../../utils/textLimits'
import { __, sprintf } from '../../utils/i18n'
import { firstInvalidEmail, invalidEmailIndexes } from '../../utils/email'
import { titleOr } from '../../utils/titles'

const CustomerQuotesSection = window.FotonicProComponents?.CustomerQuotesSection ?? null

const fmtEur = (v) =>
  new Intl.NumberFormat('it-IT', { style: 'currency', currency: 'EUR' }).format(v ?? 0)

const fmtDate = (d) => {
  if (!d) return '—'
  const [y, m, day] = d.split('-')
  return `${day}/${m}/${y}`
}

// The server sends null for a value it cannot decrypt; saving keeps what is stored for those fields.
const hasUnreadable = (people) =>
  (people ?? []).some((p) => Object.entries(p ?? {}).some(([k, v]) => k !== 'ref' && v === null))

function paymentBadge(status) {
  const map = {
    paid:    { label: __('Paid', 'eleva-crm-for-photographers'),    bg: '#dcfce7', color: '#16a34a' },
    partial: { label: __('Partial', 'eleva-crm-for-photographers'), bg: '#fef9c3', color: '#ca8a04' },
    unpaid:  { label: __('Unpaid', 'eleva-crm-for-photographers'),  bg: '#fee2e2', color: '#dc2626' },
  }
  const s = map[status] ?? { label: status, bg: '#f3f4f6', color: '#6b7280' }
  return (
    <span style={{ background: s.bg, color: s.color, borderRadius: 4, padding: '2px 8px', fontSize: 12, fontWeight: 600 }}>
      {s.label}
    </span>
  )
}

function CustomerWorksSection({ customerId }) {
  const { data, isLoading } = useWorks({ customer_id: customerId, per_page: 100 })
  const works = data?.data ?? []

  const totalPrice = works.reduce((s, w) => s + (w.total_price ?? 0), 0)
  const paidTotal  = works.reduce((s, w) => {
    const paid = (w.installments ?? [])
      .filter((i) => i.status === 'paid' && i.type !== 'coupon')
      .reduce((a, i) => a + (i.amount ?? 0), 0)
    return s + paid
  }, 0)
  const unpaidTotal = totalPrice - paidTotal

  return (
    <div style={{ marginTop: 32 }}>
      <h3 style={{ margin: '0 0 12px', fontSize: '1rem', fontWeight: 700, color: '#111827' }}>
        {__('Works', 'eleva-crm-for-photographers')}
      </h3>
      {isLoading ? (
        <div style={{ textAlign: 'center', padding: '2rem', color: '#6b7280' }}><Spinner /></div>
      ) : (
        <div className="ftnc-table-scroll" style={{ fontSize: '0.875rem' }}>
          <table style={{ width: '100%', borderCollapse: 'collapse' }}>
            <thead>
              <tr style={{ background: '#f9fafb', borderBottom: '1px solid #e5e7eb' }}>
                {[__('Title', 'eleva-crm-for-photographers'), __('Date', 'eleva-crm-for-photographers'), __('Services', 'eleva-crm-for-photographers'), __('Total Price', 'eleva-crm-for-photographers'), __('Payment Status', 'eleva-crm-for-photographers')].map((h) => (
                  <th key={h} style={{ padding: '0.625rem 0.875rem', textAlign: 'left', fontWeight: 600, color: '#374151', whiteSpace: 'nowrap' }}>{h}</th>
                ))}
              </tr>
            </thead>
            <tbody>
              {works.length === 0 ? (
                <tr>
                  <td colSpan={5} style={{ padding: '2rem', textAlign: 'center', color: '#9ca3af' }}>
                    {__('No works yet.', 'eleva-crm-for-photographers')}
                  </td>
                </tr>
              ) : (
                works.map((w, i) => (
                  <tr key={w.id} style={{ borderBottom: i < works.length - 1 ? '1px solid #f3f4f6' : 'none' }}>
                    <td style={{ padding: '0.625rem 0.875rem', fontWeight: 500 }}>
                      <Link to={`/works/${w.id}`} style={{ color: '#4f46e5', textDecoration: 'none' }}>{titleOr(w.title, 'work', w.id)}</Link>
                    </td>
                    <td style={{ padding: '0.625rem 0.875rem', color: '#6b7280', whiteSpace: 'nowrap' }}>{fmtDate(w.event_date)}</td>
                    <td style={{ padding: '0.625rem 0.875rem', color: '#374151' }}>
                      {(w.services ?? []).map((s) => s.service_title).filter(Boolean).join(', ') || '—'}
                    </td>
                    <td style={{ padding: '0.625rem 0.875rem', color: '#111827', fontWeight: 600, whiteSpace: 'nowrap' }}>{fmtEur(w.total_price)}</td>
                    <td style={{ padding: '0.625rem 0.875rem' }}>{paymentBadge(w.payment_status)}</td>
                  </tr>
                ))
              )}
            </tbody>
            {works.length > 0 && (
              <tfoot>
                <tr style={{ borderTop: '2px solid #e5e7eb', background: '#f9fafb' }}>
                  <td style={{ padding: '0.625rem 0.875rem', fontWeight: 700, color: '#111827' }}>
                    {__('Total works:', 'eleva-crm-for-photographers')} {works.length}
                  </td>
                  <td />
                  <td />
                  <td style={{ padding: '0.625rem 0.875rem', fontWeight: 700, color: '#111827', whiteSpace: 'nowrap' }}>{fmtEur(totalPrice)}</td>
                  <td style={{ padding: '0.625rem 0.875rem', fontSize: 12, color: '#374151' }}>
                    <span style={{ color: '#16a34a', marginRight: 8 }}>{__('Paid:', 'eleva-crm-for-photographers')} {fmtEur(paidTotal)}</span>
                    <span style={{ color: '#dc2626' }}>{__('Unpaid:', 'eleva-crm-for-photographers')} {fmtEur(unpaidTotal)}</span>
                  </td>
                </tr>
              </tfoot>
            )}
          </table>
        </div>
      )}
    </div>
  )
}

export default function CustomerForm() {
  const { id } = useParams()
  const isEdit = !!id
  const navigate = useNavigate()

  const [showConfirm, setShowConfirm] = useState(false)
  const [blockReason, setBlockReason] = useState(null)
  const [blockGroups, setBlockGroups] = useState(null)
  const [checkingDelete, setCheckingDelete] = useState(false)
  const [emailError, setEmailError] = useState(null)
  // Red outlines on the email fields appear after a failed save and follow the typing.
  const [showEmailErrors, setShowEmailErrors] = useState(false)

  const { data: customer, isLoading, refetch } = useCustomer(id)
  const createCustomer = useCreateCustomer()
  const updateCustomer = useUpdateCustomer()
  const deleteCustomer = useDeleteCustomer()

  async function handleDeleteClick() {
    if (checkingDelete) return
    setCheckingDelete(true)
    try {
      const res = await apiFetch(`customers/${id}/can-delete`)
      if (res.can_delete) {
        setShowConfirm(true)
      } else {
        setBlockGroups(res.groups ?? null)
        setBlockReason(res.reason)
      }
    } catch {
      setBlockReason(__('Unable to check references. Please try again.', 'eleva-crm-for-photographers'))
    } finally {
      setCheckingDelete(false)
    }
  }

  const {
    register,
    handleSubmit,
    reset,
    getValues,
    control,
    formState: { errors, isSubmitting, isDirty },
  } = useForm({
    defaultValues: {
      title: '',
      lead_source: '',
      lead_source_detail: '',
      people: [
        {
          first_name: '',
          last_name: '',
          email: '',
          phone: '',
          nationality: '',
          instagram_username: '',
          address: '',
          tin: '',
          gender: '',
          is_main: true,
        },
      ],
    },
  })

  const leadSource = useWatch({ control, name: 'lead_source' })
  const titleValue = useWatch({ control, name: 'title' })
  const peopleValue = useWatch({ control, name: 'people' })
  const longName = (peopleValue ?? []).some((p) => tooLong(p?.first_name) || tooLong(p?.last_name))

  // Leaving with changes that are not saved asks first (bar at the top); never after a save or a delete.
  const guard = useLeaveGuard(isDirty)

  const sync = useRecordSync({
    record: customer,
    refetch,
    reset,
    getValues,
    isDirty,
    toValues: (customer) => ({
      title: customer.title ?? '',
      lead_source: customer.lead_source ?? '',
      // null = the Vault is locked and the text cannot be read.
      lead_source_detail: customer.lead_source_detail ?? '',
      people:
        customer.people?.length > 0
          ? customer.people
          : [
              {
                first_name: '',
                last_name: '',
                email: '',
                phone: '',
                nationality: '',
                instagram_username: '',
                address: '',
                tin: '',
                gender: '',
                is_main: true,
              },
            ],
    }),
  })

  const mutation = isEdit ? updateCustomer : createCustomer
  const mutationError = mutation.error

  async function onSubmit(data) {
    if (longName) return
    // An address without "@" or without a final extension would be emptied on save: ask for a valid one.
    const badEmail = firstInvalidEmail(data.people)
    if (badEmail !== null) {
      const bad = invalidEmailIndexes(data.people)
      setShowEmailErrors(true)
      setEmailError(
        bad.length > 1
          ? __('Some email addresses are not valid: fix the fields highlighted in red. Use the form name@example.com.', 'eleva-crm-for-photographers')
          : /* translators: %s: the email address that was typed */
            sprintf(__('"%s" is not a valid email address. Use the form name@example.com.', 'eleva-crm-for-photographers'), badEmail)
      )
      setTimeout(() => document.getElementById(`person-${bad[0]}-email`)?.focus(), 0)
      return
    }
    setEmailError(null)
    setShowEmailErrors(false)
    // The text next to the source only belongs to word of mouth, supplier and other.
    // A text this key could not read comes back as null and the field shows empty: when nothing was typed and the
    // source did not change, send null so the server keeps what is stored (never overwrite what could not be read).
    const typed = (data.lead_source_detail ?? '').trim()
    const keepUnreadable = isEdit && customer?.lead_source_detail === null && data.lead_source === customer.lead_source && typed === ''
    const payload = { ...data, lead_source_detail: takesLeadDetail(data.lead_source) ? (keepUnreadable ? null : typed) : '' }
    try {
      const done = () => {
        guard.allowLeave()
        navigate('/customers')
      }
      if (isEdit) {
        // `_rev`: the counter of the copy this form holds (save check).
        await sync.save((_rev) => updateCustomer.mutateAsync({ id, ...payload, _rev }), done)
      } else {
        await createCustomer.mutateAsync(payload)
        done()
      }
    } catch {
      // Error displayed from mutation.error
    }
  }

  if (isEdit && isLoading) {
    return (
      <div className="flex justify-center py-12">
        <Spinner />
      </div>
    )
  }

  return (
    <>
    <div className="p-6 ftnc-pane">
      <PageHeader
        helpSection="customers"
        title={isEdit ? __('Edit Customer', 'eleva-crm-for-photographers') : __('New Customer', 'eleva-crm-for-photographers')}
        backTo="/customers"
        onDelete={isEdit ? handleDeleteClick : undefined}
      />

      <form onSubmit={handleSubmit(onSubmit)} className="ftnc-stack" noValidate>
        {/* No SectionHeading here: a heading over a few fields is ceremony, not
            hierarchy — the same rule that leaves ServiceForm and MemoryCardForm
            headingless. "People" below is a real group and keeps its heading.
            One row that never wraps: the title takes what the other fields leave. */}
        <section style={{ display: 'flex', flexWrap: 'nowrap', alignItems: 'flex-start', gap: '1rem' }}>
          <div style={{ flex: '1 1 8rem', minWidth: 0 }}>
          <FormField
            label={__('Title', 'eleva-crm-for-photographers')}
            htmlFor="title"
            required
            error={tooLong(titleValue) ? tooLongMessage() : errors.title?.message}
          >
            <input
              id="title"
              type="text"
              placeholder={__('e.g. Elisa & Edoardo', 'eleva-crm-for-photographers')}
              className="rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full"
              {...register('title', { required: __('Title is required', 'eleva-crm-for-photographers'), validate: (v) => !tooLong(v) || tooLongMessage() })}
            />
          </FormField>
          </div>
          <LeadSourceFields register={register} source={leadSource} />
        </section>

        <section>
          <SectionHeading>{__('People', 'eleva-crm-for-photographers')}</SectionHeading>
          <Controller
            name="people"
            control={control}
            render={({ field }) => (
              <>
                {hasUnreadable(field.value) && (
                  <p className="text-sm text-amber-800 bg-amber-50 border border-amber-200 rounded px-3 py-2 mb-3">
                    {__('Some saved details cannot be read with the current Vault key. They are kept as they are and are not overwritten when you save. Type a new value in a field to replace it.', 'eleva-crm-for-photographers')}
                  </p>
                )}
                <PeopleRepeater value={field.value} onChange={field.onChange} invalidEmails={showEmailErrors ? invalidEmailIndexes(field.value) : []} />
              </>
            )}
          />
        </section>

        {emailError && (
          <p role="alert" className="text-sm text-red-600 bg-red-50 border border-red-200 rounded px-3 py-2">
            {emailError}
          </p>
        )}

        {longName && (
          <p className="text-sm text-red-600 bg-red-50 border border-red-200 rounded px-3 py-2">
            {__('Shorten the names marked in red.', 'eleva-crm-for-photographers')}
          </p>
        )}

        {mutationError && !stoppedSave(mutationError) && (
          <p className="text-sm text-red-600 bg-red-50 border border-red-200 rounded px-3 py-2">
            {mutationError.message ?? __('An error occurred. Please try again.', 'eleva-crm-for-photographers')}
          </p>
        )}

        <div className="flex items-center gap-3 pt-2">
          <Button
            type="submit"
            disabled={isSubmitting || mutation.isPending || longName}
          >
            {mutation.isPending ? __('Saving...', 'eleva-crm-for-photographers') : isEdit ? __('Update Customer', 'eleva-crm-for-photographers') : __('Create Customer', 'eleva-crm-for-photographers')}
          </Button>
          <Button
            type="button"
            variant="secondary"
            onClick={() => navigate('/customers')}
          >
            {__('Cancel', 'eleva-crm-for-photographers')}
          </Button>
        </div>
      </form>
      {isEdit && <CustomerWorksSection customerId={Number(id)} />}
      {isEdit && CustomerQuotesSection && window.FotonicApp?.features?.quotes && (
        <CustomerQuotesSection customerId={Number(id)} />
      )}
    </div>

    {guard.bar}
    {sync.bar}
    <ConfirmDialog
      open={showConfirm}
      onClose={() => setShowConfirm(false)}
      onConfirm={() => deleteCustomer.mutate(id, { onSuccess: () => { guard.allowLeave(); navigate('/customers') } })}
      message={__('Delete this customer? It will be moved to the Bin, where you can restore it.', 'eleva-crm-for-photographers')}
    />
    <Modal open={blockReason !== null} onClose={() => { setBlockReason(null); setBlockGroups(null) }} title={__('Cannot Delete', 'eleva-crm-for-photographers')}>
      <BlockedReason reason={blockReason} groups={blockGroups} onGo={(route) => { setBlockReason(null); navigate(route) }} />
      <div className="flex justify-end">
        <Button onClick={() => { setBlockReason(null); setBlockGroups(null) }}>{__('OK', 'eleva-crm-for-photographers')}</Button>
      </div>
    </Modal>
    </>
  )
}
