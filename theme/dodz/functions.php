<?php
/**
 * Dodz Law theme setup.
 *
 * Keep this file for THEME concerns only (how the site looks).
 * Site behaviour that must survive a theme switch lives in mu-plugins/.
 *
 * @package Dodz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DODZ_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Theme supports.
 */
function dodz_setup(): void {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	add_editor_style( 'assets/css/editor.css' );

	load_theme_textdomain( 'dodz', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'dodz_setup' );

/**
 * Front-end assets.
 *
 * Version is tied to filemtime so cache busting is automatic in dev.
 */
function dodz_enqueue_assets(): void {
	$style_path = get_template_directory() . '/style.css';

	wp_enqueue_style(
		'dodz-style',
		get_stylesheet_uri(),
		array(),
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : DODZ_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'dodz_enqueue_assets' );

/**
 * Remove the emoji script/style. Saves ~15KB and two requests on every page.
 */
function dodz_disable_emojis(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'dodz_disable_emojis' );

/**
 * Stop WordPress printing its version in <head>.
 * Not real security, but it stops trivial version fingerprinting by scanners.
 */
remove_action( 'wp_head', 'wp_generator' );

/**
 * Excerpt length for the blog listing.
 */
add_filter(
	'excerpt_length',
	static function (): int {
		return 28;
	}
);

add_filter(
	'excerpt_more',
	static function (): string {
		return '&hellip;';
	}
);

require_once get_template_directory() . '/inc/seo-schema.php';
