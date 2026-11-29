
( function () {
	'use strict';
	var config = window.gachireaiPlanNotice || {};
	var i18n   = config.i18n || {};
	if ( ! config.ajaxUrl || ! config.action ) {
		return;
	}
	function find_dismiss_link( target ) {
		if ( ! target || 'function' !== typeof target.closest ) {
			return null;
		}
		return target.closest( '.gachireai-plan-notice__dismiss' );
	}
	function handle_click( event ) {
		var link = find_dismiss_link( event.target );
		if ( ! link ) {
			return;
		}
		event.preventDefault();
		var notice = link.closest( '.gachireai-plan-notice' );
		var data   = new FormData();
		data.append( 'action', config.action );
		data.append( '_wpnonce', config.nonce || '' );
		window.fetch( config.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: data } )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( json ) {
				if ( ! json || ! json.success ) {
					throw new Error( ( json && json.data && json.data.message ) || i18n.requestFailed || '' );
				}
				if ( notice && notice.parentNode ) {
					notice.parentNode.removeChild( notice );
				}
			} )
			.catch( function ( error ) {
				window.alert( ( error && error.message ) || i18n.requestFailed || '' );
			} );
	}
	document.addEventListener( 'click', handle_click );
} )();
