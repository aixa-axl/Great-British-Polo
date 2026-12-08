<?php
/**
 * Layout: framed_hero
 * Coloured page frame with an inset photograph and bottom-left copy.
 */

$image      = get_sub_field( 'image' );
$title      = get_sub_field( 'title' );
$subtitle   = get_sub_field( 'subtitle' );
$text       = get_sub_field( 'text' );
$background = get_sub_field( 'background' );
$url        = gbp_image_url( $image );

$backgrounds = array(
	'night'  => 'bg-night',
	'saddle' => 'bg-saddle',
	'forest' => 'bg-forest',
	'sage'   => 'bg-sage',
);

if ( ! isset( $backgrounds[ $background ] ) ) {
	$background = 'night';
}

if ( ! $url && ! $title && ! $subtitle && ! $text ) {
	return;
}
?>
<section class="px-5 pb-10 pt-28 text-white md:px-8 md:pb-12 md:pt-36 lg:px-[60px] lg:pb-[60px] lg:pt-[187px] <?php echo esc_attr( $backgrounds[ $background ] ); ?>">
	<div class="relative mx-auto flex min-h-[360px] w-full max-w-[1160px] flex-col items-start justify-end overflow-hidden p-5 md:min-h-[440px] md:p-8 lg:h-[561px] lg:min-h-0 lg:p-10">
		<?php if ( $url ) : ?>
			<img
				src="<?php echo esc_url( $url ); ?>"
				alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
				class="absolute inset-0 h-full w-full object-cover object-center"
			/>
			<div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent from-[35%] to-black/60 to-[80%]" aria-hidden="true"></div>
		<?php endif; ?>

		<?php if ( $title || $subtitle || $text ) : ?>
			<div class="relative flex w-full max-w-[1088px] flex-col items-start gap-2 md:gap-2.5 lg:gap-3">
				<?php if ( $title ) : ?>
					<h1 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
						<?php echo esc_html( $title ); ?>
					</h1>
				<?php endif; ?>

				<?php if ( $subtitle ) : ?>
					<p class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[30px] lg:tracking-[-0.3px]">
						<?php echo nl2br( esc_html( $subtitle ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="w-full font-sans text-[16px] leading-[1.3] md:text-[18px] lg:text-[20px]">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
