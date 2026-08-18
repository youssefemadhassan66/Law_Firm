<?php
/**
 * MMP Law Child theme bootstrap.
 *
 * Presentation only. Structured content (post types, taxonomies, fields,
 * firm settings) belongs in the mmp-law-core plugin so it survives a theme
 * change.
 *
 * PHP baseline: 8.1. Do not use syntax introduced in 8.2 or later.
 *
 * @package MMP_Law_Child
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme version, read from the style.css header so there is a single source
 * of truth rather than a constant that drifts out of date.
 */
define( 'MMP_CHILD_VERSION', (string) wp_get_theme()->get( 'Version' ) );

/**
 * Stylesheet manifest.
 *
 * Order matters: tokens.css declares the custom properties every later file
 * consumes. The dependency chain below guarantees that order rather than
 * relying on enqueue call sequence.
 *
 * The first entry depends on 'generate-child', which is the handle
 * GeneratePress uses for this theme's style.css (see the parent's
 * inc/general.php). Chaining from it means our CSS is printed after both
 * GeneratePress's main stylesheet and the inline dynamic CSS attached to
 * the 'generate-style' handle, so we win on cascade order without needing
 * specificity hacks.
 *
 * @return array<int, array{handle: string, file: string, deps: array<int, string>}>
 */
function mmp_child_style_manifest(): array {
	return array(
		array(
			'handle' => 'mmp-tokens',
			'file'   => 'assets/css/tokens.css',
			'deps'   => array( 'generate-child' ),
		),
		array(
			'handle' => 'mmp-base',
			'file'   => 'assets/css/base.css',
			'deps'   => array( 'mmp-tokens' ),
		),
		array(
			'handle' => 'mmp-layout',
			'file'   => 'assets/css/layout.css',
			'deps'   => array( 'mmp-base' ),
		),
		array(
			'handle' => 'mmp-components',
			'file'   => 'assets/css/components.css',
			'deps'   => array( 'mmp-layout' ),
		),
		array(
			'handle'    => 'mmp-home',
			'file'      => 'assets/css/home.css',
			'deps'      => array( 'mmp-components' ),
			'condition' => 'is_front_page',
		),
	);
}

/**
 * Enqueue the front-end stylesheets.
 *
 * Priority 20 so this runs after GeneratePress has registered
 * 'generate-child' at the default priority; otherwise the dependency would
 * not yet exist and WordPress would silently drop our styles.
 *
 * Versions use filemtime() so a browser never serves a stale file during
 * development. Missing files are skipped rather than enqueued with a broken
 * URL, so a typo in the manifest fails visibly in the log instead of
 * producing a silent 404.
 */
function mmp_child_enqueue_styles(): void {
	$dir_path = get_stylesheet_directory();
	$dir_uri  = get_stylesheet_directory_uri();

	foreach ( mmp_child_style_manifest() as $style ) {
		// Page-specific stylesheets declare a conditional tag; skip when it
		// does not apply so the front-page CSS is not shipped site-wide.
		if ( isset( $style['condition'] ) && ! call_user_func( $style['condition'] ) ) {
			continue;
		}

		$path = $dir_path . '/' . $style['file'];

		if ( ! file_exists( $path ) ) {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
					sprintf(
						'[mmp-law-child] Missing stylesheet: %s',
						$style['file']
					)
				);
			}
			continue;
		}

		wp_enqueue_style(
			$style['handle'],
			$dir_uri . '/' . $style['file'],
			$style['deps'],
			(string) filemtime( $path ),
			'all'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'mmp_child_enqueue_styles', 20 );

/**
 * Theme setup.
 */
function mmp_child_setup(): void {
	load_child_theme_textdomain( 'mmp-law-child', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'editor-styles' );

	/*
	 * tokens.css is loaded alongside editor.css because the editor styles
	 * reference the same custom properties as the front end. Without the
	 * tokens the editor would render with every var() unresolved.
	 */
	add_editor_style(
		array(
			'assets/css/tokens.css',
			'assets/css/editor.css',
		)
	);
}
add_action( 'after_setup_theme', 'mmp_child_setup' );
