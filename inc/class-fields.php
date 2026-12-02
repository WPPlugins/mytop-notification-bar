<?php
/**
 * Renders the individual form controls of the settings screen.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Renders the reusable form controls used by the settings sections.
 *
 * @since 1.0.0
 */
class Fields {

	/**
	 * Renders a toggle switch setting.
	 *
	 * @since 1.0.0
	 *
	 * @param string $name        The input name attribute.
	 * @param string $label       The toggle label.
	 * @param bool   $checked     Whether the toggle is on.
	 * @param string $description The description text.
	 * @param string $toggle_label Optional switch label.
	 * @param string $inline       Optional companion HTML.
	 */
	public function render_toggle_field( $name, $label, $checked, $description, $toggle_label = '', $inline = '' ) {
		echo '<div class="mytop-bar-field mytop-bar-field--toggle">';
		echo '<span class="mytop-bar-field-title">' . esc_html( $label ) . '</span>';
		echo '<div class="mytop-bar-field-control">';

		$toggle_text = $toggle_label ? $toggle_label : $label;

		printf(
			'<label class="mytop-bar-toggle"><input type="checkbox" name="%1$s" value="1"%2$s /><span class="mytop-bar-toggle-slider"></span><span class="mytop-bar-toggle-text">%3$s</span></label>',
			esc_attr( $name ),
			checked( $checked, true, false ),
			esc_html( $toggle_text )
		);

		if ( $inline ) {
			echo wp_kses( $inline, $this->subfield_allowed_html() );
		}

		if ( $description ) {
			echo '<p class="mytop-bar-field-desc">' . esc_html( $description ) . '</p>';
		}

		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders a labeled input setting.
	 *
	 * @since 1.0.0
	 *
	 * @param string $id          The input id.
	 * @param string $name        The input name attribute.
	 * @param string $label       The field label.
	 * @param string $value       The current value.
	 * @param string $description The description text.
	 * @param string $type        The input type.
	 * @param string $class_name Optional extra class.
	 * @param string $placeholder Optional placeholder.
	 * @param bool   $disabled    Whether the input is disabled.
	 * @param string $min         Optional minimum value for the input.
	 * @param string $max         Optional maximum value for the input.
	 * @param string $unit        Optional unit shown after the input.
	 */
	public function render_input_field( $id, $name, $label, $value, $description, $type = 'text', $class_name = '', $placeholder = '', $disabled = false, $min = '', $max = '', $unit = '' ) {
		echo '<div class="mytop-bar-field">';
		echo '<label class="mytop-bar-field-label" for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		echo '<div class="mytop-bar-field-control">';

		$placeholder_attr = $placeholder ? ' placeholder="' . esc_attr( $placeholder ) . '"' : '';
		$min_attr         = $min ? ' min="' . esc_attr( $min ) . '"' : '';
		$max_attr         = $max ? ' max="' . esc_attr( $max ) . '"' : '';

		printf(
			'<input id="%1$s" type="%2$s" name="%3$s" value="%4$s" class="%5$s"%6$s%7$s%8$s%9$s />',
			esc_attr( $id ),
			esc_attr( $type ),
			esc_attr( $name ),
			esc_attr( $value ),
			esc_attr( $class_name ),
			$placeholder_attr, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Value already passed through esc_attr().
			$disabled ? ' disabled' : '',
			$min_attr, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Value already passed through esc_attr().
			$max_attr // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Value already passed through esc_attr().
		);

		if ( $unit ) {
			echo '<span class="mytop-bar-input-unit">' . esc_html( $unit ) . '</span>';
		}

		if ( $description ) {
			echo '<p class="mytop-bar-field-desc">' . esc_html( $description ) . '</p>';
		}

		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders a color picker setting.
	 *
	 * @since 1.0.0
	 *
	 * @param string $id          The input id.
	 * @param string $name        The input name attribute.
	 * @param string $label       The field label.
	 * @param string $value       The current color.
	 */
	public function render_color_field( $id, $name, $label, $value ) {
		$design_locked = ( 'custom' !== mytop_bar_get_settings()['design_style'] );

		echo '<div class="mytop-bar-field mytop-bar-field--color">';
		echo '<label class="mytop-bar-field-label" for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		echo '<div class="mytop-bar-field-control">';

		printf(
			'<input type="text" id="%1$s" class="mytop-bar-color-picker" name="%2$s" value="%3$s" data-default-color="%3$s"%4$s />',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( $value ),
			$design_locked ? ' disabled' : ''
		);

		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders a vertical radio group setting.
	 *
	 * @since 1.0.0
	 *
	 * @param string $name        The input name attribute.
	 * @param string $label       The field label.
	 * @param string $description The description text.
	 * @param string $selected    The selected value.
	 * @param array  $options     The options as value => label.
	 * @param string $inline       Optional companion HTML.
	 */
	public function render_radio_field( $name, $label, $description, $selected, $options, $inline = '' ) {
		echo '<div class="mytop-bar-field">';
		echo '<span class="mytop-bar-field-label">' . esc_html( $label ) . '</span>';
		echo '<div class="mytop-bar-field-control">';

		echo '<div class="mytop-bar-radio-group" role="radiogroup" aria-label="' . esc_attr( $label ) . '">';

		foreach ( $options as $value => $option_label ) {
			printf(
				'<label class="mytop-bar-radio"><input type="radio" name="%1$s" value="%2$s"%3$s /><span class="mytop-bar-radio-mark" aria-hidden="true"></span><span class="mytop-bar-radio-label">%4$s</span></label>',
				esc_attr( $name ),
				esc_attr( $value ),
				checked( $selected, $value, false ),
				esc_html( $option_label )
			);
		}

		echo '</div>';

		if ( $inline ) {
			echo wp_kses( $inline, $this->subfield_allowed_html() );
		}

		if ( $description ) {
			echo '<p class="mytop-bar-field-desc">' . esc_html( $description ) . '</p>';
		}

		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders a select field.
	 *
	 * @since 1.0.0
	 *
	 * @param string $id          The select id.
	 * @param string $name        The select name attribute.
	 * @param string $label       The field label.
	 * @param string $value       The selected value.
	 * @param string $description The description text.
	 * @param array  $options     The options as value => label.
	 * @param string $inline       Optional companion HTML.
	 */
	public function render_select_field( $id, $name, $label, $value, $description, $options, $inline = '' ) {
		echo '<div class="mytop-bar-field">';
		echo '<label class="mytop-bar-field-label" for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		echo '<div class="mytop-bar-field-control">';

		echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';

		foreach ( $options as $option_value => $option_label ) {
			printf(
				'<option value="%1$s"%2$s>%3$s</option>',
				esc_attr( $option_value ),
				selected( $value, $option_value, false ),
				esc_html( $option_label )
			);
		}

		echo '</select>';

		if ( $inline ) {
			echo wp_kses( $inline, $this->subfield_allowed_html() );
		}

		if ( $description ) {
			echo '<p class="mytop-bar-field-desc">' . esc_html( $description ) . '</p>';
		}

		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders a theme selection card with a mini preview of the bar.
	 *
	 * The preview is a scaled-down version of the bar built from the theme's
	 * own design values, so what the user sees is what they get.
	 *
	 * @since 1.0.0
	 *
	 * @param string $slug     The theme slug.
	 * @param array  $preset   The theme preset data.
	 * @param string $selected The currently selected theme slug.
	 */
	public function render_theme_card( $slug, $preset, $selected ) {
		$values = isset( $preset['values'] ) ? $preset['values'] : array();

		$background = sanitize_hex_color( isset( $values['background'] ) ? $values['background'] : '#111111' );
		$gradient   = sanitize_hex_color( isset( $values['background_gradient_to'] ) ? $values['background_gradient_to'] : '' );
		$foreground = sanitize_hex_color( isset( $values['text_color'] ) ? $values['text_color'] : '#ffffff' );
		$btn_bg     = sanitize_hex_color( isset( $values['cta_btn_background'] ) ? $values['cta_btn_background'] : '#ffffff' );
		$btn_fg     = sanitize_hex_color( isset( $values['cta_btn_text'] ) ? $values['cta_btn_text'] : '#111111' );

		// A gradient pair becomes a subtle horizontal blend in the preview.
		$bar_background = $gradient ? "linear-gradient(100deg, {$background} 0%, {$gradient} 100%)" : $background;
		$bar_style      = "background:{$bar_background};color:{$foreground};";
		$btn_style      = "background:{$btn_bg};color:{$btn_fg};";

		printf( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- %4$s is intentional inline SVG.
			'<label class="mytop-bar-theme-card%1$s">' .
				'<input type="radio" name="mytop_bar_settings[design_style]" value="%2$s"%3$s />' .
				'<span class="mytop-bar-theme-radio" aria-hidden="true">%4$s</span>' .
				'<span class="mytop-bar-theme-name">%5$s</span>' .
				'<span class="mytop-bar-theme-visual">' .
					'<span class="mytop-bar-theme-bar" style="%6$s">' .
						'<span class="mytop-bar-theme-bar-text" style="color:%7$s">%8$s</span>' .
						'<span class="mytop-bar-theme-bar-btn" style="%9$s">%10$s</span>' .
					'</span>' .
				'</span>' .
			'</label>',
			checked( $selected, $slug, false ) ? ' is-selected' : '',
			esc_attr( $slug ),
			checked( $selected, $slug, false ),
			$this->theme_check_icon(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static dashicon, no user input.
			esc_html( isset( $preset['label'] ) ? $preset['label'] : $slug ),
			esc_attr( $bar_style ),
			esc_attr( $foreground ),
			esc_html__( 'Announcement', 'mytop-notification-bar' ),
			esc_attr( $btn_style ),
			esc_html__( 'Shop now', 'mytop-notification-bar' )
		);
	}

	/**
	 * Renders the Custom theme card.
	 *
	 * Sits apart from the ready-made themes because it is an action: picking it
	 * unlocks the color controls below the grid.
	 *
	 * @since 1.0.0
	 *
	 * @param string $selected The currently selected theme slug.
	 */
	public function render_custom_theme_card( $selected ) {
		$swatches = array( '#4f46e5', '#7c3aed', '#f1c40f', '#16a34a' );

		echo '<label class="mytop-bar-theme-card' . ( checked( $selected, 'custom', false ) ? ' is-selected' : '' ) . '">';
		echo '<input type="radio" name="mytop_bar_settings[design_style]" value="custom"' . checked( $selected, 'custom', false ) . ' />';
		echo '<span class="mytop-bar-theme-radio" aria-hidden="true">' . $this->theme_check_icon() . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme_check_icon() returns a static inline SVG.
		echo '<span class="mytop-bar-theme-name">' . esc_html__( 'Custom', 'mytop-notification-bar' ) . '</span>';
		echo '<span class="mytop-bar-theme-visual mytop-bar-theme-visual--custom">';
		echo '<span class="mytop-bar-theme-custom-swatches" aria-hidden="true">';

		foreach ( $swatches as $swatch ) {
			echo '<span class="mytop-bar-swatch" style="background:' . esc_attr( $swatch ) . '"></span>';
		}

		echo '</span>';
		echo '<span class="mytop-bar-theme-custom-note">' . esc_html__( 'Unlocks every color control', 'mytop-notification-bar' ) . '</span>';
		echo '</span>';
		echo '</label>';
	}

	/**
	 * Returns the circle checkmark shown on the selected theme card.
	 *
	 * @since 1.0.0
	 *
	 * @return string The inline SVG markup.
	 */
	public function theme_check_icon() {
		return '<span class="dashicons dashicons-yes mytop-bar-theme-check" aria-hidden="true"></span>';
	}

	/**
	 * Allowed HTML for companion sub-field controls.
	 *
	 * The toggle, radio and select helpers escape every value themselves, so a
	 * narrow allowlist is enough. wp_kses_post() would strip form controls such
	 * as <input> and remove these fields from the page.
	 *
	 * @since 1.0.0
	 *
	 * @return array Allowed elements and attributes.
	 */
	public function subfield_allowed_html() {
		return array(
			'div'   => array( 'class' => true ),
			'span'  => array( 'class' => true ),
			'label' => array(
				'class' => true,
				'for'   => true,
			),
			'input' => array(
				'class'       => true,
				'id'          => true,
				'type'        => true,
				'name'        => true,
				'value'       => true,
				'min'         => true,
				'max'         => true,
				'checked'     => true,
				'disabled'    => true,
				'placeholder' => true,
			),
		);
	}
}
