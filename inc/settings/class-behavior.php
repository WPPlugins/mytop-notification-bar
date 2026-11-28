<?php
/**
 * The Behavior settings tab.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Renders the fields of the Behavior tab.
 *
 * @since 1.0.0
 */
class Behavior {

	/**
	 * The form control renderer.
	 *
	 * @since 1.0.0
	 * @var Fields
	 */
	private $fields;

	/**
	 * Sets up the tab renderer.
	 *
	 * @since 1.0.0
	 *
	 * @param Fields $fields The form control renderer.
	 */
	public function __construct( Fields $fields ) {
		$this->fields = $fields;
	}

	/**
	 * Renders the behavior fields.
	 *
	 * @since 1.0.0
	 */
	public function render_behavior_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_toggle_field(
			'mytop_bar_settings[dismissible]',
			__( 'Show Close button', 'mytop-notification-bar' ),
			$settings['dismissible'],
			__( 'Show the little cross so visitors can hide the bar.', 'mytop-notification-bar' ),
			__( 'Enable Close button', 'mytop-notification-bar' )
		);

		$this->fields->render_radio_field(
			'mytop_bar_settings[dismiss_type]',
			__( 'Hide after closing', 'mytop-notification-bar' ),
			__( 'How long the bar stays hidden once a visitor closes it.', 'mytop-notification-bar' ),
			$settings['dismiss_type'],
			array(
				'permanent' => __( 'Forever (1 year)', 'mytop-notification-bar' ),
				'days'      => __( 'For a set number of days', 'mytop-notification-bar' ),
			),
			'<span class="mytop-bar-subfield">' .
				'<label class="mytop-bar-subfield-label" for="mytop-dismiss-days">' . esc_html__( 'Hide for', 'mytop-notification-bar' ) . '</label>' .
				'<input id="mytop-dismiss-days" type="number" min="1" max="365" class="small-text" name="mytop_bar_settings[dismiss_days]" value="' . esc_attr( absint( $settings['dismiss_days'] ) ) . '"' . ( 'days' !== $settings['dismiss_type'] ? ' disabled' : '' ) . ' />' .
				'<span class="mytop-bar-subfield-unit">' . esc_html__( 'day(s)', 'mytop-notification-bar' ) . '</span>' .
			'</span>'
		);

		$this->fields->render_select_field(
			'mytop-animation',
			'mytop_bar_settings[bar_animation]',
			__( 'Entrance animation', 'mytop-notification-bar' ),
			$settings['bar_animation'],
			__( 'Animate the bar as it first appears.', 'mytop-notification-bar' ),
			array(
				'none'  => __( 'Default (none)', 'mytop-notification-bar' ),
				'fade'  => __( 'Fade in', 'mytop-notification-bar' ),
				'slide' => __( 'Slide in', 'mytop-notification-bar' ),
				'drop'  => __( 'Drop in', 'mytop-notification-bar' ),
			)
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[sticky]',
			__( 'Sticky bar', 'mytop-notification-bar' ),
			$settings['sticky'],
			__( 'Pin the bar so it stays on screen while the visitor scrolls.', 'mytop-notification-bar' ),
			__( 'Enable sticky bar', 'mytop-notification-bar' )
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[display_on_scroll]',
			__( 'Display after scrolling', 'mytop-notification-bar' ),
			$settings['display_on_scroll'],
			__( 'Display the bar on scrolls down, and hide on scroll up.', 'mytop-notification-bar' ),
			__( 'Display on scroll', 'mytop-notification-bar' ),
			'<span class="mytop-bar-subfield">' .
				'<label class="mytop-bar-subfield-label" for="mytop-scroll-offset">' . esc_html__( 'After', 'mytop-notification-bar' ) . '</label>' .
				'<input id="mytop-scroll-offset" type="number" min="0" max="5000" class="small-text" name="mytop_bar_settings[display_scroll_offset]" value="' . esc_attr( absint( $settings['display_scroll_offset'] ) ) . '"' . ( ! $settings['display_on_scroll'] ? ' disabled' : '' ) . ' />' .
				'<span class="mytop-bar-subfield-unit">' . esc_html__( 'px', 'mytop-notification-bar' ) . '</span>' .
			'</span>'
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[hide_on_mobile]',
			__( 'Hide on mobile devices', 'mytop-notification-bar' ),
			$settings['hide_on_mobile'],
			__( 'Hide the bar on phones and other small screens.', 'mytop-notification-bar' ),
			__( 'Hide on small screens', 'mytop-notification-bar' ),
			'<span class="mytop-bar-subfield">' .
				'<label class="mytop-bar-subfield-label" for="mytop-hide-width">' . esc_html__( 'Hide below', 'mytop-notification-bar' ) . '</label>' .
				'<input id="mytop-hide-width" type="number" min="320" max="1400" class="small-text" name="mytop_bar_settings[hide_screen_width]" value="' . esc_attr( absint( $settings['hide_screen_width'] ) ) . '"' . ( ! $settings['hide_on_mobile'] ? ' disabled' : '' ) . ' />' .
				'<span class="mytop-bar-subfield-unit">' . esc_html__( 'px', 'mytop-notification-bar' ) . '</span>' .
			'</span>'
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[close_on_cta]',
			__( 'Close bar when the button link is clicked', 'mytop-notification-bar' ),
			$settings['close_on_cta'],
			__( 'Hide the bar when a visitor clicks your button or link.', 'mytop-notification-bar' ),
			__( 'Close on click', 'mytop-notification-bar' )
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[reopen_button]',
			__( 'Show a reopen button', 'mytop-notification-bar' ),
			$settings['reopen_button'],
			__( 'Let visitors bring the bar back with a small button after closing it.', 'mytop-notification-bar' ),
			__( 'Enable reopen button', 'mytop-notification-bar' )
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[auto_close]',
			__( 'Auto-close the bar', 'mytop-notification-bar' ),
			$settings['auto_close'],
			__( 'Automatically hide the bar a few seconds after it appears.', 'mytop-notification-bar' ),
			__( 'Enable auto-close', 'mytop-notification-bar' ),
			'<span class="mytop-bar-subfield">' .
				'<label class="mytop-bar-subfield-label" for="mytop-auto-close-seconds">' . esc_html__( 'After', 'mytop-notification-bar' ) . '</label>' .
				'<input id="mytop-auto-close-seconds" type="number" min="1" max="300" class="small-text" name="mytop_bar_settings[auto_close_seconds]" value="' . esc_attr( absint( $settings['auto_close_seconds'] ) ) . '"' . ( ! $settings['auto_close'] ? ' disabled' : '' ) . ' />' .
				'<span class="mytop-bar-subfield-unit">' . esc_html__( 'seconds', 'mytop-notification-bar' ) . '</span>' .
			'</span>'
		);
	}
}
