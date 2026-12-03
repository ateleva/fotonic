<?php
// Unit test for loading the app assets: what wp-admin gets from enqueue_assets() stays as before, and enqueue_app()
// loads the app alone, with the ftnc_app_data filter and the ftnc_app_assets_enqueued action. No WordPress: the
// enqueue functions are in-memory stand-ins.
require __DIR__ . '/../lib/assert.php';

define( 'ABSPATH', '/nonexistent-ftnc/app/public/' );
define( 'FOTONIC_DIR', dirname( __DIR__, 2 ) . '/' );
define( 'FOTONIC_URL', 'https://example.test/plugin/' );
define( 'FOTONIC_VERSION', '9.9.9' );

$GLOBALS['t_filters'] = array();
function t_reset() {
	$GLOBALS['t_scripts'] = $GLOBALS['t_styles'] = $GLOBALS['t_inline_css'] = $GLOBALS['t_inline_js'] = array();
	$GLOBALS['t_data'] = $GLOBALS['t_actions'] = $GLOBALS['t_hooks'] = $GLOBALS['t_core'] = $GLOBALS['t_i18n'] = array();
}
function add_filter( $tag, $cb, $prio = 10, $args = 1 ) { $GLOBALS['t_hooks'][] = $tag; return true; }
function apply_filters( $tag, $value ) { return isset( $GLOBALS['t_filters'][ $tag ] ) ? call_user_func( $GLOBALS['t_filters'][ $tag ], $value ) : $value; }
function do_action( $tag ) { $GLOBALS['t_actions'][] = array( $tag, isset( $GLOBALS['t_data']['fotonic-app-js'] ) ); }
function wp_enqueue_editor() { $GLOBALS['t_core'][] = 'editor'; }
function wp_enqueue_media() { $GLOBALS['t_core'][] = 'media'; }
function wp_enqueue_script( $h, $src = '', $deps = array(), $ver = false, $args = array() ) { $GLOBALS['t_scripts'][ $h ] = $deps; }
function wp_enqueue_style( $h, $src = '', $deps = array(), $ver = false ) { $GLOBALS['t_styles'][ $h ] = $deps; }
function wp_add_inline_style( $h, $css ) { if ( ! isset( $GLOBALS['t_styles'][ $h ] ) ) { return false; } $GLOBALS['t_inline_css'][ $h ] = $css; return true; }
function wp_add_inline_script( $h, $js, $pos = 'after' ) { if ( ! isset( $GLOBALS['t_scripts'][ $h ] ) ) { return false; } $GLOBALS['t_inline_js'][ $h ] = $pos; return true; }
function wp_set_script_translations( $h, $domain, $path = '' ) { $GLOBALS['t_i18n'][ $h ] = $domain; return true; }
function wp_localize_script( $h, $name, $data ) { $GLOBALS['t_data'][ $h ] = array( $name, $data ); return true; }
function rest_url( $p = '' ) { return 'https://example.test/wp-json/' . $p; }
function wp_create_nonce( $a ) { return 'nonce-' . $a; }
function get_locale() { return 'it_IT'; }
function get_option( $n, $d = false ) { return $d; }

class Fotonic_Work_Files { public static function max_bytes() { return 123; } }
class Fotonic_Update_Notice { public static function get() { return null; } }
class Fotonic_Lead_Sources {
	const DETAIL_SOURCES = array( 'other' );
	public static function labels() { return array( 'other' => 'Other' ); }
}
require __DIR__ . '/../../includes/class-admin-page.php';

$keys = array( 'restUrl', 'nonce', 'isPro', 'version', 'proVersion', 'locale', 'dateFormat', 'timeFormat', 'features', 'maxUploadBytes', 'isLocalWp', 'updates', 'leadSources', 'leadDetailSources' );

// 1. Another admin page: nothing at all.
t_reset();
Fotonic_Admin_Page::enqueue_assets( 'index.php' );
t_equals( array(), array_merge( $GLOBALS['t_scripts'], $GLOBALS['t_styles'], $GLOBALS['t_data'] ), 'another admin page loads nothing' );
t_equals( array(), array_merge( $GLOBALS['t_core'], $GLOBALS['t_hooks'], $GLOBALS['t_actions'] ), '... and hooks nothing' );

// What loading the app itself means, with or without wp-admin around it.
$app = function ( string $label ) use ( $keys ) {
	t_equals( array( 'script_loader_tag' ), $GLOBALS['t_hooks'], "$label: module type filter" );
	t_equals( array( 'editor', 'media' ), $GLOBALS['t_core'], "$label: editor and media library" );
	t_equals( array( 'fotonic-app-js' => array( 'wp-i18n' ) ), $GLOBALS['t_scripts'], "$label: script and dependency" );
	t_equals( array( 'fotonic-app-css' => array() ), $GLOBALS['t_styles'], "$label: style" );
	t_equals( array( 'fotonic-app-js' => 'eleva-crm-for-photographers' ), $GLOBALS['t_i18n'], "$label: translations" );
	t_equals( 'FotonicApp', $GLOBALS['t_data']['fotonic-app-js'][0] ?? null, "$label: global name" );
	t_equals( $keys, array_keys( $GLOBALS['t_data']['fotonic-app-js'][1] ?? array() ), "$label: FotonicApp keys" );
};

// 2. The CRM page in wp-admin.
t_reset();
Fotonic_Admin_Page::enqueue_assets( 'toplevel_page_fotonic' );
$app( 'wp-admin' );
t_true( false !== strpos( $GLOBALS['t_inline_css']['fotonic-app-css'] ?? '', 'display: none' ), 'wp-admin: notices hidden' );
t_equals( 'before', $GLOBALS['t_inline_js']['fotonic-app-js'] ?? null, 'wp-admin: menu colours script' );
t_equals( array( array( 'ftnc_app_assets_enqueued', true ) ), $GLOBALS['t_actions'], 'wp-admin: action after the data is set' );

t_true( method_exists( 'Fotonic_Admin_Page', 'enqueue_app' ), 'enqueue_app() exists' );
if ( ! method_exists( 'Fotonic_Admin_Page', 'enqueue_app' ) ) { t_done(); }

// 3. The app alone.
t_reset();
Fotonic_Admin_Page::enqueue_app();
$app( 'alone' );
t_equals( array(), array_merge( $GLOBALS['t_inline_css'], $GLOBALS['t_inline_js'] ), 'alone: no wp-admin CSS or script' );
t_equals( array( array( 'ftnc_app_assets_enqueued', true ) ), $GLOBALS['t_actions'], 'alone: action after the data is set' );

// 4. ftnc_app_data changes the data; anything that is not an array is ignored.
$GLOBALS['t_filters']['ftnc_app_data'] = function ( $data ) { $data['restUrl'] = 'https://example.test/other/'; return $data; };
t_reset();
Fotonic_Admin_Page::enqueue_app();
t_equals( 'https://example.test/other/', $GLOBALS['t_data']['fotonic-app-js'][1]['restUrl'], 'the filter changes the data' );
foreach ( array( null, false, 'x', 1, new stdClass() ) as $bad ) {
	$GLOBALS['t_filters']['ftnc_app_data'] = function () use ( $bad ) { return $bad; };
	t_reset();
	Fotonic_Admin_Page::enqueue_app();
	t_equals( $keys, array_keys( $GLOBALS['t_data']['fotonic-app-js'][1] ), 'ignored: ' . gettype( $bad ) );
}

t_done();
