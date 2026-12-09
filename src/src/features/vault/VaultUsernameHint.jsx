// A hidden username for the password managers: inside a form with the Vault password, it tells the browser that the
// password belongs to the "crm-vault" login, so the saved Vault password is offered and, once typed, can be saved.
// Must be inside the <form>: the browser only links a username to a password field of the same form.
export default function VaultUsernameHint() {
  return (
    <input
      type="text"
      name="username"
      autoComplete="username"
      value="crm-vault"
      readOnly
      tabIndex={-1}
      aria-hidden="true"
      style={{ position: 'absolute', opacity: 0, width: '1px', height: '1px', pointerEvents: 'none' }}
    />
  )
}
