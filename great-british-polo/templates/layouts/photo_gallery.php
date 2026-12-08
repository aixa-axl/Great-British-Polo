<?php
/**
 * Layout: photo_gallery
 * Heading, body copy, and a responsive image grid.
 */

$heading = get_sub_field( 'heading' );
$body    = get_sub_field( 'body' );
$images  = get_sub_field( 'images' );

$has_images = is_array( $images ) && $images;

if ( ! $heading && ! $body && ! $has_images ) {
	return;
}
?>
<section class="bg-white px-5 py-12 text-night md:px-8 md:py-16 lg:px-[124px] lg:py-[60px]">
	<div class="mx-auto flex w-full max-w-[1032px] flex-col gap-10 md:gap-12 lg:gap-[60px]">
		<?php if ( $heading || $body ) : ?>
			<div class="flex w-full flex-col items-center gap-4 text-center md:gap-5">
				<?php if ( $heading ) : ?>
					<h2 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $body ) : ?>
					<div class="gbp-prose w-full font-sans text-[18px] leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[20px] [&_p+_p]:mt-1 [&_strong]:font-bold">
						<?php echo wp_kses_post( $body ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_images ) : ?>
			<div class="grid grid-cols-2 gap-2 sm:gap-2.5 md:grid-cols-3 md:gap-3">
				<?php foreach ( $images as $image ) : ?>
					<?php
					$url = gbp_image_url( $image );
					if ( ! $url ) {
						continue;
					}
					?>
					<figure class="relative aspect-[2/3] overflow-hidden bg-champagne lg:aspect-auto lg:h-[520px]">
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
	</div>
</section>
