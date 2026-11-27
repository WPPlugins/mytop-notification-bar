<?php
/**
 * The discard confirmation dialog.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<div class="mytop-bar-modal" hidden>
	<div class="mytop-bar-modal-box" role="dialog" aria-modal="true" aria-labelledby="mytop-bar-discard-title" aria-describedby="mytop-bar-discard-text">
		<button type="button" class="mytop-bar-modal-close" aria-label="<?php esc_attr_e( 'Close', 'mytop-notification-bar' ); ?>">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false">
				<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 16.5 16.5 7.5M7.5 7.5 16.5 16.5" />
			</svg>
		</button>
		<h2 class="mytop-bar-modal-title" id="mytop-bar-discard-title"><?php esc_html_e( 'Discard all changes?', 'mytop-notification-bar' ); ?></h2>
		<p class="mytop-bar-modal-text" id="mytop-bar-discard-text"><?php esc_html_e( 'You are about to discard all unsaved changes. All of your settings will be reset to the point where you last saved.', 'mytop-notification-bar' ); ?></p>
		<div class="mytop-bar-modal-actions">
			<button type="button" class="button mytop-bar-modal-cancel"><?php esc_html_e( 'Keep editing', 'mytop-notification-bar' ); ?></button>
			<button type="button" class="button button-primary mytop-bar-modal-confirm"><?php esc_html_e( 'Discard changes', 'mytop-notification-bar' ); ?></button>
		</div>
	</div>
</div>
