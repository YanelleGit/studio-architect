<?php
/* Settings > Yanelle Studio: contact email, how the form sends, and one button that builds the pages. */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_menu', function () {
	add_options_page( 'Yanelle Studio', 'Yanelle Studio', 'manage_options', 'yanelle-studio', 'ys_settings_page' );
} );
add_filter( 'plugin_action_links_yanelle-studio/yanelle-studio.php', function ( $l ) {
	array_unshift( $l, '<a href="' . esc_url( admin_url( 'options-general.php?page=yanelle-studio' ) ) . '">Set up</a>' );
	return $l;
} );
add_action( 'admin_init', function () {
	register_setting( 'yanelle', 'ys_email', [ 'sanitize_callback' => 'sanitize_email' ] );
	register_setting( 'yanelle', 'ys_form_mode', [ 'sanitize_callback' => function ( $v ) { return $v === 'send' ? 'send' : 'mailapp'; } ] );
} );
foreach ( [ 'ys_email', 'ys_form_mode' ] as $o ) {
	add_action( "update_option_$o", 'ys_clear_cache' );
	add_action( "add_option_$o", 'ys_clear_cache' );
}
function ys_clear_cache() { if ( did_action( 'elementor/loaded' ) ) \Elementor\Plugin::$instance->files_manager->clear_cache(); }

function ys_settings_page() {
	$pages = array_filter( (array) get_option( 'ys_pages', [] ), 'get_post_status' );
	echo '<div class="wrap"><h1>Yanelle Studio</h1>';
	if ( ! did_action( 'elementor/loaded' ) ) { echo '<div class="notice notice-error"><p>Install and activate Elementor first.</p></div></div>'; return; }

	echo '<h2>1. Pages</h2>';
	if ( $pages ) {
		echo '<p>Your pages are ready. Click one to change it in Elementor.</p><ul>';
		foreach ( $pages as $id ) echo '<li><a href="' . esc_url( admin_url( "post.php?post=$id&action=elementor" ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></li>';
		echo '</ul>';
	} else {
		echo '<p>This makes and publishes four pages (Home, Privacy, Terms and Cookies), shows Home as the front page, and turns off Google Fonts in Elementor because the site has its own fonts. Pages you already have are not changed.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="ys_build">';
		wp_nonce_field( 'ys_build' );
		submit_button( 'Build the website' );
		echo '</form>';
	}

	echo '<h2>2. Contact</h2><form method="post" action="options.php">';
	settings_fields( 'yanelle' );
	echo '<table class="form-table"><tr><th><label for="ys_email">Contact email</label></th><td><input class="regular-text" type="email" id="ys_email" name="ys_email" value="' . esc_attr( ys_email() ) . '"><p class="description">Shown in the contact section, the footer and the legal pages. Enquiries go here.</p></td></tr>';
	echo '<tr><th>Enquiry form</th><td><fieldset>';
	foreach ( [ 'mailapp' => 'Opens the visitor’s own email app with the message written', 'send' => 'Sends the message from this website' ] as $v => $t )
		echo '<p><label><input type="radio" name="ys_form_mode" value="' . esc_attr( $v ) . '" ' . checked( ys_sends() ? 'send' : 'mailapp', $v, false ) . '> ' . esc_html( $t ) . '</label></p>';
	echo '<p class="description">If you choose to send from the website, send yourself a test message and check that it arrives. Many hosts need an SMTP plugin before email is delivered.</p></fieldset></td></tr></table>';
	submit_button( 'Save contact settings' );
	echo '</form></div>';
}

add_action( 'admin_post_ys_build', function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'You cannot do this.' );
	check_admin_referer( 'ys_build' );
	ys_build_site();
	wp_safe_redirect( admin_url( 'options-general.php?page=yanelle-studio' ) );
	exit;
} );

function ys_el( $type, $settings = [] ) {
	return [ 'id' => substr( md5( uniqid( $type, true ) ), 0, 7 ), 'elType' => 'widget', 'widgetType' => "yanelle-$type", 'settings' => (object) $settings, 'elements' => [] ];
}
function ys_box( $widgets, $tag, $name ) {
	$zero = [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ];
	return [ 'id' => substr( md5( uniqid( $tag, true ) ), 0, 7 ), 'elType' => 'container', 'isInner' => false, 'elements' => $widgets,
		'settings' => [ '_title' => $name, 'content_width' => 'full', 'html_tag' => $tag, 'padding' => $zero, 'flex_gap' => [ 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ] ] ];
}

function ys_build_site() {
	$pages = array_filter( (array) get_option( 'ys_pages', [] ), 'get_post_status' );
	if ( $pages ) return $pages;

	$legal = require YS_DIR . 'legal.php';
	$make  = [ 'home' => [ 'Home', 'A design concept for an architecture studio website. Walk through a house from ink sketch to finished rooms.',
		[ ys_box( [ ys_el( 'header' ) ], 'div', 'Header' ),
		  ys_box( array_map( 'ys_el', [ 'walk', 'projects', 'residences', 'questions', 'contact' ] ), 'main', 'Page' ),
		  ys_box( [ ys_el( 'footer' ) ], 'div', 'Footer' ) ] ] ];
	foreach ( $legal as $key => $p )
		$make[ $key ] = [ $p['title'], $p['title'] . ' for the Yanelle Studio Architecture design concept.',
			[ ys_box( [ ys_el( 'header', [ 'compact' => 'yes' ] ) ], 'div', 'Header' ),
			  ys_box( [ ys_el( 'text', [ 'title' => $p['title'], 'date' => $p['date'], 'content' => $p['content'] ] ) ], 'main', 'Page' ),
			  ys_box( [ ys_el( 'footer', [ 'compact' => 'yes' ] ) ], 'div', 'Footer' ) ] ];

	foreach ( $make as $key => $m ) {
		$id = wp_insert_post( [ 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $key, 'post_title' => $m[0], 'post_excerpt' => $m[1], 'comment_status' => 'closed' ], true );
		if ( is_wp_error( $id ) ) wp_die( $id );
		update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $m[2] ) ) );
		$pages[ $key ] = $id;
	}
	update_option( 'ys_pages', $pages );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home'] );
	update_option( 'wp_page_for_privacy_policy', $pages['privacy'] );
	update_option( 'elementor_google_font', '0' );
	ys_clear_cache();
	return $pages;
}
