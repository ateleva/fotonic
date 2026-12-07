import test from 'node:test'
import assert from 'node:assert/strict'
import { unlockCredential, deriveKek, b64uEncode } from '../../src/src/lib/prf.js'

const rawId = new Uint8Array(32).fill(2)
const first = new Uint8Array(32).fill(3)
const second = new Uint8Array(32).fill(4)
const salt = b64uEncode(new Uint8Array(32).fill(1))
const device = { cred_id: b64uEncode(rawId), salt_cur: salt, salt_next: salt, gen: 3 }
const challenge = b64uEncode(new Uint8Array(32).fill(7))

/** A stand-in for the browser: `results` are the PRF answers, `id` the passkey that signed, `refuse` an error name. */
function browser({ results = { first, second }, id = rawId, refuse } = {}) {
  const calls = []
  const assertion = { rawId: id.buffer, getClientExtensionResults: () => ({ prf: { results } }) }
  globalThis.window = { location: { hostname: 'example.test' } }
  Object.defineProperty(globalThis, 'navigator', {
    configurable: true,
    value: {
      credentials: {
        get: async ({ publicKey }) => {
          calls.push(publicKey)
          if (refuse) throw Object.assign(new Error('no'), { name: refuse })
          return assertion
        },
      },
    },
  })
  return { calls, assertion }
}

const keys = async () => ({
  kekCur: b64uEncode(await deriveKek(first, rawId)),
  kekNext: b64uEncode(await deriveKek(second, rawId)),
})

test('without a challenge: the page draws its own and the answer is only device and keys', async () => {
  const { calls } = browser()
  assert.deepEqual(await unlockCredential([device]), { device, ...(await keys()) })
  await unlockCredential([device])
  assert.equal(calls[0].challenge.length, 32)
  assert.notDeepEqual(calls[0].challenge, calls[1].challenge)
  assert.equal(calls[0].timeout, 120000)
})

test('without a challenge: a missing second secret or an unknown passkey is an error', async () => {
  for (const options of [{ results: { first } }, { id: new Uint8Array(32).fill(9) }]) {
    browser(options)
    await assert.rejects(unlockCredential([device]), { code: 'prf_unsupported' })
  }
})

test('with a challenge: it is signed, and the answer of the browser comes with the keys', async () => {
  const { calls, assertion } = browser()
  assert.deepEqual(await unlockCredential([device], { challenge }), { assertion, device, ...(await keys()) })
  assert.deepEqual(calls[0].challenge, new Uint8Array(32).fill(7))
  // The site's challenge lives 120 s from before the request opens.
  assert.ok(calls[0].timeout < 120000)
})

test('with a challenge: without both secrets or an unknown passkey, only the answer', async () => {
  for (const options of [{ results: {} }, { results: { first } }, { id: new Uint8Array(32).fill(9) }]) {
    const { assertion } = browser(options)
    assert.deepEqual(await unlockCredential([device], { challenge }), { assertion })
  }
})

test('a closed request is cancelled, with or without a challenge', async () => {
  for (const options of [undefined, { challenge }]) {
    browser({ refuse: 'NotAllowedError' })
    await assert.rejects(unlockCredential([device], options), { code: 'cancelled' })
  }
})
