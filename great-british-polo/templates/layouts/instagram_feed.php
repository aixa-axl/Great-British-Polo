<?php
/**
 * Layout: instagram_feed
 * Heading + Instagram button row, then Smash Balloon feed shortcode.
 */

$heading   = get_sub_field( 'heading' );
$button    = get_sub_field( 'button' );
$shortcode = trim( (string) get_sub_field( 'shortcode' ) );
$has_button = ! empty( $button['url'] );
$has_feed   = false;
$tag        = '';

if ( $shortcode && shortcode_exists( 'instagram-feed' ) && preg_match( '/\[instagram-feed[^\]]*\]/i', $shortcode, $matches ) ) {
	$tag      = $matches[0];
	$has_feed = true;
}

if ( ! $heading && ! $has_button && ! $has_feed ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:px-[60px] lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 md:gap-12 lg:gap-[60px]">
		<?php if ( $heading || $has_button ) : ?>
			<div class="flex w-full flex-col items-center gap-6 text-center lg:flex-row lg:items-center lg:justify-between lg:gap-8 lg:text-left">
				<?php if ( $heading ) : ?>
					<h2 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:w-auto lg:max-w-[min(100%,720px)] lg:text-[35px] lg:tracking-[-0.35px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( $has_button ) : ?>
					<div class="shrink-0">
						<?php gbp_the_button( $button, 'night' ); ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_feed ) : ?>
			<div class="gbp-instagram w-full">
				<?php echo do_shortcode( $tag ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
