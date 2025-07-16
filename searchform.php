<?php
/**
 * The template for displaying search forms.
 *
 * @package Trimurti
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;gap:0.5rem;">
	<label for="search-field" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'trimurti' ); ?></label>
	<input
		type="search"
		id="search-field"
		class="search-field"
		style="flex:1;border:1px solid var(--navy-200);border-radius:0.375rem;padding:0.625rem 0.875rem;"
		placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'trimurti' ); ?>"
		value="<?php echo get_search_query(); ?>"
		name="s"
	/>
	<button type="submit" class="search-submit btn btn-primary"><?php esc_html_e( 'Search', 'trimurti' ); ?></button>
</form>
