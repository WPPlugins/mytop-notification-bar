<?php
/**
 * Sanitizes and stores the plugin settings.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Sanitizes, validates and saves the plugin settings.
 *
 * @since 1.0.0
 */
class Settings {

	/**
	 * Saves submitted settings through the admin AJAX handler.
	 *
	 * @since 1.0.0
	 */
	public function save_settings() {
		check_ajax_referer( 'mytop_settings_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to change these settings.', 'mytop-notification-bar' ) ) );
		}

		$input = isset( $_POST['mytop_bar_settings'] ) ? wp_unslash( $_POST['mytop_bar_settings'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- Nonce verified above; every field is sanitised by sanitize() before saving.

		$result = $this->save( $input );

		if ( ! $result['success'] ) {
			wp_send_json_error( array( 'message' => $result['message'] ) );
		}

		wp_send_json_success( array( 'message' => $result['message'] ) );
	}

	/**
	 * Sanitizes, validates and stores submitted settings.
	 *
	 * Shared by the AJAX handler and the plain form post.
	 *
	 * @since 1.0.4
	 *
	 * @param array $input The submitted settings.
	 * @return array Whether the save succeeded, and the message to show.
	 */
	public function save( $input ) {
		$input = is_array( $input ) ? $input : array();
		$input = $this->complete_settings( $input );

		if ( ! $this->valid_import_payload( $input, mytop_bar_default_settings() ) ) {
			return array(
				'success' => false,
				'message' => __( 'Invalid data provided.', 'mytop-notification-bar' ),
			);
		}

		$error = $this->validate_settings( $input );

		if ( $error ) {
			return array(
				'success' => false,
				'message' => $error,
			);
		}

		$sanitized = $this->sanitize( $input );
		$saved     = update_option( 'mytop_bar_settings', $sanitized );

		// update_option() also returns false when nothing changed.
		if ( ! $saved && get_option( 'mytop_bar_settings' ) !== $sanitized ) {
			return array(
				'success' => false,
				'message' => __( 'Your settings could not be saved. Please try again.', 'mytop-notification-bar' ),
			);
		}

		return array(
			'success' => true,
			'message' => __( 'Your Settings saved successfully', 'mytop-notification-bar' ),
		);
	}

	/**
	 * Completes the submitted settings before they are saved.
	 *
	 * @since 1.0.0
	 *
	 * @param array $input The submitted settings.
	 * @return array The completed settings array.
	 */
	private function complete_settings( $input ) {
		$stored  = mytop_bar_get_settings();
		$toggles = array(
			'enabled',
			'cta_enabled',
			'cta_new_tab',
			'cta_nofollow',
			'cta_sponsored',
			'auto_close',
			'dismissible',
			'sticky',
			'hide_on_mobile',
			'display_on_scroll',
			'close_on_cta',
			'reopen_button',
			'schedule_enabled',
			'countdown_enabled',
			'delete_data',
		);

		foreach ( $toggles as $key ) {
			if ( ! isset( $input[ $key ] ) ) {
				$input[ $key ] = false;
			}
		}

		if ( ! isset( $input['roles'] ) ) {
			$input['roles'] = array();
		}

		return wp_parse_args( $input, $stored );
	}

	/**
	 * Validates the submitted settings before they are saved.
	 *
	 * @since 1.0.0
	 *
	 * @param array $input The submitted settings.
	 * @return string An error message, empty when the settings are valid.
	 */
	public function validate_settings( $input ) {
		// A timer with no end date never renders, so the setting is refused.
		if ( ! empty( $input['countdown_enabled'] ) ) {
			$countdown_end = $this->sanitize_datetime( isset( $input['countdown_end'] ) ? $input['countdown_end'] : '' );

			if ( '' === $countdown_end ) {
				return __( 'Add an end date and time for the countdown, or turn the countdown timer off.', 'mytop-notification-bar' );
			}
		}

		if ( empty( $input['schedule_enabled'] ) ) {
			return '';
		}

		$start = $this->sanitize_datetime( isset( $input['schedule_start'] ) ? $input['schedule_start'] : '' );
		$end   = $this->sanitize_datetime( isset( $input['schedule_end'] ) ? $input['schedule_end'] : '' );

		if ( $start && $end && mytop_bar_parse_datetime( $start ) > mytop_bar_parse_datetime( $end ) ) {
			return __( 'The schedule end date must be after the start date.', 'mytop-notification-bar' );
		}

		return '';
	}

	/**
	 * Whether an imported settings payload uses the expected value types.
	 *
	 * @since 1.0.0
	 *
	 * @param array $data  The decoded import payload.
	 * @param array $known The known setting keys and their defaults.
	 * @return bool True when every known value is of the expected type.
	 */
	public function valid_import_payload( $data, $known ) {
		foreach ( $data as $key => $value ) {
			if ( ! array_key_exists( $key, $known ) ) {
				continue;
			}

			if ( 'roles' === $key ) {
				if ( ! is_array( $value ) ) {
					return false;
				}

				foreach ( (array) $value as $role ) {
					if ( ! is_scalar( $role ) ) {
						return false;
					}
				}

				continue;
			}

			if ( ! is_scalar( $value ) ) {
				return false;
			}
		}

		return true;
	}

	/**
	 * Sanitizes the submitted settings.
	 *
	 * @since 1.0.0
	 *
	 * @param array $input Raw settings input.
	 * @return array Sanitized settings.
	 */
	public function sanitize( $input ) {
		$input    = is_array( $input ) ? $input : array();
		$defaults = mytop_bar_default_settings();
		$output   = wp_parse_args( $input, $defaults );

		$output['enabled']                  = ! empty( $input['enabled'] );
		$output['message']                  = wp_kses_post( $output['message'] );
		$output['cta_text']                 = sanitize_text_field( $output['cta_text'] );
		$output['cta_url']                  = esc_url_raw( $output['cta_url'] );
		$output['cta_style']                = in_array( $output['cta_style'], array( 'link', 'button', 'outline' ), true ) ? $output['cta_style'] : $defaults['cta_style'];
		$output['cta_enabled']              = ! empty( $input['cta_enabled'] );
		$output['cta_new_tab']              = ! empty( $input['cta_new_tab'] );
		$output['cta_nofollow']             = ! empty( $input['cta_nofollow'] );
		$output['cta_sponsored']            = ! empty( $input['cta_sponsored'] );
		$output['cta_btn_background']       = $this->sanitize_color( $output['cta_btn_background'], $defaults['cta_btn_background'] );
		$output['cta_btn_text']             = $this->sanitize_color( $output['cta_btn_text'], $defaults['cta_btn_text'] );
		$output['cta_btn_hover_background'] = $this->sanitize_color( $output['cta_btn_hover_background'], $defaults['cta_btn_hover_background'] );
		$output['cta_btn_hover_text']       = $this->sanitize_color( $output['cta_btn_hover_text'], $defaults['cta_btn_hover_text'] );
		$output['cta_btn_padding']          = $this->sanitize_css_length( $output['cta_btn_padding'], $defaults['cta_btn_padding'] );
		$output['cta_btn_radius']           = $this->sanitize_css_length( $output['cta_btn_radius'], $defaults['cta_btn_radius'] );
		$output['cta_btn_weight']           = in_array( (string) $output['cta_btn_weight'], array( '400', '500', '600', '700', '800' ), true ) ? $output['cta_btn_weight'] : $defaults['cta_btn_weight'];
		$output['cta_btn_font_size']        = '' === $output['cta_btn_font_size'] ? '' : absint( $output['cta_btn_font_size'] );
		$output['close_button_size']        = $output['close_button_size'] ? absint( $output['close_button_size'] ) : 20;
		$output['position']                 = in_array( $output['position'], array( 'top', 'bottom' ), true ) ? $output['position'] : $defaults['position'];
		$output['background']               = $this->sanitize_color( $output['background'], $defaults['background'] );
		$output['background_gradient_to']   = $this->sanitize_color( $output['background_gradient_to'], $defaults['background_gradient_to'] );
		$output['text_color']               = $this->sanitize_color( $output['text_color'], $defaults['text_color'] );
		$output['link_color']               = $this->sanitize_color( $output['link_color'], $defaults['link_color'] );
		$output['link_hover_color']         = $this->sanitize_color( $output['link_hover_color'], $defaults['link_hover_color'] );
		$output['close_button_color']       = $this->sanitize_color( $output['close_button_color'], '' );
		$output['text_font_size']           = '' === $output['text_font_size'] ? '' : absint( $output['text_font_size'] );
		$output['bar_padding']              = $this->sanitize_css_length( $output['bar_padding'], $defaults['bar_padding'] );
		$output['bar_height']               = '' === $output['bar_height'] ? '' : absint( $output['bar_height'] );
		$output['bar_animation']            = in_array( $output['bar_animation'], array( 'none', 'fade', 'slide', 'drop' ), true ) ? $output['bar_animation'] : $defaults['bar_animation'];
		$output['text_align']               = in_array( $output['text_align'], array( 'left', 'center', 'right' ), true ) ? $output['text_align'] : $defaults['text_align'];
		$output['design_style']             = in_array( $output['design_style'], array( 'classic', 'light', 'modern', 'dark', 'promo', 'success', 'gradient', 'custom' ), true ) ? $output['design_style'] : $defaults['design_style'];
		$output['auto_close']               = ! empty( $input['auto_close'] );
		$output['auto_close_seconds']       = $output['auto_close_seconds'] ? absint( $output['auto_close_seconds'] ) : $defaults['auto_close_seconds'];
		$output['auto_close_seconds']       = min( 300, max( 1, $output['auto_close_seconds'] ) );
		$output['bar_shadow']               = in_array( $output['bar_shadow'], array( 'none', 'soft', 'medium', 'strong' ), true ) ? $output['bar_shadow'] : $defaults['bar_shadow'];
		$output['custom_class']             = implode( ' ', array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $output['custom_class'] ) ) ) ) );
		$output['custom_id']                = sanitize_title( $output['custom_id'] );
		$output['dismissible']              = ! empty( $input['dismissible'] );
		$output['dismiss_type']             = in_array( $output['dismiss_type'], array( 'permanent', 'days' ), true ) ? $output['dismiss_type'] : $defaults['dismiss_type'];
		$output['dismiss_days']             = $output['dismiss_days'] ? min( 365, absint( $output['dismiss_days'] ) ) : $defaults['dismiss_days'];
		$output['sticky']                   = ! empty( $input['sticky'] );
		$output['hide_on_mobile']           = ! empty( $input['hide_on_mobile'] );
		$output['hide_screen_width']        = $output['hide_screen_width'] ? absint( $output['hide_screen_width'] ) : $defaults['hide_screen_width'];
		$output['hide_screen_width']        = min( 1400, max( 320, $output['hide_screen_width'] ) );
		$output['display_on_scroll']        = ! empty( $input['display_on_scroll'] );
		if ( isset( $output['display_scroll_offset'] ) && '' !== $output['display_scroll_offset'] ) {
			$output['display_scroll_offset'] = min( 5000, absint( $output['display_scroll_offset'] ) );
		} else {
			$output['display_scroll_offset'] = $defaults['display_scroll_offset'];
		}
		$output['close_on_cta']              = ! empty( $input['close_on_cta'] );
		$output['reopen_button']             = ! empty( $input['reopen_button'] );
		$output['show_on']                   = in_array( $output['show_on'], array( 'all', 'homepage', 'pages' ), true ) ? $output['show_on'] : $defaults['show_on'];
		$output['show_pages']                = preg_replace( '/[^0-9,]/', '', sanitize_text_field( $output['show_pages'] ) );
		$output['visibility']                = in_array( $output['visibility'], array( 'everyone', 'logged_in', 'guests', 'roles' ), true ) ? $output['visibility'] : $defaults['visibility'];
		$role_input                          = isset( $input['roles'] ) ? array_map( 'strval', (array) $input['roles'] ) : array();
		$output['roles']                     = array_values( array_intersect( $role_input, array_keys( wp_roles()->get_names() ) ) );
		$output['schedule_enabled']          = ! empty( $input['schedule_enabled'] );
		$output['schedule_start']            = $this->sanitize_datetime( $output['schedule_start'] );
		$output['schedule_end']              = $this->sanitize_datetime( $output['schedule_end'] );
		$output['countdown_enabled']         = ! empty( $input['countdown_enabled'] );
		$output['countdown_end']             = $this->sanitize_datetime( $output['countdown_end'] );
		$output['countdown_expiry']          = in_array( $output['countdown_expiry'], array( 'hide_bar', 'hide_countdown' ), true ) ? $output['countdown_expiry'] : 'hide_bar';
		$output['countdown_style']           = in_array( $output['countdown_style'], array( 'inline', 'boxed' ), true ) ? $output['countdown_style'] : 'boxed';
		$output['countdown_color']           = $output['countdown_color'] ? sanitize_hex_color( $output['countdown_color'] ) : '';
		$output['countdown_font_size']       = $output['countdown_font_size'] ? absint( $output['countdown_font_size'] ) : '';
		$output['countdown_unit_background'] = $output['countdown_unit_background'] ? sanitize_hex_color( $output['countdown_unit_background'] ) : '';
		$output['countdown_unit_padding']    = $this->sanitize_css_length( $output['countdown_unit_padding'], $defaults['countdown_unit_padding'] );
		$output['countdown_unit_radius']     = $this->sanitize_css_length( $output['countdown_unit_radius'], $defaults['countdown_unit_radius'] );
		$output['cta_position']              = in_array( $output['cta_position'], array( 'left', 'center', 'right', 'bottom' ), true ) ? $output['cta_position'] : 'right';
		$output['delete_data']               = ! empty( $input['delete_data'] );

		// Drop keys that are not part of the settings schema.
		return array_intersect_key( $output, $defaults );
	}

	/**
	 * Sanitizes a hex color value, falling back when invalid.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value    The submitted color.
	 * @param string $fallback The default color.
	 * @return string The sanitized color.
	 */
	private function sanitize_color( $value, $fallback ) {
		$color = sanitize_hex_color( $value );

		return ( $color ) ? $color : $fallback;
	}

	/**
	 * Sanitizes a datetime-local value, returning an empty string when it is invalid.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value The submitted value.
	 * @return string The sanitized value.
	 */
	private function sanitize_datetime( $value ) {
		// Seconds are dropped, so "2026-12-01T10:30:45" keeps its minutes.
		$value = substr( sanitize_text_field( $value ), 0, 16 );

		if ( '' === $value ) {
			return '';
		}

		$date = date_create( $value );

		if ( ! $date ) {
			return '';
		}

		return ( $date->format( 'Y-m-d\TH:i' ) === $value ) ? $value : '';
	}

	/**
	 * Sanitizes a CSS length value, dropping anything that is not a length.
	 *
	 * @since 1.0.0
	 *
	 * @param string $value    The submitted value.
	 * @param string $fallback The default value.
	 * @return string The sanitized value.
	 */
	private function sanitize_css_length( $value, $fallback ) {
		$tokens = preg_split( '/\s+/', trim( (string) $value ) );
		$clean  = array();

		foreach ( $tokens as $token ) {
			// A bare number is a pixel value, and zero is valid without a unit.
			if ( preg_match( '/^\d*\.?\d+$/', $token ) ) {
				$token = ( 0.0 === (float) $token ) ? '0' : $token . 'px';
			}

			if ( preg_match( '/^(?:0|(?:\d*\.?\d+)(?:px|em|rem|%|vh|vw|vmin|vmax))$/i', $token ) ) {
				$clean[] = $token;
			}
		}

		return ( $clean ) ? implode( ' ', $clean ) : $fallback;
	}
}
