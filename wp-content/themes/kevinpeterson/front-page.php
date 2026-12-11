<?php
/**
 * Front page — renders the one-page portfolio blocks full width.
 *
 * @package kevinpeterson
 */

get_header();

while ( have_posts() ) :
	the_post();
	the_content();
endwhile;

get_footer();
