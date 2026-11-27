<?php
/**
 * The General settings tab.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<div class="mytop-bar-tab-panel is-active" id="general" data-panel="general" role="tabpanel">

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-bell"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Notification Bar', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'The message your visitors see when the bar is on.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['general'] ) ) {
				$mytop_tabs['general']->render_enable_field();
				$mytop_tabs['general']->render_message_field();
			}
			?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-location"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Display Settings', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Where the bar appears on your site.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['general'] ) ) {
				$mytop_tabs['general']->render_position_field();
				$mytop_tabs['general']->render_show_on_field();
				$mytop_tabs['general']->render_visibility_field();
			}
			?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-admin-links"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Button & Link', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Add a button or link beside your announcement.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['general'] ) ) {
				$mytop_tabs['general']->render_cta_field();
			}
			?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-clock"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Schedule & Countdown', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Plan the bar for a specific period or set a live countdown.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['general'] ) ) {
				$mytop_tabs['general']->render_schedule_field();
				$mytop_tabs['general']->render_countdown_field();
			}
			?>
		</div>
	</section>

</div>
