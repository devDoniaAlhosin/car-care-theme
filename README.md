# SolarPro WordPress theme

Production-ready **block theme** (FSE) with SOLID PHP services, design tokens, and multi-server-safe defaults.

Remote: [devDoniaAlhosin/car-care-theme](https://github.com/devDoniaAlhosin/car-care-theme)

## Install

1. Copy this folder to `wp-content/themes/solarpro` (already there on local XAMPP).
2. From the theme directory:

```bash
composer install
npm install
npm run build
```

3. In WP Admin → Appearance → Themes, activate **SolarPro**.

Composer is optional at runtime: `functions.php` falls back to a PSR-4-style autoloader under `inc/` if `vendor/` is missing.

## Architecture

```text
functions.php          → bootstrap only
inc/Core/Theme.php     → boots Registrable services
inc/Setup/             → supports, menus, sizes, skip link
inc/Assets/            → conditional enqueue + defer
inc/Security/          → headers / hardening
inc/Performance/       → cleanup hooks
inc/Blocks/            → auto-registers blocks/*/block.json
theme.json             → colors, fonts, spacing tokens
templates/ + parts/    → FSE templates
assets/src → dist      → build pipeline
components/            → optional CSS packs (card ships in dist)
```

## Tokens

Brand values live in `theme.json` and are mirrored as `--solarpro-*` CSS variables in `assets/dist/css/global.css`. Components (e.g. `.solarpro-card`) must consume tokens — do not hard-code brand hex or font families.

Optional self-hosted WOFF2: place files in `assets/dist/fonts/` and uncomment `@font-face` in `assets/src/scss/global.scss`, then `npm run build:css`.

## Add a template

1. Create `templates/your-name.html` with block markup.
2. Optionally register it under `customTemplates` in `theme.json`.
3. Assign in the Site Editor or via page template UI.

## Add a block

1. Create `blocks/my-block/block.json` (+ `render.php` / editor assets).
2. `RegisterBlocks` picks it up automatically on `init`.

## Add a component CSS pack

1. Add `assets/src/scss/components/my-pack.scss` using `--solarpro-*` tokens.
2. Extend the `build:css` script in `package.json`.
3. Enqueue the built file from `SolarPro\Assets\Enqueue` (new handle + dependency on `solarpro-global`).

## Scripts

| Command | Purpose |
|---------|---------|
| `npm run build` | Build CSS + JS into `assets/dist` |
| `npm run watch:css` | Watch SCSS |
| `composer phpcs` | WPCS (after `composer install`) |
| `composer phpstan` | Static analysis |

## Non-negotiables

See project guide: `.cursor/NEW_THEME_CREATION_PROMPT.md` and rules under `.cursor/rules/`.
