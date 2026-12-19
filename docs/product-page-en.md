---
lang: en
slug: /en/talab-catalog/
status: draft-pre-submission
seo_title: Talab Catalog — Free WordPress Block Theme for Quotation Catalogs
meta_description: A lightweight Arabic-first and English WordPress block theme for product catalogs and selling by quotation. Includes 3 starter demos for auto parts, custom furniture, and wholesale supplies.
---

<!--
Publishing notes (remove before publishing):
- This theme is prepared for submission and is NOT yet published on WordPress.org. Do not describe it as live/approved until accepted.
- Replace pending URLs before publishing:
  - #demos-preview -> live preview anchor or hosted demo links.
  - [PENDING_DOWNLOAD_URL] -> release download link for talab-catalog.zip.
  - [PENDING_REPO_URL] -> public GitHub repository URL.
  - [PENDING_QUOTE_PLUGIN_URL] -> optional companion plugin link (Talab Catalog Quotes).
- `Theme URI: https://ahmed-abdelhamed.com/talab-catalog/` is already set in `talab-catalog/style.css`; make sure this page is live before submitting to WordPress.org.
-->

# Talab Catalog — A Free WordPress Block Theme for Product Catalogs & Quotations

If you spend half your day asking buyers “Which exact part do you mean?” and “How many units do you need?”, I built **Talab Catalog** so you can display your items with clear codes, specifications, and availability from the first visit. Paired with a compatible quotation plugin, visitors can gather multiple items on mobile and send you one structured WhatsApp request.

- [Explore the three demos](#demos-preview)
- [Download the theme free](#download-section) *(link added upon release)*

> 100% free (GPL-2.0-or-later) · No Elementor · 3 starter demos · 6 color palettes · 3 local Arabic fonts · Works with or without WooCommerce.

---

## Built for businesses that sell by quotation

Not every business fits a fixed-price cart and checkout flow. In spare parts, made-to-order furniture, and wholesale supply, pricing depends on the exact SKU, size, finish, or carton count. **Talab Catalog** is an independent sibling to [Talab Mubasher](https://ahmed-abdelhamed.com/en/talab-mubasher/), sharing its clean block-theme architecture while redesigned from scratch around browsing multi-SKU catalogs:

- **Arabic-first, English-ready:** Logical CSS properties and isolated LTR part codes/SKUs (`bdi` and LTR styling) keep Arabic and English layouts readable without flipped numbers.
- **Native WordPress Block Editor:** Open a new page, pick a starter demo, and edit text, photos, colors, and your logo without Elementor or code.
- **Lightweight with local fonts:** Cairo, Tajawal, and IBM Plex Sans Arabic are bundled locally as WOFF2 files (zero external font requests), and per-block CSS loads only when a block is rendered.

---

## Three editable starter demos {#demos-preview}

Each demo is a Starter Page Pattern ready inside **Pages → Add New Page** and the Pattern Inserter. Inserting a demo never changes the rest of your site’s colors automatically.

### 1. Auto Parts Catalog (Primary demo)
- **Layout:** Search by name or part number takes center stage, followed by vehicle-system categories (suspension, brakes, filters) and scannable cards built for long LTR part codes.
- **“Don’t know the part number?” path:** Guides visitors on what vehicle details to share before quoting.
- **Suggested style:** Default (dark navy, crisp white, and safety orange).

### 2. Custom Furniture Catalog
- **Layout:** Calm interior room opening, browse-by-room grid, and a wide photo showcase with minimal card clutter.
- **Sizing & finishes:** Readable fabric and wood finish swatches plus a centimeter measurement table and measuring checklist.
- **Suggested style:** Ivory, natural wood, and deep olive with Tajawal typography.

### 3. Wholesale Supplies Catalog
- **Layout:** Compact B2B storefront organized into cups, food containers, and packaging bags, anchored by a desktop quick-order table (and compact mobile rows).
- **Carton clarity:** Displays SKU, capacity, order unit (`carton`), pieces per carton (kept separate from the requested carton count), and minimum order quantity — with no fake discount tiers.
- **Suggested style:** Petrol, white, and light gray with IBM Plex Sans Arabic typography.

---

## What the theme handles vs. what needs a plugin

Presentation stays strictly separate from store logic so your data remains yours if you ever switch themes:

| Capability | Talab Catalog alone | + WooCommerce | + Quote / YMM plugin |
| :--- | :---: | :---: | :---: |
| 3 starter demos & manual catalog sections | Yes | Yes | Yes |
| 6 color schemes & 3 local WOFF2 fonts | Yes | Yes | Yes |
| Products, SKUs, variations, and inventory | — | Yes | Yes |
| Shop/category/search & 3 product layouts | Hidden until active | Yes | Yes |
| Standard cart & checkout (optional) | — | Yes | Yes |
| Multi-item quote list & WhatsApp builder | — | — | Via plugin |
| Cascading Year/Make/Model filtering | — | — | Via plugin |

You can pair the theme with free WordPress.org plugins such as **WooCommerce**, **Year Make Model Search for WooCommerce**, or **YITH WooCommerce Request a Quote**. A lightweight, standalone companion plugin (**Talab Catalog Quotes**) is also packaged separately for WhatsApp quote lists, distinct variation lines, carton units, quick-order tables, and exact YMM filtering.

---

## Setup in four steps {#download-section}

Requires **WordPress 6.6+** and **PHP 7.4+** (follow WooCommerce’s own minimum requirements if you activate it).

1. Download `talab-catalog.zip` *(`[PENDING_DOWNLOAD_URL]`)*.
2. Go to **Appearance → Themes → Add New → Upload Theme**, install, and activate.
3. Create a new page, pick one of the 3 starter demos, and choose **Catalog page (full header and footer)** (or **Campaign showcase** for ad traffic).
4. Adjust colors and fonts in **Appearance → Editor → Styles**, and replace the sample items and images with your own verified catalog records.

---

## Frequently asked questions

**Is the theme completely free?**
Yes — open source under GPL-2.0-or-later, with no paid tiers, license keys, or external accounts.

**Does it work without WooCommerce?**
Yes. You can build manual catalog pages, blogs, and policy pages standalone. Theme-supplied WooCommerce templates and patterns stay hidden until WooCommerce is active.

**Does activating it hide prices or disable my cart/checkout?**
No. Existing WooCommerce pricing, cart, and checkout pages remain untouched.

**Are any external fonts or tracking scripts loaded?**
No. All fonts are served locally from `assets/fonts/`, and the theme loads zero external scripts or trackers.

**Does it include a WhatsApp quote form?**
No. In line with WordPress.org theme guidelines, quote lists, forms, and WhatsApp links live in standalone plugins that you choose and configure.
