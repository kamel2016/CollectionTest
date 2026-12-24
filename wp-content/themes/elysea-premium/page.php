<?php
/**
 * Page.
 *
 * @package Elysea
 */

get_header();
while ( have_posts() ) {
	the_post();
	elysea_page_header( get_the_title(), has_excerpt() ? get_the_excerpt() : '', (int) get_post_thumbnail_id() );
	echo '<div class="flow">';
	the_content();
	echo '</div>';
}
get_footer();
