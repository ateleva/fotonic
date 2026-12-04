<?php
/**
 * Refuses with a 422 a REST write of the plugin that carries a number, text, date or time that cannot be saved as
 * written. It runs after the permission check and before the handler: handlers and sanitizers do not change.
 *
 * @package Fotonic
 */

defined( 'ABSPATH' ) || exit;

class Fotonic_Input_Guard {

	const TEXT_MAX = 200;

	public static function init(): void {
		add_filter( 'rest_dispatch_request', [ __CLASS__, 'check' ], 10, 4 );
	}

	/**
	 * @param mixed           $result  Result already given by another filter, or null.
	 * @param WP_REST_Request $request Request.
	 * @return mixed The result unchanged (the handler runs), or the error.
	 */
	public static function check( $result, $request, $route = '', $handler = [] ) {
		if ( null !== $result ) {
			return $result;
		}
		$rules = self::rules_for( (string) $request->get_route(), (string) $request->get_method() );
		if ( null === $rules ) {
			return $result;
		}
		// get_params() merges query, form and JSON: a value in the query string must not get around the check.
		$error = Fotonic_Input_Check::run( (array) $request->get_params(), $rules );
		if ( null === $error ) {
			return $result;
		}
		return new WP_Error(
			'ftnc_invalid_input',
			self::message( self::resource_of( (string) $request->get_route() ), $error ),
			[ 'status' => 422, 'field' => $error['path'] ]
		);
	}

	/**
	 * Rules of a write, or null when the route or the method are not covered.
	 *
	 * @param string $route  Real path of the request, as WP_REST_Request::get_route() gives it.
	 * @param string $method HTTP method.
	 */
	public static function rules_for( string $route, string $method ): ?array {
		// Case and the trailing slash as WordPress itself matches routes.
		if ( ! preg_match( '#^/fotonic/v1/([a-z-]+)(/\d+)?/?$#i', $route, $m ) ) {
			return null;
		}
		$writes = empty( $m[2] ) ? [ 'POST' ] : [ 'POST', 'PUT', 'PATCH' ];
		if ( ! in_array( $method, $writes, true ) ) {
			return null;
		}
		$all = self::rules();
		return $all[ strtolower( $m[1] ) ] ?? null;
	}

	private static function rules(): array {
		$text    = [ 'max' => self::TEXT_MAX ];
		$amount  = [ 'min' => 0, 'max' => 999999.99, 'decimals' => 2 ];
		$percent = [ 'min' => 0, 'max' => 100, 'decimals' => 2 ];
		$count   = [ 'min' => 0, 'max' => 999999, 'decimals' => 0 ];
		return [
			'customers'        => [
				[ 'title', 'text', $text ],
				[ 'people.*.first_name', 'text', $text ],
				[ 'people.*.last_name', 'text', $text ],
			],
			'services'         => [
				[ 'title', 'text', $text ],
				[ 'base_price', 'number', $amount ],
			],
			'works'            => [
				[ 'title', 'text', $text ],
				[ 'event_date', 'date' ],
				[ 'event_time_from', 'time' ],
				[ 'event_time_to', 'time' ],
				[ 'event_addresses.*.label', 'text', $text ],
				[ 'files.*.label', 'text', $text ],
				[ 'services.*.price_override', 'number', $amount ],
				[ 'installments.*.title', 'text', $text ],
				[ 'installments.*.base', 'number', $amount ],
				[ 'installments.*.date', 'date' ],
				[ 'shots_taken', 'number', $count ],
				[ 'shots_delivered', 'number', $count ],
				[ 'video_gb', 'number', $amount ],
				[ 'video_minutes', 'number', $count ],
			],
			'payment-types'    => [
				[ 'label', 'text', $text ],
				[ 'surcharge_pct', 'number', $percent ],
			],
			'backup-locations' => [ [ 'title', 'text', $text ] ],
			'memory-cards'     => [ [ 'title', 'text', $text ] ],
		];
	}

	private static function resource_of( string $route ): string {
		return strtolower( explode( '/', trim( $route, '/' ) )[2] ?? '' );
	}

	/** The name the person sees next to the field. */
	private static function label( string $resource, string $path ): string {
		$path   = preg_replace( '/\.\d+\./', '.*.', $path );
		$labels = [
			'title'                     => __( 'Title', 'eleva-crm-for-photographers' ),
			'people.*.first_name'       => __( 'First Name', 'eleva-crm-for-photographers' ),
			'people.*.last_name'        => __( 'Last Name', 'eleva-crm-for-photographers' ),
			'base_price'                => __( 'Base Price (€)', 'eleva-crm-for-photographers' ),
			'event_date'                => __( 'Event Date', 'eleva-crm-for-photographers' ),
			'event_time_from'           => __( 'Event Time From', 'eleva-crm-for-photographers' ),
			'event_time_to'             => __( 'Event Time To', 'eleva-crm-for-photographers' ),
			'event_addresses.*.label'   => __( 'Label', 'eleva-crm-for-photographers' ),
			'files.*.label'             => __( 'Label', 'eleva-crm-for-photographers' ),
			'services.*.price_override' => __( 'Price (€)', 'eleva-crm-for-photographers' ),
			'installments.*.title'      => __( 'Title', 'eleva-crm-for-photographers' ),
			'installments.*.base'       => __( 'Share of services (€)', 'eleva-crm-for-photographers' ),
			'installments.*.date'       => __( 'Date', 'eleva-crm-for-photographers' ),
			'shots_taken'               => __( 'Shots taken', 'eleva-crm-for-photographers' ),
			'shots_delivered'           => __( 'Photos delivered', 'eleva-crm-for-photographers' ),
			'video_gb'                  => __( 'Video recorded (GB)', 'eleva-crm-for-photographers' ),
			'video_minutes'             => __( 'Video recorded (minutes)', 'eleva-crm-for-photographers' ),
			'label'                     => __( 'Name', 'eleva-crm-for-photographers' ),
			'surcharge_pct'             => __( 'Percentage', 'eleva-crm-for-photographers' ),
		];
		if ( 'title' === $path && 'backup-locations' === $resource ) {
			return __( 'Name', 'eleva-crm-for-photographers' );
		}
		if ( 'title' === $path && 'memory-cards' === $resource ) {
			return __( 'Card Name', 'eleva-crm-for-photographers' );
		}
		return $labels[ $path ] ?? $path;
	}

	private static function number( $value ): string {
		return number_format_i18n( $value, floor( $value ) == $value ? 0 : 2 ); // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual -- int and float.
	}

	private static function message( string $resource, array $error ): string {
		$label = self::label( $resource, $error['path'] );
		$opts  = $error['opts'];
		switch ( $error['reason'] ) {
			case 'below':
			case 'above':
				/* translators: 1: field name, 2: smallest number, 3: largest number */
				return sprintf( __( '%1$s: enter a number from %2$s to %3$s.', 'eleva-crm-for-photographers' ), $label, self::number( $opts['min'] ), self::number( $opts['max'] ) );
			case 'unreadable':
				/* translators: %s: field name */
				return sprintf( __( '%s: this is not a number.', 'eleva-crm-for-photographers' ), $label );
			case 'decimals':
				if ( 0 === $opts['decimals'] ) {
					/* translators: %s: field name */
					return sprintf( __( '%s: enter a whole number.', 'eleva-crm-for-photographers' ), $label );
				}
				/* translators: 1: field name, 2: number of decimals */
				return sprintf( __( '%1$s: use at most %2$s decimals.', 'eleva-crm-for-photographers' ), $label, (string) $opts['decimals'] );
			case 'required':
				/* translators: %s: field name */
				return sprintf( __( '%s: fill in this field.', 'eleva-crm-for-photographers' ), $label );
			case 'long':
				/* translators: 1: field name, 2: number of characters */
				return sprintf( __( '%1$s: use at most %2$s characters.', 'eleva-crm-for-photographers' ), $label, (string) $opts['max'] );
			case 'date':
				/* translators: %s: field name */
				return sprintf( __( '%s: this date does not exist.', 'eleva-crm-for-photographers' ), $label );
			default:
				/* translators: %s: field name */
				return sprintf( __( '%s: enter a time from 00:00 to 23:59.', 'eleva-crm-for-photographers' ), $label );
		}
	}
}
