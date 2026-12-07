import test from 'node:test'
import assert from 'node:assert/strict'
import { enrollCredential, b64uEncode } from '../../src/src/lib/prf.js'

const salt = b64uEncode(new Uint8Array(32).fill(1))
const rawId = new Uint8Array(32).fill(2)
const secret = new Uint8Array(32).fill(3)
const prf = () => ({ prf: { results: { first: secret } } })
const response = (extra = {}) => ({
  clientDataJSON: new Uint8Array([10, 11]).buffer,
  getAuthenticatorData: () => new Uint8Array([20, 21]).buffer,
  getPublicKey: () => new Uint8Array([30, 31]).buffer,
  getPublicKeyAlgorithm: () => -7,
  ...extra,
})

/** A stand-in for the browser. `refuseFirstGet` is Safari wanting a click for the second answer. */
function browser({ res = response(), refuseFirstGet = false } = {}) {
  const calls = { create: [], get: [] }
  globalThis.window = { location: { hostname: 'example.test' } }
  globalThis.document = { hasFocus: () => true }
  Object.defineProperty(globalThis, 'navigator', {
    configurable: true,
    value: {
      credentials: {
        create: async ({ publicKey }) => {
          calls.create.push(publicKey)
          return { rawId: rawId.buffer, response: res, getClientExtensionResults: () => ({}) }
        },
        get: async ({ publicKey }) => {
          calls.get.push(publicKey)
          if (refuseFirstGet && calls.get.length === 1) throw Object.assign(new Error('focus'), { name: 'NotAllowedError' })
          return { getClientExtensionResults: prf }
        },
      },
    },
  })
  return calls
}

const registration = {
  client_data: b64uEncode(new Uint8Array([10, 11])),
  authenticator_data: b64uEncode(new Uint8Array([20, 21])),
  public_key: b64uEncode(new Uint8Array([30, 31])),
  alg: -7,
}

test('without a challenge the page draws its own, and the exclusions are the ones passed', async () => {
  const calls = browser()
  const other = b64uEncode(new Uint8Array(32).fill(9))
  await enrollCredential({ salt, label: 'Mac', existingIds: [other] })
  await enrollCredential({ salt, label: 'Mac' })
  assert.equal(calls.create[0].challenge.length, 32)
  assert.notDeepEqual(calls.create[0].challenge, calls.create[1].challenge)
  assert.deepEqual(calls.create[0].excludeCredentials.map((c) => b64uEncode(c.id)), [other])
})

test('a challenge from the site is used to create, not for the second answer', async () => {
  const calls = browser()
  const challenge = new Uint8Array(32).fill(7)
  await enrollCredential({ salt, label: 'Mac', challenge: b64uEncode(challenge) })
  assert.deepEqual(calls.create[0].challenge, challenge)
  assert.notDeepEqual(calls.get[0].challenge, challenge)
})

test('the registration comes back with the key', async () => {
  browser()
  const out = await enrollCredential({ salt, label: 'Mac' })
  assert.deepEqual(out.registration, registration)
})

test('the registration survives the second click', async () => {
  browser({ refuseFirstGet: true })
  const err = await enrollCredential({ salt, label: 'Mac' }).catch((e) => e)
  assert.equal(err.code, 'needs_confirm')
  assert.deepEqual((await err.retry()).registration, registration)
})

test('no registration without a readable public key', async () => {
  for (const extra of [{ getPublicKey: undefined }, { getPublicKey: () => null }, { getAuthenticatorData: undefined }]) {
    browser({ res: response(extra) })
    const out = await enrollCredential({ salt, label: 'Mac' })
    assert.equal(out.credId, b64uEncode(rawId))
    assert.equal('registration' in out, false)
  }
})
