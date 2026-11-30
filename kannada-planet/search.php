<?php
/**
 * Search results template.
 *
 * @package Kannada_Planet
 */

get_header();
?>
<main id="content" class="wrap">

	<section class="cat-hero">
		<span class="cat-hero-eyebrow"><span class="sq"></span> <?php esc_html_e( 'Search', 'kannada-planet' ); ?></span>
		<h1>
			<?php
			/* translators: %s: search query. */
			printf( esc_html__( 'Results for “%s”', 'kannada-planet' ), esc_html( get_search_query() ) );
			?>
		</h1>
		<p><?php echo esc_html( number_format_i18n( $wp_query->found_posts ) ); ?> <?php esc_html_e( 'matching stories', 'kannada-planet' ); ?></p>
	</section>

	<div class="cat-layout">
		<div>
			<?php if ( have_posts() ) : ?>
				<div class="cat-grid">
					<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; ?>
				</div>
				<?php kp_pagination(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<aside>
			<?php get_sidebar(); ?>
		</aside>
	</div>

</main>
<?php
get_footer();
