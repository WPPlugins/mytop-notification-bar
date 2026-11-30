/**
 * Settings screen behavior for the notification bar.
 *
 * @package MyTopNotificationBar
 */

jQuery(
	function ( $ ) {
		'use strict';

		var $themeToggle = $( '#mytop-bar-theme-toggle' );

		if ( $themeToggle.length ) {
			$themeToggle.on(
				'click',
				function () {
					var isDark = ! $( 'html' ).hasClass( 'mytop-bar-theme-dark' );

					$( 'html' ).toggleClass( 'mytop-bar-theme-dark', isDark );

					try {
						window.localStorage.setItem( 'mytop-bar-theme', isDark ? 'dark' : 'light' );
					} catch ( e ) {
						// Storage can be blocked.
					}
				}
			);
		}

		// Deferred, so the color input holds its new value when the form reads it.
		function notifyChanged() {
			window.setTimeout(
				function () {
					$( '#mytop-bar-settings-form' ).trigger( 'mytop:changed' );
				},
				0
			);
		}

		$( '.mytop-bar-color-picker' ).wpColorPicker(
			{
				change: notifyChanged,
				clear: notifyChanged
			}
		);

		var $tabs   = $( '.mytop-bar-tab' );
		var $panels = $( '.mytop-bar-tab-panel' );

		/**
		 * Shows one settings panel and hides the others.
		 *
		 * @param {string} name Panel name.
		 */
		function showPanel( name ) {
			$tabs.each(
				function () {
					var active = $( this ).data( 'panel' ) === name;

					$( this ).toggleClass( 'is-active', active );
					$( this ).attr( 'aria-selected', active ? 'true' : 'false' );
				}
			);

			$panels.each(
				function () {
					var active = $( this ).data( 'panel' ) === name;

					$( this ).toggleClass( 'is-active', active );
					$( this ).attr( 'hidden', ! active );
				}
			);
		}

		/**
		 * Reads the panel name from the URL hash.
		 *
		 * @return {string|null} Panel name, or null when the hash names none.
		 */
		function tabFromHash() {
			var hash = window.location.hash.replace( '#', '' );

			if ( ! hash ) {
				return null;
			}

			return $tabs.filter(
				function () {
					return $( this ).data( 'panel' ) === hash;
				}
			).length ? hash : null;
		}

		$tabs.on(
			'click',
			function ( event ) {
				var name = $( this ).data( 'panel' );

				event.preventDefault();
				showPanel( name );

				if ( window.history && window.history.replaceState ) {
					window.history.replaceState( null, '', '#' + name );
				} else {
					window.location.hash = name;
				}
			}
		);

		var initialTab = tabFromHash();

		if ( initialTab ) {
			showPanel( initialTab );
		}

		/**
		 * Keeps a field disabled unless its toggle is on.
		 *
		 * @param {string} name     Setting name of the toggle.
		 * @param {string} selector Field the toggle enables.
		 */
		function bindToggle( name, selector ) {
			$( 'input[name="mytop_bar_settings[' + name + ']"]' ).on(
				'change',
				function () {
					$( selector ).prop( 'disabled', ! this.checked );
				}
			).trigger( 'change' );
		}

		bindToggle( 'hide_on_mobile', '#mytop-hide-width' );
		bindToggle( 'display_on_scroll', '#mytop-scroll-offset' );
		bindToggle( 'auto_close', '#mytop-auto-close-seconds' );
		bindToggle( 'schedule_enabled', '#mytop-schedule-start, #mytop-schedule-end' );
		bindToggle( 'countdown_enabled', '#mytop-countdown-end' );

		// The dismiss days field follows a radio group instead of a toggle.
		$( 'input[name="mytop_bar_settings[dismiss_type]"]' ).on(
			'change',
			function () {
				var value = $( 'input[name="mytop_bar_settings[dismiss_type]"]:checked' ).val();

				$( '#mytop-dismiss-days' ).prop( 'disabled', 'days' !== value );
			}
		).trigger( 'change' );

		if ( $( '.mytop-bar-pages-field' ).length ) {
			$( 'input[name="mytop_bar_settings[show_on]"]' ).on(
				'change',
				function () {
					var value = $( 'input[name="mytop_bar_settings[show_on]"]:checked' ).val();

					$( '.mytop-bar-pages-field' ).toggleClass( 'is-visible', 'pages' === value );
				}
			).trigger( 'change' );
		}

		if ( $( '.mytop-bar-cta-styles' ).length ) {
			$( 'input[name="mytop_bar_settings[cta_style]"]' ).on(
				'change',
				function () {
					var value = $( 'input[name="mytop_bar_settings[cta_style]"]:checked' ).val();

					$( '.mytop-bar-cta-styles' ).toggleClass( 'is-visible', 'link' !== value );
				}
			).trigger( 'change' );
		}

		$( 'input[name="mytop_bar_settings[visibility]"]' ).on(
			'change',
			function () {
				var value = $( 'input[name="mytop_bar_settings[visibility]"]:checked' ).val();

				$( '.mytop-bar-roles-field' ).toggleClass( 'is-visible', 'roles' === value );
			}
		).trigger( 'change' );

		var $scheduleStart = $( '#mytop-schedule-start' );
		var $scheduleEnd   = $( '#mytop-schedule-end' );

		// Keeps the end date from being set before the start date.
		function linkSchedule() {
			$scheduleEnd.attr( 'min', $scheduleStart.val() || null );
			$scheduleStart.attr( 'max', $scheduleEnd.val() || null );
		}

		$( '#mytop-schedule-start, #mytop-schedule-end' ).on( 'change', linkSchedule );
		linkSchedule();

		$( 'select[name="mytop_bar_settings[countdown_style]"]' ).on(
			'change',
			function () {
				$( '.mytop-bar-countdown-unit-fields' ).toggleClass( 'is-disabled', 'boxed' !== this.value );
			}
		).trigger( 'change' );

		$( '[data-confirm]' ).on(
			'click',
			function () {
				return window.confirm( $( this ).data( 'confirm' ) );
			}
		);

		// Different design presets are applied when a style card is picked.
		var designPresets  = ( window.mytopBar && window.mytopBar.designPresets ) ? window.mytopBar.designPresets : null;
		var $styleInputs   = $( 'input[name="mytop_bar_settings[design_style]"]' );
		var applyingPreset = false;
		var suppressUntil  = 0;

		// Filled in below. Discard uses it to re-render the design controls.
		var resyncDesignUi = null;

		function currentStyle() {
			return $( 'input[name="mytop_bar_settings[design_style]"]:checked' ).val();
		}

		if ( designPresets && $styleInputs.length ) {
			var designFields = [];

			$.each(
				designPresets,
				function ( key, preset ) {
					if ( ! preset || ! preset.values ) {
						return;
					}

					$.each(
						preset.values,
						function ( name ) {
							if ( designFields.indexOf( name ) === -1 ) {
								designFields.push( name );
							}
						}
					);
				}
			);

			function fillDesignField( name, value ) {
				var $field = $( '[name="mytop_bar_settings[' + name + ']"]' );

				if ( ! $field.length ) {
					return;
				}

				if ( $field.is( '.mytop-bar-color-picker' ) && $.isFunction( $.fn.wpColorPicker ) ) {
					if ( '' === value ) {
						$field.val( '' );
						$field.wpColorPicker( 'color', '' );
					} else {
						$field.wpColorPicker( 'color', value );
					}
				} else {
					$field.val( value );
				}
			}

			function updateThemeCards() {
				var value = currentStyle();

				$styleInputs.each(
					function () {
						$( this ).closest( '.mytop-bar-theme-card' ).toggleClass( 'is-selected', this.value === value );
					}
				);
			}

			// Colors follow the theme, so they are locked unless the style is custom.
			function updateColorLock() {
				var locked = ( 'custom' !== currentStyle() );

				$( '.mytop-bar-color-picker' ).each(
					function () {
						$( this ).prop( 'disabled', locked );
						$( this ).closest( '.wp-picker-container' ).toggleClass( 'mytop-bar-color-locked', locked );
					}
				);
			}

			resyncDesignUi = function () {
				updateThemeCards();
				updateColorLock();
			};

			$styleInputs.on(
				'change',
				function () {
					var preset = designPresets[ $( this ).val() ];

					updateThemeCards();

					if ( ! preset || ! preset.values ) {
						return;
					}

					applyingPreset = true;
					suppressUntil  = Date.now() + 700;

					$.each(
						preset.values,
						function ( name, value ) {
							if ( value !== null && value !== undefined ) {
								fillDesignField( name, value );
							}
						}
					);

					applyingPreset = false;
				}
			);

			$styleInputs.on( 'change', updateColorLock );
			updateThemeCards();
			updateColorLock();

			// A design field edited by hand means the style is no longer a preset.
			$( document ).on(
				'change',
				function ( event ) {
					if ( applyingPreset || Date.now() < suppressUntil || 'custom' === currentStyle() ) {
						return;
					}

					var target = event.target || {};
					var match  = target.name ? String( target.name ).match( /^mytop_bar_settings\[([^\]]+)\]$/ ) : null;

					if ( match && designFields.indexOf( match[1] ) !== -1 ) {
						$( 'input[name="mytop_bar_settings[design_style]"][value="custom"]' ).prop( 'checked', true ).trigger( 'change' );
					}
				}
			);
		}

		var $settingsForm = $( '#mytop-bar-settings-form' );
		var $fields       = $settingsForm.find( 'input, select, textarea' );
		var savedState    = $settingsForm.length ? $settingsForm.serialize() : '';
		var initialState  = [];

		// Values as they are in the form right now.
		function currentFieldState() {
			var state = [];

			$fields.each(
				function () {
					state.push( { value: this.value, checked: this.checked } );
				}
			);

			return state;
		}

		// Values from the last save, so a discard can put them back.
		function captureInitialState() {
			initialState = currentFieldState();
		}

		function syncDirtyState() {
			$settingsForm.toggleClass( 'is-dirty', $settingsForm.serialize() !== savedState );
		}

		// Only what was sent counts as saved, so edits made meanwhile stay unsaved.
		function markSaved( snapshot ) {
			snapshot = snapshot || { serialized: $settingsForm.serialize(), fields: currentFieldState() };

			savedState   = snapshot.serialized;
			initialState = snapshot.fields;

			syncDirtyState();
		}

		captureInitialState();
		$settingsForm.on( 'input change mytop:changed', syncDirtyState );

		// Without this class the bar stays visible, so a page without script can still save.
		$( '.mytop-bar-settings' ).addClass( 'is-enhanced' );

		// Edits are lost when the screen is left without saving.
		window.addEventListener(
			'beforeunload',
			function ( event ) {
				if ( ! $settingsForm.hasClass( 'is-dirty' ) ) {
					return;
				}

				event.preventDefault();
				event.returnValue = '';
			}
		);

		// Fields that show or lock other fields, re-applied after a discard.
		var conditionalFields = [ 'show_on', 'visibility', 'cta_style', 'dismiss_type', 'hide_on_mobile', 'display_on_scroll', 'auto_close', 'schedule_enabled', 'countdown_enabled', 'countdown_style' ];

		var $discardModal  = $( '.mytop-bar-modal' );
		var $discardButton = $( '.mytop-bar-discard-button', $settingsForm );

		function openDiscardModal() {
			if ( ! $discardModal.length ) {
				return;
			}

			$discardModal.prop( 'hidden', false );
			$( 'body' ).addClass( 'mytop-bar-modal-open' );
			$( '.mytop-bar-modal-cancel', $discardModal ).trigger( 'focus' );
		}

		function closeDiscardModal() {
			$discardModal.prop( 'hidden', true );
			$( 'body' ).removeClass( 'mytop-bar-modal-open' );

			if ( $settingsForm.hasClass( 'is-dirty' ) ) {
				$discardButton.trigger( 'focus' );
			}
		}

		// Puts every field back to the value of the last save, without a page load.
		function discardChanges() {
			$fields.each(
				function ( index ) {
					var state  = initialState[ index ];
					var $field = $( this );

					if ( ! state || 'file' === this.type ) {
						return;
					}

					if ( 'checkbox' === this.type || 'radio' === this.type ) {
						this.checked = state.checked;

						return;
					}

					if ( $field.hasClass( 'mytop-bar-color-picker' ) && $.isFunction( $.fn.wpColorPicker ) ) {
						$field.wpColorPicker( 'color', state.value );
					}

					$field.val( state.value );
				}
			);

			$.each(
				conditionalFields,
				function ( index, name ) {
					$settingsForm.find( '[name="mytop_bar_settings[' + name + ']"]' ).trigger( 'change' );
				}
			);

			if ( resyncDesignUi ) {
				resyncDesignUi();
			}

			markSaved();
		}

		if ( $discardModal.length ) {
			$settingsForm.on(
				'click',
				'.mytop-bar-discard-button',
				function ( event ) {
					event.preventDefault();

					if ( $settingsForm.find( '#submit' ).prop( 'disabled' ) ) {
						return;
					}

					openDiscardModal();
				}
			);

			$discardModal.on( 'click', '.mytop-bar-modal-cancel, .mytop-bar-modal-close', closeDiscardModal );

			$discardModal.on(
				'click',
				'.mytop-bar-modal-confirm',
				function () {
					discardChanges();
					closeDiscardModal();
				}
			);

			$discardModal.on(
				'click',
				function ( event ) {
					if ( event.target === this ) {
						closeDiscardModal();
					}
				}
			);

			$( document ).on(
				'keydown',
				function ( event ) {
					if ( ( 'Escape' === event.key || 'Esc' === event.key ) && ! $discardModal.prop( 'hidden' ) ) {
						closeDiscardModal();
					}
				}
			);
		}

		if ( $settingsForm.length && window.mytopBar ) {
			var $saveButton   = $( '#submit', $settingsForm );
			var $saveLabel    = $( '.mytop-bar-save-label', $saveButton );
			var saveLabelText = $saveLabel.text();

			function showToast( type, message ) {
				$( '.mytop-bar-toast' ).remove();

				var isError = 'error' === type;
				var icon    = isError ? 'dashicons-dismiss' : 'dashicons-yes';

				var $toast = $( '<div></div>' )
					.addClass( 'mytop-bar-toast mytop-bar-toast-' + type )
					.attr( 'role', isError ? 'alert' : 'status' )
					.append(
						$( '<span class="mytop-bar-toast-icon" aria-hidden="true"></span>' ).append(
							$( '<span></span>' ).addClass( 'dashicons ' + icon )
						)
					)
					.append( $( '<span class="mytop-bar-toast-text"></span>' ).text( message ) )
					.appendTo( document.body );

				window.setTimeout(
					function () {
						$toast.addClass( 'is-in' );
					},
					20
				);

				window.setTimeout(
					function () {
						$toast.removeClass( 'is-in' );

						window.setTimeout(
							function () {
								$toast.remove();
							},
							300
						);
					},
					2800
				);
			}

			function doneSaving( response, snapshot ) {
				if ( response && response.success ) {
					showToast( 'success', response.data && response.data.message ? response.data.message : mytopBar.saved );
					markSaved( snapshot );
				} else {
					showToast( 'error', response && response.data && response.data.message ? response.data.message : mytopBar.error );
				}

				$saveButton.prop( 'disabled', false ).removeClass( 'is-saving' );
				$saveLabel.text( saveLabelText );
			}

			$settingsForm.on(
				'submit',
				function ( event ) {
					event.preventDefault();

					// One save at a time; the button holds that state.
					if ( $saveButton.prop( 'disabled' ) ) {
						return;
					}

					var snapshot = {
						serialized: $settingsForm.serialize(),
						fields: currentFieldState()
					};

					$saveButton.prop( 'disabled', true ).addClass( 'is-saving' );
					$saveLabel.text( mytopBar.saving );

					$.post(
						mytopBar.ajaxUrl,
						'action=mytop_save_settings&nonce=' + encodeURIComponent( mytopBar.nonce ) + '&' + snapshot.serialized,
						function ( response ) {
							doneSaving( response, snapshot );
						}
					).fail(
						function () {
							doneSaving( null, snapshot );
						}
					);
				}
			);
		}

		// Review request: rating thanks the user, then closes the notice.
		var $reviewRate = $( '.mytop-bar-review-notice-rate' );

		if ( $reviewRate.length ) {
			$reviewRate.on(
				'click',
				function ( event ) {
					var $button = $( this );

					if ( $button.hasClass( 'is-thanks' ) ) {
						event.preventDefault();
						return;
					}

					// Opened inside the click, so the browser does not block it.
					window.open( $button.attr( 'href' ), '_blank', 'noopener' );
					event.preventDefault();

					$button
						.addClass( 'is-thanks' )
						.text( mytopBar.reviewThanks )
						.css( 'pointer-events', 'none' );

					$button.parent().find( 'a' ).not( $button ).hide();

					window.setTimeout(
						function () {
							$( '.mytop-bar-review-notice' ).hide();
						},
						1000
					);
				}
			);
		}
	}
);
