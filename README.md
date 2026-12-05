# Ultra Fast — White Liquid Glass WordPress Theme

[![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-0369a1?style=flat-square)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-475569?style=flat-square)](https://www.php.net/)
[![Theme Check](https://img.shields.io/badge/Theme%20Check-0%20REQ%20%7C%200%20WARN%20%7C%200%20REC-15803d?style=flat-square)](https://github.com/WordPress/theme-check)
[![Core Web Vitals](https://img.shields.io/badge/CLS-0.000-0369a1?style=flat-square)](#core-web-vitals--accessibility)
[![License](https://img.shields.io/badge/License-GPLv2%2B-0f172a?style=flat-square)](LICENSE)

**Ultra Fast** is a lightweight, 100% WordPress.org-compliant classic editorial and news WordPress theme crafted around a luminous **White Liquid Glass** foundation (`#ffffff` pure white canvas, frosted translucent surfaces, soft crystal refraction, and an animated Featured Articles slideshow).

![Ultra Fast White Liquid Glass Preview](assets/images/readme-home.png)

---

## About

Ultra Fast was engineered for newsrooms, technical journals, and content-driven WordPress sites that refuse to trade visual polish for raw speed. Instead of heavy page builders or external font CDNs, Ultra Fast relies on a single tokenized `:root` CSS custom property engine, self-hosted variable `.woff2` typography, and ~4 KB of deferred zero-jQuery vanilla JavaScript.

Following WordPress.org Theme Directory standards, the theme stays **100% presentational**. All plugin-territory capabilities (Technical SEO, connected Schema.org `@graph` JSON-LD, WooCommerce `MerchantReturnPolicy`, dynamic `/llms.txt`, and opt-in head/CSS trimming) live in the optional, theme-agnostic **Ultra Fast Companion** plugin (`companion-plugin` branch).

### Tags & Capabilities

`news` · `blog` · `white-liquid-glass` · `one-column` · `two-columns` · `left-sidebar` · `right-sidebar` · `grid-layout` · `block-patterns` · `block-styles` · `custom-background` · `custom-colors` · `custom-header` · `custom-logo` · `custom-menu` · `editor-style` · `featured-images` · `sticky-post` · `theme-options` · `threaded-comments` · `translation-ready`

---

## Key Features

- **White Liquid Glass Default Aesthetic:** Crystal-clear translucent white glass (`22%` opacity, `24px` frosted backdrop blur, `12px` radius, glossy specular edge highlights, smooth pearl/sky refraction) paired with WCAG AA ocean-blue (`#0369a1`) accents.
- **Animated Featured Articles Slideshow:** GPU-accelerated horizontal carousel for sticky & featured news stories with autoplay progress indicator, Prev/Next arrows, slide dots, keyboard arrow support, touch swipe gestures, automatic hover/focus pause, and `prefers-reduced-motion` respect (plus bundled `Flash News` crystal SVG logo mark).
- **4 Built-In 1-Click Presets (`Appearance -> Ultra Fast Settings`):** Switch instantaneously between **White Liquid Glass**, **Default White**, **Flat Box**, and **Midnight Glass**, or fine-tune sidebar position (`Right`, `Left`, `No Sidebar`), Non-Border mode, ambient lighting, corner radius (`0–24px`), surface opacity (`5–100%`), backdrop blur (`0–32px`), and 7 color pickers.
- **Zero External Requests (`0.000 CLS`):** Locally bundled `Manrope` + `Inter` variable `.woff2` fonts (SIL OFL 1.1) preloaded at priority 1, priority LCP image preloading (`fetchpriority="high"`), and explicit media aspect ratios.
- **Contact & Social Media Icons (`Appearance -> Ultra Fast Settings`):** Built-in Contact options (Email, Phone, WhatsApp, Location/Newsroom Address, Contact Page button, optional frosted Sidebar Contact & Follow card, and 3-column Footer) plus 14 original GPLv2+ inline SVG icons (Instagram, X, YouTube, TikTok, Facebook, LinkedIn, Telegram, WhatsApp, Threads, GitHub, Pinterest, Mail, Phone, RSS) selectable in **Glass Orb**, **Rounded Square**, or **Icon + Label Pill** styles — compatible with both Settings URLs and native WordPress **Social Links Menu**.
- **Native WordPress Menus & Block Editor Parity:** Primary Navigation (3-level `:focus-within` dropdowns), Social Links Menu (automatic SVG icon detection by URL host), Footer Navigation, custom block styles, and prefixed block patterns with zero `wp-block-*` template bloat.

---

## 4 Curated Design Presets

| Preset | Canvas | Surface Opacity | Backdrop Blur | Radius | Border Mode | Accent (WCAG AA) |
| --- | --- | --- | --- | --- | --- | --- |
| **White Liquid Glass** *(Default)* | `#f5f8fc` | `22%` | `24px` | `12px` | Non-Border | `#0369a1` |
| **Default White** | `#ffffff` | `100%` | `0px` | `10px` | Bordered | `#1d4ed8` |
| **Flat Box** | `#f4f4f0` | `100%` | `0px` | `0px` | Bordered | `#b93815` |
| **Midnight Glass** | `#0b1117` | `24%` | `20px` | `12px` | Bordered | `#38bdf8` |

### Dark Mode & Article Typography

| Midnight Glass Preset | Single Article View |
| --- | --- |
| ![Ultra Fast Midnight Glass](assets/images/readme-dark.png) | ![Ultra Fast Single Article](assets/images/readme-single.png) |

---

## Core Web Vitals & Accessibility

- **`0.000 CLS` Layout Stability:** Explicit `width`/`height` attributes on every image, `aspect-ratio` framing on cards/heroes/slides, and locally preloaded variable WOFF2 fonts with `font-display: swap`.
- **WCAG AA Keyboard & Contrast Compliance:** Skip-to-content target (`tabindex="-1"` on `<main>`), `:focus-within` 3-level menus and admin preset tiles, focus-trapped mobile navigation drawer, `Escape` focus restoration, and zero horizontal overflow down to `375px` mobile.
- **Official `WordPress/theme-check` Verified:** `0` REQUIRED, `0` WARNING, `0` RECOMMENDED across all 59 automated checks, plus zero PHP notices/warnings under `WP_DEBUG` on PHP 8.3.

---

## Optional Companion Plugin (`ultra-fast-companion`)

Keep your SEO data portable across any theme. **Ultra Fast Companion** auto-yields automatically whenever any of the 5 major WordPress.org SEO plugins is active:

| Feature | Auto-Yield Support |
| --- | --- |
| Meta Descriptions, Non-Singular Canonicals, `wp_robots` (`noindex` Search/404) | Yoast SEO, Rank Math, AIOSEO, SEOPress, The SEO Framework |
| Connected Schema.org `@graph` JSON-LD (`Organization`, `WebSite`, `BlogPosting`, `BreadcrumbList`, `Person`) | Automatic 5-plugin yield |
| WooCommerce `MerchantReturnPolicy` Product/Offer Schema | Opt-in via `Settings -> Ultra Fast Companion` |
| Dynamic `/llms.txt` Markdown Endpoint for AI Crawlers | Automatically yields to physical `ABSPATH/llms.txt` |
| Emoji/Legacy Head Cleanup & Non-Singular Core Block CSS Trim | Strictly opt-in checkboxes |

---

## Downloads & Installation

Download clean, WordPress.org-ready packages from the [latest GitHub Release](https://github.com/arramuse-lab/Ultra-Fast/releases/latest) or the [`downloads` branch](https://github.com/arramuse-lab/Ultra-Fast/tree/downloads):

1. **Install Theme (`ultra-fast.zip`):** WordPress Admin -> **Appearance -> Themes -> Add New -> Upload Theme** -> Activate -> customize in **Appearance -> Ultra Fast Settings**.
2. **Optional Companion (`ultra-fast-companion.zip`):** WordPress Admin -> **Plugins -> Add New -> Upload Plugin** -> Activate -> configure in **Settings -> Ultra Fast Companion**.
3. **Add Social Icons:** WordPress Admin -> **Appearance -> Menus** -> create a menu with Custom Links and assign it to **Social Links Menu**.

---

## Repository Branch Topology

| Branch | Purpose |
| --- | --- |
| `main` | Pure WordPress.org-compliant **Ultra Fast** classic theme |
| `companion-plugin` | Standalone theme-agnostic **Ultra Fast Companion** plugin |
| `gh-pages` | Static interactive live preview (presets, slideshow, sliders, `llms.txt`) |
| `downloads` | Verified release archives (`ultra-fast.zip`, `ultra-fast-companion.zip`, `SHA256SUMS.txt`) |

---

## License & Credits

- **Ultra Fast Theme & Companion Plugin:** Copyright 2026 Arramuse Lab — licensed under [GNU General Public License v2 or later](LICENSE).
- **Bundled Variable Fonts (`Inter`, `Manrope`):** Licensed under [SIL Open Font License 1.1](https://scripts.sil.org/OFL).
