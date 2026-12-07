<?php
// Unit test for the permission gate of every REST route of the plugin: with no filter each check behaves as
// before; with ftnc_rest_authenticate an add-on can accept or refuse a request. No WordPress, no database.
require __DIR__ . '/../lib/assert.php';

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['t_cap']      = true;
$GLOBALS['t_nonce']    = 'good';
$GLOBALS['t_filters']  = array();
$GLOBALS['t_routes']   = array();
$GLOBALS['t_sites']    = array();
$GLOBALS['t_setup']    = true;
$GLOBALS['t_unlocked'] = true;
$GLOBALS['t_asked']    = 0;
$GLOBALS['t_verbs']    = array();

function current_user_can( $c ) { return 'manage_options' === $c && $GLOBALS['t_cap']; }
function wp_verify_nonce( $n, $a ) { return 'wp_rest' === $a && $n === $GLOBALS['t_nonce']; }
function sanitize_text_field( $v ) { return $v; }
function wp_unslash( $v ) { return $v; }
function __( $t, $d = null ) { return $t; }
function apply_filters( $tag, $value, ...$args ) {
	return isset( $GLOBALS['t_filters'][ $tag ] ) ? call_user_func_array( $GLOBALS['t_filters'][ $tag ], array_merge( array( $value ), $args ) ) : $value;
}
function register_rest_route( $ns, $route, $args ) {
	$from = debug_backtrace( DEBUG_BACKTRACE_IGNORE_ARGS, 1 )[0];
	$GLOBALS['t_sites'][ basename( $from['file'] ) ][ $from['line'] ] = true;
	$list = isset( $args['permission_callback'] ) || isset( $args['methods'] ) ? array( $args ) : $args;
	foreach ( $list as $k => $endpoint ) {
		if ( is_int( $k ) ) {
			$GLOBALS['t_routes'][] = array( $ns . $route, $endpoint['permission_callback'] ?? null );
			foreach ( explode( ',', (string) ( $endpoint['methods'] ?? 'GET' ) ) as $verb ) {
				$GLOBALS['t_verbs'][] = array( trim( $verb ), '/' . $ns . $route, $endpoint['permission_callback'] ?? null );
			}
		}
	}
}

class WP_Error {
	public $code, $data;
	public function __construct( $code = '', $message = '', $data = array() ) { $this->code = $code; $this->data = $data; }
}
class WP_REST_Response {
	public $data, $status;
	public function __construct( $data = null, $status = 200 ) { $this->data = $data; $this->status = $status; }
}
class WP_REST_Server { const READABLE = 'GET'; const CREATABLE = 'POST'; const EDITABLE = 'POST, PUT, PATCH'; const DELETABLE = 'DELETE'; const ALLMETHODS = 'GET, POST, PUT, PATCH, DELETE'; }
class WP_REST_Request {
	private $h, $p, $m, $r;
	public function __construct( $headers = array(), $params = array(), $method = 'GET', $route = '/fotonic/v1/works' ) { $this->h = $headers; $this->p = $params; $this->m = $method; $this->r = $route; }
	public function get_method() { return $this->m; }
	public function get_route() { return $this->r; }
	public function get_header( $k ) { return $this->h[ $k ] ?? null; }
	public function get_param( $k ) { return $this->p[ $k ] ?? null; }
}
class Fotonic_Vault {
	public static function is_unlocked(): bool { $GLOBALS['t_asked']++; return $GLOBALS['t_unlocked']; }
	public static function touch( int $idle ): bool { return $GLOBALS['t_unlocked']; }
	public static function is_setup(): bool { return $GLOBALS['t_setup']; }
}

$root = __DIR__ . '/../../';
preg_match_all( "/add_action\(\s*'rest_api_init',\s*\[\s*'(\w+)',\s*'register_routes'/", (string) file_get_contents( $root . 'fotonic.php' ), $m );
$classes = $m[1];
t_true( count( $classes ) >= 7, 'the REST classes are read from the plugin file' );

if ( file_exists( $root . 'includes/class-rest-access.php' ) ) {
	require $root . 'includes/class-rest-access.php';
}
foreach ( $classes as $class ) {
	require_once $root . 'includes/class-' . strtolower( str_replace( '_', '-', preg_replace( '/^Fotonic_/', '', $class ) ) ) . '.php';
}
foreach ( $classes as $class ) {
	$class::register_routes();
}

t_true( count( $GLOBALS['t_routes'] ) > 60, 'the routes were captured (' . count( $GLOBALS['t_routes'] ) . ')' );

// Every route written in the plugin was registered above: one added outside these classes is noticed.
$written = array();
$ran     = array();
foreach ( array_merge( glob( $root . 'includes/*.php' ), array( $root . 'fotonic.php' ) ) as $file ) {
	$n = preg_match_all( '/\bregister_rest_route\s*\(/', (string) file_get_contents( $file ) );
	if ( $n ) {
		$written[ basename( $file ) ] = $n;
		$ran[ basename( $file ) ]     = count( $GLOBALS['t_sites'][ basename( $file ) ] ?? array() );
	}
}
t_equals( $written, $ran, 'every register_rest_route() call of the plugin ran' );

$gated = array(
	'Fotonic_REST_API::admin_permission',
	'Fotonic_REST_API::data_permission',
	'Fotonic_REST_API::vault_download_permission',
	'Fotonic_Backup_Loc_REST_API::admin_permission',
	'Fotonic_Memory_Card_REST_API::admin_permission',
	'Fotonic_Restore_REST_API::admin_permission',
	'Fotonic_Trash_REST_API::admin_permission',
);
$ungated = array();
foreach ( $GLOBALS['t_routes'] as list( $path, $cb ) ) {
	if ( ! is_array( $cb ) || ! in_array( implode( '::', $cb ), $gated, true ) ) {
		$ungated[] = $path;
	}
}
t_equals( array(), $ungated, 'every route uses a gated permission check' );

/** Run every route's permission check and return the paths whose result does not satisfy $ok. */
$failing = function ( callable $ok ): array {
	$out = array();
	foreach ( $GLOBALS['t_routes'] as list( $path, $cb ) ) {
		$result = call_user_func( $cb, new WP_REST_Request( array( 'x_wp_nonce' => 'good' ) ) );
		if ( ! $ok( $result, $cb ) ) {
			$out[] = $path;
		}
	}
	return array_values( array_unique( $out ) );
};
$filter = function ( $value ) { $GLOBALS['t_filters']['ftnc_rest_authenticate'] = function () use ( $value ) { return $value; }; };

$_SERVER['HTTP_X_WP_NONCE'] = 'good';

// 1. A filter that refuses wins over a valid capability and nonce, whatever it returns that is not true or null.
foreach ( array( 'false' => false, '1' => 1, "'yes'" => 'yes', 'array' => array(), 'WP_Error' => new WP_Error( 'no' ) ) as $name => $value ) {
	$filter( $value );
	t_equals( array(), $failing( function ( $r ) { return false === $r; } ), "filter returns {$name}: every route refuses" );
}

// 2. Filter true: authenticated by the add-on, no nonce needed, capability still required.
$_SERVER['HTTP_X_WP_NONCE'] = '';
$GLOBALS['t_nonce']         = 'none-is-valid';
$filter( true );
t_equals( array(), $failing( function ( $r ) { return true === $r; } ), 'filter true with the capability: every route allows' );
$GLOBALS['t_cap'] = false;
t_equals( array(), $failing( function ( $r ) { return false === $r; } ), 'filter true without the capability: every route refuses' );
$GLOBALS['t_cap'] = true;

// The capability is read after the filter: an add-on can set the current user inside it.
$GLOBALS['t_filters']['ftnc_rest_authenticate'] = function () { $GLOBALS['t_cap'] = true; return true; };
$late = array();
foreach ( $GLOBALS['t_routes'] as list( $path, $cb ) ) {
	$GLOBALS['t_cap'] = false;
	if ( true !== call_user_func( $cb, new WP_REST_Request() ) ) {
		$late[] = $path;
	}
}
t_equals( array(), $late, 'filter that grants the capability while authenticating: every route allows' );
$GLOBALS['t_cap'] = true;
$filter( true );

// 3. Authenticated by an add-on, every request also needs the Vault unlocked, except status, unlock, lock and touch.
$exempt = array(
	'GET /fotonic/v1/vault/status',
	'POST /fotonic/v1/vault/unlock',
	'POST /fotonic/v1/vault/lock',
	'POST /fotonic/v1/vault/touch',
	'GET /fotonic/v1/vault/fingerprint',
	'GET /fotonic/v1/vault/fingerprint/challenge',
	'POST /fotonic/v1/vault/fingerprint/unlock',
);
/** Method and path of every registered endpoint whose permission check allows it. */
$allowed = function (): array {
	$out = array();
	foreach ( $GLOBALS['t_verbs'] as list( $verb, $path, $cb ) ) {
		if ( true === call_user_func( $cb, new WP_REST_Request( array(), array(), $verb, $path ) ) ) {
			$out[] = "{$verb} {$path}";
		}
	}
	sort( $out );
	return $out;
};
$sorted = $exempt;
sort( $sorted );
$every = array();
foreach ( $GLOBALS['t_verbs'] as list( $verb, $path ) ) {
	$every[] = "{$verb} {$path}";
}
sort( $every );
t_equals( array(), array_values( array_diff( $exempt, $every ) ), 'the seven pairs open on a locked Vault are registered routes' );
$GLOBALS['t_unlocked'] = false;
t_equals( $sorted, $allowed(), 'filter true, Vault locked: only the seven pairs are allowed' );
foreach ( array( 'DELETE /fotonic/v1/vault/lock', 'POST /fotonic/v1/vault/status', 'POST /fotonic/v1/vault/reset' ) as $pair ) {
	list( $verb, $path ) = explode( ' ', $pair );
	t_equals( false, Fotonic_REST_API::admin_permission( new WP_REST_Request( array(), array(), $verb, $path ) ), "filter true, Vault locked: {$pair} refused" );
}
// The report of activity reaches its route, which answers 423: it opens nothing (touch() itself: test-vault-epoch.php).
$touched = Fotonic_REST_API::vault_touch( new WP_REST_Request( array(), array( 'idle' => 0 ), 'POST', '/fotonic/v1/vault/touch' ) );
t_equals( 423, $touched->status, 'filter true, Vault locked: touch answers 423' );
t_equals( false, Fotonic_REST_API::admin_permission(), 'filter true, Vault locked, no request: refused' );
t_equals( false, Fotonic_REST_API::vault_download_permission( new WP_REST_Request() ), 'filter true, Vault locked: the download is refused' );
$GLOBALS['t_setup'] = false;
t_equals( false, Fotonic_REST_API::vault_download_permission( new WP_REST_Request() ), 'filter true, no Vault: refused' );
t_equals( false, Fotonic_REST_API::admin_permission( new WP_REST_Request() ), '... on the main check too' );
$GLOBALS['t_setup']    = true;
$GLOBALS['t_unlocked'] = true;
t_equals( $every, $allowed(), 'filter true, Vault unlocked: every endpoint is allowed' );

// A filter that leaves or refuses the request never reads the Vault in the gate.
$GLOBALS['t_asked'] = 0;
foreach ( array( null, false, 'yes' ) as $value ) {
	$filter( $value );
	Fotonic_Rest_Access::decide( new WP_REST_Request() );
}
t_equals( 0, $GLOBALS['t_asked'], 'filter null or refusing: the Vault is not asked' );
$filter( true );

// 4. The filter receives the request, also through data_permission().
$seen = array();
$GLOBALS['t_filters']['ftnc_rest_authenticate'] = function ( $value, $request ) use ( &$seen ) { $seen[] = $request; return $value; };
$req = new WP_REST_Request();
Fotonic_REST_API::data_permission( $req );
Fotonic_Trash_REST_API::admin_permission( $req );
Fotonic_REST_API::vault_download_permission( $req );
t_equals( array( $req, $req, $req ), $seen, 'the filter gets the request object' );

// 5. No filter: each check is the one from before.
$GLOBALS['t_filters']       = array();
$GLOBALS['t_nonce']         = 'good';
$_SERVER['HTTP_X_WP_NONCE'] = 'good';
t_equals( true, Fotonic_REST_API::admin_permission(), 'no filter: capability and header nonce allow, also without arguments' );
t_equals( true, Fotonic_REST_API::data_permission(), 'data_permission() without arguments too' );
$_SERVER['HTTP_X_WP_NONCE'] = '';
t_equals( false, Fotonic_REST_API::admin_permission( new WP_REST_Request() ), 'no nonce: the main check refuses' );
t_equals( false, Fotonic_REST_API::data_permission( new WP_REST_Request() ), '... and so does the data check' );
$_SERVER['HTTP_X_WP_NONCE'] = 'good';
$GLOBALS['t_unlocked']      = false;
t_equals( true, Fotonic_REST_API::admin_permission( new WP_REST_Request() ), 'no filter, Vault locked: the main check allows as before' );
$locked = Fotonic_REST_API::vault_download_permission( new WP_REST_Request( array( 'x_wp_nonce' => 'good' ) ) );
t_true( $locked instanceof WP_Error && 423 === $locked->data['status'], 'no filter, Vault locked: the download still answers 423' );
$GLOBALS['t_unlocked']      = true;
$_SERVER['HTTP_X_WP_NONCE'] = '';
foreach ( array( 'Fotonic_Backup_Loc_REST_API', 'Fotonic_Memory_Card_REST_API', 'Fotonic_Restore_REST_API', 'Fotonic_Trash_REST_API' ) as $class ) {
	t_equals( true, $class::admin_permission(), "{$class}: capability only, as before" );
	$GLOBALS['t_cap'] = false;
	t_equals( false, $class::admin_permission(), "{$class}: no capability, refused" );
	$GLOBALS['t_cap'] = true;
}
t_equals( true, Fotonic_REST_API::vault_download_permission( new WP_REST_Request( array(), array( '_wpnonce' => 'good' ) ) ), 'the download accepts _wpnonce' );
t_equals( true, Fotonic_REST_API::vault_download_permission( new WP_REST_Request( array( 'x_wp_nonce' => 'good' ) ) ), '... and the header' );
t_equals( false, Fotonic_REST_API::vault_download_permission( new WP_REST_Request() ), '... and refuses without a nonce' );
t_done();
