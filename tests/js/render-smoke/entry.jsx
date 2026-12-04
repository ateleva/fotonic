import React from 'react'
import { renderToString } from 'react-dom/server'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import { VaultProvider } from './src/context/VaultContext'
import EncryptExistingScreen from './src/features/vault/EncryptExistingScreen'
import EncryptPausedBar from './src/features/vault/EncryptPausedBar'
import VaultChoiceScreen from './src/features/vault/VaultChoiceScreen'
import FloatingProgress from './src/components/FloatingProgress'
import NumberField from './src/components/NumberField'
import { numberLimits } from './src/utils/numberInput'

const qc = new QueryClient()
const wrap = (el) => renderToString(<QueryClientProvider client={qc}><VaultProvider>{el}</VaultProvider></QueryClientProvider>)
let fail = 0
const check = (label, html, mustHave) => { const ok = mustHave.every((s) => html.includes(s)); if (!ok) { fail++; console.log('FAIL', label, mustHave.filter((s) => !html.includes(s))) } else console.log('  ok  ', label) }

check('choice screen', wrap(<VaultChoiceScreen />), ['Do you want to protect personal data', 'Not now', 'Protect personal data with the Vault (recommended)', 'What stays readable'])
const enc = (o) => ({ status: 'pending', phase: 'scan', percent: 0, eta_seconds: null, to_encrypt: 0, records: 0, done: 0, error: '', ...o })
check('encrypt intro (pending)', wrap(<EncryptExistingScreen encrypt={enc({})} onDismiss={() => {}} />), ['Start encryption', 'Close any other tab'])
const running = wrap(<EncryptExistingScreen encrypt={enc({ status: 'running', phase: 'encrypt', percent: 55, to_encrypt: 12, records: 40, eta_seconds: 130 })} onDismiss={() => {}} />)
check('encrypt running', running, ['Encrypting your data', 'Reading your data', '12 of 40 records', '55%', 'About 3 min left.', 'Pause'])
check('encrypt error self test', wrap(<EncryptExistingScreen encrypt={enc({ status: 'error', phase: 'prepare', error: 'self_test_failed' })} onDismiss={() => {}} />), ['could not encrypt a test text', 'Try again', 'Cancel and continue later'])
check('encrypt error incomplete', wrap(<EncryptExistingScreen encrypt={enc({ status: 'error', phase: 'analyze', error: 'incomplete' })} onDismiss={() => {}} />), ['Some data could not be encrypted', 'Cancel and continue later'])
check('paused bar', wrap(<EncryptPausedBar encrypt={enc({ status: 'paused', phase: 'encrypt', percent: 40 })} />), ['Encryption paused', '40%', 'Resume'])
check('floating bar fixed position classes', renderToString(<FloatingProgress title="t" percent={120} />), ['fixed bottom-6 right-6', '100%'])
const num = (props) => renderToString(<NumberField id="n" onChange={() => {}} limits={numberLimits.amount} pad={2} {...props} />)
window.FotonicApp.locale = 'it_IT'
check('number field: saved value with the site separator', num({ value: 1234.5 }), ['value="1234,50"', 'type="text"', 'inputMode="decimal"', 'aria-invalid="false"', 'aria-label="Decrease by one"', 'aria-label="Increase by one"'])
check('number field: a saved value over the limit shows its error', num({ value: 1000000 }), ['aria-invalid="true"', 'aria-describedby="n-error"', 'id="n-error"', 'Enter a number from 0 to 999.999,99.'])
check('number field: three decimals are never cut', num({ value: '12.345' }), ['value="12,345"', 'Use at most 2 decimals.'])
check('number field: unreadable stored value is empty, with no error', num({ value: null }), ['value=""', 'aria-invalid="false"'])
check('number field: whole numbers', num({ value: '1.5', limits: numberLimits.count, pad: 0 }), ['inputMode="numeric"', 'Enter a whole number.'])
console.log(fail ? fail + ' failure(s)' : 'all passed')
process.exit(fail ? 1 : 0)
