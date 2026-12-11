<?php
/**
 * Layout: intro
 * Centred title, subtitle, body, optional logo, and coloured button.
 */

$title        = get_sub_field( 'title' );
$subtitle     = get_sub_field( 'subtitle' );
$body         = get_sub_field( 'body' );
$logo         = get_sub_field( 'logo' );
$button       = get_sub_field( 'button' );
$button_style = get_sub_field( 'button_style' );
$logo_url     = gbp_image_url( $logo );

$allowed_styles = array( 'night', 'saddle', 'forest' );
if ( ! in_array( $button_style, $allowed_styles, true ) ) {
	$button_style = 'night';
}

if ( ! $title && ! $subtitle && ! $body && ! $logo_url && empty( $button['url'] ) ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[636px] flex-col items-center gap-10 text-center md:gap-12 lg:gap-[69px]">
		<div class="flex w-full flex-col items-center gap-6 md:gap-8 lg:gap-10">
			<div class="flex w-full flex-col items-center gap-6 md:gap-8 lg:gap-[38px]">
				<?php if ( $title || $subtitle ) : ?>
					<div class="flex w-full flex-col items-center gap-1.5">
						<?php if ( $title ) : ?>
							<h2 class="font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
								<?php echo esc_html( $title ); ?>
							</h2>
						<?php endif; ?>
						<?php if ( $subtitle ) : ?>
							<p class="font-display text-[20px] leading-[1.1] tracking-[-0.72px] md:text-[22px] lg:text-[20px]">
								<?php echo nl2br( esc_html( $subtitle ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $body ) : ?>
					<div class="gbp-prose w-full max-w-[592px] font-sans text-[18px] font-light leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[20px] [&_strong]:font-bold [&_b]:font-bold">
						<?php echo wp_kses_post( $body ); ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $logo_url ) : ?>
				<img
					src="<?php echo esc_url( $logo_url ); ?>"
					alt="<?php echo esc_attr( gbp_image_alt( $logo ) ); ?>"
					class="h-auto w-full max-w-[96px] object-contain md:max-w-[120px]"
				/>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<?php gbp_the_button( $button, $button_style ); ?>
		<?php endif; ?>
	</div>
</section>
