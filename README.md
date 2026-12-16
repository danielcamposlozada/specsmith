# Specsmith

**Rule-based product sheets for WooCommerce. No AI, no API keys, no usage costs.**

Supplier catalogs often arrive as a title and a SKU: `SSD M.2 1TB ADATA LEGEND 900 4x4 7000MBPs`, with no description and no attributes. Specsmith reads that title, works out what the product is, extracts the specs, and writes a complete, human-sounding product sheet from editable templates. Everything runs inside your own WordPress.

## What it generates

For each product:

- **Description**: answer-first opening paragraph, "who is it for", benefits, spec table, warranty and purchase info, and an FAQ.
- **Short description**.
- **WooCommerce attributes** (brand, model, capacity, interface, socket, power…). It only adds missing ones and never touches existing attributes.
- **SEO title and meta description**, written to SiteSEO, SEOPress, Yoast or Rank Math (auto-detected), or published by Specsmith if you have none.
- **Image alt text** for the featured image, if empty.
- **FAQPage structured data** that matches the FAQ visible on the page.

## SEO, GEO and AEO score

Every product gets three 0 to 10 scores, with the list of what is missing:

| Score | What it looks at |
|---|---|
| **SEO** | Title and meta length, description length, headings, alt text, internal link |
| **GEO** (generative engines) | Direct answer up front, citable facts, spec table, brand entity, trust signals |
| **AEO** (answer engines) | FAQ, question headings, lists and tables, FAQ schema |

## Product types it understands

PC, notebook, monitor, motherboard, graphics card, CPU, RAM, SSD, HDD, power supply, case, cooler, headphones, mouse, mousepad, keyboard, printer, webcam, microphone, gamepad and networking gear. Anything else falls back to a generic template.

## Safe by default

- Only fills what is **empty**. "Regenerate" replaces description, short description and SEO.
- **Undo** restores the product to how it was before the first sheet.
- Never changes price, stock, categories or slugs.
- A **title tester** shows the result for any title without touching a product.

## Install

1. Download the repo and zip the `specsmith/` folder.
2. WordPress admin → Plugins → Add New → Upload Plugin.
3. Needs WooCommerce 7+, WordPress 6+, PHP 7.4+.

Then open **WooCommerce → Specsmith**:

1. **Settings**: fill warranty, invoice, payment and pickup text. These are published on every product, so only enter things that are true. They are empty by default.
2. **Test a title**: paste five or six real titles and read the output.
3. Generate three or four products by hand and check them on the site and in your SEO plugin.
4. Then use the bulk action.

## Templates

Each product type has a plain-text template (**Specsmith → Templates**):

```
[definicion]
{titulo} es {un_tipo}[[ de la marca {marca}]]. Sirve para…
[beneficios]
- {capacidad} de espacio para el sistema y los juegos
[specs]
Capacidad = {capacidad}
[faq]
P: ¿Qué garantía {tiene} {el_nombre}?
R: {garantia} de garantía…
```

- `{variable}` is replaced by the extracted value.
- `[[ … {variable} … ]]` disappears if any variable inside is empty.
- A benefit, spec or FAQ line with a missing value is skipped.

**Language.** The shipped templates and admin UI are in Spanish (Argentine voice, "vos"). The engine is language-agnostic: rewrite the templates in any language. The default templates also assume a store with its own technical service and WhatsApp support; edit them to match yours.

## Limitations

- It never invents data: if the title lacks a spec, that line does not appear.
- It does not fetch images (a supplier feed is needed; planned).
- Odd titles may fall back to the generic template.

## License

MIT.
