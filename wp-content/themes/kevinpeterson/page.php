<?php
/**
 * Standard page template.
 *
 * @package kevinpeterson
 */

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
