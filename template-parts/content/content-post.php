<?php
/**
 * Template part: post card for loops.
 *
 * @package WPStarterTheme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="card__image">
			<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php the_post_thumbnail( 'starter-card', [ 'alt' => '' ] ); ?>
			</a>
		</div>
	<?php endif; ?>

	<div class="card__body">
		<div class="card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<span>&middot;</span>
			<span><?php echo esc_html( get_the_author() ); ?></span>
		</div>

		<h2 class="card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<?php if ( get_the_excerpt() ) : ?>
			<p class="card__excerpt"><?php echo esc_html( starter_truncate( get_the_excerpt(), 20 ) ); ?></p>
		<?php endif; ?>

		<a href="<?php the_permalink(); ?>" class="btn btn--secondary btn--sm" style="margin-top:var(--spacing-4);">
			<?php esc_html_e( 'Read More', 'wp-starter' ); ?>
			<?php echo wp_kses_post( starter_icon( 'arrow-right' ) ); ?>
		</a>
	</div>

</article>
