<?php
/**
 * Sidebar template.
 *
 * @package WPStarterTheme
 */

if ( ! is_active_sidebar( 'sidebar-blog' ) ) return;
?>

<aside id="secondary" class="widget-area" role="complementary">
	<?php dynamic_sidebar( 'sidebar-blog' ); ?>
</aside>
