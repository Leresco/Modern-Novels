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
	wp_enqueue_style( 'modern-novels-style', get_stylesheet_uri(), array(), '1.13.0' );
	wp_enqueue_script( 'modern-novels-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.10.0', true );
}
add_action( 'wp_enqueue_scripts', 'modern_novels_assets' );

function modern_novels_widgets_init() {
	$areas = array(
		'header-ad' => __( 'Header Advertisement', 'modern-novels' ),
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
	$wp_customize->add_setting( 'mn_show_header_tagline', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_header_tagline', array( 'label' => __( 'Show tagline in top information bar', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_show_header_description', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_header_description', array( 'label' => __( 'Show site description below the site title/logo', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'checkbox' ) );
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

/* Multi-purpose editorial design presets. */
function modern_novels_preset_customizer( $wp_customize ) {
	$wp_customize->add_setting( 'mn_home_preset', array( 'default' => 'classic-magazine', 'sanitize_callback' => 'modern_novels_sanitize_home_preset' ) );
	$wp_customize->add_control( 'mn_home_preset', array(
		'label' => __( 'Website design style', 'modern-novels' ),
		'description' => __( 'Choose a visual direction for your homepage, article cards, typography and colours. Your posts and publishing features remain unchanged.', 'modern-novels' ),
		'section' => 'mn_home_options',
		'type' => 'select',
		'choices' => array(
			'classic-magazine' => __( 'Classic Novels & Magazine', 'modern-novels' ),
			'personal-blog' => __( 'Personal Blog', 'modern-novels' ),
			'news-journal' => __( 'Modern News Journal', 'modern-novels' ),
			'fashion-magazine' => __( 'Fashion Magazine', 'modern-novels' ),
			'travel-magazine' => __( 'Travel Blog & Magazine', 'modern-novels' ),
			'vibrant-news' => __( 'Vibrant News Site', 'modern-novels' ),
		),
	) );
}
add_action( 'customize_register', 'modern_novels_preset_customizer', 25 );
function modern_novels_sanitize_home_preset( $value ) {
	$presets = array( 'classic-magazine', 'personal-blog', 'news-journal', 'fashion-magazine', 'travel-magazine', 'vibrant-news' );
	return in_array( $value, $presets, true ) ? $value : 'classic-magazine';
}
function modern_novels_preset_body_class( $classes ) {
	$classes[] = 'mn-preset-' . modern_novels_sanitize_home_preset( get_theme_mod( 'mn_home_preset', 'classic-magazine' ) );
	return $classes;
}
add_filter( 'body_class', 'modern_novels_preset_body_class' );
function modern_novels_preset_variables() {
	$preset = modern_novels_sanitize_home_preset( get_theme_mod( 'mn_home_preset', 'classic-magazine' ) );
	$palettes = array(
		'personal-blog' => array( '#8b5e4b', '#fbf8f4', '#28231f', '#eee5dc' ),
		'news-journal' => array( '#b51f32', '#ffffff', '#171717', '#f2f3f5' ),
		'fashion-magazine' => array( '#bd6684', '#fffafd', '#211a1e', '#f7eaf0' ),
		'travel-magazine' => array( '#167c80', '#fbfffe', '#172c2b', '#e7f2ef' ),
		'vibrant-news' => array( '#f05a28', '#fffdf8', '#202027', '#fff0e8' ),
		'classic-magazine' => array( '#b51f32', '#ffffff', '#171717', '#f5f6f7' ),
	);
	$palette = $palettes[ $preset ];
	$css = 'body.mn-preset-' . $preset . '{--accent:' . $palette[0] . ';--paper:' . $palette[1] . ';--ink:' . $palette[2] . ';--soft:' . $palette[3] . ';}';
	wp_add_inline_style( 'modern-novels-style', $css );
}
add_action( 'wp_enqueue_scripts', 'modern_novels_preset_variables', 35 );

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

/* Phase 5: colors, typography and appearance controls. */
function modern_novels_customize_design( $wp_customize ) {
	$wp_customize->add_section( 'mn_design_options', array(
		'title'       => __( 'Colors & Appearance', 'modern-novels' ),
		'panel'       => 'mn_theme_options',
		'priority'    => 35,
		'description' => __( 'Set the site colors and choose a light or dark appearance.', 'modern-novels' ),
	) );

	$colors = array(
		'mn_color_accent'    => array( __( 'Accent color', 'modern-novels' ), '#b51f32' ),
		'mn_color_text'      => array( __( 'Main text color', 'modern-novels' ), '#171717' ),
		'mn_color_muted'     => array( __( 'Muted text color', 'modern-novels' ), '#6b7280' ),
		'mn_color_background'=> array( __( 'Page background', 'modern-novels' ), '#ffffff' ),
		'mn_color_surface'   => array( __( 'Soft surface color', 'modern-novels' ), '#f5f6f7' ),
		'mn_color_line'      => array( __( 'Borders and separators', 'modern-novels' ), '#e5e7eb' ),
		'mn_color_header'    => array( __( 'Header and navigation background', 'modern-novels' ), '#ffffff' ),
		'mn_color_footer'    => array( __( 'Footer background', 'modern-novels' ), '#171717' ),
	);
	foreach ( $colors as $setting => $config ) {
		$wp_customize->add_setting( $setting, array(
			'default'           => $config[1],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $setting, array(
			'label'   => $config[0],
			'section' => 'mn_design_options',
		) ) );
	}

	$wp_customize->add_setting( 'mn_color_mode', array(
		'default'           => 'light',
		'sanitize_callback' => 'modern_novels_sanitize_color_mode',
	) );
	$wp_customize->add_control( 'mn_color_mode', array(
		'label'   => __( 'Appearance mode', 'modern-novels' ),
		'section' => 'mn_design_options',
		'type'    => 'select',
		'choices' => array(
			'light' => __( 'Light', 'modern-novels' ),
			'dark'  => __( 'Dark', 'modern-novels' ),
		),
	) );

	$wp_customize->add_section( 'mn_typography_options', array(
		'title'    => __( 'Typography', 'modern-novels' ),
		'panel'    => 'mn_theme_options',
		'priority' => 36,
	) );
	$wp_customize->add_setting( 'mn_font_family', array(
		'default'           => 'Arial, Helvetica, sans-serif',
		'sanitize_callback' => 'modern_novels_sanitize_font',
	) );
	$wp_customize->add_control( 'mn_font_family', array(
		'label'   => __( 'Website font family', 'modern-novels' ),
		'section' => 'mn_typography_options',
		'type'    => 'select',
		'choices' => array(
			'Arial, Helvetica, sans-serif' => 'Arial',
			'Georgia, serif'                => 'Georgia',
			'Verdana, Geneva, sans-serif'   => 'Verdana',
			'Tahoma, Geneva, sans-serif'    => 'Tahoma',
			"'Trebuchet MS', sans-serif"    => 'Trebuchet MS',
			"'Times New Roman', serif"      => 'Times New Roman',
			'system-ui, sans-serif'         => 'System UI',
		),
	) );
	$wp_customize->add_setting( 'mn_base_font_size', array(
		'default'           => 16,
		'sanitize_callback' => 'modern_novels_sanitize_font_size',
	) );
	$wp_customize->add_control( 'mn_base_font_size', array(
		'label'       => __( 'Base font size in pixels (14–22)', 'modern-novels' ),
		'section'     => 'mn_typography_options',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 14, 'max' => 22, 'step' => 1 ),
	) );

	$wp_customize->add_section( 'mn_width_options', array(
		'title'    => __( 'Content Width', 'modern-novels' ),
		'panel'    => 'mn_theme_options',
		'priority' => 37,
	) );
	$wp_customize->add_setting( 'mn_site_width', array(
		'default'           => 1200,
		'sanitize_callback' => 'modern_novels_sanitize_site_width',
	) );
	$wp_customize->add_control( 'mn_site_width', array(
		'label'       => __( 'Maximum site width in pixels (960–1500)', 'modern-novels' ),
		'section'     => 'mn_width_options',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 960, 'max' => 1500, 'step' => 10 ),
	) );
	$wp_customize->add_setting( 'mn_sidebar_width', array(
		'default'           => 320,
		'sanitize_callback' => 'modern_novels_sanitize_sidebar_width',
	) );
	$wp_customize->add_control( 'mn_sidebar_width', array(
		'label'       => __( 'Sidebar width in pixels (240–420)', 'modern-novels' ),
		'section'     => 'mn_width_options',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 240, 'max' => 420, 'step' => 10 ),
	) );
}
add_action( 'customize_register', 'modern_novels_customize_design' );

function modern_novels_sanitize_color_mode( $value ) {
	return in_array( $value, array( 'light', 'dark' ), true ) ? $value : 'light';
}
function modern_novels_sanitize_font( $value ) {
	$fonts = array( 'Arial, Helvetica, sans-serif', 'Georgia, serif', 'Verdana, Geneva, sans-serif', 'Tahoma, Geneva, sans-serif', "'Trebuchet MS', sans-serif", "'Times New Roman', serif", 'system-ui, sans-serif' );
	return in_array( $value, $fonts, true ) ? $value : 'Arial, Helvetica, sans-serif';
}
function modern_novels_sanitize_font_size( $value ) { return min( 22, max( 14, absint( $value ) ) ); }
function modern_novels_sanitize_site_width( $value ) { return min( 1500, max( 960, absint( $value ) ) ); }
function modern_novels_sanitize_sidebar_width( $value ) { return min( 420, max( 240, absint( $value ) ) ); }

function modern_novels_design_variables() {
	$defaults = array(
		'mn_color_accent'     => '#b51f32',
		'mn_color_text'       => '#171717',
		'mn_color_muted'      => '#6b7280',
		'mn_color_background' => '#ffffff',
		'mn_color_surface'    => '#f5f6f7',
		'mn_color_line'       => '#e5e7eb',
		'mn_color_header'     => '#ffffff',
		'mn_color_footer'     => '#171717',
	);
	$css = ':root{';
	$map = array(
		'mn_color_accent' => '--accent',
		'mn_color_text' => '--ink',
		'mn_color_muted' => '--muted',
		'mn_color_background' => '--paper',
		'mn_color_surface' => '--soft',
		'mn_color_line' => '--line',
		'mn_color_header' => '--header-bg',
		'mn_color_footer' => '--footer-bg',
	);
	foreach ( $map as $setting => $variable ) {
		$color = sanitize_hex_color( get_theme_mod( $setting, $defaults[ $setting ] ) );
		if ( $color ) { $css .= $variable . ':' . $color . ';'; }
	}
	$font = modern_novels_sanitize_font( get_theme_mod( 'mn_font_family', 'Arial, Helvetica, sans-serif' ) );
	$size = modern_novels_sanitize_font_size( get_theme_mod( 'mn_base_font_size', 16 ) );
	$width = modern_novels_sanitize_site_width( get_theme_mod( 'mn_site_width', 1200 ) );
	$sidebar = modern_novels_sanitize_sidebar_width( get_theme_mod( 'mn_sidebar_width', 320 ) );
	$css .= '--width:' . $width . 'px;--sidebar:' . $sidebar . 'px;}body{font-family:' . $font . ';font-size:' . $size . 'px}.mn-header,.mn-nav-wrap{background:var(--header-bg)}.mn-footer{background:var(--footer-bg)}';
	if ( 'dark' === modern_novels_sanitize_color_mode( get_theme_mod( 'mn_color_mode', 'light' ) ) ) {
		$css .= 'body{--ink:#f2f2f2;--muted:#a5aab3;--line:#343840;--paper:#17191d;--soft:#22252b;--header-bg:#202329;--footer-bg:#101114;background:var(--paper);color:var(--ink)}.mn-nav-wrap,.mn-header{background:var(--header-bg);color:var(--ink)}.mn-excerpt,.mn-author-box p{color:#c4c7ce}.mn-archive-intro,.mn-author-box,.mn-entry-content blockquote{background:var(--soft)}.mn-footer{background:var(--footer-bg)}.mn-search input{background:var(--paper);color:var(--ink);border-color:var(--line)}';
	}
	wp_add_inline_style( 'modern-novels-style', $css );
}
add_action( 'wp_enqueue_scripts', 'modern_novels_design_variables', 30 );


/* Phase 6: social profile links, sharing and social metadata. */
function modern_novels_social_networks() {
	return array(
		'facebook'  => array( 'label' => 'Facebook', 'setting' => 'mn_social_facebook' ),
		'x'         => array( 'label' => 'X', 'setting' => 'mn_social_x' ),
		'whatsapp'  => array( 'label' => 'WhatsApp', 'setting' => 'mn_social_whatsapp' ),
		'instagram' => array( 'label' => 'Instagram', 'setting' => 'mn_social_instagram' ),
		'tiktok'    => array( 'label' => 'TikTok', 'setting' => 'mn_social_tiktok' ),
	);
}
function modern_novels_social_url( $network ) {
	$networks = modern_novels_social_networks();
	if ( ! isset( $networks[ $network ] ) ) { return ''; }
	return esc_url( get_theme_mod( $networks[ $network ]['setting'], '' ) );
}
function modern_novels_social_links( $class = 'mn-social-links' ) {
	$networks = modern_novels_social_networks();
	$symbols = array( 'facebook' => 'f', 'x' => '𝕏', 'whatsapp' => 'wa', 'instagram' => 'ig', 'tiktok' => '♪' );
	$items = '';
	foreach ( $networks as $key => $network ) {
		$url = modern_novels_social_url( $key );
		if ( ! $url ) { continue; }
		$items .= '<a class="mn-social-link mn-social-' . esc_attr( $key ) . '" href="' . $url . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $network['label'] ) . '" title="' . esc_attr( $network['label'] ) . '"><span aria-hidden="true">' . esc_html( $symbols[ $key ] ) . '</span></a>';
	}
	if ( ! $items ) { return ''; }
	return '<nav class="' . esc_attr( $class ) . '" aria-label="' . esc_attr__( 'Social media links', 'modern-novels' ) . '">' . $items . '</nav>';
}
function modern_novels_social_customizer( $wp_customize ) {
	$wp_customize->add_section( 'mn_social_options', array(
		'title' => __( 'Social Media', 'modern-novels' ),
		'panel' => 'mn_theme_options',
		'priority' => 38,
		'description' => __( 'Add your public profile URLs. Leave a field blank to hide its icon.', 'modern-novels' ),
	) );
	foreach ( modern_novels_social_networks() as $network => $config ) {
		$wp_customize->add_setting( $config['setting'], array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $config['setting'], array(
			'label' => sprintf( __( '%s profile URL', 'modern-novels' ), $config['label'] ),
			'section' => 'mn_social_options',
			'type' => 'url',
		) );
	}
	$wp_customize->add_setting( 'mn_show_social_header', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_social_header', array( 'label' => __( 'Show social links in header', 'modern-novels' ), 'section' => 'mn_social_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_show_social_footer', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_social_footer', array( 'label' => __( 'Show social links in footer', 'modern-novels' ), 'section' => 'mn_social_options', 'type' => 'checkbox' ) );
}
add_action( 'customize_register', 'modern_novels_social_customizer' );

/* Author social profile fields. */
function modern_novels_author_social_fields( $user ) {
	?>
	<h2><?php esc_html_e( 'Author Social Profiles', 'modern-novels' ); ?></h2>
	<table class="form-table" role="presentation">
		<?php foreach ( modern_novels_social_networks() as $network => $config ) : $field = 'mn_author_' . $network; ?>
		<tr>
			<th><label for="<?php echo esc_attr( $field ); ?>"><?php echo esc_html( $config['label'] ); ?></label></th>
			<td><input type="url" class="regular-text" name="<?php echo esc_attr( $field ); ?>" id="<?php echo esc_attr( $field ); ?>" value="<?php echo esc_attr( get_user_meta( $user->ID, $field, true ) ); ?>" /></td>
		</tr>
		<?php endforeach; ?>
	</table>
	<?php
}
add_action( 'show_user_profile', 'modern_novels_author_social_fields' );
add_action( 'edit_user_profile', 'modern_novels_author_social_fields' );
function modern_novels_save_author_social_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) { return; }
	foreach ( modern_novels_social_networks() as $network => $config ) {
		$field = 'mn_author_' . $network;
		if ( isset( $_POST[ $field ] ) ) {
			update_user_meta( $user_id, $field, esc_url_raw( wp_unslash( $_POST[ $field ] ) ) );
		}
	}
}
add_action( 'personal_options_update', 'modern_novels_save_author_social_fields' );
add_action( 'edit_user_profile_update', 'modern_novels_save_author_social_fields' );
function modern_novels_author_social_links( $user_id ) {
	$symbols = array( 'facebook' => 'f', 'x' => '𝕏', 'whatsapp' => 'wa', 'instagram' => 'ig', 'tiktok' => '♪' );
	$items = '';
	foreach ( modern_novels_social_networks() as $network => $config ) {
		$url = esc_url( get_user_meta( $user_id, 'mn_author_' . $network, true ) );
		if ( $url ) {
			$items .= '<a class="mn-social-link mn-social-' . esc_attr( $network ) . '" href="' . $url . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $config['label'] ) . '"><span aria-hidden="true">' . esc_html( $symbols[ $network ] ) . '</span></a>';
		}
	}
	return $items ? '<nav class="mn-social-links mn-author-social" aria-label="' . esc_attr__( 'Author social profiles', 'modern-novels' ) . '">' . $items . '</nav>' : '';
}

/* Open Graph and Twitter-compatible card metadata. */
function modern_novels_social_meta() {
	if ( is_admin() || is_feed() || is_robots() ) { return; }
	$title = wp_get_document_title();
	$description = '';
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 32, '…' );
		}
	} elseif ( is_category() || is_tag() || is_author() ) {
		$description = wp_strip_all_tags( get_the_archive_description() );
	}
	if ( ! $description ) { $description = get_bloginfo( 'description' ); }
	$image = '';
	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
	}
	if ( ! $image && has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$logo = wp_get_attachment_image_src( $logo_id, 'full' );
		if ( $logo ) { $image = $logo[0]; }
	}
	$type = is_singular() && 'post' === get_post_type() ? 'article' : 'website';
	echo "\n<meta property=\"og:locale\" content=\"" . esc_attr( get_locale() ) . "\">\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( wp_trim_words( wp_strip_all_tags( $description ), 40, '…' ) ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ) . '">' . "\n";
	if ( $image ) { echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n"; }
	echo '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( wp_trim_words( wp_strip_all_tags( $description ), 40, '…' ) ) . '">' . "\n";
	if ( $image ) { echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n"; }
}
add_action( 'wp_head', 'modern_novels_social_meta', 5 );


/* Phase 7: homepage discovery and editorial section controls. */
function modern_novels_discovery_customizer( $wp_customize ) {
	$wp_customize->add_section( 'mn_discovery_options', array(
		'title' => __( 'Homepage Discovery Sections', 'modern-novels' ),
		'panel' => 'mn_theme_options',
		'priority' => 39,
		'description' => __( 'Control the Editor’s Picks and Popular Reads sections on the homepage.', 'modern-novels' ),
	) );
	$settings = array(
		'mn_show_editors_picks' => array( __( 'Show Editor’s Picks', 'modern-novels' ), true, 'checkbox' ),
		'mn_show_popular_reads' => array( __( 'Show Popular Reads', 'modern-novels' ), true, 'checkbox' ),
		'mn_discovery_count' => array( __( 'Stories per discovery section (2–8)', 'modern-novels' ), 4, 'number' ),
	);
	foreach ( $settings as $id => $config ) {
		$wp_customize->add_setting( $id, array(
			'default' => $config[1],
			'sanitize_callback' => 'number' === $config[2] ? 'modern_novels_sanitize_discovery_count' : 'modern_novels_sanitize_checkbox',
		) );
		$control = array( 'label' => $config[0], 'section' => 'mn_discovery_options', 'type' => $config[2] );
		if ( 'number' === $config[2] ) { $control['input_attrs'] = array( 'min' => 2, 'max' => 8 ); }
		$wp_customize->add_control( $id, $control );
	}
}
add_action( 'customize_register', 'modern_novels_discovery_customizer' );
function modern_novels_sanitize_discovery_count( $value ) {
	return min( 8, max( 2, absint( $value ) ) );
}

/* Phase 9: dedicated novels and chapters publishing system. */
function modern_novels_register_content_types() {
	register_post_type( 'mn_novel', array(
		'labels' => array(
			'name' => __( 'Novels', 'modern-novels' ),
			'singular_name' => __( 'Novel', 'modern-novels' ),
			'add_new_item' => __( 'Add New Novel', 'modern-novels' ),
			'edit_item' => __( 'Edit Novel', 'modern-novels' ),
			'view_item' => __( 'View Novel', 'modern-novels' ),
			'search_items' => __( 'Search Novels', 'modern-novels' ),
			'not_found' => __( 'No novels found', 'modern-novels' ),
			'menu_name' => __( 'Novels', 'modern-novels' ),
		),
		'public' => true,
		'has_archive' => true,
		'menu_icon' => 'dashicons-book-alt',
		'rewrite' => array( 'slug' => 'novels', 'with_front' => false ),
		'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions' ),
		'show_in_rest' => true,
	) );
	register_post_type( 'mn_chapter', array(
		'labels' => array(
			'name' => __( 'Chapters', 'modern-novels' ),
			'singular_name' => __( 'Chapter', 'modern-novels' ),
			'add_new_item' => __( 'Add New Chapter', 'modern-novels' ),
			'edit_item' => __( 'Edit Chapter', 'modern-novels' ),
			'menu_name' => __( 'Chapters', 'modern-novels' ),
		),
		'public' => true,
		'has_archive' => false,
		'menu_icon' => 'dashicons-book',
		'rewrite' => array( 'slug' => 'novel-chapter', 'with_front' => false ),
		'supports' => array( 'title', 'editor', 'author', 'revisions' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'modern_novels_register_content_types' );

function modern_novels_add_novel_meta_boxes() {
	add_meta_box( 'mn_novel_details', __( 'Novel Details', 'modern-novels' ), 'modern_novels_render_novel_meta_box', 'mn_novel', 'normal', 'high' );
	add_meta_box( 'mn_chapter_details', __( 'Chapter Details', 'modern-novels' ), 'modern_novels_render_chapter_meta_box', 'mn_chapter', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'modern_novels_add_novel_meta_boxes' );

function modern_novels_render_novel_meta_box( $post ) {
	wp_nonce_field( 'mn_save_novel_details', 'mn_novel_nonce' );
	$author = get_post_meta( $post->ID, '_mn_novel_author', true );
	$status = get_post_meta( $post->ID, '_mn_novel_status', true );
	$access = get_post_meta( $post->ID, '_mn_novel_access', true );
	?>
	<p><label for="mn_novel_author"><strong><?php esc_html_e( 'Novel author / pen name', 'modern-novels' ); ?></strong></label><br />
	<input class="widefat" type="text" id="mn_novel_author" name="mn_novel_author" value="<?php echo esc_attr( $author ); ?>" /></p>
	<p><label for="mn_novel_status"><strong><?php esc_html_e( 'Publication status', 'modern-novels' ); ?></strong></label><br />
	<select class="widefat" id="mn_novel_status" name="mn_novel_status">
		<option value="ongoing" <?php selected( $status, 'ongoing' ); ?>><?php esc_html_e( 'Ongoing', 'modern-novels' ); ?></option>
		<option value="completed" <?php selected( $status, 'completed' ); ?>><?php esc_html_e( 'Completed', 'modern-novels' ); ?></option>
	</select></p>
	<p><label for="mn_novel_access"><strong><?php esc_html_e( 'Novel access', 'modern-novels' ); ?></strong></label><br /><select class="widefat" id="mn_novel_access" name="mn_novel_access"><option value="free" <?php selected( $access, 'free' ); ?>><?php esc_html_e( 'Free', 'modern-novels' ); ?></option><option value="premium" <?php selected( $access, 'premium' ); ?>><?php esc_html_e( 'Premium membership required', 'modern-novels' ); ?></option></select></p>
	<p class="description"><?php esc_html_e( 'Set a featured image to use as the novel cover. Add chapters separately from the Chapters menu.', 'modern-novels' ); ?></p>
	<?php
}

function modern_novels_render_chapter_meta_box( $post ) {
	wp_nonce_field( 'mn_save_chapter_details', 'mn_chapter_nonce' );
	$novel_id = absint( get_post_meta( $post->ID, '_mn_chapter_novel', true ) );
	$number = absint( get_post_meta( $post->ID, '_mn_chapter_number', true ) );
	$premium = get_post_meta( $post->ID, '_mn_chapter_premium', true );
	$novels = get_posts( array( 'post_type' => 'mn_novel', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	?>
	<p><label for="mn_chapter_novel"><strong><?php esc_html_e( 'Belongs to novel', 'modern-novels' ); ?></strong></label>
	<select class="widefat" id="mn_chapter_novel" name="mn_chapter_novel">
		<option value="0"><?php esc_html_e( 'Select a novel', 'modern-novels' ); ?></option>
		<?php foreach ( $novels as $novel ) : ?><option value="<?php echo esc_attr( $novel->ID ); ?>" <?php selected( $novel_id, $novel->ID ); ?>><?php echo esc_html( $novel->post_title ); ?></option><?php endforeach; ?>
	</select></p>
	<p><label for="mn_chapter_number"><strong><?php esc_html_e( 'Chapter number', 'modern-novels' ); ?></strong></label>
	<input class="widefat" type="number" min="1" step="1" id="mn_chapter_number" name="mn_chapter_number" value="<?php echo esc_attr( $number ? $number : 1 ); ?>" /></p>
	<p><label><input type="checkbox" name="mn_chapter_premium" value="1" <?php checked( $premium, '1' ); ?> /> <?php esc_html_e( 'Premium chapter (members only)', 'modern-novels' ); ?></label></p>
	<?php
}

function modern_novels_save_content_meta( $post_id ) {
	if ( isset( $_POST['mn_novel_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mn_novel_nonce'] ) ), 'mn_save_novel_details' ) && 'mn_novel' === get_post_type( $post_id ) ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
		if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
		update_post_meta( $post_id, '_mn_novel_author', isset( $_POST['mn_novel_author'] ) ? sanitize_text_field( wp_unslash( $_POST['mn_novel_author'] ) ) : '' );
		$status = isset( $_POST['mn_novel_status'] ) ? sanitize_key( wp_unslash( $_POST['mn_novel_status'] ) ) : 'ongoing';
		update_post_meta( $post_id, '_mn_novel_status', in_array( $status, array( 'ongoing', 'completed' ), true ) ? $status : 'ongoing' );
		$access = isset( $_POST['mn_novel_access'] ) ? sanitize_key( wp_unslash( $_POST['mn_novel_access'] ) ) : 'free';
		update_post_meta( $post_id, '_mn_novel_access', 'premium' === $access ? 'premium' : 'free' );
	}
	if ( isset( $_POST['mn_chapter_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mn_chapter_nonce'] ) ), 'mn_save_chapter_details' ) && 'mn_chapter' === get_post_type( $post_id ) ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
		if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
		$novel_id = isset( $_POST['mn_chapter_novel'] ) ? absint( $_POST['mn_chapter_novel'] ) : 0;
		if ( $novel_id && 'mn_novel' === get_post_type( $novel_id ) ) {
			update_post_meta( $post_id, '_mn_chapter_novel', $novel_id );
		} else {
			delete_post_meta( $post_id, '_mn_chapter_novel' );
		}
		$number = isset( $_POST['mn_chapter_number'] ) ? max( 1, absint( $_POST['mn_chapter_number'] ) ) : 1;
		update_post_meta( $post_id, '_mn_chapter_number', $number );
		update_post_meta( $post_id, '_mn_chapter_premium', isset( $_POST['mn_chapter_premium'] ) ? '1' : '0' );
	}
}
add_action( 'save_post', 'modern_novels_save_content_meta' );

function modern_novels_chapters_for_novel( $novel_id, $limit = -1 ) {
	return new WP_Query( array(
		'post_type' => 'mn_chapter',
		'post_status' => 'publish',
		'posts_per_page' => $limit,
		'meta_key' => '_mn_chapter_number',
		'orderby' => array( 'meta_value_num' => 'ASC', 'date' => 'ASC' ),
		'meta_query' => array( array( 'key' => '_mn_chapter_novel', 'value' => absint( $novel_id ), 'compare' => '=' ) ),
	) );
}

/* Phase 10: discovery, ratings, reviews and reader bookmarks. */
function modern_novels_reader_features_support() {
	add_post_type_support( 'mn_novel', 'comments' );
}
add_action( 'init', 'modern_novels_reader_features_support', 20 );

function modern_novels_novel_rating_data( $novel_id ) {
	$ratings = get_post_meta( $novel_id, '_mn_reader_ratings', true );
	$ratings = is_array( $ratings ) ? $ratings : array();
	$count = count( $ratings );
	$average = $count ? array_sum( array_map( 'absint', $ratings ) ) / $count : 0;
	return array( 'average' => $average, 'count' => $count );
}

function modern_novels_handle_rating() {
	if ( ! is_user_logged_in() ) { wp_die( esc_html__( 'Please sign in to rate a novel.', 'modern-novels' ) ); }
	$novel_id = isset( $_POST['novel_id'] ) ? absint( $_POST['novel_id'] ) : 0;
	check_admin_referer( 'mn_rate_novel_' . $novel_id );
	if ( 'mn_novel' !== get_post_type( $novel_id ) ) { wp_die( esc_html__( 'Invalid novel.', 'modern-novels' ) ); }
	$rating = isset( $_POST['rating'] ) ? absint( $_POST['rating'] ) : 0;
	if ( $rating < 1 || $rating > 5 ) { wp_die( esc_html__( 'Choose a rating from 1 to 5.', 'modern-novels' ) ); }
	$ratings = get_post_meta( $novel_id, '_mn_reader_ratings', true );
	$ratings = is_array( $ratings ) ? $ratings : array();
	$ratings[ get_current_user_id() ] = $rating;
	update_post_meta( $novel_id, '_mn_reader_ratings', $ratings );
	wp_safe_redirect( get_permalink( $novel_id ) . '#mn-reader-reviews' );
	exit;
}
add_action( 'admin_post_mn_rate_novel', 'modern_novels_handle_rating' );
add_action( 'admin_post_nopriv_mn_rate_novel', 'modern_novels_handle_rating' );

function modern_novels_handle_bookmark() {
	if ( ! is_user_logged_in() ) { wp_die( esc_html__( 'Please sign in to save novels.', 'modern-novels' ) ); }
	$novel_id = isset( $_POST['novel_id'] ) ? absint( $_POST['novel_id'] ) : 0;
	check_admin_referer( 'mn_bookmark_novel_' . $novel_id );
	if ( 'mn_novel' !== get_post_type( $novel_id ) ) { wp_die( esc_html__( 'Invalid novel.', 'modern-novels' ) ); }
	$user_id = get_current_user_id();
	$bookmarks = get_user_meta( $user_id, '_mn_saved_novels', true );
	$bookmarks = is_array( $bookmarks ) ? array_map( 'absint', $bookmarks ) : array();
	if ( in_array( $novel_id, $bookmarks, true ) ) {
		$bookmarks = array_values( array_diff( $bookmarks, array( $novel_id ) ) );
	} else {
		$bookmarks[] = $novel_id;
		$bookmarks = array_values( array_unique( $bookmarks ) );
	}
	update_user_meta( $user_id, '_mn_saved_novels', $bookmarks );
	$redirect = wp_get_referer() ? wp_get_referer() : get_permalink( $novel_id );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_mn_toggle_bookmark', 'modern_novels_handle_bookmark' );
add_action( 'admin_post_nopriv_mn_toggle_bookmark', 'modern_novels_handle_bookmark' );

function modern_novels_reader_bookmark_button( $novel_id ) {
	if ( ! is_user_logged_in() ) {
		return '<a class="mn-bookmark-link" href="' . esc_url( wp_login_url( get_permalink( $novel_id ) ) ) . '">' . esc_html__( 'Sign in to save', 'modern-novels' ) . '</a>';
	}
	$bookmarks = get_user_meta( get_current_user_id(), '_mn_saved_novels', true );
	$bookmarks = is_array( $bookmarks ) ? array_map( 'absint', $bookmarks ) : array();
	$saved = in_array( absint( $novel_id ), $bookmarks, true );
	$label = $saved ? __( 'Remove from my reading list', 'modern-novels' ) : __( 'Save to my reading list', 'modern-novels' );
	$html = '<form class="mn-bookmark-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="mn_toggle_bookmark"><input type="hidden" name="novel_id" value="' . absint( $novel_id ) . '">';
	$html .= wp_nonce_field( 'mn_bookmark_novel_' . absint( $novel_id ), '_wpnonce', true, false );
	$html .= '<button type="submit">' . esc_html( $label ) . '</button></form>';
	return $html;
}

function modern_novels_novel_discovery_query( $args = array() ) {
	$defaults = array( 'post_type' => 'mn_novel', 'post_status' => 'publish', 'posts_per_page' => 8, 'ignore_sticky_posts' => true );
	return new WP_Query( wp_parse_args( $args, $defaults ) );
}

function modern_novels_reading_list_shortcode() {
	if ( ! is_user_logged_in() ) {
		return '<p class="mn-reading-list-login">' . wp_kses_post( sprintf( __( 'Please <a href="%s">sign in</a> to view your saved novels.', 'modern-novels' ), esc_url( wp_login_url( get_permalink() ) ) ) ) . '</p>';
	}
	$ids = get_user_meta( get_current_user_id(), '_mn_saved_novels', true );
	$ids = is_array( $ids ) ? array_filter( array_map( 'absint', $ids ) ) : array();
	if ( ! $ids ) { return '<p>' . esc_html__( 'Your reading list is empty. Save novels from their detail pages to find them here.', 'modern-novels' ) . '</p>'; }
	$query = new WP_Query( array( 'post_type' => 'mn_novel', 'post_status' => 'publish', 'post__in' => $ids, 'orderby' => 'post__in', 'posts_per_page' => -1 ) );
	ob_start();
	if ( $query->have_posts() ) {
		echo '<div class="mn-novel-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			echo '<article class="mn-novel-card"><a class="mn-novel-cover" href="' . esc_url( get_permalink() ) . '">';
			if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); }
			echo '</a><div class="mn-novel-card-body"><h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
			echo wp_kses_post( modern_novels_reader_bookmark_button( get_the_ID() ) );
			echo '</div></article>';
		}
		echo '</div>';
	}
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'mn_reading_list', 'modern_novels_reading_list_shortcode' );

/* Phase 11: front-end author publishing dashboard. */
function modern_novels_author_can_publish() {
	return is_user_logged_in() && ( current_user_can( 'edit_posts' ) || current_user_can( 'manage_options' ) );
}

function modern_novels_author_owned_post( $post_id, $type ) {
	$post = get_post( absint( $post_id ) );
	return $post && $type === $post->post_type && ( (int) $post->post_author === get_current_user_id() || current_user_can( 'edit_others_posts' ) );
}

function modern_novels_author_redirect( $message ) {
	$url = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$url = remove_query_arg( array( 'mn_notice', 'edit_novel', 'edit_chapter' ), $url );
	wp_safe_redirect( add_query_arg( 'mn_notice', sanitize_key( $message ), $url ) );
	exit;
}

function modern_novels_handle_author_novel() {
	if ( ! modern_novels_author_can_publish() ) { wp_die( esc_html__( 'You do not have permission to submit novels.', 'modern-novels' ) ); }
	$edit_id = isset( $_POST['mn_edit_id'] ) ? absint( $_POST['mn_edit_id'] ) : 0;
	check_admin_referer( 'mn_author_novel_' . $edit_id );
	if ( $edit_id && ! modern_novels_author_owned_post( $edit_id, 'mn_novel' ) ) { wp_die( esc_html__( 'You cannot edit this novel.', 'modern-novels' ) ); }
	$title = isset( $_POST['mn_title'] ) ? sanitize_text_field( wp_unslash( $_POST['mn_title'] ) ) : '';
	$content = isset( $_POST['mn_content'] ) ? wp_kses_post( wp_unslash( $_POST['mn_content'] ) ) : '';
	$excerpt = isset( $_POST['mn_excerpt'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mn_excerpt'] ) ) : '';
	$pen_name = isset( $_POST['mn_pen_name'] ) ? sanitize_text_field( wp_unslash( $_POST['mn_pen_name'] ) ) : '';
	$status = isset( $_POST['mn_status'] ) && 'completed' === $_POST['mn_status'] ? 'completed' : 'ongoing';
	if ( '' === $title || '' === trim( wp_strip_all_tags( $content ) ) ) { modern_novels_author_redirect( 'missing_fields' ); }
	$post_data = array( 'post_type' => 'mn_novel', 'post_title' => $title, 'post_content' => $content, 'post_excerpt' => $excerpt, 'post_status' => 'pending', 'post_author' => get_current_user_id() );
	if ( $edit_id ) { $post_data['ID'] = $edit_id; }
	$novel_id = wp_insert_post( $post_data, true );
	if ( is_wp_error( $novel_id ) ) { modern_novels_author_redirect( 'save_error' ); }
	update_post_meta( $novel_id, '_mn_novel_author', $pen_name );
	update_post_meta( $novel_id, '_mn_novel_status', $status );
	if ( ! empty( $_FILES['mn_cover']['name'] ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attachment = media_handle_upload( 'mn_cover', $novel_id );
		if ( ! is_wp_error( $attachment ) ) { set_post_thumbnail( $novel_id, $attachment ); }
	}
	modern_novels_author_redirect( 'novel_submitted' );
}
add_action( 'admin_post_mn_author_save_novel', 'modern_novels_handle_author_novel' );

function modern_novels_handle_author_chapter() {
	if ( ! modern_novels_author_can_publish() ) { wp_die( esc_html__( 'You do not have permission to submit chapters.', 'modern-novels' ) ); }
	$edit_id = isset( $_POST['mn_edit_id'] ) ? absint( $_POST['mn_edit_id'] ) : 0;
	check_admin_referer( 'mn_author_chapter_' . $edit_id );
	if ( $edit_id && ! modern_novels_author_owned_post( $edit_id, 'mn_chapter' ) ) { wp_die( esc_html__( 'You cannot edit this chapter.', 'modern-novels' ) ); }
	$novel_id = isset( $_POST['mn_parent_novel'] ) ? absint( $_POST['mn_parent_novel'] ) : 0;
	if ( ! modern_novels_author_owned_post( $novel_id, 'mn_novel' ) ) { modern_novels_author_redirect( 'invalid_novel' ); }
	$title = isset( $_POST['mn_chapter_title'] ) ? sanitize_text_field( wp_unslash( $_POST['mn_chapter_title'] ) ) : '';
	$content = isset( $_POST['mn_chapter_content'] ) ? wp_kses_post( wp_unslash( $_POST['mn_chapter_content'] ) ) : '';
	$number = isset( $_POST['mn_chapter_number'] ) ? absint( $_POST['mn_chapter_number'] ) : 0;
	if ( '' === $title || '' === trim( wp_strip_all_tags( $content ) ) || ! $number ) { modern_novels_author_redirect( 'missing_fields' ); }
	$data = array( 'post_type' => 'mn_chapter', 'post_title' => $title, 'post_content' => $content, 'post_status' => 'pending', 'post_author' => get_current_user_id() );
	if ( $edit_id ) { $data['ID'] = $edit_id; }
	$chapter_id = wp_insert_post( $data, true );
	if ( is_wp_error( $chapter_id ) ) { modern_novels_author_redirect( 'save_error' ); }
	update_post_meta( $chapter_id, '_mn_chapter_novel', $novel_id );
	update_post_meta( $chapter_id, '_mn_chapter_number', $number );
	modern_novels_author_redirect( 'chapter_submitted' );
}
add_action( 'admin_post_mn_author_save_chapter', 'modern_novels_handle_author_chapter' );

function modern_novels_handle_author_profile() {
	if ( ! modern_novels_author_can_publish() ) { wp_die( esc_html__( 'Please sign in as an author.', 'modern-novels' ) ); }
	check_admin_referer( 'mn_author_profile_' . get_current_user_id() );
	$user_id = get_current_user_id();
	if ( isset( $_POST['mn_display_name'] ) ) {
		wp_update_user( array( 'ID' => $user_id, 'display_name' => sanitize_text_field( wp_unslash( $_POST['mn_display_name'] ) ) ) );
	}
	if ( isset( $_POST['mn_bio'] ) ) {
		update_user_meta( $user_id, 'description', sanitize_textarea_field( wp_unslash( $_POST['mn_bio'] ) ) );
	}
	modern_novels_author_redirect( 'profile_saved' );
}
add_action( 'admin_post_mn_author_save_profile', 'modern_novels_handle_author_profile' );

function modern_novels_author_dashboard_shortcode() {
	if ( ! modern_novels_author_can_publish() ) {
		return '<div class="mn-author-gate"><p>' . esc_html__( 'Sign in with an author account to access the publishing dashboard.', 'modern-novels' ) . '</p><a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">' . esc_html__( 'Author sign in', 'modern-novels' ) . '</a></div>';
	}
	$user_id = get_current_user_id();
	$edit_novel_id = isset( $_GET['edit_novel'] ) ? absint( $_GET['edit_novel'] ) : 0;
	$edit_chapter_id = isset( $_GET['edit_chapter'] ) ? absint( $_GET['edit_chapter'] ) : 0;
	$novel = $edit_novel_id && modern_novels_author_owned_post( $edit_novel_id, 'mn_novel' ) ? get_post( $edit_novel_id ) : null;
	$chapter = $edit_chapter_id && modern_novels_author_owned_post( $edit_chapter_id, 'mn_chapter' ) ? get_post( $edit_chapter_id ) : null;
	$novels = get_posts( array( 'post_type' => 'mn_novel', 'post_status' => array( 'publish', 'pending', 'draft' ), 'author' => $user_id, 'posts_per_page' => -1, 'orderby' => 'modified', 'order' => 'DESC' ) );
	$chapters = get_posts( array( 'post_type' => 'mn_chapter', 'post_status' => array( 'publish', 'pending', 'draft' ), 'author' => $user_id, 'posts_per_page' => 30, 'orderby' => 'modified', 'order' => 'DESC' ) );
	ob_start();
	?>
	<div class="mn-author-dashboard">
		<header class="mn-author-dashboard-head"><div><?php echo get_avatar( $user_id, 64 ); ?></div><div><h2><?php echo esc_html( get_the_author_meta( 'display_name', $user_id ) ); ?></h2><p><?php esc_html_e( 'Author publishing dashboard', 'modern-novels' ); ?></p></div></header>
		<?php if ( isset( $_GET['mn_notice'] ) ) : ?><p class="mn-author-notice"><?php
			$notices = array( 'novel_submitted' => __( 'Novel submitted. It is awaiting administrator approval.', 'modern-novels' ), 'chapter_submitted' => __( 'Chapter submitted. It is awaiting administrator approval.', 'modern-novels' ), 'profile_saved' => __( 'Your author profile has been updated.', 'modern-novels' ), 'missing_fields' => __( 'Please complete all required fields.', 'modern-novels' ), 'save_error' => __( 'The submission could not be saved. Please try again.', 'modern-novels' ), 'invalid_novel' => __( 'Choose one of your own novels before submitting a chapter.', 'modern-novels' ) );
			$key = sanitize_key( wp_unslash( $_GET['mn_notice'] ) );
			echo esc_html( isset( $notices[ $key ] ) ? $notices[ $key ] : '' );
		?></p><?php endif; ?>

		<section class="mn-author-panel"><h2><?php esc_html_e( 'Author profile', 'modern-novels' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mn_author_save_profile"><?php wp_nonce_field( 'mn_author_profile_' . $user_id ); ?>
				<label><?php esc_html_e( 'Display name', 'modern-novels' ); ?><input type="text" name="mn_display_name" value="<?php echo esc_attr( get_the_author_meta( 'display_name', $user_id ) ); ?>" required></label>
				<label><?php esc_html_e( 'Author biography', 'modern-novels' ); ?><textarea name="mn_bio" rows="4"><?php echo esc_textarea( get_the_author_meta( 'description', $user_id ) ); ?></textarea></label>
				<button type="submit"><?php esc_html_e( 'Save profile', 'modern-novels' ); ?></button>
			</form>
		</section>

		<section class="mn-author-panel"><h2><?php echo esc_html( $novel ? __( 'Edit novel', 'modern-novels' ) : __( 'Submit a novel', 'modern-novels' ) ); ?></h2>
			<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mn_author_save_novel"><input type="hidden" name="mn_edit_id" value="<?php echo esc_attr( $novel ? $novel->ID : 0 ); ?>"><?php wp_nonce_field( 'mn_author_novel_' . ( $novel ? $novel->ID : 0 ) ); ?>
				<label><?php esc_html_e( 'Novel title', 'modern-novels' ); ?><input type="text" name="mn_title" value="<?php echo esc_attr( $novel ? $novel->post_title : '' ); ?>" required></label>
				<label><?php esc_html_e( 'Pen name', 'modern-novels' ); ?><input type="text" name="mn_pen_name" value="<?php echo esc_attr( $novel ? get_post_meta( $novel->ID, '_mn_novel_author', true ) : get_the_author_meta( 'display_name', $user_id ) ); ?>"></label>
				<label><?php esc_html_e( 'Synopsis', 'modern-novels' ); ?><textarea name="mn_excerpt" rows="3"><?php echo esc_textarea( $novel ? $novel->post_excerpt : '' ); ?></textarea></label>
				<label><?php esc_html_e( 'Novel description', 'modern-novels' ); ?><textarea name="mn_content" rows="8" required><?php echo esc_textarea( $novel ? $novel->post_content : '' ); ?></textarea></label>
				<label><?php esc_html_e( 'Publication status', 'modern-novels' ); ?><select name="mn_status"><option value="ongoing" <?php selected( $novel ? get_post_meta( $novel->ID, '_mn_novel_status', true ) : 'ongoing', 'ongoing' ); ?>><?php esc_html_e( 'Ongoing', 'modern-novels' ); ?></option><option value="completed" <?php selected( $novel ? get_post_meta( $novel->ID, '_mn_novel_status', true ) : '', 'completed' ); ?>><?php esc_html_e( 'Completed', 'modern-novels' ); ?></option></select></label>
				<label><?php esc_html_e( 'Cover image', 'modern-novels' ); ?><input type="file" name="mn_cover" accept="image/jpeg,image/png,image/webp"></label>
				<button type="submit"><?php echo esc_html( $novel ? __( 'Resubmit for approval', 'modern-novels' ) : __( 'Submit novel for approval', 'modern-novels' ) ); ?></button>
			</form>
		</section>

		<section class="mn-author-panel"><h2><?php echo esc_html( $chapter ? __( 'Edit chapter', 'modern-novels' ) : __( 'Submit a chapter', 'modern-novels' ) ); ?></h2>
			<?php if ( $novels ) : ?><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mn_author_save_chapter"><input type="hidden" name="mn_edit_id" value="<?php echo esc_attr( $chapter ? $chapter->ID : 0 ); ?>"><?php wp_nonce_field( 'mn_author_chapter_' . ( $chapter ? $chapter->ID : 0 ) ); ?>
				<label><?php esc_html_e( 'Parent novel', 'modern-novels' ); ?><select name="mn_parent_novel" required><option value=""><?php esc_html_e( 'Select your novel', 'modern-novels' ); ?></option><?php foreach ( $novels as $item ) : ?><option value="<?php echo esc_attr( $item->ID ); ?>" <?php selected( $chapter ? get_post_meta( $chapter->ID, '_mn_chapter_novel', true ) : 0, $item->ID ); ?>><?php echo esc_html( $item->post_title ); ?></option><?php endforeach; ?></select></label>
				<label><?php esc_html_e( 'Chapter number', 'modern-novels' ); ?><input type="number" min="1" name="mn_chapter_number" value="<?php echo esc_attr( $chapter ? get_post_meta( $chapter->ID, '_mn_chapter_number', true ) : '' ); ?>" required></label>
				<label><?php esc_html_e( 'Chapter title', 'modern-novels' ); ?><input type="text" name="mn_chapter_title" value="<?php echo esc_attr( $chapter ? $chapter->post_title : '' ); ?>" required></label>
				<label><?php esc_html_e( 'Chapter content', 'modern-novels' ); ?><textarea name="mn_chapter_content" rows="12" required><?php echo esc_textarea( $chapter ? $chapter->post_content : '' ); ?></textarea></label>
				<button type="submit"><?php echo esc_html( $chapter ? __( 'Resubmit chapter for approval', 'modern-novels' ) : __( 'Submit chapter for approval', 'modern-novels' ) ); ?></button>
			</form><?php else : ?><p><?php esc_html_e( 'Submit your first novel before adding chapters.', 'modern-novels' ); ?></p><?php endif; ?>
		</section>

		<section class="mn-author-panel"><h2><?php esc_html_e( 'My novels', 'modern-novels' ); ?></h2>
			<?php if ( $novels ) : ?><ul class="mn-author-submission-list"><?php foreach ( $novels as $item ) : ?><li><span><strong><?php echo esc_html( $item->post_title ); ?></strong><small><?php echo esc_html( ucfirst( $item->post_status ) ); ?></small></span><a href="<?php echo esc_url( add_query_arg( 'edit_novel', $item->ID ) ); ?>"><?php esc_html_e( 'Edit', 'modern-novels' ); ?></a></li><?php endforeach; ?></ul><?php else : ?><p><?php esc_html_e( 'You have not submitted any novels yet.', 'modern-novels' ); ?></p><?php endif; ?>
		</section>
		<section class="mn-author-panel"><h2><?php esc_html_e( 'My chapters', 'modern-novels' ); ?></h2>
			<?php if ( $chapters ) : ?><ul class="mn-author-submission-list"><?php foreach ( $chapters as $item ) : ?><li><span><strong><?php echo esc_html( $item->post_title ); ?></strong><small><?php echo esc_html( ucfirst( $item->post_status ) ); ?></small></span><a href="<?php echo esc_url( add_query_arg( 'edit_chapter', $item->ID ) ); ?>"><?php esc_html_e( 'Edit', 'modern-novels' ); ?></a></li><?php endforeach; ?></ul><?php else : ?><p><?php esc_html_e( 'You have not submitted any chapters yet.', 'modern-novels' ); ?></p><?php endif; ?>
		</section>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mn_author_dashboard', 'modern_novels_author_dashboard_shortcode' );

function modern_novels_author_profile_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'mn_author_profile' );
	$user_id = absint( $atts['id'] );
	if ( ! $user_id && is_author() ) { $user_id = get_queried_object_id(); }
	if ( ! $user_id ) { return ''; }
	$user = get_userdata( $user_id );
	if ( ! $user ) { return ''; }
	$bio = get_the_author_meta( 'description', $user_id );
	$novels = get_posts( array( 'post_type' => 'mn_novel', 'post_status' => 'publish', 'author' => $user_id, 'posts_per_page' => 12 ) );
	ob_start();
	?>
	<section class="mn-public-author-profile"><div class="mn-public-author-head"><?php echo get_avatar( $user_id, 96 ); ?><div><h2><?php echo esc_html( $user->display_name ); ?></h2><?php if ( $bio ) : ?><p><?php echo esc_html( $bio ); ?></p><?php endif; ?></div></div>
	<h3><?php esc_html_e( 'Published novels', 'modern-novels' ); ?></h3><div class="mn-novel-grid"><?php foreach ( $novels as $item ) : ?><article class="mn-novel-card"><a class="mn-novel-cover" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo get_the_post_thumbnail( $item, 'medium', array( 'loading' => 'lazy' ) ); ?></a><div class="mn-novel-card-body"><h4><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></h4></div></article><?php endforeach; ?></div></section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mn_author_profile', 'modern_novels_author_profile_shortcode' );

function modern_novels_register_author_role() {
	if ( ! get_role( 'mn_novel_author' ) ) {
		add_role( 'mn_novel_author', __( 'Novel Author', 'modern-novels' ), array(
			'read' => true,
			'edit_posts' => true,
			'edit_published_posts' => true,
			'upload_files' => true,
		) );
	}
}
add_action( 'init', 'modern_novels_register_author_role', 5 );

function modern_novels_handle_author_registration() {
	if ( ! get_option( 'users_can_register' ) ) { wp_die( esc_html__( 'Author registration is currently closed.', 'modern-novels' ) ); }
	check_admin_referer( 'mn_author_registration' );
	if ( ! empty( $_POST['mn_website'] ) ) { wp_die( esc_html__( 'Registration could not be completed.', 'modern-novels' ) ); }
	$username = isset( $_POST['mn_username'] ) ? sanitize_user( wp_unslash( $_POST['mn_username'] ) ) : '';
	$email = isset( $_POST['mn_email'] ) ? sanitize_email( wp_unslash( $_POST['mn_email'] ) ) : '';
	$password = isset( $_POST['mn_password'] ) ? (string) wp_unslash( $_POST['mn_password'] ) : '';
	$pen_name = isset( $_POST['mn_pen_name'] ) ? sanitize_text_field( wp_unslash( $_POST['mn_pen_name'] ) ) : '';
	if ( ! validate_username( $username ) || username_exists( $username ) || ! is_email( $email ) || email_exists( $email ) || strlen( $password ) < 12 || '' === $pen_name ) {
		wp_safe_redirect( add_query_arg( 'mn_register', 'invalid', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}
	$user_id = wp_insert_user( array(
		'user_login' => $username,
		'user_email' => $email,
		'user_pass' => $password,
		'display_name' => $pen_name,
		'role' => 'mn_novel_author',
	) );
	if ( is_wp_error( $user_id ) ) {
		wp_safe_redirect( add_query_arg( 'mn_register', 'error', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}
	wp_safe_redirect( add_query_arg( 'mn_register', 'success', wp_get_referer() ? wp_get_referer() : wp_login_url() ) );
	exit;
}
add_action( 'admin_post_nopriv_mn_author_register', 'modern_novels_handle_author_registration' );

function modern_novels_author_registration_shortcode() {
	if ( is_user_logged_in() ) { return '<p>' . esc_html__( 'You are already signed in.', 'modern-novels' ) . ' <a href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'Continue', 'modern-novels' ) . '</a></p>'; }
	if ( ! get_option( 'users_can_register' ) ) { return '<p>' . esc_html__( 'Author registration is closed. Please contact the site administrator.', 'modern-novels' ) . '</p>'; }
	$notice = '';
	if ( isset( $_GET['mn_register'] ) ) {
		$status = sanitize_key( wp_unslash( $_GET['mn_register'] ) );
		if ( 'success' === $status ) { $notice = __( 'Your author account has been created. Sign in to open your dashboard.', 'modern-novels' ); }
		elseif ( 'invalid' === $status ) { $notice = __( 'Check your details. Usernames and emails must be unique, and passwords must contain at least 12 characters.', 'modern-novels' ); }
		else { $notice = __( 'Registration failed. Please try again.', 'modern-novels' ); }
	}
	ob_start();
	?>
	<div class="mn-author-panel mn-author-registration">
		<?php if ( $notice ) : ?><p class="mn-author-notice"><?php echo esc_html( $notice ); ?></p><?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mn_author_register"><?php wp_nonce_field( 'mn_author_registration' ); ?>
			<label><?php esc_html_e( 'Username', 'modern-novels' ); ?><input type="text" name="mn_username" autocomplete="username" required></label>
			<label><?php esc_html_e( 'Email address', 'modern-novels' ); ?><input type="email" name="mn_email" autocomplete="email" required></label>
			<label><?php esc_html_e( 'Pen name / display name', 'modern-novels' ); ?><input type="text" name="mn_pen_name" required></label>
			<label><?php esc_html_e( 'Password (minimum 12 characters)', 'modern-novels' ); ?><input type="password" name="mn_password" autocomplete="new-password" minlength="12" required></label>
			<label class="mn-author-honeypot" aria-hidden="true"><?php esc_html_e( 'Leave this field empty', 'modern-novels' ); ?><input type="text" name="mn_website" tabindex="-1" autocomplete="off"></label>
			<button type="submit"><?php esc_html_e( 'Create author account', 'modern-novels' ); ?></button>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mn_author_register', 'modern_novels_author_registration_shortcode' );


/* Phase 12: administrator control centre and submission moderation. */
function modern_novels_admin_dashboard_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'modern-novels' ), 403 );
	}
	$action = isset( $_POST['mn_admin_action'] ) ? sanitize_key( wp_unslash( $_POST['mn_admin_action'] ) ) : '';
	$redirect = wp_get_referer() ? wp_get_referer() : admin_url();
	if ( 'moderate_submission' === $action ) {
		$post_id = isset( $_POST['mn_post_id'] ) ? absint( $_POST['mn_post_id'] ) : 0;
		check_admin_referer( 'mn_admin_moderate_' . $post_id );
		$post = get_post( $post_id );
		if ( ! $post || ! in_array( $post->post_type, array( 'mn_novel', 'mn_chapter' ), true ) || 'pending' !== $post->post_status || ! current_user_can( 'edit_post', $post_id ) ) {
			wp_die( esc_html__( 'This submission cannot be moderated.', 'modern-novels' ), 403 );
		}
		$decision = isset( $_POST['mn_decision'] ) ? sanitize_key( wp_unslash( $_POST['mn_decision'] ) ) : '';
		if ( 'approve' === $decision ) {
			wp_update_post( array( 'ID' => $post_id, 'post_status' => 'publish' ) );
		} elseif ( 'reject' === $decision ) {
			wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
		}
	} elseif ( 'change_author_role' === $action ) {
		$user_id = isset( $_POST['mn_user_id'] ) ? absint( $_POST['mn_user_id'] ) : 0;
		check_admin_referer( 'mn_admin_author_' . $user_id );
		$user = get_userdata( $user_id );
		$role = isset( $_POST['mn_author_role'] ) ? sanitize_key( wp_unslash( $_POST['mn_author_role'] ) ) : '';
		if ( $user && $user_id !== get_current_user_id() && in_array( $role, array( 'mn_novel_author', 'subscriber' ), true ) && current_user_can( 'edit_user', $user_id ) ) {
			$user->set_role( $role );
		}
	}
	wp_safe_redirect( add_query_arg( 'mn_admin_updated', '1', $redirect ) );
	exit;
}
add_action( 'admin_post_mn_admin_dashboard', 'modern_novels_admin_dashboard_action' );

function modern_novels_admin_dashboard_shortcode() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return '<div class="mn-admin-gate"><p>' . esc_html__( 'This control centre is available to site administrators only.', 'modern-novels' ) . '</p></div>';
	}
	$pending = get_posts( array( 'post_type' => array( 'mn_novel', 'mn_chapter' ), 'post_status' => 'pending', 'posts_per_page' => 30, 'orderby' => 'date', 'order' => 'ASC' ) );
	$novels = wp_count_posts( 'mn_novel' );
	$chapters = wp_count_posts( 'mn_chapter' );
	$users = count_users();
	$authors = count( get_users( array( 'role' => 'mn_novel_author', 'fields' => 'ID' ) ) );
	$published_novels = isset( $novels->publish ) ? (int) $novels->publish : 0;
	$published_chapters = isset( $chapters->publish ) ? (int) $chapters->publish : 0;
	$pending_novels = isset( $novels->pending ) ? (int) $novels->pending : 0;
	$pending_chapters = isset( $chapters->pending ) ? (int) $chapters->pending : 0;
	$author_list = get_users( array( 'role__in' => array( 'mn_novel_author', 'subscriber' ), 'number' => 20, 'orderby' => 'registered', 'order' => 'DESC' ) );
	ob_start();
	?>
	<div class="mn-admin-dashboard">
		<header class="mn-admin-dashboard-head"><div><span class="mn-admin-eyebrow"><?php esc_html_e( 'MODERN NOVELS', 'modern-novels' ); ?></span><h2><?php esc_html_e( 'Admin Control Centre', 'modern-novels' ); ?></h2><p><?php esc_html_e( 'Manage submissions, authors and your reading community.', 'modern-novels' ); ?></p></div><a href="<?php echo esc_url( admin_url() ); ?>"><?php esc_html_e( 'WordPress Admin', 'modern-novels' ); ?></a></header>
		<?php if ( isset( $_GET['mn_admin_updated'] ) ) : ?><p class="mn-admin-notice"><?php esc_html_e( 'Your moderation or account update has been processed.', 'modern-novels' ); ?></p><?php endif; ?>
		<section class="mn-admin-stats" aria-label="<?php esc_attr_e( 'Publishing statistics', 'modern-novels' ); ?>">
			<div><strong><?php echo esc_html( number_format_i18n( $published_novels ) ); ?></strong><span><?php esc_html_e( 'Published novels', 'modern-novels' ); ?></span></div>
			<div><strong><?php echo esc_html( number_format_i18n( $published_chapters ) ); ?></strong><span><?php esc_html_e( 'Published chapters', 'modern-novels' ); ?></span></div>
			<div><strong><?php echo esc_html( number_format_i18n( $pending_novels + $pending_chapters ) ); ?></strong><span><?php esc_html_e( 'Pending submissions', 'modern-novels' ); ?></span></div>
			<div><strong><?php echo esc_html( number_format_i18n( $authors ) ); ?></strong><span><?php esc_html_e( 'Novel authors', 'modern-novels' ); ?></span></div>
			<div><strong><?php echo esc_html( number_format_i18n( isset( $users['total_users'] ) ? $users['total_users'] : 0 ) ); ?></strong><span><?php esc_html_e( 'Registered users', 'modern-novels' ); ?></span></div>
		</section>
		<section class="mn-admin-panel"><div class="mn-admin-section-heading"><h3><?php esc_html_e( 'Submission approval queue', 'modern-novels' ); ?></h3><span><?php echo esc_html( number_format_i18n( count( $pending ) ) ); ?> <?php esc_html_e( 'shown', 'modern-novels' ); ?></span></div>
			<?php if ( $pending ) : ?><div class="mn-admin-table-wrap"><table class="mn-admin-table"><thead><tr><th><?php esc_html_e( 'Submission', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Type', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Author', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Submitted', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Decision', 'modern-novels' ); ?></th></tr></thead><tbody>
			<?php foreach ( $pending as $item ) : $owner = get_userdata( $item->post_author ); ?><tr><td><strong><?php echo esc_html( get_the_title( $item ) ); ?></strong><small><a href="<?php echo esc_url( get_edit_post_link( $item->ID ) ); ?>"><?php esc_html_e( 'Review in editor', 'modern-novels' ); ?></a></small></td><td><?php echo esc_html( 'mn_novel' === $item->post_type ? __( 'Novel', 'modern-novels' ) : __( 'Chapter', 'modern-novels' ) ); ?></td><td><?php echo esc_html( $owner ? $owner->display_name : __( 'Unknown', 'modern-novels' ) ); ?></td><td><?php echo esc_html( get_the_date( get_option( 'date_format' ), $item ) ); ?></td><td><form class="mn-admin-decision" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="mn_admin_dashboard"><input type="hidden" name="mn_admin_action" value="moderate_submission"><input type="hidden" name="mn_post_id" value="<?php echo esc_attr( $item->ID ); ?>"><?php wp_nonce_field( 'mn_admin_moderate_' . $item->ID ); ?><button name="mn_decision" value="approve" type="submit"><?php esc_html_e( 'Approve', 'modern-novels' ); ?></button><button class="mn-admin-reject" name="mn_decision" value="reject" type="submit"><?php esc_html_e( 'Reject to draft', 'modern-novels' ); ?></button></form></td></tr><?php endforeach; ?>
			</tbody></table></div><?php else : ?><p><?php esc_html_e( 'There are no pending novel or chapter submissions.', 'modern-novels' ); ?></p><?php endif; ?>
		</section>
		<section class="mn-admin-panel"><div class="mn-admin-section-heading"><h3><?php esc_html_e( 'Author and reader accounts', 'modern-novels' ); ?></h3><a href="<?php echo esc_url( admin_url( 'users.php' ) ); ?>"><?php esc_html_e( 'Open full user management', 'modern-novels' ); ?></a></div>
			<?php if ( $author_list ) : ?><div class="mn-admin-table-wrap"><table class="mn-admin-table"><thead><tr><th><?php esc_html_e( 'Account', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Email', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Access', 'modern-novels' ); ?></th><th><?php esc_html_e( 'Update role', 'modern-novels' ); ?></th></tr></thead><tbody><?php foreach ( $author_list as $account ) : $is_author = in_array( 'mn_novel_author', (array) $account->roles, true ); ?><tr><td><?php echo esc_html( $account->display_name ); ?></td><td><?php echo esc_html( $account->user_email ); ?></td><td><?php echo esc_html( $is_author ? __( 'Novel Author', 'modern-novels' ) : __( 'Reader', 'modern-novels' ) ); ?></td><td><?php if ( get_current_user_id() !== $account->ID && current_user_can( 'edit_user', $account->ID ) ) : ?><form class="mn-admin-role" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="mn_admin_dashboard"><input type="hidden" name="mn_admin_action" value="change_author_role"><input type="hidden" name="mn_user_id" value="<?php echo esc_attr( $account->ID ); ?>"><?php wp_nonce_field( 'mn_admin_author_' . $account->ID ); ?><select name="mn_author_role" aria-label="<?php esc_attr_e( 'Account role', 'modern-novels' ); ?>"><option value="mn_novel_author" <?php selected( $is_author ); ?>><?php esc_html_e( 'Novel Author', 'modern-novels' ); ?></option><option value="subscriber" <?php selected( ! $is_author ); ?>><?php esc_html_e( 'Reader', 'modern-novels' ); ?></option></select><button type="submit"><?php esc_html_e( 'Save', 'modern-novels' ); ?></button></form><?php else : ?><span>—</span><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div><?php else : ?><p><?php esc_html_e( 'No author or reader accounts found.', 'modern-novels' ); ?></p><?php endif; ?>
		</section>
		<section class="mn-admin-quick-links"><a href="<?php echo esc_url( admin_url( 'edit-comments.php?comment_status=moderated' ) ); ?>"><strong><?php esc_html_e( 'Moderate reader reviews', 'modern-novels' ); ?></strong><span><?php esc_html_e( 'Review, approve or remove comments.', 'modern-novels' ); ?></span></a><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mn_novel' ) ); ?>"><strong><?php esc_html_e( 'Manage novels', 'modern-novels' ); ?></strong><span><?php esc_html_e( 'Open the complete novel library.', 'modern-novels' ); ?></span></a><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mn_chapter' ) ); ?>"><strong><?php esc_html_e( 'Manage chapters', 'modern-novels' ); ?></strong><span><?php esc_html_e( 'Edit and organise all chapters.', 'modern-novels' ); ?></span></a><a href="<?php echo esc_url( admin_url( 'users.php' ) ); ?>"><strong><?php esc_html_e( 'All users', 'modern-novels' ); ?></strong><span><?php esc_html_e( 'Manage every registered account.', 'modern-novels' ); ?></span></a></section>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mn_admin_dashboard', 'modern_novels_admin_dashboard_shortcode' );


/* Phase 13: personal reading history, chapter bookmarks and reader updates. */
/* Phase 14: premium membership and chapter access foundation. */
function modern_novels_user_has_premium_access( $user_id = 0 ) {
	$user_id = $user_id ? absint( $user_id ) : get_current_user_id();
	if ( ! $user_id ) { return false; }
	if ( user_can( $user_id, 'manage_options' ) ) { return true; }
	$expires = absint( get_user_meta( $user_id, '_mn_membership_expires', true ) );
	return $expires > time();
}

function modern_novels_chapter_requires_membership( $chapter_id ) {
	$chapter_id = absint( $chapter_id );
	$premium = '1' === get_post_meta( $chapter_id, '_mn_chapter_premium', true );
	$novel_id = absint( get_post_meta( $chapter_id, '_mn_chapter_novel', true ) );
	$novel_premium = $novel_id && 'premium' === get_post_meta( $novel_id, '_mn_novel_access', true );
	return $premium || $novel_premium;
}

function modern_novels_user_can_read_chapter( $chapter_id, $user_id = 0 ) {
	return ! modern_novels_chapter_requires_membership( $chapter_id ) || modern_novels_user_has_premium_access( $user_id );
}

function modern_novels_protect_premium_chapter_rest( $response, $post, $request ) {
	if ( ! modern_novels_chapter_requires_membership( $post->ID ) || modern_novels_user_can_read_chapter( $post->ID ) ) {
		return $response;
	}
	if ( isset( $response->data['content'] ) ) {
		$response->data['content'] = array( 'rendered' => '', 'protected' => true );
	}
	if ( isset( $response->data['excerpt'] ) ) {
		$response->data['excerpt'] = array( 'rendered' => '', 'protected' => true );
	}
	return $response;
}
add_filter( 'rest_prepare_mn_chapter', 'modern_novels_protect_premium_chapter_rest', 10, 3 );


/* Phase 15: Paystack checkout, verification and webhook handling. */
function modern_novels_paystack_secret_key() {
	return defined( 'MN_PAYSTACK_SECRET_KEY' ) ? MN_PAYSTACK_SECRET_KEY : '';
}
function modern_novels_paystack_plans() {
	return array(
		30 => array( 'label' => __( '30 days', 'modern-novels' ), 'price' => defined( 'MN_PAYSTACK_PRICE_30' ) ? absint( MN_PAYSTACK_PRICE_30 ) : 150000 ),
		90 => array( 'label' => __( '90 days', 'modern-novels' ), 'price' => defined( 'MN_PAYSTACK_PRICE_90' ) ? absint( MN_PAYSTACK_PRICE_90 ) : 400000 ),
		180 => array( 'label' => __( '180 days', 'modern-novels' ), 'price' => defined( 'MN_PAYSTACK_PRICE_180' ) ? absint( MN_PAYSTACK_PRICE_180 ) : 750000 ),
		365 => array( 'label' => __( '365 days', 'modern-novels' ), 'price' => defined( 'MN_PAYSTACK_PRICE_365' ) ? absint( MN_PAYSTACK_PRICE_365 ) : 1400000 ),
	);
}
function modern_novels_register_payment_record_type() {
	register_post_type( 'mn_payment', array( 'labels' => array( 'name' => __( 'Membership Payments', 'modern-novels' ) ), 'public' => false, 'show_ui' => false, 'show_in_rest' => false, 'supports' => array( 'title' ) ) );
}
add_action( 'init', 'modern_novels_register_payment_record_type', 30 );

function modern_novels_membership_plans_shortcode() {
	if ( ! is_user_logged_in() ) {
		return '<div class="mn-membership-panel"><p>' . esc_html__( 'Please sign in or create a reader account before purchasing a membership.', 'modern-novels' ) . '</p><a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">' . esc_html__( 'Sign in', 'modern-novels' ) . '</a></div>';
	}
	if ( ! modern_novels_paystack_secret_key() ) {
		return '<div class="mn-membership-panel"><strong>' . esc_html__( 'Online payment is not configured yet.', 'modern-novels' ) . '</strong><p>' . esc_html__( 'The site administrator must add the Paystack secret key to wp-config.php before checkout can begin.', 'modern-novels' ) . '</p></div>';
	}
	ob_start(); ?>
	<div class="mn-membership-plans">
	<?php foreach ( modern_novels_paystack_plans() as $days => $plan ) : ?>
		<div class="mn-membership-plan"><span><?php echo esc_html( $plan['label'] ); ?></span><strong><?php echo esc_html( '₦' . number_format_i18n( $plan['price'] / 100, 2 ) ); ?></strong>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="mn_paystack_start" /><input type="hidden" name="mn_membership_days" value="<?php echo esc_attr( $days ); ?>" />
				<?php wp_nonce_field( 'mn_paystack_start' ); ?><button type="submit"><?php esc_html_e( 'Pay with Paystack', 'modern-novels' ); ?></button>
			</form>
		</div>
	<?php endforeach; ?>
	</div>
	<?php return ob_get_clean();
}
add_shortcode( 'mn_membership_plans', 'modern_novels_membership_plans_shortcode' );

function modern_novels_paystack_start_action() {
	if ( ! is_user_logged_in() ) { auth_redirect(); }
	check_admin_referer( 'mn_paystack_start' );
	$secret = modern_novels_paystack_secret_key();
	if ( ! $secret ) { wp_die( esc_html__( 'Paystack is not configured.', 'modern-novels' ), 503 ); }
	$days = isset( $_POST['mn_membership_days'] ) ? absint( $_POST['mn_membership_days'] ) : 0;
	$plans = modern_novels_paystack_plans();
	if ( ! isset( $plans[ $days ] ) || $plans[ $days ]['price'] < 100 ) { wp_die( esc_html__( 'Invalid membership plan.', 'modern-novels' ), 400 ); }
	$user = wp_get_current_user();
	$reference = 'MN-' . strtoupper( wp_generate_password( 24, false, false ) );
	$payment_id = wp_insert_post( array( 'post_type' => 'mn_payment', 'post_status' => 'private', 'post_title' => 'Membership payment ' . $reference ), true );
	if ( is_wp_error( $payment_id ) ) { wp_die( esc_html__( 'Unable to create payment record.', 'modern-novels' ), 500 ); }
	update_post_meta( $payment_id, '_mn_payment_reference', $reference );
	update_post_meta( $payment_id, '_mn_payment_user', $user->ID );
	update_post_meta( $payment_id, '_mn_payment_days', $days );
	update_post_meta( $payment_id, '_mn_payment_amount', $plans[ $days ]['price'] );
	update_post_meta( $payment_id, '_mn_payment_currency', 'NGN' );
	update_post_meta( $payment_id, '_mn_payment_status', 'pending' );
	$callback = add_query_arg( 'action', 'mn_paystack_callback', admin_url( 'admin-post.php' ) );
	$response = wp_remote_post( 'https://api.paystack.co/transaction/initialize', array(
		'timeout' => 25,
		'headers' => array( 'Authorization' => 'Bearer ' . $secret, 'Content-Type' => 'application/json' ),
		'body' => wp_json_encode( array( 'email' => $user->user_email, 'amount' => $plans[ $days ]['price'], 'currency' => 'NGN', 'reference' => $reference, 'callback_url' => $callback, 'metadata' => array( 'payment_record' => $payment_id, 'membership_days' => $days, 'user_id' => $user->ID ) ) ),
	) );
	if ( is_wp_error( $response ) ) { update_post_meta( $payment_id, '_mn_payment_status', 'initialization_failed' ); wp_die( esc_html__( 'Could not contact Paystack. Try again later.', 'modern-novels' ), 502 ); }
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	$url = isset( $body['data']['authorization_url'] ) ? esc_url_raw( $body['data']['authorization_url'] ) : '';
	if ( 200 !== wp_remote_retrieve_response_code( $response ) || empty( $body['status'] ) || ! $url || 0 !== strpos( $url, 'https://checkout.paystack.com/' ) ) {
		update_post_meta( $payment_id, '_mn_payment_status', 'initialization_failed' );
		wp_die( esc_html__( 'Paystack could not initialize this payment.', 'modern-novels' ), 502 );
	}
	wp_redirect( $url ); exit;
}
add_action( 'admin_post_mn_paystack_start', 'modern_novels_paystack_start_action' );

function modern_novels_find_payment_by_reference( $reference ) {
	$ids = get_posts( array( 'post_type' => 'mn_payment', 'post_status' => 'private', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_mn_payment_reference', 'value' => sanitize_text_field( $reference ) ) ) ) );
	return $ids ? absint( $ids[0] ) : 0;
}
function modern_novels_paystack_verify_reference( $reference ) {
	$secret = modern_novels_paystack_secret_key();
	$reference = sanitize_text_field( $reference );
	if ( ! $secret || ! $reference ) { return false; }
	$payment_id = modern_novels_find_payment_by_reference( $reference );
	if ( ! $payment_id ) { return false; }
	if ( 'success' === get_post_meta( $payment_id, '_mn_payment_status', true ) ) { return true; }
	$response = wp_remote_get( 'https://api.paystack.co/transaction/verify/' . rawurlencode( $reference ), array( 'timeout' => 25, 'headers' => array( 'Authorization' => 'Bearer ' . $secret, 'Accept' => 'application/json' ) ) );
	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) { return false; }
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	$data = isset( $body['data'] ) ? $body['data'] : array();
	$amount = absint( get_post_meta( $payment_id, '_mn_payment_amount', true ) );
	$user_id = absint( get_post_meta( $payment_id, '_mn_payment_user', true ) );
	$days = absint( get_post_meta( $payment_id, '_mn_payment_days', true ) );
	if ( empty( $body['status'] ) || 'success' !== ( $data['status'] ?? '' ) || $reference !== ( $data['reference'] ?? '' ) || 'NGN' !== ( $data['currency'] ?? '' ) || $amount !== absint( $data['amount'] ?? 0 ) || ! $user_id || ! get_user_by( 'id', $user_id ) || ! in_array( $days, array( 30, 90, 180, 365 ), true ) ) {
		update_post_meta( $payment_id, '_mn_payment_status', 'verification_failed' ); return false;
	}
	$expiry = max( time(), absint( get_user_meta( $user_id, '_mn_membership_expires', true ) ) ) + ( $days * DAY_IN_SECONDS );
	update_user_meta( $user_id, '_mn_membership_expires', $expiry );
	update_post_meta( $payment_id, '_mn_payment_status', 'success' );
	update_post_meta( $payment_id, '_mn_payment_transaction_id', absint( $data['id'] ?? 0 ) );
	update_post_meta( $payment_id, '_mn_payment_paid_at', sanitize_text_field( $data['paid_at'] ?? current_time( 'mysql', true ) ) );
	update_post_meta( $payment_id, '_mn_payment_membership_expiry', $expiry );
	return true;
}
function modern_novels_paystack_callback_action() {
	$reference = isset( $_GET['reference'] ) ? sanitize_text_field( wp_unslash( $_GET['reference'] ) ) : ( isset( $_GET['trxref'] ) ? sanitize_text_field( wp_unslash( $_GET['trxref'] ) ) : '' );
	$success = modern_novels_paystack_verify_reference( $reference );
	wp_safe_redirect( add_query_arg( 'mn_payment_result', $success ? 'success' : 'failed', home_url( '/membership/' ) ) ); exit;
}
add_action( 'admin_post_mn_paystack_callback', 'modern_novels_paystack_callback_action' );
add_action( 'admin_post_nopriv_mn_paystack_callback', 'modern_novels_paystack_callback_action' );

function modern_novels_paystack_webhook_signature_is_valid( $payload ) {
	$modern_secret = defined( 'MN_PAYSTACK_WEBHOOK_SECRET' ) ? MN_PAYSTACK_WEBHOOK_SECRET : '';
	$modern_header = isset( $_SERVER['HTTP_PAYSTACK_SIGNATURE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_PAYSTACK_SIGNATURE'] ) ) : '';
	if ( $modern_header && $modern_secret ) {
		$timestamp = 0;
		$signatures = array();
		foreach ( explode( ',', $modern_header ) as $part ) {
			$pair = explode( '=', trim( $part ), 2 );
			if ( 2 !== count( $pair ) ) { continue; }
			if ( 't' === $pair[0] ) { $timestamp = absint( $pair[1] ); }
			if ( 'v1' === $pair[0] ) {
				$signature_parts = explode( ':', $pair[1], 2 );
				if ( 2 === count( $signature_parts ) ) { $signatures[] = strtolower( $signature_parts[1] ); }
			}
		}
		if ( ! $timestamp || abs( time() - $timestamp ) > 300 ) { return false; }
		$expected = hash_hmac( 'sha512', $timestamp . '.' . $payload, $modern_secret );
		foreach ( $signatures as $signature ) {
			if ( preg_match( '/^[a-f0-9]{128}$/', $signature ) && hash_equals( $expected, $signature ) ) { return true; }
		}
		return false;
	}
	$legacy_secret = modern_novels_paystack_secret_key();
	$legacy_signature = isset( $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ) ) : '';
	return $legacy_secret && $legacy_signature && preg_match( '/^[a-f0-9]{128}$/i', $legacy_signature ) && hash_equals( hash_hmac( 'sha512', $payload, $legacy_secret ), strtolower( $legacy_signature ) );
}

function modern_novels_paystack_webhook_action() {
	$payload = file_get_contents( 'php://input' );
	if ( ! modern_novels_paystack_webhook_signature_is_valid( $payload ) ) { status_header( 401 ); exit; }
	$event = json_decode( $payload, true );
	if ( isset( $event['event'], $event['data']['reference'] ) && 'charge.success' === $event['event'] ) {
		modern_novels_paystack_verify_reference( $event['data']['reference'] );
	}
	status_header( 200 ); exit;
}
add_action( 'admin_post_nopriv_mn_paystack_webhook', 'modern_novels_paystack_webhook_action' );
add_action( 'admin_post_mn_paystack_webhook', 'modern_novels_paystack_webhook_action' );

function modern_novels_membership_status_shortcode() {
	if ( ! is_user_logged_in() ) {
		return '<div class="mn-membership-panel"><strong>' . esc_html__( 'Free reader account', 'modern-novels' ) . '</strong><p>' . esc_html__( 'Sign in to manage your reading account.', 'modern-novels' ) . '</p></div>';
	}
	$user_id = get_current_user_id();
	$expires = absint( get_user_meta( $user_id, '_mn_membership_expires', true ) );
	if ( modern_novels_user_has_premium_access( $user_id ) ) {
		$label = $expires ? date_i18n( get_option( 'date_format' ), $expires ) : __( 'Administrator access', 'modern-novels' );
		return '<div class="mn-membership-panel is-premium"><strong>' . esc_html__( 'Premium membership active', 'modern-novels' ) . '</strong><p>' . esc_html( sprintf( __( 'Your access is valid until %s.', 'modern-novels' ), $label ) ) . '</p><p>' . esc_html__( 'You can extend your membership at any time:', 'modern-novels' ) . '</p></div>' . do_shortcode( '[mn_membership_plans]' );
	}
	$message = isset( $_GET['mn_payment_result'] ) && 'success' === sanitize_key( wp_unslash( $_GET['mn_payment_result'] ) ) ? '<p class="mn-payment-success">' . esc_html__( 'Payment confirmed. Your premium membership is now active.', 'modern-novels' ) . '</p>' : ( isset( $_GET['mn_payment_result'] ) ? '<p class="mn-payment-error">' . esc_html__( 'We could not confirm this payment. Contact support if you were charged.', 'modern-novels' ) . '</p>' : '' );
	return '<div class="mn-membership-panel"><strong>' . esc_html__( 'Free reader account', 'modern-novels' ) . '</strong>' . $message . '<p>' . esc_html__( 'Choose a plan below to unlock premium chapters.', 'modern-novels' ) . '</p></div>' . do_shortcode( '[mn_membership_plans]' );
}
add_shortcode( 'mn_membership_status', 'modern_novels_membership_status_shortcode' );

function modern_novels_membership_admin_shortcode() {
	if ( ! current_user_can( 'manage_options' ) ) { return '<p>' . esc_html__( 'Administrators only.', 'modern-novels' ) . '</p>'; }
	$users = get_users( array( 'number' => 100, 'orderby' => 'registered', 'order' => 'DESC', 'fields' => array( 'ID', 'display_name', 'user_email' ) ) );
	ob_start();
	?>
	<div class="mn-membership-admin"><h2><?php esc_html_e( 'Grant premium access', 'modern-novels' ); ?></h2>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="mn_grant_membership" /><?php wp_nonce_field( 'mn_grant_membership' ); ?>
		<label for="mn_member_user"><?php esc_html_e( 'Reader account', 'modern-novels' ); ?></label>
		<select id="mn_member_user" name="mn_member_user" required><option value=""><?php esc_html_e( 'Choose a user', 'modern-novels' ); ?></option>
		<?php foreach ( $users as $user ) : ?><option value="<?php echo esc_attr( $user->ID ); ?>"><?php echo esc_html( $user->display_name . ' (' . $user->user_email . ')' ); ?></option><?php endforeach; ?>
		</select>
		<label for="mn_member_days"><?php esc_html_e( 'Membership duration', 'modern-novels' ); ?></label>
		<select id="mn_member_days" name="mn_member_days"><option value="30">30 days</option><option value="90">90 days</option><option value="180">180 days</option><option value="365">365 days</option></select>
		<button type="submit"><?php esc_html_e( 'Grant premium access', 'modern-novels' ); ?></button>
	</form></div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mn_membership_admin', 'modern_novels_membership_admin_shortcode' );

function modern_novels_grant_membership_action() {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'You are not allowed to do this.', 'modern-novels' ), 403 ); }
	check_admin_referer( 'mn_grant_membership' );
	$user_id = isset( $_POST['mn_member_user'] ) ? absint( $_POST['mn_member_user'] ) : 0;
	$days = isset( $_POST['mn_member_days'] ) ? absint( $_POST['mn_member_days'] ) : 30;
	if ( ! $user_id || ! get_user_by( 'id', $user_id ) || ! in_array( $days, array( 30, 90, 180, 365 ), true ) ) {
		wp_die( esc_html__( 'Please select a valid account and membership duration.', 'modern-novels' ), 400 );
	}
	$current_expiry = absint( get_user_meta( $user_id, '_mn_membership_expires', true ) );
	$start = max( time(), $current_expiry );
	update_user_meta( $user_id, '_mn_membership_expires', $start + ( $days * DAY_IN_SECONDS ) );
	$redirect = wp_get_referer() ? wp_get_referer() : admin_url();
	wp_safe_redirect( add_query_arg( 'mn_membership_granted', '1', $redirect ) );
	exit;
}
add_action( 'admin_post_mn_grant_membership', 'modern_novels_grant_membership_action' );

function modern_novels_track_chapter_reading() {
	if ( ! is_singular( 'mn_chapter' ) || ! is_user_logged_in() || is_preview() ) { return; }
	if ( ! modern_novels_user_can_read_chapter( get_queried_object_id() ) ) { return; }
	$chapter_id = get_queried_object_id();
	if ( ! $chapter_id || 'publish' !== get_post_status( $chapter_id ) ) { return; }
	$user_id = get_current_user_id();
	$history = get_user_meta( $user_id, '_mn_reading_history', true );
	$history = is_array( $history ) ? array_values( array_filter( array_map( 'absint', $history ) ) ) : array();
	$history = array_values( array_diff( $history, array( $chapter_id ) ) );
	array_unshift( $history, $chapter_id );
	update_user_meta( $user_id, '_mn_reading_history', array_slice( $history, 0, 20 ) );
	update_user_meta( $user_id, '_mn_last_read_chapter', $chapter_id );
}
add_action( 'template_redirect', 'modern_novels_track_chapter_reading', 20 );

function modern_novels_reader_chapter_bookmark_action() {
	if ( ! is_user_logged_in() ) { auth_redirect(); }
	$chapter_id = isset( $_POST['mn_chapter_id'] ) ? absint( $_POST['mn_chapter_id'] ) : 0;
	check_admin_referer( 'mn_reader_bookmark_' . $chapter_id );
	$chapter = get_post( $chapter_id );
	if ( ! $chapter || 'mn_chapter' !== $chapter->post_type || 'publish' !== $chapter->post_status ) {
		wp_die( esc_html__( 'This chapter cannot be bookmarked.', 'modern-novels' ), 404 );
	}
	$user_id = get_current_user_id();
	$bookmarks = get_user_meta( $user_id, '_mn_bookmarked_chapters', true );
	$bookmarks = is_array( $bookmarks ) ? array_values( array_filter( array_map( 'absint', $bookmarks ) ) ) : array();
	if ( in_array( $chapter_id, $bookmarks, true ) ) {
		$bookmarks = array_values( array_diff( $bookmarks, array( $chapter_id ) ) );
	} else {
		array_unshift( $bookmarks, $chapter_id );
		$bookmarks = array_slice( array_values( array_unique( $bookmarks ) ), 0, 100 );
	}
	update_user_meta( $user_id, '_mn_bookmarked_chapters', $bookmarks );
	$redirect = wp_get_referer() ? wp_get_referer() : get_permalink( $chapter_id );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_mn_reader_bookmark_chapter', 'modern_novels_reader_chapter_bookmark_action' );

function modern_novels_reader_library_shortcode() {
	if ( ! is_user_logged_in() ) {
		return '<div class="mn-reader-gate"><p>' . esc_html__( 'Sign in to see your reading history, saved chapters and updates.', 'modern-novels' ) . '</p><a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">' . esc_html__( 'Sign in', 'modern-novels' ) . '</a></div>';
	}
	$user_id = get_current_user_id();
	$history = get_user_meta( $user_id, '_mn_reading_history', true );
	$history = is_array( $history ) ? array_slice( array_values( array_filter( array_map( 'absint', $history ) ) ), 0, 20 ) : array();
	$bookmarks = get_user_meta( $user_id, '_mn_bookmarked_chapters', true );
	$bookmarks = is_array( $bookmarks ) ? array_slice( array_values( array_filter( array_map( 'absint', $bookmarks ) ) ), 0, 100 ) : array();
	$last_id = absint( get_user_meta( $user_id, '_mn_last_read_chapter', true ) );
	$last = $last_id ? get_post( $last_id ) : null;
	$valid_last = $last && 'mn_chapter' === $last->post_type && 'publish' === $last->post_status;
	$history_posts = $history ? get_posts( array( 'post_type' => 'mn_chapter', 'post_status' => 'publish', 'post__in' => $history, 'orderby' => 'post__in', 'posts_per_page' => 20 ) ) : array();
	$bookmark_posts = $bookmarks ? get_posts( array( 'post_type' => 'mn_chapter', 'post_status' => 'publish', 'post__in' => $bookmarks, 'orderby' => 'post__in', 'posts_per_page' => 100 ) ) : array();
	$novel_ids = array();
	foreach ( $bookmark_posts as $saved ) {
		$parent = absint( get_post_meta( $saved->ID, '_mn_chapter_novel', true ) );
		if ( $parent ) { $novel_ids[] = $parent; }
	}
	$novel_ids = array_values( array_unique( $novel_ids ) );
	$updates = $novel_ids ? get_posts( array( 'post_type' => 'mn_chapter', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'date', 'order' => 'DESC', 'meta_query' => array( array( 'key' => '_mn_chapter_novel', 'value' => $novel_ids, 'compare' => 'IN' ) ) ) ) : array();
	ob_start();
	?>
	<div class="mn-reader-library">
		<header class="mn-reader-library-head"><div><span><?php esc_html_e( 'YOUR READING SPACE', 'modern-novels' ); ?></span><h2><?php esc_html_e( 'My Reading Library', 'modern-novels' ); ?></h2><p><?php esc_html_e( 'Pick up where you stopped, revisit chapters and follow updates.', 'modern-novels' ); ?></p></div></header>
		<section class="mn-reader-section mn-continue-reading"><h3><?php esc_html_e( 'Continue reading', 'modern-novels' ); ?></h3><?php if ( $valid_last ) : ?><a class="mn-continue-card" href="<?php echo esc_url( get_permalink( $last_id ) ); ?>"><strong><?php echo esc_html( get_the_title( $last_id ) ); ?></strong><span><?php esc_html_e( 'Continue your last chapter', 'modern-novels' ); ?> →</span></a><?php else : ?><p><?php esc_html_e( 'Your reading progress will appear here after you open a chapter while signed in.', 'modern-novels' ); ?></p><?php endif; ?></section>
		<section class="mn-reader-section"><h3><?php esc_html_e( 'Recently read', 'modern-novels' ); ?></h3><?php if ( $history_posts ) : ?><ul class="mn-reader-list"><?php foreach ( $history_posts as $item ) : ?><li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a><span><?php echo esc_html( get_the_date( '', $item ) ); ?></span></li><?php endforeach; ?></ul><?php else : ?><p><?php esc_html_e( 'No reading history yet.', 'modern-novels' ); ?></p><?php endif; ?></section>
		<section class="mn-reader-section"><h3><?php esc_html_e( 'Saved chapters', 'modern-novels' ); ?></h3><?php if ( $bookmark_posts ) : ?><ul class="mn-reader-list"><?php foreach ( $bookmark_posts as $item ) : ?><li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a><span><?php echo esc_html( get_the_date( '', $item ) ); ?></span></li><?php endforeach; ?></ul><?php else : ?><p><?php esc_html_e( 'Bookmark chapters while reading to save them here.', 'modern-novels' ); ?></p><?php endif; ?></section>
		<section class="mn-reader-section"><h3><?php esc_html_e( 'Updates from saved novels', 'modern-novels' ); ?></h3><?php if ( $updates ) : ?><ul class="mn-reader-list"><?php foreach ( $updates as $item ) : $parent_id = absint( get_post_meta( $item->ID, '_mn_chapter_novel', true ) ); ?><li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a><span><?php echo esc_html( $parent_id ? get_the_title( $parent_id ) : '' ); ?> · <?php echo esc_html( get_the_date( '', $item ) ); ?></span></li><?php endforeach; ?></ul><?php else : ?><p><?php esc_html_e( 'Bookmark a chapter to see recent updates from that novel here.', 'modern-novels' ); ?></p><?php endif; ?></section>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'mn_reader_library', 'modern_novels_reader_library_shortcode' );


/* Phase 16: header news ticker, nested navigation and footer pages. */
function modern_novels_phase16_customize( $wp_customize ) {
	$wp_customize->add_setting( 'mn_show_news_ticker', array( 'default' => true, 'sanitize_callback' => 'modern_novels_sanitize_checkbox' ) );
	$wp_customize->add_control( 'mn_show_news_ticker', array( 'label' => __( 'Show header news ticker', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'mn_news_ticker_label', array( 'default' => 'LATEST NEWS', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'mn_news_ticker_label', array( 'label' => __( 'News ticker label', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'text' ) );
	$wp_customize->add_setting( 'mn_news_ticker_count', array( 'default' => 8, 'sanitize_callback' => 'modern_novels_sanitize_ticker_count' ) );
	$wp_customize->add_control( 'mn_news_ticker_count', array( 'label' => __( 'News ticker items (3–12)', 'modern-novels' ), 'section' => 'mn_header_options', 'type' => 'number', 'input_attrs' => array( 'min' => 3, 'max' => 12 ) ) );
}
add_action( 'customize_register', 'modern_novels_phase16_customize', 20 );
function modern_novels_sanitize_ticker_count( $value ) { return min( 12, max( 3, absint( $value ) ) ); }

function modern_novels_news_ticker() {
	if ( ! get_theme_mod( 'mn_show_news_ticker', true ) ) { return; }
	$items = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => modern_novels_sanitize_ticker_count( get_theme_mod( 'mn_news_ticker_count', 8 ) ), 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( ! $items->have_posts() ) { return; }
	$label = get_theme_mod( 'mn_news_ticker_label', 'LATEST NEWS' );
	echo '<div class="mn-news-ticker" aria-label="' . esc_attr__( 'Latest news', 'modern-novels' ) . '"><div class="mn-container mn-news-ticker-inner"><span class="mn-ticker-label">' . esc_html( $label ) . '</span><div class="mn-ticker-window"><div class="mn-ticker-track">';
	while ( $items->have_posts() ) { $items->the_post(); echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>'; }
	wp_reset_postdata();
	echo '</div></div></div></div>';
}

/* Create starter information pages once when the theme is activated. Existing pages are never overwritten. */
function modern_novels_create_footer_pages() {
	$pages = array(
		'about-us' => array( 'About Us', 'Welcome to our website. We publish stories, articles and useful information for our readers. Update this page with your website history, mission and editorial team.' ),
		'contact-us' => array( 'Contact Us', 'We would love to hear from you. Please add your official email address, telephone number and other contact details to this page.' ),
		'disclaimer' => array( 'Disclaimer', 'The information published on this website is provided for general information and entertainment. Please review and customize this disclaimer for your website and its content.' ),
		'privacy-policy' => array( 'Privacy Policy', 'This page explains how your website collects, uses and protects visitor information. Review and customize this page to reflect your actual privacy practices, cookies, analytics and third-party services.' ),
		'terms-and-conditions' => array( 'Terms and Conditions', 'By using this website, visitors agree to comply with the website rules and applicable laws. Add your full terms of use, publishing rules and membership conditions to this page.' ),
	);
	foreach ( $pages as $slug => $page ) {
		if ( ! get_page_by_path( $slug, OBJECT, 'page' ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page[0], 'post_name' => $slug, 'post_content' => '<p>' . esc_html( $page[1] ) . '</p>' ) );
		}
	}
}
add_action( 'after_switch_theme', 'modern_novels_create_footer_pages' );
function modern_novels_maybe_create_footer_pages() {
	if ( ! get_option( 'mn_footer_pages_created' ) ) {
		modern_novels_create_footer_pages();
		update_option( 'mn_footer_pages_created', 1 );
	}
}
add_action( 'after_setup_theme', 'modern_novels_maybe_create_footer_pages', 20 );

function modern_novels_footer_policy_links() {
	$slugs = array( 'about-us', 'contact-us', 'disclaimer', 'privacy-policy', 'terms-and-conditions' );
	$labels = array( 'About Us', 'Contact Us', 'Disclaimer', 'Privacy Policy', 'Terms and Conditions' );
	echo '<nav class="mn-footer-pages" aria-label="' . esc_attr__( 'Footer information', 'modern-novels' ) . '"><ul>';
	foreach ( $slugs as $index => $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page && 'publish' === $page->post_status ) {
			echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $labels[ $index ] ) . '</a></li>';
		}
	}
	echo '</ul></nav>';
}
