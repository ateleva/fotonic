<?php
/**
 * Plugin Name:       Eleva CRM for Photographers
 * Plugin URI:        https://eleva.alessandrobonacina.com/progetto/eleva-crm-per-fotografi/
 * Description:       CRM and workflow manager for photographers: clients, services, works, payments, encrypted vault for PII, and calendar view.
 * Version:           1.8.7.14
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Alessandro Bonacina
 * Author URI:        https://eleva.alessandrobonacina.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       eleva-crm-for-photographers
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'FOTONIC_VERSION', '1.8.7.14' );
define( 'FOTONIC_DIR', plugin_dir_path( __FILE__ ) );
define( 'FOTONIC_URL', plugin_dir_url( __FILE__ ) );

require_once FOTONIC_DIR . 'includes/class-i18n.php';
require_once FOTONIC_DIR . 'includes/class-html-cleaner.php';
require_once FOTONIC_DIR . 'includes/class-activator.php';
require_once FOTONIC_DIR . 'includes/class-cpt-registry.php';
require_once FOTONIC_DIR . 'includes/class-memory-card-cpt.php';
require_once FOTONIC_DIR . 'includes/class-memory-card-sync.php';
require_once FOTONIC_DIR . 'includes/class-backup-loc-cpt.php';
require_once FOTONIC_DIR . 'includes/class-uploads.php';
require_once FOTONIC_DIR . 'includes/class-record-uid.php';
require_once FOTONIC_DIR . 'includes/class-record-rev.php';
require_once FOTONIC_DIR . 'includes/class-backup-registry.php';
require_once FOTONIC_DIR . 'includes/class-crypto.php';
require_once FOTONIC_DIR . 'includes/class-totp.php';
require_once FOTONIC_DIR . 'includes/class-vault.php';
require_once FOTONIC_DIR . 'includes/class-vault-attempts.php';
require_once FOTONIC_DIR . 'includes/class-vault-fingerprint.php';
require_once FOTONIC_DIR . 'includes/class-file-crypt.php';
require_once FOTONIC_DIR . 'includes/class-work-files.php';
require_once FOTONIC_DIR . 'includes/class-private-media.php';
require_once FOTONIC_DIR . 'includes/class-field-crypt.php';
require_once FOTONIC_DIR . 'includes/class-titles.php';
require_once FOTONIC_DIR . 'includes/class-vault-fields.php';
require_once FOTONIC_DIR . 'includes/class-vault-fields-repo.php';
require_once FOTONIC_DIR . 'includes/class-vault-encrypt-existing.php';
require_once FOTONIC_DIR . 'includes/class-vault-mailer.php';
require_once FOTONIC_DIR . 'includes/class-backup-keys.php';
require_once FOTONIC_DIR . 'includes/class-backup-cipher.php';
require_once FOTONIC_DIR . 'includes/class-backup-archive.php';
require_once FOTONIC_DIR . 'includes/class-rest-access.php';
require_once FOTONIC_DIR . 'includes/class-restore-splitter.php';
require_once FOTONIC_DIR . 'includes/class-restore-upload.php';
require_once FOTONIC_DIR . 'includes/class-restore-reader.php';
require_once FOTONIC_DIR . 'includes/class-restore-matcher.php';
require_once FOTONIC_DIR . 'includes/class-restore-preview.php';
require_once FOTONIC_DIR . 'includes/class-restore-idmap.php';
require_once FOTONIC_DIR . 'includes/class-restore-repo.php';
require_once FOTONIC_DIR . 'includes/class-restore-files.php';
require_once FOTONIC_DIR . 'includes/class-restore-wipe.php';
require_once FOTONIC_DIR . 'includes/class-restore-writer.php';
require_once FOTONIC_DIR . 'includes/class-restore-job.php';
require_once FOTONIC_DIR . 'includes/class-restore-rest-api.php';
require_once FOTONIC_DIR . 'includes/class-trash.php';
require_once FOTONIC_DIR . 'includes/class-trash-rest-api.php';
require_once FOTONIC_DIR . 'includes/class-payments.php';
require_once FOTONIC_DIR . 'includes/class-lead-sources.php';
require_once FOTONIC_DIR . 'includes/class-input-check.php';
require_once FOTONIC_DIR . 'includes/class-input-guard.php';
require_once FOTONIC_DIR . 'includes/class-rest-api.php';
require_once FOTONIC_DIR . 'includes/class-whats-new.php';
require_once FOTONIC_DIR . 'includes/class-help.php';
require_once FOTONIC_DIR . 'includes/class-update-notice.php';
require_once FOTONIC_DIR . 'includes/class-memory-card-rest-api.php';
require_once FOTONIC_DIR . 'includes/class-backup-loc-rest-api.php';
require_once FOTONIC_DIR . 'includes/class-admin-page.php';
require_once FOTONIC_DIR . 'includes/class-meta-boxes.php';
require_once FOTONIC_DIR . 'includes/class-site-health.php';

register_activation_hook( __FILE__, [ 'Fotonic_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'Fotonic_Activator', 'deactivate' ] );

add_action( 'init', [ 'Fotonic_i18n', 'load' ], 1 );
add_action( 'init', [ 'Fotonic_CPT_Registry', 'register' ] );
add_action( 'init', [ 'Fotonic_CPT_Registry', 'ensure_payment_terms' ], 20 );
add_action( 'init', [ 'Fotonic_Memory_Card_CPT', 'register' ] );
add_action( 'init', [ 'Fotonic_Memory_Card_CPT', 'ensure_card_status_terms' ], 20 );
add_action( 'init', [ 'Fotonic_Backup_Loc_CPT', 'register' ] );
add_action( 'rest_api_init', [ 'Fotonic_REST_API', 'register_routes' ] );
// Numbers, texts, dates and times that cannot be saved as written are refused before the handlers.
Fotonic_Input_Guard::init();
add_action( 'rest_api_init', [ 'Fotonic_Memory_Card_REST_API', 'register_routes' ] );
add_action( 'rest_api_init', [ 'Fotonic_Backup_Loc_REST_API', 'register_routes' ] );
add_action( 'rest_api_init', [ 'Fotonic_Restore_REST_API', 'register_routes' ] );
add_action( 'rest_api_init', [ 'Fotonic_Trash_REST_API', 'register_routes' ] );
// A record of the plugin leaves the Bin with the status it had, not as a draft (WordPress default).
add_filter( 'wp_untrash_post_status', [ 'Fotonic_Trash', 'untrash_status' ], 10, 3 );
add_action( 'fotonic_restore_cleanup', [ 'Fotonic_Restore_Reader', 'cleanup_all' ] );
add_action( 'rest_api_init', [ 'Fotonic_Whats_New', 'register_routes' ] );
add_action( 'rest_api_init', [ 'Fotonic_Help', 'register_routes' ] );
add_action( 'admin_init', [ 'Fotonic_Backup_Registry', 'maybe_run_audit' ] );
add_action( 'admin_init', [ 'Fotonic_Record_Uid', 'maybe_backfill' ] );
add_action( 'wp_after_insert_post', [ 'Fotonic_Record_Uid', 'on_insert' ], 10, 2 );
add_filter( 'site_status_tests', [ 'Fotonic_Site_Health', 'register_test' ] );
Fotonic_Private_Media::init();
add_action( 'admin_menu', [ 'Fotonic_Admin_Page', 'add_menu' ] );
add_action( 'admin_enqueue_scripts', [ 'Fotonic_Admin_Page', 'enqueue_assets' ] );
add_action( 'all_admin_notices', [ 'Fotonic_Admin_Page', 'suppress_notices' ], PHP_INT_MAX );

// Meta box registration and save hooks.
add_action( 'add_meta_boxes', [ 'Fotonic_Meta_Boxes', 'register' ] );
add_action( 'admin_enqueue_scripts', [ 'Fotonic_Meta_Boxes', 'enqueue_meta_assets' ] );
add_action( 'save_post_ftnc_customer', [ 'Fotonic_Meta_Boxes', 'save_customer' ], 10, 2 );
add_action( 'save_post_ftnc_service',  [ 'Fotonic_Meta_Boxes', 'save_service' ],  10, 2 );
add_action( 'save_post_ftnc_work',     [ 'Fotonic_Meta_Boxes', 'save_work' ],     10, 2 );
add_action( 'save_post_ftnc_work',     [ 'Fotonic_Meta_Boxes', 'auto_assign_payment_status' ], 20, 1 );
add_action( 'ftnc_after_save_work',    [ 'Fotonic_Meta_Boxes', 'sync_memory_card_statuses' ], 10, 2 );
// The link of a memory card to its active work is rebuilt on demand: it is not part of a backup.
add_filter( 'ftnc_backup_derived_meta', [ 'Fotonic_Memory_Card_Sync', 'derived_meta' ] );
add_filter( 'ftnc_backup_derived_meta', [ 'Fotonic_Record_Rev', 'derived_meta' ] );
// (The customer search filters on posts_search/posts_join/posts_distinct are gone: titles may be encrypted, so Fotonic_Titles searches in PHP.)

// Force a vault re-unlock on each WP login session change: clear the session
// cookie on login and logout so a fresh login always requires password + OTP.
add_action( 'wp_login',  [ 'Fotonic_Vault', 'lock' ] );
add_action( 'wp_logout', [ 'Fotonic_Vault', 'lock' ] );
