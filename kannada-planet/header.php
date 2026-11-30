<?php
/**
 * Header template.
 *
 * @package Kannada_Planet
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'kannada-planet' ); ?></a>

<header class="site-header" id="siteHeader">

	<?php if ( get_theme_mod( 'kp_show_topbar', true ) ) : ?>
	<div class="utility-bar">
		<div class="wrap utility-inner">
			<div class="utility-left">
				<span class="util-date" id="todayDate" data-locale="<?php echo esc_attr( str_replace( '_', '-', get_locale() ) ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ) ) ); ?></span>
				<span class="divider" aria-hidden="true"></span>
				<div class="trending">
					<span class="trending-label"><?php echo esc_html( get_theme_mod( 'kp_trending_label', __( 'Trending', 'kannada-planet' ) ) ); ?></span>
					<?php
					$kp_trend = new WP_Query( array(
						'posts_per_page'      => 3,
						'ignore_sticky_posts' => 1,
						'no_found_rows'       => true,
					) );
					$kp_first = true;
					while ( $kp_trend->have_posts() ) :
						$kp_trend->the_post();
						if ( ! $kp_first ) {
							echo '<span class="dot">•</span>';
						}
						$kp_first = false;
						echo '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( wp_trim_words( get_the_title(), 5, '…' ) ) . '</a>';
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
			<div class="utility-right">
				<button class="icon-btn" id="searchToggle" aria-label="<?php esc_attr_e( 'Search', 'kannada-planet' ); ?>">
					<span class="material-symbols-outlined">search</span>
				</button>
				<button class="icon-btn theme-btn" id="themeToggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'kannada-planet' ); ?>" aria-pressed="false">
					<span class="material-symbols-outlined">dark_mode</span>
				</button>
				<?php
				$kp_c1l = get_theme_mod( 'kp_cta1_label', __( 'Support Us', 'kannada-planet' ) );
				$kp_c1u = get_theme_mod( 'kp_cta1_url', '#' );
				$kp_c2l = get_theme_mod( 'kp_cta2_label', __( 'Subscribe', 'kannada-planet' ) );
				$kp_c2u = get_theme_mod( 'kp_cta2_url', '#' );
				if ( $kp_c1l ) : ?>
					<a href="<?php echo esc_url( $kp_c1u ); ?>" class="btn btn-ghost"><?php echo esc_html( $kp_c1l ); ?></a>
				<?php endif;
				if ( $kp_c2l ) : ?>
					<a href="<?php echo esc_url( $kp_c2u ); ?>" class="btn btn-solid"><?php echo esc_html( $kp_c2l ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div class="wrap masthead">
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link brand" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo.webp' ) ); ?>" class="custom-logo" width="300" height="46" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
				</a>
				<?php
			}
			?>
			<span class="screen-reader-text site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></span>
		</div>

		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_id'        => 'mainNav',
			'menu_class'     => 'main-nav',
			'fallback_cb'    => 'kp_primary_menu_fallback',
			'depth'          => 2,
		) );
		?>

		<button class="icon-btn menu-btn" id="menuToggle" aria-label="<?php esc_attr_e( 'Menu', 'kannada-planet' ); ?>" aria-expanded="false" aria-controls="mainNav">
			<span class="material-symbols-outlined">menu</span>
		</button>
	</div>

	<div class="search-drawer" id="searchDrawer" hidden>
		<div class="wrap">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<?php
$kp_lines = kp_ticker_lines();
if ( ! empty( $kp_lines ) ) :
	?>
	<div class="ticker">
		<div class="wrap ticker-inner">
			<span class="ticker-flag"><span class="pulse"></span> <?php echo esc_html( get_theme_mod( 'kp_ticker_flag', __( 'Breaking', 'kannada-planet' ) ) ); ?></span>
			<div class="ticker-track" id="tickerTrack">
				<?php foreach ( $kp_lines as $kp_line ) : ?>
					<span data-line hidden><?php echo esc_html( $kp_line ); ?></span>
				<?php endforeach; ?>
			</div>
			<span class="ticker-meta"><?php bloginfo( 'name' ); ?></span>
		</div>
	</div>
<?php endif; ?>
