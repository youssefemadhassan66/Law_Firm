# Mohamed Mahmoud & Partners Website

## Project goal

Build a premium, secure WordPress website for **Mohamed Mahmoud & Partners - Lawyers & Legal Consultants**. The public site should feel comparable in quality to the approved references while remaining an original design and implementation.

## Local environment

- Local development tool: LocalWP (no Docker).
- Local URL: `http://law-firm-local.local/`
- WordPress admin: `http://law-firm-local.local/wp-admin/`
- WordPress root: `wordpress/app/public/`
- Parent theme: free GeneratePress at `wordpress/app/public/wp-content/themes/generatepress/`.
- Custom child theme location: `wordpress/app/public/wp-content/themes/mmp-law-child/`.
- Custom functionality plugin: `wordpress/app/public/wp-content/plugins/mmp-law-core/`
- Database: MariaDB 10.11.18, database name `local`.
- Never store WordPress, database, hosting, email, API, or analytics credentials in this file or in version control.

## Architecture decisions

- Build an original custom child theme on the free GeneratePress foundation; do not use a predesigned commercial law-firm theme.
- Use WordPress and Gutenberg for client-editable content.
- Build structured functionality in the `mmp-law-core` plugin, not in the theme.
- Planned structured content includes Practice Areas and Lawyers/Team Members.
- Use standard WordPress Posts for news, articles, and legal insights.
- Keep Twenty Twenty-Five installed only as a fallback theme.
- Do not install Elementor, Avada/Fusion Builder, Kava/Jet plugins, or another page-builder stack unless the user explicitly changes this decision.
- Prefer native WordPress APIs and a small number of actively maintained plugins.
- Keep PHP syntax compatible with PHP 8.1; prefer PHP 8.3 for production.
- Keep visual tokens and layout CSS in the child theme so changes are reviewable and portable. Use the Customizer only for operational values such as logo, site icon, and menu assignments.
- Use CSS logical properties from the first implementation so future RTL support remains practical.
- Never edit WordPress core files under `wp-admin/` or `wp-includes/`.

## Planned pages and capabilities

- Home
- About the firm
- Practice Areas archive and individual pages
- Lawyers/Team archive and individual profiles
- Blog/News archive and individual articles
- Contact page and protected contact form
- Responsive desktop, tablet, and mobile navigation
- Analytics integration
- SEO metadata, sitemap, performance, accessibility, and security configuration
- Potential Arabic/English support is not yet confirmed.

## Visual direction

- Premium Egyptian corporate law-firm identity.
- Editorial layouts, generous spacing, strong photography, restrained motion, and clear typography.
- Use the supplied identity variants appropriately: horizontal logo for the desktop header, icon for compact/mobile use and favicon, and stacked logo where a formal centered lockup is needed.
- Approximate colors sampled from the supplied logo:
  - Copper: `#C37B47`
  - Navy: `#293072`
  - Dark copper: `#9F6E3D`
  - Deep navy: `#1C2354`
  - Suggested warm white: `#F7F4EF`
- The supplied PDF is an Adobe Illustrator-generated three-page logo source. Prefer an optimized SVG export for production.

## Approved references

- https://www.shandpartners.com/
- https://matoukbassiouny.com/
- https://sharkawylaw.com/
- https://shahidlaw.com/

Use the references for quality, information architecture, spacing, content patterns, and mood. Do not copy their text, logos, photographs, distinctive layouts, code, or branding.

## Brand source files

The user supplied these source files outside the repository:

- `C:/Users/youss/Downloads/logo.pdf`
- `C:/Users/youss/Downloads/logo.png`
- `C:/Users/youss/Downloads/logo2.png`
- `C:/Users/youss/Downloads/logo3.png`

Before production work, copy approved optimized assets into the custom theme and keep their filenames descriptive. Do not modify the only source copy.

## Security requirements

- Use current supported WordPress, PHP, and MariaDB/MySQL versions.
- Sanitize input, validate data, escape output, use nonces, check capabilities, and use prepared database queries.
- Use least-privilege WordPress roles; the client should normally publish with an Editor account.
- Require HTTPS, strong unique passwords, two-factor authentication, rate limiting, spam protection, reliable backups, and tested restoration in production.
- Keep plugins minimal and updated. Never use pirated or nulled themes/plugins.
- Do not collect detailed or sensitive legal-case information through the general contact form.
- Never change website DNS without preserving and verifying email MX, SPF, DKIM, and DMARC records.

## Outstanding client inputs

- Final page list and practice areas
- Final copy, lawyer biographies, photographs, contact information, and office details
- English only or bilingual English/Arabic
- Desired contact, appointment, WhatsApp, newsletter, map, and document-download features
- Exact Name.com hosting plan, PHP/database versions, SSL, backups, staging, cPanel access, and email/DNS configuration
- Privacy policy, legal disclaimer, analytics/consent requirements, and maintenance agreement

## Verification expectations

- Test locally after meaningful changes and reload the LocalWP site before verification.
- Verify public templates and WordPress admin editing workflows.
- Test responsive layouts, keyboard navigation, forms, error states, image handling, links, accessibility, performance, and browser console/PHP logs.
- Perform a final staging test on the actual Name.com-compatible PHP and MySQL/MariaDB environment before launch.
