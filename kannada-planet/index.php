<?php
/**
 * Fallback template — the blog posts index.
 *
 * @package Kannada_Planet
 */

get_header();
?>
<main id="content" class="wrap">

	<section class="cat-hero">
		<span class="cat-hero-eyebrow"><span class="sq"></span> <?php esc_html_e( 'Latest', 'kannada-planet' ); ?></span>
		<h1>
			<?php
			if ( is_home() && ! is_front_page() ) {
				echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) );
			} else {
				esc_html_e( 'Latest Stories', 'kannada-planet' );
			}
			?>
		</h1>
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
