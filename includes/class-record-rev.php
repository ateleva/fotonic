<?php
/**
 * Save check: a change counter on each record.
 *
 * The reading returns it as `_rev`, a form sends it back with its save, and a save made on an old copy is refused with
 * 409 `ftnc_changed` before anything is written. A request without `_rev` saves as it always did (quick edits, an older
 * Pro, other clients) and still raises the counter. Not an atomic lock. Also used by Eleva CRM Pro.
 *
 * @package Fotonic
 */

defined( 'ABSPATH' ) || exit;

final class Fotonic_Record_Rev {

	const META = '_ftnc_rev';

	public static function get( int $post_id ): int {
		return (int) get_post_meta( $post_id, self::META, true );
	}

	/** Call after a write that changes a field a form sends back. */
	public static function bump( int $post_id ): void {
		update_post_meta( $post_id, self::META, self::get( $post_id ) + 1 );
	}

	/** The refusal to return before writing, or null when the save may go on. "Different", not "older": a restore can go back. */
	public static function conflict( int $post_id, array $body ): ?\WP_REST_Response {
		if ( ! isset( $body['_rev'] ) ) {
			return null;
		}
		$now = self::get( $post_id );
		if ( (int) $body['_rev'] === $now ) {
			return null;
		}
		return new \WP_REST_Response(
			array(
				'code'    => 'ftnc_changed',
				'message' => __( 'This was changed elsewhere. Nothing has been saved.', 'eleva-crm-for-photographers' ),
				'data'    => array( 'status' => 409, 'rev' => $now ),
			),
			409
		);
	}

	/** Filter `ftnc_backup_derived_meta`: a counter of this site only, never part of a backup. */
	public static function derived_meta( $keys ): array {
		$keys   = is_array( $keys ) ? $keys : array();
		$keys[] = self::META;
		return $keys;
	}
}
