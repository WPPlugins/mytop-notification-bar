<?php
/**
 * The conditions that decide whether the bar shows.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Parses a site-local datetime string into a real Unix timestamp.
 *
 * @since 1.0.0
 *
 * @param string $value A datetime string, e.g. "2026-11-30T16:17".
 * @return int Unix timestamp, or 0 when empty or invalid.
 */
function mytop_bar_parse_datetime( $value ) {
	if ( ! $value ) {
		return 0;
	}

	$date = date_create( $value, wp_timezone() );

	return $date ? $date->getTimestamp() : 0;
}

/**
 * Checks whether the bar is within its scheduled period.
 *
 * @since 1.0.0
 *
 * @param array $settings Plugin settings.
 * @return bool Whether the scheduled period is active.
 */
function mytop_bar_schedule_is_active( $settings ) {
	$now = time();

	if ( ! empty( $settings['schedule_enabled'] ) ) {
		$start_ts = mytop_bar_parse_datetime( $settings['schedule_start'] );

		if ( $start_ts && $now < $start_ts ) {
			return false;
		}

		$end_ts = mytop_bar_parse_datetime( $settings['schedule_end'] );

		if ( $end_ts && $now > $end_ts ) {
			return false;
		}
	}

	if ( 'hide_bar' === $settings['countdown_expiry'] && ! empty( $settings['countdown_enabled'] ) ) {
		$countdown_ts = mytop_bar_parse_datetime( $settings['countdown_end'] );

		if ( $countdown_ts && $now > $countdown_ts ) {
			return false;
		}
	}

	return true;
}

/**
 * Checks whether the bar is active on the current request.
 *
 * @since 1.0.0
 *
 * @return bool Whether the bar is active.
 */
function mytop_bar_is_active() {
	$settings = mytop_bar_get_settings();

	if ( ! $settings['enabled'] ) {
		return false;
	}

	if ( ! mytop_bar_schedule_is_active( $settings ) ) {
		return false;
	}

	if ( 'homepage' === $settings['show_on'] && ! is_front_page() ) {
		return false;
	}

	if ( 'pages' === $settings['show_on'] && ! mytop_bar_matches_pages( $settings ) ) {
		return false;
	}

	if ( 'logged_in' === $settings['visibility'] && ! is_user_logged_in() ) {
		return false;
	}

	if ( 'guests' === $settings['visibility'] && is_user_logged_in() ) {
		return false;
	}

	if ( 'roles' === $settings['visibility'] ) {
		$user_roles = wp_get_current_user()->roles;

		if ( empty( $user_roles ) || empty( array_intersect( $user_roles, (array) $settings['roles'] ) ) ) {
			return false;
		}
	}

	return true;
}

/**
 * Checks whether the current page is one of the pages picked in the settings.
 *
 * @since 1.0.0
 *
 * @param array $settings Plugin settings.
 * @return bool Whether the current page matches.
 */
function mytop_bar_matches_pages( $settings ) {
	if ( ! is_singular() ) {
		return false;
	}

	$pages = array_filter( array_map( 'absint', explode( ',', $settings['show_pages'] ) ) );

	return in_array( get_queried_object_id(), $pages, true );
}

/**
 * Returns the countdown timestamp, or zero when no countdown is set.
 *
 * @since 1.0.0
 *
 * @param array $settings Plugin settings.
 * @return int Unix timestamp of the countdown end, or 0.
 */
function mytop_bar_countdown_timestamp( $settings ) {
	if ( empty( $settings['countdown_enabled'] ) || empty( $settings['countdown_end'] ) ) {
		return 0;
	}

	return mytop_bar_parse_datetime( $settings['countdown_end'] );
}
