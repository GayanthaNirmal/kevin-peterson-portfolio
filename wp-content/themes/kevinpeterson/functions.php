<?php
/**
 * Kevin Peterson Portfolio — theme bootstrap.
 *
 * @package kevinpeterson
 */

defined( 'ABSPATH' ) || exit;

define( 'KP_THEME_VERSION', '1.0.0' );

/**
 * Theme setup.
 */
function kp_setup() {
	load_theme_textdomain( 'kevinpeterson', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Make the Gutenberg preview match the front end.
	add_theme_support( 'editor-styles' );
	add_editor_style( array( kp_google_fonts_url(), 'style.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu (header)', 'kevinpeterson' ),
			'footer'  => __( 'Footer Menu', 'kevinpeterson' ),
		)
	);
}
add_action( 'after_setup_theme', 'kp_setup' );

/**
 * Google Fonts URL (Montserrat variable font).
 *
 * @return string
 */
function kp_google_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap';
}

/**
 * Front-end styles and scripts.
 */
function kp_enqueue_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'kevinpeterson-fonts', kp_google_fonts_url(), array(), null );
	wp_enqueue_style( 'kevinpeterson-style', get_stylesheet_uri(), array( 'kevinpeterson-fonts' ), filemtime( $dir . '/style.css' ) );

	wp_enqueue_script( 'gsap', $uri . '/assets/js/gsap.min.js', array(), '3.12.5', true );
	wp_enqueue_script( 'gsap-scrolltrigger', $uri . '/assets/js/ScrollTrigger.min.js', array( 'gsap' ), '3.12.5', true );
	wp_enqueue_script( 'lenis', $uri . '/assets/js/lenis.min.js', array(), '1.1.14', true );
	wp_enqueue_script(
		'kevinpeterson-main',
		$uri . '/assets/js/main.js',
		array( 'gsap', 'gsap-scrolltrigger', 'lenis' ),
		filemtime( $dir . '/assets/js/main.js' ),
		true
	);

	wp_localize_script(
		'kevinpeterson-main',
		'kpData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'kp_contact' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'kp_enqueue_assets' );

/**
 * Load Montserrat inside the block editor canvas too.
 */
function kp_editor_assets() {
	wp_enqueue_style( 'kevinpeterson-fonts-editor', kp_google_fonts_url(), array(), null );
}
add_action( 'enqueue_block_editor_assets', 'kp_editor_assets' );

/**
 * Preconnect to Google Fonts for faster font loading.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function kp_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'kp_resource_hints', 10, 2 );

/**
 * Fallback header menu: one-page anchor links.
 */
function kp_fallback_menu() {
	$items = array(
		'#about'    => __( 'About', 'kevinpeterson' ),
		'#works'    => __( 'Works', 'kevinpeterson' ),
		'#services' => __( 'Services', 'kevinpeterson' ),
		'#contact'  => __( 'Contact', 'kevinpeterson' ),
	);
	echo '<ul>';
	foreach ( $items as $anchor => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/' ) . $anchor ), esc_html( $label ) );
	}
	echo '</ul>';
}

require get_template_directory() . '/inc/contact-form.php';
require get_template_directory() . '/inc/starter-content.php';
