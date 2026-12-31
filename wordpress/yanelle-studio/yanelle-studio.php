<?php
/**
 * Plugin Name: Yanelle Studio
 * Description: The Yanelle Studio Architecture website as Elementor widgets. Edit every text and picture in Elementor. Start at Settings > Yanelle Studio.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Text Domain: yanelle-studio
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'YS_VER', '1.0.0' );
define( 'YS_DIR', plugin_dir_path( __FILE__ ) );
define( 'YS_URL', plugin_dir_url( __FILE__ ) );

require YS_DIR . 'setup.php';
require YS_DIR . 'form.php';

function ys_email() { return get_option( 'ys_email' ) ?: 'Tmianelle@gmail.com'; }
function ys_sends() { return get_option( 'ys_form_mode', 'mailapp' ) === 'send'; }

/** "#projects" works from every page: away from the home page it becomes a full link. */
function ys_link( $url ) {
	return ( $url && $url[0] === '#' && ! is_front_page() && ! wp_doing_ajax() ) ? home_url( '/' ) . $url : $url;
}

/** Links to the legal pages that Settings > Yanelle Studio created. */
function ys_legal_nav() {
	$out = '';
	foreach ( [ 'privacy' => 'Privacy policy', 'terms' => 'Terms of use', 'cookies' => 'Cookie policy' ] as $key => $label ) {
		$url = ys_page_url( $key );
		if ( $url ) $out .= '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	}
	return $out ? '<nav class="legal" aria-label="Legal">' . $out . '</nav>' : '';
}
function ys_page_url( $key ) {
	$pages = (array) get_option( 'ys_pages', [] );
	return ( ! empty( $pages[ $key ] ) && get_post_status( $pages[ $key ] ) === 'publish' ) ? get_permalink( $pages[ $key ] ) : '';
}

add_action( 'wp_enqueue_scripts', function () {
	wp_register_style( 'yanelle-studio', YS_URL . 'style.css', [], YS_VER );
	wp_register_script( 'yanelle-studio', YS_URL . 'script.js', [], YS_VER, true );
} );

add_action( 'elementor/elements/categories_registered', function ( $m ) {
	$m->add_category( 'yanelle', [ 'title' => 'Yanelle Studio' ] );
} );
add_action( 'elementor/widgets/register', function ( $m ) {
	require_once YS_DIR . 'widgets/base.php';
	foreach ( [ 'header', 'walk', 'projects', 'residences', 'questions', 'contact', 'footer', 'text' ] as $w ) {
		require_once YS_DIR . "widgets/$w.php";
		$class = 'YS_' . ucfirst( $w );
		$m->register( new $class() );
	}
} );

/* Favicon until the client uploads a Site Icon, and the page excerpt as the search description. */
function ys_icons() {
	if ( has_site_icon() ) return;
	echo '<link rel="icon" href="' . esc_url( YS_URL . 'favicon.ico' ) . '" sizes="48x48"><link rel="icon" href="' . esc_url( YS_URL . 'favicon.svg' ) . '" type="image/svg+xml"><link rel="apple-touch-icon" href="' . esc_url( YS_URL . 'apple-touch-icon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'ys_icons' );
add_action( 'admin_head', 'ys_icons' );
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || ! in_array( get_queried_object_id(), (array) get_option( 'ys_pages', [] ), true ) ) return;
	$text = get_post_field( 'post_excerpt', get_queried_object_id() );
	if ( $text ) echo '<meta name="description" content="' . esc_attr( $text ) . '">' . "\n";
} );

/* WordPress's emoji check saves a note in the visitor's browser. This site has no emoji, so leave it out. */
add_action( 'template_redirect', function () {
	if ( ! in_array( get_queried_object_id(), (array) get_option( 'ys_pages', [] ), true ) ) return;
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );
