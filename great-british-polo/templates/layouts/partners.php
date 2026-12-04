<?php
/**
 * Layout: partners
 * Forest section with heading, intro, and tiered partner logo groups.
 */

$heading = get_sub_field( 'heading' );
$text    = get_sub_field( 'text' );
$groups  = get_sub_field( 'groups' );

$has_groups = is_array( $groups ) && $groups;

if ( ! $heading && ! $text && ! $has_groups ) {
	return;
}

$size_classes = array(
	'large'  => 'max-h-[120px] max-w-[140px] md:max-h-[150px] md:max-w-[160px] lg:max-h-[184px] lg:max-w-[184px]',
	'medium' => 'max-h-[72px] max-w-[220px] md:max-h-[100px] md:max-w-[280px] lg:max-h-[142px] lg:max-w-[348px]',
	'small'  => 'max-h-[56px] max-w-[200px] md:max-h-[70px] md:max-w-[260px] lg:max-h-[100px] lg:max-w-[357px]',
);

$gap_classes = array(
	'large'  => 'gap-8',
	'medium' => 'gap-14 md:gap-24 lg:gap-[180px] xl:gap-[266px]',
	'small'  => 'gap-10 md:gap-12 lg:gap-16 xl:gap-[80px]',
);

$row_height_classes = array(
	'large'  => 'sm:min-h-[120px] md:min-h-[150px] lg:min-h-[184px]',
	'medium' => 'sm:min-h-[72px] md:min-h-[100px] lg:min-h-[142px]',
	'small'  => 'sm:min-h-[56px] md:min-h-[70px] lg:min-h-[100px]',
);
?>
<section class="bg-forest px-5 py-16 text-center text-champagne md:px-10 md:py-20 lg:px-[103px] lg:py-[100px]">
	<div class="mx-auto flex w-full max-w-[1074px] flex-col items-center gap-12 md:gap-16 lg:gap-20">
		<?php if ( $heading || $text ) : ?>
			<div class="flex w-full max-w-[960px] flex-col items-center gap-6 md:gap-8 lg:gap-[34px]">
				<?php if ( $heading ) : ?>
					<h2 class="w-full font-display text-[32px] leading-[1.2] tracking-[-0.32px] md:text-[38px] md:tracking-[-0.38px] lg:text-[45px] lg:tracking-[-0.45px]">
						<?php echo esc_html( $heading ); ?>
					</h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<p class="w-full max-w-[840px] font-display text-[20px] leading-[1.2] tracking-[-0.2px] md:text-[24px] md:tracking-[-0.24px] lg:text-[28px] lg:tracking-[-0.28px]">
						<?php echo nl2br( esc_html( $text ) ); ?>
					</p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_groups ) : ?>
			<div class="flex w-full flex-col items-center gap-14 md:gap-16 lg:gap-[88px]">
				<?php foreach ( $groups as $group ) : ?>
					<?php
					$label = isset( $group['label'] ) ? $group['label'] : '';
					$size  = isset( $group['size'] ) ? $group['size'] : 'medium';
					$logos = isset( $group['logos'] ) && is_array( $group['logos'] ) ? $group['logos'] : array();

					if ( ! isset( $size_classes[ $size ] ) ) {
						$size = 'medium';
					}

					$logo_class = 'h-auto w-auto object-contain ' . $size_classes[ $size ];
					$row_gap    = $gap_classes[ $size ];
					$row_height = $row_height_classes[ $size ];

					$rendered = array();
					foreach ( $logos as $logo ) {
						$logo_image = isset( $logo['image'] ) ? $logo['image'] : null;
						$logo_url   = gbp_image_url( $logo_image );
						if ( ! $logo_url ) {
							continue;
						}
						$rendered[] = $logo;
					}

					if ( ! $label && ! $rendered ) {
						continue;
					}
					?>
					<div class="flex w-full flex-col items-center gap-8 md:gap-9 lg:gap-10">
						<?php if ( $label ) : ?>
							<p class="w-full font-sans text-[16px] uppercase leading-[1.2] tracking-[-0.48px] md:text-[18px] md:tracking-[-0.54px] lg:text-[21px] lg:tracking-[-0.63px]">
								<?php echo esc_html( $label ); ?>
							</p>
						<?php endif; ?>

						<?php if ( $rendered ) : ?>
							<ul class="m-0 flex list-none flex-col flex-wrap items-center justify-center p-0 sm:flex-row sm:items-center <?php echo esc_attr( $row_gap ); ?>">
								<?php foreach ( $rendered as $logo ) : ?>
									<?php
									$logo_image = isset( $logo['image'] ) ? $logo['image'] : null;
									$logo_url   = gbp_image_url( $logo_image );
									$logo_name  = isset( $logo['name'] ) ? $logo['name'] : '';
									$logo_link  = isset( $logo['link'] ) ? $logo['link'] : null;
									$alt        = $logo_name ? $logo_name : gbp_image_alt( $logo_image );

									$img = sprintf(
										'<img src="%s" alt="%s" class="%s" />',
										esc_url( $logo_url ),
										esc_attr( $alt ),
										esc_attr( $logo_class )
									);
									?>
									<li class="flex items-center justify-center <?php echo esc_attr( $row_height ); ?>">
										<?php if ( ! empty( $logo_link['url'] ) ) : ?>
											<a href="<?php echo esc_url( $logo_link['url'] ); ?>" class="inline-flex h-full items-center justify-center" <?php echo ! empty( $logo_link['target'] ) ? 'target="' . esc_attr( $logo_link['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
												<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											</a>
										<?php else : ?>
											<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
