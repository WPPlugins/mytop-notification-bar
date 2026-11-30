<?php
/**
 * Functions the plugin no longer uses.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Checks whether the visitor already closed the current announcement.
 *
 * @since 1.0.3
 * @deprecated 1.0.4 The cookie is read in the browser now, so the server no longer decides this.
 *
 * @param array $settings Plugin settings.
 * @return bool
 */
function mytop_bar_is_dismissed_by_visitor( $settings ) {
	_deprecated_function( __FUNCTION__, '1.0.4' );

	if ( empty( $settings['dismissible'] ) || empty( $_COOKIE['mytop_bar_dismissed'] ) ) {
		return false;
	}

	$stored = sanitize_text_field( wp_unslash( $_COOKIE['mytop_bar_dismissed'] ) );

	return mytop_bar_dismiss_key( $settings ) === $stored;
}
