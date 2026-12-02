<?php
/**
 * KannadaPlanet theme functions.
 *
 * @package KannadaPlanet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KP_VERSION', '1.4.0' );

/* Number of main-category slots on the homepage. */
define( 'KP_MAIN_CAT_SLOTS', 7 );

/* ------------------------------------------------------------
 * Setup
 * ---------------------------------------------------------- */
function kp_setup() {
	load_theme_textdomain( 'kannadaplanet', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 46,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'kp-lead', 1200, 800, true );
	add_image_size( 'kp-card', 800, 500, true );
	add_image_size( 'kp-thumb', 240, 240, true );

	register_nav_menus(
		array(
			'primary'  => __( 'Primary navigation', 'kannadaplanet' ),
			'trending' => __( 'Trending links (top bar)', 'kannadaplanet' ),
			'footer'   => __( 'Footer: Desks & Formats', 'kannadaplanet' ),
			'legal'    => __( 'Footer: legal links', 'kannadaplanet' ),
		)
	);
}
add_action( 'after_setup_theme', 'kp_setup' );

function kp_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'kp_content_width', 0 );

/* ------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------- */
function kp_assets() {
	wp_enqueue_style(
		'kp-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400&family=Noto+Sans+Kannada:wght@400;500;600;700;800&family=Noto+Serif+Kannada:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'kp-main', get_template_directory_uri() . '/assets/css/main.css', array( 'kp-fonts' ), KP_VERSION );
	wp_enqueue_style( 'kp-style', get_stylesheet_uri(), array( 'kp-main' ), KP_VERSION );

	wp_enqueue_script( 'kp-main', get_template_directory_uri() . '/assets/js/main.js', array(), KP_VERSION, true );
	wp_localize_script(
		'kp-main',
		'kpTheme',
		array(
			'ticker'           => kp_ticker_lines(),
			'newsletterThanks' => __( 'Thank you for subscribing!', 'kannadaplanet' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'kp_assets' );

function kp_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'kp_resource_hints', 10, 2 );

/* Apply the saved dark/light choice before paint to avoid a flash. */
function kp_theme_preload() {
	echo "<script>try{var t=localStorage.getItem('theme');if(t){document.documentElement.setAttribute('data-theme',t);}}catch(e){}</script>\n";
}
add_action( 'wp_head', 'kp_theme_preload', 1 );

/* ------------------------------------------------------------
 * Widgets
 * ---------------------------------------------------------- */
function kp_widgets() {
	register_sidebar(
		array(
			'name'          => __( 'Archive sidebar', 'kannadaplanet' ),
			'id'            => 'sidebar-archive',
			'description'   => __( 'Extra blocks under "Most Read" on category, tag and search pages.', 'kannadaplanet' ),
			'before_widget' => '<div id="%1$s" class="sidebar-block widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'kp_widgets' );

/* ------------------------------------------------------------
 * Customizer
 * ---------------------------------------------------------- */
function kp_defaults() {
	return array(
		'kp_ticker'           => '',
		'kp_ticker_meta'      => __( 'Ad-free journalism', 'kannadaplanet' ),
		'kp_support_url'      => '#support',
		'kp_subscribe_url'    => '#subscribe',
		'kp_show_campaign'    => 1,
		'kp_campaign_title'   => __( 'Are you a Free Thinker?', 'kannadaplanet' ),
		'kp_campaign_url'     => '#',
		'kp_show_support'     => 1,
		'kp_tier_name'        => __( 'Standard Pass', 'kannadaplanet' ),
		'kp_tier_price'       => '₹300',
		'kp_show_crowdfund'   => 1,
		'kp_crowd_title'      => __( 'Project #42: Tracking Corporate Defaulters & Bank Write-Offs', 'kannadaplanet' ),
		'kp_crowd_text'       => __( 'Our forensic finance team is auditing 12 state-level insolvency settlements. Help us complete six months of corporate-filing investigations.', 'kannadaplanet' ),
		'kp_crowd_raised'     => '₹3,33,000',
		'kp_crowd_percent'    => 74,
		'kp_crowd_url'        => '#',
		'kp_cat_lead'         => 0,
		'kp_cat_rail'         => 0,
		'kp_cat_grid'         => 0,
		'kp_cat_col1'         => 0,
		'kp_cat_col2'         => 0,
		'kp_cat_col3'         => 0,
		'kp_main_cat_1'       => 0,
		'kp_main_cat_2'       => 0,
		'kp_main_cat_3'       => 0,
		'kp_main_cat_4'       => 0,
		'kp_main_cat_5'       => 0,
		'kp_main_cat_6'       => 0,
		'kp_main_cat_7'       => 0,
		'kp_newsletter_url'   => '',
		'kp_footer_about'     => __( 'When the public pays, the public is served. Independent media empowers democracy with fearless, verified reporting.', 'kannadaplanet' ),
		'kp_ios_url'          => '',
		'kp_android_url'      => '',
	);
}

function kp_opt( $key ) {
	$d = kp_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function kp_customize( $wp_customize ) {
	$d = kp_defaults();

	$wp_customize->add_panel( 'kp_panel', array( 'title' => __( 'KannadaPlanet', 'kannadaplanet' ), 'priority' => 30 ) );

	$sections = array(
		'kp_header'   => __( 'Header & ticker', 'kannadaplanet' ),
		'kp_main_cats' => __( 'Homepage: main categories', 'kannadaplanet' ),
		'kp_sections' => __( 'Homepage sections: categories', 'kannadaplanet' ),
		'kp_home'     => __( 'Homepage blocks', 'kannadaplanet' ),
		'kp_footer'   => __( 'Footer & newsletter', 'kannadaplanet' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'kp_panel' ) );
	}

	$fields = array(
		// key, section, label, type
		array( 'kp_ticker', 'kp_header', __( 'Breaking ticker lines (one per line). Leave empty to show latest headlines.', 'kannadaplanet' ), 'textarea' ),
		array( 'kp_ticker_meta', 'kp_header', __( 'Ticker right-hand label', 'kannadaplanet' ), 'text' ),
		array( 'kp_support_url', 'kp_header', __( '"Support Us" link', 'kannadaplanet' ), 'url' ),
		array( 'kp_subscribe_url', 'kp_header', __( '"Subscribe" link', 'kannadaplanet' ), 'url' ),
		array( 'kp_show_campaign', 'kp_home', __( 'Show merch/campaign box', 'kannadaplanet' ), 'checkbox' ),
		array( 'kp_campaign_title', 'kp_home', __( 'Campaign headline', 'kannadaplanet' ), 'text' ),
		array( 'kp_campaign_url', 'kp_home', __( 'Campaign button link', 'kannadaplanet' ), 'url' ),
		array( 'kp_show_support', 'kp_home', __( 'Show "Support Independent Media" block', 'kannadaplanet' ), 'checkbox' ),
		array( 'kp_tier_name', 'kp_home', __( 'Subscription tier name', 'kannadaplanet' ), 'text' ),
		array( 'kp_tier_price', 'kp_home', __( 'Subscription price (per month)', 'kannadaplanet' ), 'text' ),
		array( 'kp_show_crowdfund', 'kp_home', __( 'Show crowdfunding banner', 'kannadaplanet' ), 'checkbox' ),
		array( 'kp_crowd_title', 'kp_home', __( 'Crowdfund title', 'kannadaplanet' ), 'text' ),
		array( 'kp_crowd_text', 'kp_home', __( 'Crowdfund text', 'kannadaplanet' ), 'textarea' ),
		array( 'kp_crowd_raised', 'kp_home', __( 'Amount raised (text)', 'kannadaplanet' ), 'text' ),
		array( 'kp_crowd_percent', 'kp_home', __( 'Percent of target (0–100)', 'kannadaplanet' ), 'number' ),
		array( 'kp_crowd_url', 'kp_home', __( 'Contribute link', 'kannadaplanet' ), 'url' ),
		array( 'kp_footer_about', 'kp_footer', __( 'Footer about text', 'kannadaplanet' ), 'textarea' ),
		array( 'kp_newsletter_url', 'kp_footer', __( 'Newsletter form action URL (e.g. Mailchimp). Empty = demo message only.', 'kannadaplanet' ), 'url' ),
		array( 'kp_ios_url', 'kp_footer', __( 'iOS app link', 'kannadaplanet' ), 'url' ),
		array( 'kp_android_url', 'kp_footer', __( 'Android app link', 'kannadaplanet' ), 'url' ),
	);

	/* One category dropdown per homepage section. */
	$cat_choices = array( 0 => __( '— Latest from all categories —', 'kannadaplanet' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $c ) {
		$cat_choices[ $c->term_id ] = $c->name;
	}
	$col_choices    = $cat_choices;
	$col_choices[0] = __( '— Automatic (biggest categories) —', 'kannadaplanet' );
	$cat_fields     = array(
		'kp_cat_lead' => array( __( 'Lead story (big top story)', 'kannadaplanet' ), $cat_choices ),
		'kp_cat_rail' => array( __( 'Side rail (3 stories next to lead)', 'kannadaplanet' ), $cat_choices ),
		'kp_cat_grid' => array( __( '"Latest Stories" grid', 'kannadaplanet' ), $cat_choices ),
		'kp_cat_col1' => array( __( 'Desk column 1', 'kannadaplanet' ), $col_choices ),
		'kp_cat_col2' => array( __( 'Desk column 2', 'kannadaplanet' ), $col_choices ),
		'kp_cat_col3' => array( __( 'Desk column 3', 'kannadaplanet' ), $col_choices ),
	);
	/* Five main category blocks. */
	$main_choices    = $cat_choices;
	$main_choices[0] = __( '— Not shown —', 'kannadaplanet' );
	$wp_customize->get_section( 'kp_main_cats' )->description = __( 'Pick up to seven categories. Each one gets its own block on the homepage (category name with its latest story and 6 more headlines, side by side in columns), shown in this order. Leave a slot as "Not shown" to hide it.', 'kannadaplanet' );
	for ( $n = 1; $n <= KP_MAIN_CAT_SLOTS; $n++ ) {
		$wp_customize->add_setting( 'kp_main_cat_' . $n, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			'kp_main_cat_' . $n,
			array(
				/* translators: %d: slot number 1-5 */
				'label'   => sprintf( __( 'Main category %d', 'kannadaplanet' ), $n ),
				'section' => 'kp_main_cats',
				'type'    => 'select',
				'choices' => $main_choices,
			)
		);
	}

	foreach ( $cat_fields as $key => $cf ) {
		$wp_customize->add_setting( $key, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $cf[0],
				'section' => 'kp_sections',
				'type'    => 'select',
				'choices' => $cf[1],
			)
		);
	}

	foreach ( $fields as $f ) {
		list( $key, $section, $label, $type ) = $f;
		$sanitize = 'sanitize_text_field';
		if ( 'textarea' === $type ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'url' === $type ) {
			$sanitize = 'kp_sanitize_link';
		} elseif ( 'checkbox' === $type ) {
			$sanitize = 'absint';
		} elseif ( 'number' === $type ) {
			$sanitize = 'absint';
		}
		$wp_customize->add_setting( $key, array( 'default' => $d[ $key ], 'sanitize_callback' => $sanitize ) );
		$wp_customize->add_control( $key, array( 'label' => $label, 'section' => $section, 'type' => 'url' === $type ? 'text' : $type ) );
	}
}
add_action( 'customize_register', 'kp_customize' );

/* Accept full URLs and in-page anchors like "#subscribe". */
function kp_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( 0 === strpos( $value, '#' ) ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	return esc_url_raw( $value );
}

/* Anchors such as "#subscribe" point at the homepage when used on inner pages. */
function kp_link( $key ) {
	$v = kp_opt( $key );
	if ( '' === $v ) {
		return '#';
	}
	if ( 0 === strpos( $v, '#' ) && ! is_front_page() ) {
		return home_url( '/' ) . $v;
	}
	return $v;
}

/* ------------------------------------------------------------
 * Helpers used by templates
 * ---------------------------------------------------------- */

/* Gradient placeholders used when a post has no featured image. */
function kp_fallback_gradient( $post_id = 0 ) {
	$g = array(
		'linear-gradient(135deg,#8a2d0e,#c9641f 55%,#e9b27a)',
		'linear-gradient(135deg,#2b3a2a,#5a7a4a)',
		'linear-gradient(135deg,#2c2c3a,#54546b)',
		'linear-gradient(135deg,#3a2740,#7a4f86)',
		'linear-gradient(135deg,#7a4a1f,#caa36b)',
		'linear-gradient(135deg,#2a3344,#53647e)',
		'linear-gradient(135deg,#20323a,#3e6a74)',
	);
	$post_id = $post_id ? $post_id : get_the_ID();
	return $g[ absint( $post_id ) % count( $g ) ];
}

/* style="--img:…" attribute value for card media. */
function kp_img_style( $size = 'kp-card', $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$url     = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, $size ) : '';
	$val     = $url ? 'url(' . esc_url( $url ) . ')' : kp_fallback_gradient( $post_id );
	return '--img:' . $val;
}

function kp_primary_category( $post_id = 0 ) {
	$cats = get_the_category( $post_id ? $post_id : get_the_ID() );
	if ( empty( $cats ) ) {
		return null;
	}
	foreach ( $cats as $c ) {
		if ( 'uncategorized' !== $c->slug ) {
			return $c;
		}
	}
	return $cats[0];
}

function kp_cat_name( $post_id = 0 ) {
	$c = kp_primary_category( $post_id );
	return $c ? $c->name : __( 'News', 'kannadaplanet' );
}

function kp_reading_time( $post_id = 0 ) {
	$content = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	$words   = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $content ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function kp_initials( $name ) {
	$parts = preg_split( '/\s+/u', trim( (string) $name ), -1, PREG_SPLIT_NO_EMPTY );
	$out   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $p ) {
		$out .= mb_strtoupper( mb_substr( $p, 0, 1 ) );
	}
	return $out ? $out : '•';
}

function kp_time_ago( $post_id = 0 ) {
	$t = get_post_time( 'U', true, $post_id ? $post_id : get_the_ID() );
	if ( time() - $t < DAY_IN_SECONDS * 2 ) {
		/* translators: %s: human time difference, e.g. "4 hours" */
		return sprintf( __( '%s ago', 'kannadaplanet' ), human_time_diff( $t, time() ) );
	}
	return get_the_date( '', $post_id ? $post_id : get_the_ID() );
}

function kp_excerpt( $words = 26, $post_id = 0 ) {
	return wp_trim_words( get_the_excerpt( $post_id ? $post_id : get_the_ID() ), $words, '…' );
}

/* Ticker lines: Customizer text, else latest 5 headlines. */
function kp_ticker_lines() {
	$raw = trim( (string) kp_opt( 'kp_ticker' ) );
	if ( '' !== $raw ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $raw ) ) ) );
	}
	$posts = get_posts( array( 'numberposts' => 5, 'fields' => 'ids', 'ignore_sticky_posts' => true ) );
	return array_map(
		static function ( $id ) {
			return wp_strip_all_tags( get_the_title( $id ) );
		},
		$posts
	);
}

/* The three homepage desk columns: chosen in the Customizer, gaps filled with the biggest categories. */
function kp_column_categories() {
	$chosen = array();
	foreach ( array( 'kp_cat_col1', 'kp_cat_col2', 'kp_cat_col3' ) as $key ) {
		$t        = absint( kp_opt( $key ) ) ? get_category( absint( kp_opt( $key ) ) ) : null;
		$chosen[] = ( $t && ! is_wp_error( $t ) ) ? $t : null;
	}
	$used = array_filter( wp_list_pluck( array_filter( $chosen ), 'term_id' ) );
	$auto = get_categories(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'number'     => 6,
			'exclude'    => array_merge( $used, array( (int) get_option( 'default_category' ) ) ),
		)
	);
	foreach ( $chosen as $i => $c ) {
		if ( ! $c && $auto ) {
			$chosen[ $i ] = array_shift( $auto );
		}
	}
	return array_values( array_filter( $chosen ) );
}

/* The main homepage categories (up to KP_MAIN_CAT_SLOTS), in slot order, skipping empty slots. */
function kp_main_categories() {
	$out = array();
	for ( $n = 1; $n <= KP_MAIN_CAT_SLOTS; $n++ ) {
		$id = absint( kp_opt( 'kp_main_cat_' . $n ) );
		$t  = $id ? get_category( $id ) : null;
		if ( $t && ! is_wp_error( $t ) && ! isset( $out[ $t->term_id ] ) ) {
			$out[ $t->term_id ] = $t;
		}
	}
	return array_values( $out );
}

/* Category ID chosen for a homepage section (0 = all). */
function kp_section_cat( $key ) {
	$id = absint( kp_opt( $key ) );
	return ( $id && get_category( $id ) ) ? $id : 0;
}

/* Fallback menu when no "Primary" menu is assigned: top categories. */
function kp_primary_menu_fallback() {
	echo '<a href="' . esc_url( home_url( '/' ) ) . '"' . ( is_front_page() ? ' class="active"' : '' ) . '>' . esc_html__( 'Home', 'kannadaplanet' ) . '</a>';
	$cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 6, 'hide_empty' => true ) );
	foreach ( $cats as $c ) {
		$active = is_category( $c->term_id ) ? ' class="active"' : '';
		echo '<a href="' . esc_url( get_category_link( $c ) ) . '"' . $active . '>' . esc_html( $c->name ) . '</a>';
	}
}

/* Print menu items as bare links (the original design uses <a> directly inside .main-nav). */
function kp_menu_links( $location, $fallback = null ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'depth'          => 1,
				'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
			)
		);
		return true;
	}
	if ( $fallback ) {
		call_user_func( $fallback );
	}
	return false;
}

/* Archive sorting via ?kp_sort=new|old|discussed */
function kp_archive_sort( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! ( $q->is_archive() || $q->is_search() ) ) {
		return;
	}
	$sort = isset( $_GET['kp_sort'] ) ? sanitize_key( wp_unslash( $_GET['kp_sort'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'old' === $sort ) {
		$q->set( 'order', 'ASC' );
	} elseif ( 'discussed' === $sort ) {
		$q->set( 'orderby', 'comment_count' );
	}
}
add_action( 'pre_get_posts', 'kp_archive_sort' );

function kp_pagination() {
	the_posts_pagination(
		array(
			'class'     => 'kp-pagination',
			'mid_size'  => 1,
			'prev_text' => '<span class="material-symbols-outlined" aria-hidden="true">chevron_left</span><span class="screen-reader-text">' . esc_html__( 'Previous', 'kannadaplanet' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next', 'kannadaplanet' ) . '</span><span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>',
		)
	);
}

/* Excerpt length & more */
add_filter( 'excerpt_length', static function () { return 40; } );
add_filter( 'excerpt_more', static function () { return '…'; } );
