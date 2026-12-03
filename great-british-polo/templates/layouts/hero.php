<?php
/**
 * Layout: hero
 *
 * Full-bleed video. Placeholder image is an ACF field only — nothing is hardcoded.
 */

$video       = get_sub_field( 'video' );
$placeholder = get_sub_field( 'placeholder' );

$video_url = '';
if ( is_array( $video ) && ! empty( $video['url'] ) ) {
	$video_url = $video['url'];
} elseif ( is_numeric( $video ) ) {
	$video_url = (string) wp_get_attachment_url( (int) $video );
}

$poster_url = gbp_image_url( $placeholder );
$poster_alt = gbp_image_alt( $placeholder );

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
	</div>
</section>
