<?php
/**
 * Default page template.
 *
 * @package WPStarterTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container" style="padding:var(--spacing-12) 0;max-width:var(--container-lg);">
		<?php
		while ( have_posts() ) :
			the_post();
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header" style="margin-bottom:var(--spacing-8);">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<div class="entry-content">
					<?php the_content(); ?>
					<?php wp_link_pages(); ?>
				</div>
			</article>

			<?php if ( comments_open() || get_comments_number() ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>

		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
