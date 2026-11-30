<?php
/**
 * Template helper functions.
 *
 * @package Kannada_Planet
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

/**
 * Return a CSS value for the `--img` custom property:
 * the post's featured image, or a deterministic brand gradient.
 */
function kp_img_var( $post_id = null, $size = 'kp-card' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return "url('" . esc_url( $url ) . "')";
		}
	}
	return kp_gradient( (int) $post_id );
}

/**
 * Deterministic brand gradient used as an image fallback.
 */
function kp_gradient( $seed = 0 ) {
	$palettes = array(
		array( '#1b3a6b', '#2f6fd0' ),
		array( '#1f7a52', '#49b07e' ),
		array( '#8d2bb0', '#c74fe6' ),
		array( '#c7560f', '#f4972f' ),
		array( '#0f7a8d', '#38b4c7' ),
		array( '#e6322b', '#f4772f' ),
		array( '#4a4fb0', '#7b82e0' ),
		array( '#30241a', '#6b513a' ),
	);
	$p = $palettes[ absint( $seed ) % count( $palettes ) ];
	return 'linear-gradient(135deg,' . $p[0] . ',' . $p[1] . ')';
}

/**
 * First category name for the current post (used as the "tag" label).
 */
function kp_primary_category( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$cats    = get_the_category( $post_id );
	if ( ! empty( $cats ) ) {
		return $cats[0];
	}
	return null;
}

function kp_category_label( $post_id = null ) {
	$cat = kp_primary_category( $post_id );
	if ( $cat ) {
		return '<a class="kp-cat-link" href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
	}
	return '';
}

/**
 * Author initials for the avatar chip.
 */
function kp_author_initials( $name = '' ) {
	$name  = $name ? $name : get_the_author();
	$parts = preg_split( '/\s+/', trim( wp_strip_all_tags( $name ) ) );
	$ini   = '';
	foreach ( $parts as $p ) {
		if ( $p !== '' ) {
			$ini .= function_exists( 'mb_substr' ) ? mb_substr( $p, 0, 1 ) : substr( $p, 0, 1 );
		}
		if ( strlen( $ini ) >= 2 ) {
			break;
		}
	}
	return $ini ? $ini : 'KP';
}

/**
 * Compact "Author • relative date" meta line.
 */
function kp_entry_meta() {
	$author = get_the_author();
	echo '<span class="author">' . esc_html( $author ) . '</span><span>' . esc_html( get_the_date() ) . '</span>';
}

/**
 * Rough reading time in minutes for the current/given post.
 */
function kp_reading_time( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$content = get_post_field( 'post_content', $post_id );
	$words   = str_word_count( wp_strip_all_tags( (string) $content ) );
	$mins    = max( 1, (int) ceil( $words / 200 ) );
	return $mins;
}

/**
 * Social links from the Customizer, rendered as an icon row.
 */
function kp_social_links( $class = 'footer-social' ) {
	$networks = array(
		'facebook'  => array( 'label' => 'Facebook',  'icon' => 'M13 10h3l.5-3H13V5.5c0-.9.3-1.5 1.6-1.5H17V1.3C16.6 1.2 15.5 1 14.3 1 11.7 1 10 2.6 10 5.3V7H7v3h3v9h3v-9z' ),
		'twitter'   => array( 'label' => 'X',         'icon' => 'M17.5 3h3l-6.6 7.5L22 21h-6l-4.3-5.6L6.7 21H3.6l7-8L2.4 3h6.1l3.9 5.1L17.5 3zm-1 16h1.7L7.6 4.8H5.8L16.5 19z' ),
		'youtube'   => array( 'label' => 'YouTube',   'icon' => 'M23 12s0-3-.4-4.4a2.6 2.6 0 0 0-1.8-1.8C19.3 5.4 12 5.4 12 5.4s-7.3 0-8.8.4A2.6 2.6 0 0 0 1.4 7.6C1 9 1 12 1 12s0 3 .4 4.4a2.6 2.6 0 0 0 1.8 1.8c1.5.4 8.8.4 8.8.4s7.3 0 8.8-.4a2.6 2.6 0 0 0 1.8-1.8C23 15 23 12 23 12zM9.8 15.3V8.7l5.7 3.3-5.7 3.3z' ),
		'instagram' => array( 'label' => 'Instagram', 'icon' => 'M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.3 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.4 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .4-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.3-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.4-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.4 2.2-.4C8.4 2.2 8.8 2.2 12 2.2zM12 6.9A5.1 5.1 0 1 0 17.1 12 5.1 5.1 0 0 0 12 6.9zm0 8.4A3.3 3.3 0 1 1 15.3 12 3.3 3.3 0 0 1 12 15.3zm5.3-8.6a1.2 1.2 0 1 0 1.2 1.2 1.2 1.2 0 0 0-1.2-1.2z' ),
		'whatsapp'  => array( 'label' => 'WhatsApp',  'icon' => 'M12 2a10 10 0 0 0-8.5 15.3L2 22l4.8-1.3A10 10 0 1 0 12 2zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.8.8.8-2.8-.2-.3A8 8 0 1 1 12 20z' ),
	);

	$out = '';
	foreach ( $networks as $key => $meta ) {
		$url = kp_mod( 'kp_social_' . $key, '' );
		if ( $url ) {
			$out .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $meta['label'] ) . '">'
				. '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="' . esc_attr( $meta['icon'] ) . '"/></svg></a>';
		}
	}
	if ( $out ) {
		echo '<div class="' . esc_attr( $class ) . '">' . $out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Breaking-news ticker lines: either custom text (one per line) or latest posts.
 */
function kp_ticker_lines() {
	$mode = kp_mod( 'kp_ticker_mode', 'latest' );
	$lines = array();

	if ( 'custom' === $mode ) {
		$raw = kp_mod( 'kp_ticker_text', '' );
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $raw ) as $l ) {
			$l = trim( $l );
			if ( $l !== '' ) {
				$lines[] = $l;
			}
		}
	}

	if ( empty( $lines ) ) {
		$q = new WP_Query( array(
			'posts_per_page'      => 6,
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => true,
			'post_status'         => 'publish',
		) );
		while ( $q->have_posts() ) {
			$q->the_post();
			$lines[] = get_the_title();
		}
		wp_reset_postdata();
	}

	return $lines;
}

/**
 * Primary menu fallback — shown until the user assigns a menu.
 * Lists Home + top-level categories so the nav is never empty.
 */
function kp_primary_menu_fallback() {
	echo '<ul id="mainNav" class="main-nav">';
	echo '<li class="' . ( is_front_page() ? 'current-menu-item' : '' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'kannada-planet' ) . '</a></li>';
	$cats = get_categories( array( 'number' => 6, 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true ) );
	foreach ( $cats as $cat ) {
		echo '<li><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Numbered pagination styled as the theme's pager.
 */
function kp_pagination() {
	$links = paginate_links( array(
		'type'      => 'array',
		'prev_text' => '<span class="material-symbols-outlined">chevron_left</span>',
		'next_text' => '<span class="material-symbols-outlined">chevron_right</span>',
	) );
	if ( empty( $links ) ) {
		return;
	}
	echo '<nav class="kp-pager" aria-label="' . esc_attr__( 'Posts', 'kannada-planet' ) . '">';
	foreach ( $links as $link ) {
		echo wp_kses_post( str_replace( array( 'page-numbers current', 'page-numbers' ), array( 'pager-item current', 'pager-item' ), $link ) );
	}
	echo '</nav>';
}
