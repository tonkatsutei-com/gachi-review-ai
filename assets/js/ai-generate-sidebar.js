
( function () {
	'use strict';
	var MOBILE_QUERY = '(max-width: 782px)';
	var SIDEBAR_BOX_ID = 'gachireai-ai-sidebar-box';
	var FLOATING_ID    = 'gachireai-ai-floating';
	function ready( fn ) {
		if ( 'loading' !== document.readyState ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}
	function isMobile() {
		return 'matchMedia' in window && window.matchMedia( MOBILE_QUERY ).matches;
	}
	function removeById( id ) {
		var el = document.getElementById( id );
		if ( el && el.parentNode ) {
			el.parentNode.removeChild( el );
		}
	}
	ready( function () {
		var source = document.getElementById( 'gachireai-ai-sidebar-source' );
		if ( ! source ) {
			return;
		}
		function findSidebar() {
			return document.querySelector( '.interface-complementary-area' )
				|| document.querySelector( '.interface-interface-skeleton__sidebar' )
				|| document.querySelector( '.editor-sidebar' )
				|| document.querySelector( '.edit-post-sidebar' );
		}
		function findTarget() {
			var sidebar = findSidebar();
			var first   = null;
			if ( sidebar ) {
				first = sidebar.querySelector( '.components-panel' )
					|| sidebar.querySelector( '.components-panel__body' );
				if ( first && first.parentNode ) {
					return { container: first.parentNode, before: first };
				}
				var fill = sidebar.querySelector( '.interface-complementary-area__fill' );
				if ( fill ) {
					return { container: fill, before: fill.firstChild };
				}
				return { container: sidebar, before: sidebar.firstChild };
			}
			first = document.querySelector( '.components-panel' ) || document.querySelector( '.components-panel__body' );
			if ( first && first.parentNode ) {
				return { container: first.parentNode, before: first };
			}
			return null;
		}
		function ensureSidebar() {
			var target = findTarget();
			if ( ! target || ! target.container ) {
				return;
			}
			if ( target.container.querySelector( '[data-gachireai-ai-generate-box]' ) ) {
				return;
			}
			var template = source.firstElementChild;
			if ( ! template ) {
				return;
			}
			var box = template.cloneNode( true );
			box.id = SIDEBAR_BOX_ID;
			box.classList.add( 'gachireai-ai-sidebar-box' );
			target.container.insertBefore( box, target.before );
		}
		function ensureFloating() {
			if ( document.getElementById( FLOATING_ID ) ) {
				return;
			}
			var box = source.querySelector( '[data-gachireai-ai-generate-box]' );
			if ( ! box ) {
				return;
			}
			var floating = box.cloneNode( true );
			floating.id = FLOATING_ID;
			floating.classList.add( 'gachireai-ai-floating' );
			document.body.appendChild( floating );
		}
		function inject() {
			if ( isMobile() ) {
				removeById( SIDEBAR_BOX_ID );
				ensureFloating();
			} else {
				removeById( FLOATING_ID );
				ensureSidebar();
			}
		}
		inject();
		window.setInterval( inject, 500 );
	} );
} )();
