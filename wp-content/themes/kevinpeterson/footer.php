<?php
/**
 * Site footer.
 *
 * @package kevinpeterson
 */
?>
</main>

<footer class="kp-site-footer">
	<p class="kp-footer-name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>

	<nav class="kp-footer-nav" aria-label="<?php esc_attr_e( 'Footer', 'kevinpeterson' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'kp_fallback_menu',
			)
		);
		?>
	</nav>

	<p class="kp-copyright">
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'kevinpeterson' ); ?>
	</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
