<?php
/**
 * "Service" custom post type — powers the homepage services grid. Kept as
 * the only custom post type in this theme since the one-page design doesn't
 * need galleries/testimonials/FAQs as separate content types; services are
 * genuinely repeated, admin-editable content, so a CPT earns its place here.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "service" CPT.
 */
function jabber_register_service_cpt() {
	$labels = array(
		'name'                  => __( 'الخدمات', 'jabber-theme' ),
		'singular_name'         => __( 'خدمة', 'jabber-theme' ),
		'add_new'               => __( 'إضافة خدمة', 'jabber-theme' ),
		'add_new_item'          => __( 'إضافة خدمة جديدة', 'jabber-theme' ),
		'edit_item'             => __( 'تعديل الخدمة', 'jabber-theme' ),
		'new_item'              => __( 'خدمة جديدة', 'jabber-theme' ),
		'view_item'             => __( 'عرض الخدمة', 'jabber-theme' ),
		'search_items'          => __( 'بحث في الخدمات', 'jabber-theme' ),
		'not_found'             => __( 'لا توجد خدمات', 'jabber-theme' ),
		'all_items'             => __( 'جميع الخدمات', 'jabber-theme' ),
		'menu_name'             => __( 'الخدمات', 'jabber-theme' ),
	);

	register_post_type(
		'service',
		array(
			'labels'            => $labels,
			'public'            => true,
			'show_in_rest'      => true,
			'menu_icon'         => 'dashicons-admin-tools',
			'menu_position'     => 5,
			'has_archive'       => false,
			'hierarchical'      => false,
			'rewrite'           => array( 'slug' => 'services', 'with_front' => false ),
			'supports'          => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_nav_menus' => false,
		)
	);
}
add_action( 'init', 'jabber_register_service_cpt' );

/**
 * Meta box: the small icon each service card shows. A fixed set of icons
 * ships with the theme (matching the uploaded design's inline SVGs), chosen
 * from a dropdown so the admin never has to know SVG markup.
 */
function jabber_service_meta_box() {
	add_meta_box( 'jabber_service_details', __( 'تفاصيل الخدمة', 'jabber-theme' ), 'jabber_service_meta_box_html', 'service', 'side', 'default' );
}
add_action( 'add_meta_boxes', 'jabber_service_meta_box' );

/**
 * The icon choices available for a service card, keyed by the id used in
 * template-parts/components/icon.php.
 *
 * @return array
 */
function jabber_service_icon_choices() {
	return array(
		'bolt'      => __( 'صاعقة (تمديدات)', 'jabber-theme' ),
		'alert'     => __( 'تحذير (أعطال)', 'jabber-theme' ),
		'bulb'      => __( 'إنارة', 'jabber-theme' ),
		'switch'    => __( 'أفياش ومفاتيح', 'jabber-theme' ),
		'panel'     => __( 'لوحات كهربائية', 'jabber-theme' ),
		'home'      => __( 'منازل وفلل', 'jabber-theme' ),
		'building'  => __( 'محلات ومنشآت', 'jabber-theme' ),
		'clock'     => __( 'طوارئ / سرعة', 'jabber-theme' ),
	);
}

/**
 * Render the service meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function jabber_service_meta_box_html( $post ) {
	wp_nonce_field( 'jabber_service_meta_save', 'jabber_service_meta_nonce' );
	$icon = get_post_meta( $post->ID, '_jabber_icon', true );
	?>
	<p>
		<label for="jabber_icon"><strong><?php esc_html_e( 'أيقونة البطاقة', 'jabber-theme' ); ?></strong></label><br />
		<select id="jabber_icon" name="jabber_icon" style="width:100%;">
			<?php foreach ( jabber_service_icon_choices() as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $icon, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p style="color:#666;font-size:12px;">
		<?php esc_html_e( 'استخدم "المقتطف" (Excerpt) كوصف مختصر يظهر في البطاقة. رتّب الخدمات بالسحب في "ترتيب الصفحة" أو رقم الترتيب.', 'jabber-theme' ); ?>
	</p>
	<?php
}

/**
 * Persist the service meta box fields.
 *
 * @param int $post_id Post ID being saved.
 */
function jabber_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['jabber_service_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['jabber_service_meta_nonce'] ), 'jabber_service_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['jabber_icon'] ) ) {
		$value   = sanitize_text_field( wp_unslash( $_POST['jabber_icon'] ) );
		$allowed = array_keys( jabber_service_icon_choices() );
		update_post_meta( $post_id, '_jabber_icon', in_array( $value, $allowed, true ) ? $value : 'bolt' );
	}
}
add_action( 'save_post_service', 'jabber_save_service_meta' );

/**
 * Seed the 8 services from the original design on first activation, so the
 * homepage isn't empty out of the box. Safe to run more than once — skips
 * any title that already exists.
 */
function jabber_seed_services() {
	$defaults = array(
		array( 'title' => 'تمديدات كهربائية', 'excerpt' => 'تنفيذ التمديدات الكهربائية للمباني والمشاريع الجديدة والتوسعات وفق الأصول الفنية.', 'icon' => 'bolt' ),
		array( 'title' => 'إصلاح الأعطال الكهربائية', 'excerpt' => 'فحص وتشخيص دقيق للأعطال الكهربائية وإصلاحها بسرعة وأمان.', 'icon' => 'alert' ),
		array( 'title' => 'تركيب وصيانة الإنارة', 'excerpt' => 'تركيب وحدات الإنارة وصيانتها ومعالجة مشاكل الأضواء الداخلية والخارجية.', 'icon' => 'bulb' ),
		array( 'title' => 'تركيب وإصلاح الأفياش والمفاتيح', 'excerpt' => 'تركيب واستبدال وصيانة الأفياش ومفاتيح الإنارة بجودة وأمان.', 'icon' => 'switch' ),
		array( 'title' => 'تركيب وصيانة اللوحات الكهربائية', 'excerpt' => 'فحص اللوحات الكهربائية وصيانتها وتركيبها لضمان توزيع آمن للتيار.', 'icon' => 'panel' ),
		array( 'title' => 'كهرباء المنازل والفلل', 'excerpt' => 'خدمات كهربائية متكاملة تغطي احتياجات المنازل والفلل بمختلف مساحاتها.', 'icon' => 'home' ),
		array( 'title' => 'كهرباء المحلات والمنشآت', 'excerpt' => 'حلول كهربائية للمحلات التجارية والمنشآت التشغيلية بكفاءة وموثوقية.', 'icon' => 'building' ),
		array( 'title' => 'كهربائي طوارئ', 'excerpt' => 'استجابة سريعة لحالات الأعطال الكهربائية الطارئة عبر اتصال مباشر.', 'icon' => 'clock' ),
	);

	foreach ( $defaults as $index => $service ) {
		$existing = new WP_Query(
			array(
				'post_type'      => 'service',
				'title'          => $service['title'],
				'posts_per_page' => 1,
				'post_status'    => 'any',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( $existing->have_posts() ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'service',
				'post_title'   => $service['title'],
				'post_excerpt' => $service['excerpt'],
				'post_content' => $service['excerpt'],
				'post_status'  => 'publish',
				'menu_order'   => $index,
			)
		);
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, '_jabber_icon', $service['icon'] );
		}
	}
}
add_action( 'after_switch_theme', 'jabber_seed_services' );
