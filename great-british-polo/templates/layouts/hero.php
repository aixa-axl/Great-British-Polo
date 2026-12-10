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
	<?php
	/*
	 * Mobile: tall portrait frame (90svh). Video stays full-width at the top so the
	 * baked-in logo is not side-cropped; remaining height is night for overlay copy.
	 * Desktop: full-bleed cover.
	 */
	?>
	<div class="relative flex h-[90svh] min-h-[520px] w-full flex-col md:block md:h-[100vh] md:h-[100svh] md:min-h-0 lg:h-[100vh]">
		<div class="relative w-full shrink-0 md:absolute md:inset-0 md:h-full">
			<?php if ( $video_url ) : ?>
				<video
					class="block h-auto w-full object-contain object-center md:absolute md:inset-0 md:h-full md:object-cover"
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
					class="block h-auto w-full object-contain object-center md:absolute md:inset-0 md:h-full md:object-cover"
				/>
			<?php endif; ?>
		</div>

		<?php if ( $has_copy ) : ?>
			<div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/55 to-transparent md:block" aria-hidden="true"></div>
			<div class="relative z-10 mt-auto px-5 pb-[max(1rem,env(safe-area-inset-bottom))] pt-6 text-white md:absolute md:bottom-12 md:left-8 md:mt-0 md:w-auto md:max-w-[640px] md:px-0 md:pb-0 md:pt-0 md:pr-8 lg:bottom-[60px] lg:left-[60px] lg:pr-[60px]">
				<div class="flex flex-col gap-1.5 md:gap-2">
					<?php if ( $heading ) : ?>
						<h1 class="font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
							<?php echo esc_html( $heading ); ?>
						</h1>
					<?php endif; ?>
					<?php if ( $text ) : ?>
						<p class="font-display text-[18px] leading-[1.2] tracking-[-0.18px] md:text-[22px] md:tracking-[-0.22px] lg:text-[30px] lg:tracking-[-0.3px]">
							<?php echo nl2br( esc_html( $text ) ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
