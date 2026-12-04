<?php
/**
 * Layout: hero_image
 * Full-bleed photograph with optional logo, centred title, and supporting lines.
 */

$image     = get_sub_field( 'image' );
$logo      = get_sub_field( 'logo' );
$title     = get_sub_field( 'title' );
$text      = get_sub_field( 'text' );
$url       = gbp_image_url( $image );
$logo_url  = gbp_image_url( $logo );

if ( ! $url && ! $logo_url && ! $title && ! $text ) {
	return;
}
?>
<section
	class="relative flex w-full items-center justify-center overflow-hidden bg-saddle px-5 pb-16 pt-28 text-center text-champagne md:px-10 md:pb-20 md:pt-36 lg:min-h-[min(741px,85svh)] lg:px-[120px] lg:pb-[100px] lg:pt-[227px]"
	aria-label="<?php echo esc_attr__( 'Hero', 'great-british-polo' ); ?>"
>
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center opacity-[0.72]"
		/>
	<?php endif; ?>

	<div class="relative flex min-h-[320px] w-full max-w-[1152px] flex-col items-center justify-center py-10 md:min-h-[400px] md:py-12 lg:min-h-0 lg:py-0">
		<?php if ( $logo_url ) : ?>
			<img
				src="<?php echo esc_url( $logo_url ); ?>"
				alt="<?php echo esc_attr( gbp_image_alt( $logo ) ); ?>"
				class="mb-6 h-[100px] w-auto max-w-[140px] object-contain md:mb-8 md:h-[140px] md:max-w-[180px] lg:mb-[45px] lg:h-[184px] lg:max-w-[184px]"
			/>
		<?php endif; ?>

		<div class="flex w-full flex-col items-center gap-2 md:gap-2.5 lg:gap-[9px]">
			<?php if ( $title ) : ?>
				<h1 class="font-display text-[28px] leading-[1.2] tracking-[-0.28px] [text-shadow:0_4px_4px_rgba(0,0,0,0.25)] md:text-[36px] md:tracking-[-0.36px] lg:text-[45px] lg:tracking-[-0.45px]">
					<?php echo esc_html( $title ); ?>
				</h1>
			<?php endif; ?>

			<?php if ( $text ) : ?>
				<div class="font-display text-[18px] leading-[1.2] tracking-[-0.18px] [text-shadow:0_4px_2px_rgba(0,0,0,0.25)] md:text-[24px] md:tracking-[-0.24px] lg:text-[33px] lg:tracking-[-0.33px]">
					<?php echo wp_kses_post( nl2br( esc_html( $text ) ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
