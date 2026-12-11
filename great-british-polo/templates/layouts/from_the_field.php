<?php
/**
 * Layout: from_the_field
 * Heading plus stacked image/copy cards with night, saddle, forest, or sage backgrounds.
 */

$heading = get_sub_field( 'heading' );
$logos   = get_sub_field( 'logos' );
$items   = get_sub_field( 'items' );

$has_items = is_array( $items ) && $items;
$has_logos = is_array( $logos ) && $logos;

if ( ! $heading && ! $has_logos && ! $has_items ) {
	return;
}

$backgrounds = array(
	'night'  => 'bg-night',
	'saddle' => 'bg-saddle',
	'forest' => 'bg-forest',
	'sage'   => 'bg-sage',
);
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:px-[100px] lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1280px] flex-col items-center gap-10 md:gap-12 lg:gap-[53px]">
		<?php if ( $heading || $has_logos ) : ?>
			<div class="flex w-full flex-col items-center gap-8 md:gap-9 lg:gap-10">
				<?php if ( $heading ) : ?>
					<h2 class="text-center font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $has_logos ) : ?>
					<div class="flex w-full flex-wrap items-center justify-center gap-10 md:gap-16 lg:gap-[109px]">
						<?php foreach ( $logos as $logo ) : ?>
							<?php
							$logo_url = gbp_image_url( $logo );
							if ( ! $logo_url ) {
								continue;
							}
							?>
							<img
								src="<?php echo esc_url( $logo_url ); ?>"
								alt="<?php echo esc_attr( gbp_image_alt( $logo ) ); ?>"
								class="h-auto max-h-[64px] w-auto max-w-[160px] object-contain md:max-h-[80px] md:max-w-[200px] lg:max-h-[96px] lg:max-w-[234px]"
							/>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_items ) : ?>
			<div class="mx-auto flex w-full max-w-[1000px] flex-col gap-10 md:gap-12 lg:gap-[53px]">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$image      = isset( $item['image'] ) ? $item['image'] : null;
					$logo       = isset( $item['logo'] ) ? $item['logo'] : null;
					$title      = isset( $item['title'] ) ? $item['title'] : '';
					$subtitle   = isset( $item['subtitle'] ) ? $item['subtitle'] : '';
					$text       = isset( $item['text'] ) ? $item['text'] : '';
					$button        = isset( $item['button'] ) ? $item['button'] : null;
					$button_format = isset( $item['button_format'] ) ? $item['button_format'] : 'button';
					$background    = isset( $item['background'] ) ? $item['background'] : 'night';
					$image_url     = gbp_image_url( $image );
					$logo_url      = gbp_image_url( $logo );
					$panel_bg      = isset( $backgrounds[ $background ] ) ? $backgrounds[ $background ] : $backgrounds['night'];
					$btn_style     = isset( $backgrounds[ $background ] ) ? $background : 'night';
					$has_copy      = $logo_url || $title || $subtitle || $text || ! empty( $button['url'] );

					if ( ! $image_url && ! $has_copy ) {
						continue;
					}

					$image_class = $logo_url
						? 'aspect-square h-auto w-full object-cover lg:aspect-auto lg:h-full lg:w-full lg:min-h-0'
						: 'aspect-[372/351] h-auto w-full object-cover lg:aspect-auto lg:h-full lg:w-full lg:min-h-0';
					?>
					<article class="grid w-full grid-cols-1 gap-8 px-5 py-8 text-champagne md:gap-10 md:px-8 md:py-10 lg:h-[471px] lg:grid-cols-2 lg:items-stretch lg:gap-8 lg:overflow-hidden lg:p-8 <?php echo esc_attr( $panel_bg ); ?>">
						<?php if ( $image_url ) : ?>
							<img
								src="<?php echo esc_url( $image_url ); ?>"
								alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
								class="<?php echo esc_attr( $image_class ); ?>"
							/>
						<?php endif; ?>

						<?php if ( $has_copy ) : ?>
							<div class="flex w-full flex-col items-start justify-center gap-4 md:gap-5 lg:min-h-0 lg:gap-[21px]">
								<?php if ( $logo_url ) : ?>
									<img
										src="<?php echo esc_url( $logo_url ); ?>"
										alt="<?php echo esc_attr( gbp_image_alt( $logo ) ); ?>"
										class="h-[26px] w-auto max-w-[319px] object-contain object-left"
									/>
								<?php endif; ?>

								<?php if ( $title ) : ?>
									<h3 class="font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px] <?php echo $logo_url ? '' : 'uppercase'; ?>">
										<?php echo nl2br( esc_html( $title ) ); ?>
									</h3>
								<?php endif; ?>

								<?php if ( $subtitle ) : ?>
									<p class="font-sans text-[18px] leading-[1.2] tracking-[-0.54px] md:text-[19px] md:tracking-[-0.57px] lg:text-[20px] lg:tracking-[-0.6px]">
										<?php echo esc_html( $subtitle ); ?>
									</p>
								<?php endif; ?>

								<?php if ( $text ) : ?>
									<p class="font-sans text-[18px] leading-[1.2] tracking-[-0.54px] md:text-[19px] md:tracking-[-0.57px] lg:text-[20px] lg:tracking-[-0.6px]">
										<?php echo nl2br( esc_html( $text ) ); ?>
									</p>
								<?php endif; ?>

								<?php if ( ! empty( $button['url'] ) ) : ?>
									<?php if ( 'link' === $button_format ) : ?>
										<?php
										gbp_the_link(
											$button,
											'font-sans text-[16px] font-light leading-[1.2] tracking-[-0.48px] text-champagne underline decoration-solid underline-offset-[6px] md:text-[18px] md:tracking-[-0.54px] lg:text-[19px] lg:tracking-[-0.57px]'
										);
										?>
									<?php else : ?>
										<?php gbp_the_button( $button, $btn_style ); ?>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
