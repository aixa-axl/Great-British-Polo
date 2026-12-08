<?php
/**
 * Layout: world_tour_destinations
 * Centred heading, four-up image strip, and button.
 */

$heading      = get_sub_field( 'heading' );
$images       = get_sub_field( 'images' );
$button       = get_sub_field( 'button' );
$button_style = get_sub_field( 'button_style' );

$allowed_styles = array( 'night', 'saddle', 'forest', 'sage' );
if ( ! in_array( $button_style, $allowed_styles, true ) ) {
	$button_style = 'night';
}

$has_images = is_array( $images ) && $images;

if ( ! $heading && ! $has_images && empty( $button['url'] ) ) {
	return;
}
?>
<section class="bg-white py-12 text-night md:py-16 lg:py-[60px]">
	<div class="mx-auto flex w-full max-w-[1280px] flex-col items-center gap-10 md:gap-12 lg:gap-[54px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full max-w-[756px] px-5 text-center font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:px-8 md:text-[34px] md:tracking-[-0.34px] lg:px-9 lg:text-[40px] lg:tracking-[-0.4px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $has_images ) : ?>
			<div class="grid w-full grid-cols-2 gap-2 px-5 md:gap-3 md:px-8 lg:grid-cols-4 lg:gap-4 lg:px-0">
				<?php foreach ( $images as $image ) : ?>
					<?php
					$url = gbp_image_url( $image );
					if ( ! $url ) {
						continue;
					}
					?>
					<figure class="relative aspect-[308/300] overflow-hidden bg-champagne">
						<img
							src="<?php echo esc_url( $url ); ?>"
							alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
							class="absolute inset-0 h-full w-full object-cover object-center"
							loading="lazy"
						/>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<div class="px-5 md:px-8">
				<?php gbp_the_button( $button, $button_style ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
