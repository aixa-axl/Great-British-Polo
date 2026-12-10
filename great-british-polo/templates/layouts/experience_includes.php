<?php
/**
 * Layout: experience_includes
 * Centred heading and stacked inclusion items on a coloured background.
 */

$heading    = get_sub_field( 'heading' );
$items      = get_sub_field( 'items' );
$background = get_sub_field( 'background' );

$backgrounds = array(
	'night'  => 'bg-night',
	'forest' => 'bg-forest',
);

if ( ! isset( $backgrounds[ $background ] ) ) {
	$background = 'night';
}

$has_items = is_array( $items ) && $items;

if ( ! $heading && ! $has_items ) {
	return;
}
?>
<section class="px-5 py-16 text-center text-champagne md:px-8 md:py-20 lg:py-[100px] <?php echo esc_attr( $backgrounds[ $background ] ); ?>">
	<div class="mx-auto flex w-full max-w-[720px] flex-col items-center gap-10 md:gap-12 lg:gap-[51px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full font-display text-[32px] leading-[1.2] tracking-[-0.32px] md:text-[38px] md:tracking-[-0.38px] lg:text-[35px] lg:tracking-[-0.35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $has_items ) : ?>
			<div class="flex w-full flex-col items-center gap-10 md:gap-12 lg:gap-[51px]">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$title = isset( $item['title'] ) ? $item['title'] : '';
					$text  = isset( $item['text'] ) ? $item['text'] : '';
					if ( ! $title && ! $text ) {
						continue;
					}
					?>
					<div class="flex w-full flex-col items-center gap-5 font-sans text-[20px] leading-[1.2] tracking-[-0.6px] md:gap-6 md:text-[22px] md:tracking-[-0.66px] lg:gap-[31px] lg:text-[20px] lg:tracking-[-0.6px]">
						<?php if ( $title ) : ?>
							<p class="w-full uppercase">
								<?php echo esc_html( $title ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="w-full">
								<?php echo esc_html( $text ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
