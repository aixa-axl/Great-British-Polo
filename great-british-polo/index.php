<?php
/**
 * Fallback template.
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="mx-auto w-full max-w-7xl px-5 py-12">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-10' ); ?>>
					<h2 class="mb-3 text-3xl font-semibold">
						<a href="<?php the_permalink(); ?>" class="no-underline"><?php the_title(); ?></a>
					</h2>
					<div class="max-w-none">
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No posts found.', 'great-british-polo' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
