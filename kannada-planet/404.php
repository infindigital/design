<?php
/**
 * 404 template.
 *
 * @package Kannada_Planet
 */

get_header();
?>
<main id="content" class="wrap">
	<section class="cat-hero" style="text-align:center">
		<span class="cat-hero-eyebrow" style="justify-content:center"><span class="sq"></span> 404</span>
		<h1><?php esc_html_e( 'Page not found', 'kannada-planet' ); ?></h1>
		<p style="margin-inline:auto"><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Try a search instead.', 'kannada-planet' ); ?></p>
		<div class="cat-hero-foot" style="justify-content:center">
			<?php get_search_form(); ?>
		</div>
	</section>

	<div class="section-head">
		<div class="section-title"><span class="section-bar"></span><h2><?php esc_html_e( 'Latest Stories', 'kannada-planet' ); ?></h2></div>
	</div>
	<div class="story-grid">
		<?php
		$kp_recent = new WP_Query( array( 'posts_per_page' => 4, 'ignore_sticky_posts' => 1, 'no_found_rows' => true ) );
		while ( $kp_recent->have_posts() ) : $kp_recent->the_post();
			get_template_part( 'template-parts/content', 'card' );
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</main>
<?php
get_footer();
