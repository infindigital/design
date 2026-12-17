<?php
/**
 * Site footer.
 *
 * @package KannadaPlanet
 */

$kp_logo = has_custom_logo()
	? wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'brand-logo', 'alt' => get_bloginfo( 'name' ) ) )
	: '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="brand-logo" width="300" height="46" />';
$kp_news = kp_opt( 'kp_newsletter_url' );
?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<div class="brand"><span class="brand-logo-wrap"><?php echo $kp_logo; // phpcs:ignore WordPress.Security.EscapeOutput ?></span></div>
			<p><?php echo esc_html( kp_opt( 'kp_footer_about' ) ); ?></p>
			<?php kp_social_links(); ?>
			<?php if ( kp_link( 'kp_subscribe_url' ) || kp_link( 'kp_support_url' ) ) : ?>
				<div class="footer-cta">
					<?php if ( kp_link( 'kp_subscribe_url' ) ) : ?>
						<a href="<?php echo esc_url( kp_link( 'kp_subscribe_url' ) ); ?>" class="btn btn-solid"><?php esc_html_e( 'Become a Subscriber', 'kannadaplanet' ); ?></a>
					<?php endif; ?>
					<?php if ( kp_link( 'kp_support_url' ) ) : ?>
						<a href="<?php echo esc_url( kp_link( 'kp_support_url' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Support Us', 'kannadaplanet' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="footer-col">
			<h4><?php esc_html_e( 'Desks & Formats', 'kannadaplanet' ); ?></h4>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul>';
				foreach ( get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 6 ) ) as $c ) {
					echo '<li><a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
		</div>

		<div class="footer-col newsletter">
			<h4><?php esc_html_e( 'The Dispatch Newsletter', 'kannadaplanet' ); ?></h4>
			<p><?php esc_html_e( 'Uncensored, ad-free journalism in your inbox every morning.', 'kannadaplanet' ); ?></p>
			<?php get_template_part( 'template-parts/newsletter-form', null, array( 'button' => __( 'Subscribe', 'kannadaplanet' ), 'placeholder' => __( 'Enter your email', 'kannadaplanet' ) ) ); ?>
			<?php if ( kp_opt( 'kp_ios_url' ) || kp_opt( 'kp_android_url' ) ) : ?>
				<div class="apps">
					<span class="apps-label"><?php esc_html_e( 'Download App', 'kannadaplanet' ); ?></span>
					<div>
						<?php if ( kp_opt( 'kp_ios_url' ) ) : ?>
							<a class="app-btn" href="<?php echo esc_url( kp_opt( 'kp_ios_url' ) ); ?>"><span class="material-symbols-outlined">phone_iphone</span> iOS</a>
						<?php endif; ?>
						<?php if ( kp_opt( 'kp_android_url' ) ) : ?>
							<a class="app-btn" href="<?php echo esc_url( kp_opt( 'kp_android_url' ) ); ?>"><span class="material-symbols-outlined">android</span> Android</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="wrap footer-base">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'kannadaplanet' ); ?></span>
		<div class="footer-legal">
			<?php
			$kp_legal = array();
			$kp_locs  = get_nav_menu_locations();
			if ( ! empty( $kp_locs['legal'] ) ) {
				foreach ( (array) wp_get_nav_menu_items( $kp_locs['legal'] ) as $it ) {
					$kp_legal[] = '<a href="' . esc_url( $it->url ) . '">' . esc_html( $it->title ) . '</a>';
				}
			} elseif ( get_privacy_policy_url() ) {
				$kp_legal[] = '<a href="' . esc_url( get_privacy_policy_url() ) . '">' . esc_html__( 'Privacy', 'kannadaplanet' ) . '</a>';
			}
			echo implode( '<span>•</span>', $kp_legal ); // phpcs:ignore WordPress.Security.EscapeOutput
			?>
		</div>
	</div>
</footer>

<button class="to-top" id="toTop" aria-label="<?php esc_attr_e( 'Back to top', 'kannadaplanet' ); ?>">
	<span class="material-symbols-outlined">arrow_upward</span>
</button>

<?php wp_footer(); ?>
</body>
</html>
