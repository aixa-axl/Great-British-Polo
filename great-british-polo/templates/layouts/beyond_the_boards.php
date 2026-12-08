<?php
/**
 * Layout: beyond_the_boards
 * Coloured panel with heading, theme rows, and closing line.
 */

$heading    = get_sub_field( 'heading' );
$items      = get_sub_field( 'items' );
$footer     = get_sub_field( 'footer' );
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

$has_items = is_array( $items ) && $items;

if ( ! $heading && ! $has_items && ! $footer ) {
	return;
}
?>
<section class="px-5 py-16 text-center text-champagne md:px-8 md:py-20 lg:px-9 lg:py-[100px] <?php echo esc_attr( $backgrounds[ $background ] ); ?>">
	<div class="mx-auto flex w-full max-w-[943px] flex-col items-center gap-10 md:gap-12 lg:gap-[60px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[34px] md:tracking-[-0.34px] lg:text-[35px] lg:tracking-[-0.35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $has_items ) : ?>
			<div class="flex w-full flex-col items-center gap-5">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$title = isset( $item['title'] ) ? $item['title'] : '';
					$text  = isset( $item['text'] ) ? $item['text'] : '';
					if ( ! $title && ! $text ) {
						continue;
					}
					?>
					<div class="flex w-full flex-col items-center gap-[3px] font-sans leading-[1.2]">
						<?php if ( $title ) : ?>
							<p class="w-full text-[20px] tracking-[-0.6px] md:text-[23px] md:tracking-[-0.69px] lg:text-[26px] lg:tracking-[-0.78px]">
								<?php echo esc_html( $title ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="w-full text-[17px] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[20px] lg:tracking-[-0.6px]">
								<?php echo esc_html( $text ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $footer ) : ?>
			<p class="w-full max-w-[889px] font-sans text-[20px] font-bold leading-[1.2] tracking-[-0.6px] md:text-[23px] md:tracking-[-0.69px] lg:text-[26px] lg:tracking-[-0.78px]">
				<?php echo esc_html( $footer ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
