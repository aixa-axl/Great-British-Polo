<?php
/**
 * Header. Sits over a hero when the first section is full-bleed media.
 *
 * Options (Header & Footer → Header):
 * header_logo, header_button, header_nav_links, header_social.
 */

$logo    = function_exists( 'get_field' ) ? get_field( 'header_logo', 'option' ) : null;
$button  = function_exists( 'get_field' ) ? get_field( 'header_button', 'option' ) : null;
$overlay = gbp_header_overlays_media();
$header_class = $overlay
	? 'absolute inset-x-0 top-0 z-50 bg-transparent'
	: 'relative z-50 bg-night';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white font-sans text-night antialiased' ); ?>>
	<?php wp_body_open(); ?>

	<header id="masthead" class="site-header text-white <?php echo esc_attr( $header_class ); ?>">
		<div class="w-full border-b border-white">
			<div class="mx-auto grid w-full max-w-[1280px] grid-cols-[1fr_auto_1fr] items-center gap-3 px-5 py-4 lg:px-10 lg:py-[27px]">
				<div class="hidden justify-self-start lg:flex">
					<?php gbp_the_social_icons(); ?>
				</div>

				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="col-start-2 justify-self-center no-underline">
					<?php gbp_the_logo( $logo, 'h-[27px] w-auto max-w-[220px] object-contain lg:w-[325px] lg:max-w-[325px]' ); ?>
				</a>

				<div class="col-start-3 flex items-center justify-end gap-3 justify-self-end">
					<div class="hidden lg:block">
						<?php
						if ( ! empty( $button['url'] ) ) {
							gbp_the_button( $button, 'night' );
						} else {
							echo '<span class="' . esc_attr( gbp_button_class( 'night' ) ) . '">' . esc_html__( 'Enquire', 'great-british-polo' ) . '</span>';
						}
						?>
					</div>
					<button
						type="button"
						class="inline-flex items-center justify-center border border-champagne px-3 py-2 font-sans text-[16px] uppercase text-champagne lg:hidden"
						data-mobile-nav-toggle
						aria-expanded="false"
						aria-controls="mobile-nav-panel"
					>
						<?php esc_html_e( 'Menu', 'great-british-polo' ); ?>
					</button>
				</div>
			</div>
		</div>

		<div class="mx-auto flex w-full max-w-[1280px] flex-col items-center gap-1.5">
			<nav class="hidden pb-2 pt-1.5 text-[16px] leading-[1.2] [text-shadow:0_4px_4px_rgba(0,0,0,0.25)] lg:block" aria-label="<?php echo esc_attr__( 'Header menu', 'great-british-polo' ); ?>">
				<?php gbp_the_header_nav( 'gbp-menu' ); ?>
			</nav>
		</div>

		<div id="mobile-nav-panel" class="border-t border-white/30 bg-night px-5 py-6 lg:hidden" data-mobile-nav-panel hidden>
			<nav aria-label="<?php echo esc_attr__( 'Header menu', 'great-british-polo' ); ?>">
				<?php gbp_the_header_nav( 'gbp-menu-stack text-[16px] leading-[1.2]' ); ?>
			</nav>
			<div class="mt-6">
				<?php
				if ( ! empty( $button['url'] ) ) {
					gbp_the_button( $button, 'night' );
				} else {
					echo '<span class="' . esc_attr( gbp_button_class( 'night' ) ) . '">' . esc_html__( 'Enquire', 'great-british-polo' ) . '</span>';
				}
				?>
			</div>
			<div class="mt-6">
				<?php gbp_the_social_icons(); ?>
			</div>
		</div>
	</header>
