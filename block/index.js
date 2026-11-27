/**
 * Editor registration for the notification bar block.
 *
 * The block carries no attributes: its markup comes from the plugin settings
 * and is rendered by PHP on the front end, so the editor only shows a
 * placeholder where the bar will appear.
 *
 * @package MyTopNotificationBar
 */

( function ( blocks, element, i18n, blockEditor ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;

	blocks.registerBlockType( 'mytop-bar/notification-bar', {
		edit: function () {
			return el(
				'div',
				useBlockProps( { className: 'mytop-bar-block-preview' } ),
				el( 'span', { className: 'mytop-bar-block-preview-badge', 'aria-hidden': 'true' } ),
				el(
					'span',
					{ className: 'mytop-bar-block-preview-text' },
					__( 'Notification bar', 'mytop-notification-bar' )
				),
				el(
					'span',
					{ className: 'mytop-bar-block-preview-note' },
					__( 'Rendered from the plugin settings on the front end.', 'mytop-notification-bar' )
				)
			);
		},

		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.i18n, window.wp.blockEditor );
