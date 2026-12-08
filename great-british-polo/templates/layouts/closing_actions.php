<?php
/**
 * Layout: closing_actions
 * Centred heading, mark, and a row of coloured buttons.
 */

$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$mark    = get_sub_field( 'mark' );
$buttons = get_sub_field( 'buttons' );

$mark_url = gbp_image_url( $mark );
if ( ! $mark_url ) {
	$mark_url = get_stylesheet_directory_uri() . '/assets/images/mark-black.png';
}

$has_buttons = is_array( $buttons ) && $buttons;

if ( ! $heading && ! $text && ! $has_buttons ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-center text-night md:px-8 md:py-20 lg:px-9 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1208px] flex-col items-center gap-8 md:gap-9 lg:gap-10">
		<?php if ( $heading || $text ) : ?>
			<div class="flex w-full flex-col items-center gap-2">
				<?php if ( $heading ) : ?>
					<h2 class="font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<p class="font-sans text-[18px] leading-[1.2] tracking-[-0.63px] md:text-[19px] lg:text-[20px]">
						<?php echo esc_html( $text ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<img
			src="<?php echo esc_url( $mark_url ); ?>"
			alt=""
			width="58"
			height="63"
			class="h-[63px] w-[58px] object-contain"
		/>

		<?php if ( $has_buttons ) : ?>
			<div class="flex w-full flex-col items-stretch gap-4 sm:items-center md:gap-5 lg:w-auto lg:flex-row lg:gap-[55px]">
				<?php foreach ( $buttons as $button ) : ?>
					<?php
					$link  = isset( $button['link'] ) ? $button['link'] : null;
					$style = isset( $button['style'] ) ? $button['style'] : 'night';
					if ( empty( $link['url'] ) ) {
						continue;
					}
					gbp_the_button( $link, $style );
					?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
