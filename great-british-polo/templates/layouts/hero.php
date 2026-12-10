<?php
/**
 * Layout: hero
 *
 * Full-bleed video. Optional separate mobile video below md.
 * Placeholder image is an ACF field only — nothing is hardcoded.
 */

$video        = get_sub_field( 'video' );
$video_mobile = get_sub_field( 'video_mobile' );
$placeholder  = get_sub_field( 'placeholder' );
$heading      = get_sub_field( 'heading' );
$text         = get_sub_field( 'text' );

/**
 * Resolve an ACF file field to a URL + mime type.
 *
 * @param mixed $file File field value.
 * @return array{url:string,mime:string}
 */
$gbp_hero_video = static function ( $file ) {
	$url  = '';
	$mime = '';

	if ( is_array( $file ) && ! empty( $file['url'] ) ) {
		$url  = $file['url'];
		$mime = ! empty( $file['mime_type'] ) ? $file['mime_type'] : '';
	} elseif ( is_numeric( $file ) ) {
		$url  = (string) wp_get_attachment_url( (int) $file );
		$mime = (string) get_post_mime_type( (int) $file );
	}

	return array(
		'url'  => $url,
		'mime' => $mime,
	);
};

$desktop = $gbp_hero_video( $video );
$mobile  = $gbp_hero_video( $video_mobile );

$desktop_url = $desktop['url'];
$mobile_url  = $mobile['url'];
$has_mobile  = (bool) $mobile_url;
$has_desktop = (bool) $desktop_url;

$poster_url = gbp_image_url( $placeholder );
$poster_alt = gbp_image_alt( $placeholder );
$has_copy   = $heading || $text;

if ( ! $desktop_url && ! $mobile_url && ! $poster_url ) {
	return;
}
?>
<section class="relative w-full overflow-hidden bg-night" aria-label="<?php echo esc_attr__( 'Hero', 'great-british-polo' ); ?>">
	<div class="relative h-[90svh] min-h-[520px] w-full md:h-[100vh] md:h-[100svh] md:min-h-0 lg:h-[100vh]">
		<?php if ( $has_mobile ) : ?>
			<video
				class="absolute inset-0 h-full w-full object-cover object-center md:hidden"
				autoplay
				muted
				loop
				playsinline
				<?php echo $poster_url ? 'poster="' . esc_url( $poster_url ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $mobile_url ); ?>" <?php echo $mobile['mime'] ? 'type="' . esc_attr( $mobile['mime'] ) . '"' : ''; ?> />
			</video>
		<?php endif; ?>

		<?php if ( $has_desktop ) : ?>
			<video
				class="absolute inset-0 h-full w-full object-cover object-center<?php echo $has_mobile ? ' hidden md:block' : ''; ?>"
				autoplay
				muted
				loop
				playsinline
				<?php echo $poster_url ? 'poster="' . esc_url( $poster_url ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $desktop_url ); ?>" <?php echo $desktop['mime'] ? 'type="' . esc_attr( $desktop['mime'] ) . '"' : ''; ?> />
			</video>
		<?php elseif ( ! $has_mobile && $poster_url ) : ?>
			<img
				src="<?php echo esc_url( $poster_url ); ?>"
				alt="<?php echo esc_attr( $poster_alt ); ?>"
				class="absolute inset-0 h-full w-full object-cover object-center"
			/>
		<?php elseif ( $has_mobile && $poster_url ) : ?>
			<img
				src="<?php echo esc_url( $poster_url ); ?>"
				alt="<?php echo esc_attr( $poster_alt ); ?>"
				class="absolute inset-0 hidden h-full w-full object-cover object-center md:block"
			/>
		<?php endif; ?>

		<?php if ( $has_copy ) : ?>
			<div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/55 to-transparent" aria-hidden="true"></div>
			<div class="absolute bottom-[max(1rem,env(safe-area-inset-bottom))] left-5 z-10 w-[calc(100%-2.5rem)] max-w-[640px] pr-5 text-white md:bottom-12 md:left-8 md:w-auto md:pr-8 lg:bottom-[60px] lg:left-[60px] lg:pr-[60px]">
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
