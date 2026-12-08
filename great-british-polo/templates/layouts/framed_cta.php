<?php
/**
 * Layout: framed_cta
 * Coloured band with a white-bordered centred CTA panel.
 */

$heading    = get_sub_field( 'heading' );
$text       = get_sub_field( 'text' );
$button     = get_sub_field( 'button' );
$background = get_sub_field( 'background' );

$backgrounds = array(
	'night'  => 'bg-night',
	'saddle' => 'bg-saddle',
	'forest' => 'bg-forest',
	'sage'   => 'bg-sage',
);

if ( ! isset( $backgrounds[ $background ] ) ) {
	$background = 'night';
}

if ( ! $heading && ! $text && empty( $button['url'] ) ) {
	return;
}
?>
<section class="px-5 py-16 text-white md:px-8 md:py-24 lg:px-[170px] lg:py-[200px] <?php echo esc_attr( $backgrounds[ $background ] ); ?>">
	<div class="mx-auto flex w-full max-w-[932px] flex-col items-center gap-10 border-[3px] border-white px-6 py-12 md:gap-12 md:px-12 md:py-16 lg:gap-[58px] lg:px-[60px] lg:py-[100px]">
		<?php if ( $heading || $text ) : ?>
			<div class="flex w-full flex-col items-center gap-3 text-center md:gap-4">
				<?php if ( $heading ) : ?>
					<h2 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $text ) : ?>
					<p class="w-full font-sans text-[17px] font-normal leading-[1.2] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[20px] lg:tracking-[-0.6px]">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<?php gbp_the_button( $button, $background ); ?>
		<?php endif; ?>
	</div>
</section>
