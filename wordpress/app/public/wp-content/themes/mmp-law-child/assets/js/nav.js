/**
 * Header behaviour: the overlay menu, the scrolled header state, and the
 * back-to-top control.
 *
 * No dependencies. Every element this touches is already in the document, so
 * nothing here creates markup; if the script fails to load the header still
 * renders and the menu is reachable as a plain block of links (see the .no-js
 * rules in header.css).
 *
 * Focus containment uses the `inert` attribute on the body's other children
 * rather than a hand-written focus trap, so the browser handles it. The Tab
 * handler below is a fallback for engines without `inert` support.
 */
( function () {
	'use strict';

	var menu = document.querySelector( '[data-mmp-menu]' );
	var header = document.querySelector( '[data-mmp-header]' );
	var openers = document.querySelectorAll( '[data-mmp-menu-open]' );
	var closers = document.querySelectorAll( '[data-mmp-menu-close]' );
	var toTop = document.querySelector( '[data-mmp-to-top]' );

	var root = document.documentElement;
	var supportsInert = 'inert' in HTMLElement.prototype;
	var lastFocused = null;

	var FOCUSABLE = [
		'a[href]',
		'button:not([disabled])',
		'input:not([disabled])',
		'select:not([disabled])',
		'textarea:not([disabled])',
		'[tabindex]:not([tabindex="-1"])'
	].join( ',' );

	function prefersReducedMotion() {
		return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	/* ------------------------------------------------------------------
	 * Overlay menu
	 * --------------------------------------------------------------- */

	/**
	 * Mark or unmark everything outside the menu as inert.
	 *
	 * @param {boolean} on Whether the rest of the page should be inert.
	 */
	function setPageInert( on ) {
		if ( ! supportsInert ) {
			return;
		}

		Array.prototype.forEach.call( document.body.children, function ( node ) {
			if ( node === menu ) {
				return;
			}

			if ( on ) {
				node.inert = true;
			} else {
				node.inert = false;
			}
		} );
	}

	/**
	 * Hold the page still while the overlay is open, without the layout
	 * shifting as the scrollbar disappears.
	 *
	 * @param {boolean} on Whether to lock scrolling.
	 */
	function setScrollLock( on ) {
		if ( on ) {
			var gutter = window.innerWidth - root.clientWidth;

			root.style.setProperty( 'overflow', 'hidden' );

			if ( gutter > 0 ) {
				root.style.setProperty( 'padding-inline-end', gutter + 'px' );
			}
		} else {
			root.style.removeProperty( 'overflow' );
			root.style.removeProperty( 'padding-inline-end' );
		}
	}

	function isOpen() {
		return 'true' === menu.getAttribute( 'data-open' );
	}

	function openMenu() {
		if ( isOpen() ) {
			return;
		}

		lastFocused = document.activeElement;

		menu.removeAttribute( 'inert' );
		menu.setAttribute( 'data-open', 'true' );

		Array.prototype.forEach.call( openers, function ( button ) {
			button.setAttribute( 'aria-expanded', 'true' );
		} );

		setPageInert( true );
		setScrollLock( true );

		var first = menu.querySelector( '[data-mmp-menu-close]' ) || menu.querySelector( FOCUSABLE );

		if ( first ) {
			first.focus();
		}
	}

	function closeMenu() {
		if ( ! isOpen() ) {
			return;
		}

		menu.setAttribute( 'data-open', 'false' );

		Array.prototype.forEach.call( openers, function ( button ) {
			button.setAttribute( 'aria-expanded', 'false' );
		} );

		setPageInert( false );
		setScrollLock( false );

		menu.setAttribute( 'inert', '' );

		if ( lastFocused && 'function' === typeof lastFocused.focus ) {
			lastFocused.focus();
		}

		lastFocused = null;
	}

	/**
	 * Keep Tab inside the panel on engines without `inert`.
	 *
	 * @param {KeyboardEvent} event Key event.
	 */
	function trapTab( event ) {
		if ( supportsInert ) {
			return;
		}

		var items = Array.prototype.filter.call(
			menu.querySelectorAll( FOCUSABLE ),
			function ( node ) {
				return null !== node.offsetParent;
			}
		);

		if ( 0 === items.length ) {
			return;
		}

		var first = items[ 0 ];
		var last = items[ items.length - 1 ];

		if ( event.shiftKey && document.activeElement === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	}

	if ( menu && openers.length ) {
		menu.setAttribute( 'inert', '' );

		Array.prototype.forEach.call( openers, function ( button ) {
			button.addEventListener( 'click', openMenu );
		} );

		Array.prototype.forEach.call( closers, function ( button ) {
			button.addEventListener( 'click', closeMenu );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( ! isOpen() ) {
				return;
			}

			if ( 'Escape' === event.key ) {
				closeMenu();
				return;
			}

			if ( 'Tab' === event.key ) {
				trapTab( event );
			}
		} );

		/*
		 * Following a link inside the panel navigates away, but a same-page
		 * anchor would leave the overlay covering the target, so close on any
		 * activated link.
		 */
		menu.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a[href]' ) ) {
				closeMenu();
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * Scrolled state
	 * --------------------------------------------------------------- */

	var scrollPending = false;

	function readScroll() {
		scrollPending = false;

		var y = window.scrollY || root.scrollTop || 0;

		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 24 );
		}

		if ( toTop ) {
			toTop.classList.toggle( 'is-visible', y > window.innerHeight * 0.6 );
		}
	}

	function onScroll() {
		if ( scrollPending ) {
			return;
		}

		scrollPending = true;
		window.requestAnimationFrame( readScroll );
	}

	if ( header || toTop ) {
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		readScroll();
	}

	/* ------------------------------------------------------------------
	 * Back to top
	 * --------------------------------------------------------------- */

	/*
	 * The control is a real anchor, so it already works without this handler.
	 * All this adds is a smooth scroll for readers who have not asked for
	 * reduced motion.
	 */
	if ( toTop ) {
		toTop.addEventListener( 'click', function ( event ) {
			if ( prefersReducedMotion() ) {
				return;
			}

			event.preventDefault();
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}
}() );
