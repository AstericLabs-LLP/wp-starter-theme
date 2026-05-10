<?php get_header(); ?>

<main id="primary" class="site-main">
	<div class="container" style="padding:var(--spacing-12) 0;">
		<div class="content-sidebar">

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>

				<header class="entry-header" style="margin-bottom:var(--spacing-8);">
					<?php wp_starter_breadcrumbs(); ?>
					<?php the_title( '<h1 class="entry-title" style="margin-top:var(--spacing-4);">', '</h1>' ); ?>
					<?php wp_starter_post_meta(); ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-featured-image" style="margin-bottom:var(--spacing-8);border-radius:var(--radius-xl);overflow:hidden;">
						<?php the_post_thumbnail( 'starter-hero', [ 'alt' => get_the_title() ] ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					the_content( sprintf(
						wp_kses( __( 'Continue reading<span class="sr-only"> "%s"</span>', 'wp-starter' ), [ 'span' => [ 'class' => [] ] ] ),
						get_the_title()
					) );

					wp_link_pages( [
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'wp-starter' ),
						'after'  => '</div>',
					] );
					?>
				</div>

				<footer class="entry-footer" style="margin-top:var(--spacing-8);padding-top:var(--spacing-8);border-top:1px solid var(--color-border);">
					<?php the_tags( '<div class="post-tags">', '', '</div>' ); ?>
					<?php wp_starter_sharing_links(); ?>
				</footer>

			</article>

			<?php
			the_post_navigation( [
				'prev_text' => '&larr; %title',
				'next_text' => '%title &rarr;',
			] );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>

			<aside class="widget-area">
				<?php get_sidebar(); ?>
			</aside>

		</div>
	</div>
</main>

<?php get_footer(); ?>
