<?php
/**
 * WooCommerce customizations.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─── Remove default WooCommerce styles (we use our own) ───────────────────────

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// ─── Remove default WooCommerce wrappers ─────────────────────────────────────

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );

add_action( 'woocommerce_before_main_content', 'wp_starter_woo_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content',  'wp_starter_woo_wrapper_end', 10 );

function wp_starter_woo_wrapper_start(): void {
	echo '<main class="site-main"><div class="container"><div class="woo-layout">';
}

function wp_starter_woo_wrapper_end(): void {
	echo '</div></div></main>';
}

// ─── Product loop columns ─────────────────────────────────────────────────────

add_filter( 'loop_shop_columns', fn() => 3 );
add_filter( 'loop_shop_per_page', fn() => 12 );

// ─── Product thumbnail columns ────────────────────────────────────────────────

add_filter( 'woocommerce_product_thumbnails_columns', fn() => 4 );

// ─── Change "Add to cart" text ────────────────────────────────────────────────

add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => __( 'Add to Bag', 'wp-starter' ) );
add_filter( 'woocommerce_product_add_to_cart_text',        fn() => __( 'Add to Bag', 'wp-starter' ) );

// ─── Remove breadcrumbs on product pages (optional) ───────────────────────────

// remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

// ─── Cart item count in header ────────────────────────────────────────────────

function wp_starter_cart_count(): string {
	if ( ! function_exists( 'WC' ) ) return '';

	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$url   = wc_get_cart_url();

	return sprintf(
		'<a href="%s" class="cart-icon" aria-label="%s">
			<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6H19"/></svg>
			%s
		</a>',
		esc_url( $url ),
		esc_attr__( 'View cart', 'wp-starter' ),
		$count > 0 ? '<span class="cart-count">' . $count . '</span>' : ''
	);
}

// ─── Update cart count via AJAX ───────────────────────────────────────────────

add_filter( 'woocommerce_add_to_cart_fragments', 'wp_starter_woo_header_cart_count' );

function wp_starter_woo_header_cart_count( array $fragments ): array {
	$fragments['a.cart-icon'] = wp_starter_cart_count();
	return $fragments;
}

// ─── Related products limit ───────────────────────────────────────────────────

add_filter( 'woocommerce_output_related_products_args', function( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

// ─── Remove sidebar on WooCommerce pages ─────────────────────────────────────

add_action( 'widgets_init', function() {
	unregister_sidebar( 'shop' );
} );

// ─── Custom WooCommerce product card (loop template) ─────────────────────────

remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
remove_action( 'woocommerce_shop_loop_item_title',        'woocommerce_template_loop_product_title', 10 );
remove_action( 'woocommerce_after_shop_loop_item_title',  'woocommerce_template_loop_rating', 5 );
remove_action( 'woocommerce_after_shop_loop_item_title',  'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_after_shop_loop_item',        'woocommerce_template_loop_add_to_cart', 10 );

add_action( 'woocommerce_after_shop_loop_item', 'wp_starter_product_loop_card_content', 10 );

function wp_starter_product_loop_card_content(): void {
	global $product;
	if ( ! $product ) return;
	?>
	<div class="product-card__body">
		<?php
		$cats = wc_get_product_category_list( $product->get_id(), ', ' );
		if ( $cats ) echo '<div class="product-card__category">' . wp_strip_all_tags( $cats ) . '</div>';
		?>
		<h3 class="product-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>
		<div class="product-card__price">
			<?php echo wp_kses_post( $product->get_price_html() ); ?>
		</div>
		<div class="product-card__actions">
			<?php woocommerce_template_loop_add_to_cart(); ?>
		</div>
	</div>
	<?php
}

// ─── Checkout fields customization ────────────────────────────────────────────

add_filter( 'woocommerce_checkout_fields', function( $fields ) {
	// Remove company field from billing
	unset( $fields['billing']['billing_company'] );
	// Remove address line 2
	unset( $fields['billing']['billing_address_2'] );
	return $fields;
} );
