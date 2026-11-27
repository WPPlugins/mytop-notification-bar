<?php
/**
 * The Design settings tab.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<div class="mytop-bar-tab-panel" id="design" data-panel="design" role="tabpanel" hidden>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-art"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Theme', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Pick a ready-made look, or choose Custom to set every color yourself.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['design'] ) ) {
				$mytop_tabs['design']->render_style_field();
				$mytop_tabs['design']->render_colors_field();
			}
			?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-editor-expand"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Bar style', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'The size, spacing and alignment of the bar.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['design'] ) ) {
				$mytop_tabs['design']->render_bar_style_field();
			}
			?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-button"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Button style', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Fine-tune how the button looks and feels.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['design'] ) ) {
				$mytop_tabs['design']->render_cta_styles_field();
			}
			?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-hourglass"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Countdown style', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Style the live countdown shown in the bar.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['design'] ) ) {
				$mytop_tabs['design']->render_countdown_style_field();
			}
			?>
		</div>
	</section>

</div>
