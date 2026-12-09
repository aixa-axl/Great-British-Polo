<?php
/**
 * Layout: hero_image
 * Full-bleed photograph with optional logo, title, supporting lines, and date.
 * Text can be centred or bottom-left.
 */

$image     = get_sub_field( 'image' );
$logo      = get_sub_field( 'logo' );
$title     = get_sub_field( 'title' );
$text      = get_sub_field( 'text' );
$text_size = get_sub_field( 'text_size' );
$date      = get_sub_field( 'date' );
$position  = get_sub_field( 'position' );
$url       = gbp_image_url( $image );
$logo_url  = gbp_image_url( $logo );

$is_bottom_left = ( 'bottom_left' === $position );
$is_text_18     = ( '18' === $text_size );

$page_id      = get_queried_object_id();
$page_slug    = (string) get_post_field( 'post_name', $page_id );
$page_title   = (string) get_the_title( $page_id );
$is_gallery   = is_page( 'gallery' )
	|| 'gallery' === $page_slug
	|| false !== stripos( $page_title, 'Gallery' );

if ( ! $url && ! $logo_url && ! $title && ! $text && ! $date ) {
	return;
}

$section_class = $is_bottom_left
	? 'relative flex h-[100vh] w-full flex-col items-start justify-end overflow-hidden bg-saddle px-5 pb-10 pt-28 text-left text-champagne md:px-8 md:pb-12 md:pt-36 lg:p-[60px]'
	: 'relative flex h-[100vh] w-full items-center justify-center overflow-hidden bg-saddle px-5 pb-16 pt-28 text-center text-champagne md:px-10 md:pb-20 md:pt-36 lg:px-[120px] lg:pb-[100px] lg:pt-[227px]';

$content_class = $is_bottom_left
	? 'relative flex w-full max-w-[1100px] flex-col items-start gap-2.5 md:gap-2.5 lg:gap-2.5'
	: 'relative flex min-h-[320px] w-full max-w-[1152px] flex-col items-center justify-center py-10 md:min-h-[400px] md:py-12 lg:min-h-0 lg:py-0';

$title_class = $is_bottom_left
	? 'font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]'
	: 'font-display text-[28px] leading-[1.2] tracking-[-0.28px] [text-shadow:0_4px_4px_rgba(0,0,0,0.25)] md:text-[36px] md:tracking-[-0.36px] lg:text-[35px] lg:tracking-[-0.35px]';

if ( $is_text_18 ) {
	$text_class = $is_bottom_left
		? 'w-full max-w-[794px] font-display text-[18px] leading-[1.2] tracking-[-0.18px]'
		: 'w-full max-w-[794px] font-display text-[18px] leading-[1.2] tracking-[-0.18px] [text-shadow:0_4px_2px_rgba(0,0,0,0.25)]';
} elseif ( $is_gallery ) {
	$text_class = $is_bottom_left
		? 'w-full font-display text-[18px] leading-[1.2] tracking-[-0.18px] md:text-[22px] md:tracking-[-0.22px] lg:max-w-[720px] lg:text-[30px] lg:tracking-[-0.3px]'
		: 'w-full font-display text-[18px] leading-[1.2] tracking-[-0.18px] [text-shadow:0_4px_2px_rgba(0,0,0,0.25)] md:text-[24px] md:tracking-[-0.24px] lg:max-w-[720px] lg:text-[30px] lg:tracking-[-0.3px]';
} else {
	$text_class = $is_bottom_left
		? 'font-display text-[18px] leading-[1.2] tracking-[-0.18px] md:text-[22px] md:tracking-[-0.22px] lg:text-[30px] lg:tracking-[-0.3px]'
		: 'font-display text-[18px] leading-[1.2] tracking-[-0.18px] [text-shadow:0_4px_2px_rgba(0,0,0,0.25)] md:text-[24px] md:tracking-[-0.24px] lg:text-[30px] lg:tracking-[-0.3px]';
}

$date_class = $is_bottom_left
	? 'font-display text-[16px] leading-[1.2] tracking-[-0.16px] md:text-[20px] md:tracking-[-0.2px] lg:text-[24px] lg:tracking-[-0.24px]'
	: 'font-display text-[18px] leading-[1.2] tracking-[-0.18px] [text-shadow:0_4px_2px_rgba(0,0,0,0.25)] md:text-[24px] md:tracking-[-0.24px] lg:text-[33px] lg:tracking-[-0.33px]';
?>
<section
	class="<?php echo esc_attr( $section_class ); ?>"
	aria-label="<?php echo esc_attr__( 'Hero', 'great-british-polo' ); ?>"
>
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center opacity-[0.72]"
		/>
	<?php endif; ?>

	<div class="<?php echo esc_attr( $content_class ); ?>">
		<?php if ( $logo_url ) : ?>
			<img
				src="<?php echo esc_url( $logo_url ); ?>"
				alt="<?php echo esc_attr( gbp_image_alt( $logo ) ); ?>"
				class="<?php echo $is_bottom_left ? 'mb-4 h-[80px] w-auto max-w-[120px] object-contain md:mb-5 md:h-[100px] md:max-w-[140px] lg:mb-6 lg:h-[120px] lg:max-w-[160px]' : 'mb-6 h-[100px] w-auto max-w-[140px] object-contain md:mb-8 md:h-[140px] md:max-w-[180px] lg:mb-[45px] lg:h-[184px] lg:max-w-[184px]'; ?>"
			/>
		<?php endif; ?>

		<div class="<?php echo $is_bottom_left ? 'flex w-full flex-col items-start gap-2.5' : 'flex w-full flex-col items-center gap-2 md:gap-2.5 lg:gap-[14px]'; ?>">
			<?php if ( $title ) : ?>
				<h1 class="<?php echo esc_attr( $title_class ); ?>">
					<?php echo esc_html( $title ); ?>
				</h1>
			<?php endif; ?>

			<?php if ( $text ) : ?>
				<div class="<?php echo esc_attr( $text_class ); ?>">
					<?php echo wp_kses_post( nl2br( esc_html( $text ) ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $date ) : ?>
				<p class="<?php echo esc_attr( $date_class ); ?>">
					<?php echo esc_html( $date ); ?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</section>
