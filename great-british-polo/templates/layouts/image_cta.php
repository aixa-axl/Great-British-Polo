<?php
/**
 * Layout: image_cta
 * Full-bleed photograph with a centred night message panel and text link.
 */

$image   = get_sub_field( 'image' );
$heading = get_sub_field( 'heading' );
$link    = get_sub_field( 'link' );
$url     = gbp_image_url( $image );

if ( ! $url && ! $heading && empty( $link['url'] ) ) {
	return;
}
?>
<section class="relative flex min-h-[360px] items-center justify-center overflow-hidden bg-night px-5 py-16 md:min-h-[480px] md:px-8 md:py-24 lg:min-h-[709px] lg:px-10 lg:py-[200px]">
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center"
		/>
	<?php endif; ?>

	<?php if ( $heading || ! empty( $link['url'] ) ) : ?>
		<div class="relative flex w-full max-w-[780px] flex-col items-center gap-6 border-[3px] border-white bg-night px-6 py-10 text-white md:gap-7 md:px-12 md:py-16 lg:gap-8 lg:px-[100px] lg:py-[100px]">
			<?php if ( $heading ) : ?>
				<h2 class="w-full max-w-[580px] text-center font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
					<?php echo esc_html( $heading ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( ! empty( $link['url'] ) ) : ?>
				<a
					href="<?php echo esc_url( $link['url'] ); ?>"
					class="text-center font-sans text-[16px] font-bold leading-[1.2] tracking-[-0.48px] text-white underline decoration-solid underline-offset-[3px] md:text-[18px] md:tracking-[-0.54px] lg:text-[19px] lg:tracking-[-0.57px]"
					<?php echo ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener noreferrer"' : ''; ?>
				>
					<?php echo esc_html( ! empty( $link['title'] ) ? $link['title'] : $link['url'] ); ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
