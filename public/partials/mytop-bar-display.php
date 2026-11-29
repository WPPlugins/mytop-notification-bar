<?php
/**
 * The frontend announcement bar template.
 *
 * @package MyTopNotificationBar
 */

namespace MyTop\NotificationBar;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$mytop_settings = isset( $args ) ? $args : array();
$mytop_settings = wp_parse_args( $mytop_settings, mytop_bar_default_settings() );

$mytop_inline  = ! empty( $mytop_settings['inline'] );
$mytop_classes = array( 'mytop-bar' );

if ( $mytop_inline ) {
	$mytop_classes[] = 'mytop-bar-inline';
} else {
	$mytop_classes[] = 'mytop-bar-position-' . $mytop_settings['position'];

	if ( $mytop_settings['dismissible'] ) {
		$mytop_classes[] = 'mytop-bar-dismissible';
	}

	if ( $mytop_settings['sticky'] ) {
		$mytop_classes[] = 'mytop-bar-sticky';
	}

	if ( ! empty( $mytop_settings['fallback'] ) ) {
		$mytop_classes[] = 'mytop-bar-fallback';
	}
}

if ( ! empty( $mytop_settings['custom_class'] ) ) {
	foreach ( explode( ' ', trim( $mytop_settings['custom_class'] ) ) as $mytop_custom ) {
		$mytop_custom = sanitize_html_class( $mytop_custom );

		if ( $mytop_custom ) {
			$mytop_classes[] = $mytop_custom;
		}
	}
}

$mytop_bar_attrs = '';

$mytop_id_attr = '';

// Custom ID for the bar, when set.
if ( ! $mytop_inline && ! empty( $mytop_settings['custom_id'] ) ) {
	$mytop_id_attr = ' id="' . esc_attr( $mytop_settings['custom_id'] ) . '"';
}

if ( ! $mytop_inline ) {
	if ( 'none' !== $mytop_settings['bar_animation'] ) {
		$mytop_bar_attrs .= ' data-animation="' . esc_attr( $mytop_settings['bar_animation'] ) . '"';
	}

	$mytop_bar_attrs .= ' data-dismiss="' . esc_attr( $mytop_settings['dismiss_type'] ) . '" data-dismiss-days="' . esc_attr( absint( $mytop_settings['dismiss_days'] ) ) . '" data-dismiss-key="' . esc_attr( mytop_bar_dismiss_key( $mytop_settings ) ) . '"';

	if ( $mytop_settings['display_on_scroll'] ) {
		$mytop_bar_attrs .= ' data-scroll="1" data-scroll-offset="' . esc_attr( absint( $mytop_settings['display_scroll_offset'] ) ) . '"';
	}

	if ( $mytop_settings['close_on_cta'] ) {
		$mytop_bar_attrs .= ' data-close-cta="1"';
	}

	if ( $mytop_settings['reopen_button'] ) {
		$mytop_bar_attrs .= ' data-reopen="1"';
	}

	if ( $mytop_settings['auto_close'] ) {
		$mytop_bar_attrs .= ' data-autoclose="' . esc_attr( absint( $mytop_settings['auto_close_seconds'] ) ) . '"';
	}
}

// A cached page keeps its markup, so the script checks the end time again.
if ( ! empty( $mytop_settings['schedule_enabled'] ) ) {
	$mytop_schedule_end = mytop_bar_parse_datetime( $mytop_settings['schedule_end'] );

	if ( $mytop_schedule_end ) {
		$mytop_bar_attrs .= ' data-schedule-end="' . esc_attr( $mytop_schedule_end ) . '"';
	}
}

$mytop_countdown_now = time();
$mytop_countdown_end = mytop_bar_countdown_timestamp( $mytop_settings );
$mytop_has_countdown = 0 < $mytop_countdown_end && $mytop_countdown_now < $mytop_countdown_end;
$mytop_has_button    = ( ! empty( $mytop_settings['cta_enabled'] ) && ! empty( $mytop_settings['cta_text'] ) );

if ( $mytop_has_countdown ) {
	$mytop_bar_attrs .= ' data-countdown-expiry="' . esc_attr( $mytop_settings['countdown_expiry'] ) . '"';
}

// The inline bar sits in the content flow, where a landmark would repeat for
// every instance; only the fixed bar is a page region.
$mytop_bar_aria = $mytop_inline ? '' : ' role="region" aria-label="' . esc_attr__( 'Announcement', 'mytop-notification-bar' ) . '"';
?>

<div class="<?php echo esc_attr( implode( ' ', $mytop_classes ) ); ?>"<?php echo $mytop_id_attr; // phpcs:ignore WordPress.Security.EscapeOutput -- Built with esc_attr() above. ?><?php echo $mytop_bar_aria; // phpcs:ignore WordPress.Security.EscapeOutput -- Built with esc_attr() above. ?><?php echo $mytop_bar_attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- Every value escaped with esc_attr() or absint() above. ?>>
	<div class="mytop-bar-content mytop-bar-cta-<?php echo esc_attr( $mytop_settings['cta_position'] ); ?>">
		<p class="mytop-bar-message"><?php echo wp_kses_post( $mytop_settings['message'] ); ?></p>

		<?php if ( $mytop_has_countdown ) : ?>
			<?php
			$mytop_countdown_class = 'mytop-bar-countdown';

			if ( 'boxed' === $mytop_settings['countdown_style'] ) {
				$mytop_countdown_class .= ' mytop-bar-countdown-boxed';
			}
			?>
			<?php
			// Real numbers from the start, so the bar is right before the script runs.
			$mytop_left    = max( 0, $mytop_countdown_end - $mytop_countdown_now );
			$mytop_days    = sprintf( '%02d', floor( $mytop_left / 86400 ) );
			$mytop_hours   = sprintf( '%02d', floor( ( $mytop_left % 86400 ) / 3600 ) );
			$mytop_minutes = sprintf( '%02d', floor( ( $mytop_left % 3600 ) / 60 ) );
			$mytop_seconds = sprintf( '%02d', $mytop_left % 60 );
			?>
			<span class="<?php echo esc_attr( $mytop_countdown_class ); ?>" data-end="<?php echo esc_attr( $mytop_countdown_end ); ?>">
				<span class="mytop-bar-unit">
					<span class="mytop-bar-days"><?php echo esc_html( $mytop_days ); ?></span>
					<?php if ( 'boxed' === $mytop_settings['countdown_style'] ) : ?>
						<span class="mytop-bar-unit-label"><?php esc_html_e( 'Days', 'mytop-notification-bar' ); ?></span>
					<?php endif; ?>
				</span>
				<?php if ( 'inline' === $mytop_settings['countdown_style'] ) : ?>
					<span class="mytop-bar-sep">:</span>
				<?php endif; ?>
				<span class="mytop-bar-unit">
					<span class="mytop-bar-hours"><?php echo esc_html( $mytop_hours ); ?></span>
					<?php if ( 'boxed' === $mytop_settings['countdown_style'] ) : ?>
						<span class="mytop-bar-unit-label"><?php esc_html_e( 'Hours', 'mytop-notification-bar' ); ?></span>
					<?php endif; ?>
				</span>
				<?php if ( 'inline' === $mytop_settings['countdown_style'] ) : ?>
					<span class="mytop-bar-sep">:</span>
				<?php endif; ?>
				<span class="mytop-bar-unit">
					<span class="mytop-bar-minutes"><?php echo esc_html( $mytop_minutes ); ?></span>
					<?php if ( 'boxed' === $mytop_settings['countdown_style'] ) : ?>
						<span class="mytop-bar-unit-label"><?php esc_html_e( 'Minutes', 'mytop-notification-bar' ); ?></span>
					<?php endif; ?>
				</span>
				<?php if ( 'inline' === $mytop_settings['countdown_style'] ) : ?>
					<span class="mytop-bar-sep">:</span>
				<?php endif; ?>
				<span class="mytop-bar-unit">
					<span class="mytop-bar-seconds"><?php echo esc_html( $mytop_seconds ); ?></span>
					<?php if ( 'boxed' === $mytop_settings['countdown_style'] ) : ?>
						<span class="mytop-bar-unit-label"><?php esc_html_e( 'Seconds', 'mytop-notification-bar' ); ?></span>
					<?php endif; ?>
				</span>
			</span>
		<?php endif; ?>

		<?php if ( $mytop_has_button ) : ?>
			<?php
			$mytop_cta_class = 'mytop-bar-cta';

			if ( 'link' === $mytop_settings['cta_style'] ) {
				$mytop_cta_class .= ' mytop-bar-link';
			} else {
				$mytop_cta_class .= ' mytop-bar-button';

				if ( 'outline' === $mytop_settings['cta_style'] ) {
					$mytop_cta_class .= ' mytop-bar-outline';
				}
			}

			$mytop_cta_attrs = '';
			$mytop_rel       = array();

			if ( $mytop_settings['cta_new_tab'] ) {
				$mytop_cta_attrs .= ' target="_blank"';
				$mytop_rel[]      = 'noopener';
				$mytop_rel[]      = 'noreferrer';
			}

			if ( $mytop_settings['cta_nofollow'] ) {
				$mytop_rel[] = 'nofollow';
			}

			if ( $mytop_settings['cta_sponsored'] ) {
				$mytop_rel[] = 'sponsored';
			}

			if ( ! empty( $mytop_rel ) ) {
				$mytop_cta_attrs .= ' rel="' . esc_attr( implode( ' ', array_unique( $mytop_rel ) ) ) . '"';
			}
			?>
			<?php if ( ! empty( $mytop_settings['cta_url'] ) ) : ?>
				<a class="<?php echo esc_attr( $mytop_cta_class ); ?>" href="<?php echo esc_url( $mytop_settings['cta_url'] ); ?>"<?php echo $mytop_cta_attrs; // phpcs:ignore WordPress.Security.EscapeOutput -- Composed from static strings and esc_attr() output. ?>><?php echo esc_html( $mytop_settings['cta_text'] ); ?></a>
			<?php else : ?>
				<div class="<?php echo esc_attr( $mytop_cta_class ); ?>"><?php echo esc_html( $mytop_settings['cta_text'] ); ?></div>
			<?php endif; ?>
		<?php endif; ?>
	</div>

	<?php if ( ! $mytop_inline && $mytop_settings['dismissible'] ) : ?>
		<button class="mytop-bar-close" type="button" aria-label="<?php esc_attr_e( 'Close notification bar', 'mytop-notification-bar' ); ?>"><svg width="24" height="24" class="mytop-bar-close-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><path d="m17.63 5.61-5.61 5.61-5.609-5.61-.801.801 5.61 5.61-5.61 5.61.801.8 5.61-5.609 5.61 5.61.8-.801-5.609-5.61 5.61-5.61" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
	<?php endif; ?>
</div>


