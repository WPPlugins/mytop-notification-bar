<?php
/**
 * The admin-facing functionality of the plugin.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Coordinates the plugin settings screen.
 *
 * @since 1.0.0
 */
class Admin {

	/**
	 * The settings handler.
	 *
	 * @since 1.0.0
	 * @var Settings
	 */
	private $settings;

	/**
	 * The form action handler.
	 *
	 * @since 1.0.0
	 * @var Actions
	 */
	private $actions;

	/**
	 * The tab renderers, keyed by tab name.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	private $tabs = array();

	/**
	 * The settings page hook suffix.
	 *
	 * @since 1.0.0
	 * @var string
	 */
	public $page_hook = '';

	/**
	 * Registers admin hooks.
	 *
	 * @since 1.0.0
	 */
	public function register() {
		$fields = new Fields();

		$this->settings = new Settings();
		$this->actions  = new Actions( $this->settings );
		$this->tabs     = array(
			'general'  => new General( $fields ),
			'behavior' => new Behavior( $fields ),
			'design'   => new Design( $fields ),
			'advanced' => new Advanced( $fields ),
		);

		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'wp_ajax_mytop_save_settings', array( $this->settings, 'save_settings' ) );
		add_action( 'admin_init', array( $this->actions, 'handle_save' ) );
		add_action( 'admin_init', array( $this->actions, 'handle_reset' ) );
		add_action( 'admin_init', array( $this->actions, 'handle_export' ) );
		add_action( 'admin_init', array( $this->actions, 'handle_import' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_head', array( $this, 'print_theme_bootstrap' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( MYTOP_BAR_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Adds a settings shortcut to the plugin row on the Plugins screen.
	 *
	 * @since 1.0.0
	 *
	 * @param array $links The existing action links.
	 * @return array The filtered action links.
	 */
	public function action_links( $links ) {
		$url = add_query_arg(
			array( 'page' => 'mytop-bar' ),
			admin_url( 'admin.php' )
		);

		$settings_link = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( $url ),
			esc_html__( 'Settings', 'mytop-notification-bar' )
		);

		array_unshift( $links, $settings_link );

		return $links;
	}

	/**
	 * Adds the settings page to the admin menu.
	 *
	 * @since 1.0.0
	 */
	public function add_menu_page() {
		$this->page_hook = add_menu_page(
			__( 'MyTop Notification Bar', 'mytop-notification-bar' ),
			__( 'MyTop Bar', 'mytop-notification-bar' ),
			'manage_options',
			'mytop-bar',
			array( $this, 'render_page' ),
			'dashicons-bell',
			80
		);
	}

	/**
	 * Renders the settings page.
	 *
	 * @since 1.0.0
	 */
	public function render_page() {
		load_template( MYTOP_BAR_PATH . 'admin/settings-page.php', false, $this->tabs );
	}

	/**
	 * Applies the stored theme before the page paints.
	 *
	 * @since 1.0.0
	 */
	public function print_theme_bootstrap() {
		$screen = get_current_screen();

		if ( ! $screen || $this->page_hook !== $screen->id ) {
			return;
		}

		wp_print_inline_script_tag(
			"( function () { try { if ( 'dark' === window.localStorage.getItem( 'mytop-bar-theme' ) ) { document.documentElement.classList.add( 'mytop-bar-theme-dark' ); } } catch ( e ) {} }() );"
		);
	}

	/**
	 * Enqueues admin assets on the settings page.
	 *
	 * @since 1.0.0
	 *
	 * @param string $hook The current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		if ( $hook !== $this->page_hook ) {
			return;
		}

		wp_enqueue_style(
			'mytop-bar-admin',
			MYTOP_BAR_URL . 'admin/css/mytop-bar-admin.css',
			array( 'wp-color-picker' ),
			MYTOP_BAR_VERSION
		);

		wp_enqueue_script(
			'mytop-bar-admin',
			MYTOP_BAR_URL . 'admin/js/mytop-bar-admin.js',
			array( 'wp-color-picker' ),
			MYTOP_BAR_VERSION,
			true
		);

		wp_localize_script(
			'mytop-bar-admin',
			'mytopBar',
			array(
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'nonce'         => wp_create_nonce( 'mytop_settings_nonce' ),
				'saving'        => __( 'Saving…', 'mytop-notification-bar' ),
				'error'         => __( 'Settings could not be saved.', 'mytop-notification-bar' ),
				'saved'         => __( 'Your Settings saved successfully', 'mytop-notification-bar' ),
				'reviewThanks'  => __( 'Thank you! We really appreciate it.', 'mytop-notification-bar' ),
				'designPresets' => mytop_bar_design_presets(),
			)
		);
	}
}
