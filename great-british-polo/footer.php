<?php
/**
 * Footer.
 *
 * Options: footer_tagline, footer_logo, footer_phone, footer_email,
 * footer_col_1_heading, footer_col_2_heading, footer_social, footer_copyright.
 * Menu locations: footer_col_1, footer_col_2, footer_legal.
 */

$footer_logo = function_exists( 'get_field' ) ? get_field( 'footer_logo', 'option' ) : null;
$tagline     = function_exists( 'get_field' ) ? get_field( 'footer_tagline', 'option' ) : '';
$phone       = function_exists( 'get_field' ) ? get_field( 'footer_phone', 'option' ) : '';
$email       = function_exists( 'get_field' ) ? get_field( 'footer_email', 'option' ) : '';
$col_1       = function_exists( 'get_field' ) ? get_field( 'footer_col_1_heading', 'option' ) : '';
$col_2       = function_exists( 'get_field' ) ? get_field( 'footer_col_2_heading', 'option' ) : '';
$copyright   = function_exists( 'get_field' ) ? get_field( 'footer_copyright', 'option' ) : '';
$phone_href  = preg_replace( '/[^\d+]/', '', (string) $phone );

if ( ! $tagline ) {
	$tagline = "Good polo. Good company.\nTime well spent together.";
}
if ( ! $col_1 ) {
	$col_1 = __( 'Explore', 'great-british-polo' );
}
if ( ! $col_2 ) {
	$col_2 = __( 'Work with us', 'great-british-polo' );
}
if ( ! $copyright ) {
	$copyright = get_bloginfo( 'name' );
}
?>
	<footer id="site-footer" class="site-footer bg-night text-white">
		<div class="mx-auto flex w-full max-w-[1280px] flex-col gap-10 border-b border-white px-5 py-12 lg:flex-row lg:items-start lg:justify-between lg:p-[60px]">
			<div class="flex max-w-[700px] flex-col gap-[52px]">
				<p class="font-display text-[33px] leading-[1.2] tracking-[-0.33px]"><?php echo nl2br( esc_html( $tagline ) ); ?></p>

				<div class="flex flex-col gap-10 sm:flex-row sm:gap-16">
					<nav aria-label="<?php echo esc_attr( $col_1 ); ?>">
						<p class="mb-[21px] font-sans text-[22px] leading-[1.3] tracking-[-0.66px]"><?php echo esc_html( $col_1 ); ?></p>
						<?php gbp_the_menu( 'footer_col_1', 'gbp-menu-stack text-[19px] leading-[1.3] tracking-[-0.57px]' ); ?>
					</nav>
					<nav aria-label="<?php echo esc_attr( $col_2 ); ?>">
						<p class="mb-[21px] font-sans text-[22px] leading-[1.3] tracking-[-0.66px]"><?php echo esc_html( $col_2 ); ?></p>
						<?php gbp_the_menu( 'footer_col_2', 'gbp-menu-stack text-[19px] leading-[1.3] tracking-[-0.57px]' ); ?>
					</nav>
				</div>
			</div>

			<div class="flex w-full max-w-[319px] flex-col items-start gap-[34px] lg:items-end">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block w-full no-underline">
					<?php gbp_the_logo( $footer_logo, 'h-auto w-full object-contain lg:object-right' ); ?>
				</a>
				<div class="flex flex-col gap-[7px] text-left font-sans text-[19px] leading-[1.3] tracking-[-0.57px] lg:text-right">
					<?php if ( $phone ) : ?>
						<a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>" class="text-white no-underline"><?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" class="text-white no-underline"><?php echo esc_html( $email ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="mx-auto flex w-full max-w-[1280px] flex-col gap-6 px-5 py-10 sm:flex-row sm:items-center sm:justify-between lg:p-[60px]">
			<div class="font-sans text-[16px] leading-[1.2] tracking-[-0.48px]">
				<p><?php echo esc_html( $copyright ); ?> © <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
				<?php gbp_the_menu( 'footer_legal', 'gbp-legal mt-[3px] gap-x-1 text-[16px] leading-[1.2] tracking-[-0.48px]' ); ?>
			</div>
			<?php gbp_the_social_icons(); ?>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
