
( function () {
	'use strict';
	var config = window.gachireaiPlanBannerNotice || {};
	if ( ! config.html || ! config.id ) {
		return;
	}
	function create_notice() {
		if ( ! window.wp || ! wp.data ) {
			return;
		}
		var notices = wp.data.dispatch( 'core/notices' );
		if ( ! notices ) {
			return;
		}
		var existing = wp.data.select( 'core/notices' );
		if ( ! existing ) {
			return;
		}
		var notices_now = existing.getNotices();
		for ( var i = 0; i < notices_now.length; i++ ) {
			if ( notices_now[ i ].id === config.id ) {
				return;
			}
		}
		notices.createNotice( 'info', config.html, {
			id: config.id,
			className: config.className || '',
			isDismissible: false,
			speak: false,
			__unstableHTML: true
		} );
	}
	if ( window.wp && wp.domReady ) {
		wp.domReady( create_notice );
	} else {
		document.addEventListener( 'DOMContentLoaded', create_notice );
	}
} )();
