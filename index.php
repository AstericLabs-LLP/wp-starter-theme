<?php
/**
 * Main blog index template.
 *
 * @package WPStarterTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<div class="content-sidebar" style="padding:var(--spacing-12) 0;">

			<div class="posts-area">
				<?php if ( have_posts() ) : ?>

					<header class="page-header" style="margin-bottom:var(--spacing-8);">
						<?php
						if ( is_home() && ! is_front_page() ) {
							single_post_title( '<h1 class="page-title">', '</h1>' );
						} elseif ( is_archive() ) {
							the_archive_title( '<h1 class="page-title">', '</h1>' );
							the_archive_description( '<p class="archive-description">', '</p>' );
						}
						?>
					</header>

					<div class="posts-grid grid-cols-2">
						<?php while ( have_posts() ) : the_post(); ?>
							<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
						<?php endwhile; ?>
					</div>

					<?php wp_starter_pagination(); ?>

				<?php else : ?>
					<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
				<?php endif; ?>
			</div>

			<aside id="secondary" class="widget-area" role="complementary">
				<?php get_sidebar(); ?>
			</aside>

		</div>
	</div>
</main>

<?php get_footer(); ?>
