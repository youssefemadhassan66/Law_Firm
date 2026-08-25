/**
 * Home-page motion.
 *
 * The page remains fully rendered without JavaScript. When a visitor allows
 * motion, this module adds small, once-only section reveals and counts the
 * firm figures up when the band enters view. IntersectionObserver keeps all
 * work off the scroll event and each observer disconnects after its job.
 */
( function () {
	'use strict';

	var home = document.getElementById( 'mmp-home' );
	var root = document.documentElement;
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	if ( ! home || reduceMotion.matches || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	/*
	 * These are meaningful blocks, rather than whole colour bands. Revealing a
	 * band would fade its background as well as its content, which feels much
	 * heavier than the quiet editorial movement intended for the site.
	 */
	var revealSelectors = [
		'.mmp-hero__inner',
		'.mmp-firm__intro',
		'.mmp-firm__detail',
		'.mmp-practices__head',
		'.mmp-practice',
		'.mmp-figures__heading',
		'.mmp-figure',
		'.mmp-people__head',
		'.mmp-people__rail',
		'.mmp-statement__figure',
		'.mmp-insights__head',
		'.mmp-insight-feature',
		'.mmp-insight-list',
		'.mmp-awards__inner',
		'.mmp-contact__copy',
		'.mmp-contact__actions'
	];
	var targets = [];
	var sections = [];
	var sectionCounts = [];

	function revealDelay( node ) {
		var section = node.closest( 'section' );
		var sectionIndex = sections.indexOf( section );
		var count;

		if ( -1 === sectionIndex ) {
			sections.push( section );
			sectionCounts.push( 0 );
			sectionIndex = sectionCounts.length - 1;
		}

		count = sectionCounts[ sectionIndex ];
		sectionCounts[ sectionIndex ] += 1;

		return Math.min( count, 3 );
	}

	Array.prototype.forEach.call( revealSelectors, function ( selector ) {
		Array.prototype.forEach.call( home.querySelectorAll( selector ), function ( node ) {
			if ( targets.indexOf( node ) !== -1 ) {
				return;
			}

			node.setAttribute( 'data-mmp-reveal', '' );
			node.setAttribute( 'data-mmp-reveal-delay', String( revealDelay( node ) ) );
			targets.push( node );
		} );
	} );

	if ( ! targets.length ) {
		return;
	}

	/*
	 * Anything already in the opening view is marked visible before the motion
	 * class is added, preventing a flash that would make the hero feel late.
	 */
	Array.prototype.forEach.call( targets, function ( target ) {
		var bounds = target.getBoundingClientRect();

		if ( bounds.top < window.innerHeight * 0.82 && bounds.bottom > 0 ) {
			target.classList.add( 'mmp-is-visible' );
		}
	} );

	root.classList.add( 'mmp-motion-ready' );

	var revealObserver = new IntersectionObserver(
		function ( entries, observer ) {
			Array.prototype.forEach.call( entries, function ( entry ) {
				if ( ! entry.isIntersecting ) {
					return;
				}

				entry.target.classList.add( 'mmp-is-visible' );
				observer.unobserve( entry.target );
			} );
		},
		{
			rootMargin: '0px 0px -7% 0px',
			threshold: 0.08
		}
	);

	Array.prototype.forEach.call( targets, function ( target ) {
		if ( ! target.classList.contains( 'mmp-is-visible' ) ) {
			revealObserver.observe( target );
		}
	} );

	/**
	 * Extract an integer and any visible prefix/suffix from a stat. This lets a
	 * value such as "37+" animate without hard-coding the placeholder figures.
	 *
	 * @param {HTMLElement} element Statistic value element.
	 * @return {?Object} Counter details, or null when no integer is present.
	 */
	function counterDetails( element ) {
		var source = ( element.textContent || '' ).replace( /\s+/g, ' ' ).trim();
		var match = source.match( /^(\D*)(\d[\d,]*)(.*)$/ );
		var target;

		if ( ! match ) {
			return null;
		}

		target = Number( match[ 2 ].replace( /,/g, '' ) );

		if ( ! Number.isFinite( target ) || target < 0 ) {
			return null;
		}

		return {
			prefix: match[ 1 ],
			suffix: match[ 3 ],
			target: target
		};
	}

	/**
	 * Count one displayed firm figure from zero to its supplied value.
	 *
	 * @param {HTMLElement} element Statistic value element.
	 */
	function countUp( element ) {
		var details = counterDetails( element );
		var duration;
		var startedAt = null;

		if ( ! details ) {
			return;
		}

		duration = Math.min( 1600, Math.max( 850, details.target * 15 ) );
		element.textContent = details.prefix + '0' + details.suffix;

		function step( timestamp ) {
			var elapsed;
			var progress;
			var eased;
			var value;

			if ( null === startedAt ) {
				startedAt = timestamp;
			}

			elapsed = timestamp - startedAt;
			progress = Math.min( elapsed / duration, 1 );
			eased = 1 - Math.pow( 1 - progress, 3 );
			value = Math.round( details.target * eased );
			element.textContent = details.prefix + String( value ) + details.suffix;

			if ( progress < 1 ) {
				window.requestAnimationFrame( step );
			}
		}

		window.requestAnimationFrame( step );
	}

	var figures = home.querySelector( '.mmp-figures' );

	if ( ! figures ) {
		return;
	}

	var figuresObserver = new IntersectionObserver(
		function ( entries, observer ) {
			Array.prototype.forEach.call( entries, function ( entry ) {
				if ( ! entry.isIntersecting ) {
					return;
				}

				Array.prototype.forEach.call( entry.target.querySelectorAll( '.mmp-figure__value' ), countUp );
				observer.unobserve( entry.target );
			} );
		},
		{
			threshold: 0.3
		}
	);

	figuresObserver.observe( figures );
}() );
