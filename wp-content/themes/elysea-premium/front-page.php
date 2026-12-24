<?php
/**
 * Accueil : entièrement composé dans l'éditeur.
 *
 * @package Elysea
 */

get_header();
while ( have_posts() ) {
	the_post();
	echo '<div class="flow flow--home">';
	the_content();
	echo '</div>';
}
get_footer();
