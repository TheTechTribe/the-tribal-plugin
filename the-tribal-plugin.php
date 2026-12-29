<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              thetechtribe.com
 * @since             0.1.0
 * @package           The_Tech_Tribe
 *
 * @wordpress-plugin
 * Plugin Name:       The Tribal Plugin
 * Plugin URI:        https://thetechtribe.com
 * Description:       This plugin is for members of The Tech Tribe to manage features such as Automated Blog Posting etc.
 * Version:           1.4.0
 * Author:            The Tech Tribe
 * Author URI:        https://thetechtribe.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       the-tech-tribe
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'THE_TRIBAL_PLUGIN_VERSION', '1.4.0' );

//date_default_timezone_set(wp_timezone_string());
/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-the-tribal-plugin-activator.php
 */
function the_tribal_plugin_activate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-the-tribal-plugin-activator.php';
	The_Tribal_Plugin_Activator::activate();
	
	the_tribal_plugin_init_cron_job();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-the-tribal-plugin-deactivator.php
 */
function the_tribal_plugin_deactivate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-the-tribal-plugin-deactivator.php';
	The_Tribal_Plugin_Deactivator::deactivate();

	the_tribal_plugin_remove_cron_job();
	the_tribal_plugin_custom_logs_delete();
}

register_activation_hook( __FILE__, 'the_tribal_plugin_activate' );
register_deactivation_hook( __FILE__, 'the_tribal_plugin_deactivate' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-the-tribal-plugin.php';

require plugin_dir_path( __FILE__ ) . 'helpers/utilities.php';

// TODO: remove in the next major version, together with the file.
require plugin_dir_path( __FILE__ ) . 'helpers/deprecated.php';

require_once plugin_dir_path(__FILE__) . '/vendor/autoload.php';

function the_tribal_plugin_get_plugin_dir(){
	return plugin_dir_path( __FILE__ );
}

/**
* get the plugin url path.
**/
function the_tribal_plugin_get_plugin_dir_url() {
	return plugin_dir_url( __FILE__ );
}

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function the_tribal_plugin_run() {

	$plugin = new The_Tribal_Plugin();
	$plugin->run();
	
	\TheTribalPlugin\WPMenu::get_instance()->init();
	\TheTribalPlugin\AjaxImportPost::get_instance()->init();
	\TheTribalPlugin\Logger::get_instance()->init();

}
add_action('init', 'the_tribal_plugin_run');
