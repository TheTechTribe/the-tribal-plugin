<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

define('THE_TRIBAL_PLUGIN_LOG_FILE_NAME', 'The-Tribal-Plugin.log');

if(!function_exists('the_tribal_plugin_str_contains')){
    function the_tribal_plugin_str_contains($haystack, $needle) {
        return $needle !== '' && mb_strpos($haystack, $needle) !== false;
    }
}

if(!function_exists('the_tribal_plugin_reset_download_status_start_end')){
    function the_tribal_plugin_reset_download_status_start_end()
    {
        \TheTribalPlugin\HealthStatus::get_instance()->importJobEnd([
            'action' => 'd',
        ]);
        \TheTribalPlugin\HealthStatus::get_instance()->importJobStart([
            'action' => 'd',
        ]);
    }
}

if(!function_exists('the_tribal_plugin_is_key_active')){
    function the_tribal_plugin_is_key_active()
    {
        $isActive = \TheTribalPlugin\HealthStatus::get_instance()->isActive([
            'action' => 'r',
        ]);

        if($isActive && $isActive == 1) {
            return true;
        }

        return false;
    }
}

if(!function_exists('the_tribal_plugin_set_key_active')){
    function the_tribal_plugin_set_key_active($active = 0)
    {
        \TheTribalPlugin\HealthStatus::get_instance()->isActive([
            'action' => 'u',
            'value' => $active,
        ]);
    }
}

/**
 * Soonest scheduled run of a cron hook (Unix timestamp), or false.
 */
function the_tribal_plugin_get_next_cron_time( $cron_name ){
	return wp_next_scheduled( $cron_name );
}

/**
 * Next scheduled import in the site's timezone. Uses wp_date() so PHP's default
 * timezone (which WordPress requires to stay UTC) is never changed.
 */
function the_tribal_plugin_get_next_cron_time_date() {
    $nextSchedule = the_tribal_plugin_get_next_cron_time('ttt_user_cron_hook');
    return ($nextSchedule) ? wp_date('d F Y h:i A', $nextSchedule) : '';
}

function the_tribal_plugin_start_import()
{
    \TheTribalPlugin\HealthStatus::get_instance()->importJobStart([
        'action' => 'u',
        'value' => date_i18n('Y/m/d H:i:s') . ' : Start'
    ]);
}

function the_tribal_plugin_end_import()
{
    \TheTribalPlugin\HealthStatus::get_instance()->importJobEnd([
        'action' => 'u',
        'value' => date_i18n('Y/m/d H:i:s') . ' : End'
    ]);
}

function the_tribal_plugin_last_download()
{
    \TheTribalPlugin\HealthStatus::get_instance()->lastDownload([
        'action' => 'u',
        'value' => date_i18n('Y/m/d H:i:s')
    ]);
}

function the_tribal_plugin_last_checked()
{
    \TheTribalPlugin\HealthStatus::get_instance()->lastChecked([
        'action' => 'u',
        'value' => date_i18n('Y/m/d H:i:s')
    ]);
}

function the_tribal_plugin_last_checked_status($code, $msg)
{
    \TheTribalPlugin\HealthStatus::get_instance()->lastCheckedStatus([
        'action' => 'u',
        'value' => date_i18n('Y/m/d H:i:s') .' : '. $code . ' : ' . $msg
    ]);
}

function the_tribal_plugin_log_return($ret = [])
{
    \TheTribalPlugin\HealthStatus::get_instance()->importLogReturnPost([
        'action' => 'u',
        'value' => $ret
    ]);
}

function the_tribal_plugin_import_job_via($via)
{
    \TheTribalPlugin\HealthStatus::get_instance()->importJobVia([
        'action' => 'u',
        'value' => date_i18n('Y/m/d H:i:s') . ' : ' . $via
    ]);
}

function the_tribal_plugin_verify_checked($code, $msg)
{
    \TheTribalPlugin\HealthStatus::get_instance()->verifyChecked([
        'action' => 'u',
        'value' => $code . ' : ' . $msg
    ]);
}

/**
 * Why the key is not active, from the last check (activation or import), or '' if unknown.
 */
function the_tribal_plugin_last_verify_error()
{
    $last = (string) \TheTribalPlugin\HealthStatus::get_instance()->verifyChecked();
    $parts = explode(' : ', $last, 2);

    return ( count($parts) === 2 && $parts[0] === 'error' ) ? $parts[1] : '';
}

function the_tribal_plugin_remove_in_db_options()
{
    global $wpdb;
    // Escape "_" (a LIKE wildcard) so only this plugin's "ttt_" options match, and delete through
    // delete_option() so the options cache (including persistent object caches) stays correct.
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- WordPress can't list options by prefix; runs once, on deactivation.
    $names = $wpdb->get_col( $wpdb->prepare(
        "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s",
        $wpdb->esc_like( 'ttt_' ) . '%'
    ) );
    foreach ( $names as $name ) {
        delete_option( $name );
    }
}

function the_tribal_plugin_init_cron_job()
{
    if ( ! wp_next_scheduled( 'ttt_user_cron_hook' ) ) {
		$scheduled = wp_schedule_event( time(), 'daily', 'ttt_user_cron_hook' );
		\TheTribalPlugin\Logger::get_instance()->log(
			$scheduled ? 'info' : 'error',
			'Plugin activated: daily import cron ' . ( $scheduled ? 'scheduled' : 'could not be scheduled' )
		);
	}
}

function the_tribal_plugin_remove_cron_job()
{
    $timestamp = wp_next_scheduled( 'ttt_user_cron_hook' );
    wp_unschedule_event( $timestamp, 'ttt_user_cron_hook' );

	wp_clear_scheduled_hook( 'ttt_user_cron_hook' );
}

function the_tribal_plugin_throw_general_error_msg()
{
    $general = \TheTribalPlugin\StatusVerbage::get_instance()->get('general_error');
    return $general['error'];
}

function the_tribal_plugin_get_api_verbage()
{
    return \TheTribalPlugin\StatusVerbage::get_instance()->get('api');
}

/**
 * Deletes the log folder and any legacy log files (THE_TRIBAL_PLUGIN_LOG_FILE_NAME) from older versions.
 */
function the_tribal_plugin_custom_logs_delete() {
    \TheTribalPlugin\Logger::get_instance()->deleteAll();
}

function the_tribal_plugin_allowed_admin_asset_include()
{
    $currentScreen = get_current_screen();
    $arrAllowedPage = ['toplevel_page_the-tribal-plugin'];
	
    if( in_array($currentScreen->base, $arrAllowedPage) && ! is_customize_preview() ){
        return true;
    }

}
