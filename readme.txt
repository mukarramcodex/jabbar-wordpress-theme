=== Jabbar Saback Kahrabai ===

A production-ready, RTL-first WordPress theme built specifically for
جبار سباك كهربائي — an electrical & plumbing home-services business in
Saudi Arabia.

== Requirements ==

* WordPress 6.0+
* PHP 7.4+
* Recommended: an SEO plugin (Yoast SEO, Rank Math, AIOSEO, or SEOPress) —
  the theme's own lightweight meta/schema output automatically stands down
  if one of these is active, so there is no conflict either way.

== Installation ==

1. Zip the theme folder if it isn't already, then go to
   Appearance → Themes → Add New → Upload Theme in wp-admin, and upload it.
2. Activate the theme. On first activation the 6 core service categories
   (الكهرباء، السباكة، كشف التسربات، صيانة المنازل، الطوارئ، تركيب وإصلاح)
   are automatically created under Services → Categories.
3. Go to Appearance → Customize → "إعدادات القالب - جبار سباك كهربائي" and fill in:
   - معلومات النشاط التجاري: phone, WhatsApp number, email, address, hours
   - الألوان / الخطوط: only if you want to deviate from the brand defaults
   - الهيدر / الفوتر: toggle the top bar, sticky header, mobile action bar
   - الرئيسية: hero heading/subheading/image, section on/off toggles
4. Under Appearance → Menus, create and assign menus to "القائمة الرئيسية",
   "قائمة الجوال", and "قائمة الفوتر". If you skip this, the header falls
   back to an auto-generated menu built from your service categories, so
   the site is never broken.
5. Add content:
   - Services (dashboard menu "الخدمات"): one post per individual service,
     assign it to a service category, fill in the "تفاصيل الخدمة" box
     (short description, color group, emergency flag).
   - Testimonials ("آراء العملاء"): only real customer reviews. The
     homepage testimonials/reviews section stays hidden until at least one exists.
   - FAQs ("الأسئلة الشائعة"): question = title, answer = content editor.
     Powers both the homepage FAQ/questions preview and the dedicated FAQ
     page template, plus FAQPage schema.
   - Our Work ("أعمالنا"): add a featured image (and optional caption) per
     entry. The homepage gallery section stays hidden until at least one
     project has a featured image set.
6. Homepage sections, in order: Hero, About (من نحن), Services (تصنيفات
   الخدمات), Features (مميزاتنا), How We Work (كيف نعمل — 4 editable steps),
   Our Work Gallery, Emergency banner, Reviews (آراء العملاء), Questions
   (الأسئلة الشائعة), Book Now (احجز الآن — booking form with service +
   preferred date), and a closing CTA. Every one of these can be
   individually shown/hidden from Appearance → Customize → الرئيسية -
   إظهار/إخفاء الأقسام, and the About/Process/Booking text is editable in
   their own Customizer sections.
7. Create the following Pages and assign their templates from the Page
   Attributes box:
   - "اتصل بنا" → Template: "صفحة اتصل بنا"
   - "الأسئلة الشائعة" → Template: "صفحة الأسئلة الشائعة"
   - "من نحن", "سياسة الخصوصية", "الشروط والأحكام" → Default template
8. Set Settings → Reading → homepage to a static page is NOT required —
   front-page.php is used automatically as the homepage template.
9. Upload a logo under Appearance → Customize → الهوية.

== Notes on this build ==

* No city/region has been hardcoded anywhere (titles, schema, URLs) per
  the project brief, since the exact Saudi service area wasn't provided.
  Once known, add it to: the LocalBusiness schema (inc/schema.php), page
  titles, and service category descriptions for local SEO.
* No fake reviews, statistics, or claims are included. The testimonials
  and FAQ sections render only real, admin-entered content.
* A dedicated SEO plugin remains fully supported and takes priority over
  the theme's built-in (and intentionally minimal) meta/schema output.

== Credits ==

* Font: Cairo (Google Fonts, SIL Open Font License)
* All icons are original inline SVGs shipped with the theme
  (assets/images/icons/), no external icon library dependency.

== Changelog ==

= 1.1.0 =
* Added About, How We Work (process steps), Our Work Gallery, and Book Now
  homepage sections, all Customizer-editable and independently toggleable.
* Added "project" CPT to power the gallery.
* Opened up homepage vertical spacing and hero height so the layout reads
  as a full, substantial homepage rather than a compressed single-screen view.

= 1.0.0 =
* Initial release.
