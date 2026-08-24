/**
 * Jabbar Theme — front-end interactions.
 * Vanilla ES6+, no framework, progressive enhancement: every feature here
 * only enhances markup that is already fully functional without JS.
 */
( function () {
	'use strict';

	var reduceMotion = ( window.jabbarData && window.jabbarData.reduceMotion ) ||
		window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/**
	 * Mobile menu toggle.
	 */
	function initMobileMenu() {
		var toggle = document.querySelector( '.mobile-menu-toggle' );
		var menu = document.getElementById( 'mobile-navigation' );
		if ( ! toggle || ! menu ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = toggle.getAttribute( 'aria-expanded' ) === 'true';
			toggle.setAttribute( 'aria-expanded', String( ! isOpen ) );
			if ( isOpen ) {
				menu.setAttribute( 'hidden', '' );
				document.body.style.overflow = '';
			} else {
				menu.removeAttribute( 'hidden' );
				document.body.style.overflow = 'hidden';
				var firstLink = menu.querySelector( 'a' );
				if ( firstLink ) {
					firstLink.focus();
				}
			}
		} );

		// Close on Escape for keyboard users.
		menu.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				toggle.setAttribute( 'aria-expanded', 'false' );
				menu.setAttribute( 'hidden', '' );
				document.body.style.overflow = '';
				toggle.focus();
			}
		} );
	}

	/**
	 * FAQ accordion — event delegation so it works for both the homepage
	 * preview and the full FAQ page without duplicating listeners.
	 */
	function initFaqAccordion() {
		document.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.faq-item__question' );
			if ( ! btn ) {
				return;
			}
			var expanded = btn.getAttribute( 'aria-expanded' ) === 'true';
			var answer = document.getElementById( btn.getAttribute( 'aria-controls' ) );

			btn.setAttribute( 'aria-expanded', String( ! expanded ) );
			if ( answer ) {
				if ( expanded ) {
					answer.setAttribute( 'hidden', '' );
				} else {
					answer.removeAttribute( 'hidden' );
				}
			}
		} );
	}

	/**
	 * Scroll-reveal for elements with .reveal, using IntersectionObserver.
	 * Skipped entirely when reduced motion is requested — content is already
	 * visible by default (see CSS: .reveal has no hidden state until
	 * .js-reveal-ready is added below).
	 */
	function initScrollReveal() {
		if ( reduceMotion || ! ( 'IntersectionObserver' in window ) ) {
			return;
		}

		document.documentElement.classList.add( 'js-reveal-ready' );

		var items = document.querySelectorAll( '.reveal' );
		if ( ! items.length ) {
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
		);

		items.forEach( function ( item ) {
			observer.observe( item );
		} );
	}

	/**
	 * Header shrink-on-scroll for the sticky header (subtle, CSS class only —
	 * no layout thrash, uses a single class toggle read via rAF throttling).
	 */
	function initHeaderScrollState() {
		var header = document.querySelector( '.site-header--sticky' );
		if ( ! header ) {
			return;
		}
		var ticking = false;
		window.addEventListener(
			'scroll',
			function () {
				if ( ticking ) {
					return;
				}
				ticking = true;
				window.requestAnimationFrame( function () {
					header.classList.toggle( 'is-scrolled', window.scrollY > 40 );
					ticking = false;
				} );
			},
			{ passive: true }
		);
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		initMobileMenu();
		initFaqAccordion();
		initScrollReveal();
		initHeaderScrollState();
	} );
} )();
