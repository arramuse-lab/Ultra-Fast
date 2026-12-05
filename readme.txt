=== xBack ===
Contributors: arramuselab
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An ultra-fast, accessible classic editorial WordPress theme with four 1-click CSS token presets, self-hosted variable fonts, and zero-CLS architecture.

== Description ==

xBack is a lightweight, strictly presentational classic WordPress theme engineered for speed, typography, and WordPress.org Theme Directory compliance.

Key Features:

* **Four 1-Click Design Presets:** Liquid Glass (default frosted translucent cards with subtle radial ambient lighting), Default White (crisp editorial surfaces), Flat Box (sharp 0px print-inspired architecture), and Midnight Glass (high-contrast dark obsidian glass).
* **WordPress Dashboard Controls (`Appearance -> xBack Settings`):** Customize presets, sidebar position (Right, Left, or No Sidebar), Non-Border vs. Bordered card mode, corner radius (`0-24px`), glass opacity (`5-100%`), backdrop blur (`0-32px`), ambient radial lighting, and 7 WCAG AA color tokens.
* **Core Web Vitals First (`0.000 CLS`):** Explicit image dimensions and aspect ratios, self-hosted variable WOFF2 fonts (`Manrope` and `Inter`), above-the-fold LCP featured image and font preloading, and ~2 KB deferred zero-jQuery front-end JavaScript.
* **Accessible by Design:** Skip-to-content target, `:focus-within` 3-level desktop dropdown menus, keyboard focus-trapped mobile drawer, `Escape` focus restoration, and WCAG AA color contrast across light and dark defaults.
* **Clean Semantic Markup:** Pure HTML5 templates with zero `wp-block-*` template bloat while maintaining full Block Editor styling parity (`wp-block-styles`, `add_editor_style`, custom block styles, and block patterns).
* **Native WordPress Menus:** Primary navigation, Social Links Menu (automatic SVG icon detection from URL host), and Footer navigation.
* **Optional Companion Plugin Ready:** Keeps all plugin-territory features (meta descriptions, Schema.org `@graph` JSON-LD, `/llms.txt`, core head/CSS trimming) strictly separated for clean theme switching and full compatibility with Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, or the optional xBack Companion plugin.

== Installation ==

1. In your WordPress admin panel, go to **Appearance > Themes** and click **Add New**.
2. Click **Upload Theme**, choose `xback.zip`, and click **Install Now**.
3. Click **Activate** to enable xBack.
4. Visit **Appearance > xBack Settings** to pick a preset, adjust sidebar placement, or fine-tune surface tokens.
5. Assign menus under **Appearance > Menus** for **Primary Navigation**, **Social Links Menu**, and **Footer Navigation**.

== Frequently Asked Questions ==

= Does xBack load external Google Fonts or third-party scripts? =

No. Both `Manrope` and `Inter` variable `.woff2` font files and all inline SVG icons are bundled directly inside the theme. xBack makes zero external network requests.

= How do I add social profile icons? =

Go to **Appearance > Menus**, create a menu containing Custom Links to your social profiles (GitHub, X/Twitter, LinkedIn, YouTube, Instagram, Facebook, Pinterest, or any website), and assign it to the **Social Links Menu** location. Icons are detected automatically from each URL host.

= Does xBack include SEO meta tags or Schema.org JSON-LD? =

Following WordPress.org Theme Directory guidelines, xBack is strictly presentational and does not lock SEO metadata inside the theme. Use your preferred SEO plugin (Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework) or install the optional standalone **xBack Companion** plugin.

= Can I use xBack with WooCommerce? =

Yes. xBack declares WooCommerce support and styles shop and archive layouts consistently with your selected preset.

== Privacy ==

xBack does not collect, store, transmit, or share any personal visitor data. It includes zero analytics, zero telemetry, zero remote font requests, and zero third-party tracking scripts. All fonts and SVG graphics are hosted locally within the theme package.

== Changelog ==

= 1.0.0 =
* Initial release of xBack.
* Added 4 built-in 1-click presets: Liquid Glass, Default White, Flat Box, and Midnight Glass.
* Added Appearance -> xBack Settings page with real-time preset switcher, layout controls, sliders, and 7 color pickers.
* Added self-hosted Manrope and Inter variable WOFF2 fonts with priority preload and zero-CLS aspect-ratio image templates.
* Added 3-level keyboard-accessible dropdowns, focus-trapped mobile drawer, search popover with declarative WebMCP attributes, native Social Links Menu, custom block styles, and block patterns.
* Added full WordPress.org Theme Directory compliance and GNU gettext `.pot` localization template.

== Copyright ==

xBack WordPress Theme, Copyright 2026 Arramuse Lab.
xBack is distributed under the terms of the GNU General Public License v2 or later.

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
  Original geometric vector artwork created specifically for xBack.

* **Inline UI & Social SVG Icons** (`inc/setup.php`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Original minimal stroke/path icons created specifically for xBack.

* **Theme Screenshot** (`screenshot.png`)
  Copyright 2026 Arramuse Lab.
  License: GNU General Public License v2 or later (https://www.gnu.org/licenses/gpl-2.0.html)
  Original 1200 x 900 px UI render captured directly from xBack templates using original geometric placeholder artwork.
