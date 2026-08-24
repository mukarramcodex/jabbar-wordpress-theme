<?php
/**
 * Contact section: info cards + the main request form. The form has no
 * server-side handler — main.js intercepts submit, builds a prefilled
 * WhatsApp message from the field values, and opens wa.me with it.
 *
 * @package Jabber_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="contact" id="contact" aria-labelledby="contact-heading">
	<div class="container contact-grid">
		<div class="contact-col">
			<div class="section-head reveal">
				<span class="eyebrow"><?php echo esc_html( jabber_opt( 'jabber_contact_eyebrow' ) ); ?></span>
				<h2 id="contact-heading"><?php echo esc_html( jabber_opt( 'jabber_contact_heading' ) ); ?></h2>
				<p><?php echo esc_html( jabber_opt( 'jabber_contact_text' ) ); ?></p>
			</div>
			<div class="contact-info">
				<div class="contact-item reveal">
					<span class="icon-circle"><?php jabber_icon( 'phone' ); ?></span>
					<div><strong><?php esc_html_e( 'اتصل بنا', 'jabber-theme' ); ?></strong><a href="<?php jabber_tel_href(); ?>" dir="ltr"><?php echo esc_html( jabber_phone_display() ); ?></a></div>
				</div>
				<div class="contact-item reveal">
					<span class="icon-circle"><?php jabber_icon( 'pin' ); ?></span>
					<div><strong><?php esc_html_e( 'منطقة الخدمة', 'jabber-theme' ); ?></strong><span><?php echo esc_html( jabber_opt( 'jabber_service_area' ) ); ?></span></div>
				</div>
				<div class="contact-item reveal">
					<span class="icon-circle"><?php jabber_icon( 'clock' ); ?></span>
					<div><strong><?php esc_html_e( 'خدمة الطوارئ', 'jabber-theme' ); ?></strong><span><?php echo esc_html( jabber_opt( 'jabber_hours' ) ); ?></span></div>
				</div>
				<div class="contact-item reveal">
					<span class="icon-circle"><?php jabber_icon( 'whatsapp' ); ?></span>
					<div><strong><?php esc_html_e( 'واتساب', 'jabber-theme' ); ?></strong><a href="<?php echo esc_url( jabber_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'راسلنا مباشرة', 'jabber-theme' ); ?></a></div>
				</div>
			</div>
		</div>

		<div class="contact-col reveal">
			<form class="request-form whatsapp-form" id="requestForm" novalidate>
				<h3 style="margin-bottom:20px;"><?php echo esc_html( jabber_opt( 'jabber_form_heading', __( 'اطلب خدمة كهربائية', 'jabber-theme' ) ) ); ?></h3>

				<div class="form-success" id="formSuccess" role="status">
					<?php jabber_icon( 'success' ); ?>
					<?php esc_html_e( 'جارٍ تحويلك إلى واتساب لإكمال الطلب…', 'jabber-theme' ); ?>
				</div>

				<div class="form-row">
					<div class="form-group">
						<label for="fullName"><?php esc_html_e( 'الاسم الكامل', 'jabber-theme' ); ?> <span class="req">*</span></label>
						<input type="text" id="fullName" name="fullName" autocomplete="name" required aria-describedby="err-fullName" />
						<span class="field-error" id="err-fullName"></span>
					</div>
					<div class="form-group">
						<label for="phoneNumber"><?php esc_html_e( 'رقم الجوال', 'jabber-theme' ); ?> <span class="req">*</span></label>
						<input type="tel" id="phoneNumber" name="phoneNumber" autocomplete="tel" required aria-describedby="err-phoneNumber" dir="ltr" placeholder="05XXXXXXXX" />
						<span class="field-error" id="err-phoneNumber"></span>
					</div>
				</div>

				<div class="form-group">
					<label for="serviceType"><?php esc_html_e( 'نوع الخدمة المطلوبة', 'jabber-theme' ); ?> <span class="req">*</span></label>
					<select id="serviceType" name="serviceType" required aria-describedby="err-serviceType">
						<option value=""><?php esc_html_e( 'اختر نوع الخدمة', 'jabber-theme' ); ?></option>
						<?php
						$form_services = new WP_Query( array( 'post_type' => 'service', 'posts_per_page' => 20, 'no_found_rows' => true, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
						if ( $form_services->have_posts() ) :
							while ( $form_services->have_posts() ) :
								$form_services->the_post();
								?>
								<option value="<?php the_title_attribute(); ?>"><?php the_title(); ?></option>
								<?php
							endwhile;
							wp_reset_postdata();
						endif;
						?>
						<option value="<?php esc_attr_e( 'أخرى', 'jabber-theme' ); ?>"><?php esc_html_e( 'أخرى', 'jabber-theme' ); ?></option>
					</select>
					<span class="field-error" id="err-serviceType"></span>
				</div>

				<div class="form-group">
					<label for="message"><?php esc_html_e( 'تفاصيل الطلب', 'jabber-theme' ); ?></label>
					<textarea id="message" name="message" placeholder="<?php esc_attr_e( 'اكتب وصفًا مختصرًا للمشكلة أو الخدمة المطلوبة', 'jabber-theme' ); ?>"></textarea>
				</div>

				<button type="submit" class="btn btn-primary btn-block">
					<?php jabber_icon( 'whatsapp' ); ?>
					<?php esc_html_e( 'إرسال عبر واتساب', 'jabber-theme' ); ?>
				</button>
				<p class="form-note"><?php echo esc_html( jabber_opt( 'jabber_form_note' ) ); ?></p>
			</form>
		</div>
	</div>
</section>
