<?php
/**
 * WooCommerce product loop card — overrides plugin default.
 * Place this file at: woocommerce/content-product.php
 *
 * @package WPStarterTheme
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( ! $product || ! $product->is_visible() ) return;
?>

<li <?php wc_product_class( 'product-card', $product ); ?>>

	<?php if ( $product->is_on_sale() ) : ?>
		<span class="product-card__badge product-card__badge--sale"><?php esc_html_e( 'Sale', 'wp-starter' ); ?></span>
	<?php endif; ?>

	<div class="product-card__image">
		<a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
			<?php echo wp_kses_post( $product->get_image( 'starter-thumb' ) ); ?>
		</a>
	</div>

	<div class="product-card__body">
		<?php
		$cats = wc_get_product_category_list( $product->get_id(), ', ' );
		if ( $cats ) echo '<p class="product-card__category">' . wp_strip_all_tags( $cats ) . '</p>';
		?>

		<h3 class="product-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<div class="product-card__price">
			<?php echo wp_kses_post( $product->get_price_html() ); ?>
		</div>

		<?php if ( $product->get_average_rating() ) : ?>
			<div class="product-card__rating">
				<?php echo wp_kses_post( wc_get_rating_html( $product->get_average_rating() ) ); ?>
				<span class="product-card__rating-count">(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
			</div>
		<?php endif; ?>

		<div class="product-card__actions">
			<?php
			echo apply_filters( // phpcs:ignore
				'woocommerce_loop_add_to_cart_link',
				sprintf(
					'<a href="%s" data-quantity="1" class="btn btn--primary btn--sm add_to_cart_button ajax_add_to_cart" data-product_id="%s" data-product_sku="%s" aria-label="%s" rel="nofollow">%s</a>',
					esc_url( $product->add_to_cart_url() ),
					esc_attr( $product->get_id() ),
					esc_attr( $product->get_sku() ),
					esc_attr( $product->add_to_cart_description() ),
					esc_html( $product->add_to_cart_text() )
				),
				$product
			);
			?>
			<a href="<?php the_permalink(); ?>" class="btn btn--secondary btn--sm"><?php esc_html_e( 'Details', 'wp-starter' ); ?></a>
		</div>
	</div>

</li>
