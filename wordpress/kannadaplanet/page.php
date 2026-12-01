<?php
/**
 * Static page.
 *
 * @package KannadaPlanet
 */

get_header();
?>
<main class="wrap" id="kp-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'article kp-page' ); ?>>
			<header class="article-head">
				<h1 class="article-title"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article-hero" style="<?php echo esc_attr( kp_img_style( 'full' ) ); ?>"></div>
			<?php endif; ?>
			<div class="prose">
				<?php
				the_content();
				wp_link_pages();
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
