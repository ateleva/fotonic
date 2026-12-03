<?php
/**
 * Clean-up of rich text before it is saved.
 *
 * What stays: text structure, bold, italic, underline, strikethrough, lists, links, headings, rules,
 * images and tables (with their sizes, borders, spacing, alignment and colours). Paragraphs may keep
 * their alignment. What goes: scripts, style blocks, event handlers, comments, classes, ids, fonts,
 * text colours, highlighting and every other inline style.
 *
 * KSES decides which tags, attributes and protocols survive; this class then narrows the style
 * attribute, tag by tag.
 *
 * @package Fotonic
 */

defined( 'ABSPATH' ) || exit;

class Fotonic_Html_Cleaner {

	const PROTOCOLS = [ 'http', 'https', 'mailto', 'tel' ];

	/** Elements removed together with what they hold (KSES alone would leave their text behind). */
	const DROPPED_BLOCKS = [ 'script', 'style', 'noscript', 'template', 'iframe', 'object', 'applet', 'svg', 'math', 'title', 'head', 'xml' ];

	const TABLE_TAGS = [ 'table', 'caption', 'colgroup', 'col', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td' ];

	const ALIGNED_TAGS = [ 'p', 'div', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ];

	/**
	 * The HTML that may be stored.
	 *
	 * @param string $html Unslashed HTML.
	 */
	public static function clean( string $html ): string {
		if ( '' === $html ) {
			return '';
		}
		$html = wp_kses( self::strip_blocks( $html ), self::allowed_tags(), self::PROTOCOLS );

		// After KSES every attribute is double quoted and no raw ">" is left inside one.
		return (string) preg_replace_callback(
			'/<([a-z][a-z0-9]*)(\s[^<>]*?)?\sstyle="([^"]*)"/i',
			static function ( array $m ): string {
				$style = self::clean_style( strtolower( $m[1] ), $m[3] );
				return '<' . $m[1] . $m[2] . ( '' === $style ? '' : ' style="' . $style . '"' );
			},
			$html
		);
	}

	private static function strip_blocks( string $html ): string {
		$names = implode( '|', self::DROPPED_BLOCKS );
		do {
			$before = $html;
			// A closed block, or one that is never closed (then everything after it goes).
			$html = (string) preg_replace( '#<(' . $names . ')\b[^>]*>.*?(</\1\s*>|$)#is', '', $html );
			$html = (string) preg_replace( '#<!--.*?(-->|$)#s', '', $html );
		} while ( $html !== $before );
		return $html;
	}

	private static function allowed_tags(): array {
		$plain = [ 'style' => true ];
		$tags  = [
			'br'  => [],
			'hr'  => [],
			'a'   => [ 'href' => true, 'target' => true, 'rel' => true, 'title' => true, 'style' => true ],
			'img' => [ 'src' => true, 'alt' => true, 'width' => true, 'height' => true ],
			'ol'  => [ 'start' => true, 'style' => true ],
		];
		foreach ( [ 'p', 'div', 'span', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'del', 'ins', 'sub', 'sup', 'small', 'big', 'ul', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code', 'address', 'abbr', 'cite', 'q', 'dl', 'dt', 'dd' ] as $tag ) {
			$tags[ $tag ] = $plain;
		}
		$cell  = [ 'style' => true, 'width' => true, 'height' => true, 'align' => true, 'valign' => true, 'bgcolor' => true ];
		$extra = [
			'table'    => [ 'border' => true, 'cellpadding' => true, 'cellspacing' => true, 'bordercolor' => true ],
			'th'       => [ 'colspan' => true, 'rowspan' => true, 'scope' => true ],
			'td'       => [ 'colspan' => true, 'rowspan' => true ],
			'col'      => [ 'span' => true ],
			'colgroup' => [ 'span' => true ],
		];
		foreach ( self::TABLE_TAGS as $tag ) {
			$tags[ $tag ] = $cell + ( $extra[ $tag ] ?? [] );
		}
		return $tags;
	}

	private static function clean_style( string $tag, string $style ): string {
		$keep  = [];
		$table = in_array( $tag, self::TABLE_TAGS, true );
		foreach ( explode( ';', html_entity_decode( $style, ENT_QUOTES, 'UTF-8' ) ) as $declaration ) {
			$parts = explode( ':', $declaration, 2 );
			if ( 2 !== count( $parts ) ) {
				continue;
			}
			$name  = strtolower( trim( $parts[0] ) );
			$value = trim( $parts[1] );
			// No addresses, functions that run code, escapes or anything that could leave the attribute.
			if ( '' === $value || preg_match( '/url\s*\(|expression|javascript|[\\\\<>"@{}]/i', $value ) ) {
				continue;
			}
			if ( 'font-weight' === $name ) {
				// Bold and italic that a source wrote as styles stay bold and italic, whatever the tag.
				if ( preg_match( '/^(bold|bolder|[6-9]00)\b/i', $value ) ) {
					$keep[] = 'font-weight: bold';
				}
			} elseif ( 'font-style' === $name ) {
				if ( preg_match( '/^(italic|oblique)\b/i', $value ) ) {
					$keep[] = 'font-style: italic';
				}
			} elseif ( 'text-decoration' === $name || 'text-decoration-line' === $name ) {
				$lines = array_intersect( preg_split( '/\s+/', strtolower( $value ) ), [ 'underline', 'line-through' ] );
				if ( $lines ) {
					$keep[] = $name . ': ' . implode( ' ', $lines );
				}
			} elseif ( 'text-align' === $name ) {
				if ( ( $table || in_array( $tag, self::ALIGNED_TAGS, true ) ) && preg_match( '/^(left|right|center|justify)$/i', $value ) ) {
					$keep[] = $name . ': ' . $value;
				}
			} elseif ( $table && preg_match( '/^(width|height|vertical-align|background-color|border(-[a-z-]+)?|padding(-[a-z]+)?)$/', $name ) ) {
				$keep[] = $name . ': ' . $value;
			}
		}
		return esc_attr( implode( '; ', $keep ) );
	}
}
