<?php
/**
 * The overview sidebar of the settings screen.
 *
 * @package MyTopNotificationBar
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<div class="mytop-bar-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Plugin overview', 'mytop-notification-bar' ); ?>">
	<?php
	$mytop_side_settings  = \MyTop\NotificationBar\mytop_bar_get_settings();
	$mytop_side_presets   = \MyTop\NotificationBar\mytop_bar_design_presets();
	$mytop_side_style     = $mytop_side_settings['design_style'];
	$mytop_side_theme     = isset( $mytop_side_presets[ $mytop_side_style ]['label'] ) ? $mytop_side_presets[ $mytop_side_style ]['label'] : __( 'Custom', 'mytop-notification-bar' );
	$mytop_side_places    = array(
		'all'      => __( 'Entire website', 'mytop-notification-bar' ),
		'homepage' => __( 'Homepage only', 'mytop-notification-bar' ),
		'pages'    => __( 'Specific pages', 'mytop-notification-bar' ),
	);
	$mytop_side_place     = isset( $mytop_side_places[ $mytop_side_settings['show_on'] ] ) ? $mytop_side_places[ $mytop_side_settings['show_on'] ] : $mytop_side_places['all'];
	$mytop_side_live      = ! empty( $mytop_side_settings['enabled'] );
	$mytop_side_countdown = ! empty( $mytop_side_settings['countdown_enabled'] );
	$mytop_side_url       = 'https://www.mytopbar.com';
	?>

	<section class="mytop-bar-card mytop-bar-side-card mytop-bar-welcome">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-info-outline"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Quick Start', 'mytop-notification-bar' ); ?></h3>
		</header>
		<div class="mytop-bar-card-body">
			<p class="mytop-bar-welcome-text"><?php esc_html_e( 'Create engaging notification bars to easily inform your audience and boost conversions.', 'mytop-notification-bar' ); ?></p>
			<ol class="mytop-bar-welcome-steps">
				<li>
					<span class="mytop-bar-welcome-num" aria-hidden="true">1</span>
					<span class="mytop-bar-welcome-step">
						<strong><?php esc_html_e( 'Write your message', 'mytop-notification-bar' ); ?></strong>
						<span><?php esc_html_e( 'Add your announcement in the General settings.', 'mytop-notification-bar' ); ?></span>
					</span>
				</li>
				<li>
					<span class="mytop-bar-welcome-num" aria-hidden="true">2</span>
					<span class="mytop-bar-welcome-step">
						<strong><?php esc_html_e( 'Customize the design', 'mytop-notification-bar' ); ?></strong>
						<span><?php esc_html_e( 'Choose a preset theme or personalize the look of your bar.', 'mytop-notification-bar' ); ?></span>
					</span>
				</li>
				<li>
					<span class="mytop-bar-welcome-num" aria-hidden="true">3</span>
					<span class="mytop-bar-welcome-step">
						<strong><?php esc_html_e( 'Save settings & go live', 'mytop-notification-bar' ); ?></strong>
						<span><?php esc_html_e( 'Save your settings and see how your notification bar looks on your website.', 'mytop-notification-bar' ); ?></span>
					</span>
				</li>
			</ol>
		</div>
	</section>

	<section class="mytop-bar-card mytop-bar-side-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-chart-bar"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'At a glance', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'How your bar is saved right now.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<p class="mytop-bar-side-status<?php echo $mytop_side_live ? ' is-live' : ' is-paused'; ?>">
				<span class="mytop-bar-side-dot" aria-hidden="true"></span>
				<?php echo $mytop_side_live ? esc_html__( 'Live on your site', 'mytop-notification-bar' ) : esc_html__( 'Paused', 'mytop-notification-bar' ); ?>
			</p>
			<ul class="mytop-bar-side-list">
				<li><span><?php esc_html_e( 'Position', 'mytop-notification-bar' ); ?></span><span><?php echo 'bottom' === $mytop_side_settings['position'] ? esc_html__( 'Bottom', 'mytop-notification-bar' ) : esc_html__( 'Top', 'mytop-notification-bar' ); ?></span></li>
				<li><span><?php esc_html_e( 'Theme', 'mytop-notification-bar' ); ?></span><span><?php echo esc_html( $mytop_side_theme ); ?></span></li>
				<li><span><?php esc_html_e( 'Shown on', 'mytop-notification-bar' ); ?></span><span><?php echo esc_html( $mytop_side_place ); ?></span></li>
				<li><span><?php esc_html_e( 'Countdown', 'mytop-notification-bar' ); ?></span><span><?php echo $mytop_side_countdown ? esc_html__( 'On', 'mytop-notification-bar' ) : esc_html__( 'Off', 'mytop-notification-bar' ); ?></span></li>
			</ul>
		</div>
	</section>

	<section class="mytop-bar-card mytop-bar-side-card">
		<header class="mytop-bar-card-head">
			<span class="mytop-bar-card-icon" aria-hidden="true"><span class="dashicons dashicons-editor-help"></span></span>
			<h3 class="mytop-bar-card-title"><?php esc_html_e( 'Help / Support', 'mytop-notification-bar' ); ?></h3>
			<p class="mytop-bar-card-desc"><?php esc_html_e( 'Guides, answers and our official links.', 'mytop-notification-bar' ); ?></p>
		</header>
		<div class="mytop-bar-card-body">
			<ul class="mytop-bar-side-links">
				<li><a href="<?php echo esc_url( $mytop_side_url . '/docs' ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-book" aria-hidden="true"></span><?php esc_html_e( 'Documentation', 'mytop-notification-bar' ); ?></a></li>
				<li><a href="<?php echo esc_url( $mytop_side_url . '/features' ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span><?php esc_html_e( 'Features', 'mytop-notification-bar' ); ?></a></li>
				<li><a href="<?php echo esc_url( $mytop_side_url . '/support' ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-sos" aria-hidden="true"></span><?php esc_html_e( 'Support', 'mytop-notification-bar' ); ?></a></li>
				<li><a href="<?php echo esc_url( $mytop_side_url . '/contact' ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-email-alt" aria-hidden="true"></span><?php esc_html_e( 'Contact us', 'mytop-notification-bar' ); ?></a></li>
				<li><a href="<?php echo esc_url( $mytop_side_url . '/about' ); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-info-outline" aria-hidden="true"></span><?php esc_html_e( 'About MyTopBar', 'mytop-notification-bar' ); ?></a></li>
			</ul>
		</div>
	</section>

</div><!-- /.mytop-bar-sidebar -->
