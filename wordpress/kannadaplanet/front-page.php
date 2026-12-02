<?php
/**
 * Homepage: lead story + rail, latest grid, campaign, support, desk columns, crowdfund.
 *
 * @package KannadaPlanet
 */

get_header();

$kp_used = array();

/* Lead: newest sticky post, else newest post. */
$kp_lead_cat = kp_section_cat( 'kp_cat_lead' );
$kp_rail_cat = kp_section_cat( 'kp_cat_rail' );
$kp_grid_cat = kp_section_cat( 'kp_cat_grid' );
$kp_sticky   = get_option( 'sticky_posts' );
$kp_lead_q   = new WP_Query(
	array(
		'posts_per_page'      => 1,
		'post__in'            => $kp_sticky ? $kp_sticky : array( 0 ),
		'cat'                 => $kp_lead_cat,
		'ignore_sticky_posts' => true,
	)
);
if ( ! $kp_lead_q->have_posts() ) {
	$kp_lead_q = new WP_Query( array( 'posts_per_page' => 1, 'cat' => $kp_lead_cat, 'ignore_sticky_posts' => true ) );
}
?>
<main class="wrap" id="kp-main">
	<?php if ( $kp_lead_q->have_posts() ) : ?>
		<section class="hero">
			<?php
			while ( $kp_lead_q->have_posts() ) :
				$kp_lead_q->the_post();
				$kp_used[] = get_the_ID();
				$kp_cat    = kp_primary_category();
				$kp_tags   = get_the_tags();
				?>
				<article class="lead-card">
					<a href="<?php the_permalink(); ?>" class="lead-media" style="<?php echo esc_attr( kp_img_style( 'kp-lead' ) ); ?>" aria-hidden="true" tabindex="-1">
						<span class="badge badge-primary"><?php echo esc_html( kp_cat_name() ); ?></span>
						<span class="badge badge-dark"><span class="material-symbols-outlined">timer</span> <?php printf( esc_html__( '%d min read', 'kannadaplanet' ), (int) kp_reading_time() ); ?></span>
					</a>
					<div class="lead-body">
						<div class="kicker">
							<span class="kicker-strong"><?php echo esc_html( kp_cat_name() ); ?></span>
							<?php if ( $kp_tags ) : ?> • <?php echo esc_html( $kp_tags[0]->name ); ?><?php endif; ?>
						</div>
						<h1 class="lead-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
						<p class="lead-dek"><?php echo esc_html( kp_excerpt( 50 ) ); ?></p>
						<div class="byline-row">
							<div class="byline">
								<span class="avatar"><?php echo esc_html( kp_initials( get_the_author() ) ); ?></span>
								<div>
									<p class="author"><?php the_author(); ?></p>
									<p class="meta"><?php echo esc_html( get_the_date() ); ?></p>
								</div>
							</div>
							<a class="icon-btn bookmark" href="<?php the_permalink(); ?>" aria-label="<?php esc_attr_e( 'Read story', 'kannadaplanet' ); ?>">
								<span class="material-symbols-outlined">arrow_forward</span>
							</a>
						</div>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>

			<div class="rail" id="heroRail">
				<?php
				$kp_rail = new WP_Query( array( 'posts_per_page' => 3, 'post__not_in' => $kp_used, 'cat' => $kp_rail_cat, 'ignore_sticky_posts' => true ) );
				while ( $kp_rail->have_posts() ) :
					$kp_rail->the_post();
					$kp_used[] = get_the_ID();
					get_template_part( 'template-parts/card-rail' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>

		<?php
		if ( $kp_grid_cat ) {
			$kp_grid_title = get_cat_name( $kp_grid_cat );
			$kp_grid_url   = get_category_link( $kp_grid_cat );
		} else {
			$kp_grid_title = __( 'Latest Stories', 'kannadaplanet' );
			$kp_grid_url   = get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : '';
		}
		get_template_part( 'template-parts/section-head', null, array( 'title' => $kp_grid_title, 'url' => $kp_grid_url ) );
		?>

		<section class="content-grid">
			<div class="story-grid" id="storyGrid">
				<?php
				$kp_grid = new WP_Query( array( 'posts_per_page' => 4, 'post__not_in' => $kp_used, 'cat' => $kp_grid_cat, 'ignore_sticky_posts' => true ) );
				$kp_i    = 0;
				while ( $kp_grid->have_posts() ) :
					$kp_grid->the_post();
					$kp_used[] = get_the_ID();
					get_template_part( 'template-parts/card-story', null, array( 'primary' => ( 1 === $kp_i++ % 2 ) ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>

			<?php if ( kp_opt( 'kp_show_campaign' ) ) : ?>
				<aside class="campaign">
					<div class="campaign-watermark" aria-hidden="true">FREE</div>
					<div class="campaign-top">
						<span class="chip chip-light"><?php esc_html_e( 'Official Merch', 'kannadaplanet' ); ?></span>
						<span class="chip-text"><?php esc_html_e( '100% reader supported', 'kannadaplanet' ); ?></span>
					</div>
					<div class="campaign-hero">
						<p class="campaign-eyebrow"><?php esc_html_e( 'Statement Collection', 'kannadaplanet' ); ?></p>
						<h3><?php echo esc_html( kp_opt( 'kp_campaign_title' ) ); ?></h3>
						<p class="campaign-copy"><?php esc_html_e( 'Wear your support. Every purchase directly powers our ground reporters in the field.', 'kannadaplanet' ); ?></p>
					</div>
					<div class="merch-grid">
						<div class="merch">
							<div class="merch-img" style="--img:linear-gradient(135deg,#f3f3f3,#e2e2e2)"><span>☕</span></div>
							<p class="merch-name"><?php esc_html_e( 'Ceramic Mug', 'kannadaplanet' ); ?></p>
							<p class="merch-price">₹499</p>
						</div>
						<div class="merch">
							<div class="merch-img" style="--img:linear-gradient(135deg,#ffe3df,#ffc4bd)"><span>👕</span></div>
							<p class="merch-name"><?php esc_html_e( 'Graphic T-Shirt', 'kannadaplanet' ); ?></p>
							<p class="merch-price">₹899</p>
						</div>
					</div>
					<a href="<?php echo esc_url( kp_opt( 'kp_campaign_url' ) ); ?>" class="btn btn-dark btn-block"><?php esc_html_e( 'Explore Merch Store', 'kannadaplanet' ); ?></a>
					<p class="campaign-foot"><?php esc_html_e( 'Free delivery for annual subscribers', 'kannadaplanet' ); ?></p>
				</aside>
			<?php endif; ?>
		</section>
	<?php else : ?>
		<p class="kp-empty"><?php esc_html_e( 'No stories yet. Publish your first post to fill the homepage.', 'kannadaplanet' ); ?></p>
	<?php endif; ?>

	<?php
	/* ---------- Main category columns (up to 7) ---------- */
	$kp_main = kp_main_categories();
	if ( $kp_main ) :
		?>
		<section class="kp-cat-cols">
			<?php
			foreach ( $kp_main as $kp_mc ) :
				$kp_mq = new WP_Query(
					array(
						'posts_per_page'      => 7,
						'cat'                 => $kp_mc->term_id,
						'post__not_in'        => $kp_used,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
				if ( ! $kp_mq->have_posts() ) {
					continue;
				}
				?>
				<div class="kp-cat-col reveal" id="cat-<?php echo esc_attr( $kp_mc->slug ); ?>">
					<h2 class="kp-cat-col-title"><a href="<?php echo esc_url( get_category_link( $kp_mc ) ); ?>"><?php echo esc_html( $kp_mc->name ); ?></a></h2>
					<div class="kp-cat-col-card">
						<?php
						$kp_mq->the_post();
						$kp_used[] = get_the_ID();
						?>
						<a href="<?php the_permalink(); ?>" class="kp-cat-col-feature">
							<span class="kp-cat-col-img" style="<?php echo esc_attr( kp_img_style( 'kp-card' ) ); ?>"></span>
							<span class="kp-cat-col-body">
								<span class="kp-cat-col-headline"><?php the_title(); ?></span>
								<span class="kp-cat-col-meta"><span><?php the_author(); ?></span><span><?php echo esc_html( get_the_date() ); ?></span></span>
							</span>
						</a>
						<ul class="kp-cat-col-list">
							<?php
							while ( $kp_mq->have_posts() ) :
								$kp_mq->the_post();
								$kp_used[] = get_the_ID();
								?>
								<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
							<?php endwhile; ?>
						</ul>
						<?php wp_reset_postdata(); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</section>
	<?php endif; ?>

	<?php
	if ( kp_opt( 'kp_show_support' ) ) {
		get_template_part( 'template-parts/support' );
	}
	?>

	<?php
	$kp_cols  = kp_column_categories();
	$kp_icons = array( 'manage_search', 'bolt', 'travel_explore' );
	$kp_pills = array( __( 'Deep Dive', 'kannadaplanet' ), __( 'Rapid', 'kannadaplanet' ), __( 'Field', 'kannadaplanet' ) );
	if ( $kp_cols ) :
		?>
		<section class="columns" id="columns">
			<?php
			foreach ( $kp_cols as $kp_ci => $kp_col ) :
				$kp_cq = new WP_Query( array( 'posts_per_page' => 6, 'cat' => $kp_col->term_id, 'ignore_sticky_posts' => true ) );
				if ( ! $kp_cq->have_posts() ) {
					continue;
				}
				?>
				<div class="column reveal">
					<div class="col-head">
						<div class="col-head-left">
							<span class="material-symbols-outlined"><?php echo esc_html( $kp_icons[ $kp_ci % 3 ] ); ?></span>
							<h3><a href="<?php echo esc_url( get_category_link( $kp_col ) ); ?>"><?php echo esc_html( $kp_col->name ); ?></a></h3>
						</div>
						<span class="col-pill"><?php echo esc_html( $kp_pills[ $kp_ci % 3 ] ); ?></span>
					</div>
					<?php
					$kp_cq->the_post();
					?>
					<a href="<?php the_permalink(); ?>" class="col-feature">
						<span class="col-feature-media" style="<?php echo esc_attr( kp_img_style( 'kp-card' ) ); ?>">
							<span class="col-feature-tag<?php echo 1 === $kp_ci ? ' is-primary' : ''; ?>"><?php echo esc_html( $kp_col->name ); ?></span>
						</span>
						<span class="col-feature-body">
							<span class="col-feature-title"><?php the_title(); ?></span>
							<span class="col-feature-dek"><?php echo esc_html( kp_excerpt( 22 ) ); ?></span>
							<span class="col-feature-foot"><span><?php the_author(); ?></span><span><?php echo esc_html( kp_time_ago() ); ?></span></span>
						</span>
					</a>
					<nav class="col-list">
						<?php
						while ( $kp_cq->have_posts() ) :
							$kp_cq->the_post();
							?>
							<a href="<?php the_permalink(); ?>">
								<span class="col-list-title"><?php the_title(); ?></span>
								<span class="col-list-meta"><?php the_author(); ?> • <?php echo esc_html( get_the_date() ); ?></span>
							</a>
						<?php endwhile; ?>
					</nav>
				</div>
				<?php
				wp_reset_postdata();
			endforeach;
			?>
		</section>
	<?php endif; ?>

	<?php if ( kp_opt( 'kp_show_crowdfund' ) ) : ?>
		<?php $kp_pct = min( 100, max( 0, (int) kp_opt( 'kp_crowd_percent' ) ) ); ?>
		<section class="sena">
			<div class="sena-info">
				<span class="sena-eyebrow"><span class="sq"></span> <?php esc_html_e( 'Crowdfunded Investigations', 'kannadaplanet' ); ?></span>
				<h3><?php echo esc_html( kp_opt( 'kp_crowd_title' ) ); ?></h3>
				<p><?php echo esc_html( kp_opt( 'kp_crowd_text' ) ); ?></p>
				<div class="meter">
					<div class="meter-bar"><span style="width:<?php echo esc_attr( $kp_pct ); ?>%"></span></div>
					<div class="meter-labels"><span><?php printf( esc_html__( '%s raised', 'kannadaplanet' ), esc_html( kp_opt( 'kp_crowd_raised' ) ) ); ?></span><span class="strong"><?php printf( esc_html__( '%d%% of target', 'kannadaplanet' ), (int) $kp_pct ); ?></span></div>
				</div>
			</div>
			<div class="sena-actions">
				<a href="<?php echo esc_url( kp_opt( 'kp_crowd_url' ) ); ?>" class="btn btn-solid"><?php esc_html_e( 'Contribute', 'kannadaplanet' ); ?></a>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
