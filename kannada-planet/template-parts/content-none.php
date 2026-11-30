<?php
/**
 * "Nothing found" message.
 *
 * @package Kannada_Planet
 */
?>
<div class="kp-none">
	<h2><?php esc_html_e( 'Nothing found', 'kannada-planet' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'No stories matched your search. Try different keywords.', 'kannada-planet' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There are no stories here yet. Please check back soon.', 'kannada-planet' ); ?></p>
	<?php endif; ?>
	<?php get_search_form(); ?>
</div>
