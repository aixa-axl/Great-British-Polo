<?php
/**
 * Layout: hero_image
 * Full-bleed photograph with centred title and supporting lines.
 */

$image = get_sub_field( 'image' );
$title = get_sub_field( 'title' );
$text  = get_sub_field( 'text' );
$url   = gbp_image_url( $image );

if ( ! $url && ! $title && ! $text ) {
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

	<div class="relative flex min-h-[320px] w-full max-w-[1000px] flex-col items-center justify-center gap-2 py-10 md:min-h-[400px] md:gap-2.5 md:py-12 lg:min-h-0 lg:gap-[9px] lg:py-0">
		<?php if ( $title ) : ?>
			<h1 class="font-display text-[28px] leading-[1.2] tracking-[-0.28px] [text-shadow:0_4px_4px_rgba(0,0,0,0.25)] md:text-[36px] md:tracking-[-0.36px] lg:text-[45px] lg:tracking-[-0.45px]">
				<?php echo esc_html( $title ); ?>
			</h1>
		<?php endif; ?>

		<?php if ( $text ) : ?>
			<div class="font-display text-[18px] leading-[1.2] tracking-[-0.18px] [text-shadow:0_4px_2px_rgba(0,0,0,0.25)] md:text-[22px] md:tracking-[-0.22px] lg:text-[28px] lg:tracking-[-0.28px]">
				<?php echo wp_kses_post( nl2br( esc_html( $text ) ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
