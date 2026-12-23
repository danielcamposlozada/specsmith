# Changelog

All notable changes to Specsmith. Format based on [Keep a Changelog](https://keepachangelog.com/), versions follow [SemVer](https://semver.org/).

## [1.6.0] - 2026-12-23

### Added
- *SEO only* setting (and `solo_seo` option for code): fills the SEO title and description, image alt text and missing attributes, and leaves the description and the short description untouched.
- Category SEO: a new *Categories* tab fills empty SEO titles and descriptions of product categories, built from the category name and the brands, CPUs and graphics cards of its products. Works with SiteSEO, SEOPress, Rank Math and without an SEO plugin (Specsmith prints them itself). Yoast is skipped. Only empty fields are filled, nothing mentions prices or stock, and *Undo* removes only what Specsmith wrote.
- Rank Math focus keyword: when a keyword is passed and the product or category has none, it is filled (and undone with the rest).
- Own SEO title and description templates for pre-built PCs, built from CPU, graphics card, RAM and storage instead of repeating the product name.

### Fixed
- In PC titles like "RX 7600 16GB 500GB", the GB that follow the graphics card are read as system RAM when there is no other RAM figure and no GDDR mark.
- "INTEL I3 12TH" is read as "Intel Core i3 de 12.ª gen", "Ultra 9 285" as Intel Core Ultra, "Amd 9 9950X 3D" as Ryzen 9 9950X3D and "I7 14700" with a space is recognised. Intel Arc cards (A and B series) are detected.
- CPU suffixes with digits keep their capitals: "9950X3D", not "9950x3d".



### Fixed
- Capacities with trailing zeros were cut short: "240GB" read as 24 GB and "500GB" as 5 GB.
- In messy PC titles such as "32GB SSD 1TB", the small figure is now read as RAM and the large one as storage.
- "8GB GDDR7" is read as video memory, not as system RAM.
- SEO titles that do not fit are cut at a word boundary, without a trailing "…".

## [1.5.0] - 2026-12-17

### Added
- Template variations: write `{{option A|option B|option C}}` inside a sentence and each product uses one of the options, always the same one for the same SKU. Sheets of the same type no longer repeat the exact same wording. The default RAM, SSD and case templates already use them.
- Own templates for coolers and fans, mouse pads, webcams, microphones, gamepads, routers, printers and flash memory (USB drives and microSD cards). They used to fall back to the generic one.
- New specs read from the title: size in mm or cm, mouse pad size, gamepad platform (PC, PS3, PS4, PS5, Xbox, Switch), router speed, antennas and Wi-Fi generation, webcam frame rate, privacy cover and built-in microphone, microphone type, cooler type and TDP, vibration.
- 33 more brands (Arktek, GMX, Aula, Meetion, Intco, Natec, Noxi, Gamdias, Jonsbo and others) and a few product lines, found by checking real catalog titles from Argentine stores.
- Accessories and services (cables, adapters, cleaners, brackets, "PC assembly and setup", diagnostics) are detected and skipped: no sheet is generated and the list marks them.
- `tests/run.php`: checks for type and brand detection, the new specs, the variations and the rule that generated text never mentions prices, offers or stock. Run it with WP-CLI, no WooCommerce needed.

### Changed
- Type detection fixes: "DISCO SOLIDO" is an SSD, a GeForce card with DDR3 is a graphics card and not RAM, "PADMOUSE" is a mouse pad, a steering wheel is a gamepad, and "PC" alone in the middle of a title no longer makes it a pre-built PC.
- The brand line "Fury" now needs "Fury Beast" or "Fury Renegade" to be assigned to Kingston.
- "Fan", "Pad", "Kit" and "Mic" are no longer written in capitals in the formatted title.

## [1.4.1] - 2026-12-17

### Added
- Price column in the Panel list (shows the sale price with the regular one struck through, and "sin precio" when empty).
- Sort by price, lowest or highest first, from the advanced search or by clicking the Price header. Products without a price always go last.

## [1.4.0] - 2026-12-17

### Added
- Panel filters: four tabs with live counts (No description, No sheet, With sheet, All) and an advanced search by name or SKU, product category (with subcategories), detected type, status, image, sort order and page size (25, 50 or 100). Filters survive pagination and generating.
- "Apply to all N products in this filter" option: generates the sheet for every match, not only the visible page, up to 150 per run.
- Products with a generated sheet carry a "con ficha" tag in the list.

### Changed
- The "with generated sheet" stat only counts products that still exist and are not in the trash.

## [1.3.0] - 2026-12-16

### Added
- Bundled brand database (`assets/data/brands.json`): 190 brands with aliases (for example WD → Western Digital) and 54 product lines that reveal the brand when the title omits it (MasterLiquid → Cooler Master, SkyHawk → Seagate). Built from real hardware, peripheral, printer, networking and CCTV catalogs. On 2,614 real product titles it detects a brand in 94.9% of them. Assembled PCs are skipped on purpose.
- Products list shows a thumbnail, SKU, detected type and separate SEO / GEO / AEO meters, with a coverage stat and a filter with counts.

### Changed
- Product box redesigned: three meters with number and bar, a "To improve" list with a tip for each check, a collapsed "Done" list and stacked action buttons.
- Admin styles use an 8 px spacing base, visible keyboard focus and a sticky bulk-action bar.
- Extra brands from Settings and site presets still work and are added on top of the database.

## [1.2.0] - 2026-12-16

### Added
- Automatic updates from the public GitHub releases (works with WordPress auto-updates; can be turned off in Settings).
- Site presets: `wp-content/specsmith-config.json` pre-loads the store settings and survives updates. Hand-saved settings take priority. New `specsmith_defaults` filter.

### Changed
- Privacy text: the only network request is the optional update check against the GitHub API.

## [1.1.0] - 2026-12-16

### Added
- Brand identity in the admin: black header with the Specsmith icon, Noamdan signature, IBM Plex Mono and Heebo fonts bundled locally (no external requests).
- **About** tab with credits, links to noamdan.com, the repository and Abrandados, and a privacy note.
- Credit footer on every Specsmith screen and a small credit in the product box.
- Links in the plugins list: plugin page, GitHub and Abrandados.
- English and Spanish READMEs, issue templates and contributing guide.

### Changed
- The admin stylesheet moved from inline CSS to `assets/admin.css`, loaded only on Specsmith and product screens.
- *Try a title* hides internal variables and shows only the extracted data.
- Author and license holder: Daniel Campos Lozada (Noamdan).

## [1.0.0] - 2026-12-15

### Added
- Title parser, template engine and bundled templates for 14 product types plus a generic one.
- SEO, GEO and AEO scoring, `FAQPage` JSON-LD, bulk actions and per-product undo.
- Support for SiteSEO, SEOPress, Yoast SEO and Rank Math, with own title and description as a fallback.
