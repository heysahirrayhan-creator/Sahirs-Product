<?php
/**
 * Sahir RayhanS Product - theme setup.
 *
 * @package sahir-rayhans
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SR_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/customizer.php';

function sr_setup() {
	load_theme_textdomain( 'sahir-rayhans', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-width' => true, 'flex-height' => true ) );
	register_nav_menus( array( 'footer' => __( 'Footer Menu', 'sahir-rayhans' ) ) );
}
add_action( 'after_setup_theme', 'sr_setup' );

function sr_assets() {
	wp_enqueue_style(
		'sr-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'sr-style', get_stylesheet_uri(), array( 'sr-fonts' ), SR_VERSION );
	wp_enqueue_script( 'sr-main', get_template_directory_uri() . '/assets/js/main.js', array(), SR_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'sr_assets' );

/** Preconnect for faster font loading. */
function sr_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'sr_resource_hints', 10, 2 );

/** Read a Customizer value with a default. */
function sr_opt( $key, $default = '' ) {
	$val = get_theme_mod( $key, $default );
	return ( '' === $val || null === $val ) ? $default : $val;
}

/** Escape text, then turn *word* into a highlighted <em>. */
function sr_highlight( $text ) {
	$text = esc_html( $text );
	return preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', $text );
}

/** Anchor URL that works from any page. */
function sr_anchor( $hash ) {
	return esc_url( home_url( '/' ) . '#' . ltrim( $hash, '#' ) );
}

/** Small inline SVG icon set. */
function sr_icon( $name ) {
	$p = array(
		'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'bolt'   => '<path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/>',
		'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
		'heart'  => '<path d="M12 21s-8-5.2-8-11a4.5 4.5 0 018-2.8A4.5 4.5 0 0120 10c0 5.8-8 11-8 11z"/>',
		'chat'   => '<path d="M21 12a8 8 0 01-11.6 7.1L4 20l1-4.6A8 8 0 1121 12z"/>',
		'leaf'   => '<path d="M5 19c0-9 5-14 15-14 0 10-5 15-14 15"/><path d="M5 19c3-5 6-8 10-10"/>',
		'spark'  => '<path d="M12 3l1.9 5.6L19.5 10.5l-5.6 1.9L12 18l-1.9-5.6L4.5 10.5l5.6-1.9L12 3z"/>',
		'cart'   => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2.5l2.2 11h10.6l1.7-8H6.4"/>',
	);
	$d = isset( $p[ $name ] ) ? $p[ $name ] : '';
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
