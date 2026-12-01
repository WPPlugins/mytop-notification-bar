<?php
/**
 * The settings page template.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$mytop_tabs = isset( $args ) && is_array( $args ) ? $args : array();

settings_errors();

$mytop_reset_notice = get_transient( 'mytop_bar_reset_notice' );

if ( $mytop_reset_notice ) {
	delete_transient( 'mytop_bar_reset_notice' );

	echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'MyTop Notification Bar settings have been reset to defaults.', 'mytop-notification-bar' ) . '</p></div>';
}

$mytop_import_message = get_transient( 'mytop_bar_import_message' );

if ( $mytop_import_message ) {
	delete_transient( 'mytop_bar_import_message' );

	if ( 'success' === $mytop_import_message ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings imported successfully.', 'mytop-notification-bar' ) . '</p></div>';
	} elseif ( 'failed' === $mytop_import_message ) {
		echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Import failed: the settings could not be saved. Please try again.', 'mytop-notification-bar' ) . '</p></div>';
	} else {
		echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__( 'Import failed: the file is not a valid settings backup.', 'mytop-notification-bar' ) . '</p></div>';
	}
}

// Shown after a save that came from the plain form post instead of AJAX.
$mytop_save_message = get_transient( 'mytop_bar_save_message' );

if ( $mytop_save_message ) {
	delete_transient( 'mytop_bar_save_message' );

	if ( 'success' === $mytop_save_message ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Your Settings saved successfully', 'mytop-notification-bar' ) . '</p></div>';
	} else {
		echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $mytop_save_message ) . '</p></div>';
	}
}
?>

<div class="wrap mytop-bar-settings">

	<h1 class="screen-reader-text"><?php esc_html_e( 'MyTop Notification Bar', 'mytop-notification-bar' ); ?></h1>

	<div class="mytop-bar-hero">
		<span class="mytop-bar-hero-orb mytop-bar-hero-orb--violet" aria-hidden="true"></span>
		<span class="mytop-bar-hero-orb mytop-bar-hero-orb--cyan" aria-hidden="true"></span>
		<span class="mytop-bar-hero-orb mytop-bar-hero-orb--sky" aria-hidden="true"></span>
		<div class="mytop-bar-hero-main">
			<span class="mytop-bar-hero-logo" aria-hidden="true">
				<img src="<?php echo esc_url( MYTOP_BAR_URL . 'assets/images/mytop-bar-icon.svg' ); ?>" alt="" width="54" height="54" />
			</span>
			<div class="mytop-bar-hero-text">
				<h2 class="mytop-bar-hero-title"><?php esc_html_e( 'MyTop Notification Bar', 'mytop-notification-bar' ); ?><svg class="mytop-bar-hero-swoosh" viewBox="82 181 90 24" aria-hidden="true" focusable="false"><defs><linearGradient id="mytop-swoosh-grad" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0" stop-color="#b334ef"/><stop offset=".5" stop-color="#1939f5"/><stop offset="1" stop-color="#00a4ef"/></linearGradient></defs><path fill="url(#mytop-swoosh-grad)" d="M85.5 202 C110 187 143 183 165 189 C170 190.5 170.5 194 166 193.5 C139 188 111 194 85.5 203 C84 203.5 84 202.8 85.5 202 Z"/></svg></h2>
				<p class="mytop-bar-hero-tagline"><?php esc_html_e( 'Announcements, promotions and countdown bars made simple.', 'mytop-notification-bar' ); ?></p>
			</div>
		</div>
		<div class="mytop-bar-hero-meta">
			<span class="mytop-bar-hero-version">
				<span class="mytop-bar-hero-dot" aria-hidden="true"></span><?php esc_html_e( 'Version', 'mytop-notification-bar' ); ?>
				<span class="mytop-bar-hero-num"><?php echo esc_html( MYTOP_BAR_VERSION ); ?></span>
			</span>
			<button type="button" class="mytop-bar-theme-toggle" id="mytop-bar-theme-toggle">
				<svg class="mytop-bar-theme-icon mytop-bar-theme-sun" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0-3v2m0 12v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M3 12h2m14 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
				<svg class="mytop-bar-theme-icon mytop-bar-theme-moon" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
				<span class="mytop-bar-theme-label"><?php esc_html_e( 'Dark', 'mytop-notification-bar' ); ?></span>
				<span class="mytop-bar-theme-label mytop-bar-theme-label-light"><?php esc_html_e( 'Light', 'mytop-notification-bar' ); ?></span>
			</button>
		</div>
	</div>

	<div class="mytop-bar-layout">

		<div class="mytop-bar-content">

		<div class="mytop-bar-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'mytop-notification-bar' ); ?>">
			<a class="mytop-bar-tab is-active" id="tab-general" href="#general" role="tab" aria-selected="true" data-panel="general"><span class="dashicons dashicons-admin-generic" aria-hidden="true"></span><span><?php esc_html_e( 'General', 'mytop-notification-bar' ); ?></span></a>
			<a class="mytop-bar-tab" id="tab-behavior" href="#behavior" role="tab" aria-selected="false" data-panel="behavior"><span class="dashicons dashicons-controls-play" aria-hidden="true"></span><span><?php esc_html_e( 'Behavior', 'mytop-notification-bar' ); ?></span></a>
			<a class="mytop-bar-tab" id="tab-design" href="#design" role="tab" aria-selected="false" data-panel="design"><span class="dashicons dashicons-art" aria-hidden="true"></span><span><?php esc_html_e( 'Design', 'mytop-notification-bar' ); ?></span></a>
			<a class="mytop-bar-tab" id="tab-advanced" href="#advanced" role="tab" aria-selected="false" data-panel="advanced"><span class="dashicons dashicons-editor-code" aria-hidden="true"></span><span><?php esc_html_e( 'Advanced', 'mytop-notification-bar' ); ?></span></a>
		</div>

		<div class="mytop-bar-sections">

		<form id="mytop-bar-settings-form" class="mytop-bar-settings-form" method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=mytop-bar' ) ); ?>">

			<?php wp_nonce_field( 'mytop_save_settings' ); ?>

			<?php require MYTOP_BAR_PATH . 'admin/partials/general-tab.php'; ?>

			<?php require MYTOP_BAR_PATH . 'admin/partials/behavior-tab.php'; ?>

			<?php require MYTOP_BAR_PATH . 'admin/partials/design-tab.php'; ?>

			<?php require MYTOP_BAR_PATH . 'admin/partials/advanced-tab.php'; ?>

			<p class="mytop-bar-settings-submit">
				<button type="submit" name="submit" id="submit" class="button button-primary button-large mytop-bar-save-button">
					<span class="mytop-bar-save-spinner" aria-hidden="true"></span>
					<span class="mytop-bar-save-label"><?php esc_html_e( 'Save Changes', 'mytop-notification-bar' ); ?></span>
				</button>
				<button type="button" class="button mytop-bar-discard-button">
					<span class="dashicons dashicons-undo" aria-hidden="true"></span>
					<?php esc_html_e( 'Discard changes', 'mytop-notification-bar' ); ?>
				</button>
			</p>
		</form>

		<form id="mytop-bar-import-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin.php?page=mytop-bar' ) ); ?>">
			<?php wp_nonce_field( 'mytop_import_settings' ); ?>
		</form>

		</div><!-- /.mytop-bar-sections -->

		</div><!-- /.mytop-bar-content -->

		<?php require MYTOP_BAR_PATH . 'admin/settings-sidebar.php'; ?>

	</div><!-- /.mytop-bar-layout -->

	<?php require MYTOP_BAR_PATH . 'admin/settings-modal.php'; ?>

</div>
