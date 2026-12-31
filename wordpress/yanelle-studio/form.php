<?php
/* The enquiry form. It only accepts messages when Settings > Yanelle Studio is set to send from the website. */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'rest_api_init', function () {
	register_rest_route( 'yanelle/v1', '/enquiry', [
		'methods'             => 'POST',
		'permission_callback' => '__return_true', // public contact form
		'callback'            => 'ys_enquiry',
	] );
} );

function ys_enquiry( WP_REST_Request $r ) {
	if ( ! ys_sends() ) return new WP_Error( 'off', 'The form is not set to send.', [ 'status' => 403 ] );
	if ( $r['company_fax'] ) return [ 'ok' => true ]; // hidden field: only bots fill it in

	$get  = function ( $k, $max ) use ( $r ) { return is_string( $r[ $k ] ) ? mb_substr( trim( $r[ $k ] ), 0, $max ) : ''; };
	$name = sanitize_text_field( $get( 'name', 120 ) );
	$mail = sanitize_email( $get( 'email', 200 ) );
	if ( ! $name || ! is_email( $mail ) ) return new WP_Error( 'invalid', 'Please add your name and a valid email address.', [ 'status' => 400 ] );

	$key  = 'ys_rate_' . md5( wp_salt() . ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$sent = (int) get_transient( $key );
	if ( $sent >= 20 ) return new WP_Error( 'busy', 'Too many messages. Please try later.', [ 'status' => 429 ] );
	set_transient( $key, $sent + 1, HOUR_IN_SECONDS );

	$body = "Name: $name\nEmail: $mail\n"
		. 'Business: ' . sanitize_text_field( $get( 'business', 200 ) ) . "\n"
		. 'Project: ' . sanitize_text_field( $get( 'project', 100 ) ) . "\n\n"
		. sanitize_textarea_field( $get( 'message', 5000 ) );
	$ok = wp_mail( ys_email(), 'Website enquiry from ' . $name, $body, [ 'Reply-To: ' . $mail ] );
	return $ok ? [ 'ok' => true ] : new WP_Error( 'mail', 'The website could not send the email.', [ 'status' => 500 ] );
}

/* The privacy page uses this, so its wording always matches how the form is set. */
add_shortcode( 'ys_form_policy', function () {
	$start = 'The form asks for your name and email address. Your business or website, the type of project and a message are optional. ';
	return ys_sends()
		? $start . 'When you press send, this website emails your answers to me. The website does not keep a copy. To stop spam, it keeps a scrambled form of your IP address for one hour.'
		: $start . 'The form does not send or store anything: it copies your message and prepares an email, and I receive it only if you send that email.';
} );
add_shortcode( 'ys_email', function () {
	return '<a href="mailto:' . esc_attr( ys_email() ) . '">' . esc_html( ys_email() ) . '</a>';
} );
