<?php
/**
 * Site header.
 *
 * @package KannadaPlanet
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#kp-main"><?php esc_html_e( 'Skip to content', 'kannadaplanet' ); ?></a>

<?php if ( is_single() ) : ?>
	<div class="reading-progress" id="readingProgress"></div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
	<div class="utility-bar">
		<div class="wrap utility-inner">
			<div class="utility-left">
				<span class="util-date" id="todayDate"><?php echo esc_html( date_i18n( get_option( 'date_format' ) ) ); ?></span>
				<span class="divider" aria-hidden="true"></span>
				<div class="trending">
					<span class="trending-label"><?php esc_html_e( 'Trending', 'kannadaplanet' ); ?></span>
					<?php
					$kp_trend = array();
					$kp_locs  = get_nav_menu_locations();
					if ( ! empty( $kp_locs['trending'] ) ) {
						$items = wp_get_nav_menu_items( $kp_locs['trending'] );
						foreach ( (array) $items as $it ) {
							$kp_trend[] = array( $it->url, $it->title );
						}
					} else {
						foreach ( get_tags( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 3 ) ) as $t ) {
							$kp_trend[] = array( get_tag_link( $t ), '#' . $t->name );
						}
					}
					foreach ( array_slice( $kp_trend, 0, 4 ) as $i => $t ) {
						if ( $i ) {
							echo '<span class="dot">•</span>';
						}
						echo '<a href="' . esc_url( $t[0] ) . '">' . esc_html( $t[1] ) . '</a>';
					}
					?>
				</div>
			</div>
			<div class="utility-right">
				<div class="lang-toggle" role="group" aria-label="<?php esc_attr_e( 'Language', 'kannadaplanet' ); ?>">
					<button class="active" data-lang="EN">EN</button>
					<button data-lang="HI">HI</button>
				</div>
				<button class="icon-btn" id="searchToggle" aria-label="<?php esc_attr_e( 'Search', 'kannadaplanet' ); ?>">
					<span class="material-symbols-outlined">search</span>
				</button>
				<button class="icon-btn theme-btn" id="themeToggle" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'kannadaplanet' ); ?>">
					<span class="material-symbols-outlined">dark_mode</span>
				</button>
				<a href="<?php echo esc_url( kp_link( 'kp_support_url' ) ); ?>" class="btn btn-ghost"><?php esc_html_e( 'Support Us', 'kannadaplanet' ); ?></a>
				<a href="<?php echo esc_url( kp_link( 'kp_subscribe_url' ) ); ?>" class="btn btn-solid"><?php esc_html_e( 'Subscribe', 'kannadaplanet' ); ?></a>
			</div>
		</div>
	</div>

	<div class="wrap masthead">
		<div class="brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.webp' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="brand-logo" width="300" height="46" />
				</a>
			<?php endif; ?>
		</div>

		<nav class="main-nav" id="mainNav" aria-label="<?php esc_attr_e( 'Primary', 'kannadaplanet' ); ?>">
			<?php kp_menu_links( 'primary', 'kp_primary_menu_fallback' ); ?>
		</nav>

		<button class="icon-btn menu-btn" id="menuToggle" aria-label="<?php esc_attr_e( 'Menu', 'kannadaplanet' ); ?>" aria-expanded="false">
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
if ( $kp_lines ) :
	?>
	<div class="ticker">
		<div class="wrap ticker-inner">
			<span class="ticker-flag"><span class="pulse"></span> <?php esc_html_e( 'Breaking', 'kannadaplanet' ); ?></span>
			<div class="ticker-track" id="tickerTrack">
				<span><?php echo esc_html( $kp_lines[0] ); ?></span>
			</div>
			<span class="ticker-meta"><?php echo esc_html( kp_opt( 'kp_ticker_meta' ) ); ?></span>
		</div>
	</div>
<?php endif; ?>
