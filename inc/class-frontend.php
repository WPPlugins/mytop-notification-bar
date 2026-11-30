<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Handles the frontend announcement bar.
 *
 * @since 1.0.0
 */
class Frontend {

	/**
	 * Whether the bar markup has already been output for this request.
	 *
	 * Prevents a double render when the top bar is served by the wp_footer
	 * fallback as well as wp_body_open.
	 *
	 * @since 1.0.0
	 * @var bool
	 */
	private $rendered = false;

	/**
	 * Registers frontend hooks.
	 *
	 * @since 1.0.0
	 */
	public function register() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_head', array( __CLASS__, 'print_dismiss_script' ), 1 );
		add_action( 'wp_body_open', array( $this, 'render_top_bar' ) );
		// Fallback for themes that do not call the wp_body_open hook.
		add_action( 'wp_footer', array( $this, 'render_top_bar' ) );
		add_action( 'wp_footer', array( $this, 'render_bottom_bar' ) );
	}

	/**
	 * Enqueues the frontend styles and scripts when the bar is active.
	 *
	 * Safe to call more than once. The inline bar reaches this after the head
	 * has been printed, so WordPress prints its styles late.
	 *
	 * @since 1.0.0
	 */
	public static function enqueue() {
		if ( ! mytop_bar_is_active() || wp_style_is( 'mytop-bar', 'enqueued' ) ) {
			return;
		}

		$settings = mytop_bar_get_settings();

		// Use the unminified assets while SCRIPT_DEBUG is on.
		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		wp_enqueue_style(
			'mytop-bar',
			MYTOP_BAR_URL . 'assets/css/mytop-bar' . $suffix . '.css',
			array(),
			MYTOP_BAR_VERSION
		);

		wp_add_inline_style( 'mytop-bar', self::inline_css( $settings ) );

		wp_enqueue_script(
			'mytop-bar',
			MYTOP_BAR_URL . 'assets/js/mytop-bar' . $suffix . '.js',
			array(),
			MYTOP_BAR_VERSION,
			true
		);

		wp_localize_script(
			'mytop-bar',
			'mytopBarL10n',
			array(
				'openLabel' => __( 'Open notification bar', 'mytop-notification-bar' ),
			)
		);
	}

	/**
	 * Hides the bar for a visitor who dismissed it before the page shows.
	 *
	 * Every visitor gets the same markup so pages stay cacheable. The cookie is
	 * read in the browser instead.
	 *
	 * @since 1.0.4
	 */
	public static function print_dismiss_script() {
		if ( ! mytop_bar_is_active() ) {
			return;
		}

		$settings = mytop_bar_get_settings();

		if ( empty( $settings['dismissible'] ) ) {
			return;
		}

		wp_print_inline_script_tag(
			sprintf(
				'( function () { try { var m = document.cookie.match( /(?:^|;\\s*)mytop_bar_dismissed=([^;]*)/ ); if ( m && decodeURIComponent( m[ 1 ] ) === %s ) { document.documentElement.classList.add( "mytop-bar-dismissed" ); } } catch ( e ) {} }() );',
				wp_json_encode( mytop_bar_dismiss_key( $settings ) )
			)
		);
	}

	/**
	 * Renders the bar when it is positioned at the top.
	 *
	 * Top bars are injected right after the opening body tag.
	 *
	 * @since 1.0.0
	 */
	public function render_top_bar() {
		if ( $this->rendered ) {
			return;
		}

		$settings = mytop_bar_get_settings();

		if ( 'top' !== $settings['position'] ) {
			return;
		}

		// Themes without the wp_body_open hook print the bar from wp_footer, so
		// the script has to move it to the top of the page.
		if ( ! did_action( 'wp_body_open' ) ) {
			$settings['fallback'] = true;
		}

		$this->render( $settings );
	}

	/**
	 * Renders the bar when it is positioned at the bottom.
	 *
	 * Bottom bars are injected at the end of the page markup.
	 *
	 * @since 1.0.0
	 */
	public function render_bottom_bar() {
		$settings = mytop_bar_get_settings();

		if ( 'bottom' !== $settings['position'] ) {
			return;
		}

		$this->render( $settings );
	}

	/**
	 * Loads the display template when the bar is active.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings Plugin settings.
	 */
	private function render( $settings ) {
		$this->rendered = true;

		if ( ! mytop_bar_is_active() ) {
			return;
		}

		load_template( MYTOP_BAR_PATH . 'public/partials/mytop-bar-display.php', false, $settings );
	}

	/**
	 * Builds the inline CSS for the bar colors.
	 *
	 * @since 1.0.0
	 *
	 * @param array $settings Plugin settings.
	 * @return string Inline CSS.
	 */
	private static function inline_css( $settings ) {
		$position = ( 'bottom' === $settings['position'] ) ? 'bottom: 0;' : 'top: 0;';
		$css      = '';

		$css .= '.mytop-bar{background:' . $settings['background'] . ';color:' . $settings['text_color'] . ';' . $position;

		if ( ! empty( $settings['text_font_size'] ) ) {
			$css .= 'font-size:' . absint( $settings['text_font_size'] ) . 'px;';
		}

		if ( ! empty( $settings['bar_padding'] ) ) {
			$css .= 'padding:' . $settings['bar_padding'] . ';';
		}

		if ( ! empty( $settings['bar_height'] ) ) {
			$css .= 'min-height:' . absint( $settings['bar_height'] ) . 'px;';
		}

		if ( 'center' !== $settings['text_align'] ) {
			$css .= 'text-align:' . $settings['text_align'] . ';';
		}

		$shadows = array(
			'soft'   => '0 2px 12px rgba( 0, 0, 0, 0.12 )',
			'medium' => '0 4px 18px rgba( 0, 0, 0, 0.18 )',
			'strong' => '0 8px 28px rgba( 0, 0, 0, 0.28 )',
		);

		if ( 'none' !== $settings['bar_shadow'] && isset( $shadows[ $settings['bar_shadow'] ] ) ) {
			$css .= 'box-shadow:' . $shadows[ $settings['bar_shadow'] ] . ';';
		}

		$css .= '}';

		if ( ! empty( $settings['background_gradient_to'] ) ) {
			$css .= '.mytop-bar{background:linear-gradient(135deg,' . $settings['background'] . ',' . $settings['background_gradient_to'] . ');}';
		}

		if ( 'center' !== $settings['text_align'] ) {
			$justify = ( 'right' === $settings['text_align'] ) ? 'flex-end' : 'flex-start';

			$css .= '.mytop-bar{justify-content:' . $justify . '}';
			$css .= '.mytop-bar-content{justify-content:' . $justify . '}';
			$css .= '.mytop-bar-message{text-align:' . $settings['text_align'] . '}';
		}

		$css .= '.mytop-bar a,.mytop-bar a.mytop-bar-link{color:' . $settings['link_color'] . '}';

		if ( ! empty( $settings['link_hover_color'] ) ) {
			$css .= '.mytop-bar a:hover,.mytop-bar a.mytop-bar-link:hover{color:' . $settings['link_hover_color'] . ';}';
		}

		if ( ! empty( $settings['close_button_color'] ) ) {
			$css .= '.mytop-bar .mytop-bar-close{color:' . $settings['close_button_color'] . ';}';
		}

		if ( ! empty( $settings['close_button_size'] ) ) {
			$css .= '.mytop-bar .mytop-bar-close-icon{width:' . absint( $settings['close_button_size'] ) . 'px;height:' . absint( $settings['close_button_size'] ) . 'px;}';
		}

		$is_btn = in_array( $settings['cta_style'], array( 'button', 'outline' ), true );

		if ( $is_btn ) {
			$css .= '.mytop-bar .mytop-bar-button{display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;line-height:1;padding:' . $settings['cta_btn_padding'] . ';border-radius:' . $settings['cta_btn_radius'] . ';font-weight:' . $settings['cta_btn_weight'] . ';';

			if ( ! empty( $settings['cta_btn_font_size'] ) ) {
				$css .= 'font-size:' . absint( $settings['cta_btn_font_size'] ) . 'px;';
			}

			$css .= 'text-decoration:none;background:' . $settings['cta_btn_background'] . ';color:' . $settings['cta_btn_text'] . ';}';
			$css .= '.mytop-bar .mytop-bar-button:hover,.mytop-bar .mytop-bar-button:focus{background:' . $settings['cta_btn_hover_background'] . ';color:' . $settings['cta_btn_hover_text'] . ';}';
		}

		if ( 'outline' === $settings['cta_style'] ) {
			$css .= '.mytop-bar .mytop-bar-button.mytop-bar-outline{background:transparent;color:' . $settings['text_color'] . ';border:2px solid ' . $settings['text_color'] . ';}';
			$css .= '.mytop-bar .mytop-bar-button.mytop-bar-outline:hover,.mytop-bar .mytop-bar-button.mytop-bar-outline:focus{background:' . $settings['text_color'] . ';color:' . $settings['background'] . ';}';
		}

		if ( $settings['hide_on_mobile'] ) {
			$width = $settings['hide_screen_width'] ? absint( $settings['hide_screen_width'] ) : 768;
			$css  .= '@media (max-width:' . $width . 'px){.mytop-bar,.mytop-bar-reopen{display:none!important;}}';
		}

		$countdown_color = ( 'inline' === $settings['countdown_style'] ) ? $settings['text_color'] : $settings['countdown_color'];

		if ( ! empty( $countdown_color ) ) {
			$css .= '.mytop-bar-countdown{color:' . $countdown_color . ';}';
		}

		if ( ! empty( $settings['countdown_font_size'] ) ) {
			$css .= '.mytop-bar-days,.mytop-bar-hours,.mytop-bar-minutes,.mytop-bar-seconds{font-size:' . absint( $settings['countdown_font_size'] ) . 'px;}';
		}

		if ( 'boxed' === $settings['countdown_style'] ) {
			if ( ! empty( $settings['countdown_unit_background'] ) ) {
				$css .= '.mytop-bar-countdown.mytop-bar-countdown-boxed .mytop-bar-unit{background:' . $settings['countdown_unit_background'] . ';}';
			}

			if ( ! empty( $settings['countdown_unit_padding'] ) ) {
				$css .= '.mytop-bar-countdown.mytop-bar-countdown-boxed .mytop-bar-unit{padding:' . $settings['countdown_unit_padding'] . ';}';
			}

			if ( ! empty( $settings['countdown_unit_radius'] ) ) {
				$css .= '.mytop-bar-countdown.mytop-bar-countdown-boxed .mytop-bar-unit{border-radius:' . $settings['countdown_unit_radius'] . ';}';
			}
		}

		return $css;
	}
}
