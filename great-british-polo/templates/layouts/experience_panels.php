<?php
/**
 * Layout: experience_panels
 * 2x2 image cards plus a full-bleed statement image.
 */

$cards               = get_sub_field( 'cards' );
$statement_image     = get_sub_field( 'statement_image' );
$statement_heading   = get_sub_field( 'statement_heading' );
$statement_style     = get_sub_field( 'statement_style' );
$statement_text      = get_sub_field( 'statement_text' );
$statement_button    = get_sub_field( 'statement_button' );
$section_id          = sanitize_title( (string) get_sub_field( 'section_id' ) );
$statement_url       = gbp_image_url( $statement_image );
$has_cards           = is_array( $cards ) && $cards;
$is_invite           = ( 'invite' === $statement_style );
$has_statement_button = ! empty( $statement_button['url'] );

if ( ! $has_cards && ! $statement_url && ! $statement_heading && ! $statement_text && ! $has_statement_button ) {
	return;
}
?>
<section class="bg-night scroll-mt-24"<?php echo $section_id ? ' id="' . esc_attr( $section_id ) . '"' : ''; ?>>
	<?php if ( $has_cards ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2">
			<?php foreach ( $cards as $card ) : ?>
				<?php
				$image = isset( $card['image'] ) ? $card['image'] : null;
				$title = isset( $card['title'] ) ? $card['title'] : '';
				$text  = isset( $card['text'] ) ? $card['text'] : '';
				$link  = isset( $card['link'] ) ? $card['link'] : null;
				$url   = gbp_image_url( $image );
				$has_link = ! empty( $link['url'] );

				if ( ! $url && ! $title && ! $text ) {
					continue;
				}

				$card_class = 'relative block min-h-[420px] overflow-hidden bg-night no-underline md:min-h-[520px] lg:min-h-[620px]';
				$link_target = ! empty( $link['target'] ) ? $link['target'] : '';
				$link_rel    = '_blank' === $link_target ? 'noopener noreferrer' : '';
				$link_label  = $title ? $title : ( ! empty( $link['title'] ) ? $link['title'] : __( 'View', 'great-british-polo' ) );
				?>
				<?php if ( $has_link ) : ?>
					<a
						href="<?php echo esc_url( $link['url'] ); ?>"
						class="<?php echo esc_attr( $card_class ); ?>"
						<?php echo $link_target ? 'target="' . esc_attr( $link_target ) . '"' : ''; ?>
						<?php echo $link_rel ? 'rel="' . esc_attr( $link_rel ) . '"' : ''; ?>
						aria-label="<?php echo esc_attr( $link_label ); ?>"
					>
				<?php else : ?>
					<article class="<?php echo esc_attr( $card_class ); ?>">
				<?php endif; ?>
					<?php if ( $url ) : ?>
						<img
							src="<?php echo esc_url( $url ); ?>"
							alt="<?php echo esc_attr( gbp_image_alt( $image ) ); ?>"
							class="absolute inset-0 h-full w-full object-cover"
						/>
					<?php endif; ?>
					<div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent from-50% to-black" aria-hidden="true"></div>
					<div class="absolute inset-x-5 bottom-8 flex flex-col items-center gap-3 text-center text-champagne md:inset-x-8 md:bottom-10 md:gap-4 lg:bottom-16">
						<?php if ( $title ) : ?>
							<h3 class="font-display text-[28px] font-light leading-[1.3] md:text-[30px] lg:text-[35px]">
								<?php echo esc_html( $title ); ?>
							</h3>
						<?php endif; ?>
						<?php if ( $text ) : ?>
							<p class="max-w-[454px] font-sans text-[15px] font-light leading-[1.3] md:text-[16px]">
								<?php echo esc_html( $text ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php if ( $has_link ) : ?>
					</a>
				<?php else : ?>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $statement_url || $statement_heading || ( $is_invite && ( $statement_text || $has_statement_button ) ) ) : ?>
		<?php if ( $is_invite ) : ?>
			<div class="relative flex min-h-[420px] w-full flex-col justify-between overflow-hidden bg-night px-5 py-10 text-champagne md:min-h-[560px] md:px-8 md:py-12 lg:min-h-[782px] lg:px-[60px] lg:py-[60px]">
				<?php if ( $statement_url ) : ?>
					<img
						src="<?php echo esc_url( $statement_url ); ?>"
						alt="<?php echo esc_attr( gbp_image_alt( $statement_image ) ); ?>"
						class="absolute inset-0 h-full w-full object-cover object-center"
					/>
				<?php endif; ?>
				<div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-transparent to-black/60" aria-hidden="true"></div>

				<?php if ( $statement_heading ) : ?>
					<h2 class="relative max-w-[1112px] font-display text-[26px] leading-[1.2] tracking-[-0.4px] md:text-[32px] lg:text-[35px]">
						<?php echo esc_html( $statement_heading ); ?>
					</h2>
				<?php else : ?>
					<span class="relative block" aria-hidden="true"></span>
				<?php endif; ?>

				<?php if ( $statement_text || $has_statement_button ) : ?>
					<div class="relative flex max-w-[1060px] flex-col items-start gap-5 md:gap-6">
						<?php if ( $statement_text ) : ?>
							<p class="font-display text-[18px] leading-[1.1] tracking-[-0.54px] md:text-[20px] md:tracking-[-0.6px] lg:text-[24px] lg:tracking-[-0.72px]">
								<?php echo nl2br( esc_html( $statement_text ) ); ?>
							</p>
						<?php endif; ?>
						<?php if ( $has_statement_button ) : ?>
							<?php gbp_the_button( $statement_button, 'night' ); ?>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<div class="relative min-h-[360px] w-full overflow-hidden bg-night md:min-h-[520px] lg:min-h-[836px]">
				<?php if ( $statement_url ) : ?>
					<img
						src="<?php echo esc_url( $statement_url ); ?>"
						alt="<?php echo esc_attr( gbp_image_alt( $statement_image ) ); ?>"
						class="absolute inset-0 h-full w-full object-cover object-center"
					/>
				<?php endif; ?>
				<?php if ( $statement_heading ) : ?>
					<h2 class="relative max-w-[1112px] px-5 pt-10 font-display text-[26px] leading-[1.2] tracking-[-0.4px] text-champagne md:px-10 md:pt-14 md:text-[32px] lg:px-[84px] lg:pt-20 lg:text-[35px]">
						<?php echo nl2br( esc_html( $statement_heading ) ); ?>
					</h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>
</section>
