<div align="center">
  <img src=".github/assets/icon.png" width="112" alt="Specsmith icon">
  <h1>Specsmith</h1>
  <p><b>Write WooCommerce product sheets from the product title. By rules, not by AI.</b></p>
  <p>
    <a href="https://github.com/danielcamposlozada/specsmith/releases/latest"><img src="https://img.shields.io/github/v/release/danielcamposlozada/specsmith?style=flat-square&color=1f3fe0" alt="Latest release"></a>
    <img src="https://img.shields.io/badge/WordPress-6.0%2B-000?style=flat-square" alt="WordPress 6.0+">
    <img src="https://img.shields.io/badge/WooCommerce-7.0%2B-000?style=flat-square" alt="WooCommerce 7.0+">
    <img src="https://img.shields.io/badge/PHP-7.4%2B-000?style=flat-square" alt="PHP 7.4+">
    <img src="https://img.shields.io/badge/AI-none-1f3fe0?style=flat-square" alt="No AI">
    <a href="LICENSE"><img src="https://img.shields.io/github/license/danielcamposlozada/specsmith?style=flat-square" alt="MIT license"></a>
  </p>
  <p><b>English</b> · <a href="README.es.md">Español</a></p>
  <img src=".github/assets/panel.png" width="900" alt="Specsmith panel in the WooCommerce admin: a list of products with their detected type and SEO, GEO and AEO scores">
</div>

**Specsmith is a free WordPress plugin that writes the description, short summary, attributes, SEO title, meta description, image alt text and FAQ of every WooCommerce product from its title, using rules and templates instead of AI.** It needs no API key, sends no data anywhere, costs nothing per product, and gives the same result every time. It scores each sheet for **SEO**, **GEO** (AI search engines) and **AEO** (answer engines and featured snippets) from 0 to 10, so you can see what is missing before you publish.

> The generated text is in Spanish (neutral, with *voseo* where it fits). The engine is language-agnostic: every phrase lives in a template you can edit in the admin, so you can rewrite them in your own language.

## Why Specsmith?

- **No AI, no surprises.** AI generators invent specs, change tone and charge per call. Specsmith only uses what is in the title and in your settings, so it never makes up a warranty, a price or a feature.
- **Built for catalogs of hundreds of products.** Select them in the product list, pick *Generate Specsmith sheet*, done. Undo any product with one click.
- **Written to be cited.** Each sheet opens with a 30–65 word direct answer, uses question-style headings, adds a data table and publishes `FAQPage` structured data: the format search and AI engines quote.
- **Safe by default.** *Fill only what is empty* never touches text you wrote. Existing attributes are never changed. A backup of the original state is kept, so *Undo* always returns to it.

## Features

### Reads the title
- Detects the product type (RAM, SSD, HDD, monitor, power supply, case, motherboard, GPU, CPU, pre-built PC, laptop, headset, mouse, keyboard) by the earliest matching keyword; anything else uses a generic template.
- Extracts brand, model, capacity, speed, interface, size, refresh rate, wattage and more with regular expressions.
- Cleans supplier titles: `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs` becomes *SSD M.2 1TB ADATA Legend 900 4x4 7000 MB/s*.

### Writes the sheet
- Definition paragraph, short summary, *who is it for*, benefits, spec table, warranty and payment answers, closing call to action.
- SEO title (≤ 60 characters) and meta description (≤ 160), image alt text, and attributes created from the specs found.
- 3 to 5 FAQ per type, rendered as visible text and as `FAQPage` JSON-LD.

### Scores it for search and AI
- Separate SEO, GEO and AEO checklists, shown in the product editor and in a column of the product list.
- Works with **SiteSEO, SEOPress, Yoast SEO and Rank Math**; without any of them, Specsmith prints its own title and description.

### Stays in your hands
- Live preview of any title in *Try a title* without touching a product.
- Editable templates per product type, with `{variables}` and `[[optional blocks]]` that disappear if the data is missing.
- Bulk actions, *fill* or *overwrite* modes, and per-product *Undo*.

## Gallery

#### Try any title before touching a product
![Try a title: detected type, extracted data, SEO title and meta description, summary and the full description preview](.github/assets/probar.png)

#### SEO, GEO and AEO checklist inside the product editor
<img src=".github/assets/metabox.png" width="360" alt="Specsmith box in the WooCommerce product editor with a 9, 10, 10 score, a checklist and Generate, Regenerate and Undo buttons">

#### The result on the product page
![WooCommerce product page with the generated description, headings in question form and the spec table](.github/assets/product-page.png)

#### Editable templates and settings
![Templates tab with the template editor for the SSD type](.github/assets/templates.png)
![Settings tab with store name, warranty, invoice, payment and pickup text](.github/assets/settings.png)

## Installation

1. Download `specsmith-1.1.0.zip` from the [latest release](https://github.com/danielcamposlozada/specsmith/releases/latest).
2. In WordPress go to **Plugins → Add New → Upload Plugin**, choose the zip and activate it.
3. Open **WooCommerce → Specsmith**.

## Usage

1. **Settings:** enter only facts that are true (store name, warranty, invoice, payment, pickup). They are published in every product.
2. **Try a title:** paste a product title and review the sheet it would produce.
3. **Panel:** tick the products without a description, choose *Fill only what is empty* or *Replace*, and click **Generate**. You can also use the bulk action in **Products**.
4. **Review:** open a product and check its SEO, GEO and AEO score. Add a featured image with alt text and you reach 10/10/10.
5. **Undo:** the *Undo sheet* link in the product editor restores the original state.

## Updates

Specsmith shows the usual *update available* notice in **Plugins** when a new [release](https://github.com/danielcamposlozada/specsmith/releases) appears, and works with WordPress automatic updates. Turn the check off in **Specsmith → Settings**.

## Pre-loading settings on many sites

Agencies can ship the store settings (warranty, invoice, payment, pickup) without typing them on each site. Put a `specsmith-config.json` in `wp-content/`, outside the plugin folder so updates never touch it:

```json
{ "tienda": "My Store", "garantia_comp": "6 meses", "garantia_pc": "12 meses",
  "factura": "Hacemos factura A y B", "pagos": "…", "retiro": "…" }
```

Anything saved by hand in **Settings** wins over the file. You can also use the `specsmith_defaults` filter.

## Requirements

WordPress 6.0+, WooCommerce 7.0+ and PHP 7.4+. No external services and no cookies. The only network request is an optional update check against the public GitHub API (see *Updates*).

## FAQ

**Does Specsmith use AI?**
No. It is a title parser plus a template engine. The same title and settings always produce the same text.

**Will it overwrite my descriptions?**
Not in the default mode, which only fills empty fields. In *Replace* mode it overwrites the description, summary and SEO fields, and *Undo* brings your original back.

**Which languages does it write in?**
The bundled templates are in Spanish. Every phrase is an editable template, so you can translate them in **Specsmith → Templates**.

**Does it work with page builders and caching?**
It writes standard WooCommerce fields, so yes. Clear your cache after a bulk run.

**Does it send my data anywhere?**
No data from your store leaves your site. The only request is the update check to the public GitHub API, every 12 hours, which you can turn off in **Settings**. Links in the admin screens only open if you click them.

**Can it write the product images?**
Not yet. It sets image alt text from the title; image handling is on the roadmap.

## Contributing

Issues and pull requests are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md). Found a title that gets the wrong type or a wrong spec? [Open an issue](https://github.com/danielcamposlozada/specsmith/issues/new/choose) with the title and the result.

## Credits

Designed and developed by **[Daniel Campos Lozada](https://noamdan.com/specsmith?utm_source=github&utm_medium=readme&utm_campaign=specsmith)** in the [Noamdan Lab](https://noamdan.com/laboratorio?utm_source=github&utm_medium=readme&utm_campaign=specsmith). Born from real catalog work at **[Abrandados | Brand Growth Company](https://abrandados.com?utm_source=github&utm_medium=readme&utm_campaign=specsmith)**, the agency that uses it in its WooCommerce stores. *Creamos marcas que se instalan y crecen.*

<p align="center">
  <a href="https://noamdan.com/specsmith?utm_source=github&utm_medium=readme&utm_campaign=specsmith"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/noamdan-logo-light.svg"><img src=".github/assets/noamdan-logo.svg" height="46" alt="Noamdan"></picture></a>
  &nbsp;&nbsp;&nbsp;&nbsp;
  <a href="https://abrandados.com?utm_source=github&utm_medium=readme&utm_campaign=specsmith"><picture><source media="(prefers-color-scheme: dark)" srcset=".github/assets/abrandados-logo-light.svg"><img src=".github/assets/abrandados-logo.svg" height="46" alt="Abrandados | Brand Growth Company"></picture></a>
</p>

## License

[MIT](LICENSE) © 2026 Daniel Campos Lozada (Noamdan).
