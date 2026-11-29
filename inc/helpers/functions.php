<?php
/**
 * Plugin helper functions and lifecycle hooks.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Returns the plugin settings merged with the defaults.
 *
 * @since 1.0.0
 *
 * @return array Plugin settings.
 */
function mytop_bar_get_settings() {
	$settings = wp_parse_args(
		get_option( 'mytop_bar_settings', array() ),
		mytop_bar_default_settings()
	);

	if ( 'custom' !== $settings['design_style'] ) {
		$presets = mytop_bar_design_presets();

		if ( isset( $presets[ $settings['design_style'] ] ) ) {
			$settings = wp_parse_args( $presets[ $settings['design_style'] ]['values'], $settings );
		}
	}

	return $settings;
}

/**
 * Builds a short key from the announcement content.
 *
 * The dismissal cookie stores this key, so a visitor who closed one message
 * still sees the next one.
 *
 * @since 1.0.1
 *
 * @param array $settings Plugin settings.
 * @return string Key for the current announcement.
 */
function mytop_bar_dismiss_key( $settings ) {
	$settings = wp_parse_args( (array) $settings, mytop_bar_default_settings() );

	$content = $settings['message'] . '|' . $settings['cta_text'] . '|' . $settings['cta_url'] . '|' . $settings['countdown_end'];

	return substr( md5( $content ), 0, 12 );
}

/**
 * Checks whether the visitor already closed the current announcement.
 *
 * @since 1.0.3
 *
 * @param array $settings Plugin settings.
 * @return bool
 */
function mytop_bar_is_dismissed_by_visitor( $settings ) {
	if ( empty( $settings['dismissible'] ) || empty( $_COOKIE['mytop_bar_dismissed'] ) ) {
		return false;
	}

	$stored = sanitize_text_field( wp_unslash( $_COOKIE['mytop_bar_dismissed'] ) );

	return mytop_bar_dismiss_key( $settings ) === $stored;
}

/**
 * Registers plugin default options on activation.
 *
 * @since 1.0.0
 */
function mytop_bar_activate() {
	if ( false === get_option( 'mytop_bar_settings' ) ) {
		add_option( 'mytop_bar_settings', mytop_bar_default_settings() );
	}

	Review::record_activation();
}

/**
 * Bootstraps the plugin controllers.
 *
 * @since 1.0.0
 */
function mytop_bar_init() {
	$frontend = new Frontend();
	$frontend->register();

	$embed = new Embed();
	$embed->register();

	if ( is_admin() ) {
		$admin = new Admin();
		$admin->register();

		$review = new Review();
		$review->register();
	}
}
