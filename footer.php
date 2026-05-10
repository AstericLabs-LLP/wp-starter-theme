<?php
/**
 * Footer template.
 *
 * @package WPStarterTheme
 */
?>

</div><!-- #content -->

<footer id="colophon" class="site-footer" role="contentinfo">
	<div class="container">
		<div class="footer-grid">

			<!-- Brand -->
			<div class="footer-brand">
				<div class="footer-brand__logo">
					<?php wp_starter_the_logo(); ?>
				</div>
				<p class="footer-brand__desc">
					<?php echo esc_html( get_bloginfo( 'description' ) ); ?>
				</p>

				<!-- Social links -->
				<div class="social-links" style="display:flex;gap:1rem;margin-top:1.5rem;">
					<?php
					$socials = [
						'facebook'  => 'Facebook',
						'instagram' => 'Instagram',
						'twitter'   => 'Twitter',
						'linkedin'  => 'LinkedIn',
						'youtube'   => 'YouTube',
					];
					foreach ( $socials as $key => $label ) :
						$url = get_theme_mod( "wp_starter_social_{$key}" );
						if ( $url ) :
					?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="<?php echo esc_attr( $label ); ?>">
							<?php echo esc_html( $label[0] ); ?>
						</a>
					<?php
						endif;
					endforeach;
					?>
				</div>
			</div>

			<!-- Footer widget areas -->
			<?php for ( $i = 1; $i <= 3; $i++ ) : ?>
				<div class="footer-col">
					<?php if ( is_active_sidebar( "footer-{$i}" ) ) : ?>
						<?php dynamic_sidebar( "footer-{$i}" ); ?>
					<?php else : ?>
						<h3 class="footer-heading"><?php printf( esc_html__( 'Links %d', 'wp-starter' ), $i ); ?></h3>
						<?php
						wp_nav_menu( [
							'theme_location' => 'footer',
							'menu_class'     => 'footer-links',
							'container'      => false,
							'fallback_cb'    => false,
							'depth'          => 1,
						] );
						?>
					<?php endif; ?>
				</div>
			<?php endfor; ?>

		</div><!-- .footer-grid -->

		<!-- Footer bottom bar -->
		<div class="footer-bottom">
			<p><?php echo wp_kses_post( get_theme_mod( 'wp_starter_footer_text', '&copy; ' . date( 'Y' ) . ' ' . get_bloginfo( 'name' ) . '. All rights reserved.' ) ); ?></p>
			<div class="footer-legal">
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer',
					'menu_class'     => 'footer-legal-links',
					'container'      => false,
					'fallback_cb'    => false,
					'depth'          => 1,
				] );
				?>
			</div>
		</div>

	</div><!-- .container -->
</footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
