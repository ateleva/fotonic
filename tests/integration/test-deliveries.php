<?php
require __DIR__ . '/../lib/wp-bootstrap.php';

// Several deliveries on a work (1.8.2). Drives the REST handlers in-process. The Vault is simulated in memory,
// first "never set up", then "set up and locked": no Vault option is written, and every post is removed.

$GLOBALS['ftnc_run'] = 'dl' . wp_generate_password( 6, false, false );
$run                 = $GLOBALS['ftnc_run'];
$setup_hook          = 'pre_option_' . Fotonic_Vault::OPTION_SETUP;
add_filter( $setup_hook, '__return_zero' );
unset( $_COOKIE[ Fotonic_Vault::COOKIE_NAME ] );

register_shutdown_function( function () {
    foreach ( array_reverse( $GLOBALS['ftnc_cleanup'] ) as $post_id ) {
        wp_delete_post( $post_id, true );
        wp_clear_scheduled_hook( 'fotonic_gcal_sync_work', [ (int) $post_id ] );
        wp_clear_scheduled_hook( 'fotonic_gcal_update_reminders', [ (int) $post_id ] );
    }
} );

$rest = function ( string $method, array $params = [], $body = null ) {
    $req = new WP_REST_Request( $method );
    foreach ( $params as $k => $v ) {
        $req->set_param( $k, $v );
    }
    if ( null !== $body ) {
        $req->set_header( 'content-type', 'application/json' );
        $req->set_body( wp_json_encode( $body ) );
    }
    return $req;
};
$new_work = function ( array $body = [] ) use ( $rest, $run ) {
    $res = Fotonic_REST_API::create_work( $rest( 'POST', [], $body + [ 'title' => "Work {$run}", 'event_date' => '2026-05-10' ] ) );
    return t_cleanup( (int) ( $res->get_data()['id'] ?? 0 ) );
};
$put  = function ( int $id, array $body ) use ( $rest ) { return Fotonic_REST_API::update_work( $rest( 'PUT', [ 'id' => $id ], $body ) ); };
$read = function ( int $id ) use ( $rest ) { return Fotonic_REST_API::get_work( $rest( 'GET', [ 'id' => $id ] ) )->get_data()['deliveries'] ?? null; };
$raw  = function ( int $id ) { return json_decode( (string) get_post_meta( $id, '_ftnc_deliveries', true ), true ); };
$old  = [ '_ftnc_delivery_title', '_ftnc_delivery_url', '_ftnc_delivery_notes', '_ftnc_delivery_password', '_ftnc_delivery_expires' ];

// ----- Round trip -----
$two = [
    [ 'id' => null, 'title' => "Teaser \\ {$run}", 'date' => '2026-06-01', 'url' => 'vimeo.com/1', 'expires' => '2026-06-30', 'notes' => "N \\ 1", 'password' => "P\\ 1" ],
    [ 'id' => null, 'title' => 'Final film', 'date' => '2026-13-01', 'url' => 'javascript:alert(1)', 'expires' => '2026-02-31', 'notes' => '', 'password' => '' ],
    [ 'id' => null, 'title' => '', 'url' => '', 'expires' => '', 'notes' => '', 'password' => '' ],
];
$wid  = $new_work( [ 'deliveries' => $two ] );
$rows = $read( $wid );
t_equals( 2, count( (array) $rows ), 'two deliveries, the empty row is dropped' );
t_equals( [ 1, 2 ], array_column( (array) $rows, 'id' ), 'rows get their ids' );
t_equals( "Teaser \\ {$run}", $rows[0]['title'] ?? null, 'title keeps the backslash' );
t_equals( 'https://vimeo.com/1', $rows[0]['url'] ?? null, 'the link is completed' );
t_equals( "N \\ 1", $rows[0]['notes'] ?? null, 'notes round trip' );
t_equals( [ '2026-06-01', '' ], [ $rows[0]['date'] ?? null, $rows[1]['date'] ?? null ], 'the delivery date is kept, an impossible one is refused' );
$dated = $new_work( [ 'deliveries' => [ [ 'id' => null, 'date' => '2026-07-02' ] ] ] );
t_equals( '2026-07-02', $read( $dated )[0]['date'] ?? null, 'a row with only a date is kept' );
t_equals( "P\\ 1", $rows[0]['password'] ?? null, 'password round trip' );
t_equals( [ '', '' ], [ $rows[1]['url'] ?? null, $rows[1]['expires'] ?? null ], 'a bad link and an impossible date are refused' );

$put( $wid, [ 'deliveries' => [ $rows[1], $rows[0] ] ] );
t_equals( [ 2, 1 ], array_column( (array) $read( $wid ), 'id' ), 'the order is kept, ids stay with their rows' );
$put( $wid, [ 'quick_notes' => 'x' ] );
$put( $wid, [ 'delivery' => [ 'title' => 'stale tab' ] ] );
t_equals( [ 2, 1 ], array_column( (array) $read( $wid ), 'id' ), 'no deliveries key, or the old one: nothing changes' );

$kept = $read( $wid )[1];
$put( $wid, [ 'deliveries' => [ $kept, [ 'id' => null, 'title' => 'New' ], [ 'id' => 1, 'title' => 'Twin' ] ] ] );
t_equals( [ 1, 3, 4 ], array_column( (array) $read( $wid ), 'id' ), 'a removed id is not reused and a duplicate gets a new one' );
t_equals( '', $read( $wid )[2]['password'], 'the duplicate does not inherit the password' );
$put( $wid, [ 'deliveries' => [] ] );
t_equals( [], $read( $wid ), 'an empty list removes every delivery' );
t_equals( '', get_post_meta( $wid, '_ftnc_deliveries', true ), 'and the meta' );

// ----- A work saved before 1.8.2 -----
$legacy = $new_work();
update_post_meta( $legacy, '_ftnc_delivery_title', 'Old gallery' );
update_post_meta( $legacy, '_ftnc_delivery_url', 'https://example.com/old' );
update_post_meta( $legacy, '_ftnc_delivery_password', wp_slash( 'old\\pw' ) );
$rows = $read( $legacy );
t_equals( [ [ 'id' => 1, 'title' => 'Old gallery', 'date' => '', 'url' => 'https://example.com/old', 'expires' => '', 'notes' => '', 'password' => 'old\\pw' ] ], $rows, 'the old delivery reads as the first row' );
$put( $legacy, [ 'deliveries' => $rows ] );
t_equals( $rows, $read( $legacy ), 'saving keeps it' );
t_equals( [], array_values( array_filter( $old, static function ( $k ) use ( $legacy ) { return metadata_exists( 'post', $legacy, $k ); } ) ), 'the old meta are gone' );

// ----- Vault set up and locked -----
$locked = $new_work();
$key    = random_bytes( 32 );
$c_note = Fotonic_Field_Crypt::encrypt( 'secret note', $key );
$c_pass = Fotonic_Field_Crypt::encrypt( 'secret pass', $key );
update_post_meta( $locked, '_ftnc_delivery_title', 'Old' );
update_post_meta( $locked, '_ftnc_delivery_notes', wp_slash( $c_note ) );
update_post_meta( $locked, '_ftnc_delivery_password', wp_slash( $c_pass ) );
remove_filter( $setup_hook, '__return_zero' );
add_filter( $setup_hook, '__return_true' );
t_true( Fotonic_Vault::is_setup() && null === Fotonic_Vault::get_session_key(), 'Vault is set up and locked' );
$rows = $read( $locked );
t_equals( [ null, null ], [ $rows[0]['notes'], $rows[0]['password'] ], 'locked: protected texts read as null' );
$res = $put( $locked, [ 'deliveries' => [ [ 'id' => null, 'title' => 'Added', 'notes' => '', 'password' => '' ], $rows[0] ] ] );
t_equals( 200, $res->get_status(), 'locked: saving without typed secrets is allowed' );
$stored = $raw( $locked );
t_equals( [ $c_note, $c_pass ], [ $stored[1]['notes'] ?? null, $stored[1]['password'] ?? null ], 'locked: the old ciphertext moves into its row' );
t_equals( [ '', '' ], [ $stored[0]['notes'] ?? null, $stored[0]['password'] ?? null ], 'locked: the other row gets nothing' );
$res = $put( $locked, [ 'deliveries' => array_reverse( $read( $locked ) ) ] );
t_equals( $c_pass, $raw( $locked )[0]['password'] ?? null, 'locked: after a reorder each row keeps its own ciphertext' );
$res = $put( $locked, [ 'deliveries' => [ [ 'id' => null, 'title' => 'x', 'notes' => 'typed' ] ] ] );
t_equals( 423, $res->get_status(), 'locked: a typed note is refused' );
t_equals( $c_pass, $raw( $locked )[0]['password'] ?? null, 'locked: and nothing was written' );
remove_filter( $setup_hook, '__return_true' );
add_filter( $setup_hook, '__return_zero' );

// ----- The encrypt-existing walker reaches each row (this record only, no job and no Vault option) -----
$plain = $new_work( [ 'deliveries' => [ [ 'id' => null, 'title' => 'T', 'notes' => 'plain note', 'password' => 'plain pass' ] ] ] );
Fotonic_Vault_Fields::process_record( $plain, Fotonic_Vault_Fields::groups()['works'], $key, true );
wp_cache_delete( $plain, 'post_meta' );
$row = $raw( $plain )[0];
t_equals( [ 'plain note', 'plain pass' ], [ Fotonic_Field_Crypt::read( $row['notes'], $key ), Fotonic_Field_Crypt::read( $row['password'], $key ) ], 'walker: both texts open with the key' );
t_true( Fotonic_Field_Crypt::is_encrypted( $row['notes'] ) && Fotonic_Field_Crypt::is_encrypted( $row['password'] ), 'walker: and both are stored encrypted' );
t_equals( 'T', $row['title'], 'walker: the title stays as it is' );

// ----- Declared for backup, restore and the Vault -----
$ds = Fotonic_Backup_Registry::datasets()['ftnc_work'];
t_true( in_array( '_ftnc_deliveries', $ds['meta_keys'], true ), 'the backup registry knows the deliveries' );
t_equals( [], array_values( array_diff( $old, $ds['meta_keys'] ) ), 'and still the old meta' );
t_equals( [ 'id' ], $ds['identity']['row_ignore']['_ftnc_deliveries'] ?? null, 'a row id is not content' );
$fields = Fotonic_Vault_Fields::groups()['works']['fields'];
t_true( in_array( [ 'kind' => 'rows', 'meta' => '_ftnc_deliveries', 'cols' => [ 'notes' => 'f1', 'password' => 'f1' ] ], $fields, true ), 'the Vault protects notes and password of each row' );
t_true( in_array( [ 'kind' => 'meta', 'meta' => '_ftnc_delivery_password', 'format' => 'f1' ], $fields, true ), 'and still the old password' );

t_done();
