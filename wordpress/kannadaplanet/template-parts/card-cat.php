<?php
/**
 * Archive card (category / tag / author / search).
 *
 * @package KannadaPlanet
 */
$kp_featured = ! empty( $args['featured'] );
?>
<article <?php post_class( $kp_featured ? 'cat-card cat-featured reveal' : 'cat-card reveal' ); ?>>
	<a href="<?php the_permalink(); ?>" class="cat-card-media" style="<?php echo esc_attr( kp_img_style( $kp_featured ? 'kp-lead' : 'kp-card' ) ); ?>" aria-hidden="true" tabindex="-1">
		<span class="cat-card-tag"><?php echo esc_html( 'post' === get_post_type() ? kp_cat_name() : get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>
	</a>
	<div class="cat-card-body">
		<h3 class="cat-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="cat-card-dek"><?php echo esc_html( kp_excerpt( $kp_featured ? 40 : 24 ) ); ?></p>
		<div class="cat-card-foot"><span class="author"><?php the_author(); ?></span><span><?php echo esc_html( kp_time_ago() ); ?></span></div>
	</div>
</article>
