<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** The single gate every permission check of the plugin's REST routes goes through. */
class Fotonic_Rest_Access {

	/**
	 * Ask add-ons whether they authenticate this request.
	 *
	 * @param \WP_REST_Request|null $request The request being checked, null for a direct call.
	 * @return bool|null null: nobody else decides, run the plugin's own check. true: authenticated by
	 *                   an add-on (the caller still requires the capability). false: refused.
	 */
	public static function decide( $request = null ): ?bool {
		/**
		 * Filters who authenticates a REST request of the plugin.
		 *
		 * Return null to leave the plugin's own check in place, true when the request is
		 * authenticated; any other value refuses it. It can run more than once per request.
		 *
		 * @param mixed                 $result  null.
		 * @param \WP_REST_Request|null $request The request being checked.
		 */
		$result = apply_filters( 'ftnc_rest_authenticate', null, $request );
		return null === $result ? null : true === $result;
	}
}
