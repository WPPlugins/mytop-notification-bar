<?php
/**
 * The Design settings tab.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Renders the fields of the Design tab.
 *
 * @since 1.0.0
 */
class Design {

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
	 * Renders the theme selector as a visual card grid.
	 *
	 * Each ready-made theme is a card with a mini preview of the bar; the
	 * Custom card unlocks the color controls underneath.
	 *
	 * @since 1.0.0
	 */
	public function render_style_field() {
		$settings = mytop_bar_get_settings();
		$selected = isset( $settings['design_style'] ) ? $settings['design_style'] : 'classic';

		echo '<div class="mytop-bar-field mytop-bar-field--design">';
		echo '<span class="mytop-bar-field-label">' . esc_html__( 'Choose a theme', 'mytop-notification-bar' ) . '</span>';
		echo '<p class="mytop-bar-field-desc">' . esc_html__( 'Pick a ready-made look, or choose Custom to set every color yourself. The color controls stay locked to the theme until Custom is selected.', 'mytop-notification-bar' ) . '</p>';
		echo '<div class="mytop-bar-field-control">';
		echo '<div class="mytop-bar-theme-grid" role="radiogroup" aria-label="' . esc_attr__( 'Notification bar theme', 'mytop-notification-bar' ) . '">';

		foreach ( mytop_bar_design_presets() as $slug => $preset ) {
			$this->fields->render_theme_card( $slug, $preset, $selected );
		}

		$this->fields->render_custom_theme_card( $selected );

		echo '</div>';
		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders the color pickers for the whole bar.
	 *
	 * Grouped under the theme selector because a ready-made theme locks every
	 * one of these, and only the Custom theme lets them be edited.
	 *
	 * @since 1.0.0
	 */
	public function render_colors_field() {
		$settings = mytop_bar_get_settings();

		echo '<div class="mytop-bar-colors-grid">';

		$this->fields->render_color_field(
			'mytop-bg',
			'mytop_bar_settings[background]',
			__( 'Background color', 'mytop-notification-bar' ),
			$settings['background']
		);

		$this->fields->render_color_field(
			'mytop-bg-to',
			'mytop_bar_settings[background_gradient_to]',
			__( 'Gradient — to', 'mytop-notification-bar' ),
			$settings['background_gradient_to']
		);

		$this->fields->render_color_field(
			'mytop-text',
			'mytop_bar_settings[text_color]',
			__( 'Text color', 'mytop-notification-bar' ),
			$settings['text_color']
		);

		$this->fields->render_color_field(
			'mytop-close-color',
			'mytop_bar_settings[close_button_color]',
			__( 'Close button color', 'mytop-notification-bar' ),
			$settings['close_button_color']
		);

		$this->fields->render_color_field(
			'mytop-link',
			'mytop_bar_settings[link_color]',
			__( 'Link color', 'mytop-notification-bar' ),
			$settings['link_color']
		);

		$this->fields->render_color_field(
			'mytop-link-hover',
			'mytop_bar_settings[link_hover_color]',
			__( 'Link hover color', 'mytop-notification-bar' ),
			$settings['link_hover_color']
		);

		echo '<div class="mytop-bar-cta-styles">';

		$this->fields->render_color_field(
			'mytop-btn-bg',
			'mytop_bar_settings[cta_btn_background]',
			__( 'Button background color', 'mytop-notification-bar' ),
			$settings['cta_btn_background']
		);

		$this->fields->render_color_field(
			'mytop-btn-text',
			'mytop_bar_settings[cta_btn_text]',
			__( 'Button text color', 'mytop-notification-bar' ),
			$settings['cta_btn_text']
		);

		$this->fields->render_color_field(
			'mytop-btn-hover-bg',
			'mytop_bar_settings[cta_btn_hover_background]',
			__( 'Button color on hover', 'mytop-notification-bar' ),
			$settings['cta_btn_hover_background']
		);

		$this->fields->render_color_field(
			'mytop-btn-hover-text',
			'mytop_bar_settings[cta_btn_hover_text]',
			__( 'Button text color on hover', 'mytop-notification-bar' ),
			$settings['cta_btn_hover_text']
		);

		echo '</div>';

		$this->fields->render_color_field(
			'mytop-countdown-color',
			'mytop_bar_settings[countdown_color]',
			__( 'Countdown number color', 'mytop-notification-bar' ),
			$settings['countdown_color']
		);

		echo '<div class="mytop-bar-countdown-unit-fields' . ( 'boxed' === $settings['countdown_style'] ? '' : ' is-disabled' ) . '">';

		$this->fields->render_color_field(
			'mytop-countdown-unit-bg',
			'mytop_bar_settings[countdown_unit_background]',
			__( 'Countdown unit background', 'mytop-notification-bar' ),
			$settings['countdown_unit_background']
		);

		echo '</div>';

		echo '</div>';
	}

	/**
	 * Renders the non-color bar layout controls.
	 *
	 * @since 1.0.0
	 */
	public function render_bar_style_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_input_field(
			'mytop-text-size',
			'mytop_bar_settings[text_font_size]',
			__( 'Message text size', 'mytop-notification-bar' ),
			$settings['text_font_size'],
			__( 'Size of your message text in pixels, e.g. 16.', 'mytop-notification-bar' ),
			'number',
			'small-text',
			'',
			false,
			'1',
			'72',
			__( 'px', 'mytop-notification-bar' )
		);

		$this->fields->render_input_field(
			'mytop-bar-padding',
			'mytop_bar_settings[bar_padding]',
			__( 'Bar Padding', 'mytop-notification-bar' ),
			$settings['bar_padding'],
			__( 'Space around the bar content, e.g. 12px 24px.', 'mytop-notification-bar' ),
			'text',
			'small-text'
		);

		$this->fields->render_input_field(
			'mytop-bar-height',
			'mytop_bar_settings[bar_height]',
			__( 'Bar height', 'mytop-notification-bar' ),
			$settings['bar_height'],
			__( 'A minimum height for the bar in pixels, e.g. 60.', 'mytop-notification-bar' ),
			'number',
			'small-text',
			__( 'auto', 'mytop-notification-bar' ),
			false,
			'1',
			'600',
			__( 'px', 'mytop-notification-bar' )
		);

		$this->fields->render_select_field(
			'mytop-text-align',
			'mytop_bar_settings[text_align]',
			__( 'Text alignment', 'mytop-notification-bar' ),
			$settings['text_align'],
			__( 'Align the bar text and call to action.', 'mytop-notification-bar' ),
			array(
				'left'   => __( 'Left', 'mytop-notification-bar' ),
				'center' => __( 'Center (default)', 'mytop-notification-bar' ),
				'right'  => __( 'Right', 'mytop-notification-bar' ),
			)
		);

		$this->fields->render_select_field(
			'mytop-bar-shadow',
			'mytop_bar_settings[bar_shadow]',
			__( 'Bar shadow', 'mytop-notification-bar' ),
			$settings['bar_shadow'],
			__( 'Add a subtle shadow to lift the bar off the page.', 'mytop-notification-bar' ),
			array(
				'none'   => __( 'No shadow', 'mytop-notification-bar' ),
				'soft'   => __( 'Soft', 'mytop-notification-bar' ),
				'medium' => __( 'Medium', 'mytop-notification-bar' ),
				'strong' => __( 'Strong', 'mytop-notification-bar' ),
			)
		);
	}

	/**
	 * Renders the call to action button styling fields.
	 *
	 * @since 1.0.0
	 */
	public function render_cta_styles_field() {
		$settings = mytop_bar_get_settings();

		echo '<div class="mytop-bar-cta-styles">';

		$this->fields->render_input_field(
			'mytop-btn-padding',
			'mytop_bar_settings[cta_btn_padding]',
			__( 'Padding', 'mytop-notification-bar' ),
			$settings['cta_btn_padding'],
			__( 'Space inside the button, e.g. 8px 24px.', 'mytop-notification-bar' ),
			'text',
			'small-text'
		);

		$this->fields->render_input_field(
			'mytop-btn-radius',
			'mytop_bar_settings[cta_btn_radius]',
			__( 'Border Radius', 'mytop-notification-bar' ),
			$settings['cta_btn_radius'],
			__( 'How rounded the button corners are, e.g. 10px.', 'mytop-notification-bar' ),
			'text',
			'small-text'
		);

		$this->fields->render_select_field(
			'mytop-btn-weight',
			'mytop_bar_settings[cta_btn_weight]',
			__( 'Text boldness', 'mytop-notification-bar' ),
			$settings['cta_btn_weight'],
			__( 'How bold the button text is.', 'mytop-notification-bar' ),
			array(
				'400' => __( 'Normal (400)', 'mytop-notification-bar' ),
				'500' => __( 'Medium (500)', 'mytop-notification-bar' ),
				'600' => __( 'Semibold (600)', 'mytop-notification-bar' ),
				'700' => __( 'Bold (700)', 'mytop-notification-bar' ),
				'800' => __( 'Extrabold (800)', 'mytop-notification-bar' ),
			)
		);

		$this->fields->render_input_field(
			'mytop-btn-size',
			'mytop_bar_settings[cta_btn_font_size]',
			__( 'Font size', 'mytop-notification-bar' ),
			$settings['cta_btn_font_size'],
			__( 'Size of the button text in pixels, e.g. 15.', 'mytop-notification-bar' ),
			'number',
			'small-text',
			'',
			false,
			'1',
			'72',
			__( 'px', 'mytop-notification-bar' )
		);

		$this->fields->render_input_field(
			'mytop-close-size',
			'mytop_bar_settings[close_button_size]',
			__( 'Close button size', 'mytop-notification-bar' ),
			$settings['close_button_size'],
			__( 'Width and height of the close × icon in pixels.', 'mytop-notification-bar' ),
			'number',
			'small-text',
			'',
			false,
			'1',
			'96',
			__( 'px', 'mytop-notification-bar' )
		);

		echo '</div>';
	}

	/**
	 * Renders the countdown styling fields.
	 *
	 * @since 1.0.0
	 */
	public function render_countdown_style_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_select_field(
			'mytop-countdown-style',
			'mytop_bar_settings[countdown_style]',
			__( 'Layout', 'mytop-notification-bar' ),
			$settings['countdown_style'],
			__( 'Show the countdown as plain numbers or inside boxed tiles.', 'mytop-notification-bar' ),
			array(
				'inline' => __( 'Inline (00:00:00)', 'mytop-notification-bar' ),
				'boxed'  => __( 'Boxed tiles', 'mytop-notification-bar' ),
			)
		);

		$this->fields->render_input_field(
			'mytop-countdown-size',
			'mytop_bar_settings[countdown_font_size]',
			__( 'Font size', 'mytop-notification-bar' ),
			$settings['countdown_font_size'],
			__( 'Size of the countdown numbers in pixels. Leave empty to match the bar text.', 'mytop-notification-bar' ),
			'number',
			'small-text',
			'',
			false,
			'1',
			'72',
			__( 'px', 'mytop-notification-bar' )
		);

		echo '<div class="mytop-bar-countdown-unit-fields' . ( 'boxed' === $settings['countdown_style'] ? '' : ' is-disabled' ) . '">';

		$this->fields->render_input_field(
			'mytop-countdown-unit-pad',
			'mytop_bar_settings[countdown_unit_padding]',
			__( 'Unit padding', 'mytop-notification-bar' ),
			$settings['countdown_unit_padding'],
			__( 'Padding inside each tile, e.g. 4px 8px.', 'mytop-notification-bar' ),
			'text',
			'small-text'
		);

		$this->fields->render_input_field(
			'mytop-countdown-unit-radius',
			'mytop_bar_settings[countdown_unit_radius]',
			__( 'Unit border radius', 'mytop-notification-bar' ),
			$settings['countdown_unit_radius'],
			__( 'How rounded each tile should be, e.g. 8px.', 'mytop-notification-bar' ),
			'text',
			'small-text'
		);

		echo '</div>';
	}
}
