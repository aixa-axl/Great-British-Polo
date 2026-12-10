<?php
/**
 * Layout: partnership_panel
 * Coloured panel with image, copy, text link, then partner logos.
 */

$image      = get_sub_field( 'image' );
$heading    = get_sub_field( 'heading' );
$tagline    = get_sub_field( 'tagline' );
$body       = get_sub_field( 'body' );
$body_2     = get_sub_field( 'body_secondary' );
$link       = get_sub_field( 'link' );
$logos      = get_sub_field( 'logos' );
$background = get_sub_field( 'background' );

$image_url = gbp_image_url( $image );
$has_logos = is_array( $logos ) && $logos;
$has_copy  = $heading || $tagline || $body || $body_2 || ! empty( $link['url'] );

$panel_backgrounds = array(
	'forest' => 'bg-forest',
	'saddle' => 'bg-saddle',
);
$panel_bg = isset( $panel_backgrounds[ $background ] ) ? $panel_backgrounds[ $background ] : $panel_backgrounds['forest'];

if ( ! $image_url && ! $has_copy && ! $has_logos ) {
	return;
}
?>
<section class="bg-white px-5 py-10 md:px-8 md:py-12 lg:px-[60px] lg:py-[60px]">
	<div class="mx-auto flex w-full max-w-[1280px] flex-col items-center gap-10 md:gap-12 lg:gap-[60px]">
		<?php if ( $image_url || $has_copy ) : ?>
			<div class="grid w-full items-center gap-8 px-5 py-8 text-champagne md:gap-10 md:px-8 md:py-10 lg:grid-cols-[minmax(0,504px)_minmax(0,1fr)] lg:gap-[72px] lg:px-[60px] lg:py-[52px] <?php echo esc_attr( $panel_bg ); ?>">
				<?php if ( $image_url ) : ?>
					<img
						src="<?php echo esc_url( $image_url ); ?>"
						alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
						class="aspect-square h-auto w-full max-h-[476px] object-cover lg:aspect-auto lg:h-[476px]"
					/>
				<?php endif; ?>

				<?php if ( $has_copy ) : ?>
					<div class="flex w-full max-w-[432px] flex-col gap-5 lg:gap-[21px]">
						<?php if ( $heading || $tagline ) : ?>
							<div class="flex flex-col gap-3">
								<?php if ( $heading ) : ?>
									<h2 class="font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
										<?php echo esc_html( $heading ); ?>
									</h2>
								<?php endif; ?>
								<?php if ( $tagline ) : ?>
									<p class="font-sans text-[16px] uppercase leading-[1.3] md:text-[17px] lg:text-[20px]">
										<?php echo esc_html( $tagline ); ?>
									</p>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<div class="flex flex-col gap-6 md:gap-8 lg:gap-[37px]">
							<?php if ( $body ) : ?>
								<p class="font-sans text-[18px] leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[20px]">
									<?php echo esc_html( $body ); ?>
								</p>
							<?php endif; ?>
							<?php if ( $body_2 ) : ?>
								<p class="font-sans text-[18px] leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[20px]">
									<?php echo esc_html( $body_2 ); ?>
								</p>
							<?php endif; ?>
							<?php if ( ! empty( $link['url'] ) ) : ?>
								<?php gbp_the_link( $link, 'font-sans text-[17px] font-light leading-[1.2] tracking-[-0.57px] text-champagne underline underline-offset-[6px] md:text-[18px] lg:text-[19px]' ); ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_logos ) : ?>
			<ul class="m-0 flex list-none flex-wrap items-center justify-center gap-x-12 gap-y-8 p-0 md:gap-x-16 lg:gap-x-[109px]">
				<?php foreach ( $logos as $logo ) : ?>
					<?php
					$logo_image = isset( $logo['image'] ) ? $logo['image'] : null;
					$logo_url   = gbp_image_url( $logo_image );
					$logo_name  = isset( $logo['name'] ) ? $logo['name'] : '';
					$logo_link  = isset( $logo['link'] ) ? $logo['link'] : null;

					if ( ! $logo_url ) {
						continue;
					}

					$img = sprintf(
						'<img src="%s" alt="%s" class="h-auto max-h-[93px] w-auto max-w-[160px] object-contain md:max-w-[189px] lg:max-w-[234px]" />',
						esc_url( $logo_url ),
						esc_attr( $logo_name ? $logo_name : gbp_image_alt( $logo_image ) )
					);
					?>
					<li>
						<?php if ( ! empty( $logo_link['url'] ) ) : ?>
							<a href="<?php echo esc_url( $logo_link['url'] ); ?>" class="inline-block" <?php echo ! empty( $logo_link['target'] ) ? 'target="' . esc_attr( $logo_link['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
								<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php else : ?>
							<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
