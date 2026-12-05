/**
 * xBack accessible front-end interactions (deferred zero-jQuery vanilla JS).
 *
 * Implements mutual-exclusion toggles, programmatic focus entry, Escape focus
 * restore, mobile navigation keyboard focus trap, and click-outside dismissal.
 */
(function () {
	'use strict';

	var searchToggle = document.getElementById('xb-search-toggle');
	var searchPopover = document.getElementById('xb-search-popover');
	var menuToggle = document.getElementById('xb-menu-toggle');
	var primaryNav = document.getElementById('xb-primary-nav');

	function getFocusable(container) {
		if (!container) {
			return [];
		}
		var nodes = container.querySelectorAll(
			'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
		);
		return Array.prototype.slice.call(nodes).filter(function (el) {
			return el.offsetParent !== null;
		});
	}

	function isSearchOpen() {
		return Boolean(searchPopover && !searchPopover.hidden);
	}

	function isNavOpen() {
		return Boolean(primaryNav && primaryNav.classList.contains('is-open'));
	}

	function closeSearch(restoreFocus) {
		if (!searchPopover || !searchToggle || searchPopover.hidden) {
			return;
		}
		searchPopover.hidden = true;
		searchToggle.setAttribute('aria-expanded', 'false');
		if (restoreFocus) {
			searchToggle.focus();
		}
	}

	function openSearch() {
		if (!searchPopover || !searchToggle) {
			return;
		}
		closeNav(false);
		searchPopover.hidden = false;
		searchToggle.setAttribute('aria-expanded', 'true');
		var input = searchPopover.querySelector('input[type="search"]');
		if (input) {
			input.focus();
		}
	}

	function closeNav(restoreFocus) {
		if (!primaryNav || !menuToggle || !primaryNav.classList.contains('is-open')) {
			return;
		}
		primaryNav.classList.remove('is-open');
		menuToggle.setAttribute('aria-expanded', 'false');
		if (restoreFocus) {
			menuToggle.focus();
		}
	}

	function openNav() {
		if (!primaryNav || !menuToggle) {
			return;
		}
		closeSearch(false);
		primaryNav.classList.add('is-open');
		menuToggle.setAttribute('aria-expanded', 'true');
		var focusables = getFocusable(primaryNav);
		if (focusables.length > 0) {
			focusables[0].focus();
		}
	}

	if (searchToggle && searchPopover) {
		searchToggle.addEventListener('click', function () {
			if (isSearchOpen()) {
				closeSearch(false);
			} else {
				openSearch();
			}
		});
	}

	if (menuToggle && primaryNav) {
		menuToggle.addEventListener('click', function () {
			if (isNavOpen()) {
				closeNav(false);
			} else {
				openNav();
			}
		});
	}

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			if (isSearchOpen()) {
				event.preventDefault();
				closeSearch(true);
				return;
			}
			if (isNavOpen()) {
				event.preventDefault();
				closeNav(true);
				return;
			}
		}

		if (event.key === 'Tab' && isNavOpen() && menuToggle && primaryNav) {
			var navItems = getFocusable(primaryNav);
			if (navItems.length === 0) {
				return;
			}
			var firstItem = navItems[0];
			var lastItem = navItems[navItems.length - 1];
			var active = document.activeElement;

			if (!event.shiftKey) {
				if (active === lastItem) {
					event.preventDefault();
					menuToggle.focus();
				} else if (active === menuToggle) {
					event.preventDefault();
					firstItem.focus();
				}
			} else {
				if (active === firstItem) {
					event.preventDefault();
					menuToggle.focus();
				} else if (active === menuToggle) {
					event.preventDefault();
					lastItem.focus();
				}
			}
		}
	});

	document.addEventListener('click', function (event) {
		var target = event.target;
		if (isSearchOpen() && !searchPopover.contains(target) && !searchToggle.contains(target)) {
			closeSearch(false);
		}
		if (isNavOpen() && !primaryNav.contains(target) && !menuToggle.contains(target)) {
			closeNav(false);
		}
	});

	window.addEventListener('resize', function () {
		if (window.innerWidth > 820 && isNavOpen()) {
			closeNav(false);
		}
	});
})();
