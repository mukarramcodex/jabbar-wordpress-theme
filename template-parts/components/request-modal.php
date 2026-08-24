<?php
/**
 * "Request a service" modal, opened by any [data-open-modal] trigger.
 *
 * @package Jabbar_Electrician
 */
?>
<div class="modal-overlay" id="modalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
	<div class="modal-box">
		<button class="modal-close" id="modalClose" aria-label="<?php esc_attr_e( 'إغلاق النافذة', 'jabbar-electrician' ); ?>">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
		<h3 id="modalTitle" style="margin-bottom: 6px;"><?php esc_html_e( 'اطلب خدمة كهربائية', 'jabbar-electrician' ); ?></h3>
		<p style="margin-bottom: 20px;">
			<?php esc_html_e( 'املأ البيانات وسنتواصل معك لتأكيد التفاصيل، أو اتصل مباشرة على', 'jabbar-electrician' ); ?>
			<a href="tel:<?php echo esc_attr( jabbar_phone_raw() ); ?>" style="color:var(--color-primary); font-weight:700;" dir="ltr"><?php echo esc_html( jabbar_phone_display() ); ?></a>.
		</p>

		<?php
		get_template_part(
			'template-parts/components/service-form',
			null,
			array(
				'form_id'      => 'modalForm',
				'success_id'   => 'modalFormSuccess',
				'prefix'       => 'm',
				'show_heading' => false,
			)
		);
		?>
	</div>
</div>
