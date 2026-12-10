<?php
/**
 * Layout: featured_event
 * Night panel with destination, bordered image, caption, link, and button.
 */

$eyebrow      = get_sub_field( 'eyebrow' );
$destination  = get_sub_field( 'destination' );
$venue        = get_sub_field( 'venue' );
$date         = get_sub_field( 'date' );
$image        = get_sub_field( 'image' );
$caption      = get_sub_field( 'caption' );
$caption_link = get_sub_field( 'caption_link' );
$button       = get_sub_field( 'button' );

$image_url = gbp_image_url( $image );
$has_media = (bool) $image_url;
$has_text  = $eyebrow || $destination || $venue || $date || $caption || ! empty( $caption_link['url'] ) || ! empty( $button['url'] );

if ( ! $has_media && ! $has_text ) {
	return;
}
?>
<section class="bg-night px-5 py-16 text-champagne md:px-8 md:py-20 lg:px-10 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1053px] flex-col items-center gap-10 md:gap-12 lg:gap-[60px]">
		<?php if ( $eyebrow || $destination || $venue || $date ) : ?>
			<div class="flex w-full max-w-[320px] flex-col items-center gap-4 text-center md:gap-5 lg:gap-[19px]">
				<?php if ( $eyebrow || $destination ) : ?>
					<div class="flex flex-col items-center gap-4 md:gap-5 lg:gap-[22px]">
						<?php if ( $eyebrow ) : ?>
							<p class="font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
								<?php echo esc_html( $eyebrow ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $destination ) : ?>
							<p class="font-display text-[36px] uppercase leading-[1.2] tracking-[1.5px] md:text-[48px] md:tracking-[2px] lg:text-[50px] lg:tracking-[2px]">
								<?php echo esc_html( $destination ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $venue || $date ) : ?>
					<div class="flex flex-col items-center gap-1.5">
						<?php if ( $venue ) : ?>
							<p class="font-sans text-[18px] uppercase leading-[1.2] tracking-[-0.44px] md:text-[20px] lg:text-[20px]">
								<?php echo esc_html( $venue ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $date ) : ?>
							<p class="font-sans text-[18px] leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[21px]">
								<?php echo esc_html( $date ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_media || $caption || ! empty( $caption_link['url'] ) ) : ?>
			<div class="relative w-full overflow-hidden border-2 border-champagne">
				<?php if ( $has_media ) : ?>
					<img
						src="<?php echo esc_url( $image_url ); ?>"
						alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
						class="aspect-[4/3] w-full object-cover md:aspect-[1053/702]"
					/>
					<div class="pointer-events-none absolute inset-0 hidden bg-gradient-to-b from-transparent from-[70%] to-black/80 md:block" aria-hidden="true"></div>
				<?php endif; ?>

				<?php if ( $caption || ! empty( $caption_link['url'] ) ) : ?>
					<div class="flex flex-col gap-1.5 bg-night px-5 py-5 md:absolute md:inset-x-8 md:bottom-8 md:max-w-[877px] md:bg-transparent md:px-0 md:py-0 lg:inset-x-[37px] lg:bottom-[70px]">
						<?php if ( $caption ) : ?>
							<p class="font-display text-[20px] leading-[1.2] tracking-[-0.28px] text-champagne md:text-[24px] lg:text-[22px]">
								<?php echo esc_html( $caption ); ?>
							</p>
						<?php endif; ?>
						<?php if ( ! empty( $caption_link['url'] ) ) : ?>
							<?php gbp_the_link( $caption_link, 'font-sans text-[17px] font-light leading-[1.2] tracking-[-0.57px] text-white underline underline-offset-[6px] md:text-[19px]' ); ?>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<?php gbp_the_button( $button, 'night' ); ?>
		<?php endif; ?>
	</div>
</section>
