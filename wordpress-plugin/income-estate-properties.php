<?php
/**
 * Plugin Name: Income Estate - Property Post Type & Custom Fields
 * Description: Registers the "property" custom post type, "property_category" taxonomy with default terms, and Secure Custom Fields (SCF / ACF) field groups (propertyDetails & propertyPage) with full WPGraphQL support for all editorial sections (Pricing, Virtual Tour Videos, Brochure, ROI Highlights, etc.).
 * Version:     1.2.0
 * Author:      Income Estate Architecture Team
 * License:     GPL-2.0-or-later
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Register Taxonomy ("property_category") & Custom Post Type ("property")
 */
function ie_register_property_schema() {

	/**
	 * Taxonomy: Property Category (property_category)
	 * Registered before CPT to ensure proper object association on initialization.
	 */
	$taxonomy_labels = array(
		'name'              => _x( 'Property Categories', 'taxonomy general name', 'income-estate' ),
		'singular_name'     => _x( 'Property Category', 'taxonomy singular name', 'income-estate' ),
		'search_items'      => __( 'Search Property Categories', 'income-estate' ),
		'all_items'         => __( 'All Property Categories', 'income-estate' ),
		'parent_item'       => __( 'Parent Property Category', 'income-estate' ),
		'parent_item_colon' => __( 'Parent Property Category:', 'income-estate' ),
		'edit_item'         => __( 'Edit Property Category', 'income-estate' ),
		'update_item'       => __( 'Update Property Category', 'income-estate' ),
		'add_new_item'      => __( 'Add New Property Category', 'income-estate' ),
		'new_item_name'     => __( 'New Property Category Name', 'income-estate' ),
		'menu_name'         => __( 'Categories', 'income-estate' ),
	);

	$taxonomy_args = array(
		'labels'              => $taxonomy_labels,
		'hierarchical'        => true,
		'public'              => true,
		'show_ui'             => true,
		'show_admin_column'   => true,
		'show_in_nav_menus'   => true,
		'show_tagcloud'       => false,
		'show_in_rest'        => true,
		'rewrite'             => array( 'slug' => 'property-category' ),
		// WPGraphQL Configuration
		'show_in_graphql'     => true,
		'graphql_single_name' => 'propertyCategory',
		'graphql_plural_name' => 'propertyCategories',
	);

	register_taxonomy( 'property_category', array( 'property' ), $taxonomy_args );

	/**
	 * Custom Post Type: Property (property)
	 */
	$cpt_labels = array(
		'name'               => _x( 'Properties', 'post type general name', 'income-estate' ),
		'singular_name'      => _x( 'Property', 'post type singular name', 'income-estate' ),
		'menu_name'          => _x( 'Properties', 'admin menu', 'income-estate' ),
		'name_admin_bar'     => _x( 'Property', 'add new on admin bar', 'income-estate' ),
		'add_new'            => _x( 'Add New', 'property', 'income-estate' ),
		'add_new_item'       => __( 'Add New Property', 'income-estate' ),
		'new_item'           => __( 'New Property', 'income-estate' ),
		'edit_item'          => __( 'Edit Property', 'income-estate' ),
		'view_item'          => __( 'View Property', 'income-estate' ),
		'all_items'          => __( 'All Properties', 'income-estate' ),
		'search_items'       => __( 'Search Properties', 'income-estate' ),
		'parent_item_colon'  => __( 'Parent Properties:', 'income-estate' ),
		'not_found'          => __( 'No properties found.', 'income-estate' ),
		'not_found_in_trash' => __( 'No properties found in Trash.', 'income-estate' ),
	);

	$cpt_args = array(
		'labels'              => $cpt_labels,
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'query_var'           => true,
		'rewrite'             => array( 'slug' => 'properties' ),
		'capability_type'     => 'post',
		'has_archive'         => true,
		'hierarchical'        => false,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-building',
		'supports'            => array( 'title', 'editor', 'thumbnail' ),
		'taxonomies'          => array( 'property_category' ),
		'show_in_rest'        => true,
		// WPGraphQL Configuration
		'show_in_graphql'     => true,
		'graphql_single_name' => 'property',
		'graphql_plural_name' => 'properties',
	);

	register_post_type( 'property', $cpt_args );
}
add_action( 'init', 'ie_register_property_schema', 10 );

/**
 * 2. Register Taxonomy ("news_category") & Custom Post Type ("news") with WPGraphQL
 */
function ie_register_news_schema() {

	/**
	 * Taxonomy: News Category (news_category)
	 */
	$taxonomy_labels = array(
		'name'              => _x( 'News Categories', 'taxonomy general name', 'income-estate' ),
		'singular_name'     => _x( 'News Category', 'taxonomy singular name', 'income-estate' ),
		'search_items'      => __( 'Search News Categories', 'income-estate' ),
		'all_items'         => __( 'All News Categories', 'income-estate' ),
		'parent_item'       => __( 'Parent News Category', 'income-estate' ),
		'parent_item_colon' => __( 'Parent News Category:', 'income-estate' ),
		'edit_item'         => __( 'Edit News Category', 'income-estate' ),
		'update_item'       => __( 'Update News Category', 'income-estate' ),
		'add_new_item'      => __( 'Add New News Category', 'income-estate' ),
		'new_item_name'     => __( 'New News Category Name', 'income-estate' ),
		'menu_name'         => __( 'News Categories', 'income-estate' ),
	);

	$taxonomy_args = array(
		'labels'              => $taxonomy_labels,
		'hierarchical'        => true,
		'public'              => true,
		'show_ui'             => true,
		'show_admin_column'   => true,
		'show_in_nav_menus'   => true,
		'show_tagcloud'       => false,
		'show_in_rest'        => true,
		'rewrite'             => array( 'slug' => 'news-category' ),
		// WPGraphQL Configuration for Headless WordPress
		'show_in_graphql'     => true,
		'graphql_single_name' => 'newsCategory',
		'graphql_plural_name' => 'newsCategories',
	);

	register_taxonomy( 'news_category', array( 'news' ), $taxonomy_args );

	/**
	 * Custom Post Type: News (news)
	 */
	$cpt_labels = array(
		'name'               => _x( 'News', 'post type general name', 'income-estate' ),
		'singular_name'      => _x( 'News Item', 'post type singular name', 'income-estate' ),
		'menu_name'          => _x( 'News', 'admin menu', 'income-estate' ),
		'name_admin_bar'     => _x( 'News', 'add new on admin bar', 'income-estate' ),
		'add_new'            => _x( 'Add New', 'news', 'income-estate' ),
		'add_new_item'       => __( 'Add New News Article', 'income-estate' ),
		'new_item'           => __( 'New News Article', 'income-estate' ),
		'edit_item'          => __( 'Edit News Article', 'income-estate' ),
		'view_item'          => __( 'View News Article', 'income-estate' ),
		'all_items'          => __( 'All News', 'income-estate' ),
		'search_items'       => __( 'Search News', 'income-estate' ),
		'parent_item_colon'  => __( 'Parent News:', 'income-estate' ),
		'not_found'          => __( 'No news articles found.', 'income-estate' ),
		'not_found_in_trash' => __( 'No news articles found in Trash.', 'income-estate' ),
	);

	$cpt_args = array(
		'labels'              => $cpt_labels,
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'query_var'           => true,
		'rewrite'             => array( 'slug' => 'news' ),
		'capability_type'     => 'post',
		'has_archive'         => true,
		'hierarchical'        => false,
		'menu_position'       => 6,
		'menu_icon'           => 'dashicons-format-aside',
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author' ),
		'taxonomies'          => array( 'news_category' ),
		'show_in_rest'        => true,
		// WPGraphQL Configuration for Headless WordPress
		'show_in_graphql'     => true,
		'graphql_single_name' => 'newsItem',
		'graphql_plural_name' => 'newsItems',
	);

	register_post_type( 'news', $cpt_args );
}
add_action( 'init', 'ie_register_news_schema', 10 );

/**
 * 3. Pre-register Default Taxonomy Terms
 * Automatically seeds default terms for "property_category" & "news_category" on init if they do not exist.
 */
function ie_seed_default_property_categories() {
	$default_terms = array(
		'ROI Properties',
		'Branded Residences',
		'Other Properties',
	);

	foreach ( $default_terms as $term_name ) {
		if ( ! term_exists( $term_name, 'property_category' ) ) {
			wp_insert_term(
				$term_name,
				'property_category',
				array(
					'slug' => sanitize_title( $term_name ),
				)
			);
		}
	}

	$default_news_terms = array(
		'Market News',
		'Policy & FEMA',
		'Hospitality Insights',
		'Infrastructure',
	);

	foreach ( $default_news_terms as $news_term ) {
		if ( ! term_exists( $news_term, 'news_category' ) ) {
			wp_insert_term(
				$news_term,
				'news_category',
				array(
					'slug' => sanitize_title( $news_term ),
				)
			);
		}
	}
}
add_action( 'init', 'ie_seed_default_property_categories', 20 );

/**
 * 3. Register SCF (Secure Custom Fields / ACF) Field Group 1: "Property Details" (propertyDetails)
 */
function ie_register_property_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_property_details',
			'title'                 => 'Property Details',
			'fields'                => array(
				array(
					'key'                => 'field_property_location',
					'label'              => 'Location',
					'name'               => 'location',
					'type'               => 'text',
					'instructions'       => 'Enter property location (e.g. Downtown Dubai)',
					'required'           => 0,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'location',
				),
				array(
					'key'                => 'field_property_price_display',
					'label'              => 'Price Display',
					'name'               => 'price_display',
					'type'               => 'text',
					'instructions'       => 'Enter price display text (e.g. Starting from $500,000)',
					'required'           => 0,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'priceDisplay',
				),
				array(
					'key'                => 'field_property_total_units',
					'label'              => 'Total Units',
					'name'               => 'total_units',
					'type'               => 'text',
					'instructions'       => 'Enter total units count (e.g. 150 Units)',
					'required'           => 0,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'totalUnits',
				),
				array(
					'key'                => 'field_property_annual_roi',
					'label'              => 'Annual ROI',
					'name'               => 'annual_roi',
					'type'               => 'text',
					'instructions'       => 'Enter expected annual ROI percentage (e.g. 8.5%)',
					'required'           => 0,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'annualRoi',
				),
				array(
					'key'                => 'field_property_start_invest_link',
					'label'              => 'Start Invest Link',
					'name'               => 'start_invest_link',
					'type'               => 'url',
					'instructions'       => 'Enter direct target URL for investment action',
					'required'           => 0,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'startInvestLink',
				),
				array(
					'key'                => 'field_property_gallery_images',
					'label'              => 'Gallery Images',
					'name'               => 'gallery_images',
					'type'               => 'gallery',
					'instructions'       => 'Upload image gallery for the property listing',
					'required'           => 0,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'galleryImages',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'property',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => 'Custom field details for property listings.',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'propertyDetails',
		) );
	}
}
add_action( 'acf/init', 'ie_register_property_scf_fields' );

/**
 * 4. Register SCF Field Group 2: "Property Detail Page" (propertyPage)
 * Provides comprehensive data fields for single property detail pages with full dynamic sections.
 */
function ie_register_property_page_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_property_detail_page',
			'title'                 => 'Property Detail Page',
			'fields'                => array(

				// ==========================================
				// TAB 1: HERO & KEY INVESTMENT SPECIFICATIONS
				// ==========================================
				array(
					'key'       => 'tab_hero_specs',
					'label'     => '📌 Hero & Specs',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_title_accent',
					'label'              => 'Title Accent',
					'name'               => 'title_accent',
					'type'               => 'text',
					'instructions'       => 'Secondary accent title in gold/italic (e.g. "Arcadia" for Skyline Arcadia)',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'titleAccent',
				),
				array(
					'key'                => 'field_pd_hero_label',
					'label'              => 'Hero Label / Badge',
					'name'               => 'hero_label',
					'type'               => 'text',
					'instructions'       => 'Tagline on hero banner (e.g. "Premium Commercial Investment")',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroLabel',
				),
				array(
					'key'                => 'field_pd_hero_image',
					'label'              => 'Hero Background Image',
					'name'               => 'hero_image',
					'type'               => 'image',
					'return_format'      => 'array',
					'preview_size'       => 'medium',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroImage',
				),
				array(
					'key'                => 'field_pd_property_type',
					'label'              => 'Property Type',
					'name'               => 'property_type',
					'type'               => 'text',
					'instructions'       => 'e.g. "Commercial Office", "Luxury Resort Suite", "Retail Showroom"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'propertyType',
				),
				array(
					'key'                => 'field_pd_possession',
					'label'              => 'Possession Status',
					'name'               => 'possession',
					'type'               => 'text',
					'instructions'       => 'e.g. "Ready to Buy", "Dec 2026", "Immediate"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'possession',
				),
				array(
					'key'                => 'field_pd_project_scope',
					'label'              => 'Project Scope / Units',
					'name'               => 'project_scope',
					'type'               => 'text',
					'instructions'       => 'e.g. "8 Exclusive Units", "Phase 1 Open", "64 Suites"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'projectScope',
				),
				array(
					'key'                => 'field_pd_size_area',
					'label'              => 'Total Land / Project Area',
					'name'               => 'size_area',
					'type'               => 'text',
					'instructions'       => 'e.g. "1100 SqYd (Bigha)", "45,000 Sq.Ft."',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'sizeArea',
				),
				array(
					'key'                => 'field_pd_price_starting',
					'label'              => 'Price Starting',
					'name'               => 'price_starting',
					'type'               => 'text',
					'instructions'       => 'Formatted price text (e.g. "From ₹ 70 LACS.")',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'priceStarting',
				),
				array(
					'key'                => 'field_pd_rental_yield',
					'label'              => 'Rental Yield',
					'name'               => 'rental_yield',
					'type'               => 'text',
					'instructions'       => 'e.g. "9.0%"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'rentalYield',
				),
				array(
					'key'                => 'field_pd_target_irr',
					'label'              => 'Target IRR',
					'name'               => 'target_irr',
					'type'               => 'text',
					'instructions'       => 'e.g. "12.0%"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'targetIrr',
				),

				// ==========================================
				// TAB 2: EDITORIAL OVERVIEW & BROCHURE
				// ==========================================
				array(
					'key'       => 'tab_overview_brochure',
					'label'     => '📌 Overview & Brochure',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_brochure_file',
					'label'              => 'Brochure PDF Document',
					'name'               => 'brochure_file',
					'type'               => 'file',
					'return_format'      => 'array',
					'instructions'       => 'Upload property brochure PDF for the "DOWNLOAD BROCHURE" button',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'brochureFile',
				),
				array(
					'key'                => 'field_pd_brochure_url',
					'label'              => 'External Brochure URL (Optional Fallback)',
					'name'               => 'brochure_url',
					'type'               => 'url',
					'instructions'       => 'Direct link if hosting PDF externally (e.g. Google Drive, S3)',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'brochureUrl',
				),
				array(
					'key'                => 'field_pd_overview_tag',
					'label'              => 'Overview Sub-Tag',
					'name'               => 'overview_tag',
					'type'               => 'text',
					'instructions'       => 'e.g. "Project Overview"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewTag',
				),
				array(
					'key'                => 'field_pd_overview_heading',
					'label'              => 'Overview Heading Main',
					'name'               => 'overview_heading',
					'type'               => 'text',
					'instructions'       => 'e.g. "A Commercial Landmark"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewHeading',
				),
				array(
					'key'                => 'field_pd_overview_heading_accent',
					'label'              => 'Overview Heading Accent',
					'name'               => 'overview_heading_accent',
					'type'               => 'text',
					'instructions'       => 'Italicized accent line (e.g. "Built for Investors")',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewHeadingAccent',
				),
				array(
					'key'                => 'field_pd_overview_text1',
					'label'              => 'Overview Paragraph 1',
					'name'               => 'overview_text1',
					'type'               => 'textarea',
					'rows'               => 4,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewText1',
				),
				array(
					'key'                => 'field_pd_overview_text2',
					'label'              => 'Overview Paragraph 2',
					'name'               => 'overview_text2',
					'type'               => 'textarea',
					'rows'               => 4,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewText2',
				),
				array(
					'key'                => 'field_pd_main_image',
					'label'              => 'Overview Main Image',
					'name'               => 'main_image',
					'type'               => 'image',
					'return_format'      => 'array',
					'preview_size'       => 'medium',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'mainImage',
				),
				array(
					'key'                => 'field_pd_thumb_image',
					'label'              => 'Overview Thumbnail Image',
					'name'               => 'thumb_image',
					'type'               => 'image',
					'return_format'      => 'array',
					'preview_size'       => 'thumbnail',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'thumbImage',
				),

				// ==========================================
				// TAB 3: READ FULL STORY MODAL CONTENT
				// ==========================================
				array(
					'key'       => 'tab_full_story',
					'label'     => '📌 Full Story Narrative Modal',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_overview_full_story',
					'label'              => 'Overview Full Story (Modal Paragraphs)',
					'name'               => 'overview_full_story',
					'type'               => 'repeater',
					'layout'             => 'row',
					'button_label'       => 'Add Story Paragraph',
					'instructions'       => 'Multi-paragraph in-depth narrative opened when clicking "READ FULL STORY"',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewFullStory',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_story_para',
							'label'              => 'Paragraph',
							'name'               => 'paragraph',
							'type'               => 'textarea',
							'rows'               => 3,
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'paragraph',
						),
					),
				),
				array(
					'key'                => 'field_pd_overview_highlights',
					'label'              => 'Overview Key Takeaways (Modal Bullets)',
					'name'               => 'overview_highlights',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Takeaway Bullet',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'overviewHighlights',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_overview_hl_text',
							'label'              => 'Bullet Point',
							'name'               => 'highlight',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'highlight',
						),
					),
				),

				// ==========================================
				// TAB 4: FACTS STRIP
				// ==========================================
				array(
					'key'       => 'tab_facts',
					'label'     => '📌 At a Glance Facts',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_facts',
					'label'              => 'Facts Strip',
					'name'               => 'facts',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Fact',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'facts',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_facts_val',
							'label'              => 'Value',
							'name'               => 'val',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'val',
						),
						array(
							'key'                => 'field_pd_facts_lbl',
							'label'              => 'Label',
							'name'               => 'lbl',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'lbl',
						),
					),
				),

				// ==========================================
				// TAB 5: PROJECT HIGHLIGHTS & IMAGES
				// ==========================================
				array(
					'key'       => 'tab_highlights',
					'label'     => '📌 Project Highlights & Images',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_highlights_intro',
					'label'              => 'Highlights Section Intro Text',
					'name'               => 'highlights_intro',
					'type'               => 'text',
					'instructions'       => 'Subtitle text above highlights (e.g. Institutional grade commercial development engineered for long-term lease yield.)',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'highlightsIntro',
				),
				array(
					'key'                => 'field_pd_roi_front_image',
					'label'              => '📸 Project Highlights Image (Main Right Banner)',
					'name'               => 'roi_front_image',
					'type'               => 'image',
					'return_format'      => 'array',
					'preview_size'       => 'medium',
					'instructions'       => 'Front image displayed next to the Project Highlights checklist. If empty, the checklist will span full width.',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'roiFrontImage',
				),
				array(
					'key'                => 'field_pd_roi_back_image',
					'label'              => '📸 Project Highlights Image 2 (Background Stack - Optional)',
					'name'               => 'roi_back_image',
					'type'               => 'image',
					'return_format'      => 'array',
					'preview_size'       => 'medium',
					'instructions'       => 'Background image stacked behind the front image in Project Highlights',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'roiBackImage',
				),
				array(
					'key'                => 'field_pd_project_highlights',
					'label'              => 'Project Highlights List (Checkmarks)',
					'name'               => 'project_highlights',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Project Highlight',
					'instructions'       => 'Checklist of core investment advantages shown in the Project Highlights section',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'projectHighlights',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_ph_text',
							'label'              => 'Highlight Point',
							'name'               => 'highlight',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'highlight',
						),
					),
				),

				// ==========================================
				// TAB 6: ROI METRICS & TENANTS
				// ==========================================
				array(
					'key'       => 'tab_roi_metrics',
					'label'     => '📌 ROI Metrics & Tenants',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_roi_metrics',
					'label'              => 'ROI Metrics Grid',
					'name'               => 'roi_metrics',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Metric',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'roiMetrics',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_roi_metrics_label',
							'label'              => 'Label',
							'name'               => 'label',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'label',
						),
						array(
							'key'                => 'field_pd_roi_metrics_val',
							'label'              => 'Value',
							'name'               => 'val',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'val',
						),
						array(
							'key'                => 'field_pd_roi_metrics_is_gold',
							'label'              => 'Gold Highlight Accent',
							'name'               => 'is_gold',
							'type'               => 'true_false',
							'ui'                 => 1,
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'isGold',
						),
					),
				),
				array(
					'key'                => 'field_pd_tenants',
					'label'              => 'Tenants & Operators',
					'name'               => 'tenants',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Tenant',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'tenants',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_tenants_name',
							'label'              => 'Tenant Name',
							'name'               => 'name',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'name',
						),
						array(
							'key'                => 'field_pd_tenants_detail',
							'label'              => 'Lease Detail',
							'name'               => 'detail',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'detail',
						),
					),
				),

				// ==========================================
				// TAB 7: BENTO VISUAL GALLERY
				// ==========================================
				array(
					'key'       => 'tab_gallery',
					'label'     => '📌 Bento Visual Gallery',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_gallery',
					'label'              => 'Bento Visual Gallery',
					'name'               => 'gallery',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Gallery Item',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'gallery',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_gallery_image',
							'label'              => 'Image',
							'name'               => 'image',
							'type'               => 'image',
							'return_format'      => 'array',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'image',
						),
						array(
							'key'                => 'field_pd_gallery_label',
							'label'              => 'Label / Caption',
							'name'               => 'label',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'label',
						),
						array(
							'key'                => 'field_pd_gallery_grid_class',
							'label'              => 'Grid Layout Slot',
							'name'               => 'grid_class',
							'type'               => 'select',
							'choices'            => array(
								'pd2-gi-1' => 'Slot 1 (Large Main / Full Width)',
								'pd2-gi-2' => 'Slot 2 (Top Right)',
								'pd2-gi-3' => 'Slot 3 (Mid Right)',
								'pd2-gi-4' => 'Slot 4 (Bottom Left)',
								'pd2-gi-5' => 'Slot 5 (Bottom Mid)',
								'pd2-gi-6' => 'Slot 6 (Bottom Right)',
							),
							'default_value'      => 'pd2-gi-1',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'gridClass',
						),
					),
				),

				// ==========================================
				// TAB 8: SPACE & PRICING CONFIGURATIONS
				// ==========================================
				array(
					'key'       => 'tab_pricing',
					'label'     => '📌 Space & Pricing Table',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_unit_configurations',
					'label'              => 'Space & Pricing Configurations',
					'name'               => 'unit_configurations',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Unit Configuration',
					'instructions'       => 'Inventory units displayed in the Space & Pricing table',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'unitConfigurations',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_unit_type',
							'label'              => 'Unit Type',
							'name'               => 'type',
							'type'               => 'text',
							'instructions'       => 'e.g. Studio Suite, 1 BHK Executive, Retail Showroom',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'type',
						),
						array(
							'key'                => 'field_pd_unit_size',
							'label'              => 'Size / Area',
							'name'               => 'size',
							'type'               => 'text',
							'instructions'       => 'e.g. 450 - 620 Sq.Ft., 1,250 Sq.Ft.',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'size',
						),
						array(
							'key'                => 'field_pd_unit_price',
							'label'              => 'Price Starting',
							'name'               => 'price',
							'type'               => 'text',
							'instructions'       => 'e.g. ₹ 70 Lakhs, ₹ 1.45 Cr',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'price',
						),
						array(
							'key'                => 'field_pd_unit_payment_plan',
							'label'              => 'Payment Plan Option',
							'name'               => 'payment_plan',
							'type'               => 'text',
							'instructions'       => 'e.g. 40:60 SLB Plan, Construction Linked',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'paymentPlan',
						),
					),
				),

				// ==========================================
				// TAB 9: VIRTUAL TOUR & ROUTE VIDEOS
				// ==========================================
				array(
					'key'       => 'tab_videos',
					'label'     => '📌 Virtual Tour & Videos',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_videos',
					'label'              => 'Virtual Tour & Route Videos',
					'name'               => 'videos',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Video Tour Item',
					'instructions'       => 'Interactive video player & playlist items for the Route Experience and Virtual Tour section',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'videos',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_vid_id',
							'label'              => 'Video ID / Slug',
							'name'               => 'id',
							'type'               => 'text',
							'instructions'       => 'e.g. video-route-1, video-drone-1',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'id',
						),
						array(
							'key'                => 'field_pd_vid_title',
							'label'              => 'Video Title',
							'name'               => 'title',
							'type'               => 'text',
							'instructions'       => 'e.g. Airport to Property Scenic Route',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_pd_vid_category',
							'label'              => 'Category Type',
							'name'               => 'category',
							'type'               => 'select',
							'choices'            => array(
								'route'        => 'Route Experience (Road / Connectivity)',
								'drone'        => 'Drone Flythrough (Aerial 360)',
								'walkthrough'  => 'Virtual Interior Tour (Walkthrough)',
								'construction' => 'Site Construction Update',
							),
							'default_value'      => 'route',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'category',
						),
						array(
							'key'                => 'field_pd_vid_cat_label',
							'label'              => 'Badge Label',
							'name'               => 'category_label',
							'type'               => 'text',
							'instructions'       => 'e.g. 4K Route Drive, Aerial 360, Interior Walkthrough',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'categoryLabel',
						),
						array(
							'key'                => 'field_pd_vid_duration',
							'label'              => 'Duration',
							'name'               => 'duration',
							'type'               => 'text',
							'instructions'       => 'e.g. 3:45, 5:20',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'duration',
						),
						array(
							'key'                => 'field_pd_vid_poster',
							'label'              => 'Poster Thumbnail Image',
							'name'               => 'poster_image',
							'type'               => 'image',
							'return_format'      => 'array',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'posterImage',
						),
						array(
							'key'                => 'field_pd_vid_url',
							'label'              => 'Video File URL (MP4 / WebM)',
							'name'               => 'video_url',
							'type'               => 'text',
							'instructions'       => 'Direct video URL (e.g. https://domain.com/videos/route.mp4) or hosted asset URL',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'videoUrl',
						),
						array(
							'key'                => 'field_pd_vid_desc',
							'label'              => 'Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'rows'               => 3,
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
						array(
							'key'                => 'field_pd_vid_waypoints',
							'label'              => 'Route Waypoints / Milestones',
							'name'               => 'waypoints',
							'type'               => 'repeater',
							'layout'             => 'table',
							'button_label'       => 'Add Waypoint',
							'instructions'       => 'Key locations or timestamps covered in this video',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'waypoints',
							'sub_fields'         => array(
								array(
									'key'                => 'field_pd_wp_marker',
									'label'              => 'Time / Marker',
									'name'               => 'marker',
									'type'               => 'text',
									'instructions'       => 'e.g. 00:30, 01:45',
									'show_in_graphql'    => 1,
									'graphql_field_name' => 'marker',
								),
								array(
									'key'                => 'field_pd_wp_title',
									'label'              => 'Location / Landmark',
									'name'               => 'title',
									'type'               => 'text',
									'instructions'       => 'e.g. NH-48 Expressway Exit',
									'show_in_graphql'    => 1,
									'graphql_field_name' => 'title',
								),
								array(
									'key'                => 'field_pd_wp_desc',
									'label'              => 'Description',
									'name'               => 'desc',
									'type'               => 'text',
									'instructions'       => 'e.g. Smooth signal-free 6-lane connectivity',
									'show_in_graphql'    => 1,
									'graphql_field_name' => 'desc',
								),
							),
						),
					),
				),

				// ==========================================
				// TAB 10: AMENITIES
				// ==========================================
				array(
					'key'       => 'tab_amenities',
					'label'     => '📌 Property Amenities',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_amenities',
					'label'              => 'Property Amenities',
					'name'               => 'amenities',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Amenity',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'amenities',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_amenities_name',
							'label'              => 'Amenity Name',
							'name'               => 'name',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'name',
						),
						array(
							'key'                => 'field_pd_amenities_icon_type',
							'label'              => 'Icon Type',
							'name'               => 'icon_type',
							'type'               => 'select',
							'choices'            => array(
								'lease'    => 'Lease Guarantee',
								'parking'  => 'Basement Parking',
								'security' => '24/7 Security',
								'view'     => 'Panoramic View',
								'interior' => 'Hotel Interior',
								'managed'  => 'Managed Operations',
								'pool'     => 'Swimming Pool',
								'spa'      => 'Spa & Wellness',
							),
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'iconType',
						),
					),
				),

				// ==========================================
				// TAB 11: LOCATION & CONNECTIVITY
				// ==========================================
				array(
					'key'       => 'tab_location',
					'label'     => '📌 Micro-Market & Location',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_location_desc',
					'label'              => 'Location Micro-Market Description',
					'name'               => 'location_desc',
					'type'               => 'textarea',
					'rows'               => 3,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'locationDesc',
				),
				array(
					'key'                => 'field_pd_map_embed_url',
					'label'              => 'Google Maps Embed URL',
					'name'               => 'map_embed_url',
					'type'               => 'url',
					'instructions'       => 'Paste the https://www.google.com/maps/embed?... URL',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'mapEmbedUrl',
				),
				array(
					'key'                => 'field_pd_nearby',
					'label'              => 'Nearby Transit & Connectivity',
					'name'               => 'nearby',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Location',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'nearby',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_nearby_name',
							'label'              => 'Location Name',
							'name'               => 'name',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'name',
						),
						array(
							'key'                => 'field_pd_nearby_dist',
							'label'              => 'Distance / Duration',
							'name'               => 'dist',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'dist',
						),
					),
				),

				// ==========================================
				// TAB 12: STRUCTURED PAYMENT PLAN
				// ==========================================
				array(
					'key'       => 'tab_payment',
					'label'     => '📌 Payment Milestones',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_payment_plan',
					'label'              => 'Structured Payment Plan',
					'name'               => 'payment_plan',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Milestone',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'paymentPlan',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_payment_plan_milestone',
							'label'              => 'Milestone',
							'name'               => 'milestone',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'milestone',
						),
						array(
							'key'                => 'field_pd_payment_plan_timeline',
							'label'              => 'Timeline',
							'name'               => 'timeline',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'timeline',
						),
						array(
							'key'                => 'field_pd_payment_plan_percent',
							'label'              => 'Percentage (%)',
							'name'               => 'percent',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'percent',
						),
						array(
							'key'                => 'field_pd_payment_plan_amount',
							'label'              => 'Amount (INR) (e.g. ₹ 27,50,000)',
							'name'               => 'amount',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'amount',
						),
						array(
							'key'                => 'field_pd_payment_plan_is_highlight',
							'label'              => 'Highlight Milestone',
							'name'               => 'is_highlight',
							'type'               => 'true_false',
							'ui'                 => 1,
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'isHighlight',
						),
					),
				),

				// ==========================================
				// TAB 13: LIVE CONSTRUCTION PROGRESS
				// ==========================================
				array(
					'key'       => 'tab_construction',
					'label'     => '📌 Live Construction Progress',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_construction_stages',
					'label'              => 'Live Construction Progress',
					'name'               => 'construction_stages',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Stage',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'constructionStages',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_construction_stages_image',
							'label'              => 'Stage Photo',
							'name'               => 'image',
							'type'               => 'image',
							'return_format'      => 'array',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'image',
						),
						array(
							'key'                => 'field_pd_construction_stages_overlay',
							'label'              => 'Overlay Label / Date',
							'name'               => 'overlay',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'overlay',
						),
					),
				),

				// ==========================================
				// TAB 14: PROPERTY FAQS
				// ==========================================
				array(
					'key'       => 'tab_faqs',
					'label'     => '📌 Investment FAQs',
					'type'      => 'tab',
					'placement' => 'top',
					'endpoint'  => 0,
				),
				array(
					'key'                => 'field_pd_faqs',
					'label'              => 'Property FAQs',
					'name'               => 'faqs',
					'type'               => 'repeater',
					'layout'             => 'row',
					'button_label'       => 'Add FAQ',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'faqs',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_faqs_question',
							'label'              => 'Question',
							'name'               => 'question',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'question',
						),
						array(
							'key'                => 'field_pd_faqs_answer',
							'label'              => 'Answer',
							'name'               => 'answer',
							'type'               => 'textarea',
							'rows'               => 3,
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'answer',
						),
					),
				),

				// ==========================================
				// TAB 15: SIMILAR / RELATED PROPERTIES
				// ==========================================
				array(
					'key'   => 'tab_similar',
					'label' => '📌 Related Properties',
					'type'  => 'tab',
				),
				array(
					'key'                => 'field_pd_similar_properties',
					'label'              => 'Similar / Related Properties',
					'name'               => 'similar_properties',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Similar Property',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'similarProperties',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pd_similar_title',
							'label'              => 'Property Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_pd_similar_slug',
							'label'              => 'Property Slug',
							'name'               => 'slug',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'slug',
						),
						array(
							'key'                => 'field_pd_similar_price',
							'label'              => 'Starting Price',
							'name'               => 'price',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'price',
						),
						array(
							'key'                => 'field_pd_similar_image',
							'label'              => 'Thumbnail Image',
							'name'               => 'image',
							'type'               => 'image',
							'return_format'      => 'array',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'image',
						),
					),
				),

			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'property',
					),
				),
			),
			'menu_order'            => 1,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => 'Full property detail page data for single property pages.',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'propertyPage',
		) );
	}
}
add_action( 'acf/init', 'ie_register_property_page_scf_fields' );

/**
 * 4. Register Custom Post Type: Inquiry / Leads ("inquiry")
 */
function ie_register_inquiry_cpt() {
	$labels = array(
		'name'               => _x( 'Inquiries / Leads', 'post type general name', 'income-estate' ),
		'singular_name'      => _x( 'Inquiry', 'post type singular name', 'income-estate' ),
		'menu_name'          => _x( 'Inquiries / Leads', 'admin menu', 'income-estate' ),
		'name_admin_bar'     => _x( 'Inquiry', 'add new on admin bar', 'income-estate' ),
		'add_new'            => _x( 'Add New Inquiry', 'inquiry', 'income-estate' ),
		'add_new_item'       => __( 'Add New Inquiry', 'income-estate' ),
		'new_item'           => __( 'New Inquiry', 'income-estate' ),
		'edit_item'          => __( 'Edit Inquiry', 'income-estate' ),
		'view_item'          => __( 'View Inquiry', 'income-estate' ),
		'all_items'          => __( 'All Inquiries', 'income-estate' ),
		'search_items'       => __( 'Search Inquiries', 'income-estate' ),
		'not_found'          => __( 'No inquiries found.', 'income-estate' ),
		'not_found_in_trash' => __( 'No inquiries found in Trash.', 'income-estate' ),
	);

	$args = array(
		'labels'              => $labels,
		'public'              => false,
		'publicly_queryable'  => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'query_var'           => true,
		'rewrite'             => array( 'slug' => 'inquiry' ),
		'capability_type'     => 'post',
		'has_archive'         => false,
		'hierarchical'        => false,
		'menu_position'       => 6,
		'menu_icon'           => 'dashicons-email-alt',
		'supports'            => array( 'title', 'editor', 'custom-fields' ),
		'show_in_rest'        => true,
		'show_in_graphql'     => true,
		'graphql_single_name' => 'inquiry',
		'graphql_plural_name' => 'inquiries',
	);

	register_post_type( 'inquiry', $args );
}
add_action( 'init', 'ie_register_inquiry_cpt' );

/**
 * 5. Public REST API Endpoint for Inquiries: POST /wp-json/income-estate/v1/inquiry
 */
function ie_register_inquiry_rest_route() {
	register_rest_route( 'income-estate/v1', '/inquiry', array(
		'methods'             => 'POST',
		'callback'            => 'ie_handle_inquiry_submission',
		'permission_callback' => '__return_true',
	) );
}
add_action( 'rest_api_init', 'ie_register_inquiry_rest_route' );

function ie_handle_inquiry_submission( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Invalid JSON payload.',
		), 400 );
	}

	$fullName = ! empty( $params['fullName'] ) ? sanitize_text_field( $params['fullName'] ) : '';
	$email    = ! empty( $params['email'] ) ? sanitize_email( $params['email'] ) : '';
	$phone    = ! empty( $params['phone'] ) ? sanitize_text_field( $params['phone'] ) : '';
	$budget   = ! empty( $params['budget'] ) ? sanitize_text_field( $params['budget'] ) : 'Not Specified';
	$source   = ! empty( $params['source'] ) ? sanitize_text_field( $params['source'] ) : 'Website Lead Form';
	$message  = ! empty( $params['message'] ) ? sanitize_textarea_field( $params['message'] ) : '';

	if ( empty( $fullName ) || ( empty( $phone ) && empty( $email ) ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => 'Full name and at least one contact method (phone or email) are required.',
		), 400 );
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'inquiry',
		'post_title'   => sprintf( 'Inquiry: %s (%s)', $fullName, $phone ? $phone : 'No Phone' ),
		'post_content' => sprintf(
			"<strong>Full Name:</strong> %s<br/>\n<strong>Email:</strong> %s<br/>\n<strong>Phone:</strong> %s<br/>\n<strong>Budget:</strong> %s<br/>\n<strong>Source:</strong> %s<br/>\n<strong>Message:</strong> %s<br/>\n<strong>Date:</strong> %s",
			esc_html( $fullName ),
			esc_html( $email ),
			esc_html( $phone ),
			esc_html( $budget ),
			esc_html( $source ),
			nl2br( esc_html( $message ) ),
			current_time( 'mysql' )
		),
		'post_status'  => 'publish',
	) );

	if ( is_wp_error( $post_id ) ) {
		return new WP_REST_Response( array(
			'success' => false,
			'message' => $post_id->get_error_message(),
		), 500 );
	}

	update_post_meta( $post_id, 'lead_email', $email );
	update_post_meta( $post_id, 'lead_phone', $phone );
	update_post_meta( $post_id, 'lead_budget', $budget );
	update_post_meta( $post_id, 'lead_source', $source );

	return new WP_REST_Response( array(
		'success' => true,
		'message' => 'Inquiry recorded successfully in WordPress Admin',
		'lead_id' => $post_id,
	), 200 );
}

/**
 * 6. Register SCF (Secure Custom Fields / ACF) Field Group: "News Article Settings" (newsDetails)
 */
function ie_register_news_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_news_details',
			'title'                 => 'News Article Settings',
			'fields'                => array(
				array(
					'key'                => 'field_news_read_time',
					'label'              => 'Read Time',
					'name'               => 'read_time',
					'type'               => 'text',
					'default_value'      => '4 min read',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'readTime',
				),
				array(
					'key'                => 'field_news_author_desk',
					'label'              => 'Author / Desk Name',
					'name'               => 'author_desk',
					'type'               => 'text',
					'default_value'      => 'INCOME ESTATE NEWS DESK',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'authorDesk',
				),
				array(
					'key'                => 'field_news_is_featured',
					'label'              => 'Feature Article / Top Bulletin',
					'name'               => 'is_featured',
					'type'               => 'true_false',
					'ui'                 => 1,
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'isFeatured',
				),
				array(
					'key'                => 'field_news_source_url',
					'label'              => 'External Source URL (Optional)',
					'name'               => 'external_source_url',
					'type'               => 'text',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'externalSourceUrl',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'news',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'newsDetails',
			'map_graphql_types_from_location_rules' => 0,
			'graphql_types'         => array( 'NewsItem' ),
		) );
	}
}
add_action( 'acf/init', 'ie_register_news_scf_fields' );

/**
 * Helper: Build page-scoped ACF/SCF location rules by page slug(s) and optional front-page status.
 * Preserves all existing post_meta and WPGraphQL bindings (`map_graphql_types_from_location_rules => 0`).
 *
 * @param string[] $slugs              Target page slugs (`post_name`) to match.
 * @param bool     $include_front_page Whether to also match the WordPress static Front Page.
 * @return array
 */
function ie_get_page_location_rules( array $slugs, $include_front_page = false ) {
	static $pages_by_slug = null;

	if ( null === $pages_by_slug ) {
		$pages_by_slug    = array();
		$all_target_slugs = array(
			'home',
			'home-page',
			'homepage',
			'about',
			'about-us',
			'how-it-works',
			'services',
			'our-services',
			'contact',
			'contact-us',
		);

		$matched_pages = get_posts(
			array(
				'post_type'              => 'page',
				'post_status'            => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'post_name__in'          => $all_target_slugs,
				'posts_per_page'         => 50,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'suppress_filters'       => true,
			)
		);

		foreach ( $matched_pages as $page_post ) {
			if ( isset( $page_post->post_name ) && '' !== $page_post->post_name ) {
				$pages_by_slug[ $page_post->post_name ][] = (int) $page_post->ID;
			}
		}
	}

	$location = array();

	if ( $include_front_page ) {
		$location[] = array(
			array(
				'param'    => 'page_type',
				'operator' => '==',
				'value'    => 'front_page',
			),
		);
	}

	$matched_ids = array();
	foreach ( $slugs as $slug ) {
		if ( ! empty( $pages_by_slug[ $slug ] ) ) {
			foreach ( $pages_by_slug[ $slug ] as $page_id ) {
				$matched_ids[ $page_id ] = true;
			}
		}
	}

	foreach ( array_keys( $matched_ids ) as $page_id ) {
		$location[] = array(
			array(
				'param'    => 'page',
				'operator' => '==',
				'value'    => (string) $page_id,
			),
		);
	}

	// Keep a valid 3D ACF location structure that matches no page if none exist yet.
	if ( empty( $location ) ) {
		$location[] = array(
			array(
				'param'    => 'page',
				'operator' => '==',
				'value'    => '0',
			),
		);
	}

	return $location;
}

/**
 * 7. Register SCF (Secure Custom Fields / ACF) Field Group: "Home Page Settings" (homePage)
 * Allows full dynamic management of Hero Slides, Stats, Concept Pillars, Tiers, Timeline, Testimonials, FAQs in WordPress.
 */
function ie_register_home_page_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_home_page_settings',
			'title'                 => 'Home Page Section Settings',
			'fields'                => array(
				// Hero Slides Repeater
				array(
					'key'                => 'field_home_hero_slides',
					'label'              => 'Hero Banner Slides',
					'name'               => 'hero_slides',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Hero Slide',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroSlides',
					'sub_fields'         => array(
						array(
							'key'                => 'field_hero_title',
							'label'              => 'Slide Title Accent (e.g. RESIDENCE, YIELD, ESTATE)',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_hero_subtitle',
							'label'              => 'Subtitle Heading',
							'name'               => 'subtitle',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'subtitle',
						),
						array(
							'key'                => 'field_hero_cta_text',
							'label'              => 'CTA Button Text',
							'name'               => 'cta_text',
							'type'               => 'text',
							'default_value'      => 'Explore Projects',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'ctaText',
						),
						array(
							'key'                => 'field_hero_cta_link',
							'label'              => 'CTA Button Link',
							'name'               => 'cta_link',
							'type'               => 'text',
							'default_value'      => '#projects',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'ctaLink',
						),
						array(
							'key'                => 'field_hero_bg_left',
							'label'              => 'Left Banner Image URL',
							'name'               => 'bg_left',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'bgLeft',
						),
						array(
							'key'                => 'field_hero_bg_right',
							'label'              => 'Right Banner Image URL',
							'name'               => 'bg_right',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'bgRight',
						),
					),
				),

				// Top Stats Repeater
				array(
					'key'                => 'field_home_top_stats',
					'label'              => 'Top Key Stats Bar',
					'name'               => 'top_stats',
					'type'               => 'repeater',
					'layout'             => 'table',
					'button_label'       => 'Add Stat Item',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'topStats',
					'sub_fields'         => array(
						array(
							'key'                => 'field_stat_num',
							'label'              => 'Stat Value (e.g. 6-15%)',
							'name'               => 'num',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'num',
						),
						array(
							'key'                => 'field_stat_label',
							'label'              => 'Stat Label (e.g. AVERAGE ANNUAL ROI)',
							'name'               => 'label',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'label',
						),
						array(
							'key'                => 'field_stat_icon',
							'label'              => 'Icon Type (roi, investment, managed)',
							'name'               => 'icon',
							'type'               => 'select',
							'options'            => array(
								'roi'        => 'ROI Icon',
								'investment' => 'Investment Icon',
								'managed'    => 'Managed Icon',
							),
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'icon',
						),
					),
				),

				// Concept Pillars Repeater
				array(
					'key'                => 'field_home_concept_pillars',
					'label'              => 'Concept Value Pillars',
					'name'               => 'concept_pillars',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Value Pillar',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'conceptPillars',
					'sub_fields'         => array(
						array(
							'key'                => 'field_pillar_num',
							'label'              => 'Pillar Number (e.g. 01)',
							'name'               => 'num',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'num',
						),
						array(
							'key'                => 'field_pillar_title',
							'label'              => 'Pillar Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_pillar_desc',
							'label'              => 'Pillar Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
					),
				),

				// Process Steps Repeater
				array(
					'key'                => 'field_home_process_steps',
					'label'              => 'Process Timeline Steps',
					'name'               => 'process_steps',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Timeline Step',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'processSteps',
					'sub_fields'         => array(
						array(
							'key'                => 'field_step_num',
							'label'              => 'Step Number (e.g. 01)',
							'name'               => 'num',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'num',
						),
						array(
							'key'                => 'field_step_title',
							'label'              => 'Step Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_step_desc',
							'label'              => 'Step Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
					),
				),

				// Testimonials Repeater
				array(
					'key'                => 'field_home_testimonials',
					'label'              => 'Investor Testimonials',
					'name'               => 'testimonials',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Testimonial',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'testimonials',
					'sub_fields'         => array(
						array(
							'key'                => 'field_t_quote',
							'label'              => 'Investor Quote',
							'name'               => 'quote',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'quote',
						),
						array(
							'key'                => 'field_t_author',
							'label'              => 'Author Name',
							'name'               => 'author',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'author',
						),
						array(
							'key'                => 'field_t_info',
							'label'              => 'Author Info / Location & Invested Amount',
							'name'               => 'info',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'info',
						),
					),
				),

				// FAQs Repeater
				array(
					'key'                => 'field_home_faqs',
					'label'              => 'Frequently Asked Questions (FAQs)',
					'name'               => 'faqs',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add FAQ',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'faqs',
					'sub_fields'         => array(
						array(
							'key'                => 'field_faq_q',
							'label'              => 'Question',
							'name'               => 'question',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'question',
						),
						array(
							'key'                => 'field_faq_a',
							'label'              => 'Answer',
							'name'               => 'answer',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'answer',
						),
					),
				),
			),
			'location'              => ie_get_page_location_rules( array( 'home', 'home-page', 'homepage' ), true ),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'homePage',
			'map_graphql_types_from_location_rules' => 0,
			'graphql_types'         => array( 'Page' ),
		) );
	}
}
add_action( 'acf/init', 'ie_register_home_page_scf_fields' );

/**
 * 6. Register Static Page Fields: About Us Page ("aboutUsPage")
 */
function ie_register_about_page_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_about_us_page',
			'title'                 => 'About Us Page Section Settings',
			'fields'                => array(
				array(
					'key'                => 'field_about_story_title',
					'label'              => 'Story Section Title',
					'name'               => 'story_title',
					'type'               => 'text',
					'default_value'      => 'Our Story',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'storyTitle',
				),
				array(
					'key'                => 'field_about_story_subtitle',
					'label'              => 'Story Section Subtitle',
					'name'               => 'story_subtitle',
					'type'               => 'textarea',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'storySubtitle',
				),
				array(
					'key'                => 'field_about_story_paragraphs',
					'label'              => 'Story Paragraphs',
					'name'               => 'story_paragraphs',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Paragraph',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'storyParagraphs',
					'sub_fields'         => array(
						array(
							'key'                => 'field_story_p',
							'label'              => 'Paragraph Text',
							'name'               => 'text',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'text',
						),
					),
				),
				array(
					'key'                => 'field_about_founders',
					'label'              => 'Founders Profiles',
					'name'               => 'founders',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Founder',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'founders',
					'sub_fields'         => array(
						array(
							'key'                => 'field_founder_name',
							'label'              => 'Founder Name (e.g. Mr. Aman Duggal)',
							'name'               => 'name',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'name',
						),
						array(
							'key'                => 'field_founder_photo',
							'label'              => 'Founder Photo URL',
							'name'               => 'photo',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'photo',
						),
						array(
							'key'                => 'field_founder_bio',
							'label'              => 'Founder Bio / Experience',
							'name'               => 'bio',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'bio',
						),
						array(
							'key'                => 'field_founder_quote',
							'label'              => 'Signature Quote',
							'name'               => 'quote',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'quote',
						),
					),
				),
				array(
					'key'                => 'field_about_pillars',
					'label'              => 'Company Pillars',
					'name'               => 'pillars',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Pillar',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'pillars',
					'sub_fields'         => array(
						array(
							'key'                => 'field_about_p_num',
							'label'              => 'Pillar Number (01, 02...)',
							'name'               => 'num',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'num',
						),
						array(
							'key'                => 'field_about_p_title',
							'label'              => 'Pillar Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_about_p_desc',
							'label'              => 'Pillar Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
					),
				),
			),
			'location'              => ie_get_page_location_rules( array( 'about', 'about-us' ) ),
			'menu_order'            => 1,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'aboutUsPage',
			'map_graphql_types_from_location_rules' => 0,
			'graphql_types'         => array( 'Page' ),
		) );
	}
}
add_action( 'acf/init', 'ie_register_about_page_scf_fields' );

/**
 * 7. Register Static Page Fields: How It Works Page ("howItWorksPage")
 */
function ie_register_how_it_works_page_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_how_it_works_page',
			'title'                 => 'How It Works Page Section Settings',
			'fields'                => array(
				array(
					'key'                => 'field_hiw_hero_title',
					'label'              => 'Hero Title',
					'name'               => 'hero_title',
					'type'               => 'text',
					'default_value'      => 'HOW IT WORKS',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroTitle',
				),
				array(
					'key'                => 'field_hiw_hero_subtitle',
					'label'              => 'Hero Subtitle / Description',
					'name'               => 'hero_subtitle',
					'type'               => 'textarea',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroSubtitle',
				),
				array(
					'key'                => 'field_hiw_steps',
					'label'              => 'Detailed Process Steps',
					'name'               => 'steps',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Detailed Step',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'steps',
					'sub_fields'         => array(
						array(
							'key'                => 'field_hiw_step_num',
							'label'              => 'Step Number (e.g. STEP 01)',
							'name'               => 'step_num',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'stepNum',
						),
						array(
							'key'                => 'field_hiw_step_title',
							'label'              => 'Step Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_hiw_step_desc',
							'label'              => 'Step Detailed Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
						array(
							'key'                => 'field_hiw_step_highlight',
							'label'              => 'Key Takeaway / Highlight Note',
							'name'               => 'highlight',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'highlight',
						),
					),
				),
			),
			'location'              => ie_get_page_location_rules( array( 'how-it-works' ) ),
			'menu_order'            => 2,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'howItWorksPage',
			'map_graphql_types_from_location_rules' => 0,
			'graphql_types'         => array( 'Page' ),
		) );
	}
}
add_action( 'acf/init', 'ie_register_how_it_works_page_scf_fields' );

/**
 * 8. Register Static Page Fields: Services Page ("servicesPage")
 */
function ie_register_services_page_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_services_page',
			'title'                 => 'Services Page Section Settings',
			'fields'                => array(
				array(
					'key'                => 'field_serv_hero_title',
					'label'              => 'Hero Title',
					'name'               => 'hero_title',
					'type'               => 'text',
					'default_value'      => 'OUR SERVICES',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroTitle',
				),
				array(
					'key'                => 'field_serv_hero_subtitle',
					'label'              => 'Hero Subtitle / Description',
					'name'               => 'hero_subtitle',
					'type'               => 'textarea',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroSubtitle',
				),
				array(
					'key'                => 'field_serv_investor_services',
					'label'              => 'B2C Investor Services',
					'name'               => 'investor_services',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Investor Service',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'investorServices',
					'sub_fields'         => array(
						array(
							'key'                => 'field_serv_inv_title',
							'label'              => 'Service Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_serv_inv_desc',
							'label'              => 'Service Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
						array(
							'key'                => 'field_serv_inv_features',
							'label'              => 'Features (one per line)',
							'name'               => 'features',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'features',
						),
					),
				),
				array(
					'key'                => 'field_serv_developer_services',
					'label'              => 'B2B Developer & Asset Owner Services',
					'name'               => 'developer_services',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Developer Service',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'developerServices',
					'sub_fields'         => array(
						array(
							'key'                => 'field_serv_dev_title',
							'label'              => 'Service Title',
							'name'               => 'title',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'title',
						),
						array(
							'key'                => 'field_serv_dev_desc',
							'label'              => 'Service Description',
							'name'               => 'description',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'description',
						),
						array(
							'key'                => 'field_serv_dev_features',
							'label'              => 'Features (one per line)',
							'name'               => 'features',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'features',
						),
					),
				),
			),
			'location'              => ie_get_page_location_rules( array( 'services', 'our-services' ) ),
			'menu_order'            => 3,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'servicesPage',
			'map_graphql_types_from_location_rules' => 0,
			'graphql_types'         => array( 'Page' ),
		) );
	}
}
add_action( 'acf/init', 'ie_register_services_page_scf_fields' );

/**
 * 9. Register Static Page Fields: Contact Page ("contactPage")
 */
function ie_register_contact_page_scf_fields() {
	if ( function_exists( 'acf_add_local_field_group' ) ) {
		acf_add_local_field_group( array(
			'key'                   => 'group_contact_page',
			'title'                 => 'Contact Us Page Section Settings',
			'fields'                => array(
				array(
					'key'                => 'field_contact_hero_title',
					'label'              => 'Hero Title',
					'name'               => 'hero_title',
					'type'               => 'text',
					'default_value'      => 'CONTACT US',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroTitle',
				),
				array(
					'key'                => 'field_contact_hero_subtitle',
					'label'              => 'Hero Subtitle',
					'name'               => 'hero_subtitle',
					'type'               => 'textarea',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'heroSubtitle',
				),
				array(
					'key'                => 'field_contact_offices',
					'label'              => 'Office Locations',
					'name'               => 'offices',
					'type'               => 'repeater',
					'layout'             => 'block',
					'button_label'       => 'Add Office Location',
					'show_in_graphql'    => 1,
					'graphql_field_name' => 'offices',
					'sub_fields'         => array(
						array(
							'key'                => 'field_office_city',
							'label'              => 'Office City / Name (e.g. Jaipur HQ)',
							'name'               => 'city',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'city',
						),
						array(
							'key'                => 'field_office_address',
							'label'              => 'Full Address',
							'name'               => 'address',
							'type'               => 'textarea',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'address',
						),
						array(
							'key'                => 'field_office_phone',
							'label'              => 'Phone Number',
							'name'               => 'phone',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'phone',
						),
						array(
							'key'                => 'field_office_email',
							'label'              => 'Email Address',
							'name'               => 'email',
							'type'               => 'text',
							'show_in_graphql'    => 1,
							'graphql_field_name' => 'email',
						),
					),
				),
			),
			'location'              => ie_get_page_location_rules( array( 'contact', 'contact-us' ) ),
			'menu_order'            => 4,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'show_in_graphql'       => 1,
			'graphql_field_name'    => 'contactPage',
			'map_graphql_types_from_location_rules' => 0,
			'graphql_types'         => array( 'Page' ),
		) );
	}
}
add_action( 'acf/init', 'ie_register_contact_page_scf_fields' );




