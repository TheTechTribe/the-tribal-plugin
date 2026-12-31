<?php
/**
 * Old names of the plugin's functions, kept so custom code that uses them keeps working.
 * They work as before, and WordPress reports them as deprecated when WP_DEBUG is on.
 *
 * TODO: in the next major version, delete this file, its require in the-tribal-plugin.php
 * and tests/Unit/test-deprecated.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if ( ! defined( 'TTT_LOG_FILE_NAME' ) ) {
	define( 'TTT_LOG_FILE_NAME', THE_TRIBAL_PLUGIN_LOG_FILE_NAME ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Old name, kept for custom code.
}

/**
 * Report an old name as deprecated, then run its replacement.
 */
function the_tribal_plugin_deprecated( $old, $new, $args = [] ) {
	// TODO: check this is the version that ships the new names.
	_deprecated_function( esc_html( $old ), '1.4.1', esc_html( $new ) );

	return function_exists( $new ) ? call_user_func_array( $new, $args ) : null;
}

if ( ! function_exists( 'ttt_str_contains' ) ) {
	/** @deprecated Use the_tribal_plugin_str_contains(). */
	function ttt_str_contains( $haystack, $needle ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_str_contains', func_get_args() );
	}
}

if ( ! function_exists( 'tttResetDownloadStatusStartEnd' ) ) {
	/** @deprecated Use the_tribal_plugin_reset_download_status_start_end(). */
	function tttResetDownloadStatusStartEnd() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_reset_download_status_start_end', func_get_args() );
	}
}

if ( ! function_exists( 'tttIsKeyActive' ) ) {
	/** @deprecated Use the_tribal_plugin_is_key_active(). */
	function tttIsKeyActive() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_is_key_active', func_get_args() );
	}
}

if ( ! function_exists( 'tttSetKeyActive' ) ) {
	/** @deprecated Use the_tribal_plugin_set_key_active(). */
	function tttSetKeyActive( $active = 0 ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_set_key_active', func_get_args() );
	}
}

if ( ! function_exists( 'tttGetNextCronTime' ) ) {
	/** @deprecated Use the_tribal_plugin_get_next_cron_time(). */
	function tttGetNextCronTime( $cron_name ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_get_next_cron_time', func_get_args() );
	}
}

if ( ! function_exists( 'tttGetNextCronTimeDate' ) ) {
	/** @deprecated Use the_tribal_plugin_get_next_cron_time_date(). */
	function tttGetNextCronTimeDate() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_get_next_cron_time_date', func_get_args() );
	}
}

if ( ! function_exists( 'tttStartImport' ) ) {
	/** @deprecated Use the_tribal_plugin_start_import(). */
	function tttStartImport() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_start_import', func_get_args() );
	}
}

if ( ! function_exists( 'tttEndImport' ) ) {
	/** @deprecated Use the_tribal_plugin_end_import(). */
	function tttEndImport() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_end_import', func_get_args() );
	}
}

if ( ! function_exists( 'tttLastDownload' ) ) {
	/** @deprecated Use the_tribal_plugin_last_download(). */
	function tttLastDownload() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_last_download', func_get_args() );
	}
}

if ( ! function_exists( 'tttLastChecked' ) ) {
	/** @deprecated Use the_tribal_plugin_last_checked(). */
	function tttLastChecked() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_last_checked', func_get_args() );
	}
}

if ( ! function_exists( 'tttLastCheckedStatus' ) ) {
	/** @deprecated Use the_tribal_plugin_last_checked_status(). */
	function tttLastCheckedStatus( $code, $msg ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_last_checked_status', func_get_args() );
	}
}

if ( ! function_exists( 'tttLogReturn' ) ) {
	/** @deprecated Use the_tribal_plugin_log_return(). */
	function tttLogReturn( $ret = [] ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_log_return', func_get_args() );
	}
}

if ( ! function_exists( 'tttImportJobVia' ) ) {
	/** @deprecated Use the_tribal_plugin_import_job_via(). */
	function tttImportJobVia( $via ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_import_job_via', func_get_args() );
	}
}

if ( ! function_exists( 'tttVerifyChecked' ) ) {
	/** @deprecated Use the_tribal_plugin_verify_checked(). */
	function tttVerifyChecked( $code, $msg ) {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_verify_checked', func_get_args() );
	}
}

if ( ! function_exists( 'tttLastVerifyError' ) ) {
	/** @deprecated Use the_tribal_plugin_last_verify_error(). */
	function tttLastVerifyError() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_last_verify_error', func_get_args() );
	}
}

if ( ! function_exists( 'tttRemoveInDbOptions' ) ) {
	/** @deprecated Use the_tribal_plugin_remove_in_db_options(). */
	function tttRemoveInDbOptions() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_remove_in_db_options', func_get_args() );
	}
}

if ( ! function_exists( 'tttInitCronJob' ) ) {
	/** @deprecated Use the_tribal_plugin_init_cron_job(). */
	function tttInitCronJob() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_init_cron_job', func_get_args() );
	}
}

if ( ! function_exists( 'tttRemoveCronJob' ) ) {
	/** @deprecated Use the_tribal_plugin_remove_cron_job(). */
	function tttRemoveCronJob() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_remove_cron_job', func_get_args() );
	}
}

if ( ! function_exists( 'tttThrowGeneralErrorMsg' ) ) {
	/** @deprecated Use the_tribal_plugin_throw_general_error_msg(). */
	function tttThrowGeneralErrorMsg() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_throw_general_error_msg', func_get_args() );
	}
}

if ( ! function_exists( 'tttGetAPIVerbage' ) ) {
	/** @deprecated Use the_tribal_plugin_get_api_verbage(). */
	function tttGetAPIVerbage() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_get_api_verbage', func_get_args() );
	}
}

if ( ! function_exists( 'tttCustomLogsDelete' ) ) {
	/** @deprecated Use the_tribal_plugin_custom_logs_delete(). */
	function tttCustomLogsDelete() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_custom_logs_delete', func_get_args() );
	}
}

if ( ! function_exists( 'tttAllowedAdminAssetInclude' ) ) {
	/** @deprecated Use the_tribal_plugin_allowed_admin_asset_include(). */
	function tttAllowedAdminAssetInclude() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_allowed_admin_asset_include', func_get_args() );
	}
}

if ( ! function_exists( 'tttc_get_plugin_dir' ) ) {
	/** @deprecated Use the_tribal_plugin_get_plugin_dir(). */
	function tttc_get_plugin_dir() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_get_plugin_dir', func_get_args() );
	}
}

if ( ! function_exists( 'tttc_get_plugin_dir_url' ) ) {
	/** @deprecated Use the_tribal_plugin_get_plugin_dir_url(). */
	function tttc_get_plugin_dir_url() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_get_plugin_dir_url', func_get_args() );
	}
}

if ( ! function_exists( 'activate_the_tribal_plugin' ) ) {
	/** @deprecated Use the_tribal_plugin_activate(). */
	function activate_the_tribal_plugin() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_activate', func_get_args() );
	}
}

if ( ! function_exists( 'deactivate_the_tribal_plugin' ) ) {
	/** @deprecated Use the_tribal_plugin_deactivate(). */
	function deactivate_the_tribal_plugin() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_deactivate', func_get_args() );
	}
}

if ( ! function_exists( 'run_the_tribal_plugin' ) ) {
	/** @deprecated Use the_tribal_plugin_run(). */
	function run_the_tribal_plugin() {
		return the_tribal_plugin_deprecated( __FUNCTION__, 'the_tribal_plugin_run', func_get_args() );
	}
}

// These have no new name: the plugin no longer uses them.

if ( ! function_exists( 'tttCustomLogs' ) ) {
	/** @deprecated Use \TheTribalPlugin\Logger. */
	function tttCustomLogs( $log ) {
		the_tribal_plugin_deprecated( __FUNCTION__, '\TheTribalPlugin\Logger' );
		if ( is_scalar( $log ) ) {
			\TheTribalPlugin\Logger::get_instance()->info( (string) $log );
		} else {
			\TheTribalPlugin\Logger::get_instance()->info( 'data', ['data' => $log] );
		}
	}
}

if ( ! function_exists( 'tttc_get_plugin_details' ) ) {
	/** @deprecated Use get_plugin_data(). */
	function tttc_get_plugin_details() {
		// get_plugin_data() is normally loaded only in the admin.
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		return the_tribal_plugin_deprecated( __FUNCTION__, 'get_plugin_data', [ the_tribal_plugin_get_plugin_dir() . 'the-tribal-plugin.php' ] );
	}
}

if ( ! function_exists( 'ttt_init_client' ) ) {
	/** @deprecated Did nothing. */
	function ttt_init_client() {
		the_tribal_plugin_deprecated( __FUNCTION__, '' );
	}
}
