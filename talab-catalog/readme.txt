=== Talab Catalog ===
Contributors: elalmy111
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, RTL-first block theme for product catalogs and businesses that sell by quotation. Includes three starter demos and Arabic translation.

== Description ==

**Talab Catalog** ("catalog request" in Arabic) is a lightweight WordPress Full Site Editing (FSE) block theme built for businesses that showcase large product catalogs and sell by quotation — such as auto parts stores, made-to-order furniture workshops, and wholesale restaurant and cafe suppliers. Developed by [Ahmed Abdelhamed](https://ahmed-abdelhamed.com/).

Designed Arabic-first with CSS logical properties and bidirectional code isolation (`bdi` and LTR styling for SKUs and part numbers), it works cleanly in both Arabic (RTL) and English (LTR). Source strings are written in English and a complete Arabic translation (`ar.po` / `ar.mo`) is bundled. The theme uses `theme.json` version 3 and loads per-block CSS only when each block is rendered.

For a visual walkthrough and examples, visit the [Talab Catalog page](https://ahmed-abdelhamed.com/talab-catalog/).

**Note on plugins and boundaries:** Talab Catalog handles layout, presentation, typography, color palettes, and editable starter patterns. WooCommerce manages products, prices, attributes, variations, and inventory. Collecting multi-item quote lists, Year/Make/Model vehicle filtering, and preparing WhatsApp messages require compatible plugins of your choice.

= Main features =

* **3 full editable starter page demos** (available in the New Page modal and the Pattern Inserter): Auto parts catalog (primary demo), Custom furniture catalog, and Wholesale supplies catalog.
* **Modular pattern library (34 patterns total):** 25 visible patterns (21 always available + 4 WooCommerce-only patterns shown only when WooCommerce is active) and 9 hidden structural patterns (`Inserter: no`).
* **Industry-specific product layouts:** Three dynamic WooCommerce single-product starter template patterns (auto parts, custom furniture, wholesale supplies) that preserve live WooCommerce product blocks.
* **16 block templates and 4 template parts:** Includes selectable "Catalog page (full header and footer)" and "Campaign showcase (minimal header)" templates, blog, archive, search, 404, and editable WooCommerce templates (shop, category, product search, single product, cart, checkout, order confirmation). Respects Settings → Reading and does not force a `front-page.html` template.
* **Safe without WooCommerce:** Works standalone with manual catalog sections and internal navigation anchors. Theme-supplied WooCommerce templates and WooCommerce-only patterns stay hidden when WooCommerce is inactive without affecting user-customized templates.
* **6 color schemes and 3 local Arabic fonts:** Default palette (Auto navy and orange) plus 5 alternatives (Ivory and olive, Petrol and kraft, Dark showroom, Industrial slate, Warm terracotta), paired with locally hosted WOFF2 fonts: Cairo, Tajawal, and IBM Plex Sans Arabic — with zero external font requests.
* **10 visual block styles and 4 section styles:** Secondary accent button, bordered catalog card, minimal editorial card, LTR part code / SKU badge, soft highlight badge, accent status badge, outlined tag, checkmark list, 4:3 catalog item frame, and compact catalog table.
* **Optional quick-start guide** under Appearance → Talab Catalog (`edit_theme_options`), with no activation redirects, no intrusive notices, and no automatic demo importer.

= Before you launch your catalog =

* All part numbers, compatibility rows, furniture measurements, carton counts, policy texts, and photographs inside the starter patterns are **sample demonstration content**. Replace them with your verified records before publishing.
* The theme does **not** include a quote cart, form processor, shortcodes, custom post types, or WhatsApp integration. Keep store operations inside dedicated plugins so your product and quote data stay intact if you switch themes later.
* Compatible free plugins available on WordPress.org include [WooCommerce](https://wordpress.org/plugins/woocommerce/) for catalog/product management, [Year Make Model Search for WooCommerce](https://wordpress.org/plugins/ymm-search/) for vehicle compatibility search, and [YITH WooCommerce Request a Quote](https://wordpress.org/plugins/yith-woocommerce-request-a-quote/) for email quote requests. Installation and configuration are always optional and controlled by the site owner.

== Installation ==

1. Go to Appearance → Themes → Add New Theme.
2. Upload `talab-catalog.zip` (or search for **Talab Catalog** once listed in the directory).
3. Click **Install**, then **Activate**.
4. Open Appearance → Talab Catalog for quick links to create a page, open the Site Editor, and adjust colors and fonts.

== Frequently Asked Questions ==

= How do I set up one of the three demos? =
Go to Pages → Add New Page, pick one of the three starter patterns from the modal (or insert it from Patterns → Talab Catalog: Full starter demos), and choose the template "Catalog page (full header and footer)" in the Page sidebar. To use it as your home page, select it under Settings → Reading → Your homepage displays → A static page.

= Does inserting a demo pattern change colors on the rest of my site? =
No. Patterns only insert editable blocks into that page. To switch your site's palette (for example, to "Ivory and olive" for furniture or "Petrol and kraft" for wholesale), open Site Editor → Styles.

= Does the theme work without WooCommerce? =
Yes. Blog pages and manual catalog pages work standalone. Theme-supplied WooCommerce templates and WooCommerce-only patterns remain hidden until you activate WooCommerce.

= How do I connect real WooCommerce products without duplicating demo items? =
In your catalog page, delete the sample items section (for example, "Sample featured parts") and insert the "Live WooCommerce products grid" pattern (or a WooCommerce Product Collection block), then filter it by your category slug in the block sidebar.

= How do I switch the single-product layout for my industry? =
With WooCommerce active, open Appearance → Editor → Templates → Single Product (or add a template for a specific product or category), open the pattern chooser, and select "Product layout: Auto parts", "Product layout: Custom furniture", or "Product layout: Wholesale supplies".

= Does Talab Catalog send WhatsApp messages or include a quote list? =
No. In accordance with WordPress.org theme guidelines, quote collection, specialized vehicle filters, and WhatsApp message preparation belong in standalone plugins. You can place any compatible plugin block inside the editable inquiry slots on your catalog pages.

= Are any fonts or scripts loaded from external servers? =
No. Cairo, Tajawal, and IBM Plex Sans Arabic are bundled locally in `assets/fonts/` as WOFF2 files. The theme makes zero external network requests.

= How do I check privacy when using a quote plugin? =
Talab Catalog itself sets no tracking cookies and transmits no visitor data. If you install a plugin that prepares WhatsApp (`wa.me`) links or submits forms, disclose that in your site's privacy policy.

= What are the requirements? =
The theme targets WordPress 6.6 or later and PHP 7.4 or later. If you activate WooCommerce or other plugins, follow their own minimum WordPress and PHP requirements (for example, recent WooCommerce 11.x releases require WordPress 7.1+).

== Changelog ==

= 1.0.0 =
* Initial release.

== Copyright ==

Talab Catalog WordPress Theme, Copyright 2026 Ahmed Abdelhamed.
Talab Catalog is distributed under the terms of the GNU GPLv2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.

Architecture and design-system methodology follow the author's earlier theme, Talab Mubasher (Copyright 2026 Ahmed Abdelhamed, GPL-2.0-or-later), redesigned from scratch for multi-SKU quotation catalogs.

== Resources & Third-Party Credits ==

All bundled fonts, icons, and demonstration images use GPL-compatible licenses:

* **Cairo Font**
  * Author: Mohamed Gaber (Gartype)
  * Copyright 2009 The Cairo Project Authors (https://github.com/Gue3bara/Cairo)
  * Source: https://fonts.google.com/specimen/Cairo
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)
  * License text: assets/fonts/OFL-cairo.txt

* **Tajawal Font**
  * Author: Boutros International
  * Copyright 2018 Boutros International. (http://www.boutrosfonts.com)
  * Source: https://fonts.google.com/specimen/Tajawal
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)
  * License text: assets/fonts/OFL-tajawal.txt

* **IBM Plex Sans Arabic Font**
  * Author: Mike Abbink, Bold Monday, IBM Corp.
  * Copyright © 2017 IBM Corp. with Reserved Font Name "Plex"
  * Source: https://fonts.google.com/specimen/IBM+Plex+Sans+Arabic
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)
  * License text: assets/fonts/OFL-ibm-plex-sans-arabic.txt

* **Catalog UI icons (inline SVG data URIs in `style.css`)**
  * Author: Ahmed Abdelhamed (hand-authored SVG paths created specifically for Talab Catalog)
  * License: GNU General Public License v2 or later (GPL-2.0-or-later)

* **Demonstration Product & Interior Images (`assets/images/auto-*.jpg`, `furniture-*.jpg`, `wholesale-*.jpg`)**
  * Source: Original unbranded studio product and interior visuals AI-generated via Google Gemini Image Generation specifically for Talab Catalog (containing no third-party trademarks, logos, or recognizable people).
  * License: Public Domain / CC0 1.0 Universal (https://creativecommons.org/publicdomain/zero/1.0/)

* **Theme Screenshot & Admin Guide Demo Previews (`screenshot.png`, `assets/images/demo-*.jpg`)**
  * Source: Captured directly from the live Talab Catalog theme rendered with the bundled demo patterns and assets above.
  * License: GNU General Public License v2 or later (GPL-2.0-or-later)
