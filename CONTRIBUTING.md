# Contributing

Thanks for helping. Specsmith is small on purpose: a title parser, a template engine and a scorer, with no AI and no external services. Changes should keep it that way.

## Good first contributions
- A title that gets the wrong type or a wrong spec: open an issue with the exact title and what you expected.
- A new product type: add its regex in `includes/class-parser.php` and its template in `includes/class-defaults.php`.
- Translations of the bundled templates.

## Pull requests
1. Fork, branch from `main` (`fix/short-name` or `feature/short-name`).
2. Keep PHP 7.4 compatibility and the WordPress coding style (tabs, escaping on output, nonces and capability checks on actions).
3. Test in a throwaway site, for example with [WordPress Playground](https://wordpress.github.io/wordpress-playground/): install WooCommerce, activate the plugin, run your titles through **Specsmith → Try a title**.
4. Add a line to `CHANGELOG.md`.

By contributing you agree that your work is released under the MIT license.
