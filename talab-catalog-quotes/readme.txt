=== Talab Catalog Quotes ===
Contributors: elalmy111
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Optional multi-item quote list, wholesale quick-order table, Year/Make/Model vehicle filter, and WhatsApp message builder for WooCommerce catalogs.

== Description ==

**Talab Catalog Quotes** is a lightweight, standalone companion plugin built for WooCommerce product catalogs that sell by quotation — including auto parts, made-to-order furniture, and wholesale supplies. It works with any WordPress theme and never disables prices or checkout on activation.

= Main features =

* **Multi-item quote list:** Visitors add, remove, and adjust quantities without creating an account. The list is stored locally in the browser and persists across page reloads.
* **Accurate variation separation:** Adding the same variable product in two colors, widths, or custom notes creates two separate lines rather than merging them.
* **Wholesale carton clarity:** Optional order unit, pieces per unit (informational), capacity label, and minimum order quantity fields keep carton quantities strictly separate from pieces inside each carton.
* **Quick-order table:** `[tcq_quick_order]` renders a desktop quick-order table and compact rows on mobile.
* **Exact Year/Make/Model filter:** `[tcq_ymm_filter]` builds cascading Make, Model, and Year dropdowns strictly from exact compatibility rows entered by the merchant, and passes the selected vehicle to the quote drawer.
* **Server-side validation:** Opening the drawer validates product availability, deleted items, and variation options against live WooCommerce records.
* **Reviewable WhatsApp & copy fallback:** Visitors inspect the complete formatted message before clicking WhatsApp (`https://wa.me/` with single UTF-8 URL encoding). If no WhatsApp number is configured, or a message is very long, visitors can copy the text directly without silent truncation.

= Privacy =

No external request is made to WhatsApp until the visitor explicitly clicks the WhatsApp button. The plugin sets no tracking cookies and stores the visitor's draft quote list in `localStorage`.

== Installation ==

1. Install and activate WooCommerce.
2. Upload `talab-catalog-quotes.zip` under Plugins → Add New → Upload Plugin and activate it.
3. Open Settings → Catalog Quotes and enter your international WhatsApp number (digits only, optional).

== Changelog ==

= 1.0.0 =
* Initial release.
