# Changelog

All notable changes to Specsmith. Format based on [Keep a Changelog](https://keepachangelog.com/), versions follow [SemVer](https://semver.org/).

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
