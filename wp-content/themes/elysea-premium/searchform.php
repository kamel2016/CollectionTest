<?php
/**
 * Recherche.
 *
 * @package Elysea
 */

?>
<form class="search" role="search" method="get" action="<?php echo esc_url( elysea_theme_home() ); ?>">
	<label for="recherche"><?php esc_html_e( 'Rechercher sur le site', 'elysea-premium' ); ?></label>
	<input type="search" id="recherche" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>">
	<button class="button" type="submit"><?php esc_html_e( 'Rechercher', 'elysea-premium' ); ?></button>
</form>
