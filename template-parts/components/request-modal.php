<?php
/**
 * Request-service popup modal. The form inside has no server-side handler —
 * on submit, JS (assets/js/main.js) builds a prefilled WhatsApp message from
 * the field values and opens wa.me with it. No email/database round trip.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="modal-overlay" id="modalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
	<div class="modal-box">
		<button class="modal-close" id="modalClose" aria-label="<?php esc_attr_e( 'إغلاق النافذة', 'jabber-theme' ); ?>">
			<?php jabber_icon( 'close' ); ?>
		</button>
		<h3 id="modalTitle" style="margin-bottom:6px;"><?php echo esc_html( jabber_opt( 'jabber_modal_heading', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ) ); ?></h3>
		<p style="margin-bottom:20px;">
			<?php echo esc_html( jabber_opt( 'jabber_modal_text' ) ); ?>
			<a href="<?php jabber_tel_href(); ?>" style="color:var(--color-primary);font-weight:700;" dir="ltr"><?php echo esc_html( jabber_phone_display() ); ?></a>.
		</p>

		<div class="form-success" id="modalFormSuccess" role="status">
			<?php jabber_icon( 'success' ); ?>
			<?php esc_html_e( 'جارٍ تحويلك إلى واتساب لإكمال الطلب…', 'jabber-theme' ); ?>
		</div>

		<form id="modalForm" class="whatsapp-form" novalidate>
			<div class="form-group">
				<label for="mFullName"><?php esc_html_e( 'الاسم الكامل', 'jabber-theme' ); ?> <span class="req">*</span></label>
				<input type="text" id="mFullName" name="fullName" autocomplete="name" required aria-describedby="err-mFullName" />
				<span class="field-error" id="err-mFullName"></span>
			</div>
			<div class="form-group">
				<label for="mPhoneNumber"><?php esc_html_e( 'رقم الجوال', 'jabber-theme' ); ?> <span class="req">*</span></label>
				<input type="tel" id="mPhoneNumber" name="phoneNumber" autocomplete="tel" required aria-describedby="err-mPhoneNumber" dir="ltr" placeholder="05XXXXXXXX" />
				<span class="field-error" id="err-mPhoneNumber"></span>
			</div>
			<div class="form-group">
				<label for="mServiceType"><?php esc_html_e( 'نوع الخدمة المطلوبة', 'jabber-theme' ); ?> <span class="req">*</span></label>
				<select id="mServiceType" name="serviceType" required aria-describedby="err-mServiceType">
					<option value=""><?php esc_html_e( 'اختر نوع الخدمة', 'jabber-theme' ); ?></option>
					<?php
					$modal_services = new WP_Query( array( 'post_type' => 'service', 'posts_per_page' => 20, 'no_found_rows' => true, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
					if ( $modal_services->have_posts() ) :
						while ( $modal_services->have_posts() ) :
							$modal_services->the_post();
							?>
							<option value="<?php the_title_attribute(); ?>"><?php the_title(); ?></option>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
					<option value="<?php esc_attr_e( 'أخرى', 'jabber-theme' ); ?>"><?php esc_html_e( 'أخرى', 'jabber-theme' ); ?></option>
				</select>
				<span class="field-error" id="err-mServiceType"></span>
			</div>
			<div class="form-group">
				<label for="mMessage"><?php esc_html_e( 'تفاصيل الطلب', 'jabber-theme' ); ?></label>
				<textarea id="mMessage" name="message" placeholder="<?php esc_attr_e( 'اكتب وصفًا مختصرًا للمشكلة أو الخدمة المطلوبة', 'jabber-theme' ); ?>"></textarea>
			</div>
			<button type="submit" class="btn btn-primary btn-block">
				<?php jabber_icon( 'whatsapp' ); ?>
				<?php esc_html_e( 'إرسال عبر واتساب', 'jabber-theme' ); ?>
			</button>
		</form>
	</div>
</div>
