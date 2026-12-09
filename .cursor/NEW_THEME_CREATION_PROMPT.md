# WordPress theme creation — Cursor prompt & architecture guide

Use this document when starting a **new** WordPress theme in Cursor.  
Copy **Section A (prompt)** into a new chat (or pin it as a project rule). Keep **Sections B–F** as the quality bar while scaffolding and shipping.

Related project rules:

- [`.cursor/rules/wordpress-theme-development.mdc`](rules/wordpress-theme-development.mdc) — greenfield WP standards  
- [`.cursor/rules/wordpress-solid-architecture.mdc`](rules/wordpress-solid-architecture.mdc) — Sophia-G folder / section-builder layout  
- [`.cursor/rules/wordpress-new-theme.mdc`](rules/wordpress-new-theme.mdc) — always-on quality bar (Sections B–F)

---

## A. Paste-ready Cursor prompt (new theme)

```text
You are a senior WordPress theme engineer. Scaffold and build a production WordPress theme that is clean, secure, fast, accessible, and safe on multiple servers behind a load balancer.

## Project inputs (fill these in)
- Theme name / slug / text domain / PHP namespace prefix: ________
- Classic PHP templates OR block theme (theme.json + HTML templates): ________
- Brand colors, fonts, and any design tokens: ________
- Required templates (home, single, archive, WooCommerce, etc.): ________
- CPTs / business logic: theme presentation only — put durable CPTs in a companion plugin unless I say otherwise
- Optional: page section builder (typed widgets + post meta) like Sophia-G — yes/no: ________

## Non‑negotiables
1. SOLID + clean code: one class/module = one job; thin templates; no god files; prefer extend over switchboards.
2. Security: sanitize on input, escape on output, nonces + capability checks, prepared SQL, ABSPATH guards, no secrets in repo.
3. Performance: conditional enqueue, deferred JS, limited queries, object-cache friendly, no N+1.
4. Stateless / multi-server: no PHP sessions, no runtime writes to the theme disk, build assets at deploy time.
5. A11y (WCAG 2.2 AA) + i18n (all strings translatable with the theme text domain).
6. Prefer WordPress core APIs over custom frameworks.
7. CSS: design tokens first (colors/fonts/spacing). No Atomic CSS kit. No hard-coded brand hex/font-family strings when tokens exist.
8. functions.php stays tiny (~30 lines): bootstrap autoloader + Theme boot only.
9. Produce complete working code — no placeholders. Match WPCS naming.

## Deliver first
1. Folder tree + composer.json / package.json / style.css header / theme.json (if block).
2. Theme bootstrap (Registrable services pattern).
3. Setup (supports, menus, image sizes), Assets enqueue, Security hardening, Performance cleanup.
4. Base templates or block templates + header/footer parts.
5. Global CSS tokens (variables + typography) and one sample component pack.
6. Short README: how to install, build, and where to add a new section/template.

Follow the architecture and checklist in this project’s NEW_THEME_CREATION_PROMPT.md (Sections B–F).
```

---

## B. SOLID & clean architecture

| Principle | Theme practice |
|-----------|----------------|
| **S**ingle Responsibility | Registry ≠ render ≠ admin ≠ enqueue. One function ≈ one task. |
| **O**pen/Closed | Register new section/block types via APIs (`register_*`); don’t grow giant switches. |
| **L**iskov | Implementations of shared interfaces (e.g. `Registrable`) must be interchangeable. |
| **I**nterface Segregation | Small focused interfaces/helpers; don’t force unused deps. |
| **D**ependency Inversion | Depend on WP APIs and constructors/filters — not globals/`$_SESSION`. |

Also apply: **DRY**, **KISS**, **YAGNI**, early returns, short functions (≈20–30 lines), max ~3–4 params (use arrays/value objects beyond that), no magic strings (constants), delete dead code before commit.

**Separation of concerns**

```text
Data (queries / meta) → Prepare (view model / args) → Render (templates / template-parts)
```

- Templates: markup only — no SQL, no business rules.  
- Prefer `get_template_part( $slug, $name, $args )` — no globals.  
- Structure (section order / layout) separate from content fields.

---

## C. Recommended theme structure (greenfield)

Prefer a **block theme** for new projects unless the brief requires classic PHP templates.

```text
theme-name/
├── assets/
│   ├── src/                 # JS, SCSS, images (source)
│   └── dist/                # Built output (do not hand-edit)
├── inc/                     # PSR-4 ThemeName\
│   ├── Core/                # Theme boot, Registrable services
│   ├── Setup/               # supports, menus, image sizes
│   ├── Assets/              # enqueue
│   ├── Blocks/              # custom block registration
│   ├── Security/            # hardening, headers
│   ├── Performance/         # cleanup, cache helpers
│   └── Helpers/             # pure utilities
├── blocks/                  # each block: block.json + render
├── parts/                   # header.html, footer.html
├── templates/               # index.html, single.html, …
├── patterns/
├── template-parts/          # PHP partials if classic / hybrid
├── languages/
├── tests/
├── functions.php            # bootstrap only
├── theme.json
├── style.css                # header only
├── composer.json
└── package.json
```

### Bootstrap pattern

```php
// functions.php — keep tiny
require __DIR__ . '/vendor/autoload.php';
( new ThemeName\Core\Theme() )->boot();
```

```php
interface Registrable {
    public function register(): void;
}

final class Theme {
    /** @var class-string<Registrable>[] */
    private const SERVICES = [
        \ThemeName\Setup\ThemeSupports::class,
        \ThemeName\Assets\Enqueue::class,
        \ThemeName\Security\Hardening::class,
        \ThemeName\Performance\Cleanup::class,
    ];

    public function boot(): void {
        foreach ( self::SERVICES as $service ) {
            ( new $service() )->register();
        }
    }
}
```

### Sophia-G–style hybrid (only if requested)

When you need a classic/hybrid theme with a page section builder (like Sophia-G), prefer:

```text
inc/modules/     # feature modules (home, contact, sections, …)
inc/admin/       # admin UI / settings
inc/post-types/  # only if theme-owned CPTs are explicitly required
components/      # frontend CSS packs (enqueue by handle)
template-parts/  # PHP partials
js/ + css/       # global scripts / tokens
```

Do **not** invent freeform HTML layouts in the DB as the primary page model — use typed sections + sanitized post meta.

---

## D. Tech baseline

- PHP 8.1+, `declare(strict_types=1);` in class files  
- WordPress 6.4+  
- Composer (PSR-4) + PHPCS/WPCS + PHPStan (WordPress)  
- npm + `@wordpress/scripts` for assets  
- JS: ES2020+, no jQuery for new code unless required by a dependency  
- Prefix: PHP namespace `ThemeName\`, hooks/options/CSS `themename_`  

---

## E. Security, performance, multi-server (summary)

### Security

- Sanitize input → escape output (late, always)  
- Nonces + `current_user_can` on privileged actions  
- REST: real `permission_callback` (never `__return_true` for writes)  
- `$wpdb->prepare()` for raw SQL  
- `defined( 'ABSPATH' ) || exit;` on PHP files  
- No secrets in git; no `eval` / `extract` / unserializing user data  

### Performance

- Conditional `wp_enqueue_*` only; footer + `defer`/`async`  
- Versioned / hashed assets; self-host fonts (WOFF2, `font-display: swap`)  
- `wp_get_attachment_image()`; don’t lazy-load LCP  
- Bound queries; `no_found_rows` when unused; bulk-fetch; reset postdata  
- Object Cache API for expensive lookups; invalidate on save  

### Multi-server

- Stateless: no `session_start()`, no runtime theme disk writes  
- Shared uploads + shared Redis/Memcached  
- Correct HTTPS behind proxy (`X-Forwarded-Proto` in wp-config)  
- Cron from one worker (`DISABLE_WP_CRON` + system cron)  

### CSS / tokens

- Put shared colors, fonts, spacing, link-hover in globals first  
- Components consume tokens — do not hardcode brand hex / font family strings  
- Do **not** build Tailwind-style Atomic utility kits for one-off values  

---

## F. Definition of done / review checklist

- [ ] Namespaced / prefixed; WPCS  
- [ ] One responsibility per class/function; no duplication  
- [ ] Input sanitized; output escaped; nonces + caps  
- [ ] Assets conditional, deferred, versioned  
- [ ] Queries limited / cached; no N+1  
- [ ] Stateless; works with and without persistent object cache  
- [ ] Strings translated; markup accessible  
- [ ] Lint / analyse / tests pass  
- [ ] README explains build + how to add a template or section  

### First milestones for the agent

1. Scaffold tree + tooling  
2. Boot + Setup + Enqueue + Security + Performance services  
3. `theme.json` tokens + base templates/parts  
4. Header / footer / skip link  
5. One content template + one reusable component CSS pack  
6. Optional: section type registry + one sample section  

---

## G. How to use this file in Cursor

1. **New theme repo:** paste **Section A** into the first Agent message; fill the blanks.  
2. **Rule (optional):** copy Sections B–F into `.cursor/rules/wordpress-new-theme.mdc` with `alwaysApply: true`.  
3. **Sophia-G edits:** do **not** force this greenfield tree onto Sophia-G — use `wordpress-solid-architecture.mdc` for layout there.  
