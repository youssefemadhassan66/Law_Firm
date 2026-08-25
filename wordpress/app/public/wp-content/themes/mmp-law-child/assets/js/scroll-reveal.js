/**
 * Editorial-page scroll reveals.
 *
 * Each public template remains complete without JavaScript. When motion is
 * allowed, selected content blocks enter once as the reader reaches them.
 * Background bands are deliberately not animated: only the editorial content
 * moves, keeping the effect calm and avoiding a flash of blank colour.
 */
( function () {
	'use strict';

	var page = document.querySelector(
		'#mmp-about, #mmp-contact-page, #mmp-practices-page, #mmp-people-page, #mmp-news-page, #mmp-insights-page, #mmp-article-page'
	);
	var root = document.documentElement;
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	if ( ! page || reduceMotion.matches || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	var revealSelectors = [
		'.mmp-about-hero__copy',
		'.mmp-about-hero__media',
		'.mmp-about-story__statement',
		'.mmp-about-story__prose',
		'.mmp-principles__head',
		'.mmp-principle',
		'.mmp-scope__head',
		'.mmp-scope__item',
		'.mmp-people__inner',
		'.mmp-contact-hero__copy',
		'.mmp-contact-hero__media',
		'.mmp-contact-details',
		'.mmp-enquiry__form',
		'.mmp-directory-hero__inner',
		'.mmp-practice-directory__item',
		'.mmp-people-hero__copy',
		'.mmp-people-hero__rail',
		'.mmp-insights-hero__copy',
		'.mmp-insights-hero__media',
		'.mmp-insights-board',
		'.mmp-news-hero__inner',
		'.mmp-news-feature',
		'.mmp-news-feed',
		'.mmp-news-focus__intro',
		'.mmp-news-focus__list',
		'.mmp-archive-empty',
		'.mmp-editorial-content .entry-content',
		'.mmp-editorial-cta__inner',
		'.mmp-contact__inner',
		'.mmp-article-hero__back',
		'.mmp-article-hero__grid',
		'.mmp-article-body__aside',
		'.mmp-article-body__content'
	];
	var targets = [];
	var groups = [];
	var groupCounts = [];

	function revealDelay( node ) {
		var group = node.closest( 'section, header, article' );
		var groupIndex = groups.indexOf( group );
		var count;

		if ( -1 === groupIndex ) {
			groups.push( group );
			groupCounts.push( 0 );
			groupIndex = groupCounts.length - 1;
		}

		count = groupCounts[ groupIndex ];
		groupCounts[ groupIndex ] += 1;

		return Math.min( count, 3 );
	}

	Array.prototype.forEach.call( revealSelectors, function ( selector ) {
		Array.prototype.forEach.call( page.querySelectorAll( selector ), function ( node ) {
			if ( targets.indexOf( node ) !== -1 ) {
				return;
			}

			node.setAttribute( 'data-mmp-scroll-reveal', '' );
			node.setAttribute( 'data-mmp-scroll-reveal-delay', String( revealDelay( node ) ) );
			targets.push( node );
		} );
	} );

	if ( ! targets.length ) {
		return;
	}

	/* Keep first-view content visible from the first paint. */
	Array.prototype.forEach.call( targets, function ( target ) {
		var bounds = target.getBoundingClientRect();

		if ( bounds.top < window.innerHeight * 0.82 && bounds.bottom > 0 ) {
			target.classList.add( 'mmp-scroll-is-visible' );
		}
	} );

	root.classList.add( 'mmp-scroll-motion-ready' );

	var observer = new IntersectionObserver(
		function ( entries, activeObserver ) {
			Array.prototype.forEach.call( entries, function ( entry ) {
				if ( ! entry.isIntersecting ) {
					return;
				}

				entry.target.classList.add( 'mmp-scroll-is-visible' );
				activeObserver.unobserve( entry.target );
			} );
		},
		{
			rootMargin: '0px 0px -7% 0px',
			threshold: 0.08
		}
	);

	Array.prototype.forEach.call( targets, function ( target ) {
		if ( ! target.classList.contains( 'mmp-scroll-is-visible' ) ) {
			observer.observe( target );
		}
	} );
}() );
