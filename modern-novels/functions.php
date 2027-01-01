<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function modern_novels_setup() {
	load_theme_textdomain( 'modern-novels', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 100, 'width' => 360, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'custom-background' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'bbpress' );
	register_nav_menus( array( 'primary' => __( 'Primary Menu', 'modern-novels' ), 'footer' => __( 'Footer Menu', 'modern-novels' ) ) );
	add_image_size( 'modern-novels-featured', 900, 560, true );
}
add_action( 'after_setup_theme', 'modern_novels_setup' );

function modern_novels_assets() {
	wp_enqueue_style( 'modern-novels-style', get_stylesheet_uri(), array(), '1.0.0' );
	wp_enqueue_script( 'modern-novels-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'modern_novels_assets' );

function modern_novels_widgets_init() {
	$areas = array(
		'sidebar-1' => __( 'Main Sidebar', 'modern-novels' ),
		'footer-1' => __( 'Footer Column 1', 'modern-novels' ),
		'footer-2' => __( 'Footer Column 2', 'modern-novels' ),
		'footer-3' => __( 'Footer Column 3', 'modern-novels' ),
	);
	foreach ( $areas as $id => $name ) {
		register_sidebar( array( 'name' => $name, 'id' => $id, 'before_widget' => '<section id="%1$s" class="widget %2$s">', 'after_widget' => '</section>', 'before_title' => '<h2 class="widget-title">', 'after_title' => '</h2>' ) );
	}
}
add_action( 'widgets_init', 'modern_novels_widgets_init' );

function modern_novels_excerpt_length( $length ) {
	return absint( get_theme_mod( 'modern_novels_excerpt_length', 24 ) );
}
add_filter( 'excerpt_length', 'modern_novels_excerpt_length' );
add_filter( 'excerpt_more', function () { return '…'; } );
