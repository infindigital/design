<?php
/**
 * "Support Independent Media" breakout + subscription tier.
 *
 * @package KannadaPlanet
 */
?>
<section class="support" id="support">
	<div class="support-left">
		<span class="support-eyebrow"><span class="sq"></span> <?php esc_html_e( 'Our Charter', 'kannadaplanet' ); ?></span>
		<h2><?php printf( wp_kses( __( 'Support <span class="hl">Independent</span> Media.', 'kannadaplanet' ), array( 'span' => array( 'class' => array() ) ) ) ); ?></h2>
		<blockquote><?php esc_html_e( '"When the public pays, the public is served. When the advertiser pays, the advertiser is served."', 'kannadaplanet' ); ?></blockquote>
	</div>
	<div class="support-mid">
		<p><?php printf( esc_html__( '%s does not accept government advertisements or corporate subsidies. This guarantees our reporters the freedom to hold the powerful to account without interference.', 'kannadaplanet' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
		<div class="support-badges">
			<span><span class="material-symbols-outlined">verified</span> <?php esc_html_e( '100% Ad-Free', 'kannadaplanet' ); ?></span>
			<span><span class="material-symbols-outlined">lock_open</span> <?php esc_html_e( 'Community Funded', 'kannadaplanet' ); ?></span>
			<span><span class="material-symbols-outlined">balance</span> <?php esc_html_e( 'Public Audited', 'kannadaplanet' ); ?></span>
		</div>
	</div>
	<div class="support-card" id="subscribe">
		<div class="tier-head">
			<span class="tier-name"><?php echo esc_html( kp_opt( 'kp_tier_name' ) ); ?></span>
			<span class="tier-price"><?php echo esc_html( kp_opt( 'kp_tier_price' ) ); ?><small>/<?php esc_html_e( 'mo', 'kannadaplanet' ); ?></small></span>
		</div>
		<p class="tier-dek"><?php esc_html_e( 'Full access to subscriber podcasts, letters and ground dispatches.', 'kannadaplanet' ); ?></p>
		<a href="<?php echo esc_url( kp_opt( 'kp_subscribe_url' ) === '#subscribe' ? '#' : kp_link( 'kp_subscribe_url' ) ); ?>" class="btn btn-solid btn-block"><?php esc_html_e( 'Subscribe Now', 'kannadaplanet' ); ?></a>
		<div class="tier-links">
			<a href="<?php echo esc_url( kp_link( 'kp_support_url' ) ); ?>"><?php esc_html_e( 'Gift a subscription', 'kannadaplanet' ); ?></a><span>•</span><a href="<?php echo esc_url( kp_opt( 'kp_crowd_url' ) ); ?>"><?php esc_html_e( 'Fund a project', 'kannadaplanet' ); ?></a>
		</div>
	</div>
</section>
