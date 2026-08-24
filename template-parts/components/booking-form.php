<?php
/**
 * Booking form — same security model as the contact form (nonce, honeypot,
 * full sanitization, wp_mail) with fields relevant to scheduling a visit:
 * service category and a preferred date.
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$feedback = '';
$success  = false;

if ( isset( $_POST['jabbar_booking_submit'] ) ) {
	if ( ! jabbar_verify_booking_nonce() ) {
		$feedback = __( 'تعذر التحقق من الطلب، الرجاء إعادة تحميل الصفحة والمحاولة مرة أخرى.', 'jabbar-theme' );
	} elseif ( ! empty( $_POST['company'] ) ) {
		// Honeypot triggered.
		$feedback = __( 'تعذر إرسال الطلب.', 'jabbar-theme' );
	} else {
		$name    = isset( $_POST['jabbar_booking_name'] ) ? sanitize_text_field( wp_unslash( $_POST['jabbar_booking_name'] ) ) : '';
		$phone   = isset( $_POST['jabbar_booking_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['jabbar_booking_phone'] ) ) : '';
		$service = isset( $_POST['jabbar_booking_service'] ) ? sanitize_text_field( wp_unslash( $_POST['jabbar_booking_service'] ) ) : '';
		$date    = isset( $_POST['jabbar_booking_date'] ) ? sanitize_text_field( wp_unslash( $_POST['jabbar_booking_date'] ) ) : '';
		$notes   = isset( $_POST['jabbar_booking_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['jabbar_booking_notes'] ) ) : '';

		if ( '' === $name || '' === $phone ) {
			$feedback = __( 'الرجاء تعبئة الاسم والهاتف.', 'jabbar-theme' );
		} else {
			$to      = jabbar_opt( 'jabbar_email', get_option( 'admin_email' ) );
			$subject = sprintf(
				/* translators: %s: business name */
				__( 'طلب حجز موعد جديد - %s', 'jabbar-theme' ),
				jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) )
			);
			$body = sprintf(
				"الاسم: %s\nالهاتف: %s\nالخدمة المطلوبة: %s\nالتاريخ المفضل: %s\n\nملاحظات:\n%s",
				$name,
				$phone,
				$service ? $service : '-',
				$date ? $date : '-',
				$notes ? $notes : '-'
			);
			$sent = wp_mail( $to, $subject, $body, array( 'Content-Type: text/plain; charset=UTF-8' ) );

			if ( $sent ) {
				$success  = true;
				$feedback = __( 'تم استلام طلب الحجز، سيتواصل معك فريقنا لتأكيد الموعد.', 'jabbar-theme' );
			} else {
				$feedback = __( 'تعذر إرسال الطلب، الرجاء الاتصال بنا مباشرة.', 'jabbar-theme' );
			}
		}
	}
}

$categories = get_terms( array( 'taxonomy' => 'service_category', 'hide_empty' => false ) );
?>
<div class="booking-form">
	<?php if ( $feedback ) : ?>
		<div class="contact-form__notice contact-form__notice--<?php echo $success ? 'success' : 'error'; ?>" role="status">
			<?php echo esc_html( $feedback ); ?>
		</div>
	<?php endif; ?>

	<?php if ( ! $success ) : ?>
	<form method="post" class="contact-form__form" novalidate>
		<?php wp_nonce_field( JABBAR_BOOKING_NONCE_ACTION, JABBAR_BOOKING_NONCE_NAME ); ?>

		<div class="form-row">
			<div class="form-field">
				<label for="jabbar_booking_name"><?php esc_html_e( 'الاسم', 'jabbar-theme' ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="jabbar_booking_name" name="jabbar_booking_name" required autocomplete="name" />
			</div>
			<div class="form-field">
				<label for="jabbar_booking_phone"><?php esc_html_e( 'رقم الهاتف', 'jabbar-theme' ); ?> <span aria-hidden="true">*</span></label>
				<input type="tel" id="jabbar_booking_phone" name="jabbar_booking_phone" required autocomplete="tel" />
			</div>
		</div>

		<div class="form-row">
			<div class="form-field">
				<label for="jabbar_booking_service"><?php esc_html_e( 'الخدمة المطلوبة', 'jabbar-theme' ); ?></label>
				<select id="jabbar_booking_service" name="jabbar_booking_service">
					<option value=""><?php esc_html_e( 'اختر التصنيف', 'jabbar-theme' ); ?></option>
					<?php if ( ! is_wp_error( $categories ) ) : ?>
						<?php foreach ( $categories as $term ) : ?>
							<option value="<?php echo esc_attr( $term->name ); ?>"><?php echo esc_html( $term->name ); ?></option>
						<?php endforeach; ?>
					<?php endif; ?>
				</select>
			</div>
			<div class="form-field">
				<label for="jabbar_booking_date"><?php esc_html_e( 'التاريخ المفضل', 'jabbar-theme' ); ?></label>
				<input type="date" id="jabbar_booking_date" name="jabbar_booking_date" />
			</div>
		</div>

		<div class="form-field">
			<label for="jabbar_booking_notes"><?php esc_html_e( 'ملاحظات إضافية (اختياري)', 'jabbar-theme' ); ?></label>
			<textarea id="jabbar_booking_notes" name="jabbar_booking_notes" rows="4"></textarea>
		</div>

		<div class="form-field form-field--honeypot" aria-hidden="true">
			<label for="company"><?php esc_html_e( 'اتركه فارغاً', 'jabbar-theme' ); ?></label>
			<input type="text" id="company" name="company" tabindex="-1" autocomplete="off" />
		</div>

		<button type="submit" name="jabbar_booking_submit" value="1" class="btn btn--accent btn--block">
			<?php esc_html_e( 'احجز الآن', 'jabbar-theme' ); ?>
		</button>
	</form>
	<?php endif; ?>
</div>
