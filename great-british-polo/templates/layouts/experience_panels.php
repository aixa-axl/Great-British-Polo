<?php
/**
 * Layout: experience_panels
 * 2x2 image cards plus a full-bleed statement image.
 */

$cards              = get_sub_field( 'cards' );
$statement_image    = get_sub_field( 'statement_image' );
$statement_heading  = get_sub_field( 'statement_heading' );
$statement_url      = gbp_image_url( $statement_image );
$has_cards          = is_array( $cards ) && $cards;

if ( ! $has_cards && ! $statement_url && ! $statement_heading ) {
	return;
}
?>
<section class="bg-night">
	<?php if ( $has_cards ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2">
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$image = isset( $card['image'] ) ? $card['image'] : null;
				$title = isset( $card['title'] ) ? $card['title'] : '';
				$text  = isset( $card['text'] ) ? $card['text'] : '';
				$url   = gbp_image_url( $image );

				if ( ! $url && ! $title && ! $text ) {
					continue;
				}
				?>
				<article class="relative min-h-[420px] overflow-hidden bg-night md:min-h-[520px] lg:min-h-[620px]">
					<?php if ( $url ) : ?>
						<img
							src="<?php echo esc_url( $url ); ?>"
							alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
							class="absolute inset-0 h-full w-full object-cover"
						/>
					<?php endif; ?>
					<div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent from-50% to-black" aria-hidden="true"></div>
					<div class="absolute inset-x-5 bottom-8 flex flex-col items-center gap-3 text-center text-champagne md:inset-x-8 md:bottom-10 md:gap-4 lg:bottom-16">
						<?php if ( $title ) : ?>
							<h3 class="font-display text-[28px] leading-[1.3] md:text-[30px] lg:text-[34px]">
								<?php echo esc_html( $title ); ?>
							</h3>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="max-w-[454px] font-sans text-[15px] leading-[1.3] md:text-[16px]">
								<?php echo esc_html( $text ); ?>
							</p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $statement_url || $statement_heading ) : ?>
		<div class="relative min-h-[360px] w-full overflow-hidden bg-night md:min-h-[520px] lg:min-h-[836px]">
			<?php if ( $statement_url ) : ?>
				<img
					src="<?php echo esc_url( $statement_url ); ?>"
					alt="<?php echo esc_attr( gbp_image_alt( $statement_image ) ); ?>"
					class="absolute inset-0 h-full w-full object-cover object-center"
				/>
			<?php endif; ?>
			<?php if ( $statement_heading ) : ?>
				<h2 class="relative max-w-[1112px] px-5 pt-10 font-display text-[26px] leading-[1.2] tracking-[-0.4px] text-champagne md:px-10 md:pt-14 md:text-[32px] lg:px-[84px] lg:pt-20 lg:text-[40px]">
					<?php echo nl2br( esc_html( $statement_heading ) ); ?>
				</h2>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
