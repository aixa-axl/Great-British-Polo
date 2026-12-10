<?php
/**
 * Layout: featured_events
 * Stacked destination panels with bordered image, caption, and link.
 */

$items     = get_sub_field( 'items' );
$has_items = is_array( $items ) && $items;

if ( ! $has_items ) {
	return;
}

$backgrounds = array(
	'night'  => 'bg-night',
	'saddle' => 'bg-saddle',
	'forest' => 'bg-forest',
);
?>
<section class="bg-night" aria-label="<?php echo esc_attr__( 'Featured events', 'great-british-polo' ); ?>">
	<?php foreach ( $items as $item ) : ?>
		<?php
		$label        = isset( $item['label'] ) ? $item['label'] : '';
		$destination  = isset( $item['destination'] ) ? $item['destination'] : '';
		$venue        = isset( $item['venue'] ) ? $item['venue'] : '';
		$date         = isset( $item['date'] ) ? $item['date'] : '';
		$image        = isset( $item['image'] ) ? $item['image'] : null;
		$caption      = isset( $item['caption'] ) ? $item['caption'] : '';
		$caption_link = isset( $item['caption_link'] ) ? $item['caption_link'] : null;
		$button       = isset( $item['button'] ) ? $item['button'] : null;
		$background   = isset( $item['background'] ) ? $item['background'] : 'night';
		$image_url    = gbp_image_url( $image );
		$panel_bg     = isset( $backgrounds[ $background ] ) ? $backgrounds[ $background ] : $backgrounds['night'];
		$btn_style    = isset( $backgrounds[ $background ] ) ? $background : 'night';

		if ( ! $label && ! $destination && ! $venue && ! $date && ! $image_url && ! $caption && empty( $caption_link['url'] ) && empty( $button['url'] ) ) {
			continue;
		}
		?>
		<article class="px-5 py-16 text-champagne md:px-8 md:py-20 lg:px-10 lg:py-[100px] <?php echo esc_attr( $panel_bg ); ?>">
			<div class="mx-auto flex w-full max-w-[1053px] flex-col items-center gap-10 md:gap-12 lg:gap-[69px]">
				<?php if ( $label || $destination || $venue || $date ) : ?>
					<div class="flex w-full max-w-[520px] flex-col items-center gap-4 text-center md:gap-5 lg:gap-[19px]">
						<?php if ( $label ) : ?>
							<p class="font-sans text-[18px] font-bold uppercase leading-[1.2] tracking-[-0.44px] md:text-[20px] lg:text-[22px]">
								<?php echo esc_html( $label ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $destination ) : ?>
							<h2 class="font-display text-[36px] uppercase leading-[1.2] tracking-[1.5px] md:text-[48px] md:tracking-[2px] lg:text-[50px] lg:tracking-[2px]">
								<?php echo esc_html( $destination ); ?>
							</h2>
						<?php endif; ?>

						<?php if ( $venue || $date ) : ?>
							<div class="flex flex-col items-center gap-1.5">
								<?php if ( $venue ) : ?>
									<p class="font-sans text-[18px] uppercase leading-[1.2] tracking-[-0.44px] md:text-[20px] lg:text-[20px]">
										<?php echo esc_html( $venue ); ?>
									</p>
								<?php endif; ?>
								<?php if ( $date ) : ?>
									<p class="font-sans text-[18px] font-light leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[20px]">
										<?php echo esc_html( $date ); ?>
									</p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $image_url || $caption || ! empty( $caption_link['url'] ) ) : ?>
					<div class="relative w-full overflow-hidden border-2 border-champagne">
						<?php if ( $image_url ) : ?>
							<img
								src="<?php echo esc_url( $image_url ); ?>"
								alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
								class="aspect-[4/3] w-full object-cover md:aspect-[1053/702]"
							/>
							<div class="pointer-events-none absolute inset-0 hidden bg-gradient-to-b from-transparent from-[70%] to-black/80 md:block" aria-hidden="true"></div>
						<?php endif; ?>

						<?php if ( $caption || ! empty( $caption_link['url'] ) ) : ?>
							<div class="flex flex-col gap-1.5 px-5 py-5 md:absolute md:inset-x-8 md:bottom-8 md:max-w-[877px] md:bg-transparent md:px-0 md:py-0 lg:inset-x-[37px] lg:bottom-[40px] <?php echo esc_attr( $panel_bg ); ?> md:bg-transparent">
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
					<?php gbp_the_button( $button, $btn_style ); ?>
				<?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>
</section>
