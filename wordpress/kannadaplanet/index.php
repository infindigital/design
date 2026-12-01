<?php
/**
 * Fallback template (blog posts page and anything without a specific template).
 *
 * @package KannadaPlanet
 */

get_header();
?>
<main class="wrap" id="kp-main">
	<?php
	$kp_title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Latest Stories', 'kannadaplanet' );
	get_template_part( 'template-parts/section-head', null, array( 'title' => $kp_title ) );
	?>
	<?php if ( have_posts() ) : ?>
		<div class="story-grid">
			<?php
			$kp_i = 0;
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card-story', null, array( 'primary' => ( 1 === $kp_i++ % 2 ) ) );
			endwhile;
			?>
		</div>
		<?php kp_pagination(); ?>
	<?php else : ?>
		<p class="kp-empty"><?php esc_html_e( 'Nothing published yet.', 'kannadaplanet' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
