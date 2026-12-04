import { Trash2, PlusCircle } from 'lucide-react'
import Button from '../../components/Button'
import RowReorder from '../../components/RowReorder'
import { moveRow } from '../../utils/moveRow'
import TooLongError from '../../components/TooLongError'
import { __ } from '../../utils/i18n'

const emptyPerson = () => ({
  first_name: '',
  last_name: '',
  email: '',
  phone: '',
  nationality: '',
  instagram_username: '',
  address: '',
  tin: '',
  gender: '',
  is_main: false,
})

export default function PeopleRepeater({ value = [], onChange, invalidEmails = [] }) {
  const people = value.length > 0 ? value : [{ ...emptyPerson(), is_main: true }]

  function update(index, field, val) {
    const next = people.map((p, i) => {
      if (field === 'is_main') {
        return { ...p, is_main: i === index }
      }
      if (i === index) return { ...p, [field]: val }
      return p
    })
    onChange(next)
  }

  function addPerson() {
    onChange([...people, emptyPerson()])
  }

  function movePerson(index, dir) {
    onChange(moveRow(people, index, dir))
  }

  function removePerson(index) {
    if (people.length <= 1) return
    const next = people.filter((_, i) => i !== index)
    // If removed person was main, assign main to first
    const hasMain = next.some((p) => p.is_main)
    if (!hasMain) next[0] = { ...next[0], is_main: true }
    onChange(next)
  }

  return (
    <div className="ftnc-fields">
      {people.map((person, index) => (
        <div
          key={index}
          className="border border-gray-200 rounded-lg p-4 bg-gray-50 ftnc-fields"
        >
          <div className="flex items-center justify-between">
            <span className="text-sm font-medium text-gray-700">
              {__('Person', 'eleva-crm-for-photographers')} {index + 1}
            </span>
            <div className="flex items-center gap-3">
              <label className="flex items-center gap-1.5 text-sm text-gray-600 cursor-pointer">
                <input
                  type="radio"
                  name="is_main_contact"
                  checked={!!person.is_main}
                  onChange={() => update(index, 'is_main', true)}
                  className="text-indigo-600"
                />
                {__('Main Contact', 'eleva-crm-for-photographers')}
              </label>
              <RowReorder index={index} count={people.length} onMove={movePerson} />
              <Button
                type="button"
                variant="danger"
                size="sm"
                onClick={() => removePerson(index)}
                disabled={people.length <= 1}
                aria-label={__('Remove person', 'eleva-crm-for-photographers')}
              >
                <Trash2 size={14} />
              </Button>
            </div>
          </div>

          <div className="ftnc-grid-people">
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('First Name', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="text"
                value={person.first_name ?? ''}
                onChange={(e) => update(index, 'first_name', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder={__('First name', 'eleva-crm-for-photographers')}
              />
              <TooLongError value={person.first_name} />
            </div>
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('Last Name', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="text"
                value={person.last_name ?? ''}
                onChange={(e) => update(index, 'last_name', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder={__('Last name', 'eleva-crm-for-photographers')}
              />
              <TooLongError value={person.last_name} />
            </div>
            <div>
              <span className="block text-xs font-medium text-gray-600 mb-1">
                {__('Gender', 'eleva-crm-for-photographers')}
              </span>
              <div
                role="radiogroup"
                aria-label={__('Gender', 'eleva-crm-for-photographers')}
                className="flex items-center gap-4 py-1.5 text-sm text-gray-700"
              >
                {[
                  ['male', __('Male', 'eleva-crm-for-photographers')],
                  ['female', __('Female', 'eleva-crm-for-photographers')],
                ].map(([val, label]) => (
                  <label key={val} className="flex items-center gap-1.5 cursor-pointer">
                    <input
                      type="radio"
                      name={`gender_${index}`}
                      checked={person.gender === val}
                      onChange={() => update(index, 'gender', val)}
                      className="text-indigo-600"
                    />
                    {label}
                  </label>
                ))}
              </div>
            </div>
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('Email', 'eleva-crm-for-photographers')}
              </label>
              <input
                id={`person-${index}-email`}
                type="email"
                value={person.email ?? ''}
                onChange={(e) => update(index, 'email', e.target.value)}
                aria-invalid={invalidEmails.includes(index) ? true : undefined}
                // Inline, so the blue focus ring WordPress admin paints on every focused input cannot win.
                style={invalidEmails.includes(index) ? { borderColor: '#dc2626', boxShadow: '0 0 0 2px #dc2626', outline: '2px solid #dc2626', outlineOffset: 0 } : undefined}
                className={`w-full rounded-md border px-3 py-1.5 text-sm focus:outline-none focus:ring-2 ${
                  invalidEmails.includes(index)
                    ? 'border-red-600 bg-red-50 ring-2 ring-red-500 focus:ring-red-500'
                    : 'border-gray-300 focus:ring-indigo-500'
                }`}
                placeholder="email@example.com"
              />
              {invalidEmails.includes(index) && (
                <p role="alert" className="mt-1 text-xs font-medium text-red-700">
                  {__('Enter a complete address, like name@example.com.', 'eleva-crm-for-photographers')}
                </p>
              )}
            </div>
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('Phone', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="tel"
                value={person.phone ?? ''}
                onChange={(e) => update(index, 'phone', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="+39..."
              />
            </div>
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('Nationality', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="text"
                value={person.nationality ?? ''}
                onChange={(e) => update(index, 'nationality', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="IT"
              />
            </div>
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('Instagram', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="text"
                value={person.instagram_username ?? ''}
                onChange={(e) => update(index, 'instagram_username', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="@username"
              />
            </div>
            <div className="ftnc-span-2">
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('Address', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="text"
                value={person.address ?? ''}
                onChange={(e) => update(index, 'address', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder={__('Via Roma 1, Milano', 'eleva-crm-for-photographers')}
              />
            </div>
            <div>
              <label className="block text-xs font-medium text-gray-600 mb-1">
                {__('TIN', 'eleva-crm-for-photographers')}
              </label>
              <input
                type="text"
                value={person.tin ?? ''}
                onChange={(e) => update(index, 'tin', e.target.value)}
                className="w-full rounded-md border border-gray-300 px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="RSSMRA80A01H501U"
              />
            </div>
          </div>
        </div>
      ))}

      <Button type="button" variant="secondary" size="sm" onClick={addPerson}>
        <PlusCircle size={14} />
        {__('Add Person', 'eleva-crm-for-photographers')}
      </Button>
    </div>
  )
}
