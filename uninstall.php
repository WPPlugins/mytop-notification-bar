<?php
/**
 * Uninstall handler.
 *
 * Runs only when the plugin is deleted from the Plugins screen.
 *
 * @package MyTopNotificationBar
 */

// Exit if uninstall is not called from WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$mytop_settings = get_option( 'mytop_bar_settings' );

if ( ! is_array( $mytop_settings ) || empty( $mytop_settings['delete_data'] ) ) {
	return;
}

delete_option( 'mytop_bar_settings' );
delete_option( 'mytop_bar_activated_at' );
delete_option( 'mytop_bar_review_pref' );
delete_transient( 'mytop_bar_reset_notice' );
delete_transient( 'mytop_bar_import_message' );
