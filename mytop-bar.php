<?php
/**
 * Loads the plugin files and starts the plugin up.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'MYTOP_BAR_PATH', plugin_dir_path( MYTOP_BAR_FILE ) );
define( 'MYTOP_BAR_URL', plugin_dir_url( MYTOP_BAR_FILE ) );

require_once MYTOP_BAR_PATH . 'inc/helpers/defaults.php';
require_once MYTOP_BAR_PATH . 'inc/helpers/presets.php';
require_once MYTOP_BAR_PATH . 'inc/helpers/conditions.php';
require_once MYTOP_BAR_PATH . 'inc/helpers/functions.php';
require_once MYTOP_BAR_PATH . 'inc/helpers/deprecated.php';
require_once MYTOP_BAR_PATH . 'inc/class-frontend.php';
require_once MYTOP_BAR_PATH . 'inc/class-embed.php';
require_once MYTOP_BAR_PATH . 'inc/class-fields.php';
require_once MYTOP_BAR_PATH . 'inc/settings/class-general.php';
require_once MYTOP_BAR_PATH . 'inc/settings/class-behavior.php';
require_once MYTOP_BAR_PATH . 'inc/settings/class-design.php';
require_once MYTOP_BAR_PATH . 'inc/settings/class-advanced.php';
require_once MYTOP_BAR_PATH . 'inc/class-settings.php';
require_once MYTOP_BAR_PATH . 'inc/class-actions.php';
require_once MYTOP_BAR_PATH . 'inc/class-admin.php';
require_once MYTOP_BAR_PATH . 'inc/class-review.php';

register_activation_hook( MYTOP_BAR_FILE, __NAMESPACE__ . '\\mytop_bar_activate' );
add_action( 'plugins_loaded', __NAMESPACE__ . '\\mytop_bar_init' );
