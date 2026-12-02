/**
 * Frontend behavior for the notification bar.
 *
 * @package MyTopNotificationBar
 */

( function () {
	'use strict';

	/**
	 * Starts the countdown of one bar.
	 *
	 * The countdown is the only behavior an inline bar shares with the fixed
	 * bar, so it is started per element.
	 *
	 * @param {Element} barEl    The bar that holds the countdown.
	 * @param {boolean} isInline Whether the bar sits in the content.
	 */
	function startCountdown( barEl, isInline ) {
		var target = barEl.querySelector( '.mytop-bar-countdown' );

		if ( ! target ) {
			return;
		}

		var endTimestamp = parseInt( target.getAttribute( 'data-end' ), 10 );

		if ( ! endTimestamp ) {
			return;
		}

		var daysEl    = target.querySelector( '.mytop-bar-days' );
		var hoursEl   = target.querySelector( '.mytop-bar-hours' );
		var minutesEl = target.querySelector( '.mytop-bar-minutes' );
		var secondsEl = target.querySelector( '.mytop-bar-seconds' );
		var interval  = null;
		var finished  = false;

		function pad( number ) {
			return ( number < 10 ) ? '0' + number : String( number );
		}

		// Stops the timer, and also covers a countdown that is over before it starts.
		function stop() {
			finished = true;

			if ( interval ) {
				window.clearInterval( interval );
				interval = null;
			}
		}

		function tick() {
			var diff = endTimestamp - Math.floor( Date.now() / 1000 );

			if ( diff <= 0 ) {
				var expiry = barEl.getAttribute( 'data-countdown-expiry' );

				if ( 'hide_countdown' === expiry ) {
					if ( target.parentNode ) {
						target.parentNode.removeChild( target );
					}
				} else if ( isInline ) {
					barEl.classList.add( 'mytop-bar-closed' );
				} else {
					expireBar();
				}

				stop();

				return;
			}

			daysEl.textContent    = pad( Math.floor( diff / 86400 ) );
			hoursEl.textContent   = pad( Math.floor( ( diff % 86400 ) / 3600 ) );
			minutesEl.textContent = pad( Math.floor( ( diff % 3600 ) / 60 ) );
			secondsEl.textContent = pad( diff % 60 );
		}

		tick();

		// Skip the timer when the countdown was already over.
		if ( ! finished ) {
			interval = window.setInterval( tick, 1000 );
		}
	}

	// Inline bars belong to the content, so the fixed bar is the only one that
	// takes part in dismissal, scrolling and auto-close.
	/**
	 * Tells whether a bar is past the end of its schedule.
	 *
	 * @param {Element} el The bar element.
	 * @return {boolean} Whether the schedule has ended.
	 */
	function isScheduleOver( el ) {
		var end = parseInt( el.getAttribute( 'data-schedule-end' ), 10 );

		return !! end && Math.floor( Date.now() / 1000 ) > end;
	}

	// The longest delay setTimeout() accepts, in milliseconds.
	var MAX_TIMEOUT = 2147483647;

	/**
	 * Runs a callback once the bar's schedule ends, since a page can stay open
	 * past it.
	 *
	 * @param {Element}  el       The bar element.
	 * @param {Function} callback Receives the bar element.
	 */
	function onScheduleEnd( el, callback ) {
		var end = parseInt( el.getAttribute( 'data-schedule-end' ), 10 );

		if ( ! end ) {
			return;
		}

		// The end second still shows the bar, so wait it out in steps setTimeout can hold.
		function wait() {
			var delay = ( end + 1 ) * 1000 - Date.now();

			if ( delay <= 0 ) {
				callback( el );
				return;
			}

			window.setTimeout( wait, Math.min( delay, MAX_TIMEOUT ) );
		}

		wait();
	}

	var expired = false;
	var autoCloseTimer = null;

	var bar = document.querySelector( '.mytop-bar:not(.mytop-bar-inline)' );
	var inlineBars = document.querySelectorAll( '.mytop-bar-inline' );
	var b;

	for ( b = 0; b < inlineBars.length; b++ ) {
		if ( isScheduleOver( inlineBars[ b ] ) ) {
			inlineBars[ b ].classList.add( 'mytop-bar-closed' );
		} else {
			startCountdown( inlineBars[ b ], true );
			onScheduleEnd(
				inlineBars[ b ],
				function ( el ) {
					el.classList.add( 'mytop-bar-closed' );
				}
			);
		}
	}

	if ( ! bar ) {
		return;
	}

	// The footer fallback leaves the bar at the end of the page, so put it first
	// in the body, where wp_body_open would have printed it.
	if ( bar.classList.contains( 'mytop-bar-fallback' ) ) {
		document.body.insertBefore( bar, document.body.firstChild );
	}

	/**
	 * Gets the cookie flags to append when writing the dismissal cookie.
	 *
	 * @return {string} The cookie flags, or empty string on non-HTTPS sites.
	 */
	function cookieFlags() {
		return ( 'https:' === window.location.protocol ) ? '; Secure' : '';
	}

	/**
	 * Reads a cookie value by name.
	 *
	 * @param {string} name The cookie name.
	 * @return {string} The cookie value, or an empty string.
	 */
	function getCookie( name ) {
		var parts = document.cookie.split( '; ' );
		var count = parts.length;
		var i;

		for ( i = 0; i < count; i++ ) {
			var pair = parts[ i ].split( '=' );

			if ( pair[ 0 ] === name ) {
				try {
					return decodeURIComponent( pair.slice( 1 ).join( '=' ) );
				} catch ( e ) {
					// A broken value counts as no cookie.
					return '';
				}
			}
		}

		return '';
	}

	// Tells which announcement the visitor closed.
	var dismissKey = bar.getAttribute( 'data-dismiss-key' ) || '';

	// A stored cookie only hides the bar if it belongs to this announcement.
	function isDismissed() {
		var stored = getCookie( 'mytop_bar_dismissed' );

		if ( ! stored ) {
			return false;
		}

		// Older markup has no key, so fall back to the plain flag.
		if ( ! dismissKey ) {
			return true;
		}

		return stored === dismissKey;
	}

	/**
	 * Remember the dismissal for the chosen number of days, or permanently.
	 */
	function rememberDismissal() {
		var days   = parseInt( bar.getAttribute( 'data-dismiss-days' ), 10 ) || 7;
		var expiry = new Date();

		if ( 'days' !== bar.getAttribute( 'data-dismiss' ) ) {
			days = 365; // One year: effectively permanent.
		}

		expiry.setTime( expiry.getTime() + days * 24 * 60 * 60 * 1000 );
		document.cookie = 'mytop_bar_dismissed=' + encodeURIComponent( dismissKey || '1' ) + '; expires=' + expiry.toUTCString() + '; path=/; SameSite=Lax' + cookieFlags();
	}

	var closeButton   = bar.querySelector( '.mytop-bar-close' );
	var ctaButton     = bar.querySelector( '.mytop-bar-cta' );
	var isReopen      = '1' === bar.getAttribute( 'data-reopen' );
	var isDismissible = bar.classList.contains( 'mytop-bar-dismissible' );

	/**
	 * Hide the bar and, optionally, remember the dismissal.
	 *
	 * @param {boolean} remember Whether to store the dismissal cookie.
	 */
	function closeBar( remember, allowReopen ) {
		bar.classList.add( 'mytop-bar-closed' );

		// Drop a pending auto-close so it cannot fire on a hidden bar.
		window.clearTimeout( autoCloseTimer );
		autoCloseStarted = false;

		if ( remember && isDismissible ) {
			rememberDismissal();
		}

		if ( isReopen && allowReopen !== false ) {
			showReopenButton();
		}
	}

	/**
	 * Shows the button that brings a dismissed bar back.
	 */
	function showReopenButton() {
		if ( expired || document.querySelector( '.mytop-bar-reopen' ) ) {
			return;
		}

		var reopen = document.createElement( 'button' );
		var label  = ( window.mytopBarL10n && window.mytopBarL10n.openLabel ) || 'Open notification bar';

		reopen.setAttribute( 'type', 'button' );
		reopen.setAttribute( 'aria-label', label );
		reopen.className = 'mytop-bar-reopen';
		reopen.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 16V5M8.5 8.5L12 5L15.5 8.5" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"/></svg>';

		if ( bar.classList.contains( 'mytop-bar-position-bottom' ) ) {
			reopen.className += ' mytop-bar-reopen-bottom';
		}

		reopen.addEventListener(
			'click',
			function () {
				bar.classList.remove( 'mytop-bar-closed' );
				// The head script hid the bar, so drop that class to show it again.
				document.documentElement.classList.remove( 'mytop-bar-dismissed' );
				// The visitor chose to bring the bar back, so a later visit should
				// show it again instead of hiding it behind the old dismissal.
				document.cookie = 'mytop_bar_dismissed=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/; SameSite=Lax' + cookieFlags();
				replayAnimation();
				reopen.parentNode.removeChild( reopen );

				// The reopened bar is visible, so it gets a fresh auto-close countdown.
				barShown = true;
				maybeStartAutoClose();
			}
		);

		document.body.appendChild( reopen );
	}

	/**
	 * Hides the bar for good once its countdown or schedule has ended.
	 */
	function expireBar() {
		var reopen = document.querySelector( '.mytop-bar-reopen' );

		expired = true;
		window.clearTimeout( autoCloseTimer );

		if ( reopen && reopen.parentNode ) {
			reopen.parentNode.removeChild( reopen );
		}

		bar.classList.add( 'mytop-bar-closed' );
	}

	/**
	 * Sends focus to the reopen button, so a keyboard visitor keeps their place.
	 */
	function focusReopenButton() {
		var reopen = document.querySelector( '.mytop-bar-reopen' );

		if ( reopen ) {
			reopen.focus();
		}
	}

	/**
	 * Restarts the entrance animation.
	 */
	function replayAnimation() {
		bar.style.animation = 'none';
		bar.offsetHeight; // Force a reflow so the animation restarts.
		bar.style.animation = '';
	}

	/**
	 * Start the auto-close countdown only once the bar is actually visible.
	 */
	var autoCloseStarted = false;
	var barShown         = false;

	function maybeStartAutoClose() {
		if ( ! barShown || autoCloseStarted ) {
			return;
		}

		if ( '1' === bar.getAttribute( 'data-scroll' ) && ! bar.classList.contains( 'mytop-bar-scroll-shown' ) ) {
			return;
		}

		autoCloseStarted = true;

		var seconds = parseInt( bar.getAttribute( 'data-autoclose' ), 10 );

		if ( ! seconds ) {
			return;
		}

		autoCloseTimer = window.setTimeout(
			function () {
				closeBar( false );
			},
			seconds * 1000
		);
	}

	// Only honor a previous dismissal while dismissal is actually enabled.
	if ( isDismissible && isDismissed() ) {
		if ( isReopen ) {
			// With a reopen button enabled, persist the affordance so the
			// visitor can bring the bar back after a reload.
			bar.classList.add( 'mytop-bar-closed' );
			showReopenButton();
		} else {
			bar.parentNode.removeChild( bar );
			// The bar is removed, so there is nothing left to set up.
			return;
		}
	} else {
		barShown = true;
	}

	// The bar stays in a cached page after the end of its schedule.
	if ( isScheduleOver( bar ) ) {
		expireBar();

		return;
	}

	// A page can outlive the schedule.
	onScheduleEnd( bar, expireBar );

	if ( closeButton ) {
		closeButton.addEventListener(
			'click',
			function () {
				closeBar( true );
				focusReopenButton();
			}
		);
	}

	if ( ctaButton && '1' === bar.getAttribute( 'data-close-cta' ) ) {
		ctaButton.addEventListener(
			'click',
			function () {
				closeBar( true );
				focusReopenButton();
			}
		);
	}

	// Display the bar after the chosen scroll distance, and hide it again on scroll-up.
	if ( '1' === bar.getAttribute( 'data-scroll' ) ) {
		var scrollOffset = parseInt( bar.getAttribute( 'data-scroll-offset' ), 10 ) || 0;

		function toggleBarOnScroll() {
			if ( window.scrollY >= scrollOffset ) {
				bar.classList.add( 'mytop-bar-scroll-shown' );
			} else {
				bar.classList.remove( 'mytop-bar-scroll-shown' );
			}

			maybeStartAutoClose();
		}

		window.addEventListener( 'scroll', toggleBarOnScroll, { passive: true } );
		toggleBarOnScroll();
	}

	// Start the auto-close timer once the bar is visible.
	maybeStartAutoClose();

	startCountdown( bar, false );
} )();
