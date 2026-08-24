=== Jabber WordPress Theme ===

A one-page, RTL-first WordPress theme for جبار سباك كهربائي, built directly
from the client-supplied home page design. The homepage layout is fixed on
purpose (per the client's request) — everything else is editable from the
WordPress Customizer.

== Requirements ==

* WordPress 6.0+
* PHP 7.4+
* Recommended: an SEO plugin (Yoast SEO, Rank Math, AIOSEO, or SEOPress) —
  the theme's own lightweight meta/schema output stands down automatically
  if one of these is active.

== Installation ==

1. Zip the "Jabber-wordpress-theme" folder if it isn't already, then go to
   Appearance → Themes → Add New → Upload Theme in wp-admin, and upload it.
2. Activate the theme. On first activation, the 8 services from the
   original design are automatically added under Services in the dashboard
   menu, so the homepage isn't empty.
3. Go to Appearance → Customize → "إعدادات القالب - جبار سباك كهربائي" and
   review every section listed below — all default text mirrors the
   original design, so you only need to change what's different for your
   business:
   - معلومات النشاط التجاري: business name, phone (for calls), phone as
     displayed, WhatsApp number, email, service area, hours
   - الألوان / الخطوط: only if you want a different palette than the
     supplied cream/navy/gold design
   - الشريط العلوي والهيدر: emergency top bar text and visibility
   - الرئيسية - [Hero / شريط أبرز المزايا / قسم الخدمات / لماذا نحن /
     من نخدم / قسم الطوارئ / آلية العمل / شريط CTA / قسم التواصل]: every
     heading, paragraph, and list item shown on the homepage
   - الأزرار العائمة: toggle the floating WhatsApp/Call buttons and edit
     the default WhatsApp message
4. Add/edit services under the "الخدمات" dashboard menu — each service is a
   card in the homepage Services grid, with a title, short description
   (Excerpt field), and an icon chosen from a dropdown. Drag to reorder in
   the post list, or set the "Order" field under Page Attributes.
5. Assign a menu under Appearance → Menus to the "القائمة الرئيسية" location
   using the in-page anchors already on the homepage (#home, #services,
   #why-us, #emergency, #process, #contact) if you want to customize the nav
   links/order; otherwise the header falls back to the original anchor menu
   automatically, so the site is never broken.
6. Upload a logo under Appearance → Customize → الهوية.

== WhatsApp-first inquiries ==

Both forms on the site — the main "اطلب خدمة كهربائية" form in the Contact
section and the popup request-service modal (opened from the hero and CTA
band buttons) — do NOT send email or store submissions anywhere. On submit,
after passing the same validation as the original design, the browser opens
WhatsApp (web or app) with a prefilled message built from the name, phone,
selected service, and details the visitor typed in. Nothing is stored on
the server. Set your WhatsApp number once under معلومات النشاط التجاري and
every form/button on the site uses it automatically:
* The floating WhatsApp button (bottom-left, always visible)
* The "واتساب" quick-contact link in the Contact section
* The main request form
* The modal request form

== Notes on this build ==

* The homepage layout/markup intentionally matches the supplied design
  exactly — sections were made Customizer-editable without restructuring
  or reflowing anything.
* No fake reviews or invented statistics are included anywhere.
* A dedicated SEO plugin remains fully supported and takes priority over
  the theme's built-in (and intentionally minimal) meta/schema output.

== Credits ==

* Fonts: Almarai and Tajawal (Google Fonts, SIL Open Font License)
* All icons are original inline SVGs (inc/icons.php), ported directly from
  the supplied design, no external icon library dependency.

== Changelog ==

= 1.0.0 =
* Initial release, rebuilt from the client-supplied one-page HTML design.
