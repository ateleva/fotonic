import { tooLong, tooLongMessage } from '../utils/textLimits'

// The line under a title or name that is over the limit; nothing otherwise. For fields without a FormField.
export default function TooLongError({ value }) {
  if (!tooLong(value)) return null
  return <p role="alert" className="text-xs text-red-600 mt-1 mb-0">{tooLongMessage()}</p>
}
