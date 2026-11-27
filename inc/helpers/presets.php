<?php
/**
 * The ready-made design presets.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * The ready-made style themes.
 *
 * Each preset is a curated set of the plugin's own visual settings. Selecting
 * one in the settings UI fills the matching design fields with these values,
 * so the bar renders from the same settings as any custom design.
 *
 * @since 1.0.0
 *
 * @return array[] The presets, keyed by slug.
 */
function mytop_bar_design_presets() {
	return array(
		'classic'  => array(
			'label'  => __( 'Classic', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#2563eb',
				'background_gradient_to'    => '',
				'text_color'                => '#ffffff',
				'close_button_color'        => '#ffffff',
				'link_color'                => '#dbeafe',
				'link_hover_color'          => '#eff6ff',
				'text_font_size'            => '16',
				'bar_padding'               => '12px 24px',
				'bar_height'                => '48',
				'text_align'                => 'center',
				'bar_shadow'                => 'soft',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#ffffff',
				'cta_btn_text'              => '#2563eb',
				'cta_btn_hover_background'  => '#dbeafe',
				'cta_btn_hover_text'        => '#1d4ed8',
				'cta_btn_weight'            => '600',
				'countdown_unit_background' => '#ffffff',
				'countdown_color'           => '#2563eb',
			),
		),
		'light'    => array(
			'label'  => __( 'Light', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#f6f7fd',
				'background_gradient_to'    => '#eef0f8',
				'text_color'                => '#111111',
				'link_color'                => '#2563eb',
				'link_hover_color'          => '#1d4ed8',
				'text_font_size'            => '15',
				'bar_padding'               => '10px 24px',
				'bar_height'                => '44',
				'text_align'                => 'center',
				'bar_shadow'                => 'none',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#111111',
				'cta_btn_text'              => '#ffffff',
				'cta_btn_hover_background'  => '#333333',
				'cta_btn_hover_text'        => '#ffffff',
				'cta_btn_weight'            => '500',
				'countdown_unit_background' => '#ffffff',
				'close_button_color'        => '#2e2e2e',
				'countdown_color'           => '#111111',
			),
		),
		'dark'     => array(
			'label'  => __( 'Dark', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#0a0a0a',
				'background_gradient_to'    => '',
				'text_color'                => '#f5f5f5',
				'close_button_color'        => '#ffffff',
				'link_color'                => '#ffb100',
				'link_hover_color'          => '#ffd166',
				'text_font_size'            => '16',
				'bar_padding'               => '14px 24px',
				'bar_height'                => '48',
				'text_align'                => 'center',
				'bar_shadow'                => 'strong',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#ffb100',
				'cta_btn_text'              => '#0a0a0a',
				'cta_btn_hover_background'  => '#ffd166',
				'cta_btn_hover_text'        => '#0a0a0a',
				'cta_btn_weight'            => '700',
				'countdown_unit_background' => '#1f2937',
				'countdown_color'           => '#ffffff',
			),
		),
		'modern'   => array(
			'label'  => __( 'Modern', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#4f46e5',
				'background_gradient_to'    => '',
				'text_color'                => '#ffffff',
				'close_button_color'        => '#ffffff',
				'link_color'                => '#e0e7ff',
				'link_hover_color'          => '#ffffff',
				'text_font_size'            => '16',
				'bar_padding'               => '12px 28px',
				'bar_height'                => '50',
				'text_align'                => 'center',
				'bar_shadow'                => 'medium',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#ffffff',
				'cta_btn_text'              => '#4f46e5',
				'cta_btn_hover_background'  => '#e0e7ff',
				'cta_btn_hover_text'        => '#4338ca',
				'cta_btn_weight'            => '600',
				'countdown_unit_background' => '#e0e7ff',
				'countdown_color'           => '#4338ca',
			),
		),
		'gradient' => array(
			'label'  => __( 'Gradient', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#8b5cf6',
				'background_gradient_to'    => '#d946ef',
				'text_color'                => '#ffffff',
				'close_button_color'        => '#ffffff',
				'link_color'                => '#fce7f3',
				'link_hover_color'          => '#f5d0fe',
				'text_font_size'            => '16',
				'bar_padding'               => '12px 24px',
				'bar_height'                => '48',
				'text_align'                => 'center',
				'bar_shadow'                => 'medium',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#ffffff',
				'cta_btn_text'              => '#7c3aed',
				'cta_btn_hover_background'  => '#ede9fe',
				'cta_btn_hover_text'        => '#6d28d9',
				'cta_btn_weight'            => '600',
				'countdown_unit_background' => '#ffffff',
				'countdown_color'           => '#7c3aed',
			),
		),
		'promo'    => array(
			'label'  => __( 'Promo', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#f1c40f',
				'background_gradient_to'    => '',
				'text_color'                => '#1c1c1c',
				'close_button_color'        => '#1c1c1c',
				'link_color'                => '#b5341f',
				'link_hover_color'          => '#8c2816',
				'text_font_size'            => '16',
				'bar_padding'               => '12px 24px',
				'bar_height'                => '48',
				'text_align'                => 'center',
				'bar_shadow'                => 'soft',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#b5341f',
				'cta_btn_text'              => '#ffffff',
				'cta_btn_hover_background'  => '#8c2816',
				'cta_btn_hover_text'        => '#ffffff',
				'cta_btn_weight'            => '600',
				'countdown_unit_background' => '#ffffff',
				'countdown_color'           => '#b5341f',
			),
		),
		'success'  => array(
			'label'  => __( 'Success', 'mytop-notification-bar' ),
			'values' => array(
				'background'                => '#16a34a',
				'background_gradient_to'    => '',
				'text_color'                => '#ffffff',
				'close_button_color'        => '#ffffff',
				'link_color'                => '#bbf7d0',
				'link_hover_color'          => '#86efac',
				'text_font_size'            => '16',
				'bar_padding'               => '14px 24px',
				'bar_height'                => '48',
				'text_align'                => 'center',
				'bar_shadow'                => 'strong',
				'bar_animation'             => 'none',
				'cta_btn_background'        => '#ffffff',
				'cta_btn_text'              => '#15803d',
				'cta_btn_hover_background'  => '#f0fdf4',
				'cta_btn_hover_text'        => '#166534',
				'cta_btn_weight'            => '700',
				'countdown_unit_background' => '#ffffff',
				'countdown_color'           => '#15803d',
			),
		),
	);
}
