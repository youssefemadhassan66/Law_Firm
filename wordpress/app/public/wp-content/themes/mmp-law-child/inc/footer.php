<?php
/**
 * Site footer.
 *
 * Rendered through the 'generate_before_footer' action rather than by
 * overriding footer.php. GeneratePress's footer.php closes the #page and
 * .site-content wrappers opened by header.php before firing that hook, so our
 * markup sits outside them and is full width on every template without any
 * container reset. Copying the parent template just to add markup would also
 * mean re-shipping its wrapper logic and re-checking it after every
 * GeneratePress update.
 *
 * The copyright line is left to GeneratePress and filtered, so the theme keeps
 * a single source of truth for that string.
 *
 * PHP baseline: 8.1.
 *
 * @package MMP_Law_Child
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render the site footer.
 */
function mmp_child_render_footer(): void {
	$firm        = mmp_child_firm_details();
	$contact_url = mmp_child_contact_url();

	/**
	 * Short positioning line under the wordmark.
	 *
	 * PLACEHOLDER - pending the client's own wording.
	 *
	 * @param string $summary Footer summary line.
	 */
	$summary = (string) apply_filters(
		'mmp_footer_summary',
		__( 'An independent Egyptian law firm advising businesses, investors and institutions on the matters that decide their position.', 'mmp-law-child' )
	);

	/**
	 * Office hours.
	 *
	 * PLACEHOLDER - pending confirmation from the firm.
	 *
	 * @param string $hours Working days and times.
	 */
	$hours = (string) apply_filters(
		'mmp_footer_hours',
		__( 'Sunday to Thursday, 9:00 to 17:00', 'mmp-law-child' )
	);

	/**
	 * Invitation line above the enquiry button.
	 *
	 * PLACEHOLDER - pending the client's own wording.
	 *
	 * @param string $invite Short line introducing the enquiry button.
	 */
	$invite = (string) apply_filters(
		'mmp_footer_invite',
		__( 'Tell us where you stand and we will tell you what it means, in writing, before any engagement begins.', 'mmp-law-child' )
	);

	$has_office = '' !== $firm['address'] || '' !== $hours;
	$has_reach  = '' !== $firm['phone'] || '' !== $firm['email'] || '' !== $contact_url;
	?>
	<footer class="mmp-footer mmp-band--dark" role="contentinfo">
		<div class="mmp-shell mmp-footer__inner">

			<div class="mmp-footer__brand">
				<?php mmp_child_arches( 'mmp-footer__mark' ); ?>

				<p class="mmp-footer__wordmark">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
					</a>
				</p>

				<?php if ( '' !== $summary ) : ?>
					<p class="mmp-footer__summary"><?php echo esc_html( $summary ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $firm['linkedin_url'] ) : ?>
					<p class="mmp-footer__social">
						<a class="mmp-footer__social-link" href="<?php echo esc_url( $firm['linkedin_url'] ); ?>"
							rel="noopener noreferrer" target="_blank">
							<?php mmp_child_linkedin_icon(); ?>
							<span><?php esc_html_e( 'Follow the firm on LinkedIn', 'mmp-law-child' ); ?></span>
						</a>
					</p>
				<?php endif; ?>
			</div>

			<nav class="mmp-footer__nav" aria-labelledby="mmp-footer-nav-heading">
				<h2 id="mmp-footer-nav-heading" class="mmp-footer__heading">
					<?php esc_html_e( 'Site', 'mmp-law-child' ); ?>
				</h2>

				<?php mmp_child_nav_menu( 'mmp-footer__menu' ); ?>
			</nav>

			<?php if ( $has_office ) : ?>
				<div class="mmp-footer__office">
					<h2 class="mmp-footer__heading"><?php esc_html_e( 'Office', 'mmp-law-child' ); ?></h2>

					<?php if ( '' !== $firm['address'] ) : ?>
						<address class="mmp-footer__address"><?php echo nl2br( esc_html( $firm['address'] ) ); ?></address>
					<?php endif; ?>

					<?php if ( '' !== $firm['map_url'] ) : ?>
						<p class="mmp-footer__line">
							<a class="mmp-link" href="<?php echo esc_url( $firm['map_url'] ); ?>"
								rel="noopener noreferrer" target="_blank">
								<?php esc_html_e( 'View on map', 'mmp-law-child' ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $hours ) : ?>
						<p class="mmp-footer__line"><?php echo esc_html( $hours ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_reach ) : ?>
				<div class="mmp-footer__reach">
					<h2 class="mmp-footer__heading"><?php esc_html_e( 'Get in touch', 'mmp-law-child' ); ?></h2>

					<?php if ( '' !== $invite ) : ?>
						<p class="mmp-footer__invite"><?php echo esc_html( $invite ); ?></p>
					<?php endif; ?>

					<?php if ( '' !== $firm['phone'] ) : ?>
						<p class="mmp-footer__line">
							<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $firm['phone'] ) ); ?>">
								<?php echo esc_html( $firm['phone'] ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $firm['email'] && is_email( $firm['email'] ) ) : ?>
						<p class="mmp-footer__line">
							<a href="<?php echo esc_url( 'mailto:' . $firm['email'] ); ?>">
								<?php echo esc_html( antispambot( $firm['email'] ) ); ?>
							</a>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $contact_url ) : ?>
						<p class="mmp-footer__line">
							<a class="mmp-pill" href="<?php echo esc_url( $contact_url ); ?>">
								<?php esc_html_e( 'Make an enquiry', 'mmp-law-child' ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>

		<?php
		/*
		 * A real anchor rather than a scripted button, so it works with
		 * JavaScript unavailable. nav.js only adds the visibility class and
		 * the smooth scroll; #page is GeneratePress's site container, which
		 * is present on every template.
		 */
		?>
		<a class="mmp-to-top" href="#page" data-mmp-to-top>
			<span class="mmp-to-top__arrow" aria-hidden="true"></span>
			<span class="mmp-visually-hidden"><?php esc_html_e( 'Back to top', 'mmp-law-child' ); ?></span>
		</a>
	</footer>
	<?php
}
add_action( 'generate_before_footer', 'mmp_child_render_footer' );

/**
 * Replace the GeneratePress copyright line.
 *
 * A law firm's footer needs the registered practice name and the year, not a
 * theme credit. Escaped here because GeneratePress echoes the filtered value
 * directly.
 *
 * @param string $copyright Default GeneratePress copyright markup.
 * @return string
 */
function mmp_child_copyright( $copyright ): string {
	unset( $copyright );

	return sprintf(
		'<span class="mmp-copyright">%s</span>',
		esc_html(
			sprintf(
				/* translators: 1: current year, 2: site name. */
				__( '&copy; %1$s %2$s. All rights reserved.', 'mmp-law-child' ),
				wp_date( 'Y' ),
				get_bloginfo( 'name' )
			)
		)
	);
}
add_filter( 'generate_copyright', 'mmp_child_copyright' );
