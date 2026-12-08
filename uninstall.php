<?php
/**
 * Fotonic Uninstall
 *
 * Fired when the plugin is deleted via the WordPress admin.
 * Removes all CPT posts, postmeta, taxonomy terms, options, and vault files.
 *
 * @package Fotonic
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Variables use the ftnc_ shorthand prefix, consistent with all plugin meta keys and CPT slugs.

// ---------------------------------------------------------------------------
// 1. Delete all custom post type posts (force delete — bypass trash).
// ---------------------------------------------------------------------------

$ftnc_post_types = array( 'ftnc_customer', 'ftnc_service', 'ftnc_work', 'ftnc_collaborator', 'ftnc_memory_card', 'ftnc_backup_loc' );

foreach ( $ftnc_post_types as $post_type ) {
	$ftnc_post_ids = get_posts( array(
		'post_type'      => $post_type,
		'post_status'    => 'any',
		'numberposts'    => -1,
		'fields'         => 'ids',
		'no_found_rows'  => true,
	) );

	foreach ( $ftnc_post_ids as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}
}

// ---------------------------------------------------------------------------
// 2. Remove orphaned postmeta (defensive — wp_delete_post should handle this,
//    but belt-and-suspenders for any postmeta that survived).
// ---------------------------------------------------------------------------

$ftnc_meta_prefixes = array(
	'_ftnc_people',
	'_ftnc_base_price',
	'_ftnc_notes',
	'_ftnc_event_date',
	'_ftnc_event_time_from',
	'_ftnc_event_time_to',
	'_ftnc_event_addresses',
	'_ftnc_customer_id',
	'_ftnc_owner_type',
	'_ftnc_owner_id',
	'_ftnc_work_services',
	'_ftnc_work_files',
	'_ftnc_total_price',
	'_ftnc_pay_model',
	'_ftnc_installments',
	'_ftnc_quick_notes',
	'_ftnc_color',
	'_ftnc_kanban_status',
	'_ftnc_collaborators',
	'_ftnc_memory_cards',
	'_ftnc_backup_done',
	'_ftnc_formatting_done',
	'_ftnc_storage_locations',
	'_ftnc_shots_taken',
	'_ftnc_shots_delivered',
	'_ftnc_video_gb',
	'_ftnc_video_minutes',
	'_ftnc_delivery_title',
	'_ftnc_delivery_url',
	'_ftnc_delivery_notes',
	'_ftnc_delivery_password',
	'_ftnc_delivery_expires',
	'_ftnc_deliveries',
	'_ftnc_loc_type',
	'_ftnc_loc_capacity',
	'_ftnc_loc_status',
	'_ftnc_loc_notes',
	'_ftnc_notifications',
	'_ftnc_uid',
	'_ftnc_rev',
);

foreach ( $ftnc_meta_prefixes as $ftnc_key ) {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Orphan postmeta cleanup in uninstall context; no caching needed.
	$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => $ftnc_key ), array( '%s' ) );
}

// ---------------------------------------------------------------------------
// 3. Delete taxonomy terms (ftnc_work_payment_status, ftnc_card_status).
// ---------------------------------------------------------------------------

foreach ( array( 'ftnc_work_payment_status', 'ftnc_card_status' ) as $ftnc_taxonomy ) {
	$ftnc_terms = get_terms( array(
		'taxonomy'   => $ftnc_taxonomy,
		'hide_empty' => false,
		'fields'     => 'ids',
	) );

	if ( is_array( $ftnc_terms ) ) {
		foreach ( $ftnc_terms as $ftnc_term_id ) {
			wp_delete_term( (int) $ftnc_term_id, $ftnc_taxonomy );
		}
	}
}

// ---------------------------------------------------------------------------
// 4. Delete plugin options.
// ---------------------------------------------------------------------------

$ftnc_options = array(
	'fotonic_vault_enabled',
	'fotonic_vault_salt',
	'fotonic_vault_totp_secret',
	'fotonic_vault_setup',
	'fotonic_vault_scheme',
	'fotonic_vault_wrap_pw',
	'fotonic_vault_salt_rec',
	'fotonic_vault_wrap_rec',
	'fotonic_vault_wrap_totp',
	'fotonic_vault_salt_phrase',
	'fotonic_vault_wrap_phrase',
	'fotonic_vault_pending',
	'fotonic_vault_pending_totp',
	'fotonic_vault_prf_devices',
	'fotonic_vault_recovery_ack',
	'fotonic_vault_attempt_lock',
	'fotonic_vault_epoch',
	'fotonic_vault_choice',
	'fotonic_vault_encrypt_job',
	'fotonic_vault_encrypt_version',
	'fotonic_vault_encrypt_lock',
	'fotonic_uid_backfill_done',
	'fotonic_server_secret_fallback',
	'fotonic_payment_types',
	'fotonic_pro_license_key',
	'fotonic_backup_pubkey',
	'fotonic_backup_wrap_priv',
	'fotonic_smtp_settings',
	'fotonic_whats_new_baseline',
);

foreach ( $ftnc_options as $ftnc_option ) {
	delete_option( $ftnc_option );
}

// Restore sessions: one option per open restore (temporary keys) and the list of them, plus its cron event.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name = %s",
		$wpdb->esc_like( 'fotonic_restore_s_' ) . '%',
		'fotonic_restore_sessions'
	)
);
delete_option( 'fotonic_restore_job' ); // The restore job (its undo journal lives in the post meta of the plugin's own records, removed with them).
wp_clear_scheduled_hook( 'fotonic_restore_cleanup' );
wp_clear_scheduled_hook( 'fotonic_work_files_purge' );
delete_option( 'ftnc_work_files_skipped' );
delete_option( 'ftnc_work_files_sweep' );

// The "What's new" entries each admin has closed.
delete_metadata( 'user', 0, 'fotonic_whats_new_dismissed', '', true );

// ---------------------------------------------------------------------------
// 5. Delete all fotonic transients (rate-limit counters, reencrypt lock).
//    Transient keys: fotonic_vault_attempts_credentials, fotonic_vault_attempts_recovery,
//    fotonic_vault_reset_code, fotonic_vault_reset_requests, fotonic_vault_reencrypt_lock.
//    The LIKE delete below covers all of them (and the totp-used markers).
// ---------------------------------------------------------------------------

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQLPlaceholders.LikeWildcardsInQuery
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_fotonic_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_fotonic_' ) . '%'
	)
);

// ---------------------------------------------------------------------------
// 6. Remove vault upload directory and its files.
//    Direct filesystem used intentionally: WP_Filesystem form-auth is not
//    available in uninstall context. Path is built from wp_upload_dir() with
//    no user input.
// ---------------------------------------------------------------------------

$ftnc_upload_dir = wp_upload_dir();
$ftnc_vault_dir  = $ftnc_upload_dir['basedir'] . '/fotonic/vault';
$ftnc_fotonic_dir = $ftnc_upload_dir['basedir'] . '/fotonic';

if ( is_dir( $ftnc_vault_dir ) ) {
	// Recursive deletion handles any subdirectories that may exist.
	$ftnc_items = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $ftnc_vault_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	foreach ( $ftnc_items as $ftnc_item ) {
		if ( $ftnc_item->isDir() ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
			rmdir( $ftnc_item->getPathname() );
		} else {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			unlink( $ftnc_item->getPathname() );
		}
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	rmdir( $ftnc_vault_dir );
}

// ---------------------------------------------------------------------------
// 6b. Remove the backup archive directory and its files (same rationale and
//     direct-filesystem approach as the vault directory above).
// ---------------------------------------------------------------------------

$ftnc_backups_dir = $ftnc_upload_dir['basedir'] . '/fotonic/backups';

if ( is_dir( $ftnc_backups_dir ) ) {
	$ftnc_backup_items = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $ftnc_backups_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	foreach ( $ftnc_backup_items as $ftnc_backup_item ) {
		if ( $ftnc_backup_item->isDir() ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
			rmdir( $ftnc_backup_item->getPathname() );
		} else {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			unlink( $ftnc_backup_item->getPathname() );
		}
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	rmdir( $ftnc_backups_dir );
}

// ---------------------------------------------------------------------------
// 6c. Remove the restore working folder (uploaded archives and working copies).
// ---------------------------------------------------------------------------

$ftnc_restore_dir = $ftnc_upload_dir['basedir'] . '/fotonic/restore';

if ( is_dir( $ftnc_restore_dir ) ) {
	$ftnc_restore_items = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $ftnc_restore_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	foreach ( $ftnc_restore_items as $ftnc_restore_item ) {
		if ( $ftnc_restore_item->isDir() ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
			rmdir( $ftnc_restore_item->getPathname() );
		} else {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			unlink( $ftnc_restore_item->getPathname() );
		}
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	rmdir( $ftnc_restore_dir );
}

// Remove the fotonic uploads parent directory only if now empty.
if ( is_dir( $ftnc_fotonic_dir ) && ! ( new FilesystemIterator( $ftnc_fotonic_dir ) )->valid() ) {
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	rmdir( $ftnc_fotonic_dir );
}
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
