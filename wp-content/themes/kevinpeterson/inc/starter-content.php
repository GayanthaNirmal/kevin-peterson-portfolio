<?php
/**
 * Starter content: on first activation, create the one-page portfolio
 * as a real page (from the bundled block pattern) and set it as the
 * static front page — so the site works out of the box and the whole
 * layout is editable in Gutenberg.
 *
 * @package kevinpeterson
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the portfolio pattern markup as post content.
 *
 * @return string
 */
function kp_get_portfolio_content() {
	$pattern = get_template_directory() . '/patterns/portfolio-page.php';

	if ( ! file_exists( $pattern ) ) {
		return '';
	}

	ob_start();
	include $pattern;
	return trim( ob_get_clean() );
}

/**
 * Create the front page on theme activation (only once).
 */
function kp_install_starter_content() {
	// Don't touch anything if the theme was activated before.
	if ( get_option( 'kp_starter_content_done' ) ) {
		return;
	}

	$existing = get_page_by_path( 'portfolio-home' );

	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Home', 'kevinpeterson' ),
				'post_name'    => 'portfolio-home',
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_content' => kp_get_portfolio_content(),
			)
		);
	} else {
		$page_id = $existing->ID;
	}

	if ( $page_id && ! is_wp_error( $page_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}

	update_option( 'kp_starter_content_done', 1 );
}
add_action( 'after_switch_theme', 'kp_install_starter_content' );
