<?php
/**
 * Archive sidebar: most discussed, newsletter, popular tags, widgets.
 *
 * @package KannadaPlanet
 */

$kp_mr = new WP_Query(
	array(
		'posts_per_page'      => 5,
		'orderby'             => array( 'comment_count' => 'DESC', 'date' => 'DESC' ),
		'ignore_sticky_posts' => true,
		'date_query'          => array( array( 'after' => '90 days ago' ) ),
		'no_found_rows'       => true,
	)
);
if ( ! $kp_mr->have_posts() ) {
	$kp_mr = new WP_Query( array( 'posts_per_page' => 5, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
}
?>
<aside class="kp-sidebar">
	<?php kp_ad( 'sidebar_top' ); ?>

	<?php if ( $kp_mr->have_posts() ) : ?>
		<div class="sidebar-block">
			<h3><?php esc_html_e( 'Most Read', 'kannadaplanet' ); ?></h3>
			<nav class="mostread" id="mostRead">
				<?php
				$kp_n = 0;
				while ( $kp_mr->have_posts() ) :
					$kp_mr->the_post();
					?>
					<a href="<?php the_permalink(); ?>">
						<span class="rank"><?php echo esc_html( ++$kp_n ); ?></span>
						<span class="mr-title"><?php the_title(); ?></span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</nav>
		</div>
	<?php endif; ?>

	<div class="sidebar-block sidebar-news">
		<h3><?php esc_html_e( 'The Dispatch', 'kannadaplanet' ); ?></h3>
		<p><?php esc_html_e( 'Our best stories, in your inbox every morning. Free.', 'kannadaplanet' ); ?></p>
		<?php get_template_part( 'template-parts/newsletter-form', null, array( 'button' => __( 'Join', 'kannadaplanet' ) ) ); ?>
	</div>

	<?php $kp_tags = get_tags( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 10 ) ); ?>
	<?php if ( $kp_tags ) : ?>
		<div class="sidebar-block">
			<h3><?php esc_html_e( 'Popular Tags', 'kannadaplanet' ); ?></h3>
			<div class="tagcloud">
				<?php foreach ( $kp_tags as $kp_t ) : ?>
					<a class="tag" href="<?php echo esc_url( get_tag_link( $kp_t ) ); ?>">#<?php echo esc_html( $kp_t->name ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php dynamic_sidebar( 'sidebar-archive' ); ?>

	<div class="kp-ad-sticky"><?php kp_ad( 'sidebar_sticky' ); ?></div>
</aside>
