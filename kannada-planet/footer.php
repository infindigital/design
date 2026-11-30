<?php
/**
 * Footer template.
 *
 * @package Kannada_Planet
 */
?>
<footer class="site-footer">
	<div class="wrap footer-grid">
		<div class="footer-brand">
			<div class="brand">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
						<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo.webp' ) ); ?>" class="custom-logo" width="300" height="46" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
					</a>
					<?php
				}
				?>
			</div>
			<?php if ( $kp_about = get_theme_mod( 'kp_footer_about' ) ) : ?>
				<p><?php echo wp_kses_post( $kp_about ); ?></p>
			<?php endif; ?>
			<?php kp_social_links( 'footer-social' ); ?>
		</div>

		<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
			<?php for ( $kp_i = 1; $kp_i <= 3; $kp_i++ ) : ?>
				<?php if ( is_active_sidebar( 'footer-' . $kp_i ) ) : ?>
					<div class="footer-col">
						<?php dynamic_sidebar( 'footer-' . $kp_i ); ?>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		<?php else : ?>
			<div class="footer-col">
				<h4><?php esc_html_e( 'Sections', 'kannada-planet' ); ?></h4>
				<ul>
					<?php wp_list_categories( array( 'title_li' => '', 'number' => 6, 'orderby' => 'count', 'order' => 'DESC' ) ); ?>
				</ul>
			</div>
			<div class="footer-col newsletter">
				<h4><?php esc_html_e( 'Newsletter', 'kannada-planet' ); ?></h4>
				<p><?php esc_html_e( 'Top stories in your inbox every morning.', 'kannada-planet' ); ?></p>
				<form class="news-form" data-ok="<?php esc_attr_e( 'Subscribed. Thank you!', 'kannada-planet' ); ?>" data-err="<?php esc_attr_e( 'Please enter a valid email.', 'kannada-planet' ); ?>">
					<input type="email" placeholder="<?php esc_attr_e( 'Enter your email', 'kannada-planet' ); ?>" required aria-label="<?php esc_attr_e( 'Email', 'kannada-planet' ); ?>" />
					<button type="submit" class="btn btn-solid"><?php esc_html_e( 'Subscribe', 'kannada-planet' ); ?></button>
				</form>
				<p class="news-msg" role="status"></p>
			</div>
		<?php endif; ?>
	</div>

	<div class="wrap footer-base">
		<span class="kp-copy">
			<?php
			$kp_copy = get_theme_mod( 'kp_footer_copy' );
			if ( $kp_copy ) {
				echo wp_kses_post( $kp_copy );
			} else {
				/* translators: 1: year, 2: site name */
				echo esc_html( sprintf( __( '© %1$s %2$s. All rights reserved.', 'kannada-planet' ), date_i18n( 'Y' ), get_bloginfo( 'name' ) ) );
			}
			?>
		</span>
		<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Footer', 'kannada-planet' ); ?>">
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'depth'          => 1,
				) );
			} else {
				echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'kannada-planet' ) . '</a>';
			}
			?>
		</nav>
	</div>
</footer>

<button class="to-top" id="toTop" aria-label="<?php esc_attr_e( 'Back to top', 'kannada-planet' ); ?>">
	<span class="material-symbols-outlined">arrow_upward</span>
</button>

<?php wp_footer(); ?>
</body>
</html>
