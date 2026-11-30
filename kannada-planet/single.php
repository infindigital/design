<?php
/**
 * Single post (article) template.
 *
 * @package Kannada_Planet
 */

get_header();
?>
<div class="reading-progress" id="readingProgress"></div>

<main id="content" class="wrap">
	<?php while ( have_posts() ) : the_post(); ?>

		<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kannada-planet' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kannada-planet' ); ?></a><span class="sep">›</span>
			<?php $kp_cat = kp_primary_category(); ?>
			<?php if ( $kp_cat ) : ?>
				<a href="<?php echo esc_url( get_category_link( $kp_cat->term_id ) ); ?>"><?php echo esc_html( $kp_cat->name ); ?></a><span class="sep">›</span>
			<?php endif; ?>
			<span class="current"><?php echo esc_html( wp_trim_words( get_the_title(), 6, '…' ) ); ?></span>
		</nav>

		<article <?php post_class( 'article' ); ?>>
			<header class="article-head">
				<?php if ( $kp_cat ) : ?>
					<span class="article-kicker"><span class="material-symbols-outlined">lan</span> <a href="<?php echo esc_url( get_category_link( $kp_cat->term_id ) ); ?>"><?php echo esc_html( $kp_cat->name ); ?></a></span>
				<?php endif; ?>
				<h1 class="article-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article-dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="article-meta">
					<div class="byline">
						<span class="avatar"><?php echo esc_html( kp_author_initials() ); ?></span>
						<div>
							<p class="author"><?php the_author(); ?></p>
							<p class="meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( kp_reading_time() ); ?> <?php esc_html_e( 'min read', 'kannada-planet' ); ?></p>
						</div>
					</div>
					<div class="share">
						<span class="share-label"><?php esc_html_e( 'Share', 'kannada-planet' ); ?></span>
						<a class="share-btn" href="#" aria-label="<?php esc_attr_e( 'Share on X', 'kannada-planet' ); ?>" data-share="x"><span class="material-symbols-outlined">close</span></a>
						<a class="share-btn" href="#" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kannada-planet' ); ?>" data-share="fb"><span class="material-symbols-outlined">thumb_up</span></a>
						<a class="share-btn" href="#" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'kannada-planet' ); ?>" data-share="wa"><span class="material-symbols-outlined">chat</span></a>
						<button class="share-btn" id="copyLink" aria-label="<?php esc_attr_e( 'Copy link', 'kannada-planet' ); ?>"><span class="material-symbols-outlined">link</span></button>
					</div>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article-hero" style="--img:<?php echo kp_img_var( get_the_ID(), 'kp-wide' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" role="img" aria-label="<?php echo esc_attr( get_the_title() ); ?>"></div>
				<?php if ( $kp_caption = get_the_post_thumbnail_caption() ) : ?>
					<p class="article-figcap"><?php echo esc_html( $kp_caption ); ?></p>
				<?php endif; ?>
			<?php endif; ?>

			<div class="prose">
				<?php
				the_content();
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'kannada-planet' ),
					'after'  => '</div>',
				) );
				?>

				<?php if ( has_tag() ) : ?>
					<ul class="tags">
						<?php foreach ( get_the_tags() as $kp_tag ) : ?>
							<a class="tag" href="<?php echo esc_url( get_tag_link( $kp_tag->term_id ) ); ?>">#<?php echo esc_html( $kp_tag->name ); ?></a>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="author-card">
					<span class="avatar"><?php echo esc_html( kp_author_initials() ); ?></span>
					<div>
						<h4><?php the_author(); ?></h4>
						<?php if ( get_the_author_meta( 'description' ) ) : ?>
							<p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
						<?php endif; ?>
						<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="btn btn-ghost follow"><?php esc_html_e( 'View all stories', 'kannada-planet' ); ?></a>
					</div>
				</div>
			</div>
		</article>

		<?php
		/* Related posts from the same category. */
		if ( $kp_cat ) :
			$kp_rel = new WP_Query( array(
				'cat'                 => $kp_cat->term_id,
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => true,
			) );
			if ( $kp_rel->have_posts() ) : ?>
				<section class="related">
					<div class="section-head">
						<div class="section-title"><span class="section-bar"></span><h2><?php printf( esc_html__( 'More from %s', 'kannada-planet' ), esc_html( $kp_cat->name ) ); ?></h2></div>
						<a href="<?php echo esc_url( get_category_link( $kp_cat->term_id ) ); ?>" class="view-all"><?php esc_html_e( 'View all', 'kannada-planet' ); ?> <span class="material-symbols-outlined">arrow_forward</span></a>
					</div>
					<div class="story-grid">
						<?php while ( $kp_rel->have_posts() ) : $kp_rel->the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; ?>
					</div>
				</section>
				<?php wp_reset_postdata();
			endif;
		endif;
		?>

		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="wrap kp-comments">';
			comments_template();
			echo '</div>';
		}
		?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
