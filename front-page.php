<?php
/**
 * Front page — the converted index.html.
 *
 * The original site is a single scrolling page with anchor navigation
 * (#home, #services, #why-us, #emergency, #process, #contact), so this
 * template simply pulls in each section as its own template-part.
 * Set this as your homepage under Settings → Reading → "A static page".
 *
 * @package Jabbar_Electrician
 */

get_header();

get_template_part( 'template-parts/sections/hero' );
get_template_part( 'template-parts/sections/trust-strip' );
get_template_part( 'template-parts/sections/services' );
get_template_part( 'template-parts/sections/why-us' );
get_template_part( 'template-parts/sections/audience' );
get_template_part( 'template-parts/sections/emergency' );
get_template_part( 'template-parts/sections/process' );
get_template_part( 'template-parts/sections/cta-band' );
get_template_part( 'template-parts/sections/contact' );

get_footer();
