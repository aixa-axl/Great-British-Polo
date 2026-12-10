<?php
/**
 * Layout: instagram_feed
 * Heading plus Smash Balloon Instagram Feed shortcode.
 */

$heading   = get_sub_field( 'heading' );
$shortcode = trim( (string) get_sub_field( 'shortcode' ) );
$has_feed  = false;
$tag       = '';

if ( $shortcode && shortcode_exists( 'instagram-feed' ) && preg_match( '/\[instagram-feed[^\]]*\]/i', $shortcode, $matches ) ) {
	$tag      = $matches[0];
	$has_feed = true;
}

if ( ! $heading && ! $has_feed ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:px-[69px] lg:py-[75px]">
	<div class="mx-auto flex w-full max-w-[1146px] flex-col items-center gap-10 md:gap-12 lg:gap-[50px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full max-w-[1040px] text-center font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $has_feed ) : ?>
			<div class="gbp-instagram w-full">
				<?php echo do_shortcode( $tag ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
