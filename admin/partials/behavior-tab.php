<?php
/**
 * The Behavior settings tab.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<div class="mytop-bar-tab-panel" id="behavior" data-panel="behavior" role="tabpanel" hidden>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-visibility"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Behavior', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'How visitors can interact with the bar.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php
			if ( ! empty( $mytop_tabs['behavior'] ) ) {
				$mytop_tabs['behavior']->render_behavior_field();
			}
			?>
		</div>
	</section>

</div>
