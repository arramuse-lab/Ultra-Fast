=== Ultra Fast ===
Contributors: arramuselab
Tags: blog, news, one-column, two-columns, left-sidebar, right-sidebar, grid-layout, block-patterns, block-styles, custom-background, custom-colors, custom-header, custom-logo, custom-menu, editor-style, featured-images, sticky-post, theme-options, threaded-comments, translation-ready
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ultra Fast is a lightweight, 100% WordPress.org-compliant classic editorial theme featuring a White Liquid Glass default aesthetic, four 1-click presets, self-hosted variable WOFF2 fonts, and 0.000 CLS architecture.

== Description ==

Ultra Fast is a strictly presentational, speed-engineered classic WordPress theme built for modern publications, engineering blogs, and content-first websites that demand crisp typography, instant loading, and full WordPress.org Theme Directory compliance.

### About Ultra Fast

Designed around a luminous **White Liquid Glass** foundation (`#ffffff` pure white canvas with frosted translucent glass surfaces and soft radial light refraction), Ultra Fast eliminates unnecessary framework weight, third-party font stalls, and plugin-territory lock-in.

Key Features:

* **White Liquid Glass Default + 4 1-Click Presets:** Choose **White Liquid Glass** *(default crystal-clear translucent white glass, 22% opacity, 24px blur, 12px radius, Non-Border)*, **Default White** *(crisp classic editorial)*, **Flat Box** *(0px sharp archival geometry)*, or **Midnight Glass** *(smoked dark obsidian glass)*.
* **WordPress Dashboard Controls (`Appearance -> Ultra Fast Settings`):** Customize presets, sidebar layout (`Right`, `Left`, or `No Sidebar`), Non-Border card mode, corner radius (`0-24px`), surface opacity (`5-100%`), backdrop blur (`0-32px`), ambient radial lighting, and 7 WCAG AA color tokens.
* **Core Web Vitals Architecture (`0.000 CLS`):** Explicit image dimensions and aspect ratios, locally bundled `Manrope` and `Inter` variable `.woff2` fonts preloaded at priority 1, above-the-fold LCP featured image preload (`fetchpriority="high"`), and ~2 KB deferred zero-jQuery front-end JavaScript.
* **WCAG AA Accessibility:** Skip-to-content target, `:focus-within` 3-level desktop dropdown menus, keyboard focus-trapped mobile drawer, `Escape` focus restoration, and verified `>= 4.5:1` contrast across default light and dark themes.
* **Semantic HTML5 & Block Editor Parity:** Pure semantic PHP templates with zero `wp-block-*` template bloat while maintaining full Block Editor styling parity (`wp-block-styles`, `add_editor_style`, custom block styles, and block patterns).
* **Contact & Social Media Options (`Appearance -> Ultra Fast Settings`):** Optional Contact Email, Phone, WhatsApp, Location/Address, Contact Page button, frosted Sidebar Contact & Follow card, 3-column Footer, and 14 local GPLv2+ SVG social/contact icons (Instagram, X, YouTube, TikTok, Facebook, LinkedIn, Telegram, WhatsApp, Threads, GitHub, Pinterest, Mail, Phone, RSS) in Orb, Rounded Square, or Pill styles — seamlessly synced with native WordPress **Social Links Menu**.
* **Native WordPress Menus:** Primary navigation, Social Links Menu (automatic SVG icon detection from URL host), and Footer navigation.
* **Optional Companion Plugin Ready:** Keeps all plugin-territory SEO and trimming features cleanly separated for seamless switching and full compatibility with Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, or the optional standalone **Ultra Fast Companion** plugin.

== Installation ==

1. In your WordPress admin panel, go to **Appearance > Themes** and click **Add New**.
2. Click **Upload Theme**, choose `ultra-fast.zip`, and click **Install Now**.
3. Click **Activate** to enable Ultra Fast.
4. Visit **Appearance > Ultra Fast Settings** to adjust presets, sidebar placement, or glass tokens.
5. Assign menus under **Appearance > Menus** for **Primary Navigation**, **Social Links Menu**, and **Footer Navigation**.

== Frequently Asked Questions ==

= Does Ultra Fast load external Google Fonts or third-party scripts? =

No. Both `Manrope` and `Inter` variable `.woff2` font files and all inline SVG icons are bundled directly inside the theme. Ultra Fast makes zero external network requests.

= How do I add social profile icons? =

Go to **Appearance > Menus**, create a menu containing Custom Links to your social profiles (GitHub, X/Twitter, LinkedIn, YouTube, Instagram, Facebook, Pinterest, or any website), and assign it to the **Social Links Menu** location. Icons are detected automatically from each URL host.

= Does Ultra Fast include SEO meta tags or Schema.org JSON-LD? =

Following WordPress.org Theme Directory guidelines, Ultra Fast stays strictly presentational and does not lock SEO metadata into the theme. Pair it with Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, or the optional standalone **Ultra Fast Companion** plugin.

= Can I use Ultra Fast with WooCommerce? =

Yes. Ultra Fast declares native WooCommerce support and inherits your selected preset tokens automatically.

== Privacy ==

Ultra Fast does not collect, store, transmit, or share any personal visitor data. It includes zero analytics, zero telemetry, zero remote font requests, and zero third-party tracking scripts. All fonts and SVG graphics are hosted locally within the theme package.

== Changelog ==

= 1.0.0 =
* Initial release of Ultra Fast with White Liquid Glass as the default preset (`#ffffff` luminous white canvas, 62% frosted glass, 20px backdrop blur, 8px radius, ocean-blue `#0369a1` WCAG AA accent).
* Added 4 built-in 1-click presets: White Liquid Glass, Default White, Flat Box, and Midnight Glass.
* Added Appearance -> Ultra Fast Settings page with real-time preset switcher, layout controls, live sliders, and 7 WCAG AA color pickers.
* Added locally hosted Manrope and Inter variable WOFF2 fonts with priority preload and zero-CLS aspect-ratio media templates.
* Added 3-level keyboard-accessible dropdowns, focus-trapped mobile drawer, search popover with declarative WebMCP attributes, native Social Links Menu, custom block styles, and block patterns.
* Verified 0 REQUIRED, 0 WARNING, 0 RECOMMENDED in official WordPress/theme-check and generated GNU gettext `languages/ultra-fast.pot`.

== Copyright ==

Ultra Fast WordPress Theme, Copyright 2026 Arramuse Lab.
Ultra Fast is distributed under the terms of the GNU General Public License v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

* **Inter Variable Font** (`assets/fonts/inter-variable-latin.woff2`)
  Copyright 2020 The Inter Project Authors (Rasmus Andersson).
  License: SIL Open Font License 1.1 (https://scripts.sil.org/OFL)
  Source: https://github.com/rsms/inter (packaged via https://github.com/fontsource/font-files)

* **Manrope Variable Font** (`assets/fonts/manrope-variable-latin.woff2`)
  Copyright 2018-2020 Mikhail Sharanda.
  License: SIL Open Font License 1.1 (https://scripts.sil.org/OFL)
  Source: https://github.com/sharanda/manrope (packaged via https://github.com/fontsource/font-files)

* **Default Author Avatar SVG** (`assets/images/default-avatar.svg`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Original geometric vector artwork created specifically for Ultra Fast.

* **Inline UI & Social SVG Icons** (`inc/setup.php`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Original minimal stroke/path icons created specifically for Ultra Fast.

* **Flash News Sample Logo SVG** (`assets/images/flash-news-logo.svg`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Original geometric lightning emblem created specifically for Ultra Fast.

* **Theme Screenshot** (`screenshot.png`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Original 1200 x 900 px UI render captured directly from Ultra Fast White Liquid Glass templates using original geometric artwork.
