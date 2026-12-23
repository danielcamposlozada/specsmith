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

**Specsmith is a free, open-source WordPress plugin (MIT) that writes WooCommerce product sheets from the product title, using rules and templates instead of AI.** It fills in the description, short summary, attributes, SEO title, meta description, image alt text and FAQ. It needs no API key and no store data leaves your site.

Most catalogs start the same way: a few hundred products with a title like `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs` and nothing else. No description, no SEO title, no alt text. Writing that by hand takes weeks. An AI generator is fast, but it makes up specs and bills you per call.

Specsmith takes a third route. It reads the title, works out what the product is, and writes the sheet from templates you can edit. The same title with the same settings gives the same text, every time. I built it for a real store catalog and now it is open for anyone to use.

> The text it writes is in Spanish (neutral, with *voseo* where it fits). The engine does not care about the language: every phrase lives in a template you can rewrite in **Specsmith → Templates**.

## Why use it

- **It never invents anything.** It only uses what is in the title and in your settings, so it will not make up a warranty, a price or a feature.
- **It handles a whole catalog.** Select the products in the list, choose *Generate Specsmith sheet* and you are done. Any product can be undone with one click.
- **It writes sheets that can be quoted.** Each one opens with a direct answer of 30 to 65 words, uses headings written as questions, adds a data table and publishes `FAQPage` structured data. That is the shape search engines and AI assistants like to quote.
- **It does not touch your work.** *Fill only what is empty* leaves anything you wrote alone, existing attributes are never changed, and a backup of the original state is kept so *Undo* always goes back to it.

## What it does

### It reads the title
- Recognizes the product type (RAM, SSD, HDD, USB drive or microSD, monitor, power supply, case, motherboard, GPU, CPU, pre-built PC, laptop, headset, mouse, mouse pad, keyboard, cooler or fan, webcam, microphone, gamepad, router, printer) by the first keyword it finds. Cables, adapters, cleaning products and services ("PC assembly and setup") are recognized as accessories and get no sheet. Anything else gets a generic template.
- Pulls out brand, model, capacity, speed, interface, size, refresh rate, wattage and more.
- Knows 190 hardware, peripheral, printer, networking and CCTV brands (with aliases like WD → Western Digital) and recognizes product lines such as MasterLiquid or SkyHawk. Add your own in Settings.
- Finds products fast: tabs for no description, no sheet and with sheet, plus search by name or SKU, category, detected type, status and image, with a price column and sorting by price. Generate sheets for everything a filter returns, not only the page you see.
- Cleans up supplier titles: `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs` becomes *SSD M.2 1TB ADATA Legend 900 4x4 7000 MB/s*.

### It writes the sheet
- A definition paragraph, a short summary, a *who is it for* list, benefits, a spec table, answers about warranty and payment, and a closing call to action.
- The SEO title (up to 60 characters), the meta description (up to 160), the image alt text and the attributes created from the specs it found.
- Three to five FAQ per product type, shown as visible text and as `FAQPage` JSON-LD.

### It scores each product for search and AI
- Separate SEO, GEO and AEO checklists, shown in the product editor and in a column of the product list.
- Works with **SiteSEO, SEOPress, Yoast SEO and Rank Math**. Without any of them, Specsmith prints its own title and description.

### You stay in control
- *Try a title* previews the sheet for any title without touching a product.
- Editable templates per product type, with `{variables}` and `[[optional blocks]]` that disappear when the data is missing.
- Bulk actions, *fill* or *replace* mode, and *Undo* per product.
- *SEO only* mode: fills the SEO title and description, image alt text and missing attributes, and never touches the description or the short description.
- *Categories* tab: fills empty SEO titles and descriptions of product categories from what is inside them (brands, CPUs, graphics cards). No prices or stock, and it can be undone.

## Gallery

#### Try any title before touching a product
![Try a title screen: the detected product type, the extracted data, the SEO title and meta description, the summary and a preview of the full description](.github/assets/probar.png)

#### The SEO, GEO and AEO checklist inside the product editor
<img src=".github/assets/metabox.png" width="360" alt="Specsmith box in the WooCommerce product editor with a 9, 10, 10 score, a checklist and the Generate, Regenerate and Undo buttons">

#### The result on a product page
![WooCommerce product page showing the generated description, headings written as questions and the technical spec table](.github/assets/product-page.png)

#### Templates and settings you can edit
![Templates tab with the editor for the SSD product type](.github/assets/templates.png)
![Settings tab with the store name, warranty, invoice, payment and pickup text](.github/assets/settings.png)

## Installation

1. Download the zip from the [latest release](https://github.com/danielcamposlozada/specsmith/releases/latest).
2. In WordPress go to **Plugins → Add New → Upload Plugin**, choose the zip and activate it.
3. Open **WooCommerce → Specsmith**.

## How to use it

1. **Settings.** Enter only facts that are true: store name, warranty, invoice, payment, pickup. They end up in every product, so be exact.
2. **Try a title.** Paste a product title and read the sheet it would produce.
3. **Panel.** Tick the products without a description, choose *Fill only what is empty* or *Replace*, and click **Generate**. You can also use the bulk action in **Products**.
4. **Review.** Open a product and check its SEO, GEO and AEO score. Add a featured image with alt text and you reach 10/10/10.
5. **Undo.** The *Undo sheet* link in the product editor brings the original back.

## Updates

When a new [release](https://github.com/danielcamposlozada/specsmith/releases) appears, Specsmith shows the usual *update available* notice in **Plugins** and works with WordPress automatic updates. You can turn the check off in **Specsmith → Settings**.

## Loading the settings on many sites

If you manage several stores, you do not have to type the settings on each one. Put a `specsmith-config.json` in `wp-content/`, outside the plugin folder so updates never touch it:

```json
{ "tienda": "My Store", "garantia_comp": "6 meses", "garantia_pc": "12 meses",
  "factura": "Hacemos factura A y B", "pagos": "…", "retiro": "…" }
```

Anything saved by hand in **Settings** wins over the file. You can also use the `specsmith_defaults` filter.

## Requirements

WordPress 6.0+, WooCommerce 7.0+ and PHP 7.4+. No external services and no cookies. The only network request is an optional update check against the public GitHub API (see *Updates*).

## FAQ

**Does Specsmith use AI?**
No. It is a title parser plus a template engine. The same title and settings always give the same text.

**How do I write WooCommerce product descriptions in bulk without AI?**
Install Specsmith, select the products in the list and choose *Generate Specsmith sheet*. It writes each description, summary, SEO title, meta description, alt text and FAQ from the title.

**Will it overwrite my descriptions?**
Not by default. The default mode only fills empty fields. In *Replace* mode it overwrites the description, summary and SEO fields, and *Undo* brings your original back.

**Which languages does it write in?**
The bundled templates are in Spanish. Every phrase is an editable template, so you can translate them in **Specsmith → Templates**.

**Does it work with page builders and caching plugins?**
It writes standard WooCommerce fields, so yes. Clear your cache after a bulk run.

**Does it send my data anywhere?**
No store data leaves your site. The only request is the update check to the public GitHub API, every 12 hours, and you can turn it off in **Settings**. Links in the admin screens only open if you click them.

**Can it write the product images?**
Not yet. It sets the image alt text from the title. Image handling is on the roadmap.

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
