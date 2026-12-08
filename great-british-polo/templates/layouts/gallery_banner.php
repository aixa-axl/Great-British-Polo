<?php
/**
 * Layout: gallery_banner
 * Full-bleed photograph with heading and saddle button at the bottom left.
 */

$image   = get_sub_field( 'image' );
$heading = get_sub_field( 'heading' );
$button  = get_sub_field( 'button' );
$url     = gbp_image_url( $image );

if ( ! $url && ! $heading && empty( $button['url'] ) ) {
	return;
}
?>
<section class="relative flex min-h-[420px] items-end overflow-hidden bg-night px-5 py-10 md:min-h-[560px] md:px-8 md:py-12 lg:min-h-[788px] lg:px-[60px] lg:py-[60px]">
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center"
		/>
	<?php endif; ?>
	<div class="relative flex max-w-full flex-col items-start gap-5 md:gap-6">
		<?php if ( $heading ) : ?>
			<h2 class="font-display text-[28px] leading-[1.2] tracking-[-0.4px] text-champagne md:text-[34px] lg:text-[35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<?php gbp_the_button( $button, 'saddle' ); ?>
		<?php endif; ?>
	</div>
</section>
