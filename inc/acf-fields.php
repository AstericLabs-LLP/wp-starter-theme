<?php
/**
 * Advanced Custom Fields (ACF) field group definitions.
 * Only registers when ACF is active.
 *
 * @package WPStarterTheme
 */

if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

// ─── Hero Section fields ───────────────────────────────────────────────────────

acf_add_local_field_group( [
	'key'    => 'group_hero_section',
	'title'  => 'Hero Section',
	'fields' => [
		[
			'key'          => 'field_hero_eyebrow',
			'label'        => 'Eyebrow Text',
			'name'         => 'hero_eyebrow',
			'type'         => 'text',
			'instructions' => 'Small text above the main heading',
			'placeholder'  => 'Welcome to our store',
		],
		[
			'key'   => 'field_hero_heading',
			'label' => 'Heading',
			'name'  => 'hero_heading',
			'type'  => 'text',
		],
		[
			'key'   => 'field_hero_subheading',
			'label' => 'Subheading',
			'name'  => 'hero_subheading',
			'type'  => 'textarea',
			'rows'  => 3,
		],
		[
			'key'   => 'field_hero_cta_text',
			'label' => 'CTA Button Text',
			'name'  => 'hero_cta_text',
			'type'  => 'text',
		],
		[
			'key'   => 'field_hero_cta_url',
			'label' => 'CTA Button URL',
			'name'  => 'hero_cta_url',
			'type'  => 'url',
		],
		[
			'key'   => 'field_hero_image',
			'label' => 'Hero Image',
			'name'  => 'hero_image',
			'type'  => 'image',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		],
	],
	'location' => [
		[ [ 'param' => 'page_template', 'operator' => '==', 'value' => 'page-home.php' ] ],
	],
	'menu_order'            => 0,
	'position'              => 'normal',
	'style'                 => 'default',
	'label_placement'       => 'top',
	'instruction_placement' => 'label',
] );

// ─── Portfolio Item fields ─────────────────────────────────────────────────────

acf_add_local_field_group( [
	'key'    => 'group_portfolio_item',
	'title'  => 'Portfolio Details',
	'fields' => [
		[
			'key'   => 'field_portfolio_client',
			'label' => 'Client Name',
			'name'  => 'portfolio_client',
			'type'  => 'text',
		],
		[
			'key'   => 'field_portfolio_year',
			'label' => 'Year',
			'name'  => 'portfolio_year',
			'type'  => 'number',
			'min'   => 2000,
			'max'   => 2100,
		],
		[
			'key'     => 'field_portfolio_services',
			'label'   => 'Services',
			'name'    => 'portfolio_services',
			'type'    => 'checkbox',
			'choices' => [
				'web-design'    => 'Web Design',
				'development'   => 'Development',
				'branding'      => 'Branding',
				'seo'           => 'SEO',
				'copywriting'   => 'Copywriting',
			],
		],
		[
			'key'   => 'field_portfolio_url',
			'label' => 'Live URL',
			'name'  => 'portfolio_url',
			'type'  => 'url',
		],
		[
			'key'           => 'field_portfolio_gallery',
			'label'         => 'Gallery',
			'name'          => 'portfolio_gallery',
			'type'          => 'gallery',
			'return_format' => 'array',
			'preview_size'  => 'medium',
		],
	],
	'location' => [
		[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'portfolio' ] ],
	],
] );

// ─── Testimonial fields ────────────────────────────────────────────────────────

acf_add_local_field_group( [
	'key'    => 'group_testimonial',
	'title'  => 'Testimonial Details',
	'fields' => [
		[
			'key'   => 'field_testimonial_author',
			'label' => 'Author Name',
			'name'  => 'testimonial_author',
			'type'  => 'text',
		],
		[
			'key'   => 'field_testimonial_role',
			'label' => 'Author Role / Company',
			'name'  => 'testimonial_role',
			'type'  => 'text',
		],
		[
			'key'          => 'field_testimonial_rating',
			'label'        => 'Rating',
			'name'         => 'testimonial_rating',
			'type'         => 'number',
			'min'          => 1,
			'max'          => 5,
			'default_value' => 5,
		],
		[
			'key'           => 'field_testimonial_avatar',
			'label'         => 'Author Photo',
			'name'          => 'testimonial_avatar',
			'type'          => 'image',
			'return_format' => 'array',
		],
	],
	'location' => [
		[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'testimonial' ] ],
	],
] );

// ─── Team Member fields ────────────────────────────────────────────────────────

acf_add_local_field_group( [
	'key'    => 'group_team_member',
	'title'  => 'Team Member Details',
	'fields' => [
		[
			'key'   => 'field_team_role',
			'label' => 'Job Title',
			'name'  => 'team_role',
			'type'  => 'text',
		],
		[
			'key'   => 'field_team_bio',
			'label' => 'Short Bio',
			'name'  => 'team_bio',
			'type'  => 'textarea',
			'rows'  => 3,
		],
		[
			'key'     => 'field_team_socials',
			'label'   => 'Social Links',
			'name'    => 'team_socials',
			'type'    => 'group',
			'layout'  => 'table',
			'sub_fields' => [
				[ 'key' => 'field_team_linkedin', 'label' => 'LinkedIn', 'name' => 'linkedin', 'type' => 'url' ],
				[ 'key' => 'field_team_twitter',  'label' => 'Twitter/X', 'name' => 'twitter', 'type' => 'url' ],
				[ 'key' => 'field_team_github',   'label' => 'GitHub',   'name' => 'github',  'type' => 'url' ],
			],
		],
	],
	'location' => [
		[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'team_member' ] ],
	],
] );
