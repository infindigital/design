<?php
/**
 * Section heading with optional "View all" link.
 *
 * @package KannadaPlanet
 */
?>
<div class="section-head">
	<div class="section-title">
		<span class="section-bar"></span>
		<h2><?php echo esc_html( $args['title'] ); ?></h2>
	</div>
	<?php if ( ! empty( $args['url'] ) ) : ?>
		<a href="<?php echo esc_url( $args['url'] ); ?>" class="view-all"><?php esc_html_e( 'View all', 'kannadaplanet' ); ?> <span class="material-symbols-outlined">arrow_forward</span></a>
	<?php endif; ?>
</div>
