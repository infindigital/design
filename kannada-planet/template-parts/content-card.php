<?php
/**
 * Story card used in the homepage grid, archives and related lists.
 *
 * @package Kannada_Planet
 */
?>
<article <?php post_class( 'story reveal' ); ?>>
	<a href="<?php the_permalink(); ?>" class="story-media" style="--img:<?php echo kp_img_var(); // phpcs:ignore WordPress.Security.EscapeOutput ?>">
		<?php $kp_cat = kp_primary_category(); ?>
		<?php if ( $kp_cat ) : ?>
			<span class="story-tag"><?php echo esc_html( $kp_cat->name ); ?></span>
		<?php endif; ?>
	</a>
	<div class="story-body">
		<h3 class="story-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="story-dek"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
		<div class="story-foot"><?php kp_entry_meta(); ?></div>
	</div>
</article>
