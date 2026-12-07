<?php
// Unit test for the three hooks around fingerprint enrolment: with nothing hooked the answers are the same as
// without them. No WordPress, no database, never the real Vault: options and transients live in memory.
require __DIR__ . '/../lib/assert.php';

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['t_opts']       = array();
$GLOBALS['t_transients'] = array();
$GLOBALS['t_filters']    = array();
$GLOBALS['t_actions']    = array();

function get_option( $n, $d = false ) { return array_key_exists( $n, $GLOBALS['t_opts'] ) ? $GLOBALS['t_opts'][ $n ] : $d; }
function update_option( $n, $v, $a = null ) { $GLOBALS['t_opts'][ $n ] = $v; return true; }
function delete_option( $n ) { unset( $GLOBALS['t_opts'][ $n ] ); return true; }
function get_transient( $n ) { return array_key_exists( $n, $GLOBALS['t_transients'] ) ? $GLOBALS['t_transients'][ $n ] : false; }
function set_transient( $n, $v, $e = 0 ) { $GLOBALS['t_transients'][ $n ] = $v; return true; }
function delete_transient( $n ) { unset( $GLOBALS['t_transients'][ $n ] ); return true; }
function sanitize_text_field( $v ) { return trim( strip_tags( (string) $v ) ); }
function __( $t, $d = null ) { return $t; }
function get_current_user_id() { return 7; }
function wp_unslash( $v ) { return $v; }
function wp_json_encode( $v ) { return json_encode( $v ); }
ini_set( "error_log", "/dev/null" );
function current_time( $t ) { return "2026-01-01 00:00:00"; }
function apply_filters( $tag, $value, ...$args ) {
	return isset( $GLOBALS['t_filters'][ $tag ] ) ? call_user_func_array( $GLOBALS['t_filters'][ $tag ], array_merge( array( $value ), $args ) ) : $value;
}
function do_action( $tag, ...$args ) { $GLOBALS['t_actions'][] = array_merge( array( $tag ), $args ); }

class WP_REST_Response {
	public $data, $status;
	public function __construct( $data = null, $status = 200 ) { $this->data = $data; $this->status = $status; }
}
class WP_REST_Request {
	private $body;
	public function __construct( array $body = array() ) { $this->body = $body; }
	public function get_json_params() { return $this->body; }
}
class Fotonic_Vault {
	public static $mk = null;
	public static function is_unlocked() { return true; }
	public static function is_setup() { return true; }
	public static function get_scheme() { return 2; }
	public static function verify_credentials( $p, $o ) { return true; }
	public static function get_session_key() { return self::$mk; }
}
class Fotonic_Vault_Attempts {
	public static function acquire( $scope ) { return new self(); }
	public function exhausted() { return false; }
	public function failed() {}
	public function clear() {}
}

require __DIR__ . '/../../includes/class-crypto.php';
require __DIR__ . '/../../includes/class-vault-fingerprint.php';
require __DIR__ . '/../../includes/class-rest-api.php';

Fotonic_Vault::$mk = random_bytes( 32 );
$b64    = function () { return Fotonic_Vault_Fingerprint::b64u_encode( random_bytes( 32 ) ); };
$begin  = function () { return Fotonic_REST_API::vault_fingerprint_begin( new WP_REST_Request( array( 'password' => 'p', 'otp' => '000000' ) ) ); };
$finish = function ( $token, $cred ) use ( $b64 ) {
	$req = new WP_REST_Request( array( 'token' => $token, 'cred_id' => $cred, 'label' => 'Mac', 'host' => 'example.test', 'kek' => $b64() ) );
	return array( $req, Fotonic_REST_API::vault_fingerprint_finish( $req ) );
};
$list     = function () { return Fotonic_REST_API::vault_fingerprint_list( new WP_REST_Request() )->data; };
$enrolled = function () {
	return array_values( array_filter( $GLOBALS['t_actions'], function ( $a ) { return 'ftnc_vault_fingerprint_enrolled' === $a[0]; } ) );
};

echo "nothing hooked\n";
$b = $begin();
t_equals( array( 'token', 'salt' ), array_keys( $b->data ), 'begin answers token and salt only' );
$cred = $b64();
list( $req, $res ) = $finish( $b->data['token'], $cred );
t_equals( 200, $res->status, 'finish succeeds' );
t_equals( array( 'device' ), array_keys( $res->data ), 'finish answers the device only' );
t_equals( array( 'devices' => Fotonic_Vault_Fingerprint::devices() ), $list(), 'the list is the stored devices' );

echo "action\n";
t_equals( array( array( 'ftnc_vault_fingerprint_enrolled', $cred, $req, 7 ) ), $enrolled(), 'fires once with credential id, request and user' );
$GLOBALS['t_actions'] = array();
$finish( 'wrong-token', $b64() );
t_equals( array(), $enrolled(), 'does not fire when finish fails' );

echo "filters\n";
$GLOBALS['t_filters']['ftnc_vault_fingerprint_begin'] = function ( $data, $user_id ) {
	return $data + array( 'challenge' => 'c-' . $user_id, 'exclude' => array( 'x' ) );
};
$data = $begin()->data;
t_equals( 'c-7', $data['challenge'] ?? '', 'begin can be extended, with the user id' );
t_equals( array( 'x' ), $data['exclude'] ?? null, 'begin can name the credentials to exclude' );

$GLOBALS['t_filters']['ftnc_vault_fingerprint_devices'] = function ( $devices ) {
	$devices[0]['note'] = 'hello';
	return $devices;
};
t_equals( 'hello', $list()['devices'][0]['note'] ?? '', 'the list can carry a note' );
t_true( ! isset( Fotonic_Vault_Fingerprint::devices()[0]['note'] ), 'the stored devices stay without it' );

t_done();
