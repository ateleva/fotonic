<?php
/**
 * Pure check of the numbers, texts, dates and times of a REST write: no WordPress, no database. Nothing is changed
 * or cut here, a value is only accepted or refused.
 *
 * @package Fotonic
 */

defined( 'ABSPATH' ) || exit;

class Fotonic_Input_Check {

	/**
	 * First value of the body that breaks a rule.
	 *
	 * A rule is [ path, type, opts ]: "*" in the path walks the rows of a list (rows that are not arrays, like the
	 * old bare ids in "files", are skipped). Types: number (min, max, decimals, required), text (max), date, time.
	 * opts "when" = [ key, value ]: the rule applies only if that sibling key has that value; "unless" the opposite.
	 * A missing key, null and browser ciphertext ("v1:", "v2:") are never checked.
	 *
	 * @param array $body  Request parameters.
	 * @param array $rules Rules.
	 * @return array|null [ path, type, reason, opts ] of the first error.
	 */
	public static function run( array $body, array $rules ): ?array {
		foreach ( $rules as $rule ) {
			$opts  = $rule[2] ?? [];
			$error = self::walk( $body, explode( '.', $rule[0] ), [], $rule[1], $opts );
			if ( null !== $error ) {
				return [
					'path'   => $error[0],
					'type'   => $rule[1],
					'reason' => $error[1],
					'opts'   => $opts,
				];
			}
		}
		return null;
	}

	/** @return array|null [ path, reason ] */
	private static function walk( array $node, array $parts, array $done, string $type, array $opts ): ?array {
		$part = array_shift( $parts );
		if ( '*' === $part ) {
			foreach ( $node as $index => $row ) {
				if ( is_array( $row ) ) {
					$error = self::walk( $row, $parts, array_merge( $done, [ $index ] ), $type, $opts );
					if ( null !== $error ) {
						return $error;
					}
				}
			}
			return null;
		}
		if ( ! array_key_exists( $part, $node ) ) {
			return null;
		}
		$value  = $node[ $part ];
		$done[] = $part;
		if ( $parts ) {
			return is_array( $value ) ? self::walk( $value, $parts, $done, $type, $opts ) : null;
		}
		if ( isset( $opts['when'] ) && ( $node[ $opts['when'][0] ] ?? null ) !== $opts['when'][1] ) {
			return null;
		}
		if ( isset( $opts['unless'] ) && ( $node[ $opts['unless'][0] ] ?? null ) === $opts['unless'][1] ) {
			return null;
		}
		if ( null === $value || ( is_string( $value ) && preg_match( '/^v[12]:/', $value ) ) ) {
			return null;
		}
		$reason = self::reason( $value, $type, $opts );
		return null === $reason ? null : [ implode( '.', $done ), $reason ];
	}

	private static function reason( $value, string $type, array $opts ): ?string {
		if ( 'number' === $type ) {
			return self::number_reason( $value, $opts );
		}
		if ( 'text' === $type ) {
			return is_scalar( $value ) && mb_strlen( (string) $value, 'UTF-8' ) > $opts['max'] ? 'long' : null;
		}
		if ( '' === $value ) {
			return null;
		}
		if ( 'date' === $type ) {
			$ok = is_string( $value ) && preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
			return $ok ? null : 'date';
		}
		if ( 'time' === $type ) {
			return is_string( $value ) && preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/D', $value ) ? null : 'time';
		}
		return null;
	}

	private static function number_reason( $value, array $opts ): ?string {
		if ( '' === $value ) {
			return empty( $opts['required'] ) ? null : 'required';
		}
		if ( is_string( $value ) ) {
			if ( ! preg_match( '/^-?\d+(?:\.(\d+))?$/D', $value, $m ) ) {
				return 'unreadable';
			}
			$too_precise = strlen( $m[1] ?? '' ) > $opts['decimals'];
		} elseif ( is_int( $value ) || ( is_float( $value ) && is_finite( $value ) ) ) {
			// A float such as 19.99 is not exact: compare with a tolerance, never by its printed digits.
			$scaled      = $value * pow( 10, $opts['decimals'] );
			$too_precise = abs( $scaled - round( $scaled ) ) > 0.000001;
		} else {
			return 'unreadable';
		}
		if ( $too_precise ) {
			return 'decimals';
		}
		if ( (float) $value < $opts['min'] ) {
			return 'below';
		}
		return (float) $value > $opts['max'] ? 'above' : null;
	}
}
