# MMP Law Child

Child theme of **GeneratePress** for Mohamed Mahmoud & Partners — Lawyers & Legal Consultants.

## Architecture

```
GeneratePress (free parent, never edited)
  └── mmp-law-child      ← presentation: tokens, CSS, templates
mmp-law-core (plugin)    ← content: mmp_lawyer, mmp_practice, fields, settings
```

Post types live in the plugin, not the theme. Registering them in a theme means the content vanishes from the dashboard the moment anyone switches themes.

## File map

| File | Owns |
|---|---|
| `style.css` | theme header only — `Template: generatepress`. No rules. |
| `functions.php` | stylesheet manifest and enqueue, editor styles, textdomain |
| `theme.json` | block editor palette, font sizes, spacing presets |
| `assets/css/tokens.css` | all design tokens |
| `assets/css/base.css` | element defaults, GeneratePress variable bridge |
| `assets/css/layout.css` | header, containers, content regions |
| `assets/css/components.css` | branding, navigation, mobile menu |
| `assets/css/editor.css` | block editor only |

Add rules to the matching file, or create a new one and add it to `mmp_child_style_manifest()` with the right dependency.

## Stylesheet order

GeneratePress enqueues `style.css` itself as handle `generate-child`, depending on `generate-style`. Our files chain from `generate-child`:

```
generate-style → generate-child → mmp-tokens → mmp-base → mmp-layout → mmp-components
```

This means our CSS prints after GeneratePress's stylesheet *and* after the inline dynamic CSS attached to `generate-style`, so we win on cascade order without specificity hacks. Enqueued at priority 20 so `generate-child` is registered before we depend on it.

`add_editor_style()` loads `tokens.css` **and** `editor.css` — the editor styles reference the same custom properties, so without the tokens every `var()` would be unresolved in the editor.

## Rules

| Rule | Reason |
|---|---|
| Never edit the GeneratePress parent | updates would overwrite the work |
| No Customizer values for the design system | they live in `wp_options`; cannot be diffed, reviewed, or deployed without a DB migration |
| Logical properties only (`inline`/`block`) | a future Arabic/RTL build needs no CSS rewrite |
| PHP 8.1 syntax floor | production target is 8.1 minimum, 8.3 preferred |
| Prefix everything `mmp_` / `MMP_` | avoids collisions |

The Customizer may still be used for *operational* settings the client owns — logo, favicon, menu assignment. Those are stored in the database and will not migrate to production automatically.

## Colour and contrast

Tokens declare a hex value then immediately redeclare in `oklch`. That is deliberate progressive enhancement: browsers without oklch support keep the hex.

Measured contrast (WCAG 2.1):

| Pair | Ratio | Verdict |
|---|---|---|
| `--mmp-color-copper` on white | 3.36:1 | **large text / UI only — fails AA for body** |
| `--mmp-color-copper-ink` on white | 7.81:1 | AAA |
| `--mmp-color-copper-ink` on ivory | 7.12:1 | AAA |
| `--mmp-color-navy` on white | 11.94:1 | AAA |

**The constraint that matters:** brand copper is an accent. Anything copper rendered at body text size must use `--mmp-color-copper-ink`.

## Typography status

`--mmp-font-display` and `--mmp-font-body` currently hold system fallbacks (serif and sans). No font files ship yet. The approved homepage mockup uses a high-contrast display serif, so the Phase 2 specimen comparison may be superseded — confirm before downloading anything.

Fonts must be **self-hosted**, not loaded from Google's CDN: serving them from Google transmits visitor IPs to a third party, which a German court has held unlawful under GDPR without consent. This client's audience is largely European and Gulf corporate.

## Phase status

- **Phase 1 — complete.** Tokens, base, layout, components, editor styles wired and verified rendering. `mmp-law-core` registers `mmp_lawyer` and `mmp_practice`.
- Next: homepage template, pending logo SVG, hero image licence, and font lock.
