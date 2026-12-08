<?php
// Unit test of the save check: the counter, and two update routes that refuse an old copy before writing. No database.
ob_start();
require __DIR__ . '/../lib/assert.php';
define( 'ABSPATH', __DIR__ . '/' );

class WP_REST_Response {
	public $data;
	public $status;
	public function __construct( $data = null, $status = 200 ) { $this->data = $data; $this->status = $status; }
}
class WP_REST_Request {
	private $id;
	private $body;
	public function __construct( int $id, array $body ) { $this->id = $id; $this->body = $body; }
	public function get_param( $k ) { return 'id' === $k ? $this->id : null; }
	public function get_json_params() { return $this->body; }
}
class WP_Post {
	public $ID = 7;
	public $post_type;
	public $post_status = 'publish';
	public $post_title = 'Card A';
}

$meta   = array();
$writes = array();
function get_post_meta( $id, $key, $single = false ) { global $meta; return $meta[ $id ][ $key ] ?? ''; }
function update_post_meta( $id, $key, $value ) { global $meta, $writes; $meta[ $id ][ $key ] = $value; $writes[] = $key; return true; }
function get_post( $id ) { global $type; $p = new WP_Post(); $p->post_type = $type; return $p; }
function wp_update_post( $args ) { global $writes; $writes[] = 'post'; return 7; }
function wp_slash( $v ) { return $v; }
function sanitize_text_field( $v ) { return trim( (string) $v ); }
function __( $t, $d = '' ) { return $t; }

class Fotonic_Memory_Card_CPT {
	const META_STATUS_CHANGED = '_ftnc_card_status_changed';
	public static function get_card_status( $id ) { return 'free'; }
}

require __DIR__ . '/../../includes/class-record-rev.php';
require __DIR__ . '/../../includes/class-memory-card-rest-api.php';

$R = 'Fotonic_Record_Rev';
t_equals( 0, $R::get( 7 ), 'a record saved before the counter reads 0' );
t_equals( null, $R::conflict( 7, array() ), 'no counter sent: saves' );
t_equals( null, $R::conflict( 7, array( '_rev' => 0 ) ), 'same counter: saves' );
$R::bump( 7 );
t_equals( 1, $R::get( 7 ), 'bump raises it' );
$res = $R::conflict( 7, array( '_rev' => 0 ) );
t_equals( 409, $res->status, 'old counter: 409' );
t_equals( 'ftnc_changed', $res->data['code'], 'with its own code' );
t_equals( 1, $res->data['data']['rev'], 'and the counter of now' );
t_equals( 409, $R::conflict( 7, array( '_rev' => 5 ) )->status, 'a higher counter (restore went back) is refused too' );

$type   = 'ftnc_memory_card';
$writes = array();
$res    = Fotonic_Memory_Card_REST_API::update_card( new WP_REST_Request( 7, array( 'title' => 'B', '_rev' => 0 ) ) );
t_equals( 409, $res->status, 'card route: old copy refused' );
t_equals( array(), $writes, 'card route: nothing written' );
$res = Fotonic_Memory_Card_REST_API::update_card( new WP_REST_Request( 7, array( 'title' => 'B', '_rev' => 1 ) ) );
t_equals( 200, $res->status, 'card route: current copy saves' );
t_equals( 2, $res->data['_rev'], 'card route: the answer carries the new counter' );
$res = Fotonic_Memory_Card_REST_API::update_card( new WP_REST_Request( 7, array( 'title' => 'B' ) ) );
t_equals( 3, $res->data['_rev'], 'card route: a save without counter still raises it' );

t_done();
