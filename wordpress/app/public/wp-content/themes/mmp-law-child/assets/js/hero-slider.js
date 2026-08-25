/**
 * Home hero carousel.
 *
 * The first slide is complete server-rendered content. This script only
 * enhances it with timed rotation and numbered controls;
 * without JavaScript, the first slide and its real destination link remain
 * available. Motion-sensitive visitors keep manual controls but no autoplay.
 */
( function () {
	'use strict';

	var hero = document.querySelector( '[data-mmp-hero]' );
	var slides;
	var controls;
	var reduceMotion;
	var activeIndex = 0;
	var timer = 0;
	var interval = 7000;

	if ( ! hero ) {
		return;
	}

	slides = Array.prototype.slice.call( hero.querySelectorAll( '[data-mmp-hero-slide]' ) );
	controls = Array.prototype.slice.call( hero.querySelectorAll( '[data-mmp-hero-go]' ) );
	reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	if ( slides.length < 2 ) {
		return;
	}

	Array.prototype.forEach.call( slides, function ( slide ) {
		slide.removeAttribute( 'hidden' );
	} );

	/**
	 * Put inactive slides outside both the accessibility tree and tab sequence.
	 * `inert` is native in current browsers; the fallback only changes links
	 * inside inactive slides, which is all this template renders as controls.
	 *
	 * @param {HTMLElement} slide Hero slide.
	 * @param {boolean} active Whether this slide is the visible slide.
	 */
	function setSlideAccessibility( slide, active ) {
		var links = slide.querySelectorAll( 'a[href]' );

		slide.setAttribute( 'aria-hidden', active ? 'false' : 'true' );

		if ( 'inert' in HTMLElement.prototype ) {
			slide.inert = ! active;
			return;
		}

		Array.prototype.forEach.call( links, function ( link ) {
			if ( active ) {
				link.removeAttribute( 'tabindex' );
			} else {
				link.setAttribute( 'tabindex', '-1' );
			}
		} );
	}

	/**
	 * Update the visible slide and the numbered controls.
	 *
	 * @param {number} nextIndex Requested slide index.
	 */
	function goTo( nextIndex ) {
		var next = ( nextIndex + slides.length ) % slides.length;

		activeIndex = next;

		Array.prototype.forEach.call( slides, function ( slide, index ) {
			var active = index === activeIndex;

			slide.classList.toggle( 'is-active', active );
			setSlideAccessibility( slide, active );
		} );

		Array.prototype.forEach.call( controls, function ( control, index ) {
			var active = index === activeIndex;

			control.classList.toggle( 'is-active', active );
			control.setAttribute( 'aria-current', active ? 'true' : 'false' );
		} );
	}

	function clearRotation() {
		if ( timer ) {
			window.clearTimeout( timer );
			timer = 0;
		}
	}

	function scheduleRotation() {
		clearRotation();

		if ( reduceMotion.matches || document.hidden ) {
			return;
		}

		timer = window.setTimeout( function () {
			goTo( activeIndex + 1 );
			scheduleRotation();
		}, interval );
	}

	Array.prototype.forEach.call( controls, function ( control ) {
		control.addEventListener( 'click', function () {
			goTo( Number( control.getAttribute( 'data-mmp-hero-go' ) ) );
			scheduleRotation();
		} );
	} );

	/* Do not advance while a keyboard visitor is operating the hero. */
	hero.addEventListener( 'focusin', clearRotation );
	hero.addEventListener( 'focusout', function () {
		window.setTimeout( function () {
			if ( ! hero.contains( document.activeElement ) ) {
				scheduleRotation();
			}
		}, 0 );
	} );

	document.addEventListener( 'visibilitychange', function () {
		if ( document.hidden ) {
			clearRotation();
		} else {
			scheduleRotation();
		}
	} );

	goTo( 0 );
	scheduleRotation();
}() );
