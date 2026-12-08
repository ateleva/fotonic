<?php
/**
 * Fotonic REST API
 *
 * Full CRUD for customers, services, and works.
 * Namespace: fotonic/v1
 *
 * @package Fotonic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Fotonic_REST_API {

	const REST_NAMESPACE = 'fotonic/v1';

	/** Marker for Pro: this version has the service hooks (ftnc_format_service, ftnc_after_save_service) and a total that follows a service surcharge. */
	const SERVICE_HOOKS = true;

	// ---------------------------------------------------------------------------
	// Route registration
	// ---------------------------------------------------------------------------

	public static function register_routes(): void {

		// ------------------------------------------------------------------
		// Vault.
		// ------------------------------------------------------------------

		register_rest_route( self::REST_NAMESPACE, '/vault/setup', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_setup' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/choice', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_choice' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/encrypt-existing', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_encrypt_existing' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/encrypt-existing/pause', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_encrypt_pause' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/encrypt-existing/cancel', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_encrypt_cancel' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/encrypt-existing/resume', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_encrypt_resume' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/unlock', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_unlock' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/lock', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_lock' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/touch', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_touch' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/status', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'vault_status' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/fingerprint', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'vault_fingerprint_list' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/fingerprint/challenge', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'vault_fingerprint_challenge' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/fingerprint/unlock', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_fingerprint_unlock' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/fingerprint/begin', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_fingerprint_begin' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/fingerprint/finish', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_fingerprint_finish' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/fingerprint/remove', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_fingerprint_remove' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/change-password', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_change_password' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/reset-totp', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_reset_totp' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/setup/confirm', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_setup_confirm' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/recovery-kit', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_recovery_kit' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/recovery-kit/ack', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_recovery_kit_ack' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/recovery/begin', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_recovery_begin' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/totp/pending', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_totp_pending' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/totp/confirm', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_totp_confirm' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/reset/request-code', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_reset_request_code' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault/reset', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'vault_reset' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/vault-download/(?P<id>\d+)', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'vault_download' ],
			'permission_callback' => [ __CLASS__, 'vault_download_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/work-files/skipped', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'skipped_work_files' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/work-files', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'upload_work_file' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		// ------------------------------------------------------------------
		// Backup: manual encrypted archive, no destination.
		// ------------------------------------------------------------------

		register_rest_route( self::REST_NAMESPACE, '/backup/status', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'backup_status' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/backup/create', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ __CLASS__, 'backup_create' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/backup/download/(?P<token>[a-f0-9]{32})', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'backup_download' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		// ------------------------------------------------------------------
		// Customers
		// ------------------------------------------------------------------
		register_rest_route( self::REST_NAMESPACE, '/customers', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_customers' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
				'args'                => [
					'search'   => [ 'type' => 'string',  'default' => '', 'sanitize_callback' => 'sanitize_text_field' ],
					'page'     => [ 'type' => 'integer', 'default' => 1, 'minimum' => 1 ],
					'per_page' => [ 'type' => 'integer', 'default' => 20, 'minimum' => 1, 'maximum' => 100 ],
				],
			],
			[
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => [ __CLASS__, 'create_customer' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
		] );

		register_rest_route( self::REST_NAMESPACE, '/customers/(?P<id>\d+)', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_customer' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
			[
				'methods'             => 'PUT',
				'callback'            => [ __CLASS__, 'update_customer' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
			[
				'methods'             => \WP_REST_Server::DELETABLE,
				'callback'            => [ __CLASS__, 'delete_customer' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
		] );

		// ------------------------------------------------------------------
		// Services
		// ------------------------------------------------------------------
		register_rest_route( self::REST_NAMESPACE, '/services', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_services' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
			[
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => [ __CLASS__, 'create_service' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
		] );

		register_rest_route( self::REST_NAMESPACE, '/services/(?P<id>\d+)', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_service' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
			[
				'methods'             => 'PUT',
				'callback'            => [ __CLASS__, 'update_service' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
			[
				'methods'             => \WP_REST_Server::DELETABLE,
				'callback'            => [ __CLASS__, 'delete_service' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
		] );

		// ------------------------------------------------------------------
		// Works
		// ------------------------------------------------------------------
		register_rest_route( self::REST_NAMESPACE, '/works', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_works' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
				'args'                => [
					'search'         => [ 'type' => 'string',  'default' => '', 'sanitize_callback' => 'sanitize_text_field' ],
					'page'           => [ 'type' => 'integer', 'default' => 1,  'minimum' => 1 ],
					'per_page'       => [ 'type' => 'integer', 'default' => 20, 'minimum' => 1, 'maximum' => 100 ],
					'payment_status' => [
						'type'    => 'string',
						'default' => '',
						'enum'    => [ '', 'paid', 'partial', 'unpaid' ],
					],
					'customer_id'    => [ 'type' => 'integer', 'default' => 0, 'minimum' => 0 ],
					// Only the works that point at a deleted backup location.
					'storage_alert'  => [ 'type' => 'boolean', 'default' => false ],
					// Event date order. Ascending stays the default (the Dashboard and the Calendar rely on it).
					'order'          => [ 'type' => 'string', 'default' => 'asc', 'enum' => [ 'asc', 'desc' ] ],
					// Only the works of one event year ('' = every year).
					'year'           => [ 'type' => 'string', 'default' => '', 'pattern' => '^(\d{4})?$' ],
					// '' = everyone, 'admin' = the works of the site owner, 'collaborator:<id>' = the works owned by that collaborator.
					'owner'          => [ 'type' => 'string', 'default' => '', 'pattern' => '^(admin|collaborator:\d+)?$' ],
				],
			],
			[
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => [ __CLASS__, 'create_work' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
		] );

		// The event years that have at least one work, newest first (the Year selects of the Works list and of Pro).
		register_rest_route( self::REST_NAMESPACE, '/works-years', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'get_works_years' ],
			'permission_callback' => [ __CLASS__, 'data_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/works/(?P<id>\d+)', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_work' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
			[
				'methods'             => 'PUT',
				'callback'            => [ __CLASS__, 'update_work' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
			[
				'methods'             => \WP_REST_Server::DELETABLE,
				'callback'            => [ __CLASS__, 'delete_work' ],
				'permission_callback' => [ __CLASS__, 'data_permission' ],
			],
		] );

		// ------------------------------------------------------------------
		// Can-delete checks
		// ------------------------------------------------------------------
		register_rest_route( self::REST_NAMESPACE, '/customers/(?P<id>\d+)/can-delete', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'can_delete_customer' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/services/(?P<id>\d+)/can-delete', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'can_delete_service' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/works/(?P<id>\d+)/can-delete', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'can_delete_work' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		// ------------------------------------------------------------------
		// Calendar — GET /calendar?from=YYYY-MM-DD&to=YYYY-MM-DD
		//
		// Pro registers the identical route (its version also merges in
		// ftnc_task entries, which this plugin has no concept of), and WP's
		// REST dispatcher uses whichever handler registered first. Only
		// register this standalone version when Pro is absent, so a Pro
		// site always gets the superset behaviour instead of the two
		// silently racing for the same URL.
		// ------------------------------------------------------------------
		if ( ! defined( 'FOTO_PRO_VERSION' ) ) {
			register_rest_route( self::REST_NAMESPACE, '/calendar', [
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_calendar_works' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
				'args'                => [
					'from' => [ 'type' => 'string', 'required' => true ],
					'to'   => [ 'type' => 'string', 'required' => true ],
				],
			] );
		}

		// ------------------------------------------------------------------
		// Payment Types
		// ------------------------------------------------------------------
		register_rest_route( self::REST_NAMESPACE, '/payment-types', [
			[
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => [ __CLASS__, 'get_payment_types' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
			[
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => [ __CLASS__, 'create_payment_type' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
				'args'                => [
					'label' => [
						'type'              => 'string',
						'required'          => true,
						'sanitize_callback' => 'sanitize_text_field',
					],
				],
			],
		] );

		register_rest_route( self::REST_NAMESPACE, '/dashboard-stats', [
			'methods'             => \WP_REST_Server::READABLE,
			'callback'            => [ __CLASS__, 'get_dashboard_stats' ],
			'permission_callback' => [ __CLASS__, 'admin_permission' ],
		] );

		register_rest_route( self::REST_NAMESPACE, '/payment-types/(?P<id>\d+)', [
			[
				'methods'             => 'PUT',
				'callback'            => [ __CLASS__, 'update_payment_type' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
				'args'                => [
					'label' => [
						'type'              => 'string',
						'required'          => true,
						'sanitize_callback' => 'sanitize_text_field',
					],
				],
			],
			[
				'methods'             => \WP_REST_Server::DELETABLE,
				'callback'            => [ __CLASS__, 'delete_payment_type' ],
				'permission_callback' => [ __CLASS__, 'admin_permission' ],
			],
		] );
	}

	// ---------------------------------------------------------------------------
	// Permission callbacks
	// ---------------------------------------------------------------------------

	public static function admin_permission( $request = null ): bool {
		$decision = Fotonic_Rest_Access::decide( $request );
		if ( null !== $decision ) {
			return $decision && current_user_can( 'manage_options' );
		}
		return current_user_can( 'manage_options' ) &&
			(bool) wp_verify_nonce(
				sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_WP_NONCE'] ?? '' ) ),
				'wp_rest'
			);
	}

	/**
	 * @return bool|\WP_Error False (generic 401/403) when the nonce or the capability is missing;
	 *                        a 423 with an explanation when only the Vault is locked, which is
	 *                        what a second browser tab hits after the Vault was locked elsewhere.
	 */
	public static function vault_download_permission( \WP_REST_Request $request ) {
		$decision = Fotonic_Rest_Access::decide( $request );
		if ( false === $decision ) {
			return false;
		}
		if ( null === $decision ) {
			// Verify REST nonce from X-WP-Nonce header or _wpnonce query param.
			$nonce = $request->get_header( 'x_wp_nonce' );
			if ( empty( $nonce ) ) {
				$nonce = $request->get_param( '_wpnonce' );
			}
			if ( empty( $nonce ) || ! wp_verify_nonce( sanitize_text_field( (string) $nonce ), 'wp_rest' ) ) {
				return false;
			}
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return false;
		}
		if ( ! Fotonic_Vault::is_unlocked() ) {
			if ( ! Fotonic_Vault::is_setup() ) {
				// No Vault at all: nothing to unlock and the files are plain. A file kept under the
				// Vault layer (.enc) without a key is still refused by vault_download() with a 422.
				return true;
			}
			return new \WP_Error(
				'vault_locked',
				__( 'The Vault is locked, so this file cannot be opened. Unlock the Vault (it may have been locked in another tab or window) and try again.', 'eleva-crm-for-photographers' ),
				[ 'status' => 423 ]
			);
		}
		return true;
	}

	/**
	 * Permission callback for customer/work data endpoints.
	 * Delegates to the standard admin nonce check.
	 *
	 * @return bool
	 */
	public static function data_permission( $request = null ): bool {
		return self::admin_permission( $request );
	}

	// ---------------------------------------------------------------------------
	// Vault endpoints
	// ---------------------------------------------------------------------------

	/**
	 * POST /vault/setup
	 * Body: { password }
	 * Stages a pending vault (nothing live yet) and returns the QR for the authenticator.
	 * Returns: { staged, qr_uri }
	 */
	public static function vault_setup( \WP_REST_Request $req ): \WP_REST_Response {
		if ( Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'already_setup', 'message' => __( 'Vault is already configured. Use change-password to update credentials.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}

		$body     = $req->get_json_params();
		$password = isset( $body['password'] ) ? (string) $body['password'] : '';

		if ( '' === $password ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_password', 'message' => __( 'Password is required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		if ( strlen( $password ) < Fotonic_Vault::MIN_PASSWORD_LENGTH ) {
			/* translators: %d: minimum number of characters. */
			return self::password_too_short_response( __( 'Vault password must be at least %d characters.', 'eleva-crm-for-photographers' ) );
		}

		$totp_secret = Fotonic_TOTP::generate_secret();
		if ( ! Fotonic_Vault::stage_setup( $password, $totp_secret ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'setup_failed', 'message' => __( 'Vault setup failed.', 'eleva-crm-for-photographers' ) ],
				500
			);
		}

		self::audit_log( 'vault_setup_staged' );

		return new \WP_REST_Response( [
			'staged' => true,
			'qr_uri' => self::totp_qr_uri( $totp_secret ),
		], 200 );
	}

	/**
	 * POST /vault/setup/confirm
	 * Body: { password, otp }
	 * Promotes the staged vault once the OTP from the authenticator is proven.
	 * Returns: { setup: true }
	 */
	public static function vault_setup_confirm( \WP_REST_Request $req ): \WP_REST_Response {
		// One attempt at a time per vault; the lock is released when $attempts goes out of scope.
		$attempts = Fotonic_Vault_Attempts::acquire( 'credentials' );
		if ( null === $attempts || $attempts->exhausted() ) {
			return self::rate_limited_response();
		}

		if ( Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'already_setup', 'message' => __( 'Vault is already configured. Use change-password to update credentials.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}

		if ( ! Fotonic_Vault::has_pending_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'no_pending_setup', 'message' => __( 'No vault setup is in progress. Start again.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$body     = $req->get_json_params();
		$password = isset( $body['password'] ) ? (string) $body['password'] : '';
		$otp      = isset( $body['otp'] )      ? (string) $body['otp']      : '';

		if ( Fotonic_Vault::confirm_setup( $password, $otp ) ) {
			$attempts->clear();
			self::audit_log( 'vault_setup_confirmed' );
			return new \WP_REST_Response( [ 'setup' => true ], 200 );
		}

		$attempts->failed();
		self::audit_log( 'vault_setup_confirm_fail' );
		return new \WP_REST_Response(
			[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
			401
		);
	}

	/**
	 * POST /vault/unlock
	 * Body: { password, otp }
	 * Returns: { unlocked: true }
	 */
	public static function vault_unlock( \WP_REST_Request $req ): \WP_REST_Response {
		$attempts = Fotonic_Vault_Attempts::acquire( 'credentials' );
		if ( null === $attempts ) {
			return self::rate_limited_response(); // Another attempt is still being checked.
		}
		if ( $attempts->exhausted() ) {
			return new \WP_REST_Response(
				array( 'code' => 'rate_limited', 'message' => __( 'Too many failed attempts. Try again in 15 minutes.', 'eleva-crm-for-photographers' ) ),
				429
			);
		}

		$body     = $req->get_json_params();
		$password = isset( $body['password'] ) ? (string) $body['password'] : '';
		$otp      = isset( $body['otp'] )      ? (string) $body['otp']      : '';

		if ( empty( $password ) || empty( $otp ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_fields', 'message' => __( 'Password and OTP are required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$ok = Fotonic_Vault::unlock( $password, $otp );
		if ( ! $ok ) {
			$attempts->failed();
			self::audit_log( 'vault_unlock_fail' );
			return new \WP_REST_Response(
				[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
				401
			);
		}

		$attempts->clear();
		self::audit_log( 'vault_unlock_ok' );

		return new \WP_REST_Response( [ 'unlocked' => true ], 200 );
	}

	/**
	 * POST /vault/choice
	 * Body: { choice: 'skipped' }
	 * Remembers "Not now" on the first-run screen. Setting the Vault up is the other answer
	 * and goes through /vault/setup. Returns: { choice }
	 */
	public static function vault_choice( \WP_REST_Request $req ): \WP_REST_Response {
		if ( Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'already_setup', 'message' => __( 'Vault is already configured. Use change-password to update credentials.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}
		$body   = $req->get_json_params();
		$choice = is_array( $body ) && isset( $body['choice'] ) ? sanitize_key( (string) $body['choice'] ) : '';
		if ( ! Fotonic_Vault::set_choice( $choice ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'invalid_choice', 'message' => __( 'Invalid choice.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}
		return new \WP_REST_Response( [ 'choice' => Fotonic_Vault::get_choice() ], 200 );
	}

	/**
	 * POST /vault/encrypt-existing
	 * Does one small step of the job that encrypts the data that was entered before the Vault
	 * (or before a release added protected fields). Needs the Vault unlocked. Call it again until
	 * the status is 'done'. Returns the job status: { status, phase, percent, eta_seconds, ... }.
	 */
	public static function vault_encrypt_existing( \WP_REST_Request $_req ): \WP_REST_Response {
		$key = Fotonic_Vault::get_session_key();
		if ( null === $key ) {
			return new \WP_REST_Response(
				[ 'code' => 'vault_locked', 'message' => __( 'Unlock the Vault to continue encrypting your data.', 'eleva-crm-for-photographers' ) ],
				423
			);
		}
		return new \WP_REST_Response( Fotonic_Vault_Encrypt_Existing::run_batch( $key ), 200 );
	}

	/** POST /vault/encrypt-existing/pause */
	public static function vault_encrypt_pause( \WP_REST_Request $_req ): \WP_REST_Response {
		if ( ! Fotonic_Vault_Encrypt_Existing::pause() ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_running', 'message' => __( 'The encryption is not running.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}
		return new \WP_REST_Response( Fotonic_Vault_Encrypt_Existing::status(), 200 );
	}

	/**
	 * POST /vault/encrypt-existing/cancel
	 * The way out of a job that cannot finish. Safe for the data: records that are part plain and part
	 * encrypted read fine, and the next status read creates a new pending job. Returns the (now empty) status.
	 */
	public static function vault_encrypt_cancel( \WP_REST_Request $_req ): \WP_REST_Response {
		Fotonic_Vault_Encrypt_Existing::cancel();
		return new \WP_REST_Response( Fotonic_Vault_Encrypt_Existing::status(), 200 );
	}

	/** POST /vault/encrypt-existing/resume */
	public static function vault_encrypt_resume( \WP_REST_Request $_req ): \WP_REST_Response {
		if ( ! Fotonic_Vault_Encrypt_Existing::resume() ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_paused', 'message' => __( 'The encryption is not paused.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}
		return new \WP_REST_Response( Fotonic_Vault_Encrypt_Existing::status(), 200 );
	}

	/**
	 * POST /vault/lock
	 * Returns: { locked: true }
	 */
	public static function vault_lock( \WP_REST_Request $req ): \WP_REST_Response {
		// The Lock button locks everything (every browser and device). The idle timer of the SPA
		// asks for scope "device": a tab that sat idle must not lock a second computer in use.
		$everywhere = 'device' !== sanitize_key( (string) $req->get_param( 'scope' ) );
		if ( $everywhere ) {
			Fotonic_Vault::lock_everywhere();
		} else {
			Fotonic_Vault::lock();
		}
		self::audit_log( $everywhere ? 'vault_lock_everywhere' : 'vault_lock' );
		return new \WP_REST_Response( [ 'locked' => true ], 200 );
	}

	/**
	 * POST /vault/touch { idle: seconds since the last activity in the browser }
	 * The only request that postpones the 15 minute inactivity limit; vault/status never does.
	 * Returns: { unlocked: true }, or 423 when the session is already locked or expired.
	 */
	public static function vault_touch( \WP_REST_Request $req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::touch( (int) $req->get_param( 'idle' ) ) ) {
			return self::vault_locked_response();
		}
		return new \WP_REST_Response( [ 'unlocked' => true ], 200 );
	}

	/**
	 * GET /vault/status
	 * Returns: { setup, choice, encrypt_pending, encrypt, unlocked, scheme, kit_ok, totp_pending, email_hint }
	 */
	public static function vault_status( \WP_REST_Request $_req ): \WP_REST_Response {
		Fotonic_Vault_Encrypt_Existing::ensure_job(); // A Vault from before the current field list gets one pending job.
		return new \WP_REST_Response( [
			'setup'        => Fotonic_Vault::is_setup(),
			'choice'       => Fotonic_Vault::get_choice(),
			'encrypt_pending' => Fotonic_Vault_Encrypt_Existing::is_pending(),
			'encrypt'      => Fotonic_Vault_Encrypt_Existing::status(),
			'unlocked'     => Fotonic_Vault::is_unlocked(),
			'scheme'       => Fotonic_Vault::get_scheme(),
			'kit_ok'       => Fotonic_Vault::is_recovery_kit_ok(),
			'fingerprint_count' => Fotonic_Vault_Fingerprint::count(),
			'totp_pending' => Fotonic_Vault::has_pending_totp(),
			'email_hint'   => Fotonic_Vault_Mailer::mask_email( Fotonic_Vault_Mailer::recipient() ),
		], 200 );
	}

	/**
	 * The name a stored file is shown and downloaded under: the name on disk without the Vault
	 * layer suffix, unless a filter gives it a better one (Pro: a quote PDF keeps its quote code,
	 * not the random suffix of the stored file).
	 *
	 * @param int    $attachment_id Attachment ID.
	 * @param string $real_file     Path of the stored file.
	 * @return string
	 */
	public static function attachment_download_name( int $attachment_id, string $real_file ): string {
		$name     = Fotonic_File_Crypt::plain_name( basename( $real_file ) );
		$filtered = apply_filters( 'ftnc_attachment_download_name', $name, $attachment_id, $real_file );
		return is_string( $filtered ) && '' !== $filtered ? $filtered : $name;
	}

	/**
	 * POST /work-files (multipart, field `file`)
	 * Stores one document of a work in the private folder, under the Vault layer when a Vault is set up.
	 * Vault set up and locked: 423 (the name could not be protected). A cipher job or a restore running: 423.
	 */
	public static function upload_work_file( \WP_REST_Request $req ): \WP_REST_Response {
		wp_raise_memory_limit( 'admin' ); // The document is encrypted in memory: ask for the room WordPress allows the admin.
		$job = self::encrypt_job_response();
		if ( $job ) {
			return $job;
		}
		$key = Fotonic_Vault::get_session_key();
		if ( null === $key && Fotonic_Vault::is_setup() ) {
			return self::vault_locked_response();
		}
		$files = $req->get_file_params();
		if ( empty( $files['file'] ) || ! is_array( $files['file'] ) ) {
			return new \WP_REST_Response( [ 'code' => 'ftnc_file_upload', 'message' => __( 'The file could not be uploaded.', 'eleva-crm-for-photographers' ) ], 400 );
		}
		$out = Fotonic_Work_Files::store_upload( $files['file'], $key, get_current_user_id() );
		if ( is_wp_error( $out ) ) {
			$data = $out->get_error_data();
			return new \WP_REST_Response( [ 'code' => $out->get_error_code(), 'message' => $out->get_error_message() ], is_array( $data ) && isset( $data['status'] ) ? (int) $data['status'] : 400 );
		}
		return new \WP_REST_Response( array_merge( [ 'type' => 'attachment', 'label' => '' ], $out ), 201 );
	}

	/**
	 * GET /work-files/skipped
	 * The documents the last "encrypt existing data" job left in the media library, with the reason and a name
	 * (their own: a library file has a plain name). `uses` says where else a shared file is used.
	 */
	public static function skipped_work_files(): \WP_REST_Response {
		$out = [];
		foreach ( Fotonic_Work_Files::skipped_list() as $row ) {
			$id = (int) $row['id'];
			if ( null === get_post( $id ) ) {
				continue; // Gone since.
			}
			$out[] = [
				'id'       => $id,
				'filename' => wp_basename( (string) get_attached_file( $id ) ),
				'why'      => (string) $row['why'],
				'uses'     => array_values( (array) ( $row['uses'] ?? [] ) ),
			];
		}
		return new \WP_REST_Response( [ 'files' => $out ], 200 );
	}

	/**
	 * GET /vault-download/{id}
	 * Streams WP attachment file. Permission callback already checks vault + capability.
	 *
	 * Returns WP_REST_Response for error cases. For the success path, outputs headers
	 * and calls readfile() + exit() — this is required for binary file streaming and
	 * is a recognised exception to the "return WP_REST_Response" convention.
	 *
	 * @return \WP_REST_Response On error only; success path terminates via exit().
	 */
	public static function vault_download( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || ! is_a( $post, 'WP_Post' ) || strpos( $post->post_mime_type, '/' ) === false ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'File not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		$file = get_attached_file( $id );
		if ( ! $file || ! file_exists( $file ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'file_missing', 'message' => __( 'File not found on disk.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		// Verify the resolved path is inside the uploads directory (path traversal guard).
		$real_file    = realpath( $file );
		$real_basedir = realpath( wp_upload_dir()['basedir'] );
		if ( ! $real_file || ! $real_basedir || strpos( $real_file, rtrim( $real_basedir, '/' ) . '/' ) !== 0 ) {
			return new \WP_REST_Response(
				[ 'code' => 'forbidden', 'message' => __( 'Access denied.', 'eleva-crm-for-photographers' ) ],
				403
			);
		}

		wp_raise_memory_limit( 'admin' ); // A document under the Vault layer is decrypted in memory.

		// Ownership: a work lists the file, or it is the caller's own upload that no work lists yet
		// (a person who just added it in a form must be able to preview it before saving).
		if ( ! Fotonic_Work_Files::can_open( $id, get_current_user_id() ) ) {
			return new \WP_REST_Response( array( 'code' => 'forbidden', 'message' => __( 'Access denied.', 'eleva-crm-for-photographers' ) ), 403 );
		}

		// A file kept under the Vault layer (quote PDFs from Pro) is decrypted in memory: the key is the session key.
		$plain = null;
		if ( Fotonic_File_Crypt::is_encrypted( $real_file ) ) {
			$key   = Fotonic_Vault::get_session_key();
			$plain = null === $key ? false : Fotonic_File_Crypt::decrypt_file( $real_file, $key );
			if ( false === $plain ) {
				return new \WP_REST_Response(
					[ 'code' => 'file_unreadable', 'message' => __( 'This file is encrypted and cannot be opened with the current Vault key.', 'eleva-crm-for-photographers' ) ],
					422
				);
			}
		}

		// Sanitize headers before output.
		$mime     = sanitize_mime_type( $post->post_mime_type );
		if ( Fotonic_Work_Files::is_work_file( $id ) ) {
			// The name of one of our files is stored under the Vault layer: the real name, or a refusal.
			$real_name = Fotonic_Work_Files::name_of( $id, Fotonic_Vault::get_session_key() );
			if ( null === $real_name ) {
				return new \WP_REST_Response(
					[ 'code' => 'file_unreadable', 'message' => __( 'This file is encrypted and cannot be opened with the current Vault key.', 'eleva-crm-for-photographers' ) ],
					422
				);
			}
			$filename = sanitize_file_name( $real_name );
		} else {
			$filename = sanitize_file_name( self::attachment_download_name( $id, $real_file ) );
		}
		// Strip any CRLF that could cause header injection.
		$filename = str_replace( [ "\r", "\n" ], '', $filename );

		// Disable output buffering to stream efficiently.
		if ( ob_get_level() ) {
			ob_end_clean();
		}

		nocache_headers();
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- MIME and filename sanitized above.
		header( 'Content-Type: ' . $mime );
		header( 'Content-Disposition: attachment; filename="' . esc_attr( $filename ) . '"' );
		header( 'Content-Length: ' . ( null === $plain ? (int) filesize( $real_file ) : strlen( $plain ) ) );
		header( 'X-Content-Type-Options: nosniff' );

		if ( null !== $plain ) {
			echo $plain; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- decrypted binary file, not HTML.
			exit;
		}
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		readfile( $real_file );
		exit; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Binary stream requires exit to prevent WP HTML appended after file content.
	}

	// ---------------------------------------------------------------------------
	// Vault management
	// ---------------------------------------------------------------------------

	// ---------------------------------------------------------------------------
	// Vault: fingerprint unlock (WebAuthn PRF), see Fotonic_Vault_Fingerprint
	// ---------------------------------------------------------------------------

	/** GET /vault/fingerprint: the enrolled devices (no secrets). */
	public static function vault_fingerprint_list( \WP_REST_Request $_req ): \WP_REST_Response {
		/**
		 * Filters the enrolled devices as the screen receives them. A device may carry a `note` (plain text) shown under it.
		 *
		 * @param array[] $devices Public view of each device.
		 */
		$devices = apply_filters( 'ftnc_vault_fingerprint_devices', Fotonic_Vault_Fingerprint::devices() );
		return new \WP_REST_Response( [ 'devices' => $devices ], 200 );
	}

	/**
	 * POST /vault/fingerprint/begin { password, otp }
	 * Enrolment step 1: fresh password + code, then the PRF salt and a single-use token.
	 */
	public static function vault_fingerprint_begin( \WP_REST_Request $req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_unlocked() ) {
			return self::vault_locked_response();
		}
		if ( ! Fotonic_Vault::is_setup() || Fotonic_Vault::get_scheme() < 2 ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_setup', 'message' => __( 'Vault is not set up.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$attempts = Fotonic_Vault_Attempts::acquire( 'credentials' );
		if ( null === $attempts ) {
			return self::rate_limited_response();
		}
		if ( $attempts->exhausted() ) {
			return new \WP_REST_Response(
				array( 'code' => 'rate_limited', 'message' => __( 'Too many failed attempts. Try again in 15 minutes.', 'eleva-crm-for-photographers' ) ),
				429
			);
		}

		$body     = $req->get_json_params();
		$password = isset( $body['password'] ) ? (string) $body['password'] : '';
		$otp      = isset( $body['otp'] )      ? (string) $body['otp']      : '';
		if ( '' === $password || '' === $otp ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_fields', 'message' => __( 'Password and OTP are required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		if ( ! Fotonic_Vault::verify_credentials( $password, $otp ) ) {
			$attempts->failed();
			self::audit_log( 'vault_fingerprint_begin_fail' );
			return new \WP_REST_Response(
				[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
				401
			);
		}

		$attempts->clear();
		$user_id = get_current_user_id();
		/**
		 * Filters what the page receives to create the passkey. Optional keys the page reads: `challenge` (base64url)
		 * and `exclude` (credential ids the browser must not register again).
		 *
		 * @param array $data    { token, salt }.
		 * @param int   $user_id User that is enrolling.
		 */
		$data = apply_filters( 'ftnc_vault_fingerprint_begin', Fotonic_Vault_Fingerprint::begin_enroll( $user_id ), $user_id );
		return new \WP_REST_Response( $data, 200 );
	}

	/**
	 * POST /vault/fingerprint/finish { token, cred_id, label, host, kek }
	 * Enrolment step 2: the browser sends the key it derived from the device secret.
	 */
	public static function vault_fingerprint_finish( \WP_REST_Request $req ): \WP_REST_Response {
		$mk = Fotonic_Vault::get_session_key();
		if ( null === $mk ) {
			return self::vault_locked_response();
		}
		$lock = Fotonic_Vault_Attempts::acquire( 'fingerprint' ); // Serialises the read-modify-write of the device list.
		if ( null === $lock ) {
			return self::rate_limited_response();
		}

		$body   = $req->get_json_params();
		$result = Fotonic_Vault_Fingerprint::finish_enroll(
			get_current_user_id(),
			$mk,
			isset( $body['token'] )   ? (string) $body['token']   : '',
			isset( $body['cred_id'] ) ? (string) $body['cred_id'] : '',
			isset( $body['label'] )   ? (string) $body['label']   : '',
			isset( $body['host'] )    ? sanitize_text_field( (string) $body['host'] ) : '',
			isset( $body['kek'] )     ? (string) $body['kek']     : ''
		);

		if ( empty( $result['ok'] ) ) {
			$code    = (string) ( $result['code'] ?? 'bad_request' );
			$status  = 'too_many_devices' === $code ? 409 : 400;
			$message = 'enroll_expired' === $code
				? __( 'The fingerprint setup took too long. Start again.', 'eleva-crm-for-photographers' )
				: ( 'too_many_devices' === $code
					? __( 'Too many devices. Remove one first.', 'eleva-crm-for-photographers' )
					: __( 'Could not set up the fingerprint.', 'eleva-crm-for-photographers' ) );
			return new \WP_REST_Response( [ 'code' => $code, 'message' => $message ], $status );
		}

		self::audit_log( 'vault_fingerprint_enrolled', [ 'label' => $result['device']['label'] ] );
		/**
		 * Fires after a device was enrolled, while the device list is still locked.
		 *
		 * @param string          $cred_id Credential id of the device.
		 * @param WP_REST_Request $req     The "finish" request.
		 * @param int             $user_id User that enrolled.
		 */
		do_action( 'ftnc_vault_fingerprint_enrolled', (string) $result['device']['cred_id'], $req, get_current_user_id() );
		return new \WP_REST_Response( [ 'device' => $result['device'] ], 200 );
	}

	/** GET /vault/fingerprint/challenge?host=: the devices enrolled for this host name, with the salts to ask for. */
	public static function vault_fingerprint_challenge( \WP_REST_Request $req ): \WP_REST_Response {
		$host = sanitize_text_field( (string) $req->get_param( 'host' ) );
		return new \WP_REST_Response( [ 'devices' => Fotonic_Vault_Fingerprint::challenge( $host ) ], 200 );
	}

	/**
	 * POST /vault/fingerprint/unlock { cred_id, gen, kek_cur, kek_next }
	 * The only proof is that the wrap opens with the key the device produced. Own attempts bucket, so
	 * wrong guesses here never lock the password route.
	 */
	public static function vault_fingerprint_unlock( \WP_REST_Request $req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_setup() || Fotonic_Vault::get_scheme() < 2 ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_setup', 'message' => __( 'Vault is not set up.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}
		$attempts = Fotonic_Vault_Attempts::acquire( 'fingerprint' );
		if ( null === $attempts ) {
			return self::rate_limited_response();
		}
		if ( $attempts->exhausted() ) {
			return new \WP_REST_Response(
				array( 'code' => 'rate_limited', 'message' => __( 'Too many failed attempts. Try again in 15 minutes.', 'eleva-crm-for-photographers' ) ),
				429
			);
		}

		$body   = $req->get_json_params();
		$result = Fotonic_Vault_Fingerprint::unlock(
			isset( $body['cred_id'] )  ? (string) $body['cred_id']  : '',
			isset( $body['gen'] )      ? (int) $body['gen']         : 0,
			isset( $body['kek_cur'] )  ? (string) $body['kek_cur']  : '',
			isset( $body['kek_next'] ) ? (string) $body['kek_next'] : ''
		);

		if ( ! empty( $result['ok'] ) && ! Fotonic_Vault::unlock_with_key( $result['mk'] ) ) {
			// The wrap opened but holds a key that is no longer the Vault's: it can never work again.
			Fotonic_Vault_Fingerprint::remove( isset( $body['cred_id'] ) ? (string) $body['cred_id'] : '' );
			self::audit_log( 'vault_fingerprint_device_outdated', [ 'label' => $result['label'] ] );
			return new \WP_REST_Response(
				[ 'code' => 'device_outdated', 'message' => __( 'This fingerprint no longer matches the Vault. Use your password and code, then turn the fingerprint on again.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}

		if ( ! empty( $result['ok'] ) ) {
			$attempts->clear();
			self::audit_log( 'vault_fingerprint_unlock_ok', [ 'label' => $result['label'] ] );
			return new \WP_REST_Response( [ 'unlocked' => true ], 200 );
		}

		$code = (string) ( $result['code'] ?? 'invalid' );
		if ( 'stale' === $code ) {
			// Another request rotated first: not a wrong guess, so no failure is counted.
			return new \WP_REST_Response(
				[ 'code' => 'stale', 'message' => __( 'The fingerprint setup changed in the meantime. Try again.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}
		if ( 'bad_request' === $code ) {
			return new \WP_REST_Response(
				[ 'code' => 'bad_request', 'message' => __( 'Could not read the fingerprint answer.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}
		$attempts->failed();
		self::audit_log( 'vault_fingerprint_unlock_fail' );
		return new \WP_REST_Response(
			[ 'code' => 'invalid_fingerprint', 'message' => __( 'The fingerprint was not accepted. Use your password and code.', 'eleva-crm-for-photographers' ) ],
			401
		);
	}

	/** POST /vault/fingerprint/remove { cred_id }: forget one device (Vault unlocked). */
	public static function vault_fingerprint_remove( \WP_REST_Request $req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_unlocked() ) {
			return self::vault_locked_response();
		}
		$lock = Fotonic_Vault_Attempts::acquire( 'fingerprint' );
		if ( null === $lock ) {
			return self::rate_limited_response();
		}
		$body    = $req->get_json_params();
		$cred_id = isset( $body['cred_id'] ) ? (string) $body['cred_id'] : '';
		if ( ! Fotonic_Vault_Fingerprint::remove( $cred_id ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'That device is not in the list.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}
		self::audit_log( 'vault_fingerprint_removed' );
		return new \WP_REST_Response( [ 'removed' => true ], 200 );
	}

	/**
	 * POST /vault/change-password
	 * Body: { current_password, otp, new_password }
	 * Envelope scheme v2: re-wraps MK under new KEK — no PII re-encryption needed.
	 */
	public static function vault_change_password( \WP_REST_Request $req ): \WP_REST_Response {
		$attempts = Fotonic_Vault_Attempts::acquire( 'credentials' );
		if ( null === $attempts ) {
			return self::rate_limited_response(); // Another attempt is still being checked.
		}
		if ( $attempts->exhausted() ) {
			return new \WP_REST_Response(
				array( 'code' => 'rate_limited', 'message' => __( 'Too many failed attempts. Try again in 15 minutes.', 'eleva-crm-for-photographers' ) ),
				429
			);
		}

		$body             = $req->get_json_params();
		$current_password = isset( $body['current_password'] ) ? (string) $body['current_password'] : '';
		$otp              = isset( $body['otp'] )              ? (string) $body['otp']              : '';
		$new_password     = isset( $body['new_password'] )     ? (string) $body['new_password']     : '';

		if ( empty( $current_password ) || empty( $otp ) || empty( $new_password ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_fields', 'message' => __( 'All fields are required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		if ( strlen( $new_password ) < Fotonic_Vault::MIN_PASSWORD_LENGTH ) {
			/* translators: %d: minimum number of characters. */
			return self::password_too_short_response( __( 'Vault password must be at least %d characters.', 'eleva-crm-for-photographers' ) );
		}

		if ( ! Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_setup', 'message' => __( 'Vault is not set up.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$ok = Fotonic_Vault::change_password( $current_password, $otp, $new_password );

		if ( ! $ok ) {
			$attempts->failed();
			self::audit_log( 'vault_password_change_fail' );
			return new \WP_REST_Response(
				[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
				401
			);
		}

		$attempts->clear();
		self::audit_log( 'vault_password_changed' );

		return new \WP_REST_Response( [ 'changed' => true ], 200 );
	}

	/**
	 * POST /vault/reset-totp
	 * Body: { password, otp }
	 * Generates a new TOTP secret while keeping the same password.
	 * Works for both legacy scheme v1 and envelope scheme v2.
	 * Returns: { reset: true, qr_uri: string }
	 */
	public static function vault_reset_totp( \WP_REST_Request $req ): \WP_REST_Response {
		$attempts = Fotonic_Vault_Attempts::acquire( 'credentials' );
		if ( null === $attempts ) {
			return self::rate_limited_response(); // Another attempt is still being checked.
		}
		if ( $attempts->exhausted() ) {
			return new \WP_REST_Response(
				array( 'code' => 'rate_limited', 'message' => __( 'Too many failed attempts. Try again in 15 minutes.', 'eleva-crm-for-photographers' ) ),
				429
			);
		}

		$body     = $req->get_json_params();
		$password = isset( $body['password'] ) ? (string) $body['password'] : '';
		$otp      = isset( $body['otp'] )      ? (string) $body['otp']      : '';

		if ( empty( $password ) || empty( $otp ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_fields', 'message' => __( 'Password and OTP are required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		if ( ! Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_setup', 'message' => __( 'Vault is not set up.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$salt = (string) get_option( Fotonic_Vault::OPTION_SALT, '' );
		if ( empty( $salt ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'vault_error', 'message' => __( 'Vault configuration error.', 'eleva-crm-for-photographers' ) ],
				500
			);
		}

		$new_totp_secret = '';
		$qr_uri          = '';

		if ( Fotonic_Vault::get_scheme() >= 2 ) {
			// Scheme v2: verify via unlock (checks wrap_pw + wrap_totp), then
			// generate new TOTP and re-wrap under MK.
			$wrap_pw   = (string) get_option( Fotonic_Vault::OPTION_WRAP_PW, '' );
			$wrap_totp = (string) get_option( Fotonic_Vault::OPTION_WRAP_TOTP, '' );
			if ( empty( $wrap_pw ) || empty( $wrap_totp ) ) {
				return new \WP_REST_Response(
					[ 'code' => 'vault_error', 'message' => __( 'Vault configuration error.', 'eleva-crm-for-photographers' ) ],
					500
				);
			}
			$kek_pw = Fotonic_Crypto::derive_key( $password, $salt );
			$mk     = Fotonic_Crypto::unwrap( $wrap_pw, $kek_pw );
			if ( false === $mk ) {
				$attempts->failed();
				return new \WP_REST_Response(
					[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
					401
				);
			}
			$current_totp = Fotonic_Crypto::unwrap( $wrap_totp, $mk );
			if ( false === $current_totp || ! Fotonic_TOTP::verify( $otp, $current_totp ) ) {
				$attempts->failed();
				return new \WP_REST_Response(
					[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
					401
				);
			}
			$new_totp_secret = Fotonic_TOTP::generate_secret();
			$new_wrap_totp   = Fotonic_Crypto::wrap( strtoupper( $new_totp_secret ), $mk );
			if ( empty( $new_wrap_totp ) ) {
				return new \WP_REST_Response(
					[ 'code' => 'encrypt_error', 'message' => __( 'Encryption error.', 'eleva-crm-for-photographers' ) ],
					500
				);
			}
			update_option( Fotonic_Vault::OPTION_WRAP_TOTP, $new_wrap_totp, false );
		} else {
			// Legacy scheme v1 path.
			$encrypted_totp = (string) get_option( Fotonic_Vault::OPTION_TOTP, '' );
			if ( empty( $encrypted_totp ) ) {
				return new \WP_REST_Response(
					[ 'code' => 'vault_error', 'message' => __( 'Vault configuration error.', 'eleva-crm-for-photographers' ) ],
					500
				);
			}
			$key         = Fotonic_Crypto::derive_key( $password, $salt );
			$totp_secret = Fotonic_Crypto::decrypt( $encrypted_totp, $key );
			if ( empty( $totp_secret ) || ! Fotonic_TOTP::verify( $otp, $totp_secret ) ) {
				$attempts->failed();
				return new \WP_REST_Response(
					[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
					401
				);
			}
			$new_totp_secret    = Fotonic_TOTP::generate_secret();
			$new_encrypted_totp = Fotonic_Crypto::encrypt( strtoupper( $new_totp_secret ), $key );
			if ( empty( $new_encrypted_totp ) ) {
				return new \WP_REST_Response(
					[ 'code' => 'encrypt_error', 'message' => __( 'Encryption error.', 'eleva-crm-for-photographers' ) ],
					500
				);
			}
			update_option( Fotonic_Vault::OPTION_TOTP, $new_encrypted_totp, false );
		}

		$attempts->clear();

		$site_name = get_bloginfo( 'name' ) ?: 'Eleva CRM';
		$label     = $site_name . ':' . wp_get_current_user()->user_email;
		$qr_uri    = Fotonic_TOTP::get_uri( $new_totp_secret, $label, $site_name );

		return new \WP_REST_Response( [
			'reset'  => true,
			'qr_uri' => $qr_uri,
		], 200 );
	}

	// ---------------------------------------------------------------------------
	// Vault recovery kit, recovery and reset endpoints
	// ---------------------------------------------------------------------------

	/**
	 * POST /vault/recovery-kit
	 * Issues a new recovery phrase + code (replacing the old ones), emails them
	 * to the administration address and returns them once for on-screen display.
	 * Returns: { recovery_code, recovery_phrase, email_sent, email_hint }
	 */
	public static function vault_recovery_kit( \WP_REST_Request $_req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_unlocked() ) {
			return self::vault_locked_response();
		}

		$kit = Fotonic_Vault::issue_recovery_kit();
		if ( ! is_array( $kit ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'kit_failed', 'message' => __( 'Could not create the recovery kit.', 'eleva-crm-for-photographers' ) ],
				500
			);
		}

		$email_sent = Fotonic_Vault_Mailer::send_recovery_kit( $kit['recovery_code'], $kit['recovery_phrase'] );
		self::audit_log( 'vault_kit_issued', [ 'email_sent' => $email_sent ] );

		return new \WP_REST_Response( [
			'recovery_code'   => $kit['recovery_code'],
			'recovery_phrase' => $kit['recovery_phrase'],
			'email_sent'      => $email_sent,
			'email_hint'      => Fotonic_Vault_Mailer::mask_email( Fotonic_Vault_Mailer::recipient() ),
		], 200 );
	}

	/**
	 * POST /vault/recovery-kit/ack
	 * Body: { ack: bool }
	 * Records that the user has seen and verified the current kit.
	 * Returns: { ack }
	 */
	public static function vault_recovery_kit_ack( \WP_REST_Request $req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_unlocked() ) {
			return self::vault_locked_response();
		}

		$body = $req->get_json_params();
		$ack  = ! empty( $body['ack'] );

		if ( ! Fotonic_Vault::set_recovery_ack( $ack ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'kit_missing', 'message' => __( 'There is no recovery kit to confirm. Create one first.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}

		self::audit_log( 'vault_kit_ack', [ 'ack' => $ack ] );
		return new \WP_REST_Response( [ 'ack' => $ack ], 200 );
	}

	/**
	 * POST /vault/recovery/begin
	 * Body: { recovery_secret, new_password }
	 * Opens the vault from a recovery phrase or code, sets a new password and
	 * stages a new authenticator secret (confirmed later via /vault/totp/confirm).
	 * Rate-limited to 5 failures / 15 min.
	 * Returns: { recovered: true }
	 */
	public static function vault_recovery_begin( \WP_REST_Request $req ): \WP_REST_Response {
		$attempts = Fotonic_Vault_Attempts::acquire( 'recovery' );
		if ( null === $attempts || $attempts->exhausted() ) {
			return self::rate_limited_response();
		}

		$body            = $req->get_json_params();
		$recovery_secret = isset( $body['recovery_secret'] ) ? (string) $body['recovery_secret'] : '';
		$new_password    = isset( $body['new_password'] )    ? (string) $body['new_password']    : '';

		if ( '' === trim( $recovery_secret ) || '' === $new_password ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_fields', 'message' => __( 'All fields are required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		if ( strlen( $new_password ) < Fotonic_Vault::MIN_PASSWORD_LENGTH ) {
			/* translators: %d: minimum number of characters. */
			return self::password_too_short_response( __( 'Vault password must be at least %d characters.', 'eleva-crm-for-photographers' ) );
		}

		if ( ! Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_setup', 'message' => __( 'Vault is not set up.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		if ( ! Fotonic_Vault::recover_with_secret( $recovery_secret, $new_password ) ) {
			$attempts->failed();
			self::audit_log( 'vault_recovery_fail' );
			return new \WP_REST_Response(
				[ 'code' => 'invalid_recovery_secret', 'message' => __( 'That recovery phrase or code is not valid.', 'eleva-crm-for-photographers' ) ],
				401
			);
		}

		$attempts->clear();
		self::audit_log( 'vault_recovery_ok' );
		return new \WP_REST_Response( [ 'recovered' => true ], 200 );
	}

	/**
	 * POST /vault/totp/pending
	 * Returns the QR URI of the authenticator secret a recovery staged. Idempotent:
	 * a reload, a second tab or an auto-lock must never mint a new secret, or the
	 * QR the user already scanned stops working.
	 * Returns: { qr_uri }
	 */
	public static function vault_totp_pending( \WP_REST_Request $_req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_unlocked() ) {
			return self::vault_locked_response();
		}

		if ( ! Fotonic_Vault::has_pending_totp() ) {
			return self::no_pending_totp_response();
		}

		$secret = Fotonic_Vault::get_pending_totp_secret();
		if ( false === $secret ) {
			return new \WP_REST_Response(
				[ 'code' => 'encrypt_error', 'message' => __( 'Encryption error.', 'eleva-crm-for-photographers' ) ],
				500
			);
		}

		return new \WP_REST_Response( [ 'qr_uri' => self::totp_qr_uri( $secret ) ], 200 );
	}

	/**
	 * POST /vault/totp/confirm
	 * Body: { otp }
	 * Promotes the staged authenticator secret once its first OTP is proven.
	 * Shares the recovery failure counter (5 / 15 min).
	 * Returns: { confirmed: true }
	 */
	public static function vault_totp_confirm( \WP_REST_Request $req ): \WP_REST_Response {
		if ( ! Fotonic_Vault::is_unlocked() ) {
			return self::vault_locked_response();
		}

		if ( ! Fotonic_Vault::has_pending_totp() ) {
			return self::no_pending_totp_response();
		}

		$attempts = Fotonic_Vault_Attempts::acquire( 'recovery' );
		if ( null === $attempts || $attempts->exhausted() ) {
			return self::rate_limited_response();
		}

		$body = $req->get_json_params();
		$otp  = isset( $body['otp'] ) ? (string) $body['otp'] : '';

		if ( ! Fotonic_Vault::confirm_pending_totp( $otp ) ) {
			$attempts->failed();
			return new \WP_REST_Response(
				[ 'code' => 'invalid_otp', 'message' => __( 'Invalid OTP code.', 'eleva-crm-for-photographers' ) ],
				401
			);
		}

		$attempts->clear();
		self::audit_log( 'vault_totp_confirmed' );
		return new \WP_REST_Response( [ 'confirmed' => true ], 200 );
	}

	/**
	 * POST /vault/reset/request-code
	 * Emails a one-time reset code to the administration address. Works with the
	 * vault locked. Max 3 requests per hour.
	 * Returns: { sent, email_hint, counts: { customers, works } }
	 */
	public static function vault_reset_request_code( \WP_REST_Request $_req ): \WP_REST_Response {
		// No vault, nothing to reset: do not mail a code or burn the hourly quota.
		if ( ! Fotonic_Vault::is_setup() ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_setup', 'message' => __( 'Vault is not set up.', 'eleva-crm-for-photographers' ) ],
				409
			);
		}

		$code = Fotonic_Vault::request_reset_code();
		if ( false === $code ) {
			return self::rate_limited_response();
		}

		$sent = Fotonic_Vault_Mailer::send_reset_code( $code );
		self::audit_log( 'vault_reset_code_sent', [ 'email_sent' => $sent ] );

		$customers = wp_count_posts( 'ftnc_customer' );
		$works     = wp_count_posts( 'ftnc_work' );

		return new \WP_REST_Response( [
			'sent'       => $sent,
			'email_hint' => Fotonic_Vault_Mailer::mask_email( Fotonic_Vault_Mailer::recipient() ),
			'counts'     => [
				'customers' => isset( $customers->publish ) ? (int) $customers->publish : 0,
				'works'     => isset( $works->publish ) ? (int) $works->publish : 0,
			],
		], 200 );
	}

	/**
	 * POST /vault/reset
	 * Completely delete the vault and all its options.
	 * WARNING: all PII encrypted under the Master Key becomes unrecoverable.
	 *
	 * Body: { confirm: 'RESET', code } OR { confirm: 'RESET', password, otp }.
	 * The email-code path works locked or unlocked. The password + OTP path is
	 * only accepted while the vault is unlocked and shares the unlock rate limit.
	 */
	public static function vault_reset( \WP_REST_Request $req ): \WP_REST_Response {
		$body     = $req->get_json_params();
		$confirm  = isset( $body['confirm'] )  ? (string) $body['confirm']  : '';
		$code     = isset( $body['code'] )     ? trim( (string) $body['code'] ) : '';
		$password = isset( $body['password'] ) ? (string) $body['password'] : '';
		$otp      = isset( $body['otp'] )      ? (string) $body['otp']      : '';

		if ( 'RESET' !== $confirm ) {
			return new \WP_REST_Response(
				[ 'code' => 'confirm_required', 'message' => __( 'Type RESET to confirm.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		// One attempt at a time per vault: the reset-code counter and the credentials
		// counter are both read and written under this lock.
		$attempts = Fotonic_Vault_Attempts::acquire( 'credentials' );
		if ( null === $attempts ) {
			return self::rate_limited_response();
		}

		if ( '' !== $code ) {
			if ( ! Fotonic_Vault::verify_reset_code( $code ) ) {
				self::audit_log( 'vault_reset_code_fail' );
				return new \WP_REST_Response(
					[ 'code' => 'invalid_code', 'message' => __( 'That reset code is not valid or has expired.', 'eleva-crm-for-photographers' ) ],
					403
				);
			}
			$method = 'code';
		} elseif ( '' !== $password && '' !== $otp ) {
			if ( ! Fotonic_Vault::is_unlocked() ) {
				return self::vault_locked_response();
			}

			if ( $attempts->exhausted() ) {
				return self::rate_limited_response();
			}

			if ( ! Fotonic_Vault::verify_credentials( $password, $otp ) ) {
				$attempts->failed();
				self::audit_log( 'vault_reset_credentials_fail' );
				return new \WP_REST_Response(
					[ 'code' => 'invalid_credentials', 'message' => __( 'Invalid password or OTP code.', 'eleva-crm-for-photographers' ) ],
					401
				);
			}
			$attempts->clear();
			$method = 'credentials';
		} else {
			return new \WP_REST_Response(
				[ 'code' => 'missing_fields', 'message' => __( 'A reset code, or your password and OTP, is required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$ok = Fotonic_Vault::reset_vault();
		self::audit_log( 'vault_reset', [ 'method' => $method ] );

		if ( ! $ok ) {
			return new \WP_REST_Response(
				[ 'code' => 'reset_failed', 'message' => __( 'Vault reset failed.', 'eleva-crm-for-photographers' ) ],
				500
			);
		}

		return new \WP_REST_Response( [ 'reset' => true ], 200 );
	}

	/**
	 * Shared 423 answer for routes that need the Master Key.
	 */
	private static function vault_locked_response(): \WP_REST_Response {
		return new \WP_REST_Response(
			[ 'code' => 'vault_locked', 'message' => __( 'The Vault is locked. Unlock it first.', 'eleva-crm-for-photographers' ) ],
			423
		);
	}

	/**
	 * Shared 429 answer.
	 */
	private static function rate_limited_response(): \WP_REST_Response {
		return new \WP_REST_Response(
			[ 'code' => 'rate_limited', 'message' => __( 'Too many attempts. Try again later.', 'eleva-crm-for-photographers' ) ],
			429
		);
	}

	/**
	 * Shared 409 answer when no authenticator secret is waiting for confirmation.
	 */
	private static function no_pending_totp_response(): \WP_REST_Response {
		return new \WP_REST_Response(
			[ 'code' => 'no_pending_totp', 'message' => __( 'No authenticator setup is waiting for confirmation.', 'eleva-crm-for-photographers' ) ],
			409
		);
	}

	/**
	 * Shared 400 answer for a vault password below the minimum length.
	 *
	 * @param string $format Translated sprintf format with one %d.
	 */
	private static function password_too_short_response( string $format ): \WP_REST_Response {
		return new \WP_REST_Response(
			[ 'code' => 'password_too_short', 'message' => sprintf( $format, Fotonic_Vault::MIN_PASSWORD_LENGTH ) ],
			400
		);
	}

	/**
	 * otpauth URI for an authenticator secret, labelled with the site and current user.
	 *
	 * @param string $secret Base32 TOTP secret.
	 */
	private static function totp_qr_uri( string $secret ): string {
		$site_name = get_bloginfo( 'name' ) ?: 'Eleva CRM';
		$label     = $site_name . ':' . wp_get_current_user()->user_email;
		return Fotonic_TOTP::get_uri( $secret, $label, $site_name );
	}

	/**
	 * Re-encrypt all customer PII postmeta with a new key.
	 * Public so Fotonic_Vault::migrate_legacy() can call it.
	 *
	 * @param string $old_key 32-byte old derived key.
	 * @param string $new_key 32-byte new derived key.
	 */
	public static function reencrypt_customers( string $old_key, string $new_key ): void {
		$posts = get_posts( [
			'post_type'      => 'ftnc_customer',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		] );

		foreach ( $posts as $post_id ) {
			$raw = get_post_meta( $post_id, '_ftnc_people', true );
			if ( empty( $raw ) ) {
				continue;
			}
			$people = json_decode( $raw, true );
			if ( ! is_array( $people ) ) {
				continue;
			}

			$changed = false;
			foreach ( $people as &$person ) {
				foreach ( [ 'first_name', 'last_name', 'nationality', 'instagram_username', 'address', 'tin' ] as $field ) {
					if ( ! empty( $person[ $field ] ) && self::looks_encrypted( $person[ $field ] ) ) {
						$plain = Fotonic_Crypto::decrypt( $person[ $field ], $old_key );
						if ( '' !== $plain ) {
							$person[ $field ] = Fotonic_Crypto::encrypt( $plain, $new_key );
							$changed          = true;
						}
					}
				}
				foreach ( [ 'email', 'phone' ] as $field ) {
					if ( ! empty( $person[ $field ] ) && self::looks_encrypted( $person[ $field ] ) ) {
						$plain = Fotonic_Crypto::deterministic_decrypt( $person[ $field ], $old_key );
						if ( '' !== $plain ) {
							$person[ $field ] = Fotonic_Crypto::deterministic_encrypt( $plain, $new_key );
							$changed          = true;
						}
					}
				}
			}
			unset( $person );

			if ( $changed ) {
				update_post_meta( $post_id, '_ftnc_people', wp_slash( wp_json_encode( $people ) ) );
			}
		}
	}

	/**
	 * Re-encrypt all work event address postmeta with a new key.
	 * Public so Fotonic_Vault::migrate_legacy() can call it.
	 *
	 * @param string $old_key 32-byte old derived key.
	 * @param string $new_key 32-byte new derived key.
	 */
	public static function reencrypt_works( string $old_key, string $new_key ): void {
		$posts = get_posts( [
			'post_type'      => 'ftnc_work',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => [ [ 'key' => '_ftnc_event_addresses', 'compare' => 'EXISTS' ] ], // phpcs:ignore WordPress.DB.SlowDBQuery
		] );

		foreach ( $posts as $post_id ) {
			$raw = get_post_meta( $post_id, '_ftnc_event_addresses', true );
			if ( empty( $raw ) ) {
				continue;
			}
			$addresses = json_decode( $raw, true );
			if ( ! is_array( $addresses ) ) {
				continue;
			}

			$changed = false;
			foreach ( $addresses as &$addr ) {
				$street = $addr['street'] ?? '';
				if ( self::looks_encrypted( $street ) ) {
					$plain = Fotonic_Crypto::decrypt( $street, $old_key );
					if ( '' !== $plain ) {
						$addr['street'] = Fotonic_Crypto::encrypt( $plain, $new_key );
						$changed        = true;
					}
				}
			}
			unset( $addr );

			if ( $changed ) {
				update_post_meta( $post_id, '_ftnc_event_addresses', wp_slash( wp_json_encode( $addresses ) ) );
			}
		}
	}

	/** Person PII fields: random-IV encrypted vs deterministic (SQL-searchable). */
	const PEOPLE_RANDOM_FIELDS        = [ 'first_name', 'last_name', 'nationality', 'instagram_username', 'address', 'tin' ];
	const PEOPLE_DETERMINISTIC_FIELDS = [ 'email', 'phone' ];

	/**
	 * Person gender: stored in plain text so it stays readable with the Vault locked.
	 * Anything other than 'male' or 'female' (including a missing value) is ''.
	 *
	 * @param mixed $value Raw value.
	 * @return string 'male', 'female' or ''.
	 */
	public static function sanitize_gender( $value ): string {
		return is_string( $value ) && in_array( $value, [ 'male', 'female' ], true ) ? $value : '';
	}

	/**
	 * Sanitize a people list and encrypt its PII with $key. Exactly one is_main
	 * person comes out (the first flagged one, or the first row). A null key
	 * (Vault never set up) stores sanitized plaintext, as customers always have.
	 * Public so Pro quotes reuse the exact customer scheme.
	 *
	 * A value that is null or missing is "not known to the client", for instance a field the
	 * Vault could not decrypt. When the row carries the `ref` of a stored row (see
	 * decrypt_people()), the stored value is kept exactly as saved instead of being blanked.
	 * An empty string is a deliberate clear and does clear the field.
	 *
	 * @param array       $people Raw person rows.
	 * @param string|null $key    32-byte Vault key, or null.
	 * @param array|null  $stored Rows as currently stored (still encrypted), indexed like `ref`.
	 * @return array
	 */
	public static function encrypt_people( array $people, ?string $key, ?array $stored = null ): array {
		$sanitized = [];
		$has_main  = false;

		foreach ( $people as $person ) {
			if ( ! is_array( $person ) ) {
				continue;
			}

			$is_main  = ! empty( $person['is_main'] ) && ! $has_main;
			$has_main = $has_main || $is_main;
			$old      = self::stored_row( $person, $stored );

			$row = [
				'first_name'         => sanitize_text_field( $person['first_name'] ?? '' ),
				'last_name'          => sanitize_text_field( $person['last_name'] ?? '' ),
				'email'              => sanitize_email( $person['email'] ?? '' ),
				'phone'              => sanitize_text_field( $person['phone'] ?? '' ),
				'nationality'        => sanitize_text_field( $person['nationality'] ?? '' ),
				'instagram_username' => sanitize_text_field( $person['instagram_username'] ?? '' ),
				'address'            => sanitize_text_field( $person['address'] ?? '' ),
				'tin'                => sanitize_text_field( $person['tin'] ?? '' ),
				'gender'             => self::sanitize_gender( $person['gender'] ?? '' ),
			];

			// Fields the client did not send a value for keep what is stored, untouched.
			$kept = [];
			if ( null !== $old ) {
				foreach ( array_merge( self::PEOPLE_RANDOM_FIELDS, self::PEOPLE_DETERMINISTIC_FIELDS ) as $field ) {
					if ( null === ( $person[ $field ] ?? null ) ) {
						$row[ $field ] = isset( $old[ $field ] ) && is_string( $old[ $field ] ) ? $old[ $field ] : '';
						$kept[]        = $field;
					}
				}
				if ( null === ( $person['gender'] ?? null ) ) {
					$row['gender'] = self::sanitize_gender( $old['gender'] ?? '' );
				}
			}

			if ( null !== $key ) {
				// Skip empty strings: encrypting '' yields a short blob that bypasses looks_encrypted().
				foreach ( self::PEOPLE_RANDOM_FIELDS as $field ) {
					if ( '' !== $row[ $field ] && ! in_array( $field, $kept, true ) ) {
						$row[ $field ] = Fotonic_Crypto::encrypt( $row[ $field ], $key );
					}
				}
				foreach ( self::PEOPLE_DETERMINISTIC_FIELDS as $field ) {
					if ( '' !== $row[ $field ] && ! in_array( $field, $kept, true ) ) {
						$row[ $field ] = Fotonic_Crypto::deterministic_encrypt( $row[ $field ], $key );
					}
				}
			}

			$row['is_main'] = (bool) $is_main;
			$sanitized[]    = $row;
		}

		if ( ! empty( $sanitized ) && ! $has_main ) {
			$sanitized[0]['is_main'] = true;
		}

		return $sanitized;
	}

	/**
	 * Decrypt a stored people list. With a null key (Vault locked) every field
	 * that looks encrypted becomes null, never ciphertext; a field that cannot be
	 * decrypted with the key is null too. Each row gets a `ref` (its index in the
	 * stored list) that the client sends back so encrypt_people() can keep the
	 * values it could not read.
	 *
	 * @param array       $people Stored person rows.
	 * @param string|null $key    32-byte Vault key, or null.
	 * @return array
	 */
	public static function decrypt_people( array $people, ?string $key ): array {
		$fields = array_merge( self::PEOPLE_RANDOM_FIELDS, self::PEOPLE_DETERMINISTIC_FIELDS );
		$out    = [];
		foreach ( array_values( $people ) as $i => $person ) {
			if ( ! is_array( $person ) ) {
				$out[] = $person;
				continue;
			}
			foreach ( $fields as $field ) {
				$person[ $field ] = self::decrypt_value( (string) ( $person[ $field ] ?? '' ), $key );
			}
			$person['gender'] = self::sanitize_gender( $person['gender'] ?? '' );
			$person['ref']    = $i;
			$out[]            = $person;
		}
		return $out;
	}

	/**
	 * Sanitize event addresses and encrypt each street with $key.
	 *
	 * A null or missing street on a row that carries the `ref` of a stored row keeps the
	 * stored street as saved (see encrypt_people()).
	 *
	 * @param array       $addresses Raw [{label, street}] rows.
	 * @param string|null $key       32-byte Vault key, or null.
	 * @param array|null  $stored    Rows as currently stored (street still encrypted), indexed like `ref`.
	 * @return array
	 */
	public static function encrypt_addresses( array $addresses, ?string $key, ?array $stored = null ): array {
		$clean = [];
		foreach ( $addresses as $addr ) {
			if ( ! is_array( $addr ) ) {
				continue;
			}
			$old = self::stored_row( $addr, $stored );
			if ( null !== $old && null === ( $addr['street'] ?? null ) ) {
				$street = isset( $old['street'] ) && is_string( $old['street'] ) ? $old['street'] : '';
			} else {
				$street = self::encrypt_value( sanitize_text_field( $addr['street'] ?? '' ), $key );
			}
			$clean[] = [
				'label'  => sanitize_text_field( $addr['label'] ?? '' ),
				'street' => $street,
			];
		}
		return $clean;
	}

	/**
	 * Decrypt stored event addresses (street null when locked and encrypted).
	 *
	 * @param array       $addresses Stored [{label, street}] rows.
	 * @param string|null $key       32-byte Vault key, or null.
	 * @return array
	 */
	public static function decrypt_addresses( array $addresses, ?string $key ): array {
		$out = [];
		foreach ( array_values( $addresses ) as $i => $addr ) {
			if ( ! is_array( $addr ) ) {
				continue;
			}
			$out[] = [
				'label'  => (string) ( $addr['label'] ?? '' ),
				'street' => self::decrypt_value( (string) ( $addr['street'] ?? '' ), $key ),
				'ref'    => $i,
			];
		}
		return $out;
	}

	/** Random-IV encrypt a non-empty value when a key is available. */
	public static function encrypt_value( string $value, ?string $key ): string {
		return ( null !== $key && '' !== $value ) ? Fotonic_Crypto::encrypt( $value, $key ) : $value;
	}

	/**
	 * Decrypt any supported ciphertext. Null when there is no key, and also when the
	 * key cannot decrypt the value: the caller must never show or save that as an
	 * empty string, or the stored data would be overwritten with nothing.
	 */
	public static function decrypt_value( string $value, ?string $key ): ?string {
		if ( null === $key ) {
			return self::looks_encrypted( $value ) ? null : $value;
		}
		return self::maybe_decrypt( $value, $key );
	}

	/**
	 * First email in a people list that would not survive sanitize_email() (no @, no dot in the
	 * domain, odd characters). Such a value used to be dropped silently on save; callers refuse
	 * the save instead. Empty values and null (a field the client could not read) are fine.
	 *
	 * @param array $people Raw person rows.
	 * @return string|null The offending email, or null when every email is valid.
	 */
	public static function first_invalid_email( array $people ): ?string {
		foreach ( $people as $person ) {
			if ( ! is_array( $person ) || ! isset( $person['email'] ) || ! is_string( $person['email'] ) ) {
				continue;
			}
			$email = trim( $person['email'] );
			if ( '' !== $email && ( ! is_email( $email ) || sanitize_email( $email ) !== $email || ! preg_match( '/\.[A-Za-z][A-Za-z0-9-]*[A-Za-z0-9]$/', $email ) ) ) {
				return $email;
			}
		}
		return null;
	}

	/**
	 * 400 response when a customer payload carries an email that is not valid; null otherwise.
	 *
	 * @param array $body Decoded request body.
	 * @return \WP_REST_Response|null
	 */
	private static function invalid_email_response( array $body ): ?\WP_REST_Response {
		if ( ! isset( $body['people'] ) || ! is_array( $body['people'] ) ) {
			return null;
		}
		$bad = self::first_invalid_email( $body['people'] );
		if ( null === $bad ) {
			return null;
		}
		return new \WP_REST_Response(
			[
				'code'    => 'invalid_email',
				/* translators: %s: the email address that was typed */
				'message' => sprintf( __( '"%s" is not a valid email address. Use the form name@example.com.', 'eleva-crm-for-photographers' ), $bad ),
			],
			400
		);
	}

	/**
	 * The stored row a client row points to through its `ref`, or null.
	 *
	 * @param array      $row    Client row.
	 * @param array|null $stored Rows as currently stored.
	 * @return array|null
	 */
	private static function stored_row( array $row, ?array $stored ): ?array {
		if ( null === $stored || ! isset( $row['ref'] ) || ! is_numeric( $row['ref'] ) ) {
			return null;
		}
		$stored = array_values( $stored );
		$ref    = (int) $row['ref'];
		return isset( $stored[ $ref ] ) && is_array( $stored[ $ref ] ) ? $stored[ $ref ] : null;
	}

	/**
	 * Whether a payload would store a readable value that the Vault should encrypt: true
	 * only for a non-empty string, never for null or ''.
	 *
	 * @param array  $rows   People or address rows from the client.
	 * @param array  $fields Field names to inspect.
	 * @return bool
	 */
	private static function rows_have_plain_text( array $rows, array $fields ): bool {
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			foreach ( $fields as $field ) {
				if ( isset( $row[ $field ] ) && is_string( $row[ $field ] ) && '' !== trim( $row[ $field ] ) ) {
					return true;
				}
			}
		}
		return false;
	}

	/**
	 * 423 response when the Vault is set up but locked and the body would store personal
	 * data in clear; null when the write may go ahead. Nothing is written before this check.
	 *
	 * @param array $body Decoded request body.
	 * @return \WP_REST_Response|null
	 */
	private static function locked_write_response( array $body ): ?\WP_REST_Response {
		$job = self::encrypt_job_response();
		if ( $job ) {
			return $job;
		}
		if ( null !== Fotonic_Vault::get_session_key() || ! Fotonic_Vault::is_setup() ) {
			return null;
		}
		$plain = ( Fotonic_Titles::enabled() && isset( $body['title'] ) && is_string( $body['title'] ) && '' !== trim( $body['title'] ) ) // The title of a customer or a work (a title that is an ordinary field while the gate is closed).
			|| ( isset( $body['people'] ) && is_array( $body['people'] ) && self::rows_have_plain_text( $body['people'], array_merge( self::PEOPLE_RANDOM_FIELDS, self::PEOPLE_DETERMINISTIC_FIELDS ) ) )
			|| ( isset( $body['event_addresses'] ) && is_array( $body['event_addresses'] ) && self::rows_have_plain_text( $body['event_addresses'], [ 'street' ] ) )
			|| ( isset( $body['notes'] ) && is_string( $body['notes'] ) && '' !== $body['notes'] )
			|| ( isset( $body['memory_cards'] ) && is_array( $body['memory_cards'] ) && self::rows_have_plain_text( $body['memory_cards'], [ 'notes' ] ) )
			|| ( isset( $body['services'] ) && is_array( $body['services'] ) && self::rows_have_plain_text( $body['services'], [ 'notes_override' ] ) )
			|| ( isset( $body['files'] ) && is_array( $body['files'] ) && self::rows_have_plain_text( $body['files'], [ 'label' ] ) )
			|| ( isset( $body['deliveries'] ) && is_array( $body['deliveries'] ) && self::rows_have_plain_text( $body['deliveries'], [ 'notes', 'password' ] ) )
			// The detail of a customer's lead source (who recommended, which supplier) is protected text; the slug itself is not.
			|| ( isset( $body['lead_source_detail'] ) && is_string( $body['lead_source_detail'] ) && '' !== trim( $body['lead_source_detail'] ) );
		return self::locked_response_if( $plain );
	}

	/** 423 while the encrypt-existing job runs or is paused: nothing is edited while it is being encrypted. */
	public static function encrypt_job_response(): ?\WP_REST_Response {
		if ( ! Fotonic_Vault_Encrypt_Existing::is_blocking() ) {
			return null;
		}
		$restoring = class_exists( 'Fotonic_Restore_Job' ) && Fotonic_Restore_Job::is_blocking();
		return new \WP_REST_Response(
			[
				'code'    => 'encrypt_in_progress',
				'message' => $restoring
					? __( 'A backup is being restored. Wait until it has finished, then save again.', 'eleva-crm-for-photographers' )
					: __( 'Your data is being encrypted. Wait until it has finished, then save again.', 'eleva-crm-for-photographers' ),
			],
			423
		);
	}

	/** The "Vault is locked" 423 when the Vault is set up, locked and the write carries protected text. */
	public static function locked_response_if( bool $has_protected_text ): ?\WP_REST_Response {
		if ( ! $has_protected_text || null !== Fotonic_Vault::get_session_key() || ! Fotonic_Vault::is_setup() ) {
			return null;
		}
		return new \WP_REST_Response(
			[ 'code' => 'vault_locked', 'message' => __( 'The Vault is locked. Unlock it to save personal details: your changes are still in the form.', 'eleva-crm-for-photographers' ) ],
			423
		);
	}

	/**
	 * The stored form of a protected free-text field, or the value already stored when it must not change.
	 *
	 * @param mixed       $new    From the body: a string, or null = the screen could not read it, leave it.
	 * @param string      $stored What the database holds now.
	 * @param string|null $key    Master Key when the Vault is unlocked.
	 * @return string
	 */
	public static function field_to_store( $new, string $stored, ?string $key ): string {
		if ( null === $new ) {
			return $stored;
		}
		// Vault set up but locked: a value that is encrypted now is never overwritten from a screen that cannot read it.
		if ( null === $key && Fotonic_Vault::is_setup() && Fotonic_Field_Crypt::is_encrypted( $stored ) ) {
			return $stored;
		}
		$out = Fotonic_Field_Crypt::store( (string) $new, $key );
		if ( false === $out ) {
			throw new \RuntimeException( 'Eleva CRM: a field could not be encrypted, nothing was saved.' );
		}
		return $out;
	}

	/** A protected text for the screen: the plain text, or null when it cannot be read (never ''). */
	public static function field_for_screen( string $stored, ?string $key ): ?string {
		return Fotonic_Field_Crypt::read( $stored, $key );
	}

	// ---------------------------------------------------------------------------
	// Customers — READ
	// ---------------------------------------------------------------------------

	public static function get_customers( \WP_REST_Request $req ): \WP_REST_Response {
		$search   = (string) $req->get_param( 'search' );
		$page     = max( 1, (int) $req->get_param( 'page' ) );
		$per_page = max( 1, (int) $req->get_param( 'per_page' ) );

		// A title may be ciphertext, so the database can neither sort nor search it: the order (natural, case and accent insensitive,
		// the ID breaks ties so paging never repeats or skips a customer) and the search (every word, also in the name, email and phone
		// of the people) are done in PHP over all customers, and only the page asked for is loaded.
		$ids   = Fotonic_Titles::sorted_ids( 'ftnc_customer', Fotonic_Vault::get_session_key(), $search );
		$total = count( $ids );
		$slice = array_slice( $ids, ( $page - 1 ) * $per_page, $per_page );
		$data  = [];

		if ( ! empty( $slice ) ) {
			$query = new \WP_Query( [
				'post_type'      => 'ftnc_customer',
				'post_status'    => 'publish',
				'post__in'       => $slice,
				'orderby'        => 'post__in',
				'posts_per_page' => count( $slice ),
				'no_found_rows'  => true,
			] );
			foreach ( $query->posts as $post ) {
				$data[] = self::format_customer( $post );
			}
		}

		return new \WP_REST_Response( [
			'data'  => $data,
			'total' => $total,
			'pages' => (int) ceil( $total / $per_page ),
		], 200 );
	}

	public static function get_customer( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_customer' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Customer not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		return new \WP_REST_Response( self::format_customer( $post ), 200 );
	}

	// ---------------------------------------------------------------------------
	// Customers — WRITE
	// ---------------------------------------------------------------------------

	public static function create_customer( \WP_REST_Request $req ): \WP_REST_Response {
		$body = $req->get_json_params();

		$locked = self::locked_write_response( (array) $body );
		if ( $locked ) {
			return $locked;
		}

		$invalid_email = self::invalid_email_response( (array) $body );
		if ( $invalid_email ) {
			return $invalid_email;
		}

		$title = isset( $body['title'] ) ? sanitize_text_field( $body['title'] ) : '';
		if ( empty( $title ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_title', 'message' => __( 'Title is required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		// The title is encrypted when the Vault has a key; Fotonic_Titles::insert() gives the post a slug that says nothing about it
		// and wp_slash()es the arguments (wp_insert_post() unslashes its input: backslashes and the \u00e8 escapes survive).
		$post_id = Fotonic_Titles::insert( [
			'post_type'   => 'ftnc_customer',
			'post_status' => 'publish',
		], $title, Fotonic_Vault::get_session_key() );

		if ( is_wp_error( $post_id ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'insert_failed', 'message' => $post_id->get_error_message() ],
				500
			);
		}

		self::save_customer_meta( $post_id, $body );

		return new \WP_REST_Response( self::format_customer( get_post( $post_id ) ), 201 );
	}

	public static function update_customer( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_customer' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Customer not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		$body = $req->get_json_params();

		$stale = Fotonic_Record_Rev::conflict( $id, (array) $body );
		if ( $stale ) {
			return $stale;
		}

		$locked = self::locked_write_response( (array) $body );
		if ( $locked ) {
			return $locked;
		}

		$invalid_email = self::invalid_email_response( (array) $body );
		if ( $invalid_email ) {
			return $invalid_email;
		}

		if ( isset( $body['title'] ) ) {
			$title = sanitize_text_field( $body['title'] );
			if ( ! empty( $title ) ) {
				$renamed = Fotonic_Titles::rename( $id, $title, Fotonic_Vault::get_session_key() );
				if ( is_wp_error( $renamed ) ) {
					return new \WP_REST_Response( [ 'code' => 'update_failed', 'message' => $renamed->get_error_message() ], 500 );
				}
			}
		}

		self::save_customer_meta( $id, $body );

		Fotonic_Record_Rev::bump( $id );

		return new \WP_REST_Response( self::format_customer( get_post( $id ) ), 200 );
	}

	public static function delete_customer( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_customer' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Customer not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		wp_trash_post( $id );

		return new \WP_REST_Response( [ 'deleted' => true, 'id' => $id ], 200 );
	}

	// ---------------------------------------------------------------------------
	// Services — READ
	// ---------------------------------------------------------------------------

	public static function get_services( \WP_REST_Request $req ): \WP_REST_Response {
		$query = new \WP_Query( [
			'post_type'      => 'ftnc_service',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		] );

		$data = [];
		foreach ( $query->posts as $post ) {
			$data[] = self::format_service( $post );
		}
		// The titles may be encrypted, so the SQL order by title is not usable: sort after reading them.
		usort( $data, function ( $a, $b ) {
			return strnatcasecmp( (string) $a['title'], (string) $b['title'] );
		} );

		return new \WP_REST_Response( [
			'data'  => $data,
			'total' => count( $data ),
			'pages' => 1,
		], 200 );
	}

	public static function get_service( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_service' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Service not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		return new \WP_REST_Response( self::format_service( $post ), 200 );
	}

	// ---------------------------------------------------------------------------
	// Services — WRITE
	// ---------------------------------------------------------------------------

	public static function create_service( \WP_REST_Request $req ): \WP_REST_Response {
		$body = $req->get_json_params();

		$title = isset( $body['title'] ) ? sanitize_text_field( $body['title'] ) : '';
		if ( empty( $title ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_title', 'message' => __( 'Title is required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}
		$blocked = self::encrypt_job_response() ?: self::locked_response_if( true );
		if ( $blocked ) {
			return $blocked;
		}

		$key  = Fotonic_Vault::get_session_key();
		$args = [
			'post_type'   => 'ftnc_service',
			'post_status' => 'publish',
			'post_title'  => self::field_to_store( $title, '', $key ),
		];
		if ( null !== $key ) {
			$args['post_name'] = 'service-' . strtolower( wp_generate_password( 10, false ) ); // The slug must not spell the title.
		}
		$post_id = wp_insert_post( wp_slash( $args ), true );

		if ( is_wp_error( $post_id ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'insert_failed', 'message' => $post_id->get_error_message() ],
				500
			);
		}

		self::save_service_meta( $post_id, $body );

		return new \WP_REST_Response( self::format_service( get_post( $post_id ) ), 201 );
	}

	public static function update_service( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_service' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Service not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		$body = $req->get_json_params();
		$body = is_array( $body ) ? $body : [];

		$stale = Fotonic_Record_Rev::conflict( $id, (array) $body );
		if ( $stale ) {
			return $stale;
		}

		$blocked = self::encrypt_job_response() ?: self::locked_response_if( isset( $body['title'] ) || isset( $body['notes'] ) || isset( $body['base_price'] ) );
		if ( $blocked ) {
			return $blocked;
		}

		if ( isset( $body['title'] ) ) {
			$title = sanitize_text_field( $body['title'] );
			if ( ! empty( $title ) ) {
				$key  = Fotonic_Vault::get_session_key();
				$args = [ 'ID' => $id, 'post_title' => self::field_to_store( $title, (string) $post->post_title, $key ) ];
				if ( null !== $key ) {
					$args['post_name'] = 'service-' . $id;
				}
				wp_update_post( wp_slash( $args ) );
			}
		}

		self::save_service_meta( $id, $body );

		Fotonic_Record_Rev::bump( $id );

		return new \WP_REST_Response( self::format_service( get_post( $id ) ), 200 );
	}

	public static function delete_service( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_service' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Service not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		wp_trash_post( $id );

		return new \WP_REST_Response( [ 'deleted' => true, 'id' => $id ], 200 );
	}

	// ---------------------------------------------------------------------------
	// Works — READ
	// ---------------------------------------------------------------------------

	public static function get_works( \WP_REST_Request $req ): \WP_REST_Response {
		$search         = (string) $req->get_param( 'search' );
		$page           = (int) $req->get_param( 'page' );
		$per_page       = (int) $req->get_param( 'per_page' );
		$payment_status = (string) $req->get_param( 'payment_status' );
		$customer_id    = (int) $req->get_param( 'customer_id' );
		$order          = 'desc' === $req->get_param( 'order' ) ? 'DESC' : 'ASC';

		$args = [
			'post_type'      => 'ftnc_work',
			'post_status'    => 'publish',
			'posts_per_page' => $per_page,
			'paged'          => $page,
			// The ID breaks ties, so a work never shows twice or goes missing between two pages.
			'orderby'        => [ 'meta_value' => $order, 'ID' => $order ],
			'meta_key'       => '_ftnc_event_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key,WordPress.DB.SlowDBQuery.slow_db_query_meta_value,WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta key indexed; necessary for postmeta-based filtering.
		];

		// The search is done in PHP over the (possibly encrypted) titles; the matching IDs go into the query below, so the order, the
		// paging and the other filters work as before. The notes of a work are no longer searched (they are under the Vault too).
		if ( '' !== trim( $search ) ) {
			$vault_key = Fotonic_Vault::get_session_key();
			$ids       = Fotonic_Titles::search_ids( 'ftnc_work', $search, $vault_key );
			// A work is also found by its customer: the customer's title and the name, email or phone of their people.
			$customer_ids = Fotonic_Titles::search_ids( 'ftnc_customer', $search, $vault_key );
			if ( $customer_ids ) {
				$by_customer = get_posts( [
					'post_type'      => 'ftnc_work',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'meta_query'     => [ [ 'key' => '_ftnc_customer_id', 'value' => $customer_ids, 'compare' => 'IN', 'type' => 'NUMERIC' ] ], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				] );
				$ids = array_merge( $ids, array_map( 'intval', $by_customer ) );
			}
			$args['post__in'] = array_values( array_unique( $ids ) ) ?: [ 0 ];
		}

		$meta_query = [ 'relation' => 'AND' ];
		if ( $customer_id > 0 ) {
			$meta_query[] = [
				'key'   => '_ftnc_customer_id',
				'value' => $customer_id,
				'type'  => 'NUMERIC',
			];
		}

		// A work with no event date belongs to no year: it shows only when no year is asked for.
		$year = (string) $req->get_param( 'year' );
		if ( preg_match( '/^\d{4}$/', $year ) ) {
			$meta_query[] = [
				'key'     => '_ftnc_event_date',
				'value'   => [ $year . '-01-01', $year . '-12-31' ],
				'compare' => 'BETWEEN',
				'type'    => 'CHAR',
			];
		}

		$owner = (string) $req->get_param( 'owner' );
		if ( 'admin' === $owner ) {
			// A work saved before the owner existed has no owner meta: it is the site owner's.
			$meta_query[] = [
				'relation' => 'OR',
				[ 'key' => '_ftnc_owner_type', 'compare' => 'NOT EXISTS' ],
				[ 'key' => '_ftnc_owner_type', 'value' => 'admin' ],
			];
		} elseif ( preg_match( '/^collaborator:(\d+)$/', $owner, $m ) ) {
			$meta_query[] = [ 'key' => '_ftnc_owner_type', 'value' => 'collaborator' ];
			$meta_query[] = [ 'key' => '_ftnc_owner_id', 'value' => (int) $m[1], 'type' => 'NUMERIC' ];
		}

		if ( count( $meta_query ) > 1 ) {
			$args['meta_query'] = $meta_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		}

		if ( ! empty( $payment_status ) ) {
			$args['tax_query'] = [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				[
					'taxonomy' => 'ftnc_work_payment_status',
					'field'    => 'slug',
					'terms'    => $payment_status,
				],
			];
		}

		$alert_ids = Fotonic_Backup_Loc_CPT::alert_work_ids();
		if ( rest_sanitize_boolean( $req->get_param( 'storage_alert' ) ) ) {
			$wanted           = $alert_ids ?: [ 0 ];
			$args['post__in'] = isset( $args['post__in'] ) ? ( array_values( array_intersect( $args['post__in'], $wanted ) ) ?: [ 0 ] ) : $wanted;
		}

		$query = new \WP_Query( $args );
		$data  = [];

		foreach ( $query->posts as $post ) {
			$data[] = self::format_work( $post );
		}

		return new \WP_REST_Response( [
			'data'        => $data,
			'total'       => (int) $query->found_posts,
			'pages'       => (int) $query->max_num_pages,
			// Every work with a deleted backup location, whatever the filters: the list shows it as a button.
			'alert_count' => count( $alert_ids ),
		], 200 );
	}

	/**
	 * GET /works-years: the event years of the published works, newest first, as strings. A work with no
	 * (or a malformed) event date has no year and is not counted.
	 */
	public static function get_works_years( \WP_REST_Request $req ): \WP_REST_Response {
		global $wpdb;
		$rows = $wpdb->get_col( $wpdb->prepare(
			"SELECT DISTINCT LEFT( pm.meta_value, 4 ) FROM {$wpdb->postmeta} pm
			 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			 WHERE pm.meta_key = %s AND p.post_type = %s AND p.post_status = %s",
			'_ftnc_event_date',
			'ftnc_work',
			'publish'
		) );
		$years = array_values( array_filter( (array) $rows, function ( $y ) {
			return (bool) preg_match( '/^\d{4}$/', (string) $y ) && '0000' !== $y;
		} ) );
		rsort( $years, SORT_STRING );
		return new \WP_REST_Response( [ 'years' => $years ], 200 );
	}

	public static function get_work( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_work' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Work not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		return new \WP_REST_Response( self::format_work( $post, true ), 200 );
	}

	// ---------------------------------------------------------------------------
	// Works — WRITE
	// ---------------------------------------------------------------------------

	public static function create_work( \WP_REST_Request $req ): \WP_REST_Response {
		$body = $req->get_json_params();

		$locked = self::locked_write_response( (array) $body );
		if ( $locked ) {
			return $locked;
		}

		$title = isset( $body['title'] ) ? sanitize_text_field( $body['title'] ) : '';
		if ( empty( $title ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'missing_title', 'message' => __( 'Title is required.', 'eleva-crm-for-photographers' ) ],
				400
			);
		}

		$payments_error = self::payments_error( (array) $body, 0 );
		if ( $payments_error ) {
			return $payments_error;
		}

		$post_id = Fotonic_Titles::insert( [
			'post_type'    => 'ftnc_work',
			'post_status'  => 'publish',
			'post_content' => self::field_to_store( isset( $body['notes'] ) ? Fotonic_Html_Cleaner::clean( (string) $body['notes'] ) : '', '', Fotonic_Vault::get_session_key() ),
		], $title, Fotonic_Vault::get_session_key() );

		if ( is_wp_error( $post_id ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'insert_failed', 'message' => $post_id->get_error_message() ],
				500
			);
		}

		self::save_work_meta( $post_id, $body );
		Fotonic_Meta_Boxes::auto_assign_payment_status( $post_id );

		/**
		 * Fires after a work is created and its core meta saved.
		 * Pro plugin uses this to handle owner (collaborator) and collaborators list.
		 *
		 * @param int   $post_id Work post ID.
		 * @param array $body    Decoded request body array.
		 */
		do_action( 'ftnc_after_save_work', $post_id, $body );

		return new \WP_REST_Response( self::format_work( get_post( $post_id ), true ), 201 );
	}

	public static function update_work( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_work' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Work not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		$body = $req->get_json_params();

		$stale = Fotonic_Record_Rev::conflict( $id, (array) $body );
		if ( $stale ) {
			return $stale;
		}

		$locked = self::locked_write_response( (array) $body );
		if ( $locked ) {
			return $locked;
		}

		$payments_error = self::payments_error( (array) $body, $id );
		if ( $payments_error ) {
			return $payments_error;
		}

		$update       = [ 'ID' => $id ];
		$neutral_slug = false;
		if ( isset( $body['title'] ) ) {
			$title = sanitize_text_field( $body['title'] );
			if ( ! empty( $title ) ) {
				try {
					$targs = Fotonic_Titles::save_args( $title, (string) $post->post_title, Fotonic_Vault::get_session_key(), 'ftnc_work', $id );
				} catch ( \RuntimeException $e ) {
					return new \WP_REST_Response( [ 'code' => 'update_failed', 'message' => $e->getMessage() ], 500 );
				}
				$update['post_title'] = $targs['post_title'];
				$neutral_slug         = isset( $targs['post_name'] ) && $targs['post_name'] !== (string) $post->post_name;
			}
		}
		if ( isset( $body['notes'] ) ) {
			$update['post_content'] = self::field_to_store( Fotonic_Html_Cleaner::clean( (string) $body['notes'] ), (string) $post->post_content, Fotonic_Vault::get_session_key() );
		}
		if ( count( $update ) > 1 ) {
			wp_update_post( wp_slash( $update ) );
		}
		if ( $neutral_slug ) {
			Fotonic_Titles::set_neutral_slug( $id, 'ftnc_work' ); // Not through wp_update_post(): it would keep the old slug, in plain text, as `_wp_old_slug`.
		}

		// Capture previous card list before save_work_meta overwrites it (for removed-card detection in sync).
		$prev_memory_cards = get_post_meta( $id, '_ftnc_memory_cards', true );
		$prev_card_flags   = Fotonic_Memory_Card_Sync::flags_of_work( $id );

		self::save_work_meta( $id, $body );
		Fotonic_Meta_Boxes::auto_assign_payment_status( $id );

		/**
		 * Fires after a work is updated and its core meta saved.
		 * Pro plugin uses this to handle owner (collaborator) and collaborators list.
		 *
		 * @param int   $id   Work post ID.
		 * @param array $body Decoded request body array.
		 */
		do_action( 'ftnc_after_save_work', $id, array_merge( $body, [ '_prev_memory_cards' => $prev_memory_cards, '_prev_flags' => $prev_card_flags ] ) );

		Fotonic_Record_Rev::bump( $id );

		return new \WP_REST_Response( self::format_work( get_post( $id ), true ), 200 );
	}

	public static function delete_work( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_work' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Work not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		// Release the memory cards whose active work this is (a damaged card stays damaged); older works change nothing.
		Fotonic_Memory_Card_Sync::on_work_deleted( $id );

		wp_trash_post( $id );

		return new \WP_REST_Response( [ 'deleted' => true, 'id' => $id ], 200 );
	}

	// ---------------------------------------------------------------------------
	// Can-delete checks
	// ---------------------------------------------------------------------------

	/**
	 * One list of what still uses a record, for the "Cannot delete" window: a heading and the records, each with what the
	 * window needs to open it (`type` 'work' or 'quote' and the id). Titles are read through the Titles layer (null-safe).
	 *
	 * @param string $kind 'work' (more kinds are added by Pro through ftnc_can_delete_groups).
	 * @param int[]  $ids  Post IDs.
	 * @return array{heading:string, items:array<int, array{type:string, id:int, title:string}>}
	 */
	public static function block_group( string $kind, array $ids ): array {
		$key   = Fotonic_Vault::get_session_key();
		$items = [];
		foreach ( $ids as $post_id ) {
			$items[] = [ 'type' => $kind, 'id' => (int) $post_id, 'title' => Fotonic_Titles::label( (int) $post_id, $key ) ];
		}
		return [
			/* translators: %d: number of works */
			'heading' => sprintf( __( 'Linked to works (%d)', 'eleva-crm-for-photographers' ), count( $items ) ),
			'items'   => $items,
		];
	}

	public static function can_delete_customer( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_customer' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Customer not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		// One rule with the Bin: a work counts unless it is in the Bin (drafts count too).
		$linked = Fotonic_Trash::live_work_ids_for_customer( $id );

		// Every reason is shown, not only the first: a customer used by works AND quotes says both. `groups` carries the same
		// thing as clickable lists (the window opens the work or the quote); `reason` is the plain text for everything else.
		$reasons = [];
		$groups  = [];
		if ( ! empty( $linked ) ) {
			$groups[] = self::block_group( 'work', $linked );
			$vkey   = Fotonic_Vault::get_session_key();
			$titles = array_map( function ( $work_id ) use ( $vkey ) {
				return Fotonic_Titles::label( (int) $work_id, $vkey );
			}, $linked );
			$count  = count( $linked );
			$reasons[] = sprintf(
				/* translators: 1: number of linked works, 2: comma-separated work titles */
				_n( 'Linked to %1$d work: %2$s', 'Linked to %1$d works: %2$s', $count, 'eleva-crm-for-photographers' ),
				$count,
				implode( ', ', $titles )
			);
		}

		/**
		 * Lets Pro block deleting a customer still referenced by its own data
		 * (e.g. quotes). Return a non-empty reason string to block, null to allow.
		 *
		 * @param string|null $reason      Null when nothing blocks so far.
		 * @param int         $customer_id Customer post ID.
		 */
		$reason = apply_filters( 'ftnc_can_delete_customer', null, $id );
		if ( is_string( $reason ) && '' !== $reason ) {
			$reasons[] = $reason;
		}

		/**
		 * Lets Pro add its own lists of what still uses the record (quotes): groups as made by block_group().
		 *
		 * @param array  $groups Groups so far.
		 * @param string $type   'ftnc_customer' or 'ftnc_service'.
		 * @param int    $id     Record ID.
		 */
		$groups = apply_filters( 'ftnc_can_delete_groups', $groups, 'ftnc_customer', $id );

		if ( $reasons ) {
			return new \WP_REST_Response( [ 'can_delete' => false, 'reason' => implode( "\n", $reasons ), 'groups' => array_values( $groups ) ], 200 );
		}

		return new \WP_REST_Response( [ 'can_delete' => true ], 200 );
	}

	public static function can_delete_service( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_service' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Service not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		// One rule with the Bin: a work counts unless it is in the Bin (drafts count too). Works first, then what Pro adds (quotes).
		$groups = [];
		$works  = Fotonic_Trash::live_work_ids_for_service( $id );
		if ( ! empty( $works ) ) {
			$groups[] = self::block_group( 'work', $works );
		}
		$groups = array_values( apply_filters( 'ftnc_can_delete_groups', $groups, 'ftnc_service', $id ) );

		if ( ! empty( $groups ) ) {
			$lines = array_map( function ( $g ) {
				return $g['heading'] . ': ' . implode( ', ', wp_list_pluck( $g['items'], 'title' ) );
			}, $groups );
			return new \WP_REST_Response( [ 'can_delete' => false, 'reason' => implode( "\n", $lines ), 'groups' => $groups ], 200 );
		}

		return new \WP_REST_Response( [ 'can_delete' => true ], 200 );
	}

	public static function can_delete_work( \WP_REST_Request $req ): \WP_REST_Response {
		$id   = (int) $req->get_param( 'id' );
		$post = get_post( $id );

		if ( ! $post || $post->post_type !== 'ftnc_work' || $post->post_status === 'trash' ) {
			return new \WP_REST_Response(
				[ 'code' => 'not_found', 'message' => __( 'Work not found.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		return new \WP_REST_Response( [ 'can_delete' => true ], 200 );
	}

	/**
	 * GET /calendar?from=YYYY-MM-DD&to=YYYY-MM-DD
	 * Returns ftnc_work posts with event_date in range for the calendar view.
	 */
	public static function get_calendar_works( \WP_REST_Request $req ): \WP_REST_Response {
		$from = sanitize_text_field( $req->get_param( 'from' ) );
		$to   = sanitize_text_field( $req->get_param( 'to' ) );

		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key,WordPress.DB.SlowDBQuery.slow_db_query_meta_value,WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta key indexed; necessary for postmeta-based filtering.
		$query = new \WP_Query( [
			'post_type'      => 'ftnc_work',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'meta_value',
			'meta_key'       => '_ftnc_event_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key,WordPress.DB.SlowDBQuery.slow_db_query_meta_value,WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta key indexed; necessary for postmeta-based filtering.
			'order'          => 'ASC',
			'meta_query'     => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key,WordPress.DB.SlowDBQuery.slow_db_query_meta_value,WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta key indexed; necessary for postmeta-based filtering.
				[
					'key'     => '_ftnc_event_date',
					'value'   => [ $from, $to ],
					'compare' => 'BETWEEN',
					'type'    => 'DATE',
				],
			],
		] );

		$events = [];
		$vkey   = Fotonic_Vault::get_session_key();
		foreach ( $query->posts as $post ) {
			$customer_id    = (int) get_post_meta( $post->ID, '_ftnc_customer_id', true );
			$customer_post  = $customer_id > 0 ? get_post( $customer_id ) : null;
			$customer_title = $customer_post ? Fotonic_Titles::read( $customer_post, $vkey ) : null;
			$ps_terms       = wp_get_object_terms( $post->ID, 'ftnc_work_payment_status', [ 'fields' => 'slugs' ] );
			$payment_status = ( ! is_wp_error( $ps_terms ) && ! empty( $ps_terms ) ) ? $ps_terms[0] : 'unpaid';
			$events[]       = [
				'type'            => 'work',
				'id'              => $post->ID,
				'title'           => Fotonic_Titles::read( $post, $vkey ),
				'event_date'      => (string) get_post_meta( $post->ID, '_ftnc_event_date', true ),
				'event_time_from' => (string) get_post_meta( $post->ID, '_ftnc_event_time_from', true ),
				'event_time_to'   => (string) get_post_meta( $post->ID, '_ftnc_event_time_to', true ),
				'customer_id'     => $customer_id,
				'customer_title'  => $customer_title,
				'payment_status'  => $payment_status,
				'kanban_status'   => (string) get_post_meta( $post->ID, '_ftnc_kanban_status', true ),
				'color'           => (string) get_post_meta( $post->ID, '_ftnc_color', true ),
				'gcal_event_id'   => (string) get_post_meta( $post->ID, '_ftnc_gcal_event_id', true ),
				'gcal_entry_type' => null,
			];
		}

		return new \WP_REST_Response( $events, 200 );
	}

	// ---------------------------------------------------------------------------
	// Meta helpers
	// ---------------------------------------------------------------------------

	/**
	 * Save customer people meta from API body.
	 * Encrypts PII fields when the vault is unlocked.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $body    Request body.
	 */
	private static function save_customer_meta( int $post_id, array $body ): void {
		// The lead source is saved on its own: a body without people (only the source changed) must still store it.
		if ( array_key_exists( 'lead_source', $body ) ) {
			$detail = array_key_exists( 'lead_source_detail', $body ) && is_string( $body['lead_source_detail'] ) ? $body['lead_source_detail'] : null;
			self::save_customer_lead_source( $post_id, Fotonic_Lead_Sources::slug( $body['lead_source'] ), $detail, Fotonic_Vault::get_session_key() );
		}

		if ( ! isset( $body['people'] ) || ! is_array( $body['people'] ) ) {
			return;
		}

		$stored = json_decode( (string) get_post_meta( $post_id, '_ftnc_people', true ), true );

		update_post_meta( $post_id, '_ftnc_people', wp_slash( wp_json_encode( self::encrypt_people( $body['people'], Fotonic_Vault::get_session_key(), is_array( $stored ) ? $stored : null ) ) ) );
	}

	/**
	 * Store where a customer came from. An empty or unknown slug removes the source and its detail.
	 * The detail is kept only for the sources that take one; $detail null leaves the stored detail as it is
	 * (a body that only changes the slug). It is encrypted like any protected free text.
	 *
	 * @param int         $post_id Customer ID.
	 * @param string      $slug    A slug of Fotonic_Lead_Sources, or ''.
	 * @param string|null $detail  The detail text, '' to clear it, null to keep it.
	 * @param string|null $key     Master Key when the Vault is unlocked.
	 */
	public static function save_customer_lead_source( int $post_id, string $slug, ?string $detail, ?string $key ): void {
		$slug = Fotonic_Lead_Sources::slug( $slug );
		if ( '' === $slug ) {
			delete_post_meta( $post_id, '_ftnc_lead_source' );
			delete_post_meta( $post_id, '_ftnc_lead_source_detail' );
			return;
		}
		$text   = ( Fotonic_Lead_Sources::takes_detail( $slug ) && null !== $detail ) ? Fotonic_Lead_Sources::detail( $detail ) : '';
		// Encrypted before anything is written: a failure leaves the customer as it was.
		$stored = '' === $text ? '' : self::field_to_store( $text, (string) get_post_meta( $post_id, '_ftnc_lead_source_detail', true ), $key );
		update_post_meta( $post_id, '_ftnc_lead_source', $slug );
		if ( ! Fotonic_Lead_Sources::takes_detail( $slug ) || ( null !== $detail && '' === $text ) ) {
			delete_post_meta( $post_id, '_ftnc_lead_source_detail' );
		} elseif ( '' !== $stored ) {
			update_post_meta( $post_id, '_ftnc_lead_source_detail', wp_slash( $stored ) );
		}
	}

	/**
	 * Save service meta from API body.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $body    Request body.
	 */
	private static function save_service_meta( int $post_id, array $body ): void {
		$key = Fotonic_Vault::get_session_key();
		if ( isset( $body['base_price'] ) ) {
			$price = (float) $body['base_price'];
			update_post_meta( $post_id, '_ftnc_base_price', self::field_to_store( (string) ( $price >= 0 ? $price : 0 ), (string) get_post_meta( $post_id, '_ftnc_base_price', true ), $key ) );
		}
		if ( isset( $body['notes'] ) ) {
			update_post_meta( $post_id, '_ftnc_notes', wp_slash( self::field_to_store( Fotonic_Html_Cleaner::clean( (string) $body['notes'] ), (string) get_post_meta( $post_id, '_ftnc_notes', true ), $key ) ) );
		}

		// Pro stores its own service fields (the surcharge switch) from the same request body.
		do_action( 'ftnc_after_save_service', $post_id, $body );
	}

	/**
	 * Recompute and persist a work's total price.
	 *
	 * Total price is derived, never typed: the sum of the work's service row
	 * prices, plus whatever a Pro feature adds on top (supplier fees) through
	 * the ftnc_work_total_price_adjustment filter.
	 *
	 * @param int $post_id Work post ID.
	 * @return float The persisted total.
	 */
	public static function recompute_total_price( int $post_id ): float {
		// Payments model 2: the installment rows decide the total (their shares plus any surcharge).
		// A work that has no rows yet (made from a quote, waiting for its installments) still follows its services.
		$stored_rows = self::stored_installments( $post_id );
		if ( $stored_rows && (int) get_post_meta( $post_id, Fotonic_Payments::MODEL_META, true ) === Fotonic_Payments::MODEL ) {
			$sum = 0.0;
			foreach ( $stored_rows as $inst ) {
				$sum += (float) ( $inst['base'] ?? 0 ) + (float) ( $inst['surcharge'] ?? 0 );
			}
			$total = Fotonic_Payments::round2( $sum );
			update_post_meta( $post_id, '_ftnc_total_price', $total );
			return $total;
		}

		$rows     = json_decode( (string) get_post_meta( $post_id, '_ftnc_work_services', true ), true );
		$subtotal = 0.0;
		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				if ( is_array( $row ) && isset( $row['price_override'] ) ) {
					$subtotal += (float) $row['price_override'];
				}
			}
		}
		$adjustment = (float) apply_filters( 'ftnc_work_total_price_adjustment', 0.0, $post_id );
		$total      = round( max( 0.0, $subtotal + $adjustment ), 2 );

		if ( $total <= 0.0 ) {
			// Legacy pre-1.5.0 works can have a hand-typed total with no
			// service rows. The field is read-only now, so overwriting a
			// stored positive total with a computed 0 would be unrecoverable.
			// Keep the stored value untouched in that case. A genuine zero
			// (no services, nothing ever stored) still falls through below.
			$stored = (float) get_post_meta( $post_id, '_ftnc_total_price', true );
			if ( $stored > 0.0 ) {
				return $stored;
			}
		}

		update_post_meta( $post_id, '_ftnc_total_price', $total );
		return $total;
	}

	/** The stored installment rows of a work (an empty list when there are none). */
	private static function stored_installments( int $post_id ): array {
		$rows = json_decode( (string) get_post_meta( $post_id, '_ftnc_installments', true ), true );
		return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : [];
	}

	/**
	 * Payments check before anything is written: a save that touches the services or the installments needs at
	 * least one of each, and the shares typed on the installments must add up to what the work asks for. A
	 * request with neither key (a partial update) is not checked. When only one side is sent, the other is read
	 * from the stored work. Returns the 400 answer, or null.
	 */
	private static function payments_error( array $body, int $post_id ): ?\WP_REST_Response {
		$has_svc  = isset( $body['services'] ) && is_array( $body['services'] );
		$has_inst = isset( $body['installments'] ) && is_array( $body['installments'] );
		if ( ! $has_svc && ! $has_inst ) {
			return null;
		}
		// Services without installments, on a work that has none stored (a work made by a quote conversion, or an
		// API client that only sends services): nothing to compare yet. The app always sends both.
		if ( ! $has_inst && ( ! $post_id || ! self::stored_installments( $post_id ) ) ) {
			return null;
		}
		if ( $has_svc ) {
			$services = $body['services'];
		} else {
			$stored   = $post_id ? json_decode( (string) get_post_meta( $post_id, '_ftnc_work_services', true ), true ) : [];
			$services = is_array( $stored ) ? $stored : [];
		}
		$installments = $has_inst ? $body['installments'] : ( $post_id ? self::stored_installments( $post_id ) : [] );

		/**
		 * Supplier fees marked "added" (Pro): they raise what the installments must cover. Receives the request
		 * body because the suppliers of this save are not stored yet.
		 *
		 * @param float $adjustment Amount added to the services subtotal.
		 * @param array $body       Request body.
		 * @param int   $post_id    Work ID, 0 for a work being created.
		 */
		$adjustment = (float) apply_filters( 'ftnc_work_required_adjustment', 0.0, $body, $post_id );
		$error      = Fotonic_Payments::check( $services, $installments, $adjustment );
		if ( ! $error ) {
			return null;
		}
		$required = number_format( $error['required'], 2, '.', '' );
		$planned  = number_format( $error['planned'], 2, '.', '' );
		switch ( $error['code'] ) {
			case 'no_services':
				$message = __( 'Add at least one service.', 'eleva-crm-for-photographers' );
				break;
			case 'no_installments':
				$message = __( 'Add at least one installment.', 'eleva-crm-for-photographers' );
				break;
			case 'invalid_installment':
				$message = __( 'Every installment needs an amount above zero.', 'eleva-crm-for-photographers' );
				break;
			default:
				/* translators: 1: amount the installments must cover, 2: amount entered */
				$message = sprintf( __( 'The installments add up to %2$s but must add up to %1$s.', 'eleva-crm-for-photographers' ), $required, $planned );
		}
		return new \WP_REST_Response(
			[ 'code' => $error['code'], 'message' => $message, 'required' => (float) $error['required'], 'planned' => (float) $error['planned'] ],
			400
		);
	}

	/**
	 * The rows of a JSON postmeta grouped by one of their id columns, in stored order. Used to find the
	 * stored row of a service or a memory card when a save arrives, so a note the screen could not read
	 * (null) keeps what is stored.
	 *
	 * @return array<int, array[]>
	 */
	private static function stored_rows_by( int $post_id, string $meta_key, string $id_col ): array {
		$rows = json_decode( (string) get_post_meta( $post_id, $meta_key, true ), true );
		$out  = [];
		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				if ( is_array( $row ) ) {
					$out[ (int) ( $row[ $id_col ] ?? 0 ) ][] = $row;
				}
			}
		}
		return $out;
	}

	/**
	 * A link typed by the admin, as a safe absolute web address, or '' when it is not one.
	 *
	 * "apple.com" is fine (the browser opens it too): it gets "https://" in front. What matters is the host:
	 * name, a dot and an extension of at least two letters ("apple" alone is refused). Only http and https
	 * are kept; "javascript:", "mailto:" and the like are refused. Keep in sync with `utils/link.js`.
	 */
	public static function normalize_link( string $raw ): string {
		$raw = trim( $raw );
		if ( '' === $raw || preg_match( '/\s/u', $raw ) ) {
			return '';
		}
		if ( ! preg_match( '#^https?://#i', $raw ) ) {
			if ( false !== strpos( $raw, '://' ) || preg_match( '/^[a-z][a-z0-9+.\-]*:(?!\d)/i', $raw ) ) {
				return '';
			}
			$raw = 'https://' . $raw;
		}
		$host = wp_parse_url( $raw, PHP_URL_HOST );
		if ( ! is_string( $host ) || ! preg_match( '/^(?:[\p{L}\p{N}](?:[\p{L}\p{N}-]{0,61}[\p{L}\p{N}])?\.)+(?:\p{L}{2,}|xn--[a-z0-9-]{2,})$/iu', $host ) ) {
			return '';
		}
		return esc_url_raw( $raw, [ 'http', 'https' ] );
	}

	/** The single delivery a work had before 1.8.2: row key => meta key. Read as the first row until the work is saved. */
	const LEGACY_DELIVERY_META = [
		'title'    => '_ftnc_delivery_title',
		'url'      => '_ftnc_delivery_url',
		'expires'  => '_ftnc_delivery_expires',
		'notes'    => '_ftnc_delivery_notes',
		'password' => '_ftnc_delivery_password',
	];

	/** The columns of a delivery row besides its id. `date` (the day it was made) never existed before 1.8.2. */
	const DELIVERY_COLS = [ 'title', 'date', 'url', 'expires', 'notes', 'password' ];

	/**
	 * The deliveries of a work as stored: `notes` and `password` stay as they are in the database (maybe encrypted).
	 *
	 * @return array<int, array{id:int,title:string,date:string,url:string,expires:string,notes:string,password:string}>
	 */
	private static function delivery_rows( int $post_id ): array {
		$stored = (string) get_post_meta( $post_id, '_ftnc_deliveries', true );
		if ( '' === $stored ) {
			$old = [];
			foreach ( self::LEGACY_DELIVERY_META as $col => $meta_key ) {
				$old[ $col ] = (string) get_post_meta( $post_id, $meta_key, true );
			}
			$decoded = '' === implode( '', $old ) ? [] : [ [ 'id' => 1 ] + $old ];
		} else {
			$decoded = json_decode( $stored, true );
		}
		$rows = [];
		foreach ( is_array( $decoded ) ? $decoded : [] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$clean = [ 'id' => (int) ( $row['id'] ?? 0 ) ];
			foreach ( self::DELIVERY_COLS as $col ) {
				$clean[ $col ] = (string) ( $row[ $col ] ?? '' );
			}
			$rows[] = $clean;
		}
		return $rows;
	}

	/**
	 * Replace the deliveries of a work. A row keeps its protected texts through its `id`: null in `notes` or
	 * `password` means the screen could not read the stored one, which then stays as it is.
	 */
	private static function save_deliveries( int $post_id, array $incoming, ?string $vault_key ): void {
		$stored = array_column( self::delivery_rows( $post_id ), null, 'id' );
		// Never the id of a stored row for a new one, or it would take over that row's protected texts.
		$next = $stored ? max( array_keys( $stored ) ) : 0;
		$used = [];
		$rows = [];
		foreach ( $incoming as $in ) {
			if ( ! is_array( $in ) ) {
				continue;
			}
			$id  = (int) ( $in['id'] ?? 0 );
			$old = isset( $stored[ $id ] ) && ! isset( $used[ $id ] ) ? $stored[ $id ] : null;
			$row = [
				'id'      => 0,
				'title'   => mb_substr( sanitize_text_field( (string) ( $in['title'] ?? '' ) ), 0, 200 ),
				'date'    => self::real_date( (string) ( $in['date'] ?? '' ) ),
				'url'     => self::normalize_link( (string) ( $in['url'] ?? '' ) ),
				'expires' => self::real_date( (string) ( $in['expires'] ?? '' ) ),
			];
			foreach ( [ 'notes' => 'sanitize_textarea_field', 'password' => 'sanitize_text_field' ] as $col => $sanitize ) {
				$new         = array_key_exists( $col, $in ) && null === $in[ $col ] ? null : $sanitize( (string) ( $in[ $col ] ?? '' ) );
				$row[ $col ] = self::field_to_store( $new, (string) ( $old[ $col ] ?? '' ), $vault_key );
			}
			if ( '' === $row['title'] . $row['date'] . $row['url'] . $row['expires'] . $row['notes'] . $row['password'] ) {
				continue;
			}
			if ( null !== $old ) {
				$row['id']   = $id;
				$used[ $id ] = true;
			} else {
				$row['id'] = ++$next;
			}
			$rows[] = $row;
		}
		if ( $rows ) {
			update_post_meta( $post_id, '_ftnc_deliveries', wp_slash( wp_json_encode( $rows ) ) );
			// The old single delivery goes only once the new value is really there.
			if ( '' === (string) get_post_meta( $post_id, '_ftnc_deliveries', true ) ) {
				return;
			}
		} else {
			delete_post_meta( $post_id, '_ftnc_deliveries' );
		}
		foreach ( self::LEGACY_DELIVERY_META as $meta_key ) {
			delete_post_meta( $post_id, $meta_key );
		}
	}

	/** A `Y-m-d` date that exists on the calendar, or ''. */
	private static function real_date( string $raw ): string {
		$date  = sanitize_text_field( $raw );
		$valid = preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
		return $valid ? $date : '';
	}

	/** Store a meta value, or remove the meta when the value is empty (keeps "never filled in" distinct from ''). */
	private static function set_or_delete_meta( int $post_id, string $key, string $value ): void {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}

	/**
	 * Save work meta from API body.
	 * Encrypts PII fields (event_address) when the vault is unlocked.
	 *
	 * @param int   $post_id Post ID.
	 * @param array $body    Request body.
	 */
	private static function save_work_meta( int $post_id, array $body ): void {
		$vault_key = Fotonic_Vault::get_session_key();

		// Event details.
		if ( isset( $body['event_date'] ) ) {
			$date = sanitize_text_field( $body['event_date'] );
			if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
				update_post_meta( $post_id, '_ftnc_event_date', $date );
			} else {
				delete_post_meta( $post_id, '_ftnc_event_date' );
			}
		}

		if ( isset( $body['event_time_from'] ) ) {
			$time = sanitize_text_field( $body['event_time_from'] );
			if ( preg_match( '/^\d{2}:\d{2}$/', $time ) ) {
				update_post_meta( $post_id, '_ftnc_event_time_from', $time );
			} else {
				delete_post_meta( $post_id, '_ftnc_event_time_from' );
			}
		}

		if ( isset( $body['event_time_to'] ) ) {
			$time = sanitize_text_field( $body['event_time_to'] );
			if ( preg_match( '/^\d{2}:\d{2}$/', $time ) ) {
				update_post_meta( $post_id, '_ftnc_event_time_to', $time );
			} else {
				delete_post_meta( $post_id, '_ftnc_event_time_to' );
			}
		}

		if ( isset( $body['event_addresses'] ) && is_array( $body['event_addresses'] ) ) {
			$stored_addresses = json_decode( (string) get_post_meta( $post_id, '_ftnc_event_addresses', true ), true );
			update_post_meta( $post_id, '_ftnc_event_addresses', wp_slash( wp_json_encode( self::encrypt_addresses( $body['event_addresses'], $vault_key, is_array( $stored_addresses ) ? $stored_addresses : null ) ) ) );
		}

		// Customer.
		if ( isset( $body['customer_id'] ) ) {
			$cid = (int) $body['customer_id'];
			if ( $cid > 0 && get_post_type( $cid ) === 'ftnc_customer' ) {
				update_post_meta( $post_id, '_ftnc_customer_id', $cid );
			} else {
				delete_post_meta( $post_id, '_ftnc_customer_id' );
			}
		}

		// Owner — free plugin only sets the default admin owner when no owner is stored yet.
		// Pro plugin handles collaborator owner and collaborators list via ftnc_after_save_work hook.
		if ( ! get_post_meta( $post_id, '_ftnc_owner_type', true ) ) {
			update_post_meta( $post_id, '_ftnc_owner_type', 'admin' );
			update_post_meta( $post_id, '_ftnc_owner_id', get_current_user_id() );
		}

		// Services.
		if ( isset( $body['services'] ) && is_array( $body['services'] ) ) {
			$clean  = [];
			$stored = self::stored_rows_by( $post_id, '_ftnc_work_services', 'service_id' );
			foreach ( $body['services'] as $svc ) {
				if ( ! is_array( $svc ) ) {
					continue;
				}
				$sid     = (int) ( $svc['service_id'] ?? 0 );
				$old_row = ! empty( $stored[ $sid ] ) ? array_shift( $stored[ $sid ] ) : [];
				$clean[] = [
					'service_id'     => $sid,
					'price_override' => max( 0.0, (float) ( $svc['price_override'] ?? 0 ) ),
					// null = the screen could not read it: the stored note stays as it is.
					'notes_override' => self::field_to_store( array_key_exists( 'notes_override', $svc ) && null === $svc['notes_override'] ? null : sanitize_text_field( $svc['notes_override'] ?? '' ), (string) ( $old_row['notes_override'] ?? '' ), $vault_key ),
				];
			}
			update_post_meta( $post_id, '_ftnc_work_services', wp_slash( wp_json_encode( $clean ) ) );
		}

		// Files. Each entry is either an uploaded attachment or an external link,
		// optionally with an admin-set display label overriding the filename/URL. The label is a protected
		// field (f1): an unreadable one (null from the screen) keeps what is stored. Rows are matched to the stored
		// ones by attachment id, links by address (they have no id).
		if ( isset( $body['files'] ) && is_array( $body['files'] ) ) {
			$old_raw     = (string) get_post_meta( $post_id, '_ftnc_work_files', true );
			$old_rows    = json_decode( $old_raw, true );
			$stored_att  = [];
			$stored_link = [];
			foreach ( is_array( $old_rows ) ? $old_rows : [] as $old ) {
				if ( is_numeric( $old ) ) {
					$stored_att[ (int) $old ] = [];
				} elseif ( is_array( $old ) && ( $old['type'] ?? 'attachment' ) === 'link' ) {
					$stored_link[ (string) ( $old['url'] ?? '' ) ] = $old;
				} elseif ( is_array( $old ) ) {
					$stored_att[ (int) ( $old['id'] ?? 0 ) ] = $old;
				}
			}
			$clean = [];
			foreach ( $body['files'] as $f ) {
				if ( is_numeric( $f ) ) {
					// Legacy shape: bare attachment ID.
					$id = (int) $f;
					if ( $id > 0 ) {
						$clean[] = [ 'type' => 'attachment', 'id' => $id ];
					}
					continue;
				}
				if ( ! is_array( $f ) ) {
					continue;
				}
				$type      = ( $f['type'] ?? 'attachment' ) === 'link' ? 'link' : 'attachment';
				$new_label = array_key_exists( 'label', $f ) && null === $f['label'] ? null : sanitize_text_field( $f['label'] ?? '' );
				if ( 'link' === $type ) {
					$url = esc_url_raw( $f['url'] ?? '' );
					if ( ! $url || ! preg_match( '#^https?://#i', $url ) ) {
						continue;
					}
					$label   = self::field_to_store( $new_label, (string) ( $stored_link[ $url ]['label'] ?? '' ), $vault_key );
					$clean[] = [ 'type' => 'link', 'url' => $url, 'label' => $label ];
				} else {
					$id = (int) ( $f['id'] ?? 0 );
					if ( $id > 0 ) {
						$label   = self::field_to_store( $new_label, (string) ( $stored_att[ $id ]['label'] ?? '' ), $vault_key );
						$clean[] = [ 'type' => 'attachment', 'id' => $id, 'label' => $label ];
					}
				}
			}
			update_post_meta( $post_id, '_ftnc_work_files', wp_slash( wp_json_encode( array_values( $clean ) ) ) );
			// What the work lists now is no longer "waiting"; what it dropped goes from the disk when no other work lists it.
			$kept = Fotonic_Work_Files::ids_in( (string) wp_json_encode( $clean ) );
			Fotonic_Work_Files::claim( $kept );
			foreach ( array_diff( Fotonic_Work_Files::ids_in( $old_raw ), $kept ) as $dropped ) {
				Fotonic_Work_Files::release( (int) $dropped );
			}
		}

		// Payments. The rows are stored first: from the model 2 on they decide the total.
		if ( isset( $body['installments'] ) && is_array( $body['installments'] ) ) {
			$types       = self::get_payment_types_option();
			$valid_slugs = self::get_valid_payment_type_slugs();
			$fallback    = ! empty( $valid_slugs ) ? $valid_slugs[0] : 'default';
			$rows        = [];
			foreach ( $body['installments'] as $inst ) {
				if ( ! is_array( $inst ) ) {
					continue;
				}
				$raw_date = sanitize_text_field( $inst['date'] ?? '' );
				$rows[]   = [
					'title'   => sanitize_text_field( $inst['title'] ?? '' ),
					'base'    => $inst['base'] ?? ( $inst['amount'] ?? 0 ),
					'status'  => ( isset( $inst['status'] ) && $inst['status'] === 'paid' ) ? 'paid' : 'unpaid',
					'type'    => ( isset( $inst['type'] ) && in_array( $inst['type'], $valid_slugs, true ) ) ? $inst['type'] : $fallback,
					'taxable' => ! empty( $inst['taxable'] ),
					'date'    => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw_date ) ? $raw_date : '',
				];
			}
			/**
			 * The VAT setting the work was saved with (Pro). Without Pro there is no VAT.
			 *
			 * @param array $vat     [mode => none|excluded|included, rate => percent].
			 * @param int   $post_id Work ID.
			 */
			$vat  = (array) apply_filters( 'ftnc_work_vat_for_installments', [ 'mode' => 'none', 'rate' => 0.0 ], $post_id );
			$calc = Fotonic_Payments::compute( $rows, $types, $vat );
			update_post_meta( $post_id, '_ftnc_installments', wp_slash( wp_json_encode( $calc['rows'] ) ) );
			update_post_meta( $post_id, Fotonic_Payments::MODEL_META, Fotonic_Payments::MODEL );
		}
		self::recompute_total_price( $post_id );

		// Calendar color.
		if ( array_key_exists( 'color', $body ) ) {
			$color = sanitize_hex_color( (string) ( $body['color'] ?? '' ) );
			if ( $color ) {
				update_post_meta( $post_id, '_ftnc_color', $color );
			} else {
				delete_post_meta( $post_id, '_ftnc_color' );
			}
		}

		// Quick notes.
		if ( isset( $body['quick_notes'] ) ) {
			update_post_meta( $post_id, '_ftnc_quick_notes', wp_slash( Fotonic_Html_Cleaner::clean( (string) $body['quick_notes'] ) ) );
		}

		// Memory cards.
		if ( isset( $body['memory_cards'] ) && is_array( $body['memory_cards'] ) ) {
			$clean_cards = [];
			$stored      = self::stored_rows_by( $post_id, '_ftnc_memory_cards', 'card_id' );
			foreach ( $body['memory_cards'] as $mc ) {
				if ( ! is_array( $mc ) ) {
					continue;
				}
				$card_id = (int) ( $mc['card_id'] ?? 0 );
				if ( $card_id <= 0 || get_post_type( $card_id ) !== 'ftnc_memory_card' ) {
					continue;
				}
				$old_row       = ! empty( $stored[ $card_id ] ) ? array_shift( $stored[ $card_id ] ) : [];
				$clean_cards[] = [
					'card_id' => $card_id,
					'notes'   => self::field_to_store( array_key_exists( 'notes', $mc ) && null === $mc['notes'] ? null : sanitize_text_field( $mc['notes'] ?? '' ), (string) ( $old_row['notes'] ?? '' ), $vault_key ),
				];
			}
			update_post_meta( $post_id, '_ftnc_memory_cards', wp_slash( wp_json_encode( $clean_cards ) ) );
		}

		// Backup locations the work was saved to. A trashed location is accepted: the row must survive so the
		// work can show "deleted" instead of silently losing the reference.
		if ( isset( $body['storage_locations'] ) && is_array( $body['storage_locations'] ) ) {
			$clean_locs = [];
			$seen_locs  = [];
			foreach ( $body['storage_locations'] as $row ) {
				$loc_id = is_array( $row ) ? (int) ( $row['location_id'] ?? 0 ) : 0;
				if ( $loc_id <= 0 || isset( $seen_locs[ $loc_id ] ) || get_post_type( $loc_id ) !== 'ftnc_backup_loc' ) {
					continue;
				}
				$seen_locs[ $loc_id ] = true;
				$clean_locs[]         = [ 'location_id' => $loc_id ];
			}
			update_post_meta( $post_id, '_ftnc_storage_locations', wp_slash( wp_json_encode( $clean_locs ) ) );
		}

		// Shot counts: whole numbers, empty = never filled in.
		foreach ( [ 'shots_taken', 'shots_delivered' ] as $shots_field ) {
			if ( ! array_key_exists( $shots_field, $body ) ) {
				continue;
			}
			$shots = $body[ $shots_field ];
			if ( null === $shots || '' === $shots || ! is_numeric( $shots ) ) {
				delete_post_meta( $post_id, '_ftnc_' . $shots_field );
			} else {
				update_post_meta( $post_id, '_ftnc_' . $shots_field, (string) max( 0, (int) $shots ) );
			}
		}

		// Video recorded: GB with decimals, whole minutes, empty = never filled in.
		if ( array_key_exists( 'video_gb', $body ) ) {
			$gb = is_numeric( $body['video_gb'] ) ? Fotonic_Backup_Loc_REST_API::decimal_value( $body['video_gb'] ) : null;
			if ( null === $gb ) {
				delete_post_meta( $post_id, '_ftnc_video_gb' );
			} else {
				// number_format, not a string cast: PHP 7.4 writes a decimal comma under some locales.
				update_post_meta( $post_id, '_ftnc_video_gb', rtrim( rtrim( number_format( $gb, 2, '.', '' ), '0' ), '.' ) );
			}
		}
		if ( array_key_exists( 'video_minutes', $body ) ) {
			$minutes = $body['video_minutes'];
			if ( ! is_numeric( $minutes ) ) {
				delete_post_meta( $post_id, '_ftnc_video_minutes' );
			} else {
				update_post_meta( $post_id, '_ftnc_video_minutes', (string) max( 0, (int) $minutes ) );
			}
		}

		// Deliveries of photos and videos. The old single `delivery` key (a tab opened before the update) is ignored.
		if ( isset( $body['deliveries'] ) && is_array( $body['deliveries'] ) ) {
			self::save_deliveries( $post_id, $body['deliveries'], $vault_key );
		}

		// Backup / formatting / ready-for-next flags.
		if ( array_key_exists( 'backup_done', $body ) ) {
			update_post_meta( $post_id, '_ftnc_backup_done', (bool) $body['backup_done'] ? '1' : '0' );
		}
		if ( array_key_exists( 'formatting_done', $body ) ) {
			update_post_meta( $post_id, '_ftnc_formatting_done', (bool) $body['formatting_done'] ? '1' : '0' );
		}
	}

	// ---------------------------------------------------------------------------
	// Formatters
	// ---------------------------------------------------------------------------

	/**
	 * Format a customer post as the API response shape.
	 * Decrypts PII fields when the vault is unlocked; returns null for
	 * encrypted fields when locked (graceful degradation).
	 *
	 * @param WP_Post $post Customer post.
	 * @return array
	 */
	private static function format_customer( \WP_Post $post ): array {
		$raw    = get_post_meta( $post->ID, '_ftnc_people', true );
		$people = [];
		if ( ! empty( $raw ) ) {
			$dec = json_decode( $raw, true );
			if ( is_array( $dec ) ) {
				$people = $dec;
			}
		}

		// Vault unlocked: decrypt each person's PII fields. Locked: encrypted fields become null.
		$people = self::decrypt_people( $people, Fotonic_Vault::get_session_key() );

		$lead   = Fotonic_Lead_Sources::slug( get_post_meta( $post->ID, '_ftnc_lead_source', true ) );
		$detail = '';
		if ( Fotonic_Lead_Sources::takes_detail( $lead ) ) {
			$stored = (string) get_post_meta( $post->ID, '_ftnc_lead_source_detail', true );
			// Null when it cannot be read (Vault locked or reset), never ciphertext.
			$detail = '' === $stored ? '' : self::field_for_screen( $stored, Fotonic_Vault::get_session_key() );
		}

		return [
			'id'                 => $post->ID,
			'_rev'               => Fotonic_Record_Rev::get( $post->ID ),
			'title'              => Fotonic_Titles::read( $post, Fotonic_Vault::get_session_key() ), // Null when it cannot be read (a reset Vault), never ciphertext.
			'people'             => $people,
			'lead_source'        => $lead,
			'lead_source_label'  => Fotonic_Lead_Sources::label( $lead ),
			'lead_source_detail' => $detail,
		];
	}

	/**
	 * Format a service post as the API response shape.
	 *
	 * @param WP_Post $post Service post.
	 * @return array
	 */
	private static function format_service( \WP_Post $post ): array {
		$key   = Fotonic_Vault::get_session_key();
		$price = self::field_for_screen( (string) get_post_meta( $post->ID, '_ftnc_base_price', true ), $key );
		// An unreadable value is null (never '' and never 0), so a screen cannot save it back as empty.
		$data = [
			'id'         => $post->ID,
			'title'      => self::field_for_screen( (string) $post->post_title, $key ),
			'_rev'       => Fotonic_Record_Rev::get( $post->ID ),
			'base_price' => null === $price ? null : (float) $price,
			'notes'      => self::field_for_screen( (string) get_post_meta( $post->ID, '_ftnc_notes', true ), $key ),
		];

		/**
		 * Lets Pro add to a formatted service (e.g. `surcharge_pct`, a percentage added on top of the price
		 * typed in a work row; free only reads that number, it does not know what it stands for).
		 *
		 * @param array   $data Formatted service.
		 * @param WP_Post $post The service post.
		 */
		return apply_filters( 'ftnc_format_service', $data, $post );
	}

	/**
	 * Format a work post as the full API response shape.
	 *
	 * @param WP_Post $post Work post.
	 * @return array
	 */
	private static function format_work( \WP_Post $post, bool $include_reminders = false ): array {
		$customer_id    = (int) get_post_meta( $post->ID, '_ftnc_customer_id', true );
		$customer_title = '';
		$customer_state = ''; // '' = none or fine, 'trash' = the customer is in the Bin, 'missing' = it no longer exists.
		$title_key      = Fotonic_Vault::get_session_key();
		if ( $customer_id ) {
			$cust = get_post( $customer_id );
			if ( $cust && 'ftnc_customer' === $cust->post_type ) {
				$customer_title = Fotonic_Titles::read( $cust, $title_key ); // Null when it cannot be read.
				if ( 'trash' === $cust->post_status ) {
					$customer_state = 'trash';
				}
			} else {
				$customer_state = 'missing';
			}
		}

		// Services.
		$field_key    = Fotonic_Vault::get_session_key();
		$raw_services = get_post_meta( $post->ID, '_ftnc_work_services', true );
		$services     = [];
		if ( ! empty( $raw_services ) ) {
			$dec = json_decode( $raw_services, true );
			if ( is_array( $dec ) ) {
				foreach ( $dec as $svc ) {
					$svc_post = get_post( $svc['service_id'] ?? 0 );
					$services[] = [
						'service_id'    => (int) ( $svc['service_id'] ?? 0 ),
						'service_title' => $svc_post ? self::field_for_screen( (string) $svc_post->post_title, $field_key ) : '',
						'price_override' => max( 0.0, (float) ( $svc['price_override'] ?? 0 ) ),
						'notes_override' => self::field_for_screen( (string) ( $svc['notes_override'] ?? '' ), $field_key ),
					];
				}
			}
		}

		// Files. Normalizes legacy bare-attachment-ID entries and today's richer
		// { type: 'attachment'|'link', id|url, label } objects to one output shape.
		$raw_files = get_post_meta( $post->ID, '_ftnc_work_files', true );
		$files     = [];
		if ( ! empty( $raw_files ) ) {
			$dec = json_decode( $raw_files, true );
			if ( is_array( $dec ) ) {
				foreach ( $dec as $entry ) {
					if ( is_numeric( $entry ) ) {
						$entry = [ 'type' => 'attachment', 'id' => (int) $entry ];
					}
					if ( ! is_array( $entry ) ) {
						continue;
					}
					// The label is a protected field: null when it cannot be read now (never '').
					$label = self::field_for_screen( (string) ( $entry['label'] ?? '' ), $field_key );

					if ( ( $entry['type'] ?? 'attachment' ) === 'link' ) {
						$url = esc_url( $entry['url'] ?? '' );
						if ( ! $url ) {
							continue;
						}
						$files[] = [
							'type'  => 'link',
							'url'   => $url,
							'label' => $label,
						];
						continue;
					}

					$attach_id   = (int) ( $entry['id'] ?? 0 );
					$post_attach = get_post( $attach_id );
					if ( $post_attach && Fotonic_Work_Files::is_work_file( $attach_id ) ) {
						// One of our private files: no address at all (the file is opened through vault-download), and
						// a name that is null when the Vault cannot open it now.
						$files[] = [
							'type'     => 'attachment',
							'id'       => $attach_id,
							'url'      => '',
							'filename' => Fotonic_Work_Files::name_of( $attach_id, $field_key ),
							'mime'     => $post_attach->post_mime_type,
							'label'    => $label,
						];
						continue;
					}
					$url         = wp_get_attachment_url( $attach_id );
					if ( ! $url || ! $post_attach ) {
						continue;
					}
					$files[] = [
						'type'     => 'attachment',
						'id'       => $attach_id,
						'url'      => $url,
						'filename' => self::attachment_download_name( $attach_id, (string) get_attached_file( $attach_id ) ),
						'mime'     => $post_attach->post_mime_type,
						'label'    => $label,
					];
				}
			}
		}

		// Installments.
		$raw_inst     = get_post_meta( $post->ID, '_ftnc_installments', true );
		$installments = [];
		if ( ! empty( $raw_inst ) ) {
			$dec = json_decode( $raw_inst, true );
			if ( is_array( $dec ) ) {
				foreach ( $dec as $inst ) {
					if ( ! is_array( $inst ) ) {
						continue;
					}
					$installments[] = [
						'title'     => (string) ( $inst['title'] ?? '' ),
						'amount'    => max( 0.0, (float) ( $inst['amount'] ?? 0 ) ),
						// A row saved before payments model 2 has no share: its old amount stands in for it.
						'base'      => max( 0.0, (float) ( $inst['base'] ?? ( $inst['amount'] ?? 0 ) ) ),
						'surcharge' => max( 0.0, (float) ( $inst['surcharge'] ?? 0 ) ),
						'taxable'   => ! empty( $inst['taxable'] ),
						'vat'       => max( 0.0, (float) ( $inst['vat'] ?? 0 ) ),
						'status'    => ( isset( $inst['status'] ) && $inst['status'] === 'paid' ) ? 'paid' : 'unpaid',
						'type'      => (string) ( $inst['type'] ?? 'default' ),
						'date'      => (string) ( $inst['date'] ?? '' ),
					];
				}
			}
		}

		// Payment status term.
		$terms          = wp_get_object_terms( $post->ID, 'ftnc_work_payment_status', [ 'fields' => 'slugs' ] );
		$payment_status = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0] : 'unpaid';

		// Decrypt vault-protected fields.
		$vault_key           = Fotonic_Vault::get_session_key();
		$notes               = self::field_for_screen( (string) $post->post_content, $vault_key );
		$raw_event_addresses = get_post_meta( $post->ID, '_ftnc_event_addresses', true );
		$event_addresses     = [];
		if ( ! empty( $raw_event_addresses ) ) {
			$dec_addrs = json_decode( $raw_event_addresses, true );
			if ( is_array( $dec_addrs ) ) {
				$event_addresses = self::decrypt_addresses( $dec_addrs, $vault_key );
			}
		}

		// Owner.
		$owner_type  = (string) get_post_meta( $post->ID, '_ftnc_owner_type', true ) ?: 'admin';
		$owner_id    = (int) get_post_meta( $post->ID, '_ftnc_owner_id', true );
		$owner_label = '';
		if ( 'collaborator' === $owner_type && $owner_id ) {
			$owner_post  = get_post( $owner_id );
			// A collaborator's title is under the Vault when Pro protects it; a label that cannot be read is blank (display only, never saved back).
			$owner_label = $owner_post ? (string) self::field_for_screen( (string) $owner_post->post_title, $vault_key ) : '';
		} else {
			$owner_user  = $owner_id ? get_user_by( 'id', $owner_id ) : null;
			if ( $owner_user ) {
				$owner_label = $owner_user->display_name ?: $owner_user->user_login;
			}
		}

		// Collaborators.
		$raw_collabs      = get_post_meta( $post->ID, '_ftnc_collaborators', true );
		$collaborators    = [];
		if ( ! empty( $raw_collabs ) ) {
			$dec = json_decode( $raw_collabs, true );
			if ( is_array( $dec ) ) {
				foreach ( $dec as $c ) {
					if ( ! is_array( $c ) ) {
						continue;
					}
					$c_name = '';
					if ( 'collaborator' === ( $c['type'] ?? '' ) ) {
						$c_post = get_post( (int) ( $c['id'] ?? 0 ) );
						$c_name = $c_post ? (string) self::field_for_screen( (string) $c_post->post_title, $vault_key ) : '';
					} else {
						$c_user = get_user_by( 'id', (int) ( $c['id'] ?? 0 ) );
						$c_name = $c_user ? ( $c_user->display_name ?: $c_user->user_login ) : '';
					}
					$c_service_ids = isset( $c['services'] ) ? (array) $c['services'] : [];
						$c_services    = [];
						foreach ( $c_service_ids as $term_id ) {
							$term = get_term( (int) $term_id, 'ftnc_collaborator_service' );
							if ( $term && ! is_wp_error( $term ) ) {
								$c_services[] = [ 'id' => $term->term_id, 'name' => $term->name ];
							}
						}
						$collaborators[] = [
							'type'     => (string) ( $c['type'] ?? 'collaborator' ),
							'id'       => (int) ( $c['id'] ?? 0 ),
							'name'     => $c_name,
							'services' => $c_services,
							'price'    => (float) ( $c['price'] ?? 0 ),
							'status'   => in_array( $c['status'] ?? '', [ 'paid', 'to_pay' ], true ) ? $c['status'] : 'to_pay',
						];
				}
			}
		}

		// Suppliers (Pro-owned data; free only decodes and passes it through untouched).
		$raw_suppliers = get_post_meta( $post->ID, '_ftnc_work_suppliers', true );
		$suppliers     = [];
		if ( ! empty( $raw_suppliers ) ) {
			$dec = json_decode( $raw_suppliers, true );
			if ( is_array( $dec ) ) {
				foreach ( $dec as $s ) {
					if ( is_array( $s ) ) {
						$suppliers[] = $s;
					}
				}
			}
		}

		// Memory cards.
		$raw_mc       = get_post_meta( $post->ID, '_ftnc_memory_cards', true );
		$memory_cards = [];
		if ( ! empty( $raw_mc ) ) {
			$dec_mc = json_decode( $raw_mc, true );
			if ( is_array( $dec_mc ) ) {
				foreach ( $dec_mc as $mc ) {
					if ( ! is_array( $mc ) ) {
						continue;
					}
					$card_id   = (int) ( $mc['card_id'] ?? 0 );
					$card_post = $card_id ? get_post( $card_id ) : null;
					if ( ! $card_post || $card_post->post_status === 'trash' ) {
						continue;
					}
					$card_status = class_exists( 'Fotonic_Memory_Card_CPT' )
						? Fotonic_Memory_Card_CPT::get_card_status( $card_id )
						: '';
					$memory_cards[] = [
						'card_id'    => $card_id,
						'card_title' => $card_post->post_title,
						'status'     => $card_status,
						'notes'      => self::field_for_screen( (string) ( $mc['notes'] ?? '' ), $field_key ),
					];
				}
			}
		}

		// Backup locations. A trashed or removed location keeps its row, flagged `deleted`, so the admin sees what needs fixing.
		$storage_locations = [];
		$storage_alert     = false;
		$raw_locs          = get_post_meta( $post->ID, '_ftnc_storage_locations', true );
		if ( ! empty( $raw_locs ) ) {
			$dec_locs = json_decode( $raw_locs, true );
			if ( is_array( $dec_locs ) ) {
				foreach ( $dec_locs as $loc_row ) {
					if ( ! is_array( $loc_row ) || (int) ( $loc_row['location_id'] ?? 0 ) <= 0 ) {
						continue;
					}
					$described           = Fotonic_Backup_Loc_CPT::describe_row( $loc_row );
					$storage_alert       = $storage_alert || $described['deleted'];
					$storage_locations[] = $described;
				}
			}
		}

		$data = [
			'id'              => $post->ID,
			'_rev'            => Fotonic_Record_Rev::get( $post->ID ),
			'title'           => Fotonic_Titles::read( $post, $title_key ),
			'event_date'      => (string) get_post_meta( $post->ID, '_ftnc_event_date', true ),
			'event_time_from' => (string) get_post_meta( $post->ID, '_ftnc_event_time_from', true ),
			'event_time_to'   => (string) get_post_meta( $post->ID, '_ftnc_event_time_to', true ),
			'event_addresses' => $event_addresses,
			'customer_id'     => $customer_id,
			'customer_title'  => $customer_title,
			'customer_state'  => $customer_state,
			'owner_type'      => $owner_type,
			'owner_id'        => $owner_id,
			'owner_label'     => $owner_label,
			'collaborators'   => $collaborators,
			'suppliers'       => $suppliers,
			'services'        => $services,
			'files'           => $files,
			'total_price'         => (float) get_post_meta( $post->ID, '_ftnc_total_price', true ),
			// Screen-only: true when this work has no service rows but still
			// carries a positive total_price frozen from before the 1.5.0
			// automatic-calculation guard. Mirrors recompute_total_price()'s
			// own condition so the two never drift apart.
			'legacy_total'        => empty( $services ) && (float) get_post_meta( $post->ID, '_ftnc_total_price', true ) > 0.0,
			'total_price_taxable' => self::format_taxable_price( $post->ID ),
			'gcal_sync'           => (bool) get_post_meta( $post->ID, '_ftnc_gcal_sync', true ),
			'installments'        => $installments,
			// True for a work saved before payments model 2: its first save must make the installments add up.
			'legacy_payments'     => (int) get_post_meta( $post->ID, Fotonic_Payments::MODEL_META, true ) !== Fotonic_Payments::MODEL,
			'payment_status'  => $payment_status,
			'notes'           => $notes,
			'quick_notes'     => (string) get_post_meta( $post->ID, '_ftnc_quick_notes', true ),
			'color'           => (string) get_post_meta( $post->ID, '_ftnc_color', true ),
			'memory_cards'    => $memory_cards,
			'storage_locations' => $storage_locations,
			'storage_alert'     => $storage_alert,
			'shots_taken'       => Fotonic_Backup_Loc_REST_API::shots_value( get_post_meta( $post->ID, '_ftnc_shots_taken', true ) ),
			'shots_delivered'   => Fotonic_Backup_Loc_REST_API::shots_value( get_post_meta( $post->ID, '_ftnc_shots_delivered', true ) ),
			'video_gb'          => Fotonic_Backup_Loc_REST_API::decimal_value( get_post_meta( $post->ID, '_ftnc_video_gb', true ) ),
			'video_minutes'     => Fotonic_Backup_Loc_REST_API::shots_value( get_post_meta( $post->ID, '_ftnc_video_minutes', true ) ),
			'deliveries'        => array_map( static function ( array $row ) use ( $field_key ) {
				$row['notes']    = self::field_for_screen( $row['notes'], $field_key );
				$row['password'] = self::field_for_screen( $row['password'], $field_key );
				return $row;
			}, self::delivery_rows( $post->ID ) ),
			'backup_done'     => (bool) get_post_meta( $post->ID, '_ftnc_backup_done', true ),
			'formatting_done' => (bool) get_post_meta( $post->ID, '_ftnc_formatting_done', true ),
			// Guarded by $include_reminders: format_work() runs in a loop from
			// get_works()/get_calendar_works() (up to 100/page); calling this filter
			// unconditionally would let Pro run a WP_Query per work in those loops.
			// Only the single-work call sites (get_work, create_work, update_work)
			// pass true. reminders_base_date is a single get_post_meta, cheap either way.
			'reminders'           => $include_reminders ? apply_filters( 'ftnc_work_reminders', array(), $post->ID ) : array(),
			'reminders_base_date' => (string) get_post_meta( $post->ID, '_ftnc_reminders_base_date', true ),
		];

		/**
		 * Lets Pro append its own work fields (VAT snapshot, source quote) to every
		 * work response. Keep callbacks cheap: this runs once per work in list loops.
		 *
		 * @param array    $data              Formatted work.
		 * @param \WP_Post $post              Work post.
		 * @param bool     $include_reminders True only on single-work responses.
		 */
		return apply_filters( 'ftnc_format_work', $data, $post, $include_reminders );
	}

	/**
	 * Return the taxable price for a work as float, or null when unset.
	 */
	private static function format_taxable_price( int $post_id ) {
		$raw = get_post_meta( $post_id, '_ftnc_total_price_taxable', true );
		if ( '' === $raw || null === $raw ) {
			return null;
		}
		return (float) $raw;
	}

	// ---------------------------------------------------------------------------
	// Crypto helpers
	// ---------------------------------------------------------------------------

	/**
	 * Attempt to decrypt a value. If decryption fails (e.g. plain-text stored
	 * before vault was set up), return the original value as-is.
	 *
	 * @param string $value     Possibly-encrypted value.
	 * @param string $vault_key 32-byte AES key.
	 * @return string|null Decrypted value, the original if not encrypted, or null when the key cannot decrypt it.
	 */
	private static function maybe_decrypt( string $value, string $vault_key ): ?string {
		if ( ! self::looks_encrypted( $value ) ) {
			return $value;
		}
		// v1d: prefix = deterministic CBC (email/phone searchable fields).
		$decrypted = strncmp( $value, 'v1d:', 4 ) === 0
			? Fotonic_Crypto::deterministic_decrypt( $value, $vault_key )
			: Fotonic_Crypto::decrypt( $value, $vault_key );
		// Encrypted values are never empty, so '' means the key could not decrypt it.
		// AES-CBC has no MAC: about 1 wrong key in 256 passes the padding check and returns
		// bytes that are not valid text, so those count as unreadable too.
		if ( '' === $decrypted || ! mb_check_encoding( $decrypted, 'UTF-8' ) ) {
			return null;
		}
		return $decrypted;
	}

	/**
	 * Heuristic: does this string look like a base64-encoded AES ciphertext blob?
	 * Used to avoid treating plaintext legacy data as encrypted.
	 *
	 * @param string $value Value to test.
	 * @return bool
	 */
	// ---------------------------------------------------------------------------
	// Payment Types
	// ---------------------------------------------------------------------------

	/**
	 * @return array<int, array{id: int, slug: string, label: string}>
	 */
	private static function get_payment_types_option(): array {
		$raw = get_option( 'fotonic_payment_types' );
		if ( ! is_string( $raw ) || '' === $raw ) {
			$defaults = [
				[ 'id' => 1, 'slug' => 'default', 'label' => __( 'Payment', 'eleva-crm-for-photographers' ) ],
				[ 'id' => 2, 'slug' => 'coupon',  'label' => __( 'Discount', 'eleva-crm-for-photographers' ) ],
			];
			if ( false === $raw ) {
				update_option( 'fotonic_payment_types', wp_json_encode( $defaults ) );
			}
			return $defaults;
		}
		$types = json_decode( $raw, true );
		return is_array( $types ) ? $types : [];
	}

	private static function save_payment_types_option( array $types ): void {
		update_option( 'fotonic_payment_types', wp_json_encode( array_values( $types ) ) );
	}

	public static function get_valid_payment_type_slugs(): array {
		$types = self::get_payment_types_option();
		return array_column( $types, 'slug' );
	}

	// =========================================================================
	// Dashboard Stats
	// =========================================================================

	public static function get_dashboard_stats( \WP_REST_Request $request ): \WP_REST_Response {
		$now          = current_time( 'Y' );
		$this_year    = (int) $now;
		$last_year    = $this_year - 1;
		$next_year    = $this_year + 1;

		$year_keys = [
			$last_year => 'last_year',
			$this_year => 'this_year',
			$next_year => 'next_year',
		];

		$works_count   = [ 'last_year' => 0, 'this_year' => 0, 'next_year' => 0 ];
		$revenue       = [ 'last_year' => 0.0, 'this_year' => 0.0, 'next_year' => 0.0 ];
		$payments_recv = [ 'last_year' => 0.0, 'this_year' => 0.0 ];
		$pt_map        = [];
		$pt_total      = 0.0;

		// No meta_query: an installment can carry its own payment date, separate
		// from its work's _ftnc_event_date (see the date field in
		// InstallmentsRepeater.jsx). Fotonic Pro's /analytics endpoint scopes
		// revenue by that per-installment date, falling back to the work's
		// event_date only when the installment has none — so every work has to
		// be inspected here too, not just those whose event_date falls in the
		// tracked years, or a payment dated outside its work's event year would
		// be counted here but dropped there (or vice-versa).
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key,WordPress.DB.SlowDBQuery.slow_db_query_meta_value,WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Meta key indexed; necessary for postmeta-based filtering.
		$query = new \WP_Query( [
			'post_type'      => 'ftnc_work',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		] );

		foreach ( $query->posts as $post_id ) {
			$event_date = (string) get_post_meta( (int) $post_id, '_ftnc_event_date', true );
			$event_year = ( strlen( $event_date ) >= 4 ) ? (int) substr( $event_date, 0, 4 ) : 0;
			if ( isset( $year_keys[ $event_year ] ) ) {
				$works_count[ $year_keys[ $event_year ] ]++;
			}

			$raw          = get_post_meta( (int) $post_id, '_ftnc_installments', true );
			$installments = is_string( $raw ) ? json_decode( $raw, true ) : [];
			if ( ! is_array( $installments ) ) {
				continue;
			}

			foreach ( $installments as $inst ) {
				if ( ! is_array( $inst ) ) continue;

				$amount = (float) ( $inst['amount'] ?? 0 );
				$i_date = ( ! empty( $inst['date'] ) ) ? (string) $inst['date'] : $event_date;
				$i_year = ( strlen( $i_date ) >= 4 ) ? (int) substr( $i_date, 0, 4 ) : 0;
				if ( ! isset( $year_keys[ $i_year ] ) ) {
					continue;
				}
				$key = $year_keys[ $i_year ];

				$revenue[ $key ] += $amount;

				if ( 'last_year' === $key || 'this_year' === $key ) {
					$status = (string) ( $inst['status'] ?? 'unpaid' );
					if ( 'unpaid' === $status ) {
						$payments_recv[ $key ] += $amount;
					}
				}

				if ( 'this_year' === $key ) {
					$type_key = sanitize_key( (string) ( $inst['type'] ?? 'default' ) );
					if ( ! isset( $pt_map[ $type_key ] ) ) {
						$pt_map[ $type_key ] = 0.0;
					}
					$pt_map[ $type_key ] += $amount;
					$pt_total             += $amount;
				}
			}
		}

		// Build payment_types array with labels + percentages
		$all_types     = self::get_payment_types_option();
		$type_labels   = array_column( $all_types, 'label', 'slug' );
		$payment_types = [];
		foreach ( $pt_map as $slug => $subtotal ) {
			$payment_types[] = [
				'slug'     => $slug,
				'label'    => $type_labels[ $slug ] ?? $slug,
				'subtotal' => round( $subtotal, 2 ),
				'pct'      => $pt_total > 0 ? round( ( $subtotal / $pt_total ) * 100, 1 ) : 0.0,
			];
		}
		usort( $payment_types, static function( $a, $b ) {
			return $b['subtotal'] <=> $a['subtotal'];
		} );

		return new \WP_REST_Response( [
			'works'    => [
				'this_year' => $works_count['this_year'],
				'next_year' => $works_count['next_year'],
				'last_year' => $works_count['last_year'],
			],
			'revenue'  => [
				'this_year' => round( $revenue['this_year'], 2 ),
				'next_year' => round( $revenue['next_year'], 2 ),
				'last_year' => round( $revenue['last_year'], 2 ),
			],
			'payments_to_receive' => [
				'this_year'     => round( $payments_recv['this_year'], 2 ),
				'last_year'     => round( $payments_recv['last_year'], 2 ),
				'show_last_year' => $payments_recv['last_year'] > 0,
			],
			'payment_types' => $payment_types,
		], 200 );
	}

	public static function get_payment_types( \WP_REST_Request $request ): \WP_REST_Response {
		$types = array_map( static function ( $t ) {
			$t['surcharge_pct'] = max( 0.0, min( 100.0, (float) ( $t['surcharge_pct'] ?? 0 ) ) );
			return $t;
		}, self::get_payment_types_option() );
		return new \WP_REST_Response( $types, 200 );
	}

	public static function create_payment_type( \WP_REST_Request $request ): \WP_REST_Response {
		$label = sanitize_text_field( (string) $request->get_param( 'label' ) );
		if ( empty( $label ) ) {
			return new \WP_REST_Response( [ 'message' => __( 'Label is required.', 'eleva-crm-for-photographers' ) ], 400 );
		}
		$slug  = sanitize_title( $label );
		$types = self::get_payment_types_option();
		foreach ( $types as $t ) {
			if ( $t['slug'] === $slug ) {
				return new \WP_REST_Response( [ 'message' => __( 'A payment type with this slug already exists.', 'eleva-crm-for-photographers' ) ], 400 );
			}
		}
		$max_id = 0;
		foreach ( $types as $t ) {
			if ( (int) $t['id'] > $max_id ) {
				$max_id = (int) $t['id'];
			}
		}
		$new     = [ 'id' => $max_id + 1, 'slug' => $slug, 'label' => $label ];
		if ( null !== $request->get_param( 'surcharge_pct' ) ) {
			$new['surcharge_pct'] = max( 0.0, min( 100.0, (float) $request->get_param( 'surcharge_pct' ) ) );
		}
		$types[] = $new;
		self::save_payment_types_option( $types );
		return new \WP_REST_Response( $new, 201 );
	}

	public static function update_payment_type( \WP_REST_Request $request ): \WP_REST_Response {
		$id    = (int) $request->get_param( 'id' );
		$label = sanitize_text_field( (string) $request->get_param( 'label' ) );
		if ( empty( $label ) ) {
			return new \WP_REST_Response( [ 'message' => __( 'Label is required.', 'eleva-crm-for-photographers' ) ], 400 );
		}
		$types   = self::get_payment_types_option();
		$found   = false;
		$updated = null;
		foreach ( $types as &$t ) {
			if ( (int) $t['id'] === $id ) {
				$t['label'] = $label;
				if ( null !== $request->get_param( 'surcharge_pct' ) ) {
					$t['surcharge_pct'] = max( 0.0, min( 100.0, (float) $request->get_param( 'surcharge_pct' ) ) );
				}
				$updated    = $t;
				$found      = true;
				break;
			}
		}
		unset( $t );
		if ( ! $found ) {
			return new \WP_REST_Response( [ 'message' => __( 'Payment type not found.', 'eleva-crm-for-photographers' ) ], 404 );
		}
		self::save_payment_types_option( $types );
		return new \WP_REST_Response( $updated, 200 );
	}

	public static function delete_payment_type( \WP_REST_Request $request ): \WP_REST_Response {
		$id       = (int) $request->get_param( 'id' );
		$types    = self::get_payment_types_option();
		if ( count( $types ) <= 1 ) {
			return new \WP_REST_Response( [ 'message' => __( 'At least one payment type must remain.', 'eleva-crm-for-photographers' ) ], 400 );
		}
		$found    = false;
		$filtered = [];
		foreach ( $types as $t ) {
			if ( (int) $t['id'] === $id ) {
				$found = true;
			} else {
				$filtered[] = $t;
			}
		}
		if ( ! $found ) {
			return new \WP_REST_Response( [ 'message' => __( 'Payment type not found.', 'eleva-crm-for-photographers' ) ], 404 );
		}
		self::save_payment_types_option( $filtered );
		return new \WP_REST_Response( [ 'deleted' => true ], 200 );
	}

	// ---------------------------------------------------------------------------
	// Backup endpoints: manual encrypted archive, no destination.
	// ---------------------------------------------------------------------------

	/**
	 * GET /backup/status
	 * Returns: { vault_setup, sodium_available, zip_available, keys_ready, ready,
	 *            unavailable_reason, last_backup: {filename,size,created_at}|null,
	 *            drift_count }
	 */
	public static function backup_status( \WP_REST_Request $_req ): \WP_REST_Response {
		$vault_setup      = Fotonic_Vault::is_setup();
		$sodium_available = Fotonic_Backup_Keys::is_supported();
		$zip_available    = class_exists( 'ZipArchive' );
		$keys_ready       = Fotonic_Backup_Keys::is_ready();

		$backups     = self::local_backups();
		$last_backup = null;
		if ( ! empty( $backups ) ) {
			$last_backup = [
				'filename'   => basename( $backups[0]['path'] ),
				'size'       => (int) filesize( $backups[0]['path'] ),
				'created_at' => gmdate( 'c', $backups[0]['mtime'] ),
			];
		}

		// With Eleva CRM Pro switched off its records stay in the database, but they are not in the registry: a backup made now
		// leaves them out. The card says so (the undeclared Pro fields would otherwise look like a missing-fields problem).
		$pro_left_out = 0;
		if ( ! defined( 'FOTO_PRO_VERSION' ) ) {
			global $wpdb;
			$pro_types    = array( 'ftnc_collaborator', 'ftnc_product', 'ftnc_supplier', 'ftnc_expense', 'ftnc_task', 'ftnc_quote' );
			$placeholders = implode( ',', array_fill( 0, count( $pro_types ), '%s' ) );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- a count of the plugin's own records; the placeholders are built from a fixed list.
			$pro_left_out = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type IN ($placeholders) AND post_status NOT IN ('auto-draft','trash')", $pro_types ) );
		}

		return new \WP_REST_Response( [
			'vault_setup'        => $vault_setup,
			'pro_data_left_out'  => $pro_left_out,
			'sodium_available'   => $sodium_available,
			'zip_available'      => $zip_available,
			'keys_ready'         => $keys_ready,
			'ready'              => $vault_setup && $sodium_available && $zip_available && $keys_ready,
			'unavailable_reason' => Fotonic_Backup_Keys::unavailable_reason(),
			'last_backup'        => $last_backup,
			'drift_count'        => count( Fotonic_Backup_Registry::audit() ),
		], 200 );
	}

	/**
	 * POST /backup/create
	 * Builds an encrypted archive and returns a short-lived, single-use download
	 * token. The token keeps the filesystem path out of the URL; it is not the
	 * authorization (admin_permission still gates this route). Rate limited to 3
	 * per 15 minutes per user: this walks the whole database and every attached
	 * file, so it must not be callable in a tight loop.
	 * Returns: { token, filename, size, manifest }
	 */
	public static function backup_create( \WP_REST_Request $_req ): \WP_REST_Response {
		$rate_key = 'fotonic_backup_rate_' . get_current_user_id();
		$attempts = (int) get_transient( $rate_key );
		if ( $attempts >= 3 ) {
			return new \WP_REST_Response(
				array( 'code' => 'rate_limited', 'message' => __( 'Too many backups created recently. Try again in 15 minutes.', 'eleva-crm-for-photographers' ) ),
				429
			);
		}
		set_transient( $rate_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );

		$result = Fotonic_Backup_Archive::create();

		if ( is_wp_error( $result ) ) {
			// Environment/capability failures (missing extensions, a half-broken
			// server) are 500s; a not-yet-ready vault or a build already in
			// flight are states the user can act on, so they get 4xx.
			$status_map = [
				'ftnc_backup_keys_not_ready'  => 400,
				'ftnc_backup_no_sodium'       => 400,
				'ftnc_backup_no_zip'          => 500,
				'ftnc_backup_no_openssl'      => 500,
				'ftnc_backup_already_running' => 409,
			];
			$status = $status_map[ $result->get_error_code() ] ?? 500;

			return new \WP_REST_Response(
				[ 'code' => $result->get_error_code(), 'message' => $result->get_error_message() ],
				$status
			);
		}

		self::enforce_local_retention();

		$token = bin2hex( random_bytes( 16 ) );
		set_transient( 'fotonic_backup_token_' . $token, $result['path'], 15 * MINUTE_IN_SECONDS );

		self::audit_log( 'backup_created', [ 'filename' => basename( $result['path'] ), 'size' => $result['size'] ] );

		return new \WP_REST_Response( [
			'token'    => $token,
			'filename' => basename( $result['path'] ),
			'size'     => $result['size'],
			'manifest' => $result['manifest'],
		], 200 );
	}

	/**
	 * GET /backup/download/{token}
	 * Streams the archive the token points to. The token is single-use: it is
	 * deleted as soon as it resolves, before the file is streamed, so a repeat
	 * request (replay, browser retry, etc.) always fails clean rather than
	 * re-serving the same bytes.
	 *
	 * Returns WP_REST_Response for error cases. For the success path, outputs
	 * headers and calls readfile() + exit(), the same recognised exception to
	 * the "return WP_REST_Response" convention as vault_download().
	 *
	 * @return \WP_REST_Response On error only; success path terminates via exit().
	 */
	public static function backup_download( \WP_REST_Request $req ): \WP_REST_Response {
		$token         = (string) $req->get_param( 'token' );
		$transient_key = 'fotonic_backup_token_' . $token;
		$path          = get_transient( $transient_key );

		if ( empty( $path ) || ! is_string( $path ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'invalid_token', 'message' => __( 'This download link has expired or was already used. Create a new backup to download it.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		// Single-use: invalidate the token now, before any output. A failure
		// below (missing file, path check) must not leave it reusable either.
		delete_transient( $transient_key );

		if ( ! file_exists( $path ) ) {
			return new \WP_REST_Response(
				[ 'code' => 'file_missing', 'message' => __( 'The archive file is no longer on disk.', 'eleva-crm-for-photographers' ) ],
				404
			);
		}

		// Verify the resolved path is inside the backups directory (path traversal guard).
		$real_file    = realpath( $path );
		$real_basedir = realpath( Fotonic_Backup_Archive::backup_dir() );
		if ( ! $real_file || ! $real_basedir || strpos( $real_file, rtrim( $real_basedir, '/' ) . '/' ) !== 0 ) {
			return new \WP_REST_Response(
				[ 'code' => 'forbidden', 'message' => __( 'Access denied.', 'eleva-crm-for-photographers' ) ],
				403
			);
		}

		// Strip any CRLF that could cause header injection.
		$filename = sanitize_file_name( basename( $real_file ) );
		$filename = str_replace( [ "\r", "\n" ], '', $filename );

		// Disable output buffering to stream efficiently.
		if ( ob_get_level() ) {
			ob_end_clean();
		}

		nocache_headers();
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filename sanitized above.
		header( 'Content-Type: application/zip' );
		header( 'Content-Disposition: attachment; filename="' . esc_attr( $filename ) . '"' );
		header( 'Content-Length: ' . (int) filesize( $real_file ) );
		header( 'X-Content-Type-Options: nosniff' );

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		readfile( $real_file );
		exit; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Binary stream requires exit to prevent WP HTML appended after file content.
	}

	// ---------------------------------------------------------------------------
	// Backup helpers
	// ---------------------------------------------------------------------------

	/**
	 * Locally-created archives in uploads/fotonic/backups/, newest first.
	 *
	 * @return array<int, array{path: string, mtime: int}>
	 */
	private static function local_backups(): array {
		$dir   = Fotonic_Backup_Archive::backup_dir();
		$files = glob( $dir . '/eleva-backup-*.zip' );
		if ( ! is_array( $files ) ) {
			return [];
		}

		$rows = [];
		foreach ( $files as $path ) {
			// PHP's filemtime() always truncates to whole seconds, even though the
			// filesystem itself (APFS, ext4, ...) stores sub-second precision. This
			// is a long-standing PHP limitation, not an OS one. Two archives built back
			// to back (e.g. a rapid burst of manual creates before the rate limiter
			// engages) can land in the same second, making mtime alone ambiguous
			// about which is actually newer. The inode number is monotonically
			// assigned for files created in sequence on the same volume, so it
			// breaks the tie reliably without needing sub-second filesystem access.
			$rows[] = [ 'path' => $path, 'mtime' => (int) filemtime( $path ), 'inode' => (int) fileinode( $path ) ];
		}

		usort( $rows, function ( $a, $b ) {
			if ( $a['mtime'] !== $b['mtime'] ) {
				return $b['mtime'] - $a['mtime'];
			}
			return $b['inode'] - $a['inode'];
		} );

		return $rows;
	}

	/**
	 * Keep only the 2 most recent locally-created archives; delete the rest.
	 * Manual downloads must not be able to fill the disk. Pro's Drive retention
	 * is separate and never touches these local files.
	 *
	 * @return void
	 */
	private static function enforce_local_retention(): void {
		$backups = self::local_backups();
		if ( count( $backups ) <= 2 ) {
			return;
		}

		foreach ( array_slice( $backups, 2 ) as $old ) {
			// phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- best-effort retention cleanup.
			@unlink( $old['path'] );
		}
	}

	/**
	 * Write a vault audit log entry to the WordPress error log.
	 * Uses error_log so no extra DB tables are needed; visible in WP_DEBUG_LOG.
	 *
	 * @param string $event  Short event name: vault_unlock_ok, vault_unlock_fail, vault_lock, vault_password_changed.
	 * @param array  $extra  Optional extra context key→value pairs.
	 */
	private static function audit_log( string $event, array $extra = [] ): void {
		$user_id = get_current_user_id();
		$ip      = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? 'unknown' ) );
		$context = array_merge( [ 'user_id' => $user_id, 'ip' => $ip ], $extra );
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		error_log( '[Eleva CRM Vault] ' . $event . ' ' . wp_json_encode( $context ) );
	}

	public static function looks_encrypted( string $value ): bool {
		// Prefixed formats are unambiguously encrypted.
		if ( strncmp( $value, 'v1d:', 4 ) === 0 || strncmp( $value, 'v2:', 3 ) === 0 ) {
			return true;
		}
		if ( strlen( $value ) < 24 ) {
			return false;
		}
		// Must be valid base64.
		if ( base64_encode( base64_decode( $value, true ) ) !== $value ) {
			return false;
		}
		$decoded = base64_decode( $value, true );
		// Decoded length: 16+ bytes covers legacy v1 fields (16-byte IV + ciphertext).
		return ( false !== $decoded && strlen( $decoded ) >= 16 );
	}
}
