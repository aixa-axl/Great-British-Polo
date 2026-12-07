<?php
/**
 * Layout: legal_content
 * Left-aligned title, intro, and stacked policy sections (Privacy, Terms, etc.).
 */

$title    = get_sub_field( 'title' );
$intro    = get_sub_field( 'intro' );
$sections = get_sub_field( 'sections' );

$has_sections = is_array( $sections ) && ! empty( $sections );

if ( ! $title && ! $intro && ! $has_sections ) {
	return;
}
?>
<section class="bg-white px-5 py-16 text-night md:px-10 md:py-20 lg:px-32 lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1024px] flex-col items-start gap-6 md:gap-7 lg:gap-8">
		<?php if ( $title ) : ?>
			<h1 class="w-full font-display text-[28px] leading-[1.2] tracking-[-0.28px] md:text-[36px] md:tracking-[-0.36px] lg:text-[45px] lg:tracking-[-0.45px]">
				<?php echo esc_html( $title ); ?>
			</h1>
		<?php endif; ?>

		<?php if ( $intro ) : ?>
			<p class="w-full font-sans text-[17px] leading-[22px] tracking-[-0.5px] md:text-[18px] md:leading-[24px] md:tracking-[-0.54px] lg:text-[20px] lg:leading-[26px] lg:tracking-[-0.6px]">
				<?php echo nl2br( esc_html( $intro ) ); ?>
			</p>
		<?php endif; ?>

		<?php if ( $has_sections ) : ?>
			<div class="flex w-full flex-col items-start gap-3.5">
				<?php foreach ( $sections as $section ) : ?>
					<?php
					$heading = isset( $section['heading'] ) ? $section['heading'] : '';
					$body    = isset( $section['body'] ) ? $section['body'] : '';

					if ( ! $heading && ! $body ) {
						continue;
					}
					?>
					<div class="flex w-full flex-col items-start gap-1.5">
						<?php if ( $heading ) : ?>
							<h2 class="w-full font-sans text-[17px] leading-[1.2] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[21px] lg:tracking-[-0.63px]">
								<?php echo esc_html( $heading ); ?>
							</h2>
						<?php endif; ?>

						<?php if ( $body ) : ?>
							<div class="gbp-policy-body w-full font-sans text-[17px] leading-[1.2] tracking-[-0.5px] md:text-[19px] md:tracking-[-0.57px] lg:text-[21px] lg:tracking-[-0.63px]">
								<?php echo wp_kses_post( $body ); ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
