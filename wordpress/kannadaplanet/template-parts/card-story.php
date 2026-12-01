<?php
/**
 * Story card (home grid, related grid).
 *
 * @package KannadaPlanet
 */
$kp_primary = ! empty( $args['primary'] );
$kp_lead    = ! empty( $args['lead'] );
?>
<article <?php post_class( $kp_lead ? 'story story-lead reveal' : 'story reveal' ); ?>>
	<a href="<?php the_permalink(); ?>" class="story-media" style="<?php echo esc_attr( kp_img_style( $kp_lead ? 'kp-lead' : 'kp-card' ) ); ?>" aria-hidden="true" tabindex="-1">
		<span class="story-tag<?php echo $kp_primary ? ' is-primary' : ''; ?>"><?php echo esc_html( kp_cat_name() ); ?></span>
	</a>
	<div class="story-body">
		<h3 class="story-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="story-dek"><?php echo esc_html( kp_excerpt( $kp_lead ? 45 : 26 ) ); ?></p>
		<div class="story-foot">
			<span class="author"><?php the_author(); ?></span>
			<span><?php echo esc_html( kp_time_ago() ); ?></span>
		</div>
	</div>
</article>
