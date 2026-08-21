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
		var dragging = false;
		var dragStartX = 0;
		var dragStartScroll = 0;
		var dragMoved = false;

		Array.prototype.forEach.call( rail.querySelectorAll( 'img' ), function ( image ) {
			image.draggable = false;
		} );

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
			if ( ! dragging ) {
				setPaused( false );
			}
		} );

		rail.addEventListener( 'focusin', function () {
			setPaused( true );
		} );

		rail.addEventListener( 'focusout', function () {
			if ( ! dragging ) {
				setPaused( false );
			}
		} );

		rail.addEventListener( 'pointerdown', function ( event ) {
			if ( 'mouse' === event.pointerType && 0 !== event.button ) {
				return;
			}

			dragging = true;
			dragMoved = false;
			dragStartX = event.clientX;
			dragStartScroll = rail.scrollLeft;
			rail.classList.add( 'is-mmp-dragging' );
			rail.setPointerCapture( event.pointerId );
			setPaused( true );
		} );

		rail.addEventListener( 'pointermove', function ( event ) {
			var distance;
			var nextScroll;

			if ( ! dragging || loopLength <= 0 ) {
				return;
			}

			distance = event.clientX - dragStartX;

			if ( Math.abs( distance ) > 3 ) {
				dragMoved = true;
			}

			nextScroll = dragStartScroll - distance;

			while ( nextScroll < 0 ) {
				nextScroll += loopLength;
			}

			while ( nextScroll >= loopLength ) {
				nextScroll -= loopLength;
			}

			rail.scrollLeft = nextScroll;
			event.preventDefault();
		} );

		function finishDrag( event ) {
			if ( ! dragging ) {
				return;
			}

			dragging = false;
			rail.classList.remove( 'is-mmp-dragging' );

			if ( rail.hasPointerCapture( event.pointerId ) ) {
				rail.releasePointerCapture( event.pointerId );
			}

			setPaused( false );
		}

		rail.addEventListener( 'pointerup', finishDrag );
		rail.addEventListener( 'pointercancel', finishDrag );

		/*
		 * A real profile card is a link. Suppress only the click that follows
		 * a visible drag, while preserving ordinary one-click navigation.
		 */
		rail.addEventListener( 'click', function ( event ) {
			if ( ! dragMoved ) {
				return;
			}

			event.preventDefault();
			event.stopPropagation();
			dragMoved = false;
		}, true );
	}

	Array.prototype.forEach.call( rails, startRail );
}() );
