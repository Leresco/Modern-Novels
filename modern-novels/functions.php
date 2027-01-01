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
	wp_enqueue_style( 'modern-novels-style', get_stylesheet_uri(), array(), '1.1.0' );
	wp_enqueue_script( 'modern-novels-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.1.0', true );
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

/* Theme Customizer */
function modern_novels_customize_register( $wp_customize ) {
	$wp_customize->add_panel( 'mn_theme_options', array( 'title' => __( 'Modern Novels Settings', 'modern-novels' ), 'priority' => 28 ) );

	$wp_customize->add_section( 'mn_header_options', array( 'title' => __( 'Header & Navigation', 'modern-novels' ), 'panel' => 'mn_theme_options' ) );
	$wp_customize->add_setting( 'mn_show_topbar', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_topbar', array( 'label' => __( 'Show top information bar', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_show_search', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_search', array( 'label' => __( 'Show navigation search', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'checkbox' ) );

	$wp_customize->add_section( 'mn_home_options', array( 'title' => __( 'Homepage', 'modern-novels' ), 'panel' => 'mn_theme_options' ) );
	$number_controls = array(
		'mn_hero_slides' => array( __( 'Featured slider stories (1–8)', 'modern-novels' ), 5, 1, 8, 'modern_novels_sanitize_hero_count' ),
		'mn_hero_interval' => array( __( 'Slider interval in seconds (3–12)', 'modern-novels' ), 6, 3, 12, 'modern_novels_sanitize_interval' ),
		'mn_home_posts' => array( __( 'Latest stories to show (2–18)', 'modern-novels' ), 6, 2, 18, 'modern_novels_sanitize_home_count' ),
	);
	foreach ( $number_controls as $id => $config ) {
		$wp_customize->add_setting( $id, array( 'default' => $config[1], 'sanitize_callback' => $config[4] ) );
		$wp_customize->add_control( $id, array( 'label' => $config[0], 'section' => 'mn_home_options', 'type' => 'number', 'input_attrs' => array( 'min' => $config[2], 'max' => $config[3] ) ) );
	}
	$wp_customize->add_setting( 'mn_hero_autoplay', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_hero_autoplay', array( 'label' => __( 'Automatically rotate featured stories', 'modern-novels' ), 'section' => 'mn_home_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_show_categories', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_categories', array( 'label' => __( 'Show category directory', 'modern-novels' ), 'section' => 'mn_home_options', 'type' => 'checkbox' ) );

	$wp_customize->add_section( 'mn_content_options', array( 'title' => __( 'Post & Archive Display', 'modern-novels' ), 'panel' => 'mn_theme_options' ) );
	$wp_customize->add_setting( 'mn_show_meta', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_meta', array( 'label' => __( 'Show date and category on story cards', 'modern-novels' ), 'section' => 'mn_content_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_show_excerpts', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_excerpts', array( 'label' => __( 'Show story excerpts on cards', 'modern-novels' ), 'section' => 'mn_content_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'modern_novels_excerpt_length', array( 'default' => 24, 'sanitize_callback' => 'modern_novels_sanitize_excerpt' ) );
	$wp_customize->add_control( 'modern_novels_excerpt_length', array( 'label' => __( 'Excerpt word count (5–80)', 'modern-novels' ), 'section' => 'mn_content_options', 'type' => 'number', 'input_attrs' => array( 'min' => 5, 'max' => 80 ) ) );

	$wp_customize->add_section( 'mn_layout_options', array( 'title' => __( 'Layout & Sidebar', 'modern-novels' ), 'panel' => 'mn_theme_options' ) );
	$wp_customize->add_setting( 'mn_show_sidebar', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_sidebar', array( 'label' => __( 'Show main sidebar', 'modern-novels' ), 'section' => 'mn_layout_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_sidebar_position', array( 'default' => 'right', 'sanitize_callback' => 'modern_novels_sanitize_sidebar' ) );
	$wp_customize->add_control( 'mn_sidebar_position', array( 'label' => __( 'Sidebar position', 'modern-novels' ), 'section' => 'mn_layout_options', 'type' => 'select', 'choices' => array( 'right' => __( 'Right', 'modern-novels' ), 'left' => __( 'Left', 'modern-novels' ) ) ) );

	$wp_customize->add_section( 'mn_footer_options', array( 'title' => __( 'Footer', 'modern-novels' ), 'panel' => 'mn_theme_options' ) );
	$wp_customize->add_setting( 'mn_footer_text', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'mn_footer_text', array( 'label' => __( 'Copyright text (blank uses site name)', 'modern-novels' ), 'section' => 'mn_footer_options', 'type' => 'text' ) );
}
add_action( 'customize_register', 'modern_novels_customize_register' );

function modern_novels_sanitize_checkbox( $value ) { return (bool) $value; }
function modern_novels_sanitize_hero_count( $value ) { return min( 8, max( 1, absint( $value ) ) ); }
function modern_novels_sanitize_interval( $value ) { return min( 12, max( 3, absint( $value ) ) ); }
function modern_novels_sanitize_home_count( $value ) { return min( 18, max( 2, absint( $value ) ) ); }
function modern_novels_sanitize_excerpt( $value ) { return min( 80, max( 5, absint( $value ) ) ); }
function modern_novels_sanitize_sidebar( $value ) { return in_array( $value, array( 'left', 'right' ), true ) ? $value : 'right'; }

function modern_novels_sidebar_enabled() {
	return (bool) get_theme_mod( 'mn_show_sidebar', true );
}
function modern_novels_layout_class() {
	return 'mn-layout' . ( 'left' === get_theme_mod( 'mn_sidebar_position', 'right' ) ? ' mn-sidebar-left' : '' );
}
