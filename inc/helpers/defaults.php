<?php
/**
 * The plugin default settings.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Returns the default plugin settings.
 *
 * @since 1.0.0
 *
 * @return array Plugin defaults.
 */
function mytop_bar_default_settings() {
	return array(
		'enabled'                   => true,
		'message'                   => __( 'Stay tuned! <strong>Special Offers</strong> are coming soon.', 'mytop-notification-bar' ),
		'cta_text'                  => __( 'Learn More', 'mytop-notification-bar' ),
		'cta_url'                   => home_url(),
		'cta_enabled'               => true,
		'cta_style'                 => 'button',
		'cta_new_tab'               => true,
		'cta_nofollow'              => false,
		'cta_sponsored'             => false,
		'cta_btn_background'        => '#4f46e5',
		'cta_btn_text'              => '#ffffff',
		'cta_btn_hover_background'  => '#3730a3',
		'cta_btn_hover_text'        => '#ffffff',
		'cta_btn_padding'           => '8px 24px',
		'cta_btn_radius'            => '999px',
		'cta_btn_weight'            => '600',
		'cta_btn_font_size'         => '15',
		'close_button_size'         => 20,
		'position'                  => 'top',
		'background'                => '#111111',
		'background_gradient_to'    => '',
		'text_color'                => '#ffffff',
		'link_color'                => '#ffb100',
		'link_hover_color'          => '',
		'close_button_color'        => '',
		'text_font_size'            => '16',
		'bar_padding'               => '12px 24px',
		'bar_height'                => '48',
		'bar_animation'             => 'none',
		'text_align'                => 'center',
		'auto_close'                => false,
		'auto_close_seconds'        => 5,
		'bar_shadow'                => 'none',
		'custom_id'                 => '',
		'custom_class'              => '',
		'dismissible'               => true,
		'dismiss_type'              => 'permanent',
		'dismiss_days'              => 7,
		'sticky'                    => false,
		'display_on_scroll'         => false,
		'display_scroll_offset'     => 300,
		'close_on_cta'              => false,
		'reopen_button'             => false,
		'schedule_enabled'          => false,
		'schedule_start'            => '',
		'schedule_end'              => '',
		'hide_on_mobile'            => false,
		'hide_screen_width'         => 768,
		'show_on'                   => 'all',
		'show_pages'                => '',
		'visibility'                => 'everyone',
		'roles'                     => array(),
		'countdown_enabled'         => false,
		'countdown_end'             => '',
		'countdown_expiry'          => 'hide_bar',
		'countdown_style'           => 'boxed',
		'countdown_color'           => '',
		'countdown_font_size'       => '20',
		'countdown_unit_background' => '',
		'countdown_unit_padding'    => '4px 8px',
		'countdown_unit_radius'     => '8px',
		'design_style'              => 'classic',
		'cta_position'              => 'right',
		'delete_data'               => false,
	);
}
