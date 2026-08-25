<?php
/**
 * Site header and the overlay menu.
 *
 * GeneratePress builds its own header and navigation through hooks, so this
 * file unhooks those and renders ours in their place. Nothing in the parent
 * theme is edited and no parent template is copied, which means a
 * GeneratePress update cannot silently reintroduce a second header - if the
 * parent ever renames these callbacks, remove_action() simply stops matching
 * and the parent header comes back, which is visible immediately rather than
 * broken invisibly.
 *
 * Shape of the header:
 * - Wordmark or custom logo on the leading edge.
 * - A short row of actions on the trailing edge: an enquiry link, LinkedIn,
 *   and the menu button.
 * - The navigation itself lives in a full-screen overlay rather than a
 *   horizontal bar, so the header stays quiet over the dark opening band that
 *   every page starts with.
 *
 * The overlay needs JavaScript to open. Without it the button is hidden and
 * the overlay renders as a plain block of links below the header, so the site
 * is still fully navigable - see the .no-js rules in header.css.
 *
 * PHP baseline: 8.1.
 *
 * @package MMP_Law_Child
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -----------------------------------------------------------------------
 * Replace the GeneratePress header
 * -------------------------------------------------------------------- */

/**
 * Remove the parent theme's header and navigation.
 *
 * The navigation callbacks are all unhooked rather than only the one matching
 * the current Customizer position, because that position is a saved setting a
 * client can change at any time. Unhooking all five means a horizontal menu
 * can never reappear beside our own.
 *
 * Runs on 'init' so the parent's conditional add_action() calls, which fire
 * as its files load, have already run.
 */
function mmp_child_unhook_generatepress_header(): void {
	remove_action( 'generate_header', 'generate_construct_header' );

	remove_action( 'generate_after_header', 'generate_add_navigation_after_header', 5 );
	remove_action( 'generate_before_header', 'generate_add_navigation_before_header', 5 );
	remove_action( 'generate_after_header_content', 'generate_add_navigation_float_right', 5 );
	remove_action( 'generate_before_right_sidebar_content', 'generate_add_navigation_before_right_sidebar', 5 );
	remove_action( 'generate_before_left_sidebar_content', 'generate_add_navigation_before_left_sidebar', 5 );
}
add_action( 'init', 'mmp_child_unhook_generatepress_header' );

/* -----------------------------------------------------------------------
 * Header state
 * -------------------------------------------------------------------- */

/**
 * Whether the header should start transparent and sit over the page.
 *
 * True only on templates that open with a full-width dark band, because there
 * the header reads as part of that band. Some full-width pages (Practice
 * Areas and Latest News) deliberately open on ivory and must start below a
 * solid header so the wordmark and menu retain contrast.
 */
function mmp_child_header_is_overlay(): bool {
	$dark_opening_templates = array(
		'front-page.php',
		'page-about.php',
		'page-contact.php',
		'page-people.php',
		'page-our-insights.php',
		'single.php',
	);

	/**
	 * Filter whether the header floats over the opening band.
	 *
	 * @param bool $overlay Whether the header is transparent over the page.
	 */
	return (bool) apply_filters(
		'mmp_header_overlay',
		in_array( basename( mmp_child_template() ), $dark_opening_templates, true )
	);
}

/**
 * Flag the header treatment on the body element.
 *
 * The site container that needs the clearance padding is GeneratePress
 * markup, outside anything we render, so the class has to travel on body.
 *
 * @param array<int, string> $classes Body classes.
 * @return array<int, string>
 */
function mmp_child_header_body_class( array $classes ): array {
	$classes[] = mmp_child_header_is_overlay()
		? 'mmp-header-floats'
		: 'mmp-header-fixed';

	return $classes;
}
add_filter( 'body_class', 'mmp_child_header_body_class' );

/* -----------------------------------------------------------------------
 * Progressive enhancement flag
 * -------------------------------------------------------------------- */

/**
 * Mark the document as script-less until proven otherwise.
 *
 * @param string $output Existing language attributes.
 * @return string
 */
function mmp_child_no_js_class( $output ): string {
	return trim( (string) $output ) . ' class="no-js"';
}
add_filter( 'language_attributes', 'mmp_child_no_js_class' );

/**
 * Swap no-js for js before the page paints.
 *
 * This has to be inline and it has to run in the head: a deferred external
 * file runs after first paint, and the overlay menu would flash open before
 * the stylesheet could hide it. It is one statement, touches one class name
 * and reads nothing.
 */
function mmp_child_print_js_flag(): void {
	echo '<script>document.documentElement.className='
		. 'document.documentElement.className.replace(/\bno-js\b/, "js");</script>' . "\n";
}
add_action( 'wp_head', 'mmp_child_print_js_flag', 1 );

/* -----------------------------------------------------------------------
 * Partials
 * -------------------------------------------------------------------- */

/**
 * Public-facing firm name.
 *
 * Kept independent from the temporary LocalWP site title so the supplied
 * identity never renders with "law-firm-local" as its accessible name.
 */
function mmp_child_brand_name(): string {
	return (string) apply_filters(
		'mmp_brand_name',
		__( 'Mohamed Mahmoud & Partners', 'mmp-law-child' )
	);
}

/**
 * The site wordmark, linked home.
 *
 * Uses the custom logo when one has been set in the Customizer. Until then,
 * the supplied horizontal brand lockup ships with the child theme, so a fresh
 * install presents the real identity instead of a temporary text wordmark.
 *
 * @param string $class Class attribute for the anchor.
 */
function mmp_child_brand( string $class ): void {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$bundled = get_stylesheet_directory() . '/assets/images/mmp-logo-horizontal.png';
	$name    = mmp_child_brand_name();
	?>
	<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<?php
		if ( $logo_id > 0 ) {
			echo wp_get_attachment_image(
				$logo_id,
				'full',
				false,
				array(
					'class' => 'mmp-brand__logo',
					'alt'   => esc_attr( $name ),
				)
			);
		} elseif ( file_exists( $bundled ) ) {
			$size = wp_getimagesize( $bundled );

			printf(
				'<img class="mmp-brand__logo" src="%1$s" alt="%2$s"%3$s%4$s decoding="async" />',
				esc_url( get_stylesheet_directory_uri() . '/assets/images/mmp-logo-horizontal.png' ),
				esc_attr( $name ),
				is_array( $size ) ? ' width="' . esc_attr( (string) $size[0] ) . '"' : '',
				is_array( $size ) ? ' height="' . esc_attr( (string) $size[1] ) . '"' : ''
			);
		} else {
			printf( '<span class="mmp-brand__name">%s</span>', esc_html( $name ) );
		}
		?>
	</a>
	<?php
}

/**
 * LinkedIn link, rendered only when the firm settings hold a URL.
 *
 * @param string $class Class attribute for the anchor.
 */
function mmp_child_linkedin_link( string $class ): void {
	$url = mmp_child_firm_detail( 'linkedin_url' );

	if ( '' === $url ) {
		return;
	}
	?>
	<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( $url ); ?>"
		rel="noopener noreferrer" target="_blank">
		<?php mmp_child_linkedin_icon(); ?>
		<span class="mmp-visually-hidden">
			<?php esc_html_e( 'The firm on LinkedIn (opens in a new tab)', 'mmp-law-child' ); ?>
		</span>
	</a>
	<?php
}

/**
 * Primary navigation list.
 *
 * Shared by the overlay and the footer so the two can never list different
 * pages. Falls back to published top-level pages when no menu has been
 * assigned yet.
 *
 * Both call sites wrap this in a <nav> that already carries its own
 * accessible name, so the list itself is left unlabelled rather than
 * repeating that name to a screen reader twice.
 *
 * @param string $class Class attribute for the generated list.
 */
function mmp_child_nav_menu( string $class ): void {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => '',
			'menu_class'     => $class,
			'menu_id'        => '',
			'depth'          => 1,
			'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
			'fallback_cb'    => 'mmp_child_menu_fallback',
		)
	);
}

/**
 * Fallback navigation, used when no menu has been assigned to the primary
 * location yet.
 *
 * Uses the approved information architecture and friendly public labels.
 * A menu assigned in WordPress still takes priority; this is only the clean
 * default before the client creates one.
 *
 * The list class is read back out of the arguments wp_nav_menu passes in,
 * so the fallback inherits whatever class the caller asked for instead of
 * hardcoding one place's styling into both.
 *
 * @param array<string, mixed> $args Arguments wp_nav_menu was called with.
 */
function mmp_child_menu_fallback( array $args = array() ): void {
	$class = isset( $args['menu_class'] ) ? (string) $args['menu_class'] : '';
	$items = array(
		array(
			'label'   => __( 'Home', 'mmp-law-child' ),
			'url'     => home_url( '/' ),
			'current' => is_front_page(),
		),
	);
	$pages = array(
		'about'         => __( 'About', 'mmp-law-child' ),
		'our-practices' => __( 'Practice Areas', 'mmp-law-child' ),
		'people'        => __( 'Lawyers', 'mmp-law-child' ),
		'latest-news'   => __( 'Latest News', 'mmp-law-child' ),
		'our-insights'  => __( 'Our Insights', 'mmp-law-child' ),
	);

	foreach ( $pages as $slug => $label ) {
		$page = get_page_by_path( $slug );

		if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
			continue;
		}

		$url = get_permalink( $page );

		if ( is_string( $url ) ) {
			$items[] = array(
				'label'   => $label,
				'url'     => $url,
				'current' => is_page( $page->ID ),
			);
		}
	}

	$posts_page = (int) get_option( 'page_for_posts' );

	if ( 0 < $posts_page && 'publish' === get_post_status( $posts_page ) ) {
		$url = get_permalink( $posts_page );

		if ( is_string( $url ) ) {
			$items[] = array(
				'label'   => __( 'Insights', 'mmp-law-child' ),
				'url'     => $url,
				'current' => is_home(),
			);
		}
	}

	$contact = get_page_by_path( 'contact' );

	if ( $contact instanceof WP_Post && 'publish' === $contact->post_status ) {
		$url = get_permalink( $contact );

		if ( is_string( $url ) ) {
			$items[] = array(
				'label'   => __( 'Contact', 'mmp-law-child' ),
				'url'     => $url,
				'current' => is_page( $contact->ID ),
			);
		}
	}

	$links = '';

	foreach ( $items as $item ) {
		$links .= sprintf(
			'<li class="menu-item%1$s"><a href="%2$s">%3$s</a></li>',
			$item['current'] ? ' current-menu-item current_page_item' : '',
			esc_url( (string) $item['url'] ),
			esc_html( (string) $item['label'] )
		);
	}

	printf(
		'<ul class="%1$s">%2$s</ul>',
		esc_attr( $class ),
		wp_kses_post( $links )
	);
}

/* -----------------------------------------------------------------------
 * Render
 * -------------------------------------------------------------------- */

/**
 * Render the site header.
 */
function mmp_child_render_header(): void {
	$classes = array(
		'mmp-header',
		mmp_child_header_is_overlay() ? 'mmp-header--floats' : 'mmp-header--solid',
	);
	?>
	<header class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-mmp-header>
		<div class="mmp-shell mmp-header__inner">

			<?php mmp_child_brand( 'mmp-header__brand mmp-brand' ); ?>

			<nav class="mmp-header__nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'mmp-law-child' ); ?>">
				<?php mmp_child_nav_menu( 'mmp-header__nav-list' ); ?>
			</nav>

			<div class="mmp-header__actions">
				<button class="mmp-header__toggle" type="button"
					aria-expanded="false" aria-controls="mmp-menu" data-mmp-menu-open>
					<span class="mmp-header__burger" aria-hidden="true"></span>
					<span class="mmp-header__toggle-text"><?php esc_html_e( 'Menu', 'mmp-law-child' ); ?></span>
				</button>

			</div>

		</div>
	</header>

	<?php
	mmp_child_render_menu();
}
add_action( 'generate_header', 'mmp_child_render_header' );

/**
 * Render the overlay menu.
 *
 * Present in the document on every request whether or not it is open, so the
 * links are crawlable and reachable without scripts. The open state is a data
 * attribute set by nav.js, and the stylesheet only hides the panel once the
 * document is known to be running scripts.
 */
function mmp_child_render_menu(): void {
	$firm        = mmp_child_firm_details();
	$contact_url = mmp_child_contact_url();
	?>
	<div class="mmp-menu" id="mmp-menu" data-mmp-menu data-open="false">
		<div class="mmp-menu__panel">

			<div class="mmp-shell mmp-menu__top">

				<?php mmp_child_brand( 'mmp-brand' ); ?>

				<div class="mmp-menu__controls">
					<?php mmp_child_linkedin_link( 'mmp-menu__social' ); ?>

					<button class="mmp-menu__close" type="button" data-mmp-menu-close>
						<span class="mmp-menu__cross" aria-hidden="true"></span>
						<span class="mmp-menu__close-text"><?php esc_html_e( 'Close', 'mmp-law-child' ); ?></span>
					</button>
				</div>

			</div>

			<div class="mmp-shell mmp-menu__body">

				<nav class="mmp-menu__nav" aria-labelledby="mmp-menu-heading">
					<h2 id="mmp-menu-heading" class="mmp-visually-hidden">
						<?php esc_html_e( 'Site navigation', 'mmp-law-child' ); ?>
					</h2>

					<?php mmp_child_nav_menu( 'mmp-menu__list' ); ?>
				</nav>

				<div class="mmp-menu__aside">

					<?php if ( '' !== $firm['address'] ) : ?>
						<p class="mmp-menu__label"><?php esc_html_e( 'Office', 'mmp-law-child' ); ?></p>
						<address class="mmp-menu__address"><?php echo nl2br( esc_html( $firm['address'] ) ); ?></address>
					<?php endif; ?>

					<?php if ( '' !== $firm['email'] && is_email( $firm['email'] ) ) : ?>
						<p class="mmp-menu__label"><?php esc_html_e( 'Enquiries', 'mmp-law-child' ); ?></p>
						<p class="mmp-menu__line">
							<a href="<?php echo esc_url( 'mailto:' . $firm['email'] ); ?>">
								<?php echo esc_html( antispambot( $firm['email'] ) ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $contact_url ) : ?>
						<p class="mmp-menu__line">
							<a class="mmp-pill" href="<?php echo esc_url( $contact_url ); ?>">
								<?php esc_html_e( 'Get in touch', 'mmp-law-child' ); ?>
							</a>
						</p>
					<?php endif; ?>

				</div>

			</div>

			<?php mmp_child_arches( 'mmp-menu__mark' ); ?>

		</div>
	</div>
	<?php
}
