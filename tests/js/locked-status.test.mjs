import test from 'node:test'
import assert from 'node:assert/strict'
import { QueryClient } from '../../src/node_modules/@tanstack/query-core/build/modern/index.js'
import { markStatusLocked } from '../../src/src/utils/lockedStatus.js'

const KEY = ['vault-status']

test('marks the cached status locked and keeps the other fields', async () => {
  const client = new QueryClient()
  client.setQueryData(KEY, { setup: true, unlocked: true, other: 'x' })
  await markStatusLocked(client)
  assert.deepEqual(client.getQueryData(KEY), { setup: true, unlocked: false, other: 'x' })
  client.clear()
})

test('creates no status when none is cached', async () => {
  const client = new QueryClient()
  await markStatusLocked(client)
  assert.equal(client.getQueryData(KEY), undefined)
  client.clear()
})

test('a status request already on its way does not overwrite "locked"', async () => {
  const client = new QueryClient()
  client.setQueryData(KEY, { setup: true, unlocked: true, other: 'x' })
  const pending = client.fetchQuery({
    queryKey: KEY,
    queryFn: () => new Promise((resolve) => setTimeout(() => resolve({ setup: true, unlocked: true }), 50)),
  })
  await markStatusLocked(client)
  await pending.catch(() => {})
  await new Promise((resolve) => setTimeout(resolve, 80))
  assert.deepEqual(client.getQueryData(KEY), { setup: true, unlocked: false, other: 'x' })
  client.clear()
})
