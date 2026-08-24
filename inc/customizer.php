<?php
/**
 * Theme Settings, built on the native WordPress Customizer so business owners
 * get live preview, no new UI to learn, and zero code required.
 *
 * Sections map directly to the Dashboard Architecture:
 * Site Identity, Colors, Typography, Business Info, Header, Footer, Homepage.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function jabbar_customize_register( $wp_customize ) {

	/* ---------------------------------------------------------------------
	 * Master panel
	 * ------------------------------------------------------------------ */
	$wp_customize->add_panel(
		'jabbar_theme_options',
		array(
			'title'       => __( 'إعدادات القالب - جبار سباك كهربائي', 'jabbar-theme' ),
			'description' => __( 'كل ما يخص تصميم ومحتوى الموقع الأساسي يمكن التحكم به من هنا دون الحاجة لأي كود.', 'jabbar-theme' ),
			'priority'    => 1,
		)
	);

	/* ---------------------------------------------------------------------
	 * Section: Business Information
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'jabbar_business_info',
		array(
			'title' => __( 'معلومات النشاط التجاري', 'jabbar-theme' ),
			'panel' => 'jabbar_theme_options',
		)
	);

	$business_fields = array(
		'jabbar_business_name' => array( __( 'اسم النشاط التجاري', 'jabbar-theme' ), 'text', 'جبار سباك كهربائي' ),
		'jabbar_phone'          => array( __( 'رقم الهاتف (يظهر ويُنقر عليه)', 'jabbar-theme' ), 'text', '+966 56 171 6501' ),
		'jabbar_whatsapp'       => array( __( 'رقم واتساب (أرقام فقط، مع رمز الدولة)', 'jabbar-theme' ), 'text', '966561716501' ),
		'jabbar_email'          => array( __( 'البريد الإلكتروني', 'jabbar-theme' ), 'email', '' ),
		'jabbar_address'        => array( __( 'العنوان (اختياري)', 'jabbar-theme' ), 'text', '' ),
		'jabbar_maps_url'       => array( __( 'رابط خرائط جوجل', 'jabbar-theme' ), 'url', '' ),
		'jabbar_hours'          => array( __( 'ساعات العمل', 'jabbar-theme' ), 'text', __( 'متاح على مدار الساعة للطوارئ', 'jabbar-theme' ) ),
	);

	foreach ( $business_fields as $id => $field ) {
		list( $label, $type, $default ) = $field;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'sanitize_callback' => 'url' === $type ? 'esc_url_raw' : ( 'email' === $type ? 'sanitize_email' : 'sanitize_text_field' ),
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $label,
				'section' => 'jabbar_business_info',
				'type'    => $type,
			)
		);
	}

	// Social links (repeatable-lite: fixed common set, simplest reliable UX for a business owner).
	foreach ( array(
		'jabbar_social_twitter'   => __( 'رابط X (تويتر)', 'jabbar-theme' ),
		'jabbar_social_instagram' => __( 'رابط انستغرام', 'jabbar-theme' ),
		'jabbar_social_snapchat'  => __( 'رابط سناب شات', 'jabbar-theme' ),
		'jabbar_social_tiktok'    => __( 'رابط تيك توك', 'jabbar-theme' ),
	) as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'jabbar_business_info', 'type' => 'url' ) );
	}

	/* ---------------------------------------------------------------------
	 * Section: Colors
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'jabbar_colors',
		array(
			'title' => __( 'الألوان', 'jabbar-theme' ),
			'panel' => 'jabbar_theme_options',
		)
	);

	$color_fields = array(
		'jabbar_color_primary'   => array( __( 'اللون الأساسي (كمّي/احترافي)', 'jabbar-theme' ), '#0B2D4D' ),
		'jabbar_color_secondary' => array( __( 'اللون الثانوي', 'jabbar-theme' ), '#1261A0' ),
		'jabbar_color_accent'    => array( __( 'لون التمييز (أصفر الأمان)', 'jabbar-theme' ), '#F5B400' ),
		'jabbar_color_electric'  => array( __( 'لون قسم الكهرباء', 'jabbar-theme' ), '#F5B400' ),
		'jabbar_color_plumbing'  => array( __( 'لون قسم السباكة', 'jabbar-theme' ), '#2FB6C4' ),
		'jabbar_color_emergency' => array( __( 'لون الطوارئ', 'jabbar-theme' ), '#D6293E' ),
		'jabbar_color_bg'        => array( __( 'خلفية أساسية', 'jabbar-theme' ), '#FFFFFF' ),
		'jabbar_color_bg_soft'   => array( __( 'خلفية قسم فاتحة', 'jabbar-theme' ), '#F5F8FA' ),
		'jabbar_color_bg_dark'   => array( __( 'خلفية قسم داكنة', 'jabbar-theme' ), '#071D2F' ),
		'jabbar_color_border'    => array( __( 'لون الحدود', 'jabbar-theme' ), '#E5EAF0' ),
	);

	foreach ( $color_fields as $id => $field ) {
		list( $label, $default ) = $field;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color' ) );
		$wp_customize->add_control(
			new WP_Customize_Color_Control( $wp_customize, $id, array( 'label' => $label, 'section' => 'jabbar_colors' ) )
		);
	}

	/* ---------------------------------------------------------------------
	 * Section: Typography & Layout
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'jabbar_typography',
		array(
			'title' => __( 'الخطوط والتخطيط', 'jabbar-theme' ),
			'panel' => 'jabbar_theme_options',
		)
	);

	$wp_customize->add_setting( 'jabbar_font_heading', array( 'default' => "'Cairo', system-ui, sans-serif", 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'jabbar_font_heading',
		array(
			'label'   => __( 'خط العناوين', 'jabbar-theme' ),
			'section' => 'jabbar_typography',
			'type'    => 'select',
			'choices' => array(
				"'Cairo', system-ui, sans-serif"    => 'Cairo',
				"'Tajawal', system-ui, sans-serif"  => 'Tajawal',
			),
		)
	);

	$wp_customize->add_setting( 'jabbar_font_body', array( 'default' => "'Cairo', system-ui, sans-serif", 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control(
		'jabbar_font_body',
		array(
			'label'   => __( 'خط النصوص', 'jabbar-theme' ),
			'section' => 'jabbar_typography',
			'type'    => 'select',
			'choices' => array(
				"'Cairo', system-ui, sans-serif"   => 'Cairo',
				"'Tajawal', system-ui, sans-serif" => 'Tajawal',
			),
		)
	);

	$wp_customize->add_setting( 'jabbar_radius', array( 'default' => 12, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'jabbar_radius',
		array(
			'label'       => __( 'استدارة الحواف (px)', 'jabbar-theme' ),
			'section'     => 'jabbar_typography',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 0, 'max' => 32, 'step' => 1 ),
		)
	);

	$wp_customize->add_setting( 'jabbar_container_width', array( 'default' => 1240, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'jabbar_container_width',
		array(
			'label'       => __( 'أقصى عرض للمحتوى (px)', 'jabbar-theme' ),
			'section'     => 'jabbar_typography',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 960, 'max' => 1600, 'step' => 10 ),
		)
	);

	$wp_customize->add_setting( 'jabbar_reduce_motion', array( 'default' => false, 'sanitize_callback' => 'jabbar_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'jabbar_reduce_motion',
		array(
			'label'       => __( 'تقليل الحركة والانتقالات (لتحسين إمكانية الوصول)', 'jabbar-theme' ),
			'section'     => 'jabbar_typography',
			'type'        => 'checkbox',
		)
	);

	/* ---------------------------------------------------------------------
	 * Section: Header
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_header', array( 'title' => __( 'الهيدر', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$wp_customize->add_setting( 'jabbar_header_topbar', array( 'default' => true, 'sanitize_callback' => 'jabbar_sanitize_checkbox' ) );
	$wp_customize->add_control( 'jabbar_header_topbar', array( 'label' => __( 'إظهار الشريط العلوي (الهاتف/واتساب/ساعات العمل)', 'jabbar-theme' ), 'section' => 'jabbar_header', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'jabbar_header_sticky', array( 'default' => true, 'sanitize_callback' => 'jabbar_sanitize_checkbox' ) );
	$wp_customize->add_control( 'jabbar_header_sticky', array( 'label' => __( 'هيدر ثابت أثناء التمرير', 'jabbar-theme' ), 'section' => 'jabbar_header', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'jabbar_header_cta_text', array( 'default' => __( 'اتصل الآن', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_header_cta_text', array( 'label' => __( 'نص زر الاتصال في الهيدر', 'jabbar-theme' ), 'section' => 'jabbar_header', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jabbar_mobile_bar', array( 'default' => true, 'sanitize_callback' => 'jabbar_sanitize_checkbox' ) );
	$wp_customize->add_control( 'jabbar_mobile_bar', array( 'label' => __( 'إظهار شريط الاتصال/واتساب الثابت في الجوال', 'jabbar-theme' ), 'section' => 'jabbar_header', 'type' => 'checkbox' ) );

	/* ---------------------------------------------------------------------
	 * Section: Footer
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_footer', array( 'title' => __( 'الفوتر', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$wp_customize->add_setting( 'jabbar_footer_about', array( 'default' => __( 'جبار سباك كهربائي — خدمات الكهرباء والسباكة في مكان واحد، بسرعة واحترافية.', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'jabbar_footer_about', array( 'label' => __( 'نبذة الفوتر', 'jabbar-theme' ), 'section' => 'jabbar_footer', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'jabbar_footer_copyright', array( 'default' => __( '© جميع الحقوق محفوظة', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_footer_copyright', array( 'label' => __( 'نص حقوق النشر', 'jabbar-theme' ), 'section' => 'jabbar_footer', 'type' => 'text' ) );

	/* ---------------------------------------------------------------------
	 * Section: Homepage - Hero
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_home_hero', array( 'title' => __( 'الرئيسية - القسم الرئيسي (Hero)', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$hero_fields = array(
		'jabbar_hero_heading'    => array( __( 'العنوان الرئيسي', 'jabbar-theme' ), 'text', __( 'خدمات الكهرباء والسباكة باحترافية وسرعة', 'jabbar-theme' ) ),
		'jabbar_hero_subheading' => array( __( 'النص الفرعي', 'jabbar-theme' ), 'textarea', __( 'حلول متكاملة للتمديدات والإصلاحات والصيانة والطوارئ للمنازل والفلل والمحلات والمنشآت.', 'jabbar-theme' ) ),
		'jabbar_hero_cta_primary'   => array( __( 'نص الزر الأساسي', 'jabbar-theme' ), 'text', __( 'اتصل الآن', 'jabbar-theme' ) ),
		'jabbar_hero_cta_secondary' => array( __( 'نص الزر الثانوي', 'jabbar-theme' ), 'text', __( 'تواصل عبر واتساب', 'jabbar-theme' ) ),
	);
	foreach ( $hero_fields as $id => $field ) {
		list( $label, $type, $default ) = $field;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'jabbar_home_hero', 'type' => $type ) );
	}

	$wp_customize->add_setting( 'jabbar_hero_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'jabbar_hero_image',
			array( 'label' => __( 'صورة الهيرو', 'jabbar-theme' ), 'section' => 'jabbar_home_hero', 'mime_type' => 'image' )
		)
	);

	/* ---------------------------------------------------------------------
	 * Homepage: section on/off toggles
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_home_sections', array( 'title' => __( 'الرئيسية - إظهار/إخفاء الأقسام', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$toggle_sections = array(
		'jabbar_show_about'        => __( 'قسم من نحن', 'jabbar-theme' ),
		'jabbar_show_usps'         => __( 'قسم مميزات الخدمة', 'jabbar-theme' ),
		'jabbar_show_categories'   => __( 'قسم تصنيفات الخدمات', 'jabbar-theme' ),
		'jabbar_show_process'      => __( 'قسم آلية العمل', 'jabbar-theme' ),
		'jabbar_show_gallery'      => __( 'قسم معرض أعمالنا', 'jabbar-theme' ),
		'jabbar_show_emergency'    => __( 'بانر الطوارئ', 'jabbar-theme' ),
		'jabbar_show_testimonials' => __( 'قسم آراء العملاء', 'jabbar-theme' ),
		'jabbar_show_faq'          => __( 'قسم الأسئلة الشائعة', 'jabbar-theme' ),
		'jabbar_show_booking'      => __( 'قسم احجز الآن', 'jabbar-theme' ),
		'jabbar_show_cta'          => __( 'قسم الدعوة النهائية لاتخاذ إجراء', 'jabbar-theme' ),
	);
	foreach ( $toggle_sections as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => true, 'sanitize_callback' => 'jabbar_sanitize_checkbox' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'jabbar_home_sections', 'type' => 'checkbox' ) );
	}

	/* ---------------------------------------------------------------------
	 * Homepage: About section content
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_home_about', array( 'title' => __( 'الرئيسية - من نحن', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$about_fields = array(
		'jabbar_about_heading' => array( __( 'العنوان', 'jabbar-theme' ), 'text', __( 'من نحن', 'jabbar-theme' ) ),
		'jabbar_about_text'    => array(
			__( 'النص', 'jabbar-theme' ),
			'textarea',
			__( 'جبار سباك كهربائي فريق متخصص في أعمال الكهرباء والسباكة، نقدّم خدمات التمديدات والإصلاحات والصيانة والطوارئ لعملائنا من أصحاب المنازل والفلل والمحلات والمنشآت التجارية، مع التزام كامل بالجودة والسرعة في الاستجابة.', 'jabbar-theme' ),
		),
	);
	foreach ( $about_fields as $id => $field ) {
		list( $label, $type, $default ) = $field;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'jabbar_home_about', 'type' => $type ) );
	}

	$wp_customize->add_setting( 'jabbar_about_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'jabbar_about_image',
			array( 'label' => __( 'صورة قسم من نحن', 'jabbar-theme' ), 'section' => 'jabbar_home_about', 'mime_type' => 'image' )
		)
	);

	/* ---------------------------------------------------------------------
	 * Homepage: "How We Work" process steps (fixed 4 steps, fully editable)
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_home_process', array( 'title' => __( 'الرئيسية - آلية العمل', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$wp_customize->add_setting( 'jabbar_process_heading', array( 'default' => __( 'كيف نعمل', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_process_heading', array( 'label' => __( 'عنوان القسم', 'jabbar-theme' ), 'section' => 'jabbar_home_process', 'type' => 'text' ) );

	$default_steps = array(
		1 => array( __( 'اتصل بنا', 'jabbar-theme' ), __( 'اتصل أو راسلنا عبر واتساب واشرح المشكلة بسرعة.', 'jabbar-theme' ) ),
		2 => array( __( 'تشخيص المشكلة', 'jabbar-theme' ), __( 'فريقنا يقيّم الحالة ويحدد الحل والتكلفة المناسبة.', 'jabbar-theme' ) ),
		3 => array( __( 'التنفيذ', 'jabbar-theme' ), __( 'ننجز العمل باحترافية وبأدوات مناسبة لنوع الخدمة.', 'jabbar-theme' ) ),
		4 => array( __( 'الفحص والتسليم', 'jabbar-theme' ), __( 'نتأكد من سلامة العمل قبل التسليم النهائي.', 'jabbar-theme' ) ),
	);

	foreach ( $default_steps as $i => $step ) {
		list( $title_default, $text_default ) = $step;

		$wp_customize->add_setting( "jabbar_process_step{$i}_title", array( 'default' => $title_default, 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control(
			"jabbar_process_step{$i}_title",
			array(
				/* translators: %d: step number */
				'label'   => sprintf( __( 'عنوان الخطوة %d', 'jabbar-theme' ), $i ),
				'section' => 'jabbar_home_process',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting( "jabbar_process_step{$i}_text", array( 'default' => $text_default, 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control(
			"jabbar_process_step{$i}_text",
			array(
				/* translators: %d: step number */
				'label'   => sprintf( __( 'وصف الخطوة %d', 'jabbar-theme' ), $i ),
				'section' => 'jabbar_home_process',
				'type'    => 'textarea',
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Homepage: Book Now section
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_home_booking', array( 'title' => __( 'الرئيسية - احجز الآن', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$wp_customize->add_setting( 'jabbar_booking_heading', array( 'default' => __( 'احجز موعدك الآن', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_booking_heading', array( 'label' => __( 'العنوان', 'jabbar-theme' ), 'section' => 'jabbar_home_booking', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jabbar_booking_text', array( 'default' => __( 'عبّئ النموذج وسيتواصل معك فريقنا لتأكيد الموعد المناسب.', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_booking_text', array( 'label' => __( 'النص التعريفي', 'jabbar-theme' ), 'section' => 'jabbar_home_booking', 'type' => 'text' ) );

	/* ---------------------------------------------------------------------
	 * Homepage: Emergency banner content
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_home_emergency', array( 'title' => __( 'الرئيسية - بانر الطوارئ', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$wp_customize->add_setting( 'jabbar_emergency_heading', array( 'default' => __( 'خدمة طوارئ كهرباء وسباكة على مدار الساعة', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_emergency_heading', array( 'label' => __( 'عنوان الطوارئ', 'jabbar-theme' ), 'section' => 'jabbar_home_emergency', 'type' => 'text' ) );

	$wp_customize->add_setting( 'jabbar_emergency_text', array( 'default' => __( 'عطل كهربائي مفاجئ أو تسرب مياه؟ فريقنا جاهز للاستجابة السريعة.', 'jabbar-theme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabbar_emergency_text', array( 'label' => __( 'نص الطوارئ', 'jabbar-theme' ), 'section' => 'jabbar_home_emergency', 'type' => 'text' ) );

	/* ---------------------------------------------------------------------
	 * SEO / Schema toggle
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section( 'jabbar_seo', array( 'title' => __( 'SEO والبيانات المنظمة', 'jabbar-theme' ), 'panel' => 'jabbar_theme_options' ) );

	$wp_customize->add_setting( 'jabbar_enable_schema', array( 'default' => true, 'sanitize_callback' => 'jabbar_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'jabbar_enable_schema',
		array(
			'label'       => __( 'تفعيل بيانات Schema.org (LocalBusiness) من القالب', 'jabbar-theme' ),
			'description' => __( 'يتم تعطيلها تلقائياً إذا كانت إضافة SEO مفعّلة لتفادي التكرار.', 'jabbar-theme' ),
			'section'     => 'jabbar_seo',
			'type'        => 'checkbox',
		)
	);

	// Move Site Identity into our panel-adjacent flow by relabeling for clarity.
	$wp_customize->get_section( 'title_tagline' )->title = __( 'الهوية (الشعار، الأيقونة)', 'jabbar-theme' );
}
add_action( 'customize_register', 'jabbar_customize_register' );

/**
 * Checkbox sanitizer.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function jabbar_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === $checked ) || '1' === $checked || 1 === $checked;
}
