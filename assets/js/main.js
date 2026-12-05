/**
 * Ultra Fast accessible front-end interactions (deferred zero-jQuery vanilla JS).
 *
 * Implements mutual-exclusion toggles, programmatic focus entry, Escape focus
 * restore, mobile navigation keyboard focus trap, and click-outside dismissal.
 */
(function () {
	'use strict';

	var searchToggle = document.getElementById('uf-search-toggle');
	var searchPopover = document.getElementById('uf-search-popover');
	var menuToggle = document.getElementById('uf-menu-toggle');
	var primaryNav = document.getElementById('uf-primary-nav');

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

	/* Featured Articles Slideshow (Autoplay, Hover/Focus Pause, Keyboard & Swipe) */
	var sliders = document.querySelectorAll('[data-uf-slider]');
	var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	Array.prototype.forEach.call(sliders, function (slider) {
		var track = slider.querySelector('[data-uf-track]');
		var slides = slider.querySelectorAll('[data-uf-slide]');
		var dots = slider.querySelectorAll('[data-uf-dot]');
		var prevBtn = slider.querySelector('[data-uf-prev]');
		var nextBtn = slider.querySelector('[data-uf-next]');
		var pauseBtn = slider.querySelector('[data-uf-pause]');
		var pauseLabel = slider.querySelector('[data-uf-pause-label]');
		var progressBar = slider.querySelector('[data-uf-progress]');

		if (!track || slides.length < 2) {
			return;
		}

		var index = 0;
		var total = slides.length;
		var intervalMs = Math.max(2500, parseInt(slider.getAttribute('data-autoplay'), 10) || 5500);
		var userPaused = prefersReducedMotion;
		var hoverOrFocus = false;
		var timerId = null;

		function restartProgress() {
			if (!progressBar) {
				return;
			}
			progressBar.style.transition = 'none';
			progressBar.style.width = '0%';
			if (userPaused || hoverOrFocus) {
				return;
			}
			void progressBar.offsetWidth;
			progressBar.style.transition = 'width ' + intervalMs + 'ms linear';
			progressBar.style.width = '100%';
		}

		function goTo(nextIdx) {
			index = (nextIdx + total) % total;
			track.style.transform = 'translateX(-' + (index * 100) + '%)';

			Array.prototype.forEach.call(dots, function (dot, i) {
				var active = i === index;
				dot.classList.toggle('is-active', active);
				dot.setAttribute('aria-current', active ? 'true' : 'false');
			});

			Array.prototype.forEach.call(slides, function (slide, i) {
				slide.setAttribute('aria-hidden', i === index ? 'false' : 'true');
			});

			restartProgress();
		}

		function stopAutoplay() {
			if (timerId) {
				clearInterval(timerId);
				timerId = null;
			}
			if (progressBar) {
				progressBar.style.transition = 'none';
				progressBar.style.width = '0%';
			}
		}

		function startAutoplay() {
			stopAutoplay();
			if (userPaused || hoverOrFocus || document.hidden) {
				return;
			}
			restartProgress();
			timerId = setInterval(function () {
				goTo(index + 1);
			}, intervalMs);
		}

		if (prevBtn) {
			prevBtn.addEventListener('click', function () {
				goTo(index - 1);
				startAutoplay();
			});
		}

		if (nextBtn) {
			nextBtn.addEventListener('click', function () {
				goTo(index + 1);
				startAutoplay();
			});
		}

		Array.prototype.forEach.call(dots, function (dot) {
			dot.addEventListener('click', function () {
				var targetIdx = parseInt(dot.getAttribute('data-uf-dot'), 10);
				if (!isNaN(targetIdx)) {
					goTo(targetIdx);
					startAutoplay();
				}
			});
		});

		if (pauseBtn) {
			if (userPaused) {
				pauseBtn.setAttribute('aria-pressed', 'true');
				if (pauseLabel) {
					pauseLabel.textContent = 'Play';
				}
			}
			pauseBtn.addEventListener('click', function () {
				userPaused = !userPaused;
				pauseBtn.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
				if (pauseLabel) {
					pauseLabel.textContent = userPaused ? 'Play' : 'Pause';
				}
				if (userPaused) {
					stopAutoplay();
				} else {
					startAutoplay();
				}
			});
		}

		slider.addEventListener('mouseenter', function () {
			hoverOrFocus = true;
			stopAutoplay();
		});
		slider.addEventListener('mouseleave', function () {
			hoverOrFocus = false;
			startAutoplay();
		});
		slider.addEventListener('focusin', function () {
			hoverOrFocus = true;
			stopAutoplay();
		});
		slider.addEventListener('focusout', function (event) {
			if (!slider.contains(event.relatedTarget)) {
				hoverOrFocus = false;
				startAutoplay();
			}
		});

		slider.addEventListener('keydown', function (event) {
			if (event.key === 'ArrowLeft') {
				event.preventDefault();
				goTo(index - 1);
			} else if (event.key === 'ArrowRight') {
				event.preventDefault();
				goTo(index + 1);
			}
		});

		var touchStartX = 0;
		slider.addEventListener('touchstart', function (event) {
			if (event.touches && event.touches.length === 1) {
				touchStartX = event.touches[0].clientX;
			}
		}, { passive: true });
		slider.addEventListener('touchend', function (event) {
			if (!event.changedTouches || event.changedTouches.length === 0) {
				return;
			}
			var deltaX = event.changedTouches[0].clientX - touchStartX;
			if (Math.abs(deltaX) > 42) {
				goTo(deltaX < 0 ? index + 1 : index - 1);
				startAutoplay();
			}
		}, { passive: true });

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stopAutoplay();
			} else {
				startAutoplay();
			}
		});

		goTo(0);
		startAutoplay();
	});
})();
