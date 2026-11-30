<?php
/**
 * The magazine homepage.
 * Used automatically when the site's front page is set to "Latest posts"
 * or a static page. Falls back gracefully when there are few posts.
 *
 * @package Kannada_Planet
 */

get_header();

// Pull the newest posts once; slice them into hero / rail / grid.
$kp_q = new WP_Query( array(
	'posts_per_page'      => 10,
	'post_status'         => 'publish',
	'ignore_sticky_posts' => 0,
	'no_found_rows'       => true,
) );

$kp_ids = array();
while ( $kp_q->have_posts() ) {
	$kp_q->the_post();
	$kp_ids[] = get_the_ID();
}
wp_reset_postdata();

if ( empty( $kp_ids ) ) {
	// No posts yet — show the standard loop message.
	echo '<main id="content" class="wrap"><section class="content-grid"><div class="story-grid">';
	get_template_part( 'template-parts/content', 'none' );
	echo '</div>';
	get_sidebar();
	echo '</section></main>';
	get_footer();
	return;
}

$kp_lead = $kp_ids[0];
$kp_rail = array_slice( $kp_ids, 1, 3 );
$kp_grid = array_slice( $kp_ids, 4, 6 );
?>

<main id="content" class="wrap">

	<!-- ============ HERO ============ -->
	<section class="hero">
		<?php $post = get_post( $kp_lead ); setup_postdata( $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride ?>
		<article class="lead-card">
			<a href="<?php the_permalink(); ?>" class="lead-media" style="--img:<?php echo kp_img_var( $kp_lead, 'kp-wide' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
				<?php $kp_c = kp_primary_category( $kp_lead ); ?>
				<?php if ( $kp_c ) : ?><span class="badge badge-primary"><?php echo esc_html( $kp_c->name ); ?></span><?php endif; ?>
				<span class="badge badge-dark"><span class="material-symbols-outlined">timer</span> <?php echo esc_html( kp_reading_time( $kp_lead ) ); ?> <?php esc_html_e( 'min read', 'kannada-planet' ); ?></span>
			</a>
			<div class="lead-body">
				<?php if ( $kp_c ) : ?><div class="kicker"><span class="kicker-strong"><?php echo esc_html( $kp_c->name ); ?></span></div><?php endif; ?>
				<h1 class="lead-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<p class="lead-dek"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 38, '…' ) ); ?></p>
				<div class="byline-row">
					<div class="byline">
						<span class="avatar"><?php echo esc_html( kp_author_initials() ); ?></span>
						<div>
							<p class="author"><?php the_author(); ?></p>
							<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</article>
		<?php wp_reset_postdata(); ?>

		<?php if ( $kp_rail ) : ?>
		<div class="rail" id="heroRail">
			<?php foreach ( $kp_rail as $kp_id ) :
				$post = get_post( $kp_id ); setup_postdata( $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				$kp_rc = kp_primary_category( $kp_id );
				?>
				<a href="<?php the_permalink(); ?>" class="rail-card reveal">
					<span class="rail-thumb" style="--img:<?php echo kp_img_var( $kp_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>"></span>
					<span class="rail-info">
						<span class="rail-cat"><?php echo $kp_rc ? esc_html( $kp_rc->name ) : ''; ?></span>
						<span class="rail-title"><?php the_title(); ?></span>
						<span class="rail-author"><?php the_author(); ?></span>
					</span>
				</a>
			<?php endforeach; wp_reset_postdata(); ?>
		</div>
		<?php endif; ?>
	</section>

	<?php if ( $kp_grid ) : ?>
	<!-- ============ LATEST ============ -->
	<div class="section-head">
		<div class="section-title"><span class="section-bar"></span><h2><?php esc_html_e( 'Latest Stories', 'kannada-planet' ); ?></h2></div>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="view-all"><?php esc_html_e( 'View all', 'kannada-planet' ); ?> <span class="material-symbols-outlined">arrow_forward</span></a>
	</div>

	<section class="content-grid">
		<div class="story-grid">
			<?php foreach ( $kp_grid as $kp_id ) :
				$post = get_post( $kp_id ); setup_postdata( $post ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
				get_template_part( 'template-parts/content', 'card' );
			endforeach; wp_reset_postdata(); ?>
		</div>
		<aside class="home-aside">
			<?php get_sidebar(); ?>
		</aside>
	</section>
	<?php endif; ?>

	<?php
	/* ============ CATEGORY COLUMNS ============ */
	$kp_cats = get_categories( array(
		'number'     => 3,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
	) );
	if ( count( $kp_cats ) ) : ?>
	<section class="columns">
		<?php foreach ( $kp_cats as $kp_cat ) :
			$kp_cq = new WP_Query( array(
				'cat'                 => $kp_cat->term_id,
				'posts_per_page'      => 6,
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => true,
			) );
			if ( ! $kp_cq->have_posts() ) { continue; }
			$kp_cposts = $kp_cq->posts;
			$kp_feat   = $kp_cposts[0];
			?>
			<div class="column reveal">
				<div class="col-head">
					<div class="col-head-left">
						<span class="material-symbols-outlined">bookmark</span>
						<h3><a href="<?php echo esc_url( get_category_link( $kp_cat->term_id ) ); ?>"><?php echo esc_html( $kp_cat->name ); ?></a></h3>
					</div>
					<span class="col-pill"><?php echo esc_html( number_format_i18n( $kp_cat->count ) ); ?></span>
				</div>
				<a href="<?php echo esc_url( get_permalink( $kp_feat ) ); ?>" class="col-feature">
					<span class="col-feature-media" style="--img:<?php echo kp_img_var( $kp_feat->ID ); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
						<span class="col-feature-tag"><?php echo esc_html( $kp_cat->name ); ?></span>
					</span>
					<span class="col-feature-body">
						<span class="col-feature-title"><?php echo esc_html( get_the_title( $kp_feat ) ); ?></span>
						<span class="col-feature-dek"><?php echo esc_html( wp_trim_words( get_the_excerpt( $kp_feat ), 18, '…' ) ); ?></span>
						<span class="col-feature-foot"><span><?php echo esc_html( get_the_author_meta( 'display_name', $kp_feat->post_author ) ); ?></span><span><?php echo esc_html( get_the_date( '', $kp_feat ) ); ?></span></span>
					</span>
				</a>
				<nav class="col-list">
					<?php
					$kp_rest = array_slice( $kp_cposts, 1, 5 );
					foreach ( $kp_rest as $kp_lp ) :
						?>
						<a href="<?php echo esc_url( get_permalink( $kp_lp ) ); ?>">
							<span class="col-list-title"><?php echo esc_html( get_the_title( $kp_lp ) ); ?></span>
							<span class="col-list-meta"><?php echo esc_html( get_the_author_meta( 'display_name', $kp_lp->post_author ) ); ?> • <?php echo esc_html( get_the_date( '', $kp_lp ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endforeach; ?>
	</section>
	<?php endif; ?>

</main>

<?php
get_footer();
