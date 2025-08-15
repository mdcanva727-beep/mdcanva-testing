<?php
/**
 * Vast Tech Core Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Vast_Tech_Core_Theme
 */

if ( ! function_exists( 'vast_tech_core_theme_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function vast_tech_core_theme_setup() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary', 'vast-tech-core-theme' ),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'vast_tech_core_theme_setup' );

/**
 * Enqueue scripts and styles.
 */
function vast_tech_core_theme_scripts() {
	wp_enqueue_style( 'vast-tech-core-theme-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'vast_tech_core_theme_scripts' );

/**
 * Register Portfolio Custom Post Type
 */
function vast_tech_core_register_portfolio_cpt() {

	$labels = array(
		'name'                  => _x( 'Portfolio', 'Post Type General Name', 'vast-tech-core-theme' ),
		'singular_name'         => _x( 'Portfolio Item', 'Post Type Singular Name', 'vast-tech-core-theme' ),
		'menu_name'             => __( 'Portfolio', 'vast-tech-core-theme' ),
		'name_admin_bar'        => __( 'Portfolio Item', 'vast-tech-core-theme' ),
		'archives'              => __( 'Portfolio Archives', 'vast-tech-core-theme' ),
		'attributes'            => __( 'Portfolio Item Attributes', 'vast-tech-core-theme' ),
		'parent_item_colon'     => __( 'Parent Portfolio Item:', 'vast-tech-core-theme' ),
		'all_items'             => __( 'All Portfolio Items', 'vast-tech-core-theme' ),
		'add_new_item'          => __( 'Add New Portfolio Item', 'vast-tech-core-theme' ),
		'add_new'               => __( 'Add New', 'vast-tech-core-theme' ),
		'new_item'              => __( 'New Portfolio Item', 'vast-tech-core-theme' ),
		'edit_item'             => __( 'Edit Portfolio Item', 'vast-tech-core-theme' ),
		'update_item'           => __( 'Update Portfolio Item', 'vast-tech-core-theme' ),
		'view_item'             => __( 'View Portfolio Item', 'vast-tech-core-theme' ),
		'view_items'            => __( 'View Portfolio Items', 'vast-tech-core-theme' ),
		'search_items'          => __( 'Search Portfolio Item', 'vast-tech-core-theme' ),
		'not_found'             => __( 'Not found', 'vast-tech-core-theme' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'vast-tech-core-theme' ),
		'featured_image'        => __( 'Featured Image', 'vast-tech-core-theme' ),
		'set_featured_image'    => __( 'Set featured image', 'vast-tech-core-theme' ),
		'remove_featured_image' => __( 'Remove featured image', 'vast-tech-core-theme' ),
		'use_featured_image'    => __( 'Use as featured image', 'vast-tech-core-theme' ),
		'insert_into_item'      => __( 'Insert into portfolio item', 'vast-tech-core-theme' ),
		'uploaded_to_this_item' => __( 'Uploaded to this portfolio item', 'vast-tech-core-theme' ),
		'items_list'            => __( 'Portfolio items list', 'vast-tech-core-theme' ),
		'items_list_navigation' => __( 'Portfolio items list navigation', 'vast-tech-core-theme' ),
		'filter_items_list'     => __( 'Filter portfolio items list', 'vast-tech-core-theme' ),
	);
	$args = array(
		'label'                 => __( 'Portfolio Item', 'vast-tech-core-theme' ),
		'description'           => __( 'Portfolio post type.', 'vast-tech-core-theme' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'taxonomies'            => array( 'portfolio_category' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-portfolio',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
        'show_in_rest'          => true,
	);
	register_post_type( 'portfolio', $args );

}
add_action( 'init', 'vast_tech_core_register_portfolio_cpt', 0 );


/**
 * Register Portfolio Category Taxonomy
 */
function vast_tech_core_register_portfolio_taxonomy() {

	$labels = array(
		'name'                       => _x( 'Portfolio Categories', 'Taxonomy General Name', 'vast-tech-core-theme' ),
		'singular_name'              => _x( 'Portfolio Category', 'Taxonomy Singular Name', 'vast-tech-core-theme' ),
		'menu_name'                  => __( 'Portfolio Categories', 'vast-tech-core-theme' ),
		'all_items'                  => __( 'All Portfolio Categories', 'vast-tech-core-theme' ),
		'parent_item'                => __( 'Parent Portfolio Category', 'vast-tech-core-theme' ),
		'parent_item_colon'          => __( 'Parent Portfolio Category:', 'vast-tech-core-theme' ),
		'new_item_name'              => __( 'New Portfolio Category Name', 'vast-tech-core-theme' ),
		'add_new_item'               => __( 'Add New Portfolio Category', 'vast-tech-core-theme' ),
		'edit_item'                  => __( 'Edit Portfolio Category', 'vast-tech-core-theme' ),
		'update_item'                => __( 'Update Portfolio Category', 'vast-tech-core-theme' ),
		'view_item'                  => __( 'View Portfolio Category', 'vast-tech-core-theme' ),
		'separate_items_with_commas' => __( 'Separate categories with commas', 'vast-tech-core-theme' ),
		'add_or_remove_items'        => __( 'Add or remove categories', 'vast-tech-core-theme' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'vast-tech-core-theme' ),
		'popular_items'              => __( 'Popular Portfolio Categories', 'vast-tech-core-theme' ),
		'search_items'               => __( 'Search Portfolio Categories', 'vast-tech-core-theme' ),
		'not_found'                  => __( 'Not Found', 'vast-tech-core-theme' ),
		'no_terms'                   => __( 'No categories', 'vast-tech-core-theme' ),
		'items_list'                 => __( 'Categories list', 'vast-tech-core-theme' ),
		'items_list_navigation'      => __( 'Categories list navigation', 'vast-tech-core-theme' ),
	);
	$args = array(
		'labels'                     => $labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tagcloud'              => true,
        'show_in_rest'               => true,
	);
	register_taxonomy( 'portfolio_category', array( 'portfolio' ), $args );

}
add_action( 'init', 'vast_tech_core_register_portfolio_taxonomy', 0 );

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';
