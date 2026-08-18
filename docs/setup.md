# Dodz Law — WordPress setup

## 1. LocalWP site

Create site in LocalWP:

| Setting | Value |
|---|---|
| Site name | `dodz-law` |
| Environment | **Custom** (not Preferred) |
| PHP | 8.2 or 8.3 |
| Web server | nginx |
| Database | MySQL 8.0 |

Use Custom so the local PHP version matches whatever name.com gives you. Ask them first, then match it. Building on PHP 8.3 and deploying to 7.4 breaks things.

Admin user during install: **never `admin`**. Use something like `dodz_ops`. Save the password in a password manager.

## 2. Link the theme

The theme is version-controlled in this repo at `theme/dodz`. Symlink it into the Local site instead of copying, so edits here appear live.

Run in an **Administrator** PowerShell:

```bash
cmd //c mklink //D "C:\Users\youss\Local Sites\dodz-law\app\public\wp-content\themes\dodz" "F:\Study_OLD\Web-Development-projects\44-Dodz-lawyring-project\theme\dodz"
```

Adjust the Local Sites path if yours differs — check it in LocalWP under the site's "Go to site folder".

Then copy the must-use plugin (mu-plugins does not support symlink reliably on Windows):

```bash
mkdir -p "/c/Users/youss/Local Sites/dodz-law/app/public/wp-content/mu-plugins" && cp "F:/Study_OLD/Web-Development-projects/44-Dodz-lawyring-project/mu-plugins/dodz-hardening.php" "/c/Users/youss/Local Sites/dodz-law/app/public/wp-content/mu-plugins/"
```

Activate the theme: **Appearance → Themes → Dodz Law**.

## 3. wp-config.php additions

Open `app/public/wp-config.php` in the Local site. Add above the `/* That's all, stop editing! */` line:

```php
/* ---- Dodz hardening ---- */

// Block the built-in theme/plugin file editor. If an admin account is ever
// compromised, this is what stops the attacker from writing PHP through the
// dashboard and turning a stolen password into a permanent web shell.
define( 'DISALLOW_FILE_EDIT', true );

// Block plugin/theme installation and updates from the dashboard.
// Enable this only in PRODUCTION, after the plugin set is final —
// it makes updates a deploy step instead of a click.
// define( 'DISALLOW_FILE_MODS', true );

// Force SSL for all logins and admin sessions. Production only.
// define( 'FORCE_SSL_ADMIN', true );

// Automatic background updates for minor/security releases.
define( 'WP_AUTO_UPDATE_CORE', 'minor' );

// Keep the post revision table from growing without limit.
define( 'WP_POST_REVISIONS', 10 );
define( 'EMPTY_TRASH_DAYS', 14 );

// Local development only — set both to false in production.
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
```

**Salts:** LocalWP generates them. On production, generate fresh ones at
`https://api.wordpress.org/secret-key/1.1/salt/` and paste over the defaults.
Never reuse local salts in production.

## 4. Plugins

Keep the list short. Every plugin is attack surface and a maintenance obligation.

| Purpose | Plugin | Notes |
|---|---|---|
| SEO | **Rank Math** (free) | Titles, meta, sitemap, canonicals, OG tags. Redirect manager included. Yoast free is fine too — pick one, never both. |
| Visitor stats | **Independent Analytics** (free) | Cookieless, shows visitor counts inside the dashboard — exactly what the client asked for. No Google account, no consent banner needed. |
| Security | **Wordfence** free *or* **Solid Security** free | Firewall + login rate limiting + file-change scan. Pick one. |
| Forms | **Fluent Forms** free | Contact form. Lighter than WPForms/CF7. |
| Backups | **UpdraftPlus** free | Scheduled to Google Drive. Set this up before launch, not after. |
| Caching | host-level first | Only add WP Super Cache / LiteSpeed Cache if name.com has no built-in cache. |
| Images | **EWWW** or **ShortPixel** | Auto-convert uploads to WebP. Optional if you compress manually. |

**Do not install:** any page builder (Elementor, Divi, WPBakery), any "all-in-one" bundle, any nulled/pirated plugin, any plugin last updated over 12 months ago.

## 5. Settings to change immediately after install

- **Settings → Permalinks → Post name** (`/%postname%/`). Do this first — changing it later breaks every indexed URL.
- **Settings → Discussion** → uncheck "Allow people to submit comments". A law firm blog does not need a comment spam surface. If comments are wanted later, require approval and add Akismet.
- **Settings → General** → set Site Title and Tagline properly; they feed the schema and page titles.
- **Settings → Reading** → create two pages first (`Home`, `Blog`), then set Homepage = Home, Posts page = Blog.
- **Users** → confirm only one Administrator exists. Give the client an **Editor** account, not Administrator. Editors can write, publish, and upload photos but cannot install plugins or break the site.

## 6. Content structure

Pages: `Home`, `About`, `Services`, `Contact`, `Blog`, `Privacy Policy`.

Post categories (keep few): e.g. `Corporate`, `Family Law`, `Litigation`, `News`.
Tags: only if the client will actually use them consistently. Otherwise skip — empty tag archives are thin-content SEO liability.

## 7. Before going live

- [ ] Set `WP_DEBUG` to `false`
- [ ] Regenerate salts
- [ ] `FORCE_SSL_ADMIN` on, AutoSSL confirmed working
- [ ] Search Console + sitemap submitted
- [ ] `noindex` removed (Settings → Reading → "Discourage search engines" unchecked)
- [ ] UpdraftPlus scheduled and one restore tested
- [ ] Client account is Editor, has 2FA
- [ ] name.com account has 2FA and domain lock enabled
- [ ] MX records verified unchanged — client email still delivering
