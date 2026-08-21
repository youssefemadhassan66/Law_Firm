<?php
/**
 * Editorial Contact page.
 *
 * Firm details come from mmp-law-core and the enquiry form remains in the
 * existing secured form component. This template is presentation only.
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
?>

<main id="mmp-contact-page" class="mmp-contact-page">
	<?php
	while ( have_posts() ) :
		the_post();

		$mmp_page_title = trim( (string) get_the_title() );
		$mmp_heading    = ( '' !== $mmp_page_title && 'contact' !== strtolower( $mmp_page_title ) )
			? $mmp_page_title
			: __( 'Begin with a conversation.', 'mmp-law-child' );
		$mmp_heading    = (string) apply_filters( 'mmp_contact_hero_heading', $mmp_heading );
		$mmp_lede       = has_excerpt()
			? get_the_excerpt()
			: __( 'Tell us the outline. We will listen carefully and respond directly.', 'mmp-law-child' );
		$mmp_hero_image = (string) apply_filters(
			'mmp_contact_hero_image',
			get_stylesheet_directory_uri() . '/assets/images/contact-office.jpg'
		);
		?>

		<section class="mmp-contact-hero mmp-band--dark" aria-labelledby="mmp-contact-heading">
			<div class="mmp-shell mmp-contact-hero__inner">
				<div class="mmp-contact-hero__copy">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Contact', 'mmp-law-child' ); ?></p>
					<h1 id="mmp-contact-heading" class="mmp-contact-hero__heading"><?php echo esc_html( $mmp_heading ); ?></h1>
					<hr class="mmp-rule" />
					<p class="mmp-contact-hero__lede"><?php echo esc_html( $mmp_lede ); ?></p>
				</div>

				<figure class="mmp-contact-hero__media">
					<div class="mmp-contact-hero__arch-lines" aria-hidden="true">
						<span></span><span></span><span></span><span></span>
					</div>
					<div class="mmp-contact-hero__frame">
						<img class="mmp-contact-hero__image" src="<?php echo esc_url( $mmp_hero_image ); ?>"
							alt="" width="1536" height="1024" loading="eager" fetchpriority="high" decoding="async" />
					</div>
				</figure>
			</div>
		</section>

		<section class="mmp-contact-layout" id="mmp-enquiry" aria-labelledby="mmp-enquiry-heading">
			<div class="mmp-shell mmp-contact-layout__inner">
				<aside class="mmp-contact-details" aria-labelledby="mmp-contact-details-heading">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Direct contact', 'mmp-law-child' ); ?></p>
					<h2 id="mmp-contact-details-heading" class="mmp-contact-details__heading"><?php esc_html_e( 'Reach the office.', 'mmp-law-child' ); ?></h2>

					<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
						<div class="mmp-contact-details__prose entry-content"><?php the_content(); ?></div>
					<?php endif; ?>

					<dl class="mmp-contact-details__list">
						<?php if ( '' !== $mmp_phone ) : ?>
							<div class="mmp-contact-detail">
								<dt><?php esc_html_e( 'Telephone', 'mmp-law-child' ); ?></dt>
								<dd><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $mmp_phone ) ); ?>"><?php echo esc_html( $mmp_phone ); ?></a></dd>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $mmp_email && is_email( $mmp_email ) ) : ?>
							<div class="mmp-contact-detail">
								<dt><?php esc_html_e( 'Email', 'mmp-law-child' ); ?></dt>
								<dd><a href="<?php echo esc_url( 'mailto:' . $mmp_email ); ?>"><?php echo esc_html( antispambot( $mmp_email ) ); ?></a></dd>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $mmp_address ) : ?>
							<div class="mmp-contact-detail">
								<dt><?php esc_html_e( 'Office', 'mmp-law-child' ); ?></dt>
								<dd><?php echo nl2br( esc_html( $mmp_address ) ); ?></dd>
								<?php if ( '' !== $mmp_map ) : ?>
									<a class="mmp-link" href="<?php echo esc_url( $mmp_map ); ?>" target="_blank" rel="noopener noreferrer">
										<?php esc_html_e( 'Open in maps', 'mmp-law-child' ); ?>
										<span class="mmp-visually-hidden"><?php esc_html_e( '(opens in a new tab)', 'mmp-law-child' ); ?></span>
									</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $mmp_social ) : ?>
							<div class="mmp-contact-detail">
								<dt><?php esc_html_e( 'LinkedIn', 'mmp-law-child' ); ?></dt>
								<dd><a href="<?php echo esc_url( $mmp_social ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Follow the firm', 'mmp-law-child' ); ?></a></dd>
							</div>
						<?php endif; ?>
					</dl>

					<?php
					$mmp_note = (string) apply_filters(
						'mmp_contact_note',
						__( 'Please keep the first message to an outline and do not send confidential or time-critical material. An enquiry does not create a lawyer-client relationship until conflicts are checked and an engagement is confirmed in writing.', 'mmp-law-child' )
					);
					?>
					<?php if ( '' !== $mmp_note ) : ?>
						<p class="mmp-contact-details__note"><?php echo esc_html( $mmp_note ); ?></p>
					<?php endif; ?>
				</aside>

				<div class="mmp-enquiry__form">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Make an enquiry', 'mmp-law-child' ); ?></p>
					<h2 id="mmp-enquiry-heading" class="mmp-enquiry__heading"><?php esc_html_e( 'Write to the firm.', 'mmp-law-child' ); ?></h2>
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
