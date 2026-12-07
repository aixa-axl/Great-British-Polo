<?php
/**
 * Layout: centered_content
 * Centred heading, body copy, and optional mark/logo.
 */

$heading = get_sub_field( 'heading' );
$body    = get_sub_field( 'body' );
$mark    = get_sub_field( 'mark' );
$mark_url = gbp_image_url( $mark );

if ( ! $heading && ! $body && ! $mark_url ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:px-9 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[640px] flex-col items-center gap-8 text-center md:gap-9 lg:gap-10">
		<?php if ( $heading || $body ) : ?>
			<div class="flex w-full flex-col items-center gap-5 md:gap-6">
				<?php if ( $heading ) : ?>
					<h2 class="font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[40px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $body ) : ?>
					<div class="gbp-prose w-full font-sans text-[18px] leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[21px] [&_p+_p]:mt-6">
						<?php echo wp_kses_post( $body ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $mark_url ) : ?>
			<img
				src="<?php echo esc_url( $mark_url ); ?>"
				alt="<?php echo esc_attr( gbp_image_alt( $mark ) ); ?>"
				class="h-auto w-full max-w-[182px] object-contain"
			/>
		<?php endif; ?>
	</div>
</section>
