<?php
/**
 * Lightweight AJAX contact form: [kp_contact_form] shortcode.
 *
 * Sends submissions to the site admin email via wp_mail().
 * Includes a nonce and a honeypot field for spam protection.
 *
 * @package kevinpeterson
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the contact form.
 *
 * @return string
 */
function kp_contact_form_shortcode() {
	ob_start();
	?>
	<form class="kp-form" method="post" novalidate>
		<input type="text" name="kp_name" placeholder="<?php esc_attr_e( 'Your Name', 'kevinpeterson' ); ?>" required>
		<input type="tel" name="kp_phone" placeholder="<?php esc_attr_e( 'Your Phone', 'kevinpeterson' ); ?>">
		<input type="email" name="kp_email" placeholder="<?php esc_attr_e( 'Your Email', 'kevinpeterson' ); ?>" required>
		<textarea name="kp_message" rows="4" placeholder="<?php esc_attr_e( 'Tell me about your project (optional)', 'kevinpeterson' ); ?>"></textarea>
		<div class="kp-hp-field" aria-hidden="true">
			<label>
				<?php esc_html_e( 'Leave this field empty', 'kevinpeterson' ); ?>
				<input type="text" name="kp_website" tabindex="-1" autocomplete="off">
			</label>
		</div>
		<button type="submit"><?php esc_html_e( 'Submit', 'kevinpeterson' ); ?></button>
		<p class="kp-form-msg" role="status" aria-live="polite"></p>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'kp_contact_form', 'kp_contact_form_shortcode' );

/**
 * Handle the AJAX submission.
 */
function kp_handle_contact() {
	check_ajax_referer( 'kp_contact', 'nonce' );

	// Honeypot: silently pretend success for bots.
	if ( ! empty( $_POST['kp_website'] ) ) {
		wp_send_json_success( array( 'message' => __( 'Thank you! Your message has been sent.', 'kevinpeterson' ) ) );
	}

	$name    = isset( $_POST['kp_name'] ) ? sanitize_text_field( wp_unslash( $_POST['kp_name'] ) ) : '';
	$phone   = isset( $_POST['kp_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['kp_phone'] ) ) : '';
	$email   = isset( $_POST['kp_email'] ) ? sanitize_email( wp_unslash( $_POST['kp_email'] ) ) : '';
	$message = isset( $_POST['kp_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['kp_message'] ) ) : '';

	if ( empty( $name ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in a valid name and email.', 'kevinpeterson' ) ) );
	}

	$to      = get_option( 'admin_email' );
	$subject = sprintf(
		/* translators: %s: sender name. */
		__( 'New portfolio inquiry from %s', 'kevinpeterson' ),
		$name
	);
	$body    = sprintf(
		"Name: %s\nPhone: %s\nEmail: %s\n\nMessage:\n%s\n\n—\nSent from %s",
		$name,
		$phone,
		$email,
		$message,
		home_url( '/' )
	);
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		wp_send_json_success( array( 'message' => __( 'Thank you! Your message has been sent.', 'kevinpeterson' ) ) );
	}

	wp_send_json_error( array( 'message' => __( 'Something went wrong. Please try again later.', 'kevinpeterson' ) ) );
}
add_action( 'wp_ajax_kp_contact', 'kp_handle_contact' );
add_action( 'wp_ajax_nopriv_kp_contact', 'kp_handle_contact' );
