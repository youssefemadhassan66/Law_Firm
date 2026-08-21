/**
 * Continuous People-page profile rail.
 *
 * The page is a regular, horizontally scrollable list without JavaScript.
 * When motion is allowed, this module appends an aria-hidden visual copy of
 * the cards and advances the native scroll position. Resetting at the copied
 * set is imperceptible, which creates a continuous carousel without hiding
 * the original cards from keyboard and screen-reader users.
 */
( function () {
	'use strict';

	var rails = document.querySelectorAll( '[data-mmp-people-marquee]' );
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	if ( ! rails.length || reduceMotion.matches ) {
		return;
	}

	/**
	 * Make a profile rail continuously advance while it is not being read or
	 * directly manipulated. Each rail is independent so the implementation
	 * remains safe if a second People module is added later.
	 *
	 * @param {HTMLElement} rail The list element to animate.
	 */
	function startRail( rail ) {
		var originals = Array.prototype.slice.call( rail.children );

		if ( ! originals.length ) {
			return;
		}

		var paused = false;
		var previousTick = Date.now();
		var loopLength = 0;

		originals.forEach( function ( item, index ) {
			var clone = item.cloneNode( true );

			clone.setAttribute( 'aria-hidden', 'true' );
			clone.classList.add( 'mmp-person--clone' );

			if ( 0 === index ) {
				clone.classList.add( 'mmp-person--lead' );
			}

			Array.prototype.forEach.call( clone.querySelectorAll( 'a, button, input, select, textarea, [tabindex]' ), function ( control ) {
				control.setAttribute( 'tabindex', '-1' );
			} );

			Array.prototype.forEach.call( clone.querySelectorAll( 'img' ), function ( image ) {
				image.loading = 'eager';
			} );

			rail.appendChild( clone );
		} );

		/*
		 * offsetLeft measures the distance to the first duplicate, including
		 * card gaps. That gives us a precise point to wrap back to the start.
		 */
		window.requestAnimationFrame( function () {
			var firstClone = rail.querySelector( '.mmp-person--clone' );
			loopLength = firstClone ? firstClone.offsetLeft - originals[ 0 ].offsetLeft : 0;

			if ( loopLength <= 0 ) {
				return;
			}

			rail.classList.add( 'is-mmp-marquee' );
			window.setInterval( advance, 32 );
		} );

		function setPaused( value ) {
			paused = value;
			previousTick = Date.now();
		}

		function advance() {
			var elapsed;
			var now = Date.now();

			elapsed = now - previousTick;
			previousTick = now;

			if ( ! paused && ! document.hidden && loopLength > 0 ) {
				rail.scrollLeft += elapsed * 0.04;

				if ( rail.scrollLeft >= loopLength ) {
					rail.scrollLeft -= loopLength;
				}
			}
		}

		rail.addEventListener( 'mouseenter', function () {
			setPaused( true );
		} );

		rail.addEventListener( 'mouseleave', function () {
			setPaused( false );
		} );

		rail.addEventListener( 'focusin', function () {
			setPaused( true );
		} );

		rail.addEventListener( 'focusout', function () {
			setPaused( false );
		} );

		rail.addEventListener( 'pointerdown', function () {
			setPaused( true );
		} );

		rail.addEventListener( 'pointerup', function () {
			setPaused( false );
		} );

		rail.addEventListener( 'pointercancel', function () {
			setPaused( false );
		} );
	}

	Array.prototype.forEach.call( rails, startRail );
}() );
