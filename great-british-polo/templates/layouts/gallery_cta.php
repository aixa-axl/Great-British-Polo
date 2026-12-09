<?php
/**
 * Layout: gallery_cta
 * Full-bleed photograph with bottom gradient, heading, and button at the bottom left.
 */

$image        = get_sub_field( 'image' );
$heading      = get_sub_field( 'heading' );
$button       = get_sub_field( 'button' );
$button_style = get_sub_field( 'button_style' );
$url          = gbp_image_url( $image );

$allowed_styles = array( 'night', 'saddle', 'forest' );
if ( ! in_array( $button_style, $allowed_styles, true ) ) {
	$button_style = 'saddle';
}

if ( ! $url && ! $heading && empty( $button['url'] ) ) {
	return;
}
?>
<section class="relative flex min-h-[420px] items-end overflow-hidden bg-night px-5 py-10 md:min-h-[560px] md:px-8 md:py-12 lg:h-[927px] lg:min-h-0 lg:px-[60px] lg:py-[60px]">
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center"
		/>
	<?php endif; ?>
	<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 from-0% to-transparent to-[51%]" aria-hidden="true"></div>
	<div class="relative flex max-w-full flex-col items-start gap-5 md:gap-6">
		<?php if ( $heading ) : ?>
			<h2 class="font-display text-[26px] leading-[1.2] tracking-[-0.4px] text-champagne md:text-[34px] lg:text-[35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>
		<?php if ( ! empty( $button['url'] ) ) : ?>
			<?php gbp_the_button( $button, $button_style ); ?>
		<?php endif; ?>
	</div>
</section>
