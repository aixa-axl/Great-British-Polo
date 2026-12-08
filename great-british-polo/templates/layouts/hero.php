<?php
/**
 * Layout: hero
 *
 * Full-bleed video. Placeholder image is an ACF field only — nothing is hardcoded.
 */

$video       = get_sub_field( 'video' );
$placeholder = get_sub_field( 'placeholder' );
$heading     = get_sub_field( 'heading' );
$text        = get_sub_field( 'text' );

$video_url = '';
if ( is_array( $video ) && ! empty( $video['url'] ) ) {
	$video_url = $video['url'];
} elseif ( is_numeric( $video ) ) {
	$video_url = (string) wp_get_attachment_url( (int) $video );
}

$poster_url = gbp_image_url( $placeholder );
$poster_alt = gbp_image_alt( $placeholder );
$has_copy   = $heading || $text;

if ( ! $video_url && ! $poster_url ) {
	return;
}
?>
<section class="relative w-full overflow-hidden bg-night" aria-label="<?php echo esc_attr__( 'Hero', 'great-british-polo' ); ?>">
	<div class="relative h-[70svh] min-h-[420px] w-full md:h-[65svh] md:min-h-[520px] lg:h-[min(741px,85svh)] lg:min-h-[640px]">
		<?php if ( $video_url ) : ?>
			<video
				class="absolute inset-0 h-full w-full object-cover object-center"
				autoplay
				muted
				loop
				playsinline
				<?php echo $poster_url ? 'poster="' . esc_url( $poster_url ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $video_url ); ?>" <?php echo ! empty( $video['mime_type'] ) ? 'type="' . esc_attr( $video['mime_type'] ) . '"' : ''; ?> />
			</video>
		<?php else : ?>
			<img
				src="<?php echo esc_url( $poster_url ); ?>"
				alt="<?php echo esc_attr( $poster_alt ); ?>"
				class="absolute inset-0 h-full w-full object-cover object-center"
			/>
		<?php endif; ?>

		<?php if ( $has_copy ) : ?>
			<div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/55 to-transparent" aria-hidden="true"></div>
			<div class="absolute bottom-8 left-5 z-10 max-w-[min(100%,640px)] pr-5 text-white md:bottom-12 md:left-8 md:pr-8 lg:bottom-[60px] lg:left-[60px] lg:pr-[60px]">
				<div class="flex flex-col gap-1.5 md:gap-2">
					<?php if ( $heading ) : ?>
						<h1 class="font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[40px] lg:tracking-[-0.4px]">
							<?php echo esc_html( $heading ); ?>
						</h1>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<p class="font-display text-[18px] leading-[1.2] tracking-[-0.18px] md:text-[22px] md:tracking-[-0.22px] lg:text-[28px] lg:tracking-[-0.28px]">
							<?php echo nl2br( esc_html( $text ) ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
