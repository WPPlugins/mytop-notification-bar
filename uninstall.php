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

/**
 * Removes the plugin data of one site.
 *
 * Only runs when that site opted in to deleting its data.
 */
function mytop_bar_uninstall_site_data() {
	$mytop_settings = get_option( 'mytop_bar_settings' );

	if ( ! is_array( $mytop_settings ) || empty( $mytop_settings['delete_data'] ) ) {
		return;
	}

	delete_option( 'mytop_bar_settings' );
	delete_option( 'mytop_bar_activated_at' );
	delete_option( 'mytop_bar_review_pref' );
	delete_transient( 'mytop_bar_reset_notice' );
	delete_transient( 'mytop_bar_import_message' );
	delete_transient( 'mytop_bar_save_message' );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $mytop_site_id ) {
		switch_to_blog( $mytop_site_id );
		mytop_bar_uninstall_site_data();
		restore_current_blog();
	}
} else {
	mytop_bar_uninstall_site_data();
}
