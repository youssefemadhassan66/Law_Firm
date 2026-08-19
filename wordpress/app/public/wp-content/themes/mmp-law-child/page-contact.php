<?php
/**
 * Contact page template.
 *
 * WordPress picks this up automatically for the page with the slug "contact"
 * (template hierarchy: page-{slug}.php). Nothing here is tied to a page ID.
 *
 * Content ownership:
 * - Title and the introductory body come from the page itself, so the client
 *   edits them in Gutenberg.
 * - The lede uses the page excerpt when one is set.
 * - Telephone, email, address, map and LinkedIn all come from the mmp-law-core
 *   firm settings. Every one of them is optional, and the whole "direct
 *   routes" band hides itself when none has been filled in - an office panel
 *   with three blank rows is worse than no panel.
 * - The enquiry form itself lives in inc/contact-form.php.
 *
 * The closing mmp_child_contact_band() used by the front page and About is
 * deliberately absent: on the contact page it would be an invitation to go
 * to the page the reader is already on.
 *
 * PHP baseline: 8.1.
 *
 * @package MMP_Law_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$mmp_details = mmp_child_firm_details();
$mmp_email   = $mmp_details['email'];
$mmp_phone   = $mmp_details['phone'];
$mmp_address = $mmp_details['address'];
$mmp_map     = $mmp_details['map_url'];
$mmp_social  = $mmp_details['linkedin_url'];

/*
 * Whether anything at all is available for the direct-routes band. Checked
 * once here rather than repeated inside the markup.
 */
$mmp_has_routes = '' !== $mmp_phone
	|| ( '' !== $mmp_email && is_email( $mmp_email ) )
	|| '' !== $mmp_address
	|| '' !== $mmp_social;
?>

<main id="mmp-contact-page" class="mmp-contact-page">

	<?php
	while ( have_posts() ) :
		the_post();

		$mmp_lede = has_excerpt() ? get_the_excerpt() : '';

		if ( '' === $mmp_lede ) {
			/**
			 * Fallback lede for the contact page header.
			 *
			 * PLACEHOLDER - used only until the page excerpt is filled in.
			 *
			 * @param string $lede Introductory sentence.
			 */
			$mmp_lede = (string) apply_filters(
				'mmp_contact_lede',
				__( 'Tell us what has happened. A lawyer reads every enquiry that arrives here.', 'mmp-law-child' )
			);
		}
		?>

		<?php
		/*
		 * Every page opens on a dark band: the front page with a tall hero,
		 * inner pages with a short header like this one.
		 */
		?>
		<section class="mmp-contact-page__header mmp-band--dark" aria-labelledby="mmp-contact-page-heading">
			<div class="mmp-shell mmp-contact-page__header-inner">
				<p class="mmp-eyebrow"><?php esc_html_e( 'Contact', 'mmp-law-child' ); ?></p>

				<h1 id="mmp-contact-page-heading" class="mmp-contact-page__heading"><?php the_title(); ?></h1>

				<hr class="mmp-rule" />

				<p class="mmp-contact-page__lede"><?php echo esc_html( $mmp_lede ); ?></p>
			</div>
		</section>

		<?php
		/*
		 * Direct routes before the form. Someone with a live problem wants a
		 * telephone number, not a text box; making them scroll past a form to
		 * find one would be a small daily insult to the firm's actual clients.
		 */
		if ( $mmp_has_routes ) :
			?>
			<section class="mmp-routes" aria-labelledby="mmp-routes-heading">
				<div class="mmp-shell mmp-routes__inner">

					<h2 id="mmp-routes-heading" class="mmp-routes__heading">
						<?php esc_html_e( 'Reach the office directly.', 'mmp-law-child' ); ?>
					</h2>

					<ul class="mmp-routes__list" role="list">

						<?php if ( '' !== $mmp_phone ) : ?>
							<li class="mmp-route">
								<h3 class="mmp-route__label"><?php esc_html_e( 'Telephone', 'mmp-law-child' ); ?></h3>

								<p class="mmp-route__value">
									<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mmp_phone ) ); ?>">
										<?php echo esc_html( $mmp_phone ); ?>
									</a>
								</p>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $mmp_email && is_email( $mmp_email ) ) : ?>
							<li class="mmp-route">
								<h3 class="mmp-route__label"><?php esc_html_e( 'Email', 'mmp-law-child' ); ?></h3>

								<?php
								/*
								 * antispambot() entity-encodes the visible address. It is not
								 * real protection, but it costs nothing and defeats the
								 * simplest scrapers.
								 */
								?>
								<p class="mmp-route__value">
									<a href="<?php echo esc_url( 'mailto:' . $mmp_email ); ?>">
										<?php echo esc_html( antispambot( $mmp_email ) ); ?>
									</a>
								</p>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $mmp_address ) : ?>
							<li class="mmp-route">
								<h3 class="mmp-route__label"><?php esc_html_e( 'Office', 'mmp-law-child' ); ?></h3>

								<?php
								/*
								 * The address is a plain textarea value, so nl2br() on the
								 * escaped string is what turns the client's line breaks into
								 * a postal layout. Escaped first, then formatted - never the
								 * other way round.
								 */
								?>
								<p class="mmp-route__value mmp-route__value--address">
									<?php echo nl2br( esc_html( $mmp_address ) ); ?>
								</p>

								<?php if ( '' !== $mmp_map ) : ?>
									<?php
									/*
									 * A link out rather than an embedded map. An iframe from a
									 * map provider sets third-party cookies and phones home on
									 * every page view, which is a consent question the firm has
									 * not been asked yet. A link moves that decision to the
									 * moment the visitor chooses it.
									 */
									?>
									<p class="mmp-route__aside">
										<a class="mmp-link" href="<?php echo esc_url( $mmp_map ); ?>" target="_blank" rel="noopener noreferrer">
											<?php esc_html_e( 'Open in maps', 'mmp-law-child' ); ?>
											<span class="mmp-visually-hidden"><?php esc_html_e( '(opens in a new tab)', 'mmp-law-child' ); ?></span>
										</a>
									</p>
								<?php endif; ?>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $mmp_social ) : ?>
							<li class="mmp-route">
								<h3 class="mmp-route__label"><?php esc_html_e( 'Elsewhere', 'mmp-law-child' ); ?></h3>

								<p class="mmp-route__value">
									<a href="<?php echo esc_url( $mmp_social ); ?>" target="_blank" rel="noopener noreferrer">
										<?php esc_html_e( 'The firm on LinkedIn', 'mmp-law-child' ); ?>
										<span class="mmp-visually-hidden"><?php esc_html_e( '(opens in a new tab)', 'mmp-law-child' ); ?></span>
									</a>
								</p>
							</li>
						<?php endif; ?>

					</ul>

				</div>
			</section>
			<?php
		endif;
		?>

		<section class="mmp-enquiry" id="mmp-enquiry" aria-labelledby="mmp-enquiry-heading">
			<div class="mmp-shell mmp-enquiry__inner">

				<div class="mmp-enquiry__aside">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Make an enquiry', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-enquiry-heading" class="mmp-enquiry__heading">
						<?php esc_html_e( 'Write to the firm.', 'mmp-law-child' ); ?>
					</h2>

					<?php
					/*
					 * The page body sits here rather than in a band of its own: on a
					 * contact page anything the client writes is context for the form,
					 * not a separate essay.
					 */
					if ( '' !== trim( (string) get_the_content() ) ) :
						?>
						<div class="mmp-enquiry__prose entry-content">
							<?php the_content(); ?>
						</div>
						<?php
					endif;
					?>

					<?php
					/*
					 * PLACEHOLDER wording. The substance is standard practice for a law
					 * firm's enquiry form, but it is a statement about the firm's
					 * professional obligations, so it needs the client's own sign-off
					 * before launch. Filterable so that sign-off does not require a
					 * template edit.
					 *
					 * @param string $note Enquiry handling note.
					 */
					$mmp_note = (string) apply_filters(
						'mmp_contact_note',
						__( 'An enquiry sent here does not by itself make us your lawyers, and no lawyer-client relationship begins until we have run a conflict check and confirmed our engagement in writing. Please keep this first message to an outline, and leave anything confidential or time-critical for the conversation that follows.', 'mmp-law-child' )
					);

					if ( '' !== $mmp_note ) :
						?>
						<p class="mmp-enquiry__note"><?php echo esc_html( $mmp_note ); ?></p>
						<?php
					endif;
					?>
				</div>

				<div class="mmp-enquiry__form">
					<?php mmp_child_render_contact_form(); ?>
				</div>

			</div>
		</section>

		<?php
	endwhile;
	?>

</main>

<?php
get_footer();
