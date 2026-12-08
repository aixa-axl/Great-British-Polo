<?php
/**
 * Layout: contact_details
 * Centred "Prefer to talk?" contact block with optional social icons.
 */

$heading       = get_sub_field( 'heading' );
$phone_label   = get_sub_field( 'phone_label' );
$phone         = get_sub_field( 'phone' );
$email_label   = get_sub_field( 'email_label' );
$email         = get_sub_field( 'email' );
$hours_label   = get_sub_field( 'hours_label' );
$hours         = get_sub_field( 'hours' );
$social_links  = get_sub_field( 'social_links' );
$social_links  = is_array( $social_links ) ? $social_links : array();

$phone_href = preg_replace( '/[^\d+]/', '', (string) $phone );
$has_phone  = $phone_label || $phone;
$has_email  = $email_label || $email;
$has_hours  = $hours_label || $hours;
$has_social = ! empty( $social_links );

if ( ! $heading && ! $has_phone && ! $has_email && ! $has_hours && ! $has_social ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-8 md:py-20 lg:px-9 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[880px] flex-col items-center gap-10 md:gap-12 lg:gap-[52px]">
		<?php if ( $heading ) : ?>
			<h2 class="w-full text-center font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[36px] md:tracking-[-0.36px] lg:text-[45px] lg:tracking-[-0.45px]">
				<?php echo esc_html( $heading ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( $has_phone || $has_email || $has_hours ) : ?>
			<div class="flex w-full flex-col items-center gap-6 text-center font-sans text-[17px] leading-[1.2] tracking-[-0.5px] md:gap-7 md:text-[19px] md:tracking-[-0.57px] lg:gap-7 lg:text-[21px] lg:tracking-[-0.63px]">
				<?php if ( $has_phone ) : ?>
					<p class="w-full">
						<?php if ( $phone_label ) : ?>
							<span class="block"><?php echo esc_html( $phone_label ); ?></span>
						<?php endif; ?>
						<?php if ( $phone ) : ?>
							<a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>" class="text-night no-underline">
								<?php echo esc_html( $phone ); ?>
							</a>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<?php if ( $has_email ) : ?>
					<p class="w-full">
						<?php if ( $email_label ) : ?>
							<span class="block"><?php echo esc_html( $email_label ); ?></span>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" class="text-night no-underline">
								<?php echo esc_html( $email ); ?>
							</a>
						<?php endif; ?>
					</p>
				<?php endif; ?>

				<?php if ( $has_hours ) : ?>
					<p class="w-full">
						<?php if ( $hours_label ) : ?>
							<span class="block"><?php echo esc_html( $hours_label ); ?></span>
						<?php endif; ?>
						<?php if ( $hours ) : ?>
							<span class="block"><?php echo esc_html( $hours ); ?></span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_social ) : ?>
			<?php
			gbp_the_social_icons(
				array(
					'class'   => 'm-0 flex list-none items-center gap-5 p-0',
					'size'    => 24,
					'variant' => 'dark',
					'links'   => $social_links,
				)
			);
			?>
		<?php endif; ?>
	</div>
</section>
