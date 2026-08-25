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

/* -----------------------------------------------------------------------
 * Includes
 *
 * content.php holds the read helpers the templates share. header.php and
 * footer.php render the site chrome and register their own hooks on load.
 * header.php also unhooks the GeneratePress header and navigation.
 * -------------------------------------------------------------------- */

require_once get_stylesheet_directory() . '/inc/content.php';
require_once get_stylesheet_directory() . '/inc/header.php';
require_once get_stylesheet_directory() . '/inc/footer.php';

/*
 * The enquiry form is the one piece of behaviour in the theme. It registers
 * its own admin-post handlers on load. See the file header for why it is
 * here rather than in mmp-law-core, and what to delete if a form plugin is
 * licensed later.
 */
require_once get_stylesheet_directory() . '/inc/contact-form.php';

/* -----------------------------------------------------------------------
 * Template awareness
 *
 * Several decisions - which stylesheet to load, whether to remove the
 * sidebar, which body class to add - depend on which template WordPress
 * actually resolved. Rather than re-guessing with is_page( 'about' ), which
 * breaks the moment the client renames the page, we record the resolved
 * template once and read it back.
 *
 * 'template_include' fires in wp-includes/template-loader.php before the
 * template file is included, so the value is already set by the time
 * get_header() runs wp_head() and fires 'wp_enqueue_scripts'.
 * -------------------------------------------------------------------- */

/**
 * Store and read the template WordPress resolved for this request.
 *
 * @param string|null $template Absolute template path when setting, null when reading.
 * @return string Stored template path, or an empty string before resolution.
 */
function mmp_child_template( ?string $template = null ): string {
	static $resolved = '';

	if ( null !== $template ) {
		$resolved = $template;
	}

	return $resolved;
}

/**
 * Record the resolved template.
 *
 * Priority 999 so we capture the final value after any other filter has had
 * its say. The template is returned unchanged - this filter only observes.
 *
 * @param string $template Absolute template path.
 * @return string The same path.
 */
function mmp_child_capture_template( string $template ): string {
	mmp_child_template( $template );

	return $template;
}
add_filter( 'template_include', 'mmp_child_capture_template', 999 );

/**
 * Whether the current request is rendering a given child-theme template.
 *
 * @param string $file Template file name, for example 'page-about.php'.
 */
function mmp_child_is_template( string $file ): bool {
	$resolved = mmp_child_template();

	return '' !== $resolved && basename( $resolved ) === $file;
}

/**
 * Templates that render their own full-width sections.
 *
 * These lay out edge-to-edge colour bands and manage their own horizontal
 * gutters, so the GeneratePress content padding has to be removed for them.
 *
 * @return array<int, string>
 */
function mmp_child_canvas_templates(): array {
	return array(
		'front-page.php',
		'page-about.php',
		'page-contact.php',
		'page-our-practices.php',
		'page-people.php',
		'page-latest-news.php',
		'page-our-insights.php',
		'single.php',
	);
}

/**
 * Whether the current request uses one of the full-width templates.
 */
function mmp_child_is_canvas(): bool {
	$resolved = mmp_child_template();

	return '' !== $resolved
		&& in_array( basename( $resolved ), mmp_child_canvas_templates(), true );
}

/**
 * Whether the current request is the About template.
 */
function mmp_child_is_about(): bool {
	return mmp_child_is_template( 'page-about.php' );
}

/**
 * Whether the current request is the Contact template.
 */
function mmp_child_is_contact(): bool {
	return mmp_child_is_template( 'page-contact.php' );
}

/**
 * Whether the current request is one of the editorial directory templates.
 *
 * These pages share a page-specific stylesheet, while keeping their markup
 * deliberately distinct: practice areas are a numbered directory, people is
 * a dark portrait rail, and the two writing pages use different article
 * rhythms.
 */
function mmp_child_is_editorial_landing(): bool {
	return in_array(
		basename( mmp_child_template() ),
		array(
			'page-our-practices.php',
			'page-people.php',
			'page-latest-news.php',
			'page-our-insights.php',
		),
		true
	);
}

/**
 * Whether the current request is a firm publication.
 *
 * Posts use a dedicated template so the company news and insight pages do
 * not fall back to GeneratePress's generic sidebar and comment layout.
 */
function mmp_child_is_editorial_article(): bool {
	return is_singular( 'post' );
}

/**
 * Flag the full-width templates on the body element so the shell stylesheet
 * can reach GeneratePress's container, which sits outside our markup.
 *
 * @param array<int, string> $classes Body classes.
 * @return array<int, string>
 */
function mmp_child_body_class( array $classes ): array {
	if ( mmp_child_is_canvas() ) {
		$classes[] = 'mmp-canvas';
	}

	return $classes;
}
add_filter( 'body_class', 'mmp_child_body_class' );

/**
 * Drop the sidebar on the full-width templates.
 *
 * The templates never call get_sidebar(), so nothing was rendering anyway,
 * but leaving the layout as 'right-sidebar' left a misleading body class and
 * GeneratePress's matching width rules in play.
 *
 * @param string $layout GeneratePress layout keyword.
 * @return string
 */
function mmp_child_sidebar_layout( string $layout ): string {
	return mmp_child_is_canvas() ? 'no-sidebar' : $layout;
}
add_filter( 'generate_sidebar_layout', 'mmp_child_sidebar_layout' );

/* -----------------------------------------------------------------------
 * Styles
 * -------------------------------------------------------------------- */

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
 * An optional 'condition' is any callable returning bool. It keeps
 * template-specific CSS off every other page. Conditional entries all depend
 * on 'mmp-components' rather than on each other, so a condition that does
 * not fire can never orphan a later stylesheet; they print in manifest
 * order.
 *
 * @return array<int, array{handle: string, file: string, deps: array<int, string>, condition?: callable}>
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
			'handle' => 'mmp-site',
			'file'   => 'assets/css/site.css',
			'deps'   => array( 'mmp-components' ),
		),
		array(
			'handle' => 'mmp-header',
			'file'   => 'assets/css/header.css',
			'deps'   => array( 'mmp-site' ),
		),
		array(
			'handle'    => 'mmp-page-shell',
			'file'      => 'assets/css/page-shell.css',
			'deps'      => array( 'mmp-site' ),
			'condition' => 'mmp_child_is_canvas',
		),
		array(
			'handle'    => 'mmp-home',
			'file'      => 'assets/css/home.css',
			'deps'      => array( 'mmp-site' ),
			'condition' => 'is_front_page',
		),
		array(
			'handle'    => 'mmp-about',
			'file'      => 'assets/css/about.css',
			'deps'      => array( 'mmp-site' ),
			'condition' => 'mmp_child_is_about',
		),
		array(
			'handle'    => 'mmp-contact',
			'file'      => 'assets/css/contact.css',
			'deps'      => array( 'mmp-site' ),
			'condition' => 'mmp_child_is_contact',
		),
		array(
			'handle'    => 'mmp-editorial-landings',
			'file'      => 'assets/css/editorial-landings.css',
			'deps'      => array( 'mmp-site' ),
			'condition' => 'mmp_child_is_editorial_landing',
		),
		array(
			'handle'    => 'mmp-editorial-article',
			'file'      => 'assets/css/editorial-article.css',
			'deps'      => array( 'mmp-site' ),
			'condition' => 'mmp_child_is_editorial_article',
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

/* -----------------------------------------------------------------------
 * Scripts
 * -------------------------------------------------------------------- */

/**
 * Enqueue the header script.
 *
 * Deferred rather than loaded in the head: everything it touches is markup,
 * not layout, and the one thing that has to run before first paint - the
 * no-js class swap - is printed inline by inc/header.php instead.
 *
 * No dependencies, so nothing here pulls jQuery onto the front end.
 */
function mmp_child_enqueue_scripts(): void {
	$path = get_stylesheet_directory() . '/assets/js/nav.js';

	if ( ! file_exists( $path ) ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[mmp-law-child] Missing script: assets/js/nav.js' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}

		return;
	}

	wp_enqueue_script(
		'mmp-nav',
		get_stylesheet_directory_uri() . '/assets/js/nav.js',
		array(),
		(string) filemtime( $path ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( mmp_child_is_canvas() && ! mmp_child_is_template( 'front-page.php' ) ) {
		$scroll_reveal_path = get_stylesheet_directory() . '/assets/js/scroll-reveal.js';

		if ( file_exists( $scroll_reveal_path ) ) {
			wp_enqueue_script(
				'mmp-scroll-reveal',
				get_stylesheet_directory_uri() . '/assets/js/scroll-reveal.js',
				array(),
				(string) filemtime( $scroll_reveal_path ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		} elseif ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[mmp-law-child] Missing script: assets/js/scroll-reveal.js' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	}

	if ( mmp_child_is_template( 'front-page.php' ) ) {
		$hero_slider_path = get_stylesheet_directory() . '/assets/js/hero-slider.js';
		$home_motion_path = get_stylesheet_directory() . '/assets/js/home-motion.js';

		if ( file_exists( $hero_slider_path ) ) {
			wp_enqueue_script(
				'mmp-hero-slider',
				get_stylesheet_directory_uri() . '/assets/js/hero-slider.js',
				array(),
				(string) filemtime( $hero_slider_path ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		} elseif ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[mmp-law-child] Missing script: assets/js/hero-slider.js' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}

		if ( file_exists( $home_motion_path ) ) {
			wp_enqueue_script(
				'mmp-home-motion',
				get_stylesheet_directory_uri() . '/assets/js/home-motion.js',
				array(),
				(string) filemtime( $home_motion_path ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		} elseif ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[mmp-law-child] Missing script: assets/js/home-motion.js' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	}

	if ( ! mmp_child_is_template( 'page-people.php' ) ) {
		return;
	}

	$people_marquee_path = get_stylesheet_directory() . '/assets/js/people-marquee.js';

	if ( ! file_exists( $people_marquee_path ) ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[mmp-law-child] Missing script: assets/js/people-marquee.js' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}

		return;
	}

	wp_enqueue_script(
		'mmp-people-marquee',
		get_stylesheet_directory_uri() . '/assets/js/people-marquee.js',
		array(),
		(string) filemtime( $people_marquee_path ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mmp_child_enqueue_scripts', 20 );

/* -----------------------------------------------------------------------
 * Setup
 * -------------------------------------------------------------------- */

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

/* -----------------------------------------------------------------------
 * Shared template helpers
 * -------------------------------------------------------------------- */

/**
 * Public contact destination for calls to action.
 *
 * Prefers a real Contact page. Falls back to the public enquiries address
 * stored in the mmp-law-core firm settings. Returns an empty string when
 * neither exists, so templates can omit the link rather than render one
 * that 404s.
 */
function mmp_child_contact_url(): string {
	$page = get_page_by_path( 'contact' );

	if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
		$permalink = get_permalink( $page );

		if ( is_string( $permalink ) && '' !== $permalink ) {
			return $permalink;
		}
	}

	$settings = get_option( 'mmp_firm_details', array() );

	if ( is_array( $settings ) && ! empty( $settings['email'] ) ) {
		$email = sanitize_email( (string) $settings['email'] );

		if ( is_email( $email ) ) {
			return 'mailto:' . $email;
		}
	}

	return '';
}
