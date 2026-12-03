<?php
/**
 * Footer.
 *
 * Options (Header & Footer → Footer):
 * footer_tagline, footer_col_1_heading, footer_col_1_links,
 * footer_col_2_heading, footer_col_2_links, footer_logo,
 * footer_phone, footer_email, footer_copyright, footer_legal_links.
 * Social icons reuse header_social.
 */

$footer_logo  = function_exists( 'get_field' ) ? get_field( 'footer_logo', 'option' ) : null;
$tagline      = function_exists( 'get_field' ) ? get_field( 'footer_tagline', 'option' ) : '';
$phone        = function_exists( 'get_field' ) ? get_field( 'footer_phone', 'option' ) : '';
$email        = function_exists( 'get_field' ) ? get_field( 'footer_email', 'option' ) : '';
$col_1        = function_exists( 'get_field' ) ? get_field( 'footer_col_1_heading', 'option' ) : '';
$col_2        = function_exists( 'get_field' ) ? get_field( 'footer_col_2_heading', 'option' ) : '';
$col_1_links  = function_exists( 'get_field' ) ? get_field( 'footer_col_1_links', 'option' ) : array();
$col_2_links  = function_exists( 'get_field' ) ? get_field( 'footer_col_2_links', 'option' ) : array();
$legal_links  = function_exists( 'get_field' ) ? get_field( 'footer_legal_links', 'option' ) : array();
$copyright    = function_exists( 'get_field' ) ? get_field( 'footer_copyright', 'option' ) : '';
$phone_href   = preg_replace( '/[^\d+]/', '', (string) $phone );
$link_class   = 'gbp-menu-stack text-[17px] leading-[1.3] tracking-[-0.57px] md:text-[18px] lg:text-[19px]';
$legal_class  = 'gbp-legal mt-[3px] gap-x-1 text-[15px] leading-[1.2] tracking-[-0.48px] md:text-[16px]';
?>
	<footer id="site-footer" class="site-footer bg-night text-white">
		<div class="w-full border-b border-white">
			<div class="mx-auto flex w-full max-w-[1280px] flex-col gap-12 px-5 py-12 md:gap-14 md:px-8 md:py-14 lg:flex-row lg:items-start lg:justify-between lg:gap-[60px] lg:p-[60px]">
				<div class="flex w-full max-w-[700px] flex-col gap-10 md:gap-12 lg:gap-[52px]">
					<?php if ( $tagline ) : ?>
						<p class="font-display text-[26px] leading-[1.2] tracking-[-0.33px] md:text-[30px] lg:text-[33px]">
							<?php echo nl2br( esc_html( $tagline ) ); ?>
						</p>
					<?php endif; ?>

					<div class="flex flex-col gap-10 sm:flex-row sm:gap-16 lg:w-[401px] lg:justify-between lg:gap-0">
						<nav aria-label="<?php echo esc_attr( $col_1 ? $col_1 : __( 'Explore', 'great-british-polo' ) ); ?>">
							<?php if ( $col_1 ) : ?>
								<p class="mb-4 font-sans text-[20px] leading-[1.3] tracking-[-0.66px] md:mb-5 md:text-[21px] lg:mb-[21px] lg:text-[22px]">
									<?php echo esc_html( $col_1 ); ?>
								</p>
							<?php endif; ?>
							<?php
							if ( ! gbp_the_link_rows( $col_1_links, $link_class ) ) {
								gbp_the_menu( 'footer_col_1', $link_class );
							}
							?>
						</nav>
						<nav aria-label="<?php echo esc_attr( $col_2 ? $col_2 : __( 'Work with us', 'great-british-polo' ) ); ?>">
							<?php if ( $col_2 ) : ?>
								<p class="mb-4 font-sans text-[20px] leading-[1.3] tracking-[-0.66px] md:mb-5 md:text-[21px] lg:mb-[21px] lg:text-[22px]">
									<?php echo esc_html( $col_2 ); ?>
								</p>
							<?php endif; ?>
							<?php
							if ( ! gbp_the_link_rows( $col_2_links, $link_class ) ) {
								gbp_the_menu( 'footer_col_2', $link_class );
							}
							?>
						</nav>
					</div>
				</div>

				<div class="flex w-full max-w-[319px] flex-col items-start gap-8 md:gap-9 lg:items-end lg:gap-[34px]">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="block w-full max-w-[280px] no-underline lg:max-w-none">
						<?php gbp_the_logo( $footer_logo, 'h-auto w-full object-contain object-left lg:object-right' ); ?>
					</a>
					<?php if ( $phone || $email ) : ?>
						<div class="flex flex-col gap-[7px] text-left font-sans text-[17px] leading-[1.3] tracking-[-0.57px] md:text-[18px] lg:w-[207px] lg:text-right lg:text-[19px]">
							<?php if ( $phone ) : ?>
								<a href="<?php echo esc_url( 'tel:' . $phone_href ); ?>" class="text-white no-underline"><?php echo esc_html( $phone ); ?></a>
							<?php endif; ?>
							<?php if ( $email ) : ?>
								<a href="<?php echo esc_url( 'mailto:' . $email ); ?>" class="text-white no-underline"><?php echo esc_html( $email ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="mx-auto flex w-full max-w-[1280px] flex-col gap-6 px-5 py-8 md:flex-row md:items-center md:justify-between md:px-8 md:py-10 lg:p-[60px]">
			<div class="font-sans text-[15px] leading-[1.2] tracking-[-0.48px] md:text-[16px]">
				<?php if ( $copyright ) : ?>
					<p><?php echo esc_html( $copyright ); ?> © <?php echo esc_html( wp_date( 'Y' ) ); ?></p>
				<?php endif; ?>
				<?php
				if ( ! gbp_the_link_rows( $legal_links, $legal_class ) ) {
					gbp_the_menu( 'footer_legal', $legal_class );
				}
				?>
			</div>
			<?php gbp_the_social_icons(); ?>
		</div>
	</footer>

	<?php wp_footer(); ?>
</body>
</html>
