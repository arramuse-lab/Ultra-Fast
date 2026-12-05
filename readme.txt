=== Ultra Fast Companion ===
Contributors: arramuselab
Tags: seo, schema, json-ld, llms-txt, performance
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Theme-agnostic Technical SEO, connected Schema.org @graph JSON-LD with 5-plugin Auto-Yield, dynamic /llms.txt, and opt-in head/CSS trimming.

== Description ==

Ultra Fast Companion cleanly separates plugin-territory SEO and performance features from your WordPress theme so your structured data stays portable across any theme.

* **5-Plugin Auto-Yield:** Automatically yields all meta descriptions, canonicals, Open Graph, Twitter Cards, and Schema.org JSON-LD whenever Yoast SEO, Rank Math SEO, All in One SEO, SEOPress, or The SEO Framework is active.
* **Connected Schema.org `@graph` JSON-LD:** Links `Organization`, `WebSite` (`SearchAction`), `ImageObject`, `BreadcrumbList`, `WebPage`/`CollectionPage`/`SearchResultsPage`/`ProfilePage`, `BlogPosting`, and `Person` via stable `@id` references.
* **WooCommerce `MerchantReturnPolicy`:** Opt-in return policy enrichment for Product and Offer structured data.
* **Dynamic `/llms.txt`:** Serves a clean Markdown index of core pages, categories, and recent articles while yielding automatically to any physical `llms.txt` file on disk.
* **Opt-In Performance Trimming:** Optional removal of emoji detection scripts, legacy head tags, and non-singular core block stylesheets.

== Installation ==

1. Go to **Plugins > Add New > Upload Plugin** in WordPress.
2. Upload `ultra-fast-companion.zip`, click **Install Now**, and click **Activate**.
3. Configure modules under **Settings > Ultra Fast Companion**.

== Changelog ==

= 1.0.0 =
* Initial release of Ultra Fast Companion.
