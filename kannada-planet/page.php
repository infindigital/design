<?php
/**
 * Single page template.
 *
 * @package Kannada_Planet
 */

get_header();
?>
<main id="content" class="wrap">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'article' ); ?>>
			<header class="article-head">
				<h1 class="article-title"><?php the_title(); ?></h1>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article-hero" style="--img:<?php echo kp_img_var( get_the_ID(), 'kp-wide' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" role="img" aria-label="<?php echo esc_attr( get_the_title() ); ?>"></div>
			<?php endif; ?>

			<div class="prose">
				<?php
				the_content();
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'kannada-planet' ),
					'after'  => '</div>',
				) );
				?>
			</div>
		</article>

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
