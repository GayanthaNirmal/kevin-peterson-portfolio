<?php
/**
 * Fallback template.
 *
 * @package kevinpeterson
 */

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
else :
	?>
	<section class="kp-section">
		<h2 class="kp-section-title"><?php esc_html_e( 'Nothing found', 'kevinpeterson' ); ?></h2>
	</section>
	<?php
endif;

get_footer();
