<?php
/**
 * Journal, archives et résultats de recherche.
 *
 * @package Elysea
 */

get_header();
if ( is_home() && get_queried_object_id() ) {
	$elysea_title = get_the_title( get_queried_object_id() );
	$elysea_intro = has_excerpt( get_queried_object_id() ) ? get_the_excerpt( get_queried_object_id() ) : '';
} elseif ( is_search() ) {
	/* translators: %s: recherche */
	$elysea_title = sprintf( __( 'Recherche : %s', 'elysea-premium' ), esc_html( get_search_query( false ) ) );
	$elysea_intro = '';
} else {
	$elysea_title = is_archive() ? get_the_archive_title() : get_bloginfo( 'name' );
	$elysea_intro = '';
}
elysea_page_header( $elysea_title, $elysea_intro );
echo '<div class="section section--first">';
if ( have_posts() ) {
	echo '<ul class="post-grid">';
	while ( have_posts() ) {
		the_post();
		elysea_post_card();
	}
	echo '</ul>';
	the_posts_pagination( array( 'mid_size' => 1 ) );
} else {
	echo '<p>' . esc_html__( 'Rien ne correspond pour le moment. Essayez un autre mot, ou parcourez nos prestations.', 'elysea-premium' ) . '</p>';
	get_search_form();
}
echo '</div>';
get_footer();
