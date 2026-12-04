<?php
// Unit test for the server check of numbers, texts, dates and times in REST writes. No WordPress, no database.
require __DIR__ . '/../lib/assert.php';
define( 'ABSPATH', dirname( __DIR__, 5 ) . '/' );

// The few WordPress pieces the guard uses.
function __( $text, $domain = null ) { return $text; }
function number_format_i18n( $number, $decimals = 0 ) { return number_format( $number, $decimals, ',', '.' ); }
function add_filter( ...$args ) { $GLOBALS['filters'][] = $args; }
class WP_Error {
	public $code, $message, $data;
	public function __construct( $code, $message, $data = [] ) { $this->code = $code; $this->message = $message; $this->data = $data; }
}
class Fake_Request {
	private $route, $method, $params;
	public function __construct( $route, $method, $params ) { $this->route = $route; $this->method = $method; $this->params = $params; }
	public function get_route() { return $this->route; }
	public function get_method() { return $this->method; }
	public function get_params() { return $this->params; }
}

require __DIR__ . '/../../includes/class-input-check.php';
require __DIR__ . '/../../includes/class-input-guard.php';

function rules( $route, $method = 'POST' ) { return Fotonic_Input_Guard::rules_for( '/fotonic/v1/' . $route, $method ); }
function reason( $body, $route ) {
	$error = Fotonic_Input_Check::run( $body, rules( $route ) );
	return $error ? $error['path'] . ' ' . $error['reason'] : null;
}

echo "routes\n";
$paths = static function ( $list ) { return array_column( (array) $list, 0 ); };
$table = [
	'customers'        => [ 'title', 'people.*.first_name', 'people.*.last_name' ],
	'services'         => [ 'title', 'base_price' ],
	'works'            => [ 'title', 'event_date', 'installments.*.date', 'event_time_from', 'event_time_to', 'services.*.price_override', 'installments.*.base', 'installments.*.title', 'event_addresses.*.label', 'files.*.label', 'shots_taken', 'shots_delivered', 'video_minutes', 'video_gb' ],
	'payment-types'    => [ 'label', 'surcharge_pct' ],
	'backup-locations' => [ 'title' ],
	'memory-cards'     => [ 'title' ],
];
foreach ( $table as $name => $expected ) {
	foreach ( [ [ $name, 'POST' ], [ "$name/12", 'PUT' ], [ "$name/12", 'POST' ], [ "$name/12", 'PATCH' ] ] as $case ) {
		$got = $paths( rules( $case[0], $case[1] ) );
		sort( $got );
		$want = $expected;
		sort( $want );
		t_equals( $want, $got, "{$case[1]} {$case[0]}" );
	}
	t_equals( null, rules( $name, 'GET' ), "GET $name is not covered" );
	t_equals( null, rules( "$name/12", 'DELETE' ), "DELETE $name/12 is not covered" );
}
t_true( null !== rules( 'Works/12/', 'PUT' ), 'routes match as WordPress matches them: any case, trailing slash' );
t_equals( null, rules( 'works/12/can-delete' ), 'other routes are not covered' );
t_equals( null, Fotonic_Input_Guard::rules_for( '/wp/v2/works', 'POST' ), 'other namespaces are not covered' );

echo "numbers\n";
foreach ( [ 'INF' => INF, '1e309' => json_decode( '1e309' ), '1e308' => 1e308, '-5' => -5, 'string 0.125' => '0.125', 'float 0.125' => 0.125, 'string 1.234,56' => '1.234,56', 'string 1e5' => '1e5', '1000000' => 1000000, 'true' => true, 'array' => [ 1 ] ] as $label => $value ) {
	t_true( null !== reason( [ 'base_price' => $value ], 'services' ), "refused: $label" );
}
foreach ( [ '999999.99' => 999999.99, 'string 999999.99' => '999999.99', '19.99' => 19.99, '0' => 0, 'empty' => '', 'null' => null ] as $label => $value ) {
	t_equals( null, reason( [ 'base_price' => $value ], 'services' ), "accepted: $label" );
}
t_equals( null, reason( [], 'services' ), 'accepted: key missing' );
t_equals( 'base_price decimals', reason( [ 'base_price' => 0.125 ], 'services' ), 'reason: decimals' );
t_equals( 'base_price above', reason( [ 'base_price' => 1000000 ], 'services' ), 'reason: above' );
t_equals( 'base_price below', reason( [ 'base_price' => -5 ], 'services' ), 'reason: below' );
t_equals( 'base_price unreadable', reason( [ 'base_price' => INF ], 'services' ), 'reason: not finite' );
t_equals( 'shots_taken decimals', reason( [ 'shots_taken' => 1.5 ], 'works' ), 'whole numbers' );
t_equals( 'surcharge_pct above', reason( [ 'surcharge_pct' => 100.01 ], 'payment-types' ), 'percentage' );
t_equals( 'required', Fotonic_Input_Check::run( [ 'n' => '' ], [ [ 'n', 'number', [ 'min' => 0, 'max' => 1, 'decimals' => 0, 'required' => true ] ] ] )['reason'], 'required and empty' );

echo "dates, times, texts\n";
t_equals( 'event_date date', reason( [ 'event_date' => '2026-02-31' ], 'works' ), '31 February' );
t_equals( null, reason( [ 'event_date' => '2028-02-29' ], 'works' ), 'leap day' );
t_equals( null, reason( [ 'event_date' => '' ], 'works' ), 'no date' );
t_equals( 'event_time_from time', reason( [ 'event_time_from' => '99:99' ], 'works' ), '99:99' );
t_equals( null, reason( [ 'event_time_from' => '23:59', 'event_time_to' => '' ], 'works' ), '23:59' );
t_equals( 'title long', reason( [ 'title' => str_repeat( 'a', 201 ) ], 'works' ), '201 characters' );
t_equals( null, reason( [ 'title' => str_repeat( "\u{1F4F7}", 200 ) ], 'works' ), '200 emoji' );
t_equals( null, reason( [ 'title' => 'v2:' . str_repeat( 'a', 300 ) ], 'works' ), 'v2 ciphertext ignored' );
t_equals( null, reason( [ 'title' => 'v1:' . str_repeat( 'a', 300 ) ], 'works' ), 'v1 ciphertext ignored' );

echo "rows\n";
t_equals( 'installments.1.base above', reason( [ 'installments' => [ [ 'base' => 1 ], [ 'base' => 2000000 ] ] ], 'works' ), 'second row' );
t_equals( 'files.1.label long', reason( [ 'files' => [ 123, [ 'label' => str_repeat( 'a', 201 ) ] ] ], 'works' ), 'bare ids skipped' );
t_equals( null, reason( [ 'files' => 'x', 'services' => null ], 'works' ), 'not a list: nothing to check' );
$when = [ [ 'rows.*.v', 'number', [ 'min' => 0, 'max' => 100, 'decimals' => 2, 'when' => [ 'kind', 'pct' ] ] ], [ 'rows.*.v', 'number', [ 'min' => 0, 'max' => 1000, 'decimals' => 2, 'unless' => [ 'kind', 'pct' ] ] ] ];
t_equals( 'rows.0.v', Fotonic_Input_Check::run( [ 'rows' => [ [ 'kind' => 'pct', 'v' => 101 ] ] ], $when )['path'], 'when: sibling matches' );
t_equals( null, Fotonic_Input_Check::run( [ 'rows' => [ [ 'kind' => 'fixed', 'v' => 101 ] ] ], $when ), 'unless: other sibling' );

echo "guard\n";
$ask = static function ( $route, $params, $result = null ) { return Fotonic_Input_Guard::check( $result, new Fake_Request( $route, 'POST', $params ), $route, [] ); };
t_equals( null, $ask( '/fotonic/v1/services', [ 'base_price' => 10 ] ), 'valid: the handler runs' );
t_equals( 'earlier', $ask( '/fotonic/v1/services', [ 'base_price' => -1 ], 'earlier' ), 'a result already there is kept' );
$error = $ask( '/fotonic/v1/services', [ 'base_price' => 1000000 ] );
t_equals( [ 'ftnc_invalid_input', [ 'status' => 422, 'field' => 'base_price' ] ], [ $error->code, $error->data ], '422 with the field' );
t_equals( 'Base Price (€): enter a number from 0 to 999.999,99.', $error->message, 'message' );
$messages = [
	[ 'services', [ 'base_price' => 'abc' ], 'Base Price (€): this is not a number.' ],
	[ 'services', [ 'base_price' => 0.125 ], 'Base Price (€): use at most 2 decimals.' ],
	[ 'works', [ 'shots_taken' => 1.5 ], 'Shots taken: enter a whole number.' ],
	[ 'works', [ 'installments' => [ [ 'title' => str_repeat( 'a', 201 ) ] ] ], 'Title: use at most 200 characters.' ],
	[ 'works', [ 'event_date' => '2026-02-31' ], 'Event Date: this date does not exist.' ],
	[ 'works', [ 'event_time_to' => '24:00' ], 'Event Time To: enter a time from 00:00 to 23:59.' ],
];
foreach ( $messages as $m ) {
	t_equals( $m[2], $ask( '/fotonic/v1/' . $m[0], $m[1] )->message, $m[2] );
}
Fotonic_Input_Guard::init();
t_equals( [ 'rest_dispatch_request', [ 'Fotonic_Input_Guard', 'check' ], 10, 4 ], $GLOBALS['filters'][0], 'filter' );

t_done();
