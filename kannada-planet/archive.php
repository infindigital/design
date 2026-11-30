<?php
/**
 * Archive template (category, tag, author, date).
 *
 * @package Kannada_Planet
 */

get_header();
?>
<main id="content" class="wrap">

	<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kannada-planet' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kannada-planet' ); ?></a><span class="sep">›</span>
		<span class="current"><?php echo wp_kses_post( get_the_archive_title() ); ?></span>
	</nav>

	<section class="cat-hero">
		<span class="cat-hero-eyebrow"><span class="sq"></span> <?php esc_html_e( 'The Desk', 'kannada-planet' ); ?></span>
		<h1><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<p><?php echo wp_kses_post( get_the_archive_description() ); ?></p>
		<?php endif; ?>
		<div class="cat-hero-foot">
			<span class="cat-stat"><b><?php echo esc_html( number_format_i18n( $wp_query->found_posts ) ); ?></b> <?php esc_html_e( 'stories', 'kannada-planet' ); ?></span>
		</div>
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
