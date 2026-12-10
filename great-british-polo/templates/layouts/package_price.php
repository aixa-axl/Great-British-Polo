<?php
/**
 * Layout: package_price
 * Centred price, package label, and enquiry note on a night background.
 */

$price   = get_sub_field( 'price' );
$package = get_sub_field( 'package' );
$note    = get_sub_field( 'note' );
$email   = get_sub_field( 'email' );

if ( ! $price && ! $package && ! $note && ! $email ) {
	return;
}
?>
<section class="bg-night px-5 py-16 text-center text-white md:px-8 md:py-20 lg:px-9 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1000px] flex-col items-center gap-8 md:gap-9 lg:gap-10">
		<?php if ( $price ) : ?>
			<p class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.4px] md:text-[34px] lg:text-[35px]">
				<?php echo esc_html( $price ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $package ) : ?>
			<p class="w-full font-sans text-[18px] uppercase leading-[1.2] tracking-[-0.54px] md:text-[19px] md:tracking-[-0.57px] lg:text-[20px] lg:tracking-[-0.6px]">
				<?php echo esc_html( $package ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $note || $email ) : ?>
			<p class="w-full max-w-[1000px] font-sans text-[18px] font-light leading-[1.2] tracking-[-0.54px] md:text-[19px] md:tracking-[-0.57px] lg:text-[20px] lg:tracking-[-0.6px]">
				<?php if ( $note ) : ?>
					<?php echo esc_html( $note ); ?>
				<?php endif; ?>
				<?php if ( $note && $email ) : ?>
					<span aria-hidden="true"> | </span>
				<?php endif; ?>
				<?php if ( $email ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . antispambot( $email ) ); ?>" class="text-inherit underline underline-offset-[6px]">
						<?php echo esc_html( antispambot( $email ) ); ?>
					</a>
				<?php endif; ?>
			</p>
		<?php endif; ?>
	</div>
</section>
