<?php
/**
 * Search form.
 *
 * @package KannadaPlanet
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<span class="material-symbols-outlined" aria-hidden="true">search</span>
	<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search stories, reporters, topics…', 'kannadaplanet' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'kannadaplanet' ); ?>" />
	<button type="submit" class="btn btn-solid"><?php esc_html_e( 'Go', 'kannadaplanet' ); ?></button>
</form>
