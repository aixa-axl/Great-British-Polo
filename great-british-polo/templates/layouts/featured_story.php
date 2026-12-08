<?php
/**
 * Layout: featured_story
 * Full-bleed photograph with top eyebrow/title and bottom text/button.
 */

$image        = get_sub_field( 'image' );
$eyebrow      = get_sub_field( 'eyebrow' );
$title        = get_sub_field( 'title' );
$text         = get_sub_field( 'text' );
$button       = get_sub_field( 'button' );
$button_style = get_sub_field( 'button_style' );
$url          = gbp_image_url( $image );

$allowed_styles = array( 'night', 'saddle', 'forest', 'sage' );
if ( ! in_array( $button_style, $allowed_styles, true ) ) {
	$button_style = 'night';
}

// Escorted Tours: bottom itinerary copy uses body (Lato) instead of display (Prata).
$page_id             = get_queried_object_id();
$page_slug           = (string) get_post_field( 'post_name', $page_id );
$page_title          = (string) get_the_title( $page_id );
$is_escorted_tours   = is_page( array( 'escorted-tours', 'escorted-tour' ) )
	|| false !== strpos( $page_slug, 'escorted-tour' )
	|| false !== stripos( $page_title, 'Escorted Tour' );
$text_font_class     = $is_escorted_tours ? 'font-sans' : 'font-display';

if ( ! $url && ! $eyebrow && ! $title && ! $text && empty( $button['url'] ) ) {
	return;
}
?>
<section class="relative flex min-h-[420px] flex-col justify-between overflow-hidden bg-night px-5 py-10 text-champagne md:min-h-[560px] md:px-8 md:py-12 lg:min-h-[790px] lg:px-[60px] lg:py-[60px]">
	<?php if ( $url ) : ?>
		<img
			src="<?php echo esc_url( $url ); ?>"
			alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
			class="absolute inset-0 h-full w-full object-cover object-center"
		/>
		<div
			class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_bottom,rgba(0,0,0,0.6)_0%,rgba(0,0,0,0)_43.579%,rgba(0,0,0,0.6)_100%)]"
			aria-hidden="true"
		></div>
	<?php endif; ?>

	<?php if ( $eyebrow || $title ) : ?>
		<div class="relative flex w-full max-w-[1100px] flex-col items-start gap-1.5 md:gap-2">
			<?php if ( $eyebrow ) : ?>
				<p class="font-sans text-[16px] uppercase leading-[1.2] tracking-[-0.32px] md:text-[19px] md:tracking-[-0.38px] lg:text-[20px] lg:tracking-[-0.4px]">
					<?php echo esc_html( $eyebrow ); ?>
				</p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
					<?php echo esc_html( $title ); ?>
				</h2>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div aria-hidden="true"></div>
	<?php endif; ?>

	<?php if ( $text || ! empty( $button['url'] ) ) : ?>
		<div class="relative flex w-full max-w-[1060px] flex-col items-start gap-5 md:gap-6">
			<?php if ( $text ) : ?>
				<p class="w-full <?php echo esc_attr( $text_font_class ); ?> text-[18px] font-normal leading-[1.1] tracking-[-0.54px] md:text-[21px] md:tracking-[-0.63px] lg:text-[22px] lg:tracking-[-0.66px]">
					<?php echo nl2br( esc_html( $text ) ); ?>
				</p>
			<?php endif; ?>
			<?php if ( ! empty( $button['url'] ) ) : ?>
				<?php gbp_the_button( $button, $button_style ); ?>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
