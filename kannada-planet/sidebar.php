<?php
/**
 * Main sidebar.
 *
 * @package Kannada_Planet
 */
?>
<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
<?php else : ?>

	<div class="sidebar-block">
		<h3><?php esc_html_e( 'Most Read', 'kannada-planet' ); ?></h3>
		<nav class="mostread">
			<?php
			$kp_pop = new WP_Query( array(
				'posts_per_page'      => 5,
				'orderby'             => 'comment_count',
				'ignore_sticky_posts' => 1,
				'no_found_rows'       => true,
			) );
			$kp_n = 1;
			while ( $kp_pop->have_posts() ) : $kp_pop->the_post(); ?>
				<a href="<?php the_permalink(); ?>">
					<span class="rank"><?php echo esc_html( $kp_n ); ?></span>
					<span class="mr-title"><?php the_title(); ?></span>
				</a>
			<?php $kp_n++; endwhile; wp_reset_postdata(); ?>
		</nav>
	</div>

	<div class="sidebar-block sidebar-news">
		<h3><?php esc_html_e( 'Newsletter', 'kannada-planet' ); ?></h3>
		<p><?php esc_html_e( 'Top stories in your inbox every morning. Free.', 'kannada-planet' ); ?></p>
		<form class="news-form" data-ok="<?php esc_attr_e( 'Subscribed. Thank you!', 'kannada-planet' ); ?>" data-err="<?php esc_attr_e( 'Please enter a valid email.', 'kannada-planet' ); ?>">
			<input type="email" placeholder="<?php esc_attr_e( 'Your email', 'kannada-planet' ); ?>" required aria-label="<?php esc_attr_e( 'Email', 'kannada-planet' ); ?>" />
			<button type="submit" class="btn btn-solid"><?php esc_html_e( 'Join', 'kannada-planet' ); ?></button>
		</form>
		<p class="news-msg" role="status"></p>
	</div>

	<div class="sidebar-block">
		<h3><?php esc_html_e( 'Popular Tags', 'kannada-planet' ); ?></h3>
		<div class="tagcloud">
			<?php
			$kp_tags = get_tags( array( 'number' => 10, 'orderby' => 'count', 'order' => 'DESC' ) );
			if ( $kp_tags ) {
				foreach ( $kp_tags as $kp_t ) {
					echo '<a class="tag" href="' . esc_url( get_tag_link( $kp_t->term_id ) ) . '">#' . esc_html( $kp_t->name ) . '</a>';
				}
			} else {
				wp_list_categories( array( 'title_li' => '', 'number' => 8, 'style' => 'none', 'separator' => ' ' ) );
			}
			?>
		</div>
	</div>

<?php endif; ?>
