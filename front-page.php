<?php
/**
 * Front page template — shown when "Static Page" is set as homepage.
 *
 * @package WPStarterTheme
 */

get_header();

// ACF fields with fallbacks
$eyebrow  = starter_get_field( 'hero_eyebrow' )  ?: __( 'Welcome to Our Store', 'wp-starter' );
$heading  = starter_get_field( 'hero_heading' )  ?: get_bloginfo( 'name' );
$subhead  = starter_get_field( 'hero_subheading' ) ?: get_bloginfo( 'description' );
$cta_text = starter_get_field( 'hero_cta_text' ) ?: __( 'Shop Now', 'wp-starter' );
$cta_url  = starter_get_field( 'hero_cta_url' )  ?: ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '#' );
$img      = starter_get_field( 'hero_image' );
?>

<main id="primary" class="site-main">

	<!-- Hero -->
	<section class="hero">
		<div class="container">
			<div class="hero__inner">
				<div class="hero__content">
					<span class="hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<h1 class="hero__title"><?php echo esc_html( $heading ); ?></h1>
					<p class="hero__desc"><?php echo esc_html( $subhead ); ?></p>
					<div class="hero__actions">
						<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary btn--lg"><?php echo esc_html( $cta_text ); ?></a>
						<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'about' ) ) ); ?>" class="btn btn--secondary btn--lg"><?php esc_html_e( 'Learn More', 'wp-starter' ); ?></a>
					</div>
				</div>
				<?php if ( $img ) : ?>
					<div class="hero__image">
						<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" loading="eager">
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Featured Products -->
	<?php if ( function_exists( 'wc_get_products' ) ) : ?>
		<section class="section">
			<div class="container">
				<div class="text-center" style="margin-bottom:var(--spacing-12);">
					<h2><?php esc_html_e( 'Featured Products', 'wp-starter' ); ?></h2>
					<p class="text-muted"><?php esc_html_e( 'Handpicked just for you', 'wp-starter' ); ?></p>
				</div>

				<?php
				$featured = wc_get_products( [
					'status'   => 'publish',
					'limit'    => 4,
					'featured' => true,
				] );
				?>

				<?php if ( $featured ) : ?>
					<div class="woo-products">
						<?php foreach ( $featured as $product ) : ?>
							<div class="product-card">
								<div class="product-card__image">
									<a href="<?php echo esc_url( $product->get_permalink() ); ?>">
										<?php echo wp_kses_post( $product->get_image( 'starter-thumb' ) ); ?>
									</a>
								</div>
								<?php wp_starter_product_loop_card_content(); ?>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="text-center" style="margin-top:var(--spacing-8);">
						<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'View All Products', 'wp-starter' ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- Testimonials -->
	<section class="section section--alt">
		<div class="container">
			<div class="text-center" style="margin-bottom:var(--spacing-12);">
				<h2><?php esc_html_e( 'What Our Customers Say', 'wp-starter' ); ?></h2>
			</div>

			<?php
			$testimonials = get_posts( [
				'post_type'      => 'testimonial',
				'posts_per_page' => 3,
				'orderby'        => 'rand',
			] );
			?>

			<?php if ( $testimonials ) : ?>
				<div class="grid-cols-3">
					<?php foreach ( $testimonials as $t ) : setup_postdata( $t ); ?>
						<div class="card" style="padding:var(--spacing-6);">
							<?php
							$rating = (int) starter_get_field( 'testimonial_rating', $t->ID );
							if ( $rating ) echo wp_kses_post( starter_star_rating( $rating ) );
							?>
							<p style="margin-top:var(--spacing-4);font-style:italic;color:var(--color-text-muted);">
								&ldquo;<?php echo esc_html( get_the_content( '', false, $t ) ); ?>&rdquo;
							</p>
							<div style="display:flex;align-items:center;gap:var(--spacing-3);margin-top:var(--spacing-4);">
								<?php
								$avatar = starter_get_field( 'testimonial_avatar', $t->ID );
								if ( $avatar ) {
									echo '<img src="' . esc_url( $avatar['url'] ) . '" alt="' . esc_attr( $avatar['alt'] ) . '" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">';
								}
								?>
								<div>
									<p style="font-weight:600;margin-bottom:0;"><?php echo esc_html( starter_get_field( 'testimonial_author', $t->ID ) ); ?></p>
									<p style="font-size:var(--text-xs);color:var(--color-text-muted);margin-bottom:0;"><?php echo esc_html( starter_get_field( 'testimonial_role', $t->ID ) ); ?></p>
								</div>
							</div>
						</div>
					<?php endforeach; wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- Latest Blog Posts -->
	<section class="section">
		<div class="container">
			<div class="text-center" style="margin-bottom:var(--spacing-12);">
				<h2><?php esc_html_e( 'Latest from the Blog', 'wp-starter' ); ?></h2>
			</div>

			<?php
			$posts = get_posts( [
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'post_status'    => 'publish',
			] );

			if ( $posts ) : ?>
				<div class="grid-cols-3">
					<?php foreach ( $posts as $post ) : setup_postdata( $post ); ?>
						<?php get_template_part( 'template-parts/content/content', 'post' ); ?>
					<?php endforeach; wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php get_footer(); ?>
