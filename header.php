<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">

<a class="skip-link sr-only" href="#content"><?php esc_html_e( 'Skip to content', 'wp-starter' ); ?></a>

<header id="masthead" class="site-header" role="banner">
	<div class="container site-header__inner">

		<!-- Logo -->
		<div class="site-logo">
			<?php wp_starter_the_logo(); ?>
		</div>

		<!-- Primary Navigation -->
		<nav id="primary-nav" class="primary-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'wp-starter' ); ?>">
			<?php
			wp_nav_menu( [
				'theme_location' => 'primary',
				'menu_class'     => 'primary-nav__list',
				'container'      => false,
				'link_class'     => 'primary-nav__link',
				'fallback_cb'    => false,
				'depth'          => 2,
			] );
			?>
		</nav>

		<!-- Header Actions -->
		<div class="header-actions">
			<?php if ( function_exists( 'WC' ) ) : ?>
				<?php echo wp_starter_cart_count(); // phpcs:ignore ?>
			<?php endif; ?>

			<?php if ( is_user_logged_in() ) : ?>
				<a href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'dashboard' ) : get_dashboard_url() ); ?>" class="btn btn--sm btn--secondary"><?php esc_html_e( 'Account', 'wp-starter' ); ?></a>
			<?php else : ?>
				<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>" class="btn btn--sm btn--primary"><?php esc_html_e( 'Sign In', 'wp-starter' ); ?></a>
			<?php endif; ?>

			<button class="menu-toggle" id="menu-toggle" aria-controls="primary-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'wp-starter' ); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>

	</div>
</header>

<div id="content" class="site-content">
