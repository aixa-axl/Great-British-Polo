<?php
/**
 * Page template. Renders the page_sections flexible field.
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="entry-content">
					<?php
					if ( function_exists( 'have_rows' ) && have_rows( 'page_sections' ) ) {
						while ( have_rows( 'page_sections' ) ) {
							the_row();

							$layout      = get_row_layout();
							$layout_path = locate_template(
								array(
									'templates/layouts/' . $layout . '.php',
								)
							);

							if ( $layout_path ) {
								include $layout_path;
							}
						}
					} else {
						?>
						<div class="mx-auto w-full max-w-7xl px-5 py-12">
							<?php the_content(); ?>
						</div>
						<?php
					}
					?>
				</div>
			</article>
			<?php
		}
	}
	?>
</main>

<?php
get_footer();
