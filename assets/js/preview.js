/**
 * Ultra Fast Interactive Preview Controller.
 * Mirrors the exact :root token calculations from inc/settings.php.
 */
(function () {
	'use strict';

	var PRESETS = {
		'liquid-glass': {
			canvas_bg: '#f5f8fc',
			surface_bg: '#ffffff',
			accent: '#0369a1',
			accent_hover: '#075985',
			heading: '#0f172a',
			body: '#1e293b',
			muted: '#475569',
			glass_opacity: 22,
			glass_blur: 24,
			box_radius: 12,
			borderless: true,
			ambient_glow: true
		},
		'default-white': {
			canvas_bg: '#ffffff',
			surface_bg: '#ffffff',
			accent: '#1d4ed8',
			accent_hover: '#1e40af',
			heading: '#0f172a',
			body: '#334155',
			muted: '#475569',
			glass_opacity: 100,
			glass_blur: 0,
			box_radius: 10,
			borderless: false,
			ambient_glow: false
		},
		'flat-box': {
			canvas_bg: '#f4f4f0',
			surface_bg: '#ffffff',
			accent: '#b93815',
			accent_hover: '#932a0e',
			heading: '#18181b',
			body: '#3f3f46',
			muted: '#52525b',
			glass_opacity: 100,
			glass_blur: 0,
			box_radius: 0,
			borderless: false,
			ambient_glow: false
		},
		'midnight-glass': {
			canvas_bg: '#0b1117',
			surface_bg: '#1e293b',
			accent: '#38bdf8',
			accent_hover: '#7dd3fc',
			heading: '#f8fafc',
			body: '#cbd5e1',
			muted: '#94a3b8',
			glass_opacity: 24,
			glass_blur: 20,
			box_radius: 12,
			borderless: false,
			ambient_glow: true
		}
	};

	var state = Object.assign({ preset: 'liquid-glass', sidebar: 'right', view: 'home' }, PRESETS['liquid-glass']);

	function hexToRgb(hex) {
		var clean = String(hex || '#ffffff').replace('#', '');
		if (clean.length === 3) {
			clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
		}
		var n = parseInt(clean, 16);
		return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
	}

	function luminance(hex) {
		var rgb = hexToRgb(hex).map(function (c) {
			var v = c / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
		});
		return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
	}

	function darkenHex(hex, factor) {
		var rgb = hexToRgb(hex).map(function (c) {
			return Math.max(0, Math.min(255, Math.round(c * factor)));
		});
		return '#' + rgb.map(function (c) {
			return c.toString(16).padStart(2, '0');
		}).join('');
	}

	function applyTokens() {
		var root = document.documentElement;
		var isDark = luminance(state.canvas_bg) < 0.2;
		var alpha = Math.max(0.05, Math.min(1, Number(state.glass_opacity) / 100));
		var alphaStrong = Math.min(1, alpha + (isDark ? 0.30 : 0.16));
		var alphaSubtle = Math.max(0.08, alpha * 0.65);
		var accentInk = luminance(state.accent) > 0.38 ? '#0b1117' : '#ffffff';

		root.style.setProperty('--uf-canvas', state.canvas_bg);
		root.style.setProperty('--uf-surface-hex', state.surface_bg);
		root.style.setProperty('--uf-surface-rgb', hexToRgb(state.surface_bg).join(', '));
		root.style.setProperty('--uf-accent', state.accent);
		root.style.setProperty('--uf-accent-rgb', hexToRgb(state.accent).join(', '));
		root.style.setProperty('--uf-accent-hover', state.accent_hover);
		root.style.setProperty('--uf-accent-ink', accentInk);
		root.style.setProperty('--uf-heading', state.heading);
		root.style.setProperty('--uf-body', state.body);
		root.style.setProperty('--uf-muted', state.muted);
		root.style.setProperty('--uf-glass-alpha', alpha.toFixed(2));
		root.style.setProperty('--uf-glass-alpha-strong', alphaStrong.toFixed(2));
		root.style.setProperty('--uf-glass-alpha-subtle', alphaSubtle.toFixed(2));
		root.style.setProperty('--uf-glass-blur', state.glass_blur + 'px');
		root.style.setProperty('--uf-radius', state.box_radius + 'px');
		root.style.setProperty('--uf-radius-sm', Math.max(0, state.box_radius - 2) + 'px');
		root.style.setProperty('--uf-border', isDark ? 'rgba(226, 232, 240, 0.15)' : 'rgba(255, 255, 255, 0.72)');
		root.style.setProperty('--uf-border-strong', isDark ? 'rgba(226, 232, 240, 0.25)' : 'rgba(15, 23, 42, 0.15)');
		root.style.setProperty('--uf-input-bg', isDark ? 'rgba(15, 23, 42, 0.58)' : 'rgba(255, 255, 255, 0.48)');
		root.style.setProperty('--uf-code-bg', isDark ? 'rgba(148, 163, 184, 0.16)' : 'rgba(15, 23, 42, 0.055)');
		root.style.setProperty(
			'--uf-shadow',
			isDark
				? '0 16px 38px -14px rgba(0, 0, 0, 0.62), inset 0 1px 0 rgba(255, 255, 255, 0.14)'
				: '0 14px 36px -14px rgba(15, 23, 42, 0.12), 0 2px 8px -2px rgba(15, 23, 42, 0.05), inset 0 1.5px 0 rgba(255, 255, 255, 0.96), inset 1px 0 0 rgba(255, 255, 255, 0.68), inset 0 -1px 0 rgba(148, 163, 184, 0.20)'
		);

		document.body.classList.remove(
			'uf-preset-liquid-glass',
			'uf-preset-default-white',
			'uf-preset-flat-box',
			'uf-preset-midnight-glass',
			'uf-sidebar-right',
			'uf-sidebar-left',
			'uf-sidebar-none'
		);
		document.body.classList.add('uf-preset-' + state.preset, 'uf-sidebar-' + state.sidebar);
		document.body.classList.toggle('uf-borderless', Boolean(state.borderless));
		document.body.classList.toggle('uf-ambient-on', Boolean(state.ambient_glow));
		document.body.classList.toggle('uf-dark', isDark);

		var ambient = document.querySelector('.uf-ambient-layer');
		if (ambient) {
			ambient.hidden = !state.ambient_glow;
		}
		var sidebar = document.getElementById('uf-sidebar');
		if (sidebar) {
			sidebar.hidden = state.sidebar === 'none' || state.view === '404';
		}

		document.querySelectorAll('[data-preset-btn]').forEach(function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-preset-btn') === state.preset);
		});
		document.querySelectorAll('[data-view-btn]').forEach(function (btn) {
			btn.classList.toggle('is-active', btn.getAttribute('data-view-btn') === state.view);
		});
		document.querySelectorAll('.uf-view-panel').forEach(function (panel) {
			panel.hidden = panel.getAttribute('data-view-panel') !== state.view;
		});

		var layout = document.getElementById('uf-preview-layout');
		if (layout) {
			layout.classList.toggle('uf-layout-centered', state.view === '404');
		}
		var moreStories = document.getElementById('uf-more-stories-band');
		if (moreStories) {
			moreStories.hidden = state.view !== 'single';
		}

		var radiusEl = document.getElementById('p-radius');
		var opacityEl = document.getElementById('p-opacity');
		var blurEl = document.getElementById('p-blur');
		var borderBtn = document.getElementById('p-borderless');
		var accentEl = document.getElementById('p-accent');
		var sidebarEl = document.getElementById('p-sidebar');
		if (radiusEl) radiusEl.value = state.box_radius;
		if (opacityEl) opacityEl.value = state.glass_opacity;
		if (blurEl) blurEl.value = state.glass_blur;
		if (borderBtn) borderBtn.classList.toggle('is-active', Boolean(state.borderless));
		if (accentEl) accentEl.value = state.accent;
		if (sidebarEl) sidebarEl.value = state.sidebar;
	}

	function setPreset(name) {
		if (!PRESETS[name]) return;
		state = Object.assign(state, PRESETS[name], { preset: name });
		applyTokens();
	}

	document.querySelectorAll('[data-preset-btn]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			setPreset(btn.getAttribute('data-preset-btn'));
		});
	});

	document.querySelectorAll('[data-view-btn]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			state.view = btn.getAttribute('data-view-btn');
			applyTokens();
		});
	});

	document.querySelectorAll('[data-open-single]').forEach(function (link) {
		link.addEventListener('click', function (event) {
			event.preventDefault();
			state.view = 'single';
			applyTokens();
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	});

	var sidebarSel = document.getElementById('p-sidebar');
	if (sidebarSel) {
		sidebarSel.addEventListener('change', function () {
			state.sidebar = sidebarSel.value;
			applyTokens();
		});
	}

	var borderBtn = document.getElementById('p-borderless');
	if (borderBtn) {
		borderBtn.addEventListener('click', function () {
			state.borderless = !state.borderless;
			applyTokens();
		});
	}

	var radiusEl = document.getElementById('p-radius');
	if (radiusEl) {
		radiusEl.addEventListener('input', function () {
			state.box_radius = Number(radiusEl.value);
			applyTokens();
		});
	}

	var opacityEl = document.getElementById('p-opacity');
	if (opacityEl) {
		opacityEl.addEventListener('input', function () {
			state.glass_opacity = Number(opacityEl.value);
			applyTokens();
		});
	}

	var blurEl = document.getElementById('p-blur');
	if (blurEl) {
		blurEl.addEventListener('input', function () {
			state.glass_blur = Number(blurEl.value);
			applyTokens();
		});
	}

	var accentEl = document.getElementById('p-accent');
	if (accentEl) {
		accentEl.addEventListener('input', function () {
			state.accent = accentEl.value;
			state.accent_hover = darkenHex(accentEl.value, 0.8);
			applyTokens();
		});
	}

	// Support deterministic URL parameters for automated screenshot capture.
	var params = new URLSearchParams(window.location.search);
	if (params.get('capture')) {
		document.body.classList.add('uf-capture-mode');
	}
	if (params.get('preset') && PRESETS[params.get('preset')]) {
		setPreset(params.get('preset'));
	}
	if (params.get('view')) {
		state.view = params.get('view');
	}
	if (params.get('sidebar')) {
		state.sidebar = params.get('sidebar');
	}

	// Hook used by news.js hash routing (#story/…, #section/…, #search/…).
	window.ufPreviewSetView = function (view) {
		state.view = view;
		applyTokens();
	};

	applyTokens();
})();
