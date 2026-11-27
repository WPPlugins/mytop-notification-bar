<?php
/**
 * The Advanced settings tab.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Renders the fields of the Advanced tab.
 *
 * @since 1.0.0
 */
class Advanced {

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
	 * Renders the custom ID and custom class fields.
	 *
	 * @since 1.0.0
	 */
	public function render_customization_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_input_field(
			'mytop-custom-id',
			'mytop_bar_settings[custom_id]',
			__( 'Custom ID Attributes', 'mytop-notification-bar' ),
			$settings['custom_id'],
			__( 'An ID added to the bar, useful for targeting it in your own styles or scripts.', 'mytop-notification-bar' ),
			'text',
			'regular-text'
		);

		$this->fields->render_input_field(
			'mytop-custom-class',
			'mytop_bar_settings[custom_class]',
			__( 'Custom CSS class', 'mytop-notification-bar' ),
			$settings['custom_class'],
			__( 'A class added to the bar so you can target it in your own CSS.', 'mytop-notification-bar' ),
			'text',
			'regular-text'
		);
	}

	/**
	 * Renders the delete-data-on-uninstall setting.
	 *
	 * @since 1.0.0
	 */
	public function render_delete_data_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_toggle_field(
			'mytop_bar_settings[delete_data]',
			__( 'Delete data on uninstall', 'mytop-notification-bar' ),
			$settings['delete_data'],
			__( 'Remove all plugin settings from the database when the plugin is deleted.', 'mytop-notification-bar' ),
			__( 'Delete on uninstall', 'mytop-notification-bar' )
		);
	}
}
