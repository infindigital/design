<?php
/**
 * Footer social links and ad slots.
 *
 * @package KannadaPlanet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ------------------------------------------------------------
 * Social networks
 * ---------------------------------------------------------- */
function kp_social_networks() {
	return array(
		'facebook'  => array(
			'label' => 'Facebook',
			'svg'   => '<path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v9h4v-9h3l1-4h-4V9c0-.6.4-1 1-1z"/>',
		),
		'x'         => array(
			'label' => 'X (Twitter)',
			'svg'   => '<path d="M17.75 3h3.07l-6.7 7.66L22 21h-6.17l-4.83-6.32L5.47 21H2.4l7.17-8.2L2 3h6.33l4.36 5.77L17.75 3zm-1.08 16.2h1.7L7.4 4.7H5.58l11.09 14.5z"/>',
		),
		'instagram' => array(
			'label' => 'Instagram',
			'svg'   => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.4" cy="6.6" r="1.3"/>',
		),
		'youtube'   => array(
			'label' => 'YouTube',
			'svg'   => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3L10 15z"/>',
		),
		'whatsapp'  => array(
			'label' => 'WhatsApp',
			'svg'   => '<path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.3-.4.8-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.8.8-.8 2s.8 2.3 1 2.5c.1.2 1.6 2.5 4 3.5 1.5.6 2 .7 2.8.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.4-.4z"/>',
		),
		'telegram'  => array(
			'label' => 'Telegram',
			'svg'   => '<path d="M21.5 3.6 2.9 10.8c-1.3.5-1.2 1.2-.2 1.5l4.8 1.5 1.8 5.6c.2.6.4.8.9.8.4 0 .6-.2.9-.4l2.3-2.2 4.7 3.5c.9.5 1.5.2 1.7-.8l3.1-14.6c.3-1.3-.5-1.9-1.4-1.3zM17.4 7.4l-8.3 7.5-.3 3.4-1.6-4.9 10.2-6.4c.4-.3.5 0 0 .4z"/>',
		),
		'linkedin'  => array(
			'label' => 'LinkedIn',
			'svg'   => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.6c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V21H9z"/>',
		),
	);
}

/* Footer row of social icons (only networks with a link set). */
function kp_social_links() {
	$items = '';
	foreach ( kp_social_networks() as $key => $n ) {
		$url = trim( (string) get_theme_mod( 'kp_social_' . $key, '' ) );
		if ( '' === $url ) {
			continue;
		}
		$items .= sprintf(
			'<a class="kp-social-btn kp-social-%1$s" href="%2$s" target="_blank" rel="noopener me" aria-label="%3$s"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">%4$s</svg></a>',
			esc_attr( $key ),
			esc_url( $url ),
			esc_attr( $n['label'] ),
			$n['svg'] // Fixed theme markup.
		);
	}
	if ( '' === $items ) {
		return;
	}
	echo '<div class="kp-social"><span class="kp-social-label">' . esc_html__( 'Follow us', 'kannadaplanet' ) . '</span><div class="kp-social-list">' . $items . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* ------------------------------------------------------------
 * Ad slots
 * ---------------------------------------------------------- */
function kp_ad_slots() {
	return array(
		'article_top'    => array( __( 'Article: below the main photo', 'kannadaplanet' ), '728 × 90 / responsive' ),
		'article_inline' => array( __( 'Article: inside the story text', 'kannadaplanet' ), '300 × 250 / responsive' ),
		'article_end'    => array( __( 'Article: end of the story', 'kannadaplanet' ), '728 × 90 / responsive' ),
		'sidebar_top'    => array( __( 'Sidebar: top', 'kannadaplanet' ), '300 × 250' ),
		'sidebar_sticky' => array( __( 'Sidebar: bottom (stays in view while scrolling)', 'kannadaplanet' ), '300 × 600' ),
	);
}

/* Ad code may contain <script>; keep it raw only for users allowed to post unfiltered HTML. */
function kp_sanitize_ad_code( $value ) {
	return current_user_can( 'unfiltered_html' ) ? (string) $value : wp_kses_post( $value );
}

/* Print one ad slot. Empty slots show a dashed placeholder to admins only. */
function kp_ad( $slot ) {
	$slots = kp_ad_slots();
	if ( ! isset( $slots[ $slot ] ) ) {
		return;
	}
	$code = trim( (string) get_theme_mod( 'kp_ad_' . $slot, '' ) );
	if ( '' === $code ) {
		if ( current_user_can( 'edit_theme_options' ) || is_customize_preview() ) {
			printf(
				'<div class="kp-ad kp-ad-%1$s kp-ad-empty"><span class="kp-ad-label">%2$s</span><div class="kp-ad-inner"><strong>%3$s</strong><span>%4$s</span><small>%5$s</small></div></div>',
				esc_attr( $slot ),
				esc_html__( 'Advertisement', 'kannadaplanet' ),
				esc_html( $slots[ $slot ][0] ),
				esc_html( $slots[ $slot ][1] ),
				esc_html__( 'Only admins see this. Add ad code in Customize → KannadaPlanet → Ad slots.', 'kannadaplanet' )
			);
		}
		return;
	}
	printf(
		'<div class="kp-ad kp-ad-%1$s"><span class="kp-ad-label">%2$s</span><div class="kp-ad-inner">%3$s</div></div>',
		esc_attr( $slot ),
		esc_html__( 'Advertisement', 'kannadaplanet' ),
		$code // phpcs:ignore WordPress.Security.EscapeOutput -- ad code entered by an admin.
	);
}

function kp_ad_html( $slot ) {
	ob_start();
	kp_ad( $slot );
	return ob_get_clean();
}

/* Insert the inline article ad after paragraph N of the post body. */
function kp_inline_ad( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$ad = kp_ad_html( 'article_inline' );
	if ( '' === $ad ) {
		return $content;
	}
	$after = max( 1, absint( get_theme_mod( 'kp_ad_inline_after', 3 ) ) );
	$parts = explode( '</p>', $content );
	if ( count( $parts ) - 1 <= $after ) {
		return $content . $ad; // Short story: put it at the end of the text.
	}
	$out = '';
	foreach ( $parts as $i => $part ) {
		$out .= $part;
		if ( $i < count( $parts ) - 1 ) {
			$out .= '</p>';
		}
		if ( $i + 1 === $after ) {
			$out .= $ad;
		}
	}
	return $out;
}
add_filter( 'the_content', 'kp_inline_ad', 20 );

/* ------------------------------------------------------------
 * Customizer
 * ---------------------------------------------------------- */
function kp_customize_social_ads( $wp_customize ) {
	$wp_customize->add_section(
		'kp_social',
		array(
			'title'       => __( 'Social media links', 'kannadaplanet' ),
			'panel'       => 'kp_panel',
			'description' => __( 'Paste the full link to each page (e.g. https://facebook.com/yourpage). Empty ones are hidden. For WhatsApp you can use a channel link or https://wa.me/91XXXXXXXXXX.', 'kannadaplanet' ),
		)
	);
	foreach ( kp_social_networks() as $key => $n ) {
		$wp_customize->add_setting( 'kp_social_' . $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( 'kp_social_' . $key, array( 'label' => $n['label'], 'section' => 'kp_social', 'type' => 'url' ) );
	}

	$wp_customize->add_section(
		'kp_ads',
		array(
			'title'       => __( 'Ad slots', 'kannadaplanet' ),
			'panel'       => 'kp_panel',
			'description' => __( 'Paste the ad code (e.g. a Google AdSense ad unit, or an <a><img></a> banner) into each slot. Empty slots are hidden from visitors; logged-in admins see a dashed placeholder showing where the slot is.', 'kannadaplanet' ),
		)
	);
	foreach ( kp_ad_slots() as $slot => $info ) {
		$wp_customize->add_setting( 'kp_ad_' . $slot, array( 'default' => '', 'sanitize_callback' => 'kp_sanitize_ad_code' ) );
		$wp_customize->add_control(
			'kp_ad_' . $slot,
			array(
				/* translators: 1: slot name, 2: suggested size */
				'label'   => sprintf( __( '%1$s (%2$s)', 'kannadaplanet' ), $info[0], $info[1] ),
				'section' => 'kp_ads',
				'type'    => 'textarea',
			)
		);
	}
	$wp_customize->add_setting( 'kp_ad_inline_after', array( 'default' => 3, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'kp_ad_inline_after',
		array(
			'label'       => __( 'Show the "inside the story" ad after paragraph number', 'kannadaplanet' ),
			'section'     => 'kp_ads',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 1, 'max' => 20 ),
		)
	);
}
add_action( 'customize_register', 'kp_customize_social_ads', 20 );
