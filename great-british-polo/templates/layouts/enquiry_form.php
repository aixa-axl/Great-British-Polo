<?php
/**
 * Layout: enquiry_form
 * Centred heading and Fluent Forms embed in a night panel.
 */

$heading  = get_sub_field( 'heading' );
$form_id  = (int) get_sub_field( 'form_id' );
$has_form = $form_id > 0 && shortcode_exists( 'fluentform' );

if ( ! $heading && ! $has_form ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:px-[69px] lg:py-[75px]">
	<div class="mx-auto flex w-full max-w-[1146px] flex-col items-center gap-10 md:gap-12 lg:gap-[62px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full max-w-[1040px] text-center font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $has_form ) : ?>
			<div class="gbp-enquiry w-full bg-night px-5 py-10 text-white md:px-12 md:py-12 lg:px-[183px] lg:py-[50px]">
				<?php echo do_shortcode( sprintf( '[fluentform id="%d"]', $form_id ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
