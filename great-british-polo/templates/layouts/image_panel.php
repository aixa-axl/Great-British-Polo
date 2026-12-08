<?php
/**
 * Layout: image_panel
 * Full-bleed photograph with a centred white message panel.
 */

$image   = get_sub_field( 'image' );
$heading = get_sub_field( 'heading' );
$intro   = get_sub_field( 'intro' );
$body    = get_sub_field( 'body' );
$closing = get_sub_field( 'closing' );
$url     = gbp_image_url( $image );

if ( ! $url && ! $heading && ! $intro && ! $body && ! $closing ) {
	return;
}
?>
<section class="relative flex min-h-[420px] items-center justify-center overflow-hidden bg-champagne px-5 py-16 md:min-h-[560px] md:px-8 md:py-24 lg:min-h-[862px] lg:px-10 lg:py-[200px]">
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center"
		/>
	<?php endif; ?>

	<?php if ( $heading || $intro || $body || $closing ) : ?>
		<div class="relative flex w-full max-w-[844px] flex-col items-center gap-6 bg-white px-6 py-10 text-center text-night md:gap-7 md:px-10 md:py-12 lg:gap-8 lg:p-[60px]">
			<?php if ( $heading ) : ?>
				<h2 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[40px] lg:tracking-[-0.4px]">
					<?php echo nl2br( esc_html( $heading ) ); ?>
				</h2>
			<?php endif; ?>

			<?php if ( $intro ) : ?>
				<div class="gbp-prose w-full font-sans text-[17px] leading-[1.2] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[21px] lg:tracking-[-0.63px] [&_b]:font-bold [&_strong]:font-bold">
					<?php echo wp_kses_post( $intro ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $body ) : ?>
				<div class="gbp-prose w-full max-w-[486px] font-sans text-[17px] leading-[1.2] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[21px] lg:tracking-[-0.63px] [&_b]:font-bold [&_strong]:font-bold">
					<?php echo wp_kses_post( $body ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $closing ) : ?>
				<div class="gbp-prose w-full max-w-[566px] font-sans text-[17px] leading-[1.2] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[21px] lg:tracking-[-0.63px] [&_b]:font-bold [&_strong]:font-bold">
					<?php echo wp_kses_post( $closing ); ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
