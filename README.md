# Talab Catalog — طلب كتالوج

A lightweight, Arabic-first WordPress block theme for product catalogs and businesses that sell by quotation — built for auto parts, made-to-order furniture, and wholesale supplies.

[![Release](https://img.shields.io/github/v/release/elalmy/talab-catalog)](https://github.com/elalmy/talab-catalog/releases/latest)
![WordPress 6.6+](https://img.shields.io/badge/WordPress-6.6%2B-21759b)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
[![License: GPL v2 or later](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

**[Product page](https://ahmed-abdelhamed.com/en/talab-catalog/)** · **[All my products](https://ahmed-abdelhamed.com/en/products/)** · **[Sibling theme: Talab Mubasher](https://ahmed-abdelhamed.com/en/talab-mubasher/)**

<img src="talab-catalog/screenshot.png" alt="Talab Catalog — طلب كتالوج">

## Why this theme

Many businesses sell by quotation rather than fixed-price checkout: spare parts stores, custom furniture workshops, and wholesale packaging suppliers. **Talab Catalog** shares the Full Site Editing (FSE) methodology of [Talab Mubasher](https://wordpress.org/themes/talab-mubasher/), redesigned from scratch around browsing multi-SKU catalogs in Arabic (RTL) and English (LTR) with no page builders.

## Features

- **3 full editable starter page demos** (`Block Types: core/post-content`, `Post Types: page`): Auto parts catalog (primary), Custom furniture catalog, and Wholesale supplies catalog.
- **34 block patterns total:** **25 visible patterns** (21 always available + 4 WooCommerce-only patterns shown when WooCommerce is active) and **9 hidden structural patterns** (`Inserter: no`).
- **3 dynamic WooCommerce single-product layouts** tailored for auto parts, custom furniture, and wholesale supplies.
- **16 block templates and 4 template parts:** Selectable catalog and campaign templates, blog/archive/search/404, and editable WooCommerce templates (hidden when WooCommerce is inactive without touching user-customized templates). Does not force `front-page.html`.
- **6 color schemes and 3 local Arabic fonts:** Default palette plus 5 alternatives (including a dark showroom), paired with locally hosted WOFF2 fonts: Cairo, Tajawal, and IBM Plex Sans Arabic.
- **10 block styles and 4 section styles**, with per-block CSS loaded only when each block is rendered.
- **RTL/LTR & BiDi safety:** CSS logical properties, LTR-isolated SKU/part codes, and complete English-source + Arabic translation (`talab-catalog.pot`, `ar.po`, `ar.mo`).
- **Optional quick-start guide** under **Appearance → Talab Catalog** (`edit_theme_options`), with no activation redirect, no admin notices, and no automatic demo importer.

## Installation

1. Download `talab-catalog.zip` from the [latest release](https://github.com/elalmy/talab-catalog/releases/latest) (single `talab-catalog/` root directory).
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**, upload `talab-catalog.zip`, install, and activate.
3. *(Optional)* For multi-item quote lists, wholesale quick-order tables, Year/Make/Model filtering, and WhatsApp message preparation, also install **WooCommerce** and upload the separate `talab-catalog-quotes.zip` from the same release under **Plugins → Add New → Upload Plugin**.

Requires WordPress 6.6+ and PHP 7.4+ (follow WooCommerce's own requirements when activating WooCommerce).

## Repository structure

```text
talab-catalog/           Standalone WordPress block theme source
  theme.json             Design tokens and settings (version 3)
  templates/             16 block templates (core + WooCommerce)
  parts/                 4 template parts (headers and footers)
  patterns/              34 block patterns (25 visible, 9 hidden)
  styles/                5 alternate color schemes, 3 font presets, 4 section styles
  assets/                Per-block CSS, conditional WooCommerce CSS, WOFF2 fonts, images
  inc/                   Optional Appearance quick-start guide
  languages/             POT, Arabic PO, and compiled MO
talab-catalog-quotes/    Optional standalone companion plugin (separate ZIP)
sample-data/             Reusable local test catalog data (outside theme ZIP)
docs/                    Setup guide, product page copy (AR/EN), QA report, previews
```

## Privacy and external services

The theme loads no external fonts, scripts, or tracking requests. All bundled font, icon, and demonstration image credits are documented in [`talab-catalog/readme.txt`](talab-catalog/readme.txt).

Quote lists, specialized vehicle filters, and WhatsApp message preparation belong in standalone plugins outside the theme.

## بالعربي

<div dir="rtl">

قالب بلوكات عربي مجاني وخفيف لعرض المنتجات والبيع عن طريق عروض الأسعار، مصمّم من الصفر لقطع غيار السيارات والأثاث حسب الطلب وتوريدات المطاعم والكافيهات بالجملة، من غير Elementor وبخطوط عربية محلية.

- يعمل القالب منفردًا ببلوكات كتالوج يدوية، ويتكامل مع WooCommerce عند تفعيله.
- تجميع الأصناف وتجهيز رسالة التسعير على واتساب يحتاجان إلى إضافة متوافقة مستقلة (مرفقة إضافة اختيارية منفصلة باسم `Talab Catalog Quotes` خارج ملف ZIP القالب).
- [الصفحة الرسمية والشرح: طلب كتالوج](https://ahmed-abdelhamed.com/talab-catalog/)
- راجع دليل الإعداد الكامل في [docs/setup-ar.md](docs/setup-ar.md) وتقرير الاختبار في [docs/qa-report.md](docs/qa-report.md).

</div>

## Author

Built by **[Ahmed Abdelhamed](https://ahmed-abdelhamed.com/)**. Found a bug or have an idea? [Open an issue](https://github.com/elalmy/talab-catalog/issues).

## License

[GPL-2.0-or-later](LICENSE). Changes are listed in [CHANGELOG.md](CHANGELOG.md).
