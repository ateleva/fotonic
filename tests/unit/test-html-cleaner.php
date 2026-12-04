<?php
// Unit test for Fotonic_Html_Cleaner (rich text on save). Loads only the KSES files of the local WordPress: no database.
ob_start();
require __DIR__ . '/../lib/assert.php';

// FTNC_WP_DIR points at a WordPress root when the plugin is checked out outside one.
define( 'ABSPATH', rtrim( getenv( 'FTNC_WP_DIR' ) ?: dirname( __DIR__, 5 ), '/' ) . '/' );
define( 'WPINC', 'wp-includes' );
function wp_allowed_protocols() { return [ 'http', 'https', 'mailto', 'tel' ]; }
function get_option( $name, $default = false ) { return 'blog_charset' === $name ? 'UTF-8' : $default; }
function is_utf8_charset( $charset = null ) { return true; }
function _canonical_charset( $charset ) { return 'UTF-8'; }
function mbstring_binary_safe_encoding( $reset = false ) {}
function reset_mbstring_encoding() {}
require ABSPATH . WPINC . '/compat.php';
require ABSPATH . WPINC . '/plugin.php';
require ABSPATH . WPINC . '/utf8.php';
require ABSPATH . WPINC . '/formatting.php';
require ABSPATH . WPINC . '/kses.php';
require ABSPATH . WPINC . '/class-wp-token-map.php';
$api = ABSPATH . WPINC . '/html-api/';
spl_autoload_register( static function ( $class ) use ( $api ) {
	$file = $api . 'class-' . str_replace( '_', '-', strtolower( $class ) ) . '.php';
	if ( file_exists( $file ) ) {
		require $file;
	}
} );
require $api . 'html5-named-character-references.php';
require __DIR__ . '/../../includes/class-html-cleaner.php';

function clean( $html ) { return Fotonic_Html_Cleaner::clean( $html ); }
function keeps( string $out, string $part, string $label ) { t_true( false !== strpos( $out, $part ), $label . ' keeps ' . $part . ' in: ' . $out ); }
function drops( string $out, string $part, string $label ) { t_true( false === stripos( $out, $part ), $label . ' drops ' . $part . ' in: ' . $out ); }

t_equals( '<p>Ciao <strong>a</strong> <em>b</em> <u>c</u> <s>d</s></p>', clean( '<p>Ciao <strong>a</strong> <em>b</em> <u>c</u> <s>d</s></p>' ), 'plain formatting is untouched' );
t_equals( 'Prezzo: 3 < 4 e città', html_entity_decode( clean( 'Prezzo: 3 &lt; 4 e città' ), ENT_QUOTES, 'UTF-8' ), 'plain text survives' );
t_equals( '', clean( '' ), 'empty' );

$out = clean( '<p class="x" id="y" onclick="a()" style="color:red;font-size:40px;font-family:Arial;background-color:yellow">t</p>' );
t_equals( '<p>t</p>', $out, 'foreign attributes and styles go' );

$out = clean( '<style>p{color:red}</style><script>alert(1)</script><!--[if mso]>junk<![endif]--><p>ok</p><iframe src="https://e.test">x</iframe>' );
t_equals( '<p>ok</p>', trim( $out ), 'dangerous blocks and comments go with their content' );
drops( clean( '<scr<script></script>ipt>alert(1)</script>' ), '<script', 'nested script' );
drops( clean( '<script>alert(1)' ), '<script', 'unclosed script' );
t_equals( '<p>a</p>', trim( clean( '<p>a</p><style>.x{}' ) ), 'unclosed style goes to the end' );

$out = clean( '<font face="Arial" color="red" size="7">t</font><mark>m</mark>' );
t_equals( 'tm', $out, 'font and mark are unwrapped' );

$out = clean( '<a href="https://e.test/a?b=1" target="_blank" rel="noopener" style="color:red">l</a>' );
keeps( $out, 'href="https://e.test/a?b=1"', 'link' );
keeps( $out, 'target="_blank"', 'link' );
drops( $out, 'style', 'link' );
drops( clean( '<a href="javascript:alert(1)">l</a>' ), 'javascript:', 'script link' );
keeps( clean( '<a href="mailto:a@e.test">l</a>' ), 'mailto:a@e.test', 'mail link' );
keeps( clean( '<a href="tel:+39000">l</a>' ), 'tel:+39000', 'phone link' );

$out = clean( '<span style="text-decoration: underline; color: red">u</span><span style="text-decoration: line-through;">s</span>' );
keeps( $out, 'text-decoration: underline', 'editor underline' );
keeps( $out, 'text-decoration: line-through', 'editor strikethrough' );
drops( $out, 'color', 'span' );
drops( clean( '<span style="text-decoration: blink">u</span>' ), 'style', 'other decoration' );

keeps( clean( '<p style="text-align: center; margin: 40px">c</p>' ), 'text-align: center', 'aligned paragraph' );
drops( clean( '<p style="text-align: center; margin: 40px">c</p>' ), 'margin', 'aligned paragraph' );

$out = clean( '<table border="1" cellpadding="4" cellspacing="0" width="100%" class="x" bgcolor="#eeeeee" style="border-collapse: collapse; width: 100%; color: red; font-family: Arial"><tbody><tr><th colspan="2" style="border: 1px solid #000; padding: 4px; background-color: #ff0000; vertical-align: top; font-size: 30px">h</th></tr></tbody></table>' );
foreach ( [ 'border="1"', 'cellpadding="4"', 'width="100%"', 'bgcolor="#eeeeee"', 'colspan="2"', 'border-collapse: collapse', 'border: 1px solid #000', 'padding: 4px', 'background-color: #ff0000', 'vertical-align: top' ] as $part ) {
	keeps( $out, $part, 'table' );
}
foreach ( [ 'class', 'font-family', 'font-size', 'color: red' ] as $part ) {
	drops( $out, $part, 'table' );
}
drops( clean( '<table><tr><td style="background-color: url(https://e.test/x.png)">a</td></tr></table>' ), 'url', 'url in a table style' );
drops( clean( '<table><tr><td style="background: url(&quot;javascript:alert(1)&quot;)">a</td></tr></table>' ), 'javascript', 'script url in a style' );

$out = clean( '<h2>T</h2><hr><img src="https://e.test/i.png" alt="i" width="10" onerror="a()" style="float:left">' );
keeps( $out, '<h2>T</h2>', 'heading' );
keeps( $out, '<hr', 'rule' );
keeps( $out, 'src="https://e.test/i.png"', 'image' );
drops( $out, 'onerror', 'image' );
drops( $out, 'style', 'image' );
drops( clean( '<img src="data:text/html;base64,AAAA">' ), 'data:', 'data image' );

foreach ( [ 'bold', 'bolder', '600', '900' ] as $weight ) {
	keeps( clean( '<span style="font-weight: ' . $weight . '; color: red">b</span>' ), 'font-weight: bold', 'bold written as a style' );
}
foreach ( [ 'normal', '400', '500', 'lighter' ] as $weight ) {
	drops( clean( '<span style="font-weight: ' . $weight . '">b</span>' ), 'style', 'a weight that is not bold' );
}
keeps( clean( '<p style="font-style: oblique; font-size: 30px">i</p>' ), 'font-style: italic', 'italic written as a style' );
drops( clean( '<span style="font-style: normal">i</span>' ), 'style', 'normal style' );
$twice = clean( '<span style="font-weight: 700; font-style: italic; text-decoration: underline">x</span>' );
t_equals( $twice, clean( $twice ), 'text formats: cleaning twice changes nothing more' );

t_equals( clean( $out ), clean( clean( $out ) ), 'cleaning twice changes nothing more' );
t_done();
