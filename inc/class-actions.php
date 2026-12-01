<?php
/**
 * Handles the settings screen form actions.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Handles settings reset, save, export and import.
 *
 * @since 1.0.0
 */
class Actions {

	/**
	 * The settings handler.
	 *
	 * @since 1.0.0
	 * @var Settings
	 */
	private $settings;

	/**
	 * Sets up the form actions.
	 *
	 * @since 1.0.0
	 *
	 * @param Settings $settings The settings handler.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Resets the plugin settings to their defaults.
	 *
	 * @since 1.0.0
	 */
	public function handle_reset() {
		if ( ! isset( $_GET['mytop_reset'] ) || ! current_user_can( 'manage_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only decides whether to run; the nonce is verified on the next line.
			return;
		}

		check_admin_referer( 'mytop_reset_settings' );

		delete_option( 'mytop_bar_settings' );
		set_transient( 'mytop_bar_reset_notice', 1, 30 );

		wp_safe_redirect(
			add_query_arg(
				'page',
				'mytop-bar',
				admin_url( 'admin.php' )
			)
		);

		exit;
	}

	/**
	 * Saves the settings form when it is posted without JavaScript, as the
	 * fallback for the AJAX save.
	 *
	 * @since 1.0.4
	 */
	public function handle_save() {
		// admin-ajax.php fires admin_init too, and the AJAX save posts the same fields.
		if ( wp_doing_ajax() ) {
			return;
		}

		if ( ! isset( $_POST['mytop_bar_settings'] ) || ! current_user_can( 'manage_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only decides whether to run; the nonce is verified on the next line.
			return;
		}

		check_admin_referer( 'mytop_save_settings' );

		$input  = wp_unslash( $_POST['mytop_bar_settings'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce verified above; every field is sanitised by Settings::save().
		$result = $this->settings->save( $input );

		set_transient( 'mytop_bar_save_message', $result['success'] ? 'success' : $result['message'], 30 );

		wp_safe_redirect( admin_url( 'admin.php?page=mytop-bar' ) );
		exit;
	}

	/**
	 * Downloads the current settings as a JSON backup.
	 *
	 * @since 1.0.0
	 */
	public function handle_export() {
		if ( ! isset( $_GET['mytop_export'] ) || ! current_user_can( 'manage_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only decides whether to run; the nonce is verified on the next line.
			return;
		}

		check_admin_referer( 'mytop_export_settings' );

		$settings = mytop_bar_get_settings();

		$json = wp_json_encode( $settings, JSON_PRETTY_PRINT );

		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=mytop-notification-bar-settings.json' );
		header( 'Content-Length: ' . strlen( $json ) );

		echo $json; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON body built by wp_json_encode() for a file download.
		exit;
	}

	/**
	 * Imports the settings from an uploaded JSON backup.
	 *
	 * @since 1.0.0
	 */
	public function handle_import() {
		if ( empty( $_FILES['mytop_import_file'] ) || ! current_user_can( 'manage_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only decides whether to run; the nonce is verified on the next line.
			return;
		}

		check_admin_referer( 'mytop_import_settings' );

		$file = $_FILES['mytop_import_file']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash -- Checked below for error code, size, extension and is_uploaded_file().
		$ext  = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );

		$too_large = ( $file['size'] > 0 && $file['size'] > wp_max_upload_size() );

		if ( ! empty( $file['error'] ) || $too_large || 'json' !== $ext || ! is_uploaded_file( $file['tmp_name'] ) ) {
			set_transient( 'mytop_bar_import_message', 'invalid', 30 );
			wp_safe_redirect( admin_url( 'admin.php?page=mytop-bar' ) );
			exit;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';

		WP_Filesystem();

		global $wp_filesystem;

		$raw = ( $wp_filesystem instanceof \WP_Filesystem_Base ) ? $wp_filesystem->get_contents( $file['tmp_name'] ) : false;

		// Some hosts deny the filesystem credentials, so read the upload directly.
		if ( ! is_string( $raw ) ) {
			$raw = file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reads the uploaded temporary file, which the filesystem API cannot always reach.
		}

		$data = is_string( $raw ) ? json_decode( $raw, true ) : null;

		// Nothing is imported from malformed JSON or from unknown keys.
		if ( is_array( $data ) && $data ) {
			$settings = mytop_bar_get_settings();
			$known    = mytop_bar_default_settings();

			if ( $this->settings->valid_import_payload( $data, $known ) ) {
				$merged    = array_merge( $settings, array_intersect_key( $data, $known ) );
				$sanitized = $this->settings->sanitize( $merged );
				$error     = $this->settings->validate_settings( $sanitized );

				if ( ! $error ) {
					$saved = update_option( 'mytop_bar_settings', $sanitized );

					// update_option() also returns false when nothing changed.
					if ( $saved || get_option( 'mytop_bar_settings' ) === $sanitized ) {
						set_transient( 'mytop_bar_import_message', 'success', 30 );
					} else {
						set_transient( 'mytop_bar_import_message', 'failed', 30 );
					}
				} else {
					set_transient( 'mytop_bar_import_message', 'invalid', 30 );
				}
			} else {
				set_transient( 'mytop_bar_import_message', 'invalid', 30 );
			}
		} else {
			set_transient( 'mytop_bar_import_message', 'invalid', 30 );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=mytop-bar' ) );
		exit;
	}
}
