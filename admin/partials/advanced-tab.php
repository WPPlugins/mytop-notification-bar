<?php
/**
 * The Advanced settings tab.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<div class="mytop-bar-tab-panel" id="advanced" data-panel="advanced" role="tabpanel" hidden>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-editor-code"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Custom ID & class', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Add an ID and class you can use to target the bar in your own styles.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php $mytop_tabs['advanced']->render_customization_field(); ?>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-migrate"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Export / Import', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Back up your settings or move them to another site.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<div class="mytop-bar-field">
				<label class="mytop-bar-field-label" for="mytop-export"><?php esc_html_e( 'Export settings', 'mytop-notification-bar' ); ?></label>
				<div class="mytop-bar-field-control">
					<a class="button" id="mytop-export" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'mytop_export', '1', admin_url( 'admin.php?page=mytop-bar' ) ), 'mytop_export_settings' ) ); ?>"><?php esc_html_e( 'Download settings', 'mytop-notification-bar' ); ?></a>
					<p class="mytop-bar-field-desc"><?php esc_html_e( 'Save a JSON backup of your current settings to your computer.', 'mytop-notification-bar' ); ?></p>
				</div>
			</div>
			<div class="mytop-bar-field mytop-bar-field--import">
				<label class="mytop-bar-field-label" for="mytop-import"><?php esc_html_e( 'Import settings', 'mytop-notification-bar' ); ?></label>
				<div class="mytop-bar-field-control">
					<input type="file" id="mytop-import" name="mytop_import_file" accept=".json,application/json" form="mytop-bar-import-form" class="mytop-bar-import-input" />
					<button type="submit" form="mytop-bar-import-form" class="button button-primary mytop-bar-import-btn"><?php esc_html_e( 'Import settings', 'mytop-notification-bar' ); ?></button>
					<p class="mytop-bar-field-desc"><?php esc_html_e( 'Upload a JSON backup to restore your settings.', 'mytop-notification-bar' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="mytop-bar-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-undo"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Reset settings', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Restore every option to its default value.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<div class="mytop-bar-field">
				<span class="mytop-bar-field-title"><?php esc_html_e( 'Reset settings', 'mytop-notification-bar' ); ?></span>
				<div class="mytop-bar-field-control">
					<a class="button button-link-delete" data-confirm="<?php esc_attr_e( 'Reset all MyTop Notification Bar settings to their defaults?', 'mytop-notification-bar' ); ?>" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'mytop_reset', '1', admin_url( 'admin.php?page=mytop-bar' ) ), 'mytop_reset_settings' ) ); ?>"><?php esc_html_e( 'Reset settings to defaults', 'mytop-notification-bar' ); ?></a>
					<p class="mytop-bar-field-desc"><?php esc_html_e( 'This restores every option and cannot be undone.', 'mytop-notification-bar' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section class="mytop-bar-card mytop-bar-card--danger">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-shield"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Data Control', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Choose what happens to your data when the plugin is removed.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<?php $mytop_tabs['advanced']->render_delete_data_field(); ?>
		</div>
	</section>

</div>
