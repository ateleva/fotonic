// The cached status says "locked" before the screen does: the gate reads it, and would open again on a stale
// "unlocked". A status request already on its way is dropped for the same reason.
export async function markStatusLocked(queryClient) {
  await queryClient.cancelQueries({ queryKey: ['vault-status'] })
  queryClient.setQueryData(['vault-status'], (old) => (old ? { ...old, unlocked: false } : old))
}
