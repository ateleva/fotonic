<?php
// Unit test for the two Vault session filters: ftnc_vault_session_context (what the cookie is bound to) and
// ftnc_vault_cookie_name. With no filter the binding and the name are the ones from before. No WordPress, no
// database: the option and WP functions are in-memory stand-ins.
ob_start(); // setcookie() needs no output sent yet.
require __DIR__ . '/../lib/assert.php';

define( 'ABSPATH', __DIR__ . '/' );
define( 'COOKIEPATH', '/' );
define( 'COOKIE_DOMAIN', '' );
define( 'AUTH_KEY', 'unit-test-auth-key' );

$GLOBALS['t_opts']    = array();
$GLOBALS['t_filters'] = array();

function get_option( $n, $d = false ) { return array_key_exists( $n, $GLOBALS['t_opts'] ) ? $GLOBALS['t_opts'][ $n ] : $d; }
function update_option( $n, $v, $a = null ) { $GLOBALS['t_opts'][ $n ] = $v; return true; }
function add_option( $n, $v = '', $d = '', $a = null ) { if ( array_key_exists( $n, $GLOBALS['t_opts'] ) ) { return false; } $GLOBALS['t_opts'][ $n ] = $v; return true; }
function delete_option( $n ) { unset( $GLOBALS['t_opts'][ $n ] ); return true; }
function get_current_user_id() { return 7; }
function wp_get_session_token() { return 'token-A'; }
function wp_unslash( $v ) { return $v; }
function sanitize_text_field( $v ) { return $v; }
function is_ssl() { return false; }
function apply_filters( $tag, $value ) {
	return array_key_exists( $tag, $GLOBALS['t_filters'] ) ? call_user_func( $GLOBALS['t_filters'][ $tag ], $value ) : $value;
}

require __DIR__ . '/../../includes/class-crypto.php';
class Fotonic_Backup_Keys { public static function setup( $mk ) { return true; } }
require __DIR__ . '/../../includes/class-vault.php';

$private = function ( string $method ) {
	$m = new ReflectionMethod( 'Fotonic_Vault', $method );
	$m->setAccessible( true );
	return $m->invoke( null );
};
$set     = function ( string $tag, $value ) { $GLOBALS['t_filters'][ $tag ] = function () use ( $value ) { return $value; }; };
$default = Fotonic_Vault::COOKIE_NAME;
$mk      = random_bytes( 32 );

// 1. No filter: same binding and same cookie name as before.
t_equals( hash( 'sha256', '7|token-A', true ), $private( 'session_binding' ), 'default binding is uid|token' );
Fotonic_Vault::update_session_key( $mk );
t_equals( array( 'fotonic_vault_session' ), array_keys( $_COOKIE ), 'default cookie name' );
t_equals( $mk, Fotonic_Vault::get_session_key(), 'and it opens' );
$default_cookie = $_COOKIE[ $default ];

// The filter is offered the default string.
$offered = null;
$GLOBALS['t_filters']['ftnc_vault_session_context'] = function ( $v ) use ( &$offered ) { $offered = $v; return $v; };
t_equals( $mk, Fotonic_Vault::get_session_key(), 'a pass-through filter changes nothing' );
t_equals( '7|token-A', $offered, 'the filter gets uid|token' );

// 2. Another name and context: the two cookies live side by side, each opens only in its own context.
$other = function () use ( $set ) { $set( 'ftnc_vault_session_context', 'other-context' ); $set( 'ftnc_vault_cookie_name', 'other_session' ); };
$other();
t_equals( null, Fotonic_Vault::get_session_key(), 'the other cookie does not exist yet' );
Fotonic_Vault::update_session_key( $mk );
t_true( isset( $_COOKIE['other_session'], $_COOKIE[ $default ] ), 'both cookies are there' );
t_equals( $default_cookie, $_COOKIE[ $default ], 'the default one was not touched' );
t_equals( $mk, Fotonic_Vault::get_session_key(), 'the other cookie opens in its context' );
$other_cookie     = $_COOKIE['other_session'];
$_COOKIE[ $default ] = $other_cookie;
$GLOBALS['t_filters'] = array();
t_equals( null, Fotonic_Vault::get_session_key(), 'the other cookie does not open as the default one' );
$_COOKIE[ $default ] = $default_cookie;
$other();
$_COOKIE['other_session'] = $default_cookie;
t_equals( null, Fotonic_Vault::get_session_key(), 'the default cookie does not open in the other context' );
$_COOKIE['other_session'] = $other_cookie;

// 3. lock() clears only the cookie in use; lock_everywhere() refuses both.
Fotonic_Vault::lock();
t_true( ! isset( $_COOKIE['other_session'] ) && isset( $_COOKIE[ $default ] ), 'lock() clears only the cookie in use' );
Fotonic_Vault::update_session_key( $mk );
$other_cookie = $_COOKIE['other_session'];
Fotonic_Vault::lock_everywhere();
$_COOKIE['other_session'] = $other_cookie;
t_equals( null, Fotonic_Vault::get_session_key(), 'global lock: the other cookie is refused' );
$GLOBALS['t_filters'] = array();
$_COOKIE[ $default ]  = $default_cookie;
t_equals( null, Fotonic_Vault::get_session_key(), 'global lock: the default cookie is refused' );

// 4. An empty or non-text context binds to nothing: it never falls back to uid|token.
Fotonic_Vault::update_session_key( $mk );
$default_cookie = $_COOKIE[ $default ];
foreach ( array( "''" => '', 'null' => null, 'false' => false, 'array' => array( 'x' ), 'int' => 5 ) as $name => $bad ) {
	$set( 'ftnc_vault_session_context', $bad );
	$_COOKIE[ $default ] = $default_cookie;
	t_equals( null, Fotonic_Vault::get_session_key(), "context {$name}: the default cookie does not open" );
	Fotonic_Vault::update_session_key( $mk );
	t_equals( null, Fotonic_Vault::get_session_key(), "context {$name}: not even a cookie written in that state" );
}
$set( 'ftnc_vault_session_context', '0' );
Fotonic_Vault::update_session_key( $mk );
t_equals( $mk, Fotonic_Vault::get_session_key(), "context '0' is a valid context" );

// 5. A cookie name that is empty or not safe is ignored.
$GLOBALS['t_filters'] = array();
foreach ( array( "''" => '', 'dot' => 'a.b', 'space' => 'a b', 'semicolon' => 'a;b', 'newline' => "abc\n", 'array' => array( 'x' ), 'null' => null ) as $name => $bad ) {
	$set( 'ftnc_vault_cookie_name', $bad );
	t_equals( $default, $private( 'cookie_name' ), "cookie name {$name}: the default is used" );
}
$set( 'ftnc_vault_cookie_name', 'My-name_2' );
t_equals( 'My-name_2', $private( 'cookie_name' ), 'letters, digits, dash and underscore are accepted' );
t_done();
