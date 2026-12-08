// The same site open in more than one window of a browser: after a write, the others mark their record data as
// old. The message carries no data. A window that receives it never sends one, so nothing bounces back.

// Cache entries that are not record data: the Vault state, the restore job (kept in the cache as local state),
// the licence, the guide and What's new.
const KEEP = new Set([
  'vault-status', 'vault-fingerprint',
  'restore-job', 'restore-job-error', 'restore-job-finished', 'restore-backups', 'restore-sources',
  'license-status', 'connection-status',
  'help', 'changelog', 'whats-new',
])

const pageVisible = () => document.visibilityState === 'visible'

export function createCrossWindow({ queryClient, channel, isVisible = pageVisible }) {
  if (channel) {
    channel.onmessage = () => {
      queryClient.invalidateQueries({
        predicate: (query) => !KEEP.has(query.queryKey[0]),
        // A window out of sight sends no request: it asks again when it comes back.
        refetchType: isVisible() ? 'active' : 'none',
      })
    }
  }
  const notify = () => channel?.postMessage('changed')
  return {
    notify,
    // For MutationCache.onSuccess. `meta: { broadcast: false }` marks a write that changes no record.
    afterMutation: (mutation) => { if (mutation?.meta?.broadcast !== false) notify() },
  }
}

let current = null

export function startCrossWindow(queryClient) {
  const channel = typeof BroadcastChannel === 'function' ? new BroadcastChannel('ftnc-records') : null
  current = createCrossWindow({ queryClient, channel })
  return current
}

/** For the writes of the person that do not go through useMutation. Never for automatic ones. */
export const notifyChanged = () => current?.notify()
