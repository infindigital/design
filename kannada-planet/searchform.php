<?php
/**
 * Custom search form.
 *
 * @package Kannada_Planet
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<span class="material-symbols-outlined" aria-hidden="true">search</span>
	<label class="screen-reader-text" for="kp-s"><?php esc_html_e( 'Search for:', 'kannada-planet' ); ?></label>
	<input type="search" id="kp-s" name="s" placeholder="<?php esc_attr_e( 'Search news, topics, reporters…', 'kannada-planet' ); ?>" value="<?php echo get_search_query(); ?>" />
	<button type="submit" class="btn btn-solid"><?php esc_html_e( 'Go', 'kannada-planet' ); ?></button>
</form>
