<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** The single gate every permission check of the plugin's REST routes goes through. */
class Fotonic_Rest_Access {

	/** All that a request authenticated by an add-on can ask while the Vault is not unlocked: method and route. */
	const WHILE_LOCKED = array(
		'GET /fotonic/v1/vault/status',
		'POST /fotonic/v1/vault/unlock',
		'POST /fotonic/v1/vault/lock',
		'POST /fotonic/v1/vault/touch',
		'GET /fotonic/v1/vault/fingerprint',
		'GET /fotonic/v1/vault/fingerprint/challenge',
		'POST /fotonic/v1/vault/fingerprint/unlock',
	);

	/**
	 * Ask add-ons whether they authenticate this request.
	 *
	 * @param \WP_REST_Request|null $request The request being checked, null for a direct call.
	 * @return bool|null null: nobody else decides, run the plugin's own check. true: authenticated by
	 *                   an add-on, with the Vault unlocked or on a route of WHILE_LOCKED (the caller still
	 *                   requires the capability). false: refused.
	 */
	public static function decide( $request = null ): ?bool {
		/**
		 * Filters who authenticates a REST request of the plugin.
		 *
		 * Return null to leave the plugin's own check in place, true when the request is
		 * authenticated; any other value refuses it. It can run more than once per request.
		 * An authenticated request is accepted only while the Vault is unlocked, except for the
		 * routes that read its status, unlock it, lock it and report activity
		 * (which never reopens a locked or expired session).
		 *
		 * @param mixed                 $result  null.
		 * @param \WP_REST_Request|null $request The request being checked.
		 */
		$result = apply_filters( 'ftnc_rest_authenticate', null, $request );
		if ( null === $result ) {
			return null;
		}
		return true === $result && ( self::open_while_locked( $request ) || Fotonic_Vault::is_unlocked() );
	}

	private static function open_while_locked( $request ): bool {
		return $request instanceof WP_REST_Request
			&& in_array( $request->get_method() . ' ' . $request->get_route(), self::WHILE_LOCKED, true );
	}
}
