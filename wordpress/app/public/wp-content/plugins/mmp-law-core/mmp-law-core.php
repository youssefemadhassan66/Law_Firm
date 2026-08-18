<?php
/**
 * Plugin Name: MMP Law Core
 * Description: Structured firm content and settings for Mohamed Mahmoud & Partners.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: Mohamed Mahmoud & Partners
 * Text Domain: mmp-law-core
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package MMP_Law_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MMP_LAW_CORE_VERSION', '0.1.0' );
define( 'MMP_LAW_CORE_PATH', plugin_dir_path( __FILE__ ) );

require_once MMP_LAW_CORE_PATH . 'includes/class-mmp-law-core-content-types.php';
require_once MMP_LAW_CORE_PATH . 'includes/class-mmp-law-core-meta-boxes.php';
require_once MMP_LAW_CORE_PATH . 'includes/class-mmp-law-core-settings.php';

/**
 * Start the plugin after all plugins are loaded.
 */
function mmp_law_core_bootstrap() {
	load_plugin_textdomain( 'mmp-law-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );

	MMP_Law_Core_Content_Types::init();
	MMP_Law_Core_Meta_Boxes::init();
	MMP_Law_Core_Settings::init();
}
add_action( 'plugins_loaded', 'mmp_law_core_bootstrap' );

/**
 * Register routes before rewrite rules are flushed on activation.
 */
function mmp_law_core_activate() {
	MMP_Law_Core_Content_Types::register();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'mmp_law_core_activate' );

/**
 * Refresh rewrite rules when the plugin is deactivated.
 */
function mmp_law_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'mmp_law_core_deactivate' );
