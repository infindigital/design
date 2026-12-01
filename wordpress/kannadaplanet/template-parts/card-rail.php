<?php
/**
 * Compact rail card (homepage hero rail).
 *
 * @package KannadaPlanet
 */
?>
<a href="<?php the_permalink(); ?>" class="rail-card reveal">
	<span class="rail-thumb" style="<?php echo esc_attr( kp_img_style( 'kp-thumb' ) ); ?>"></span>
	<span class="rail-info">
		<span class="rail-cat"><?php echo esc_html( kp_cat_name() ); ?></span>
		<span class="rail-title"><?php the_title(); ?></span>
		<span class="rail-author"><?php the_author(); ?></span>
	</span>
</a>
