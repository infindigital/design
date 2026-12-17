<?php
/**
 * Single article.
 *
 * @package KannadaPlanet
 */

get_header();
?>
<main class="wrap" id="kp-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$kp_cat = kp_primary_category();
		?>
		<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kannadaplanet' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kannadaplanet' ); ?></a><span class="sep">›</span>
			<?php if ( $kp_cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $kp_cat ) ); ?>"><?php echo esc_html( $kp_cat->name ); ?></a><span class="sep">›</span>
			<?php endif; ?>
			<span class="current"><?php echo esc_html( wp_trim_words( get_the_title(), 8, '…' ) ); ?></span>
		</nav>

		<div class="kp-single-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'article' ); ?>>
			<header class="article-head">
				<span class="article-kicker"><span class="material-symbols-outlined">lan</span> <?php echo esc_html( kp_cat_name() ); ?></span>
				<h1 class="article-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article-dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="article-meta">
					<div class="byline">
						<span class="avatar"><?php echo esc_html( kp_initials( get_the_author() ) ); ?></span>
						<div>
							<p class="author"><?php the_author_posts_link(); ?></p>
							<p class="meta"><?php printf( esc_html__( 'Published %1$s · %2$d min read', 'kannadaplanet' ), esc_html( get_the_date() ), (int) kp_reading_time() ); ?></p>
						</div>
					</div>
					<div class="share">
						<span class="share-label"><?php esc_html_e( 'Share', 'kannadaplanet' ); ?></span>
						<a class="share-btn" href="#" aria-label="<?php esc_attr_e( 'Share on X', 'kannadaplanet' ); ?>" data-share="x"><span class="material-symbols-outlined">close</span></a>
						<a class="share-btn" href="#" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kannadaplanet' ); ?>" data-share="fb"><span class="material-symbols-outlined">thumb_up</span></a>
						<a class="share-btn" href="#" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'kannadaplanet' ); ?>" data-share="wa"><span class="material-symbols-outlined">chat</span></a>
						<button class="share-btn" id="copyLink" aria-label="<?php esc_attr_e( 'Copy link', 'kannadaplanet' ); ?>"><span class="material-symbols-outlined">link</span></button>
					</div>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article-hero" style="<?php echo esc_attr( kp_img_style( 'full' ) ); ?>" role="img" aria-label="<?php echo esc_attr( get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ) ); ?>"></div>
				<?php $kp_cap = get_the_post_thumbnail_caption(); ?>
				<?php if ( $kp_cap ) : ?>
					<p class="article-figcap"><?php echo esc_html( $kp_cap ); ?></p>
				<?php endif; ?>
			<?php endif; ?>

			<?php kp_ad( 'article_top' ); ?>

			<div class="prose">
				<?php
				the_content();
				wp_link_pages( array( 'before' => '<div class="kp-pagination"><div class="nav-links">', 'after' => '</div></div>' ) );
				kp_ad( 'article_end' );
				?>

				<?php if ( kp_link( 'kp_subscribe_url' ) ) : ?>
					<div class="inline-cta">
						<h3><?php esc_html_e( 'This reporting took weeks and zero advertisers.', 'kannadaplanet' ); ?></h3>
						<p><?php printf( esc_html__( '%s is funded entirely by readers. Keep stories like this one free to read.', 'kannadaplanet' ), esc_html( get_bloginfo( 'name' ) ) ); ?></p>
						<a href="<?php echo esc_url( kp_link( 'kp_subscribe_url' ) ); ?>" class="btn btn-dark"><?php printf( esc_html__( 'Subscribe from %s/mo', 'kannadaplanet' ), esc_html( kp_opt( 'kp_tier_price' ) ) ); ?></a>
					</div>
				<?php endif; ?>

				<?php
				$kp_tags = get_the_tags();
				if ( $kp_tags ) :
					?>
					<div class="tags">
						<?php foreach ( $kp_tags as $kp_t ) : ?>
							<a class="tag" href="<?php echo esc_url( get_tag_link( $kp_t ) ); ?>">#<?php echo esc_html( $kp_t->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="author-card">
					<span class="avatar"><?php echo esc_html( kp_initials( get_the_author() ) ); ?></span>
					<div>
						<h4><?php the_author(); ?></h4>
						<?php if ( get_the_author_meta( 'description' ) ) : ?>
							<p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
						<?php endif; ?>
						<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="btn btn-ghost follow"><?php esc_html_e( 'View all stories', 'kannadaplanet' ); ?></a>
					</div>
				</div>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>

		<?php get_sidebar(); ?>
		</div>

		<?php
		$kp_rel = new WP_Query(
			array(
				'posts_per_page'      => 4,
				'post__not_in'        => array( get_the_ID() ),
				'cat'                 => $kp_cat ? $kp_cat->term_id : 0,
				'ignore_sticky_posts' => true,
			)
		);
		if ( $kp_rel->have_posts() ) :
			?>
			<section class="related">
				<?php
				get_template_part(
					'template-parts/section-head',
					null,
					array(
						/* translators: %s: category name */
						'title' => $kp_cat ? sprintf( __( 'More from %s', 'kannadaplanet' ), $kp_cat->name ) : __( 'More stories', 'kannadaplanet' ),
						'url'   => $kp_cat ? get_category_link( $kp_cat ) : '',
					)
				);
				?>
				<div class="story-grid" id="relatedGrid">
					<?php
					$kp_i = 0;
					while ( $kp_rel->have_posts() ) :
						$kp_rel->the_post();
						get_template_part( 'template-parts/card-story', null, array( 'primary' => ( 1 === $kp_i++ % 2 ) ) );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
