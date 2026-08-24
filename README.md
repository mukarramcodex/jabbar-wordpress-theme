# Jabbar Electrician — WordPress Theme

A classic (non-block, non-FSE) WordPress theme converted directly from the
supplied static `index.html` — a single-page Arabic/RTL site for **جبار
سباك كهربائي** (electrical services). No Elementor, no page builder, no
WebView wrapper. Installable straight from a ZIP.

## ⚠️ Important note about the source file

Only **one HTML file** (`index.html`) was supplied. It is **not** a
multi-page site (there is no `about.html`, `services.html`,
`contact.html`, etc.) — it is a single scrolling "one-pager" that uses
anchor links (`#services`, `#why-us`, `#emergency`, `#process`,
`#contact`) to jump between sections on the same page.

Because of that, this theme was **not** built with one `page-xxx.php`
template per HTML file (there was only one file to begin with). Instead:

- The entire one-pager became **`front-page.php`**, assembled from nine
  reusable section files under `template-parts/sections/` (hero,
  trust-strip, services, why-us, audience, emergency, process, cta-band,
  contact) — so each section can still be edited, reordered, or reused
  independently, without one giant unmaintainable file.
- Generic `page.php`, `single.php`, `archive.php`, `search.php`, and
  `404.php` templates are included as a foundation **if you later add
  more real WordPress pages** (e.g. a proper "About" or "Blog" page) —
  see "Adding a new page template" below.

## HTML → WordPress mapping

| Original HTML source | WordPress file | Notes |
|---|---|---|
| `index.html` (entire file) | `front-page.php` | Set as homepage under Settings → Reading |
| `<head>` styles | `assets/css/style.css` | Enqueued via `wp_enqueue_style()`, not inlined |
| `<script>` at bottom of body | `assets/js/main.js` | Enqueued via `wp_enqueue_script()` |
| Topbar (emergency strip) | `template-parts/header/topbar.php` | |
| `<header class="site-header">` | `header.php` (calls the two parts below) | |
| Mobile nav drawer | `template-parts/header/mobile-nav.php` | |
| `<section class="hero" id="home">` | `template-parts/sections/hero.php` | |
| Trust strip (4 icons) | `template-parts/sections/trust-strip.php` | |
| `<section id="services">` | `template-parts/sections/services.php` | |
| `<section id="why-us">` | `template-parts/sections/why-us.php` | |
| Audience (homes vs shops) | `template-parts/sections/audience.php` | |
| `<section id="emergency">` | `template-parts/sections/emergency.php` | |
| `<section id="process">` | `template-parts/sections/process.php` | |
| CTA band | `template-parts/sections/cta-band.php` | |
| `<section id="contact">` + form | `template-parts/sections/contact.php` + `template-parts/components/service-form.php` | Form markup shared with the modal |
| `<footer class="site-footer">` | `template-parts/footer/site-footer.php` | |
| Floating call / back-to-top buttons | `template-parts/components/float-buttons.php` | |
| Request-service modal | `template-parts/components/request-modal.php` | Reuses `service-form.php` |

## Installation

1. Go to **WordPress Admin → Appearance → Themes → Add New → Upload Theme**.
2. Choose `jabbar-electrician.zip` and click **Install Now**, then **Activate**.
3. Go to **Settings → Reading** → set "Your homepage displays" to **A static page**.
   - Create a new Page (title doesn't matter, e.g. "Home") and select it as the homepage. WordPress will automatically use `front-page.php` for it, so the page's editor content is ignored — the design lives in the template.
4. Go to **Appearance → Menus**:
   - Create a menu, add **Custom Links** pointing to `#home`, `#services`, `#why-us`, `#emergency`, `#process`, `#contact` (since this is a one-page site, links are in-page anchors, not separate WP pages).
   - Assign it to the **Primary Menu (header)** location. Optionally also assign it (or a shorter version) to **Mobile Menu** and **Footer Quick Links**.
   - If you skip this step entirely, the theme automatically falls back to the original hard-coded anchor menu — nothing breaks.
5. Go to **Appearance → Customize → Business Info** to set your logo, phone number, business name, and hero/why-us photos (see below).
6. (Optional) Go to **Appearance → Customize → Site Identity** to upload a custom logo image — it replaces the inline SVG mark automatically.

## Customization guide

| What to change | Where |
|---|---|
| **Phone number, business name, tagline, service area** | Appearance → Customize → **Business Info** (no code editing needed) |
| **Hero photo / "Why choose us" photo** | Appearance → Customize → **Business Info** (image uploaders) |
| **Logo** | Appearance → Customize → **Site Identity → Logo**. Falls back to the original lightning-bolt SVG mark if none is set. |
| **Colors, fonts, spacing, radius, shadows** | `assets/css/style.css`, top of file, inside the `:root { ... }` block (CSS variables like `--color-primary`, `--color-accent`, `--font-display`, `--radius-md`, etc.) |
| **Header markup/structure** | `header.php`, `template-parts/header/topbar.php`, `template-parts/header/mobile-nav.php` |
| **Footer markup/structure** | `footer.php`, `template-parts/footer/site-footer.php` |
| **Homepage / section order** | `front-page.php` — reorder or comment out the `get_template_part()` calls |
| **A single section's content** (e.g. Services text) | The matching file in `template-parts/sections/` — most sections use a small PHP array at the top of the file so you can add/remove/edit cards without touching markup |
| **Request-service form fields** | `template-parts/components/service-form.php` (shared by the inline contact form and the popup modal) — also update the validators object in `assets/js/main.js` if you add fields |
| **JS behavior** (sticky header, mobile nav, modal, scroll reveal, form validation) | `assets/js/main.js` |

### Adding a new page template

To add a genuinely new WordPress page (e.g. a separate "Blog" or "Gallery"
page, distinct from the one-page homepage):

1. Duplicate `page.php` and rename it, e.g. `page-gallery.php`.
2. Add a template header at the top:
   ```php
   <?php
   /*
   Template Name: Gallery
   */
   ?>
   ```
3. Edit the markup inside as needed (you can `get_template_part()` any
   existing section file, or write new HTML/PHP directly).
4. In WordPress Admin, create a new Page and select **Gallery** as its
   **Template** in the Page Attributes panel (or the settings sidebar in
   the block editor).

## Known limitations / things that could not be automatically converted

- **The request-service form does not send email or save to a database.**
  The original HTML form was frontend-only (JS shows a "submitted"
  success message but performs no network request), and that behavior
  was preserved as-is. To make it functional, either:
  - Wire `assets/js/main.js`'s `setupForm()` submit handler to `fetch()`
    a WordPress REST endpoint / admin-ajax action you add in `inc/`, or
  - Replace the markup in `template-parts/components/service-form.php`
    with a shortcode from a form plugin (e.g. Contact Form 7, WPForms) —
    note this is the **only** place in these instructions where adding a
    plugin would be reasonable, and it's optional.
- **Hero and "Why choose us" photos are hot-linked from Unsplash** in the
  original file (no local images existed to move into `assets/images/`).
  They're now Customizer-editable, but for production use you should
  upload your own licensed photos via Appearance → Customize rather than
  relying on the placeholder Unsplash URLs.
- **This is a one-page site.** If your business grows into a true
  multi-page structure later, use the "Adding a new page template"
  steps above — the theme's CSS, header, and footer will already match.
- **RTL/Arabic is the default and only language** the original file
  provided; the theme is translation-ready (`load_theme_textdomain()`,
  all UI strings wrapped in `__()`/`_e()`) if you want to add an English
  `.po`/`.mo` translation later, but no `languages/` files are included
  yet since no second language was supplied.

## Final quality check performed

- All PHP files were checked for balanced `<?php`/braces/parentheses.
- No duplicated `<html>`, `<head>`, or `<body>` tags — `header.php` opens
  them once, `footer.php` closes them once.
- All CSS/JS is enqueued via `wp_enqueue_style()` / `wp_enqueue_script()`,
  none is inlined in templates.
- All dynamic output (phone numbers, business name, image URLs) is
  escaped with `esc_html()`, `esc_attr()`, or `esc_url()`.
- Navigation is fully WordPress-menu-manageable with safe fallbacks so
  the site never breaks before menus are configured.
