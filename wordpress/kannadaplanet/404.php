<?php
/**
 * Not found.
 *
 * @package KannadaPlanet
 */

get_header();
?>
<main class="wrap" id="kp-main">
	<section class="cat-hero">
		<span class="cat-hero-eyebrow"><span class="sq"></span> 404</span>
		<h1><?php esc_html_e( 'This page could not be found', 'kannadaplanet' ); ?></h1>
		<p><?php esc_html_e( 'The story may have moved. Try searching, or head back to the homepage.', 'kannadaplanet' ); ?></p>
		<div class="cat-hero-foot" style="display:block;max-width:560px">
			<?php get_search_form(); ?>
		</div>
	</section>
</main>
<?php
get_footer();
