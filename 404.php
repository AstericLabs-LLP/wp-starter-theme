<?php get_header(); ?>

<main id="primary" class="site-main">
	<div class="container" style="padding:var(--spacing-20) 0;text-align:center;">
		<p style="font-size:6rem;font-weight:700;color:var(--color-border);line-height:1;">404</p>
		<h1><?php esc_html_e( 'Page Not Found', 'wp-starter' ); ?></h1>
		<p class="text-muted" style="margin:var(--spacing-4) 0 var(--spacing-8);">
			<?php esc_html_e( 'The page you\'re looking for doesn\'t exist or has been moved.', 'wp-starter' ); ?>
		</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary btn--lg">
			<?php esc_html_e( 'Back to Home', 'wp-starter' ); ?>
		</a>
	</div>
</main>

<?php get_footer(); ?>
