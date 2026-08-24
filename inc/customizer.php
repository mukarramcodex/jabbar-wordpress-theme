<?php
/**
 * Theme Settings via the native WordPress Customizer. Every section on the
 * one-page homepage design maps to its own Customizer section here, so the
 * business owner can edit all visible text/images/colors without touching
 * template files or changing the page layout.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Small helper: add a batch of text/textarea/url/email settings+controls in one call.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $section      Section id.
 * @param array                $fields       id => array( label, type, default ).
 */
function jabber_add_fields( $wp_customize, $section, $fields ) {
	foreach ( $fields as $id => $field ) {
		list( $label, $type, $default ) = $field;
		$sanitize = 'sanitize_text_field';
		if ( 'textarea' === $type ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'url' === $type ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $type ) {
			$sanitize = 'sanitize_email';
		}
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => $sanitize ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => $section, 'type' => $type ) );
	}
}

/**
 * Register all Customizer panels, sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function jabber_customize_register( $wp_customize ) {

	$wp_customize->add_panel(
		'jabber_theme_options',
		array(
			'title'       => __( 'إعدادات القالب - جبار سباك كهربائي', 'jabber-theme' ),
			'description' => __( 'كل نص وصورة ولون في الصفحة الرئيسية قابل للتعديل من هنا دون الحاجة لأي كود، والتخطيط نفسه لا يتغير.', 'jabber-theme' ),
			'priority'    => 1,
		)
	);

	/* =====================================================================
	 * Business Information
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_business_info', array( 'title' => __( 'معلومات النشاط التجاري', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_business_info',
		array(
			'jabber_business_name'    => array( __( 'اسم النشاط التجاري', 'jabber-theme' ), 'text', 'جبار سباك كهربائي' ),
			'jabber_business_tagline' => array( __( 'الوصف الفرعي (يظهر تحت الاسم في الشعار)', 'jabber-theme' ), 'text', __( 'خدمات كهربائية للمنازل والمنشآت', 'jabber-theme' ) ),
			'jabber_phone'            => array( __( 'رقم الهاتف (للاتصال، مع رمز الدولة)', 'jabber-theme' ), 'text', '+966561716501' ),
			'jabber_phone_display'    => array( __( 'رقم الهاتف كما يظهر للزوار', 'jabber-theme' ), 'text', '966 56 171 6501+' ),
			'jabber_whatsapp'         => array( __( 'رقم واتساب (أرقام فقط، مع رمز الدولة)', 'jabber-theme' ), 'text', '966561716501' ),
			'jabber_email'            => array( __( 'البريد الإلكتروني (اختياري)', 'jabber-theme' ), 'email', '' ),
			'jabber_service_area'     => array( __( 'منطقة الخدمة', 'jabber-theme' ), 'text', __( 'المملكة العربية السعودية', 'jabber-theme' ) ),
			'jabber_hours'            => array( __( 'ساعات العمل / توفر الطوارئ', 'jabber-theme' ), 'text', __( 'متاحة عبر الاتصال المباشر', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Colors
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_colors', array( 'title' => __( 'الألوان', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	$color_fields = array(
		'jabber_color_bg'             => array( __( 'خلفية الموقع', 'jabber-theme' ), '#FAF9F5' ),
		'jabber_color_surface'        => array( __( 'خلفية البطاقات', 'jabber-theme' ), '#FFFFFF' ),
		'jabber_color_primary'        => array( __( 'اللون الأساسي (الهيدر/الأزرار الداكنة)', 'jabber-theme' ), '#0E1B2C' ),
		'jabber_color_primary_2'      => array( __( 'اللون الأساسي الثانوي', 'jabber-theme' ), '#16293F' ),
		'jabber_color_primary_tint'   => array( __( 'لون خلفية فاتح من الأساسي', 'jabber-theme' ), '#EAF0F6' ),
		'jabber_color_accent'         => array( __( 'لون التمييز (ذهبي)', 'jabber-theme' ), '#F6B70C' ),
		'jabber_color_accent_dark'    => array( __( 'لون التمييز الغامق (Hover)', 'jabber-theme' ), '#D89A00' ),
		'jabber_color_emergency'      => array( __( 'لون الطوارئ', 'jabber-theme' ), '#D8342A' ),
		'jabber_color_emergency_dark' => array( __( 'لون الطوارئ الغامق (Hover)', 'jabber-theme' ), '#B3271F' ),
		'jabber_color_text'           => array( __( 'لون النص الأساسي', 'jabber-theme' ), '#191E26' ),
		'jabber_color_muted'          => array( __( 'لون النص الثانوي', 'jabber-theme' ), '#5B6472' ),
		'jabber_color_border'         => array( __( 'لون الحدود', 'jabber-theme' ), '#E6E4DC' ),
	);
	foreach ( $color_fields as $id => $field ) {
		list( $label, $default ) = $field;
		$wp_customize->add_setting( $id, array( 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color' ) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array( 'label' => $label, 'section' => 'jabber_colors' ) ) );
	}

	/* =====================================================================
	 * Typography & Layout
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_typography', array( 'title' => __( 'الخطوط والتخطيط', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );

	$wp_customize->add_setting( 'jabber_font_display', array( 'default' => "'Almarai', 'Tajawal', sans-serif", 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabber_font_display', array( 'label' => __( 'خط العناوين', 'jabber-theme' ), 'section' => 'jabber_typography', 'type' => 'select', 'choices' => array(
		"'Almarai', 'Tajawal', sans-serif" => 'Almarai',
		"'Tajawal', 'Almarai', sans-serif" => 'Tajawal',
	) ) );

	$wp_customize->add_setting( 'jabber_font_body', array( 'default' => "'Tajawal', 'Almarai', sans-serif", 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'jabber_font_body', array( 'label' => __( 'خط النصوص', 'jabber-theme' ), 'section' => 'jabber_typography', 'type' => 'select', 'choices' => array(
		"'Tajawal', 'Almarai', sans-serif" => 'Tajawal',
		"'Almarai', 'Tajawal', sans-serif" => 'Almarai',
	) ) );

	$wp_customize->add_setting( 'jabber_container_width', array( 'default' => 1200, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'jabber_container_width', array( 'label' => __( 'أقصى عرض للمحتوى (px)', 'jabber-theme' ), 'section' => 'jabber_typography', 'type' => 'number', 'input_attrs' => array( 'min' => 960, 'max' => 1600 ) ) );

	/* =====================================================================
	 * Header / Top bar
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_header', array( 'title' => __( 'الشريط العلوي والهيدر', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	$wp_customize->add_setting( 'jabber_show_topbar', array( 'default' => true, 'sanitize_callback' => 'jabber_sanitize_checkbox' ) );
	$wp_customize->add_control( 'jabber_show_topbar', array( 'label' => __( 'إظهار شريط الطوارئ العلوي', 'jabber-theme' ), 'section' => 'jabber_header', 'type' => 'checkbox' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_header',
		array(
			'jabber_topbar_text' => array( __( 'نص الشريط العلوي', 'jabber-theme' ), 'text', __( 'عطل كهربائي طارئ؟ جبار سباك كهربائي جاهز لخدمتك —', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Home: Hero
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_hero', array( 'title' => __( 'الرئيسية - القسم الرئيسي (Hero)', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_hero',
		array(
			'jabber_hero_badge'            => array( __( 'شارة صغيرة أعلى العنوان', 'jabber-theme' ), 'text', __( 'متاح لخدمات الكهرباء الطارئة', 'jabber-theme' ) ),
			'jabber_hero_heading_before'   => array( __( 'العنوان - الجزء الأول', 'jabber-theme' ), 'text', __( 'خدمات كهربائية احترافية لـ', 'jabber-theme' ) ),
			'jabber_hero_heading_highlight' => array( __( 'العنوان - الجزء المميز بلون ذهبي', 'jabber-theme' ), 'text', __( 'منزلك وفيلتك ومنشأتك', 'jabber-theme' ) ),
			'jabber_hero_heading_after'    => array( __( 'العنوان - الجزء الأخير', 'jabber-theme' ), 'text', __( 'في السعودية', 'jabber-theme' ) ),
			'jabber_hero_lead'             => array(
				__( 'النص التعريفي', 'jabber-theme' ),
				'textarea',
				__( 'جبار سباك كهربائي يتولى التمديدات وإصلاح الأعطال وصيانة الإنارة واللوحات الكهربائية بدقة واحترافية، مع استجابة سريعة عند حدوث عطل طارئ.', 'jabber-theme' ),
			),
			'jabber_hero_cta_primary'   => array( __( 'نص الزر الأساسي', 'jabber-theme' ), 'text', __( 'اتصل الآن', 'jabber-theme' ) ),
			'jabber_hero_cta_secondary' => array( __( 'نص الزر الثانوي (يفتح نموذج الطلب)', 'jabber-theme' ), 'text', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ),
			'jabber_hero_trust_items'   => array(
				__( 'نقاط الثقة (سطر لكل نقطة)', 'jabber-theme' ),
				'textarea',
				"للمنازل والفلل والمحلات والمنشآت\nتواصل مباشر وسريع\nخدمات طوارئ كهربائية",
			),
			'jabber_hero_float_title'   => array( __( 'عنوان البطاقة العائمة على الصورة', 'jabber-theme' ), 'text', __( 'كهربائي طوارئ', 'jabber-theme' ) ),
			'jabber_hero_float_text'    => array( __( 'نص البطاقة العائمة', 'jabber-theme' ), 'text', __( 'اتصل عند حدوث أي عطل مفاجئ', 'jabber-theme' ) ),
		)
	);
	$wp_customize->add_setting( 'jabber_hero_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'jabber_hero_image', array( 'label' => __( 'صورة الهيرو', 'jabber-theme' ), 'section' => 'jabber_home_hero', 'mime_type' => 'image' ) ) );

	/* =====================================================================
	 * Home: Trust strip (4 items)
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_trust', array( 'title' => __( 'الرئيسية - شريط أبرز المزايا', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	$trust_defaults = array(
		1 => array( __( 'تغطية شاملة', 'jabber-theme' ), __( 'منازل، فلل، محلات، منشآت', 'jabber-theme' ) ),
		2 => array( __( 'استجابة سريعة', 'jabber-theme' ), __( 'عند الحاجة إلى خدمة طارئة', 'jabber-theme' ) ),
		3 => array( __( 'عمل موثوق', 'jabber-theme' ), __( 'تنفيذ دقيق وفق أصول السلامة', 'jabber-theme' ) ),
		4 => array( __( 'تواصل مباشر', 'jabber-theme' ), __( 'اتصال هاتفي سريع وسهل', 'jabber-theme' ) ),
	);
	foreach ( $trust_defaults as $i => $pair ) {
		jabber_add_fields(
			$wp_customize,
			'jabber_home_trust',
			array(
				"jabber_trust{$i}_title" => array( sprintf( /* translators: %d: item number */ __( 'عنوان العنصر %d', 'jabber-theme' ), $i ), 'text', $pair[0] ),
				"jabber_trust{$i}_text"  => array( sprintf( /* translators: %d: item number */ __( 'وصف العنصر %d', 'jabber-theme' ), $i ), 'text', $pair[1] ),
			)
		);
	}

	/* =====================================================================
	 * Home: Services
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_services', array( 'title' => __( 'الرئيسية - قسم الخدمات', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_services',
		array(
			'jabber_services_eyebrow' => array( __( 'الشارة العلوية', 'jabber-theme' ), 'text', __( 'خدماتنا الكهربائية', 'jabber-theme' ) ),
			'jabber_services_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'كل ما تحتاجه من أعمال الكهرباء في مكان واحد', 'jabber-theme' ) ),
			'jabber_services_text'    => array( __( 'النص التعريفي', 'jabber-theme' ), 'textarea', __( 'من التمديدات الجديدة إلى إصلاح الأعطال الطارئة، نغطي احتياجات المنازل والفلل والمحلات والمنشآت.', 'jabber-theme' ) ),
		)
	);
	$wp_customize->get_control( 'jabber_services_text' )->description = __( 'بطاقات الخدمات نفسها تُدار من قائمة "الخدمات" في لوحة التحكم (أضف/عدّل/احذف خدمة من هناك).', 'jabber-theme' );

	/* =====================================================================
	 * Home: Why Us (image + 5 items)
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_whyus', array( 'title' => __( 'الرئيسية - لماذا نحن', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_whyus',
		array(
			'jabber_whyus_eyebrow' => array( __( 'الشارة العلوية', 'jabber-theme' ), 'text', __( 'لماذا جبار سباك كهربائي', 'jabber-theme' ) ),
			'jabber_whyus_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'خبرة تعمل لصالح راحتك وأمان منشأتك', 'jabber-theme' ) ),
			'jabber_whyus_text'    => array( __( 'النص التعريفي', 'jabber-theme' ), 'textarea', __( 'نتعامل مع كل حالة كهربائية بمسؤولية ودقة، من أبسط الإصلاحات إلى المهام الأكثر تعقيدًا.', 'jabber-theme' ) ),
		)
	);
	$wp_customize->add_setting( 'jabber_whyus_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'jabber_whyus_image', array( 'label' => __( 'صورة القسم', 'jabber-theme' ), 'section' => 'jabber_home_whyus', 'mime_type' => 'image' ) ) );

	$whyus_defaults = array(
		1 => array( __( 'خبرة واحترافية', 'jabber-theme' ), __( 'تنفيذ الأعمال الكهربائية بمعايير فنية دقيقة تراعي السلامة.', 'jabber-theme' ) ),
		2 => array( __( 'سرعة الاستجابة', 'jabber-theme' ), __( 'تجاوب سريع مع طلبات الصيانة والأعطال الكهربائية.', 'jabber-theme' ) ),
		3 => array( __( 'خدمات متنوعة', 'jabber-theme' ), __( 'تغطية شاملة لجميع الأعمال الكهربائية من التمديد إلى الصيانة.', 'jabber-theme' ) ),
		4 => array( __( 'خدمة للمنازل والمنشآت', 'jabber-theme' ), __( 'نخدم المنازل والفلل والمحلات والمنشآت التجارية على حد سواء.', 'jabber-theme' ) ),
		5 => array( __( 'سهولة التواصل', 'jabber-theme' ), __( 'التواصل معنا سهل وسريع عبر اتصال هاتفي مباشر.', 'jabber-theme' ) ),
	);
	foreach ( $whyus_defaults as $i => $pair ) {
		jabber_add_fields(
			$wp_customize,
			'jabber_home_whyus',
			array(
				"jabber_whyus{$i}_title" => array( sprintf( /* translators: %d: item number */ __( 'عنوان النقطة %d', 'jabber-theme' ), $i ), 'text', $pair[0] ),
				"jabber_whyus{$i}_text"  => array( sprintf( /* translators: %d: item number */ __( 'وصف النقطة %d', 'jabber-theme' ), $i ), 'text', $pair[1] ),
			)
		);
	}

	/* =====================================================================
	 * Home: Audience (Homes vs Shops)
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_audience', array( 'title' => __( 'الرئيسية - من نخدم', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_audience',
		array(
			'jabber_audience_eyebrow' => array( __( 'الشارة العلوية', 'jabber-theme' ), 'text', __( 'من نخدم', 'jabber-theme' ) ),
			'jabber_audience_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'خدمات مصممة لكل نوع من العملاء', 'jabber-theme' ) ),

			'jabber_audience1_title' => array( __( 'عنوان البطاقة الأولى', 'jabber-theme' ), 'text', __( 'للمنازل والفلل', 'jabber-theme' ) ),
			'jabber_audience1_text'  => array( __( 'وصف البطاقة الأولى', 'jabber-theme' ), 'textarea', __( 'خدمات كهربائية تناسب المنازل والفلل بمختلف أحجامها ومتطلباتها.', 'jabber-theme' ) ),
			'jabber_audience1_items' => array(
				__( 'نقاط البطاقة الأولى (سطر لكل نقطة)', 'jabber-theme' ),
				'textarea',
				"تمديدات كهربائية منزلية\nإصلاح الأعطال المنزلية\nتركيب وصيانة الإنارة\nالأفياش والمفاتيح\nاللوحات الكهربائية المنزلية",
			),

			'jabber_audience2_title' => array( __( 'عنوان البطاقة الثانية', 'jabber-theme' ), 'text', __( 'للمحلات والمنشآت', 'jabber-theme' ) ),
			'jabber_audience2_text'  => array( __( 'وصف البطاقة الثانية', 'jabber-theme' ), 'textarea', __( 'حلول كهربائية موثوقة تدعم استمرارية العمل في المحلات والمنشآت التجارية.', 'jabber-theme' ) ),
			'jabber_audience2_items' => array(
				__( 'نقاط البطاقة الثانية (سطر لكل نقطة)', 'jabber-theme' ),
				'textarea',
				"الأعمال الكهربائية التجارية\nالصيانة الدورية\nإصلاح الأعطال التشغيلية\nأنظمة الإنارة التجارية\nاللوحات الكهربائية للمنشآت",
			),
		)
	);

	/* =====================================================================
	 * Home: Emergency band
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_emergency', array( 'title' => __( 'الرئيسية - قسم الطوارئ', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_emergency',
		array(
			'jabber_emergency_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'هل لديك عطل كهربائي طارئ؟', 'jabber-theme' ) ),
			'jabber_emergency_text'    => array( __( 'النص', 'jabber-theme' ), 'textarea', __( 'لا تنتظر — الأعطال الكهربائية قد تشكل خطورة على السلامة. اتصل بنا الآن وسنساعدك في تحديد المشكلة والتعامل معها.', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Home: Process (4 steps)
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_process', array( 'title' => __( 'الرئيسية - آلية العمل', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_process',
		array(
			'jabber_process_eyebrow' => array( __( 'الشارة العلوية', 'jabber-theme' ), 'text', __( 'آلية العمل', 'jabber-theme' ) ),
			'jabber_process_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'طلب الخدمة الكهربائية في أربع خطوات', 'jabber-theme' ) ),
		)
	);
	$process_defaults = array(
		1 => array( __( 'اتصل بنا', 'jabber-theme' ), __( 'تواصل معنا هاتفيًا أو عبر نموذج طلب الخدمة على الموقع.', 'jabber-theme' ) ),
		2 => array( __( 'اشرح المشكلة', 'jabber-theme' ), __( 'أخبرنا بتفاصيل العطل أو نوع الخدمة الكهربائية المطلوبة.', 'jabber-theme' ) ),
		3 => array( __( 'تحديد الخدمة', 'jabber-theme' ), __( 'نحدد طبيعة العمل المطلوب بناءً على المعلومات المقدَّمة.', 'jabber-theme' ) ),
		4 => array( __( 'تنفيذ العمل', 'jabber-theme' ), __( 'ننفذ العمل الكهربائي المطلوب بدقة واحترافية.', 'jabber-theme' ) ),
	);
	foreach ( $process_defaults as $i => $pair ) {
		jabber_add_fields(
			$wp_customize,
			'jabber_home_process',
			array(
				"jabber_process{$i}_title" => array( sprintf( /* translators: %d: step number */ __( 'عنوان الخطوة %d', 'jabber-theme' ), $i ), 'text', $pair[0] ),
				"jabber_process{$i}_text"  => array( sprintf( /* translators: %d: step number */ __( 'وصف الخطوة %d', 'jabber-theme' ), $i ), 'textarea', $pair[1] ),
			)
		);
	}

	/* =====================================================================
	 * Home: CTA band
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_cta', array( 'title' => __( 'الرئيسية - شريط الدعوة لاتخاذ إجراء', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_cta',
		array(
			'jabber_cta_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'تحتاج إلى كهربائي؟', 'jabber-theme' ) ),
			'jabber_cta_text'    => array( __( 'النص', 'jabber-theme' ), 'text', __( 'اتصل بنا الآن وسنكون على استعداد لمساعدتك في أي عمل أو عطل كهربائي.', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Home: Contact + request form
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_contact', array( 'title' => __( 'الرئيسية - قسم التواصل والنموذج', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_home_contact',
		array(
			'jabber_contact_eyebrow' => array( __( 'الشارة العلوية', 'jabber-theme' ), 'text', __( 'تواصل معنا', 'jabber-theme' ) ),
			'jabber_contact_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'نحن في خدمتك', 'jabber-theme' ) ),
			'jabber_contact_text'    => array( __( 'النص', 'jabber-theme' ), 'textarea', __( 'تواصل معنا مباشرة عبر الهاتف أو أرسل طلبك عبر النموذج وسيصلنا مباشرة على واتساب.', 'jabber-theme' ) ),
			'jabber_form_heading'    => array( __( 'عنوان النموذج', 'jabber-theme' ), 'text', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ),
			'jabber_form_note'       => array( __( 'ملاحظة أسفل النموذج', 'jabber-theme' ), 'text', __( 'سيتم إرسال طلبك مباشرة عبر واتساب. لأي حالة طارئة يُفضّل الاتصال المباشر.', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Modal (request-service popup)
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_modal', array( 'title' => __( 'نافذة طلب الخدمة المنبثقة', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_modal',
		array(
			'jabber_modal_heading' => array( __( 'العنوان', 'jabber-theme' ), 'text', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ),
			'jabber_modal_text'    => array( __( 'النص', 'jabber-theme' ), 'text', __( 'املأ البيانات وسيصلنا طلبك مباشرة عبر واتساب، أو اتصل مباشرة.', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Footer
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_footer', array( 'title' => __( 'الفوتر', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	jabber_add_fields(
		$wp_customize,
		'jabber_footer',
		array(
			'jabber_footer_about'      => array( __( 'نبذة الفوتر', 'jabber-theme' ), 'textarea', __( 'خدمات كهربائية متخصصة للمنازل والفلل والمحلات والمنشآت في المملكة العربية السعودية، تشمل التمديدات والإصلاح والصيانة وخدمات الطوارئ.', 'jabber-theme' ) ),
			'jabber_footer_copyright'  => array( __( 'نص حقوق النشر', 'jabber-theme' ), 'text', __( 'جميع الحقوق محفوظة', 'jabber-theme' ) ),
		)
	);

	/* =====================================================================
	 * Homepage section visibility toggles
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_home_sections', array( 'title' => __( 'الرئيسية - إظهار/إخفاء الأقسام', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	$toggles = array(
		'jabber_show_trust'     => __( 'شريط أبرز المزايا', 'jabber-theme' ),
		'jabber_show_services'  => __( 'قسم الخدمات', 'jabber-theme' ),
		'jabber_show_whyus'     => __( 'قسم لماذا نحن', 'jabber-theme' ),
		'jabber_show_audience'  => __( 'قسم من نخدم', 'jabber-theme' ),
		'jabber_show_emergency' => __( 'قسم الطوارئ', 'jabber-theme' ),
		'jabber_show_process'   => __( 'قسم آلية العمل', 'jabber-theme' ),
		'jabber_show_ctaband'   => __( 'شريط الدعوة لاتخاذ إجراء', 'jabber-theme' ),
		'jabber_show_contact'   => __( 'قسم التواصل والنموذج', 'jabber-theme' ),
	);
	foreach ( $toggles as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => true, 'sanitize_callback' => 'jabber_sanitize_checkbox' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'jabber_home_sections', 'type' => 'checkbox' ) );
	}

	/* =====================================================================
	 * Floating buttons (WhatsApp / Call / Back to top)
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_floating', array( 'title' => __( 'الأزرار العائمة', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	$wp_customize->add_setting( 'jabber_show_float_whatsapp', array( 'default' => true, 'sanitize_callback' => 'jabber_sanitize_checkbox' ) );
	$wp_customize->add_control( 'jabber_show_float_whatsapp', array( 'label' => __( 'إظهار زر واتساب العائم', 'jabber-theme' ), 'section' => 'jabber_floating', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'jabber_show_float_call', array( 'default' => true, 'sanitize_callback' => 'jabber_sanitize_checkbox' ) );
	$wp_customize->add_control( 'jabber_show_float_call', array( 'label' => __( 'إظهار زر الاتصال العائم (يظهر في الجوال فقط)', 'jabber-theme' ), 'section' => 'jabber_floating', 'type' => 'checkbox' ) );

	jabber_add_fields(
		$wp_customize,
		'jabber_floating',
		array(
			'jabber_whatsapp_default_message' => array(
				__( 'الرسالة الافتراضية لزر واتساب العائم', 'jabber-theme' ),
				'textarea',
				__( 'مرحباً، أحتاج إلى خدمة كهربائية.', 'jabber-theme' ),
			),
		)
	);

	/* =====================================================================
	 * SEO / Schema
	 * =================================================================== */
	$wp_customize->add_section( 'jabber_seo', array( 'title' => __( 'SEO والبيانات المنظمة', 'jabber-theme' ), 'panel' => 'jabber_theme_options' ) );
	$wp_customize->add_setting( 'jabber_enable_schema', array( 'default' => true, 'sanitize_callback' => 'jabber_sanitize_checkbox' ) );
	$wp_customize->add_control(
		'jabber_enable_schema',
		array(
			'label'       => __( 'تفعيل بيانات Schema.org من القالب', 'jabber-theme' ),
			'description' => __( 'يتم تعطيلها تلقائياً إذا كانت إضافة SEO مفعّلة لتفادي التكرار.', 'jabber-theme' ),
			'section'     => 'jabber_seo',
			'type'        => 'checkbox',
		)
	);

	$wp_customize->get_section( 'title_tagline' )->title = __( 'الهوية (الشعار، الأيقونة)', 'jabber-theme' );
}
add_action( 'customize_register', 'jabber_customize_register' );

/**
 * Checkbox sanitizer.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function jabber_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === $checked ) || '1' === $checked || 1 === $checked;
}
