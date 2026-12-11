<?php
/**
 * Site header.
 *
 * @package kevinpeterson
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#kp-content"><?php esc_html_e( 'Skip to content', 'kevinpeterson' ); ?></a>

<header class="kp-site-header">
	<div class="kp-brand">
		<?php
		if ( has_custom_logo() ) {
			the_custom_logo();
		} else {
			printf(
				'<a href="%s">%s</a>',
				esc_url( home_url( '/' ) ),
				esc_html( get_bloginfo( 'name' ) )
			);
		}
		?>
	</div>

	<button class="kp-menu-toggle" aria-expanded="false" aria-controls="kp-primary-nav" aria-label="<?php esc_attr_e( 'Toggle menu', 'kevinpeterson' ); ?>">
		<span></span><span></span><span></span>
	</button>

	<nav id="kp-primary-nav" class="kp-nav" aria-label="<?php esc_attr_e( 'Primary', 'kevinpeterson' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'kp_fallback_menu',
			)
		);
		?>
	</nav>
</header>

<main id="kp-content">
