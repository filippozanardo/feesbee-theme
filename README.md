# Feesbee WordPress theme

WordPress theme for the Feesbee website. PHP 8.3 classes autoloaded via PSR-4 (`Feesbee\` → `src/`), Tailwind CSS 4 built with Vite, page sections available as ACF blocks and block patterns.

## Requirements

- PHP 8.3+
- WordPress 6.8+
- [Secure Custom Fields](https://wordpress.org/plugins/secure-custom-fields/) (free) or [ACF PRO](https://www.advancedcustomfields.com/pro/) 6.6+, for blocks, options pages and repeater fields
- Node.js 22+
- Composer 2+ (dev tools only; without `vendor/` the theme falls back to a built-in autoloader)

## Setup

Clone into `wp-content/themes/feesbee-theme`, then:

```bash
npm install
composer install
```

## Development

```bash
npm run dev      # Vite dev server on localhost:5173 with HMR
npm run build    # production build to dist/ (hashed files + manifest)
composer check   # PHPCS (PSR-12) + PHPStan (level 6, WordPress and ACF stubs)
```

`npm run dev` writes `dist/hot` with the dev server URL; while that file exists the theme loads assets from Vite. It is removed when the server stops. Otherwise assets are resolved from `dist/.vite/manifest.json`.

## Deployment

```bash
npm ci && npm run build
composer install --no-dev -o
```

Deploy everything except `node_modules/`, `assets/css/`, `assets/js/` and dev config files.

## Structure

```
functions.php        bootstrap: PHP version check, autoload, Theme::boot()
src/                 Feesbee\ namespace (PSR-4)
  Theme.php          list of services; each implements Contracts\Service::register()
  Config.php         constants (text domain, app URLs, block namespace) and path helpers
  Setup/             theme supports, menus, <head> cleanup, security, editor settings, color scheme
  Assets/            Vite integration (manifest / dev server) and enqueueing
  PostTypes/         faq, glossario, novita, recensione
  Taxonomies/        faq_categoria
  Acf/               JSON sync, options pages, automatic block registration
  Navigation/        builds a MenuItem tree from WordPress menus (mega menu, footer)
  Support/           View (section rendering, headline/link helpers), Settings (options)
template-parts/
  layout/            header, footer and minimal variants, mega menu panel
  sections/          one file per page section
  components/        logo, breadcrumb, post card, pagination, etc.
patterns/            block patterns: library sections and complete pages
blocks/<name>/       ACF block: block.json + render.php, renders template-parts/sections/<name>.php
acf-json/            versioned ACF field groups
assets/css/          Tailwind entry (app.css) and editor styles
assets/js/           app.js entry and modules/
theme.json           editor palette and typography
```

## Sections and blocks

Each section lives in `template-parts/sections/<name>.php` and is rendered with `View::section('<name>', [...])`, both from PHP templates and from the matching ACF block. To add one:

1. Create `template-parts/sections/<name>.php`; read values from `$props` with defaults set via `View::props([...], $args ?? [])`.
2. To expose it in the editor, add `blocks/<name>/block.json` and `render.php` (copy `blocks/cta-band/`), then create the field group in ACF with the location rule "Block is equal to …". It is saved to `acf-json/`.
3. Tailwind picks up classes from PHP files via `@source` in `app.css`. Write class names in full; dynamically composed names are not detected.

Blocks are registered under the `feesbee/` namespace.

## Menus

Menu locations: `primary` (mega menu), `footer` (columns) and `legal`.

In `primary`, a top-level item with children opens a panel. Its CSS class sets the layout: `mega-columns` (default), `mega-cards` or `mega-links`. Second-level items accept `mega-promo`, `mega-footer` and `mega-highlight`; item descriptions are used as subtitles. Enable "CSS Classes" and "Description" in the menu screen options. The mobile menu is generated from the same menu.

In `footer`, top-level items are column titles and their children are links.

## JavaScript

`assets/js/modules/ui.js` initialises components only when their `data-*` attribute is present on the page, e.g. `data-mega`, `data-mobile-toggle`, `data-tab`, `data-carousel`, `data-faq-search`, `data-calc`, `data-plan-estimator`, `data-dismissible`, `data-toc`. See the file for the full list. The light/dark toggle is in `modules/theme.js`.

## Design system

Colors, typography and components (`btn-*`, `card`, `eyebrow`, `pill`, `prose-feesbee`) are defined in `assets/css/app.css` with Tailwind's `@theme` and `@utility`. Fonts (Albert Sans, JetBrains Mono) are self-hosted.

- Yellow rule: `honey-500` only on the logo, the primary button, active tabs and small labels. Large surfaces use `honey-100`/`honey-50` or `ink`. Text on yellow uses `text-on-honey`.
- Brand marks: `<mark class="hl">` highlighter (one per heading, `hl hl-dark` on dark bands), `.stamp`, `.receipt`, `.code-chip`, `.flight`.
- Animations respect `prefers-reduced-motion`. Top-level sections fade in on scroll; opt out with `data-no-reveal`.

## Dark mode

Dark mode is the `.dark` class on `<html>`. Under it the color variables (`paper`, `sand`, `line`, `white`, `ink`, text, butter, states) are redefined, so templates need no `dark:` classes. Dark bands (`bg-ink`) stay dark and restore light-scheme colors inside them. The `dark:` variant is available for one-off tweaks.

An inline script at the top of `<head>` (`Setup\ColorScheme`) adds `.dark` before the first paint: the visitor's stored choice (`localStorage`, key `fb-theme`) or, without one, the system preference. The sun/moon toggle (`data-theme-toggle`, in the header and the mobile menu) can be hidden in **Feesbee → Aspetto**; the site then follows the system. The block editor always renders light.

## Styles

**Feesbee → Aspetto → Stile** adds a class to `<html>`, combinable with `.dark`:

- Normal (no class)
- `brut-light`: 2px dark border and solid 4px shadow on cards, receipts, buttons and key blocks
- `brut-heavy`: 3px borders, 7px shadows, square corners, uppercase buttons, tinted section backgrounds

Key blocks that are not `.card` opt in with the `data-brut` attribute.

## Patterns

`patterns/` holds every section of the design library as a block pattern (custom HTML), plus complete pages, grouped under the **Feesbee** pattern categories. Insert one, then edit its text. Pages appear in the "choose a pattern" dialog when creating a page. Values in [square brackets] are placeholders to replace; reviews, numbers, logos and security claims must be real.

`page.php` renders pages built from Feesbee blocks or patterns full width; other pages get a title and prose layout.

## License

[MIT](LICENSE)
