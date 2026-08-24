<?php
/**
 * Lightweight, secure native contact form.
 *
 * This is a minimal fallback for sites without a dedicated form plugin
 * (Contact Form 7, WPForms, Fluent Forms, etc.) — the theme does not try to
 * replace those. Security: nonce verification, honeypot anti-spam field,
 * full sanitization, capability-free (public form) but rate-limit friendly
 * since it doesn't touch the database — it only sends mail via wp_mail().
 *
 * @package Jabbar_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$feedback = '';
$success  = false;

if ( isset( $_POST['jabbar_contact_submit'] ) ) {
	if ( ! jabbar_verify_contact_nonce() ) {
		$feedback = __( 'تعذر التحقق من الطلب، الرجاء إعادة تحميل الصفحة والمحاولة مرة أخرى.', 'jabbar-theme' );
	} elseif ( ! empty( $_POST['website'] ) ) {
		// Honeypot field caught a bot; fail silently with a generic message.
		$feedback = __( 'تعذر إرسال الرسالة.', 'jabbar-theme' );
	} else {
		$name    = isset( $_POST['jabbar_name'] ) ? sanitize_text_field( wp_unslash( $_POST['jabbar_name'] ) ) : '';
		$phone   = isset( $_POST['jabbar_contact_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['jabbar_contact_phone'] ) ) : '';
		$email   = isset( $_POST['jabbar_contact_email'] ) ? sanitize_email( wp_unslash( $_POST['jabbar_contact_email'] ) ) : '';
		$message = isset( $_POST['jabbar_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['jabbar_message'] ) ) : '';

		if ( '' === $name || '' === $phone || '' === $message ) {
			$feedback = __( 'الرجاء تعبئة الاسم والهاتف والرسالة.', 'jabbar-theme' );
		} else {
			$to      = jabbar_opt( 'jabbar_email', get_option( 'admin_email' ) );
			$subject = sprintf(
				/* translators: %s: business name */
				__( 'طلب تواصل جديد من موقع %s', 'jabbar-theme' ),
				jabbar_opt( 'jabbar_business_name', get_bloginfo( 'name' ) )
			);
			$body = sprintf(
				"الاسم: %s\nالهاتف: %s\nالبريد الإلكتروني: %s\n\nالرسالة:\n%s",
				$name,
				$phone,
				$email ? $email : '-',
				$message
			);
			$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
			if ( $email ) {
				$headers[] = 'Reply-To: ' . $email;
			}

			$sent = wp_mail( $to, $subject, $body, $headers );

			if ( $sent ) {
				$success  = true;
				$feedback = __( 'تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.', 'jabbar-theme' );
			} else {
				$feedback = __( 'تعذر إرسال الرسالة، الرجاء الاتصال بنا مباشرة.', 'jabbar-theme' );
			}
		}
	}
}
?>
<div class="contact-form">
	<?php if ( $feedback ) : ?>
		<div class="contact-form__notice contact-form__notice--<?php echo $success ? 'success' : 'error'; ?>" role="status">
			<?php echo esc_html( $feedback ); ?>
		</div>
	<?php endif; ?>

	<?php if ( ! $success ) : ?>
	<form method="post" class="contact-form__form" novalidate>
		<?php wp_nonce_field( JABBAR_CONTACT_NONCE_ACTION, JABBAR_CONTACT_NONCE_NAME ); ?>

		<div class="form-field">
			<label for="jabbar_name"><?php esc_html_e( 'الاسم', 'jabbar-theme' ); ?> <span aria-hidden="true">*</span></label>
			<input type="text" id="jabbar_name" name="jabbar_name" required autocomplete="name" />
		</div>

		<div class="form-field">
			<label for="jabbar_contact_phone"><?php esc_html_e( 'رقم الهاتف', 'jabbar-theme' ); ?> <span aria-hidden="true">*</span></label>
			<input type="tel" id="jabbar_contact_phone" name="jabbar_contact_phone" required autocomplete="tel" />
		</div>

		<div class="form-field">
			<label for="jabbar_contact_email"><?php esc_html_e( 'البريد الإلكتروني (اختياري)', 'jabbar-theme' ); ?></label>
			<input type="email" id="jabbar_contact_email" name="jabbar_contact_email" autocomplete="email" />
		</div>

		<div class="form-field">
			<label for="jabbar_message"><?php esc_html_e( 'تفاصيل المشكلة أو الطلب', 'jabbar-theme' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="jabbar_message" name="jabbar_message" rows="5" required></textarea>
		</div>

		<!-- Honeypot: hidden from real users, visible to bots. -->
		<div class="form-field form-field--honeypot" aria-hidden="true">
			<label for="website"><?php esc_html_e( 'اتركه فارغاً', 'jabbar-theme' ); ?></label>
			<input type="text" id="website" name="website" tabindex="-1" autocomplete="off" />
		</div>

		<button type="submit" name="jabbar_contact_submit" value="1" class="btn btn--primary btn--block">
			<?php esc_html_e( 'إرسال الرسالة', 'jabbar-theme' ); ?>
		</button>
	</form>
	<?php endif; ?>
</div>
