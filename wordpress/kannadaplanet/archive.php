<?php
/**
 * Category, tag, author, date archives and search results.
 *
 * @package KannadaPlanet
 */

get_header();

$kp_sort = isset( $_GET['kp_sort'] ) ? sanitize_key( wp_unslash( $_GET['kp_sort'] ) ) : 'new'; // phpcs:ignore WordPress.Security.NonceVerification
$kp_term = get_queried_object();

if ( is_search() ) {
	$kp_eyebrow = __( 'Search', 'kannadaplanet' );
	/* translators: %s: search query */
	$kp_title = sprintf( __( 'Results for “%s”', 'kannadaplanet' ), get_search_query() );
	$kp_desc  = '';
} else {
	$kp_eyebrow = is_category() ? __( 'The Desk', 'kannadaplanet' ) : ( is_tag() ? __( 'Topic', 'kannadaplanet' ) : ( is_author() ? __( 'Reporter', 'kannadaplanet' ) : __( 'Archive', 'kannadaplanet' ) ) );
	$kp_title   = wp_strip_all_tags( get_the_archive_title() );
	if ( is_category() || is_tag() ) {
		$kp_title = single_term_title( '', false );
	} elseif ( is_author() ) {
		$kp_title = get_the_author_meta( 'display_name', get_queried_object_id() );
	}
	$kp_desc = get_the_archive_description();
}
?>
<main class="wrap" id="kp-main">
	<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kannadaplanet' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kannadaplanet' ); ?></a><span class="sep">›</span>
		<?php if ( is_category() && $kp_term && $kp_term->parent ) : ?>
			<?php $kp_parent = get_category( $kp_term->parent ); ?>
			<a href="<?php echo esc_url( get_category_link( $kp_parent ) ); ?>"><?php echo esc_html( $kp_parent->name ); ?></a><span class="sep">›</span>
		<?php endif; ?>
		<span class="current"><?php echo esc_html( $kp_title ); ?></span>
	</nav>

	<section class="cat-hero">
		<span class="cat-hero-eyebrow"><span class="sq"></span> <?php echo esc_html( $kp_eyebrow ); ?></span>
		<h1><?php echo esc_html( $kp_title ); ?></h1>
		<?php if ( $kp_desc ) : ?>
			<?php echo wp_kses_post( wpautop( $kp_desc ) ); ?>
		<?php endif; ?>
		<div class="cat-hero-foot">
			<span class="cat-stat"><b><?php echo esc_html( number_format_i18n( $wp_query->found_posts ) ); ?></b> <?php esc_html_e( 'stories', 'kannadaplanet' ); ?></span>
			<?php if ( is_category() || is_tag() ) : ?>
				<a class="btn btn-solid" href="<?php echo esc_url( get_term_feed_link( $kp_term->term_id, $kp_term->taxonomy ) ); ?>"><span class="material-symbols-outlined">notifications</span> <?php esc_html_e( 'Follow this desk', 'kannadaplanet' ); ?></a>
			<?php endif; ?>
		</div>
	</section>

	<div class="cat-layout">
		<div>
			<div class="filter-bar">
				<div class="filter-tabs" id="filterTabs">
					<?php
					if ( is_category() ) {
						$kp_root = $kp_term->parent ? get_category( $kp_term->parent ) : $kp_term;
						$kp_kids = get_categories( array( 'parent' => $kp_root->term_id, 'hide_empty' => true ) );
						echo '<a class="' . ( $kp_root->term_id === $kp_term->term_id ? 'active' : '' ) . '" href="' . esc_url( get_category_link( $kp_root ) ) . '">' . esc_html__( 'All', 'kannadaplanet' ) . '</a>';
						foreach ( $kp_kids as $kp_k ) {
							$kp_on = $kp_k->term_id === $kp_term->term_id ? 'active' : '';
							echo '<a class="' . esc_attr( $kp_on ) . '" href="' . esc_url( get_category_link( $kp_k ) ) . '">' . esc_html( $kp_k->name ) . '</a>';
						}
					} else {
						echo '<span class="active">' . esc_html__( 'All', 'kannadaplanet' ) . '</span>';
					}
					?>
				</div>
				<label class="sort-select"><?php esc_html_e( 'Sort', 'kannadaplanet' ); ?>
					<select id="sortSelect">
						<option value="new" <?php selected( $kp_sort, 'new' ); ?>><?php esc_html_e( 'Newest', 'kannadaplanet' ); ?></option>
						<option value="old" <?php selected( $kp_sort, 'old' ); ?>><?php esc_html_e( 'Oldest', 'kannadaplanet' ); ?></option>
						<option value="discussed" <?php selected( $kp_sort, 'discussed' ); ?>><?php esc_html_e( 'Most discussed', 'kannadaplanet' ); ?></option>
					</select>
				</label>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="cat-grid" id="catGrid">
					<?php
					$kp_first = ! is_paged();
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/card-cat', null, array( 'featured' => $kp_first ) );
						$kp_first = false;
					endwhile;
					?>
				</div>
				<?php kp_pagination(); ?>
			<?php else : ?>
				<div class="kp-empty">
					<p><?php esc_html_e( 'No stories found here yet.', 'kannadaplanet' ); ?></p>
					<?php get_search_form(); ?>
				</div>
			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
