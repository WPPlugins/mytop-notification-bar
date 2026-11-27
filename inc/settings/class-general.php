<?php
/**
 * The General settings tab.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Renders the fields of the General tab.
 *
 * @since 1.0.0
 */
class General {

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
	 * Renders the enable notification bar field.
	 *
	 * @since 1.0.0
	 */
	public function render_enable_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_toggle_field(
			'mytop_bar_settings[enabled]',
			__( 'Show the notification bar', 'mytop-notification-bar' ),
			$settings['enabled'],
			__( 'Turn the bar on or off for your whole site.', 'mytop-notification-bar' ),
			__( 'Enable the notification bar', 'mytop-notification-bar' )
		);
	}

	/**
	 * Renders the announcement message field.
	 *
	 * @since 1.0.0
	 */
	public function render_message_field() {
		$settings = mytop_bar_get_settings();

		echo '<div class="mytop-bar-field">';
		echo '<label class="mytop-bar-field-label" for="mytop-message">' . esc_html__( 'Notification message', 'mytop-notification-bar' ) . '</label>';
		echo '<div class="mytop-bar-field-control">';
		echo '<textarea id="mytop-message" name="mytop_bar_settings[message]" rows="3" class="large-text" placeholder="' . esc_attr__( 'Notification bar text', 'mytop-notification-bar' ) . '">' . esc_textarea( $settings['message'] ) . '</textarea>';
		echo '<p class="mytop-bar-field-desc">' . esc_html__( 'The notification bar text shown to your visitors. Basic HTML such as <strong>, <span>, <em>, <i>, and <u> are allowed.', 'mytop-notification-bar' ) . '</p>';
		echo '</div>';
		echo '</div>';
	}

	/**
	 * Renders the position field.
	 *
	 * @since 1.0.0
	 */
	public function render_position_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_select_field(
			'mytop-position',
			'mytop_bar_settings[position]',
			__( 'Where the bar sits', 'mytop-notification-bar' ),
			$settings['position'],
			__( 'Show the bar fixed at the top or bottom of the page.', 'mytop-notification-bar' ),
			array(
				'top'    => __( 'Default (Top)', 'mytop-notification-bar' ),
				'bottom' => __( 'Bottom', 'mytop-notification-bar' ),
			)
		);
	}

	/**
	 * Renders the show-on field and its page ID list.
	 *
	 * @since 1.0.0
	 */
	public function render_show_on_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_radio_field(
			'mytop_bar_settings[show_on]',
			__( 'Where to show the bar', 'mytop-notification-bar' ),
			__( 'Pick the pages where the bar appears.', 'mytop-notification-bar' ),
			$settings['show_on'],
			array(
				'all'      => __( 'Entire website', 'mytop-notification-bar' ),
				'homepage' => __( 'Homepage only', 'mytop-notification-bar' ),
				'pages'    => __( 'Specific pages & posts', 'mytop-notification-bar' ),
			)
		);

		echo '<div class="mytop-bar-pages-field' . ( 'pages' === $settings['show_on'] ? ' is-visible' : '' ) . '">';
		echo '<label class="mytop-bar-field-label" for="mytop-show-pages">' . esc_html__( 'Page or post IDs', 'mytop-notification-bar' ) . '</label>';
		echo '<input id="mytop-show-pages" type="text" class="regular-text" name="mytop_bar_settings[show_pages]" value="' . esc_attr( $settings['show_pages'] ) . '" placeholder="48, 91, 120" />';
		echo '</div>';
	}

	/**
	 * Renders the visibility field.
	 *
	 * @since 1.0.0
	 */
	public function render_visibility_field() {
		$settings = mytop_bar_get_settings();
		$roles    = get_editable_roles();
		$inline   = '';

		if ( $roles ) {
			$html  = '<div class="mytop-bar-roles-field' . ( 'roles' === $settings['visibility'] ? ' is-visible' : '' ) . '">';
			$html .= '<span class="mytop-bar-subfield-label">' . esc_html__( 'Show only to:', 'mytop-notification-bar' ) . '</span>';
			foreach ( $roles as $slug => $role ) {
				$html .= sprintf(
					'<label class="mytop-bar-role"><input type="checkbox" name="mytop_bar_settings[roles][]" value="%1$s"%2$s /><span>%3$s</span></label>',
					esc_attr( $slug ),
					in_array( $slug, (array) $settings['roles'], true ) ? ' checked' : '',
					esc_html( translate_user_role( $role['name'] ) )
				);
			}
			$html  .= '</div>';
			$inline = $html;
		}

		$this->fields->render_radio_field(
			'mytop_bar_settings[visibility]',
			__( 'Who sees the bar', 'mytop-notification-bar' ),
			__( 'Choose who sees the bar on your site.', 'mytop-notification-bar' ),
			$settings['visibility'],
			array(
				'everyone'  => __( 'Everyone (default)', 'mytop-notification-bar' ),
				'logged_in' => __( 'Logged-in users only', 'mytop-notification-bar' ),
				'guests'    => __( 'Guests only', 'mytop-notification-bar' ),
				'roles'     => __( 'Choose specific roles', 'mytop-notification-bar' ),
			),
			$inline
		);
	}

	/**
	 * Renders the call to action fields.
	 *
	 * @since 1.0.0
	 */
	public function render_cta_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_toggle_field(
			'mytop_bar_settings[cta_enabled]',
			__( 'Add a button or link', 'mytop-notification-bar' ),
			$settings['cta_enabled'],
			__( 'Show a button or link next to your message.', 'mytop-notification-bar' ),
			__( 'Enable button or link', 'mytop-notification-bar' )
		);

		$this->fields->render_input_field(
			'mytop-cta-text',
			'mytop_bar_settings[cta_text]',
			__( 'Text on the button', 'mytop-notification-bar' ),
			$settings['cta_text'],
			__( 'The text shown on your button or link.', 'mytop-notification-bar' ),
			'text',
			'regular-text'
		);

		$this->fields->render_input_field(
			'mytop-cta-url',
			'mytop_bar_settings[cta_url]',
			__( 'Button link', 'mytop-notification-bar' ),
			$settings['cta_url'],
			__( 'Where the button or link goes. Leave empty to hide it.', 'mytop-notification-bar' ),
			'url',
			'regular-text'
		);

		$this->fields->render_radio_field(
			'mytop_bar_settings[cta_style]',
			__( 'Button style', 'mytop-notification-bar' ),
			__( 'Choose how the button looks: a plain link, a filled button, or an outline button.', 'mytop-notification-bar' ),
			$settings['cta_style'],
			array(
				'button'  => __( 'Solid button', 'mytop-notification-bar' ),
				'outline' => __( 'Outline button', 'mytop-notification-bar' ),
				'link'    => __( 'Normal Link', 'mytop-notification-bar' ),
			)
		);

		$this->fields->render_select_field(
			'mytop-cta-position',
			'mytop_bar_settings[cta_position]',
			__( 'Button position', 'mytop-notification-bar' ),
			$settings['cta_position'],
			__( 'Where the button sits relative to the message and countdown.', 'mytop-notification-bar' ),
			array(
				'right'  => __( 'Default (Right)', 'mytop-notification-bar' ),
				'left'   => __( 'Left', 'mytop-notification-bar' ),
				'center' => __( 'Center', 'mytop-notification-bar' ),
				'bottom' => __( 'Bottom', 'mytop-notification-bar' ),
			)
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[cta_new_tab]',
			__( 'Open in a new tab', 'mytop-notification-bar' ),
			$settings['cta_new_tab'],
			__( 'Open the destination in a separate browser tab.', 'mytop-notification-bar' ),
			__( 'Open in new tab', 'mytop-notification-bar' )
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[cta_nofollow]',
			__( 'Add "nofollow" to the link', 'mytop-notification-bar' ),
			$settings['cta_nofollow'],
			__( 'Tell search engines not to pass authority to this link.', 'mytop-notification-bar' ),
			__( 'Add nofollow', 'mytop-notification-bar' )
		);

		$this->fields->render_toggle_field(
			'mytop_bar_settings[cta_sponsored]',
			__( 'Add "sponsored" to the link', 'mytop-notification-bar' ),
			$settings['cta_sponsored'],
			__( 'For paid or sponsored links, as Google recommends.', 'mytop-notification-bar' ),
			__( 'Add sponsored', 'mytop-notification-bar' )
		);
	}

	/**
	 * Renders the schedule date fields.
	 *
	 * @since 1.0.0
	 */
	public function render_schedule_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_toggle_field(
			'mytop_bar_settings[schedule_enabled]',
			__( 'Schedule the notification bar', 'mytop-notification-bar' ),
			$settings['schedule_enabled'],
			__( 'When enabled, the bar appears only between the start and end dates you set.', 'mytop-notification-bar' ),
			__( 'Enable schedule', 'mytop-notification-bar' )
		);

		// Prevent a schedule start that is already in the past.
		$this->fields->render_input_field(
			'mytop-schedule-start',
			'mytop_bar_settings[schedule_start]',
			__( 'Start date & time', 'mytop-notification-bar' ),
			$settings['schedule_start'],
			__( 'The bar appears after this date and time. Leave empty to show immediately.', 'mytop-notification-bar' ),
			'datetime-local',
			'',
			'YYYY-MM-DDTHH:MM',
			! $settings['schedule_enabled'],
			date_i18n( 'Y-m-d\TH:i' )
		);

		$this->fields->render_input_field(
			'mytop-schedule-end',
			'mytop_bar_settings[schedule_end]',
			__( 'End date & time', 'mytop-notification-bar' ),
			$settings['schedule_end'],
			__( 'The bar stops showing after this date and time.', 'mytop-notification-bar' ),
			'datetime-local',
			'',
			'YYYY-MM-DDTHH:MM',
			! $settings['schedule_enabled']
		);
	}

	/**
	 * Renders the countdown toggle and its end date field.
	 *
	 * @since 1.0.0
	 */
	public function render_countdown_field() {
		$settings = mytop_bar_get_settings();

		$this->fields->render_toggle_field(
			'mytop_bar_settings[countdown_enabled]',
			__( 'Enable the countdown timer', 'mytop-notification-bar' ),
			$settings['countdown_enabled'],
			__( 'When enabled, a live countdown counts down to the end date you set.', 'mytop-notification-bar' ),
			__( 'Enable countdown timer', 'mytop-notification-bar' )
		);

		/* min set to "now" so a past countdown end date cannot be selected. */
		$this->fields->render_input_field(
			'mytop-countdown-end',
			'mytop_bar_settings[countdown_end]',
			__( 'Countdown end date & time', 'mytop-notification-bar' ),
			$settings['countdown_end'],
			__( 'The countdown counts down to this date and time.', 'mytop-notification-bar' ),
			'datetime-local',
			'',
			'YYYY-MM-DDTHH:MM',
			! $settings['countdown_enabled'],
			date_i18n( 'Y-m-d\TH:i' )
		);

		$this->fields->render_select_field(
			'mytop-countdown-expiry',
			'mytop_bar_settings[countdown_expiry]',
			__( 'Countdown expiry action', 'mytop-notification-bar' ),
			$settings['countdown_expiry'],
			__( 'Choose what happens once the countdown reaches zero.', 'mytop-notification-bar' ),
			array(
				'hide_bar'       => __( 'Hide the whole bar', 'mytop-notification-bar' ),
				'hide_countdown' => __( 'Hide only the timer', 'mytop-notification-bar' ),
			)
		);
	}
}
