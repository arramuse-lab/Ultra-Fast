# xBack — Ultra-Fast WordPress.org-Compliant Classic Theme

**xBack** is a strictly presentational, ultra-fast classic editorial WordPress theme built for Core Web Vitals (`0.000 CLS`), WCAG AA accessibility, and zero-notice `WordPress/theme-check` compliance.

![xBack Liquid Glass Default Preview](assets/images/readme-home.png)

## Highlights

- **4 Built-In 1-Click Presets:** **Liquid Glass** *(default frosted translucent non-border 6px)*, **Default White** *(crisp Swiss editorial)*, **Flat Box** *(0px sharp archival print)*, and **Midnight Glass** *(high-contrast dark obsidian glass)*.
- **WP Dashboard Appearance Controls (`Appearance -> xBack Settings`):** Configure presets, sidebar position (`Right`, `Left`, `No Sidebar`), Non-Border toggle, smooth radial ambient lighting, corner radius (`0-24px`), surface opacity (`5-100%`), backdrop blur (`0-32px`), and 7 WCAG AA color tokens.
- **Core Web Vitals (`0.000 CLS`):** Self-hosted `Manrope` + `Inter` variable `.woff2` fonts (SIL OFL 1.1) with priority-1 preloading, above-the-fold LCP image preload (`fetchpriority="high"`), explicit aspect-ratio media geometry, and ~2 KB deferred zero-jQuery front-end JavaScript.
- **Full Keyboard Accessibility (WCAG AA):** Skip-to-content target, `:focus-within` 3-level desktop dropdowns, focus-trapped mobile drawer, `Escape` focus restoration, and `:focus-within` keyboard rings on admin preset tiles.
- **Strict Theme vs. Plugin Separation:** Zero plugin-territory bloat inside the theme. Pair with Yoast SEO, Rank Math, All in One SEO, SEOPress, The SEO Framework, or the optional standalone **xBack Companion** plugin (`companion-plugin` branch).

## Dark Mode & Article View

| Midnight Glass Preset | Single Article Typography |
| --- | --- |
| ![xBack Midnight Glass](assets/images/readme-dark.png) | ![xBack Single Article](assets/images/readme-single.png) |

## Downloads & Installation

Download clean, WordPress.org-ready packages from the [latest GitHub Release](https://github.com/arramuse-lab/xBack/releases/latest) or the [`downloads` branch](https://github.com/arramuse-lab/xBack/tree/downloads):

1. **Theme (`xback.zip`):** WordPress Admin -> **Appearance -> Themes -> Add New -> Upload Theme** -> Activate.
2. **Optional Companion Plugin (`xback-companion.zip`):** WordPress Admin -> **Plugins -> Add New -> Upload Plugin** -> Activate -> configure under **Settings -> xBack Companion**.

## Repository Branches

| Branch | Purpose |
| --- | --- |
| `main` | Pure WordPress.org-compliant **xBack** theme |
| `companion-plugin` | Standalone theme-agnostic **xBack Companion** plugin (SEO, Schema.org `@graph` with 5-plugin Auto-Yield, WooCommerce `MerchantReturnPolicy`, dynamic `/llms.txt`, opt-in trimming) |
| `gh-pages` | Static interactive live preview (preset switcher, sidebar modes, surface sliders, `llms.txt`) |
| `downloads` | Verified release archives (`xback.zip`, `xback-companion.zip`, `SHA256SUMS.txt`) |

## License

GNU General Public License v2 or later ([LICENSE](LICENSE)). All bundled fonts are licensed under SIL Open Font License 1.1.
