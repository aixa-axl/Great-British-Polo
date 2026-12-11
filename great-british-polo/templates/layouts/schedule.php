<?php
/**
 * Layout: schedule
 * Centred day itinerary on a night or forest background.
 */

$heading    = get_sub_field( 'heading' );
$location   = get_sub_field( 'location' );
$subtitle   = get_sub_field( 'subtitle' );
$items      = get_sub_field( 'items' );
$note       = get_sub_field( 'note' );
$background = get_sub_field( 'background' );

$backgrounds = array(
	'night'  => 'bg-night',
	'forest' => 'bg-forest',
);

if ( ! isset( $backgrounds[ $background ] ) ) {
	$background = 'night';
}

$has_items = is_array( $items ) && $items;

if ( ! $heading && ! $location && ! $subtitle && ! $has_items && ! $note ) {
	return;
}
?>
<section class="px-5 py-16 text-center text-champagne md:px-8 md:py-20 lg:py-[100px] <?php echo esc_attr( $backgrounds[ $background ] ); ?>">
	<div class="mx-auto flex w-full max-w-[640px] flex-col items-center gap-10 md:gap-12 lg:gap-[51px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full font-display text-[32px] leading-[1.2] tracking-[-0.32px] md:text-[38px] md:tracking-[-0.38px] lg:text-[35px] lg:tracking-[-0.35px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $location || $subtitle ) : ?>
			<div class="flex w-full flex-col items-center gap-5 font-sans text-[20px] leading-[1.2] tracking-[-0.6px] md:gap-6 md:text-[22px] md:tracking-[-0.66px] lg:gap-[31px] lg:text-[20px] lg:tracking-[-0.6px]">
				<?php if ( $location ) : ?>
					<p class="w-full uppercase">
						<?php echo esc_html( $location ); ?>
					</p>
				<?php endif; ?>
				<?php if ( $subtitle ) : ?>
					<p class="w-full">
						<?php echo esc_html( $subtitle ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_items ) : ?>
			<div class="flex w-full flex-col items-center gap-8 font-sans text-[20px] leading-[1.2] tracking-[-0.6px] md:gap-9 md:text-[22px] md:tracking-[-0.66px] lg:gap-10 lg:text-[20px] lg:tracking-[-0.6px]">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$time     = isset( $item['time'] ) ? $item['time'] : '';
					$activity = isset( $item['activity'] ) ? $item['activity'] : '';
					if ( ! $time && ! $activity ) {
						continue;
					}
					?>
					<div class="flex w-full flex-col items-center gap-[3px]">
						<?php if ( $time ) : ?>
							<p class="w-full"><?php echo esc_html( $time ); ?></p>
						<?php endif; ?>
						<?php if ( $activity ) : ?>
							<p class="w-full"><?php echo esc_html( $activity ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $note ) : ?>
			<p class="w-full font-sans text-[18px] leading-[1.3] md:text-[22px] lg:text-[20px]">
				<?php echo esc_html( $note ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
