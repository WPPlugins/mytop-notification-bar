<?php
/**
 * Plugin Name:       MyTop Notification Bar
 * Plugin URI:        https://mytopbar.com/
 * Description:       Add a notification bar to display announcement, notice and a countdown timer.
 * Author:            Jumedeen Khan
 * Author URI:        https://mytopbar.com/about/
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Version:           1.0.2
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       mytop-notification-bar
 * Domain Path:       /languages
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! defined( 'MYTOP_BAR_FILE' ) ) {
	define( 'MYTOP_BAR_FILE', __FILE__ );
}

define( 'MYTOP_BAR_VERSION', '1.0.2' );

require_once __DIR__ . '/mytop-bar.php';
