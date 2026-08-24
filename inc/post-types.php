<?php
/**
 * "Service" custom post type + "Service Category" taxonomy.
 *
 * Why a CPT here: services are the entire product of this business, need their
 * own SEO metadata, featured images, and are the foundation for the site's
 * planned future expansion into service+location landing pages. Each of the
 * 6 navigation categories becomes a taxonomy term; individual services (e.g.
 * "إصلاح تسربات المياه") are posts within a category.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the "service" CPT.
 */
function jabbar_register_service_cpt() {
	$labels = array(
		'name'                  => __( 'الخدمات', 'jabbar-theme' ),
		'singular_name'         => __( 'خدمة', 'jabbar-theme' ),
		'add_new'               => __( 'إضافة خدمة', 'jabbar-theme' ),
		'add_new_item'          => __( 'إضافة خدمة جديدة', 'jabbar-theme' ),
		'edit_item'             => __( 'تعديل الخدمة', 'jabbar-theme' ),
		'new_item'              => __( 'خدمة جديدة', 'jabbar-theme' ),
		'view_item'             => __( 'عرض الخدمة', 'jabbar-theme' ),
		'search_items'          => __( 'بحث في الخدمات', 'jabbar-theme' ),
		'not_found'             => __( 'لا توجد خدمات', 'jabbar-theme' ),
		'not_found_in_trash'    => __( 'لا توجد خدمات في المهملات', 'jabbar-theme' ),
		'all_items'             => __( 'جميع الخدمات', 'jabbar-theme' ),
		'menu_name'             => __( 'الخدمات', 'jabbar-theme' ),
		'featured_image'        => __( 'صورة الخدمة', 'jabbar-theme' ),
		'set_featured_image'    => __( 'تعيين صورة الخدمة', 'jabbar-theme' ),
		'remove_featured_image' => __( 'إزالة صورة الخدمة', 'jabbar-theme' ),
	);

	register_post_type(
		'service',
		array(
			'labels'             => $labels,
			'public'             => true,
			'show_in_rest'       => true, // Gutenberg + REST API compatibility.
			'menu_icon'          => 'dashicons-admin-tools',
			'menu_position'      => 5,
			'has_archive'        => true,
			'hierarchical'       => false,
			'rewrite'            => array( 'slug' => 'services', 'with_front' => false ),
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_nav_menus'  => true,
		)
	);
}
add_action( 'init', 'jabbar_register_service_cpt' );

/**
 * Register the "service_category" taxonomy (the 6 navigation categories).
 */
function jabbar_register_service_taxonomy() {
	$labels = array(
		'name'          => __( 'تصنيفات الخدمات', 'jabbar-theme' ),
		'singular_name' => __( 'تصنيف الخدمة', 'jabbar-theme' ),
		'search_items'  => __( 'بحث في التصنيفات', 'jabbar-theme' ),
		'all_items'     => __( 'جميع التصنيفات', 'jabbar-theme' ),
		'edit_item'     => __( 'تعديل التصنيف', 'jabbar-theme' ),
		'add_new_item'  => __( 'إضافة تصنيف جديد', 'jabbar-theme' ),
		'menu_name'     => __( 'التصنيفات', 'jabbar-theme' ),
	);

	register_taxonomy(
		'service_category',
		array( 'service' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'service-category', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'jabbar_register_service_taxonomy' );

/**
 * Register a lightweight "testimonial" CPT so customer reviews shown on the
 * site are always real, admin-entered content — never fabricated by the theme.
 * If the admin hasn't added any yet, the testimonials section simply doesn't render.
 */
function jabbar_register_testimonial_cpt() {
	$labels = array(
		'name'          => __( 'آراء العملاء', 'jabbar-theme' ),
		'singular_name' => __( 'رأي عميل', 'jabbar-theme' ),
		'add_new_item'  => __( 'إضافة رأي عميل', 'jabbar-theme' ),
		'edit_item'     => __( 'تعديل رأي العميل', 'jabbar-theme' ),
		'all_items'     => __( 'جميع الآراء', 'jabbar-theme' ),
		'menu_name'     => __( 'آراء العملاء', 'jabbar-theme' ),
	);

	register_post_type(
		'testimonial',
		array(
			'labels'        => $labels,
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-quote',
			'supports'      => array( 'title', 'editor', 'thumbnail' ),
		)
	);
}
add_action( 'init', 'jabbar_register_testimonial_cpt' );

/**
 * Register a lightweight "faq" CPT (question = title, answer = content).
 * Powers both the homepage FAQ preview and the FAQ page template, and feeds
 * real FAQPage schema — never invented questions.
 */
function jabbar_register_faq_cpt() {
	$labels = array(
		'name'          => __( 'الأسئلة الشائعة', 'jabbar-theme' ),
		'singular_name' => __( 'سؤال شائع', 'jabbar-theme' ),
		'add_new_item'  => __( 'إضافة سؤال', 'jabbar-theme' ),
		'edit_item'     => __( 'تعديل السؤال', 'jabbar-theme' ),
		'all_items'     => __( 'جميع الأسئلة', 'jabbar-theme' ),
		'menu_name'     => __( 'الأسئلة الشائعة', 'jabbar-theme' ),
	);

	register_post_type(
		'faq',
		array(
			'labels'       => $labels,
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-editor-help',
			'supports'     => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'jabbar_register_faq_cpt' );

/**
 * Register a lightweight "project" CPT for the "Our Work" gallery section.
 * Title = short project label, thumbnail = the showcased photo, editor = optional
 * caption/detail. Renders nothing on the front end until the admin adds real photos.
 */
function jabbar_register_project_cpt() {
	$labels = array(
		'name'          => __( 'أعمالنا (المعرض)', 'jabbar-theme' ),
		'singular_name' => __( 'عمل', 'jabbar-theme' ),
		'add_new_item'  => __( 'إضافة عمل جديد', 'jabbar-theme' ),
		'edit_item'     => __( 'تعديل العمل', 'jabbar-theme' ),
		'all_items'     => __( 'جميع الأعمال', 'jabbar-theme' ),
		'menu_name'     => __( 'أعمالنا', 'jabbar-theme' ),
		'featured_image' => __( 'صورة العمل', 'jabbar-theme' ),
	);

	register_post_type(
		'project',
		array(
			'labels'       => $labels,
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-gallery',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'taxonomies'   => array( 'service_category' ),
		)
	);
}
add_action( 'init', 'jabbar_register_project_cpt' );

/**
 * Seed the 6 core service categories on theme activation, without creating
 * duplicates on re-activation and without inventing content beyond what was
 * explicitly specified in the project brief.
 */
function jabbar_seed_service_categories() {
	$categories = array(
		'الكهرباء',
		'السباكة',
		'كشف التسربات',
		'صيانة المنازل',
		'الطوارئ',
		'تركيب وإصلاح',
	);

	foreach ( $categories as $category ) {
		if ( ! term_exists( $category, 'service_category' ) ) {
			wp_insert_term( $category, 'service_category' );
		}
	}
}
add_action( 'after_switch_theme', 'jabbar_seed_service_categories' );

/**
 * Meta box: service icon (electrical / plumbing / custom) + short description
 * used on cards, and an "is emergency service" flag for styling/schema.
 */
function jabbar_service_meta_box() {
	add_meta_box(
		'jabbar_service_details',
		__( 'تفاصيل الخدمة', 'jabbar-theme' ),
		'jabbar_service_meta_box_html',
		'service',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'jabbar_service_meta_box' );

/**
 * Render the service meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function jabbar_service_meta_box_html( $post ) {
	wp_nonce_field( 'jabbar_service_meta_save', 'jabbar_service_meta_nonce' );

	$short_desc = get_post_meta( $post->ID, '_jabbar_short_desc', true );
	$icon_group = get_post_meta( $post->ID, '_jabbar_icon_group', true );
	$is_emergency = get_post_meta( $post->ID, '_jabbar_is_emergency', true );
	?>
	<p>
		<label for="jabbar_short_desc"><strong><?php esc_html_e( 'وصف مختصر (يظهر في بطاقة الخدمة)', 'jabbar-theme' ); ?></strong></label><br />
		<textarea id="jabbar_short_desc" name="jabbar_short_desc" rows="3" style="width:100%;"><?php echo esc_textarea( $short_desc ); ?></textarea>
	</p>
	<p>
		<label for="jabbar_icon_group"><strong><?php esc_html_e( 'المجموعة اللونية', 'jabbar-theme' ); ?></strong></label><br />
		<select id="jabbar_icon_group" name="jabbar_icon_group" style="width:100%;">
			<option value="electric" <?php selected( $icon_group, 'electric' ); ?>><?php esc_html_e( 'كهرباء (أزرق/أصفر)', 'jabbar-theme' ); ?></option>
			<option value="plumbing" <?php selected( $icon_group, 'plumbing' ); ?>><?php esc_html_e( 'سباكة (أزرق/فيروزي)', 'jabbar-theme' ); ?></option>
			<option value="general" <?php selected( $icon_group, 'general' ); ?>><?php esc_html_e( 'عام', 'jabbar-theme' ); ?></option>
		</select>
	</p>
	<p>
		<label>
			<input type="checkbox" name="jabbar_is_emergency" value="1" <?php checked( $is_emergency, '1' ); ?> />
			<?php esc_html_e( 'خدمة طوارئ', 'jabbar-theme' ); ?>
		</label>
	</p>
	<?php
}

/**
 * Persist the service meta box fields with full sanitization + nonce/capability checks.
 *
 * @param int $post_id Post ID being saved.
 */
function jabbar_save_service_meta( $post_id ) {
	if ( ! isset( $_POST['jabbar_service_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['jabbar_service_meta_nonce'] ), 'jabbar_service_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['jabbar_short_desc'] ) ) {
		update_post_meta( $post_id, '_jabbar_short_desc', sanitize_textarea_field( wp_unslash( $_POST['jabbar_short_desc'] ) ) );
	}

	if ( isset( $_POST['jabbar_icon_group'] ) ) {
		$allowed = array( 'electric', 'plumbing', 'general' );
		$value   = sanitize_text_field( wp_unslash( $_POST['jabbar_icon_group'] ) );
		update_post_meta( $post_id, '_jabbar_icon_group', in_array( $value, $allowed, true ) ? $value : 'general' );
	}

	update_post_meta( $post_id, '_jabbar_is_emergency', isset( $_POST['jabbar_is_emergency'] ) ? '1' : '' );
}
add_action( 'save_post_service', 'jabbar_save_service_meta' );

/**
 * Meta box: testimonial rating (1-5) and customer role, e.g. "صاحب فيلا".
 * Title field is reused for the customer's name (kept in Title so it's
 * consistent with how every other WP post type behaves — no learning curve
 * for the admin).
 */
function jabbar_testimonial_meta_box() {
	add_meta_box(
		'jabbar_testimonial_details',
		__( 'تفاصيل رأي العميل', 'jabbar-theme' ),
		'jabbar_testimonial_meta_box_html',
		'testimonial',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'jabbar_testimonial_meta_box' );

/**
 * Render testimonial meta fields.
 *
 * @param WP_Post $post Current post object.
 */
function jabbar_testimonial_meta_box_html( $post ) {
	wp_nonce_field( 'jabbar_testimonial_meta_save', 'jabbar_testimonial_meta_nonce' );
	$role   = get_post_meta( $post->ID, '_jabbar_role', true );
	$rating = get_post_meta( $post->ID, '_jabbar_rating', true );
	?>
	<p>
		<label for="jabbar_role"><strong><?php esc_html_e( 'صفة العميل (مثال: صاحب فيلا)', 'jabbar-theme' ); ?></strong></label><br />
		<input type="text" id="jabbar_role" name="jabbar_role" value="<?php echo esc_attr( $role ); ?>" style="width:100%;" />
	</p>
	<p>
		<label for="jabbar_rating"><strong><?php esc_html_e( 'التقييم (1-5)', 'jabbar-theme' ); ?></strong></label><br />
		<select id="jabbar_rating" name="jabbar_rating" style="width:100%;">
			<?php for ( $i = 5; $i >= 1; $i-- ) : ?>
				<option value="<?php echo esc_attr( $i ); ?>" <?php selected( $rating, (string) $i ); ?>><?php echo esc_html( $i ); ?></option>
			<?php endfor; ?>
		</select>
	</p>
	<?php
}

/**
 * Persist testimonial meta with nonce/capability checks and sanitization.
 *
 * @param int $post_id Post ID being saved.
 */
function jabbar_save_testimonial_meta( $post_id ) {
	if ( ! isset( $_POST['jabbar_testimonial_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['jabbar_testimonial_meta_nonce'] ), 'jabbar_testimonial_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['jabbar_role'] ) ) {
		update_post_meta( $post_id, '_jabbar_role', sanitize_text_field( wp_unslash( $_POST['jabbar_role'] ) ) );
	}
	if ( isset( $_POST['jabbar_rating'] ) ) {
		$rating = absint( $_POST['jabbar_rating'] );
		update_post_meta( $post_id, '_jabbar_rating', min( 5, max( 1, $rating ) ) );
	}
}
add_action( 'save_post_testimonial', 'jabbar_save_testimonial_meta' );
