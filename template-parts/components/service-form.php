<?php
/**
 * Shared "request a service" form markup.
 *
 * Used by both the in-page contact form and the popup modal form so the
 * fields, names, and validation hooks (assets/js/main.js) stay in sync.
 *
 * Expected $args:
 *   'form_id'    string  <form id="">
 *   'success_id' string  success box id
 *   'prefix'     string  field-id prefix used to build error-span ids
 *                        (matches the JS `setupForm(formId, successId, prefix)` calls)
 *   'show_heading' bool  whether to print an <h3> above the form (contact section only)
 *
 * @package Jabbar_Electrician
 */

$form_id      = $args['form_id'] ?? 'requestForm';
$success_id   = $args['success_id'] ?? 'formSuccess';
$prefix       = $args['prefix'] ?? '';
$show_heading = $args['show_heading'] ?? false;

$field_id = static function ( $name ) use ( $prefix ) {
	return $prefix . $name;
};
?>
<?php if ( $show_heading ) : ?>
	<h3 style="margin-bottom: 20px;"><?php esc_html_e( 'اطلب خدمة كهربائية', 'jabbar-electrician' ); ?></h3>
<?php endif; ?>

<div class="form-success" id="<?php echo esc_attr( $success_id ); ?>" role="status">
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
	<?php esc_html_e( 'تم استلام طلبك بنجاح، سنعاود التواصل معك قريبًا.', 'jabbar-electrician' ); ?>
</div>

<form class="request-form" id="<?php echo esc_attr( $form_id ); ?>" novalidate>
	<?php if ( 'requestForm' === $form_id ) : ?>
	<div class="form-row">
		<div class="form-group">
			<label for="<?php echo esc_attr( $field_id( 'FullName' ) ); ?>"><?php esc_html_e( 'الاسم الكامل', 'jabbar-electrician' ); ?> <span class="req">*</span></label>
			<input type="text" id="<?php echo esc_attr( $field_id( 'FullName' ) ); ?>" name="fullName" autocomplete="name" required aria-describedby="err-<?php echo esc_attr( $prefix . 'FullName' ); ?>">
			<span class="field-error" id="err-<?php echo esc_attr( $prefix . 'FullName' ); ?>"></span>
		</div>
		<div class="form-group">
			<label for="<?php echo esc_attr( $field_id( 'PhoneNumber' ) ); ?>"><?php esc_html_e( 'رقم الجوال', 'jabbar-electrician' ); ?> <span class="req">*</span></label>
			<input type="tel" id="<?php echo esc_attr( $field_id( 'PhoneNumber' ) ); ?>" name="phoneNumber" autocomplete="tel" required aria-describedby="err-<?php echo esc_attr( $prefix . 'PhoneNumber' ); ?>" dir="ltr" placeholder="05XXXXXXXX">
			<span class="field-error" id="err-<?php echo esc_attr( $prefix . 'PhoneNumber' ); ?>"></span>
		</div>
	</div>
	<?php else : ?>
	<div class="form-group">
		<label for="<?php echo esc_attr( $field_id( 'FullName' ) ); ?>"><?php esc_html_e( 'الاسم الكامل', 'jabbar-electrician' ); ?> <span class="req">*</span></label>
		<input type="text" id="<?php echo esc_attr( $field_id( 'FullName' ) ); ?>" name="fullName" autocomplete="name" required aria-describedby="err-<?php echo esc_attr( $prefix . 'FullName' ); ?>">
		<span class="field-error" id="err-<?php echo esc_attr( $prefix . 'FullName' ); ?>"></span>
	</div>
	<div class="form-group">
		<label for="<?php echo esc_attr( $field_id( 'PhoneNumber' ) ); ?>"><?php esc_html_e( 'رقم الجوال', 'jabbar-electrician' ); ?> <span class="req">*</span></label>
		<input type="tel" id="<?php echo esc_attr( $field_id( 'PhoneNumber' ) ); ?>" name="phoneNumber" autocomplete="tel" required aria-describedby="err-<?php echo esc_attr( $prefix . 'PhoneNumber' ); ?>" dir="ltr" placeholder="05XXXXXXXX">
		<span class="field-error" id="err-<?php echo esc_attr( $prefix . 'PhoneNumber' ); ?>"></span>
	</div>
	<?php endif; ?>

	<div class="form-group">
		<label for="<?php echo esc_attr( $field_id( 'ServiceType' ) ); ?>"><?php esc_html_e( 'نوع الخدمة المطلوبة', 'jabbar-electrician' ); ?> <span class="req">*</span></label>
		<select id="<?php echo esc_attr( $field_id( 'ServiceType' ) ); ?>" name="serviceType" required aria-describedby="err-<?php echo esc_attr( $prefix . 'ServiceType' ); ?>">
			<option value=""><?php esc_html_e( 'اختر نوع الخدمة', 'jabbar-electrician' ); ?></option>
			<option value="تمديدات كهربائية"><?php esc_html_e( 'تمديدات كهربائية', 'jabbar-electrician' ); ?></option>
			<option value="إصلاح أعطال كهربائية"><?php esc_html_e( 'إصلاح أعطال كهربائية', 'jabbar-electrician' ); ?></option>
			<option value="تركيب وصيانة إنارة"><?php esc_html_e( 'تركيب وصيانة إنارة', 'jabbar-electrician' ); ?></option>
			<option value="أفياش ومفاتيح"><?php esc_html_e( 'تركيب وإصلاح أفياش ومفاتيح', 'jabbar-electrician' ); ?></option>
			<option value="لوحات كهربائية"><?php esc_html_e( 'تركيب وصيانة لوحات كهربائية', 'jabbar-electrician' ); ?></option>
			<option value="طوارئ كهربائية"><?php esc_html_e( 'كهربائي طوارئ', 'jabbar-electrician' ); ?></option>
			<option value="أخرى"><?php esc_html_e( 'أخرى', 'jabbar-electrician' ); ?></option>
		</select>
		<span class="field-error" id="err-<?php echo esc_attr( $prefix . 'ServiceType' ); ?>"></span>
	</div>

	<?php if ( 'requestForm' === $form_id ) : ?>
		<div class="form-group">
			<label for="message"><?php esc_html_e( 'تفاصيل الطلب', 'jabbar-electrician' ); ?></label>
			<textarea id="message" name="message" placeholder="<?php esc_attr_e( 'اكتب وصفًا مختصرًا للمشكلة أو الخدمة المطلوبة', 'jabbar-electrician' ); ?>"></textarea>
		</div>
	<?php endif; ?>

	<button type="submit" class="btn btn-primary btn-block"><?php esc_html_e( 'إرسال الطلب', 'jabbar-electrician' ); ?></button>

	<?php if ( 'requestForm' === $form_id ) : ?>
		<p class="form-note"><?php esc_html_e( 'سيتم التواصل معك عبر الهاتف لتأكيد الطلب. لأي حالة طارئة يُفضّل الاتصال المباشر.', 'jabbar-electrician' ); ?></p>
	<?php endif; ?>
</form>
