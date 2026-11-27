<?php
/**
 * The review request shown on the plugin screen after a week of use.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Asks for a review once the plugin has been active for a while.
 *
 * Three answers: rate now, snooze for a cooldown, or close it for good.
 *
 * @since 1.0.0
 */
class Review {

	/**
	 * Days of use before the first request.
	 *
	 * @since 1.0.0
	 */
	const MIN_ACTIVE_DAYS = 7;

	/**
	 * Days a snooze keeps the request hidden before it returns.
	 *
	 * @since 1.0.0
	 */
	const LATER_REMIND_DAYS = 14;

	/**
	 * Option holding the activation timestamp.
	 *
	 * @since 1.0.0
	 */
	const ACTIVATED_OPTION = 'mytop_bar_activated_at';

	/**
	 * Option holding the timestamps of the answers.
	 *
	 * @since 1.0.0
	 */
	const PREF_OPTION = 'mytop_bar_review_pref';

	/**
	 * The review form on WordPress.org.
	 *
	 * @since 1.0.0
	 */
	const REVIEW_URL = 'https://wordpress.org/support/plugin/mytop-notification-bar/reviews/#new-post';

	/**
	 * The reviews list on WordPress.org.
	 *
	 * @since 1.0.0
	 */
	const REVIEWS_URL = 'https://wordpress.org/support/plugin/mytop-notification-bar/reviews/';

	/**
	 * Nonce action shared by the three answers.
	 *
	 * @since 1.0.0
	 */
	const NONCE_ACTION = 'mytop_bar_review';

	/**
	 * Registers the notice and the three answer endpoints.
	 *
	 * @since 1.0.0
	 */
	public function register() {
		add_action( 'admin_notices', array( $this, 'maybe_render' ) );
		add_action( 'admin_post_mytop_bar_review_rate', array( $this, 'handle_rate' ) );
		add_action( 'admin_post_mytop_bar_review_later', array( $this, 'handle_later' ) );
		add_action( 'admin_post_mytop_bar_review_dismiss', array( $this, 'handle_dismiss' ) );
	}

	/**
	 * Prints the request, but only on the plugin screen, only after the grace
	 * period, and only while the request has not been answered or snoozed.
	 *
	 * @since 1.0.0
	 */
	public function maybe_render() {
		if ( ! current_user_can( 'manage_options' ) || ! $this->is_plugin_screen() || $this->is_dismissed() || $this->is_snoozed() ) {
			return;
		}

		$settings = mytop_bar_get_settings();

		if ( empty( $settings['enabled'] ) ) {
			return;
		}

		$activated = (int) get_option( self::ACTIVATED_OPTION, 0 );

		// A missing timestamp starts the clock now, so the notice is never lost when
		// the option is absent.
		if ( ! $activated ) {
			update_option( self::ACTIVATED_OPTION, time() );
			return;
		}

		if ( ( time() - $activated ) < self::MIN_ACTIVE_DAYS * DAY_IN_SECONDS ) {
			return;
		}

		$rate_url    = wp_nonce_url( admin_url( 'admin-post.php?action=mytop_bar_review_rate' ), self::NONCE_ACTION );
		$later_url   = wp_nonce_url( admin_url( 'admin-post.php?action=mytop_bar_review_later' ), self::NONCE_ACTION );
		$dismiss_url = wp_nonce_url( admin_url( 'admin-post.php?action=mytop_bar_review_dismiss' ), self::NONCE_ACTION );
		?>
		<div class="mytop-bar-review-notice">
			<p class="mytop-bar-review-notice-title">
				<strong><?php esc_html_e( 'Thank you for using MyTop Notification Bar!', 'mytop-notification-bar' ); ?></strong>
			</p>
			<p class="mytop-bar-review-notice-message">

				<?php
				printf(
					/* translators: %s: link to the plugin reviews on WordPress.org. */
					esc_html__( 'If you truly like this notification bar plugin and it is working well for you, please leave a review on %s. This will inspire us to make it even better and help others to discover it.', 'mytop-notification-bar' ),
					sprintf(
						'<a href="%s" target="_blank" rel="noopener noreferrer">WordPress.org</a>',
						esc_url( self::REVIEWS_URL )
					)
				);
				?>
			</p>
			<div class="mytop-bar-review-notice-actions">
				<a href="<?php echo esc_url( $rate_url ); ?>" class="button button-primary mytop-bar-review-notice-rate" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Sure, I\'ll rate it!', 'mytop-notification-bar' ); ?></a>
				<a href="<?php echo esc_url( $later_url ); ?>" class="button mytop-bar-review-notice-later"><?php esc_html_e( 'Maybe later', 'mytop-notification-bar' ); ?></a>
				<a href="<?php echo esc_url( $dismiss_url ); ?>" class="mytop-bar-review-notice-dismiss"><?php esc_html_e( 'No, thanks', 'mytop-notification-bar' ); ?></a>
			</div>
		</div>
		<?php
	}

	/**
	 * Records the rating answer, then opens the review form.
	 *
	 * @since 1.0.0
	 */
	public function handle_rate() {
		$this->authorize();
		$this->mark_permanent();

		// The review form sits on WordPress.org, so wp_safe_redirect() would block it.
		wp_redirect( esc_url_raw( self::REVIEW_URL ) ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- External WordPress.org address by design.
		exit;
	}

	/**
	 * Hides the request for the cooldown, then returns to the plugin screen.
	 *
	 * @since 1.0.0
	 */
	public function handle_later() {
		$this->authorize();

		$pref          = $this->get_pref();
		$pref['later'] = time();

		update_option( self::PREF_OPTION, $pref );

		$this->redirect_back();
	}

	/**
	 * Closes the request for good, then returns to the plugin screen.
	 *
	 * @since 1.0.0
	 */
	public function handle_dismiss() {
		$this->authorize();
		$this->mark_permanent();
		$this->redirect_back();
	}

	/**
	 * Shared gate for the three handlers: capability and nonce.
	 *
	 * @since 1.0.0
	 */
	private function authorize() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__( 'You are not allowed to do this.', 'mytop-notification-bar' ),
				'',
				array( 'response' => 403 )
			);
		}

		check_admin_referer( self::NONCE_ACTION );
	}

	/**
	 * Returns to the previous screen, or the dashboard when there is no referer.
	 *
	 * @since 1.0.0
	 */
	private function redirect_back() {
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
		exit;
	}

	/**
	 * Reads the stored answers as an array.
	 *
	 * @since 1.0.0
	 *
	 * @return array The answer timestamps.
	 */
	private function get_pref() {
		$pref = get_option( self::PREF_OPTION );

		return is_array( $pref ) ? $pref : array();
	}

	/**
	 * Whether the request was answered for good.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	private function is_dismissed() {
		$pref = $this->get_pref();

		return ! empty( $pref['permanent'] );
	}

	/**
	 * Whether the request is inside a snooze cooldown.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	private function is_snoozed() {
		$pref = $this->get_pref();

		if ( empty( $pref['later'] ) ) {
			return false;
		}

		return ( time() - (int) $pref['later'] ) < self::LATER_REMIND_DAYS * DAY_IN_SECONDS;
	}

	/**
	 * Stores a permanent answer so the request never comes back.
	 *
	 * @since 1.0.0
	 */
	private function mark_permanent() {
		$pref              = $this->get_pref();
		$pref['permanent'] = time();

		update_option( self::PREF_OPTION, $pref );
	}

	/**
	 * Whether the current request is the plugin screen.
	 *
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	private function is_plugin_screen() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only screen check.
		return isset( $_GET['page'] ) && 'mytop-bar' === sanitize_key( wp_unslash( $_GET['page'] ) );
	}

	/**
	 * Records the activation time, the first time only, so an update or a quick
	 * deactivate and activate never restarts the clock.
	 *
	 * @since 1.0.0
	 */
	public static function record_activation() {
		if ( false === get_option( self::ACTIVATED_OPTION ) ) {
			update_option( self::ACTIVATED_OPTION, time() );
		}
	}
}
