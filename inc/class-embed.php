<?php
/**
 * In-content placement of the bar.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Registers the [mytop_bar] shortcode and the notification bar block.
 *
 * Both entry points render the same markup from the same settings. The inline
 * bar shows the message, the button and the countdown only: dismissal,
 * scrolling, auto-close and the reopen button belong to the fixed bar.
 *
 * @since 1.0.0
 */
class Embed {

	/**
	 * Hooks the shortcode and block registration on init.
	 *
	 * @since 1.0.0
	 */
	public function register() {
		add_action( 'init', array( $this, 'register_embed' ) );
	}

	/**
	 * Registers the shortcode and the block.
	 *
	 * @since 1.0.0
	 */
	public function register_embed() {
		add_shortcode( 'mytop_bar', array( $this, 'render_shortcode' ) );

		// The editor assets are registered here so they can declare their own
		// dependencies and versions without a build step.
		wp_register_script(
			'mytop-bar-block-editor',
			MYTOP_BAR_URL . 'block/index.js',
			array( 'wp-block-editor', 'wp-blocks', 'wp-element', 'wp-i18n' ),
			MYTOP_BAR_VERSION,
			true
		);

		wp_register_style( 'mytop-bar-block-editor', MYTOP_BAR_URL . 'block/editor.css', array(), MYTOP_BAR_VERSION );

		wp_set_script_translations( 'mytop-bar-block-editor', 'mytop-notification-bar', MYTOP_BAR_PATH . 'languages' );

		register_block_type(
			MYTOP_BAR_PATH . 'block/block.json',
			array( 'render_callback' => array( $this, 'render_block' ) )
		);
	}

	/**
	 * Renders the bar for the [mytop_bar] shortcode.
	 *
	 * The shortcode takes no attributes: the settings screen is the only
	 * source of the message, the button and the countdown.
	 *
	 * @since 1.0.0
	 *
	 * @return string The bar markup, or an empty string.
	 */
	public function render_shortcode() {
		return $this->render();
	}

	/**
	 * Renders the bar for the block.
	 *
	 * @since 1.0.0
	 *
	 * @return string The bar markup, or an empty string.
	 */
	public function render_block() {
		$markup = $this->render();

		if ( '' === $markup ) {
			return '';
		}

		return '<div ' . get_block_wrapper_attributes() . '>' . $markup . '</div>';
	}

	/**
	 * Builds the inline bar markup.
	 *
	 * @since 1.0.0
	 *
	 * @return string The bar markup, or an empty string when the bar is off,
	 *                outside its schedule or hidden for this visitor.
	 */
	private function render() {
		if ( ! mytop_bar_is_active() ) {
			return '';
		}

		Frontend::enqueue();

		$args = array_merge( mytop_bar_get_settings(), array( 'inline' => true ) );

		ob_start();
		load_template( MYTOP_BAR_PATH . 'public/partials/mytop-bar-display.php', false, $args );

		return ob_get_clean();
	}
}
