<?php
/**
 * Customizer settings for Kannada Planet.
 * Appearance → Customize.
 *
 * @package Kannada_Planet
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function kp_customize_register( $wp_customize ) {

	// Make core bits live-preview.
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
	if ( $wp_customize->selective_refresh ) {
		$wp_customize->selective_refresh->add_partial( 'blogname', array(
			'selector'        => '.site-title a',
			'render_callback' => function () { return get_bloginfo( 'name', 'display' ); },
		) );
	}

	/* ---------------------------------------------------------------
	 * Panel
	 * ------------------------------------------------------------- */
	$wp_customize->add_panel( 'kp_theme_options', array(
		'title'    => __( 'Kannada Planet Options', 'kannada-planet' ),
		'priority' => 30,
	) );

	/* ---------------------------------------------------------------
	 * 1. Brand colours
	 * ------------------------------------------------------------- */
	$wp_customize->add_section( 'kp_brand_colors', array(
		'title' => __( 'Brand Colours', 'kannada-planet' ),
		'panel' => 'kp_theme_options',
	) );

	$colors = array(
		'kp_color_primary'           => array( __( 'Primary (brand navy)', 'kannada-planet' ), '#1b3a6b' ),
		'kp_color_primary_container' => array( __( 'Primary — hover/strong', 'kannada-planet' ), '#22468a' ),
		'kp_color_accent'            => array( __( 'Accent (orange)', 'kannada-planet' ), '#e86410' ),
	);
	foreach ( $colors as $id => $data ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $data[1],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
			'label'   => $data[0],
			'section' => 'kp_brand_colors',
		) ) );
	}

	/* ---------------------------------------------------------------
	 * 2. Typography (Kannada fonts)
	 * ------------------------------------------------------------- */
	$wp_customize->add_section( 'kp_typography', array(
		'title'       => __( 'Typography', 'kannada-planet' ),
		'description' => __( 'Pick the Kannada fonts for headings and body text.', 'kannada-planet' ),
		'panel'       => 'kp_theme_options',
	) );

	$font_choices = array();
	foreach ( kp_font_choices() as $key => $meta ) {
		$font_choices[ $key ] = $meta['label'];
	}

	$wp_customize->add_setting( 'kp_font_heading', array(
		'default'           => 'noto-serif-kannada',
		'sanitize_callback' => 'kp_sanitize_choices_factory',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kp_font_heading', array(
		'label'   => __( 'Heading font', 'kannada-planet' ),
		'section' => 'kp_typography',
		'type'    => 'select',
		'choices' => $font_choices,
	) );

	$wp_customize->add_setting( 'kp_font_body', array(
		'default'           => 'noto-sans-kannada',
		'sanitize_callback' => 'kp_sanitize_choices_factory',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kp_font_body', array(
		'label'   => __( 'Body font', 'kannada-planet' ),
		'section' => 'kp_typography',
		'type'    => 'select',
		'choices' => $font_choices,
	) );

	/* ---------------------------------------------------------------
	 * 3. Header
	 * ------------------------------------------------------------- */
	$wp_customize->add_section( 'kp_header', array(
		'title' => __( 'Header & Top Bar', 'kannada-planet' ),
		'panel' => 'kp_theme_options',
	) );

	$wp_customize->add_setting( 'kp_show_topbar', array(
		'default'           => true,
		'sanitize_callback' => 'kp_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'kp_show_topbar', array(
		'label'   => __( 'Show top utility bar (date + trending)', 'kannada-planet' ),
		'section' => 'kp_header',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'kp_trending_label', array(
		'default'           => __( 'Trending', 'kannada-planet' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kp_trending_label', array(
		'label'   => __( 'Trending label', 'kannada-planet' ),
		'section' => 'kp_header',
		'type'    => 'text',
	) );

	// Two header CTA buttons.
	$ctas = array(
		'kp_cta1' => array( __( 'Support Us', 'kannada-planet' ), '#' ),
		'kp_cta2' => array( __( 'Subscribe', 'kannada-planet' ), '#' ),
	);
	foreach ( $ctas as $id => $d ) {
		$wp_customize->add_setting( $id . '_label', array( 'default' => $d[0], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id . '_label', array(
			'label'   => sprintf( __( 'Button %s — label', 'kannada-planet' ), str_replace( 'kp_cta', '', $id ) ),
			'section' => 'kp_header', 'type' => 'text',
		) );
		$wp_customize->add_setting( $id . '_url', array( 'default' => $d[1], 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( $id . '_url', array(
			'label'   => sprintf( __( 'Button %s — URL', 'kannada-planet' ), str_replace( 'kp_cta', '', $id ) ),
			'section' => 'kp_header', 'type' => 'url',
		) );
	}

	/* ---------------------------------------------------------------
	 * 4. Breaking ticker
	 * ------------------------------------------------------------- */
	$wp_customize->add_section( 'kp_ticker', array(
		'title' => __( 'Breaking News Ticker', 'kannada-planet' ),
		'panel' => 'kp_theme_options',
	) );

	$wp_customize->add_setting( 'kp_ticker_mode', array(
		'default'           => 'latest',
		'sanitize_callback' => 'kp_sanitize_choices_factory',
	) );
	$wp_customize->add_control( 'kp_ticker_mode', array(
		'label'   => __( 'Ticker source', 'kannada-planet' ),
		'section' => 'kp_ticker',
		'type'    => 'radio',
		'choices' => array(
			'latest' => __( 'Latest posts (automatic)', 'kannada-planet' ),
			'custom' => __( 'Custom lines (below)', 'kannada-planet' ),
		),
	) );

	$wp_customize->add_setting( 'kp_ticker_text', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'kp_ticker_text', array(
		'label'       => __( 'Custom ticker lines', 'kannada-planet' ),
		'description' => __( 'One headline per line.', 'kannada-planet' ),
		'section'     => 'kp_ticker',
		'type'        => 'textarea',
	) );

	$wp_customize->add_setting( 'kp_ticker_flag', array(
		'default'           => __( 'Breaking', 'kannada-planet' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kp_ticker_flag', array(
		'label'   => __( 'Ticker label', 'kannada-planet' ),
		'section' => 'kp_ticker',
		'type'    => 'text',
	) );

	/* ---------------------------------------------------------------
	 * 5. Social links
	 * ------------------------------------------------------------- */
	$wp_customize->add_section( 'kp_social', array(
		'title' => __( 'Social Links', 'kannada-planet' ),
		'panel' => 'kp_theme_options',
	) );
	foreach ( array( 'facebook' => 'Facebook', 'twitter' => 'X / Twitter', 'youtube' => 'YouTube', 'instagram' => 'Instagram', 'whatsapp' => 'WhatsApp' ) as $k => $label ) {
		$wp_customize->add_setting( 'kp_social_' . $k, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'kp_social_' . $k, array(
			'label'   => $label,
			'section' => 'kp_social',
			'type'    => 'url',
		) );
	}

	/* ---------------------------------------------------------------
	 * 6. Footer
	 * ------------------------------------------------------------- */
	$wp_customize->add_section( 'kp_footer', array(
		'title' => __( 'Footer', 'kannada-planet' ),
		'panel' => 'kp_theme_options',
	) );

	$wp_customize->add_setting( 'kp_footer_about', array(
		'default'           => __( 'Kannadigara suddi jagattu — Karnataka, Bharata and the world, in Kannada.', 'kannada-planet' ),
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kp_footer_about', array(
		'label'   => __( 'Footer about text', 'kannada-planet' ),
		'section' => 'kp_footer',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'kp_footer_copy', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kp_footer_copy', array(
		'label'       => __( 'Copyright text', 'kannada-planet' ),
		'description' => __( 'Leave blank to use “© {year} {site name}”.', 'kannada-planet' ),
		'section'     => 'kp_footer',
		'type'        => 'text',
	) );
}
add_action( 'customize_register', 'kp_customize_register' );

/* ---------------------------------------------------------------
 * Sanitizers
 * ------------------------------------------------------------- */
function kp_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Generic select/radio sanitizer: only allow values offered by the control.
 */
function kp_sanitize_choices_factory( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	if ( $control && isset( $control->choices[ $value ] ) ) {
		return $value;
	}
	return $setting->default;
}

/* ---------------------------------------------------------------
 * Live preview JS for title/description/copyright
 * ------------------------------------------------------------- */
function kp_customize_preview_js() {
	wp_enqueue_script( 'kp-customize-preview', get_theme_file_uri( '/assets/js/customize-preview.js' ), array( 'customize-preview', 'jquery' ), KP_VERSION, true );
}
add_action( 'customize_preview_init', 'kp_customize_preview_js' );
