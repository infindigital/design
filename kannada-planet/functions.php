<?php
/**
 * Kannada Planet theme functions.
 *
 * @package Kannada_Planet
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'KP_VERSION', '1.0.0' );

/* -------------------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------------------- */
function kp_setup() {
	load_theme_textdomain( 'kannada-planet', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support( 'html5', array(
		'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets',
	) );

	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 320,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	// Card crop used across the magazine layout.
	add_image_size( 'kp-card', 800, 500, true );
	add_image_size( 'kp-wide', 1280, 720, true );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'kannada-planet' ),
		'footer'  => __( 'Footer Menu', 'kannada-planet' ),
	) );
}
add_action( 'after_setup_theme', 'kp_setup' );

function kp_content_width() {
	$GLOBALS['content_width'] = 820;
}
add_action( 'after_setup_theme', 'kp_content_width', 0 );

/* -------------------------------------------------------------------------
 * Widget areas
 * ---------------------------------------------------------------------- */
function kp_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Main Sidebar', 'kannada-planet' ),
		'id'            => 'sidebar-1',
		'description'   => __( 'Shown beside posts and archives.', 'kannada-planet' ),
		'before_widget' => '<section id="%1$s" class="widget sidebar-block %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar( array(
			/* translators: %d: footer column number */
			'name'          => sprintf( __( 'Footer Column %d', 'kannada-planet' ), $i ),
			'id'            => 'footer-' . $i,
			'description'   => __( 'Footer widget column.', 'kannada-planet' ),
			'before_widget' => '<section id="%1$s" class="widget footer-col %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		) );
	}
}
add_action( 'widgets_init', 'kp_widgets_init' );

/* -------------------------------------------------------------------------
 * Fonts registry (Customizer choices -> Google Fonts)
 * ---------------------------------------------------------------------- */
function kp_font_choices() {
	return array(
		'noto-serif-kannada' => array( 'label' => 'Noto Serif Kannada', 'family' => '"Noto Serif Kannada", Georgia, serif',          'google' => 'Noto+Serif+Kannada:wght@400;500;600;700' ),
		'noto-sans-kannada'  => array( 'label' => 'Noto Sans Kannada',  'family' => '"Noto Sans Kannada", system-ui, sans-serif',     'google' => 'Noto+Sans+Kannada:wght@400;500;600;700;800' ),
		'baloo-tamma-2'      => array( 'label' => 'Baloo Tamma 2',       'family' => '"Baloo Tamma 2", system-ui, sans-serif',        'google' => 'Baloo+Tamma+2:wght@400;500;600;700;800' ),
		'anek-kannada'       => array( 'label' => 'Anek Kannada',        'family' => '"Anek Kannada", system-ui, sans-serif',         'google' => 'Anek+Kannada:wght@400;500;600;700;800' ),
		'tiro-kannada'       => array( 'label' => 'Tiro Kannada',        'family' => '"Tiro Kannada", Georgia, serif',                'google' => 'Tiro+Kannada:ital@0;1' ),
		'inter'              => array( 'label' => 'Inter (Latin)',       'family' => '"Inter", system-ui, sans-serif',                'google' => 'Inter:wght@400;500;600;700;800' ),
	);
}

function kp_mod( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

function kp_font_family( $key, $fallback_key ) {
	$choices = kp_font_choices();
	if ( isset( $choices[ $key ] ) ) {
		return $choices[ $key ]['family'];
	}
	return $choices[ $fallback_key ]['family'];
}

/* -------------------------------------------------------------------------
 * Enqueue styles & scripts
 * ---------------------------------------------------------------------- */
function kp_assets() {
	$choices      = kp_font_choices();
	$heading_key  = kp_mod( 'kp_font_heading', 'noto-serif-kannada' );
	$body_key     = kp_mod( 'kp_font_body', 'noto-sans-kannada' );

	$families = array();
	if ( isset( $choices[ $heading_key ] ) ) { $families[ $choices[ $heading_key ]['google'] ] = 1; }
	if ( isset( $choices[ $body_key ] ) )    { $families[ $choices[ $body_key ]['google'] ]    = 1; }
	// Always have the Kannada faces available as fallback.
	$families[ $choices['noto-sans-kannada']['google'] ]  = 1;
	$families[ $choices['noto-serif-kannada']['google'] ] = 1;

	$query = '';
	foreach ( array_keys( $families ) as $f ) { $query .= 'family=' . $f . '&'; }
	$query .= 'family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap';

	wp_enqueue_style( 'kp-fonts', 'https://fonts.googleapis.com/css2?' . $query, array(), null );
	wp_enqueue_style( 'kp-main', get_theme_file_uri( '/assets/css/main.css' ), array( 'kp-fonts' ), KP_VERSION );
	wp_style_add_data( 'kp-main', 'rtl', 'replace' );

	// Inline Customizer overrides.
	wp_add_inline_style( 'kp-main', kp_inline_css() );

	wp_enqueue_script( 'kp-main', get_theme_file_uri( '/assets/js/main.js' ), array(), KP_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'kp_assets' );

add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( 'kp-main' === $handle ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	return $tag;
}, 10, 2 );

/**
 * Build the :root overrides from Customizer values.
 */
function kp_inline_css() {
	$primary = sanitize_hex_color( kp_mod( 'kp_color_primary', '#1b3a6b' ) );
	$pc      = sanitize_hex_color( kp_mod( 'kp_color_primary_container', '#22468a' ) );
	$accent  = sanitize_hex_color( kp_mod( 'kp_color_accent', '#e86410' ) );
	$heading = kp_font_family( kp_mod( 'kp_font_heading', 'noto-serif-kannada' ), 'noto-serif-kannada' );
	$body    = kp_font_family( kp_mod( 'kp_font_body', 'noto-sans-kannada' ), 'noto-sans-kannada' );

	$css  = ':root{';
	if ( $primary ) { $css .= '--primary:' . $primary . ';'; }
	if ( $pc )      { $css .= '--primary-container:' . $pc . ';'; }
	if ( $accent )  { $css .= '--accent:' . $accent . ';'; }
	$css .= '--f-display:' . $heading . ';';
	$css .= '--f-body:' . $body . ';';
	$css .= '}';
	return $css;
}

/* -------------------------------------------------------------------------
 * Includes
 * ---------------------------------------------------------------------- */
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';

/* -------------------------------------------------------------------------
 * Misc tweaks
 * ---------------------------------------------------------------------- */
function kp_excerpt_length( $len ) { return 26; }
add_filter( 'excerpt_length', 'kp_excerpt_length', 999 );

function kp_excerpt_more( $more ) { return '…'; }
add_filter( 'excerpt_more', 'kp_excerpt_more' );

function kp_body_classes( $classes ) {
	if ( ! is_singular() ) { $classes[] = 'kp-listing'; }
	return $classes;
}
add_filter( 'body_class', 'kp_body_classes' );

/* Pingback header on singular views. */
function kp_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'kp_pingback_header' );
