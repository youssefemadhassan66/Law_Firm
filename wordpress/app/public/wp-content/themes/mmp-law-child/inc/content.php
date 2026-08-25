<?php
/**
 * Content helpers for the front-end templates.
 *
 * Everything here reads content the client owns - the post types registered
 * by mmp-law-core, and the firm details stored by that plugin's settings
 * page. Where no content exists yet, these helpers return filterable
 * placeholders so an unfinished site still renders as a complete page.
 *
 * Placeholders are deliberately limited to generic, non-factual material.
 * People, published writing and client testimonials are never invented: a law
 * firm cannot ship fabricated practitioners or fabricated client praise, so
 * those sections hide themselves until real content exists.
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
 * Firm details saved by mmp-law-core.
 *
 * Always returns the full set of keys so callers can read one without first
 * checking whether the option has ever been saved.
 *
 * @return array{phone: string, email: string, address: string, map_url: string, linkedin_url: string}
 */
function mmp_child_firm_details(): array {
	$defaults = array(
		'phone'        => '',
		'email'        => '',
		'address'      => '',
		'map_url'      => '',
		'linkedin_url' => '',
	);

	$saved = get_option( 'mmp_firm_details', array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$details = array();

	foreach ( $defaults as $key => $fallback ) {
		$details[ $key ] = isset( $saved[ $key ] ) ? (string) $saved[ $key ] : $fallback;
	}

	return $details;
}

/**
 * Read a single firm detail.
 *
 * @param string $key One of phone, email, address, map_url, linkedin_url.
 */
function mmp_child_firm_detail( string $key ): string {
	$details = mmp_child_firm_details();

	return $details[ $key ] ?? '';
}

/**
 * Permalink for a published page, by slug.
 *
 * Returns an empty string when the page does not exist or is not published,
 * so callers can omit a link rather than render one that 404s.
 *
 * @param string $slug Page slug.
 */
function mmp_child_page_url( string $slug ): string {
	$page = get_page_by_path( $slug );

	if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
		return '';
	}

	$permalink = get_permalink( $page );

	return is_string( $permalink ) ? $permalink : '';
}

/**
 * The concentric arch motif taken from the firm's logo mark.
 *
 * Kept in one place so the geometry cannot drift between the few locations
 * allowed to use it. Decorative, so it is hidden from assistive technology at
 * every call site.
 *
 * @param string $class Class attribute for the SVG element.
 */
function mmp_child_arches( string $class ): void {
		printf(
			'<svg class="%s" viewBox="0 0 200 300" fill="none" aria-hidden="true" focusable="false">'
				. '<path d="M9 300V109a91 91 0 0 1 182 0v191" stroke="currentColor" stroke-width="1.5" />'
				. '<path d="M41 300V125a59 59 0 0 1 118 0v175" stroke="currentColor" stroke-width="1.5" />'
				. '<path d="M73 300V141a27 27 0 0 1 54 0v159" stroke="currentColor" stroke-width="1.5" />'
				. '</svg>',
			esc_attr( $class )
		);
}

/**
 * Line icon for a practice area, keyed by slug.
 *
 * Static inline SVG rather than an icon font or sprite so the icons inherit
 * currentColor and cost no extra request. Matching is substring-based on the
 * slug, so real mmp_practice slugs such as "corporate-and-commercial" resolve
 * without an exact map entry. Unknown or empty slugs fall back to the scales,
 * which read as "law" in every context.
 *
 * Decorative: hidden from assistive technology at every call site.
 *
 * @param string $slug Practice slug.
 */
function mmp_child_practice_icon( string $slug ): void {
	$slug = strtolower( $slug );

	if ( str_contains( $slug, 'bank' ) || str_contains( $slug, 'financ' ) ) {
		$path = '<path d="m12 2 8 5H4l8-5Z" /><path d="M5 10v7" /><path d="M9.5 10v7" /><path d="M14.5 10v7" /><path d="M19 10v7" /><path d="M3 20h18" />';
	} elseif ( str_contains( $slug, 'merger' ) || str_contains( $slug, 'acquisition' ) || str_contains( $slug, 'transaction' ) ) {
		$path = '<path d="M17 8H7" /><path d="m10 5-3 3 3 3" /><path d="M7 16h10" /><path d="m14 13 3 3-3 3" />';
	} elseif ( str_contains( $slug, 'estate' ) || str_contains( $slug, 'construction' ) || str_contains( $slug, 'property' ) ) {
		$path = '<rect x="5" y="3" width="14" height="18" rx="1" /><path d="M9 7h2" /><path d="M13 7h2" /><path d="M9 11h2" /><path d="M13 11h2" /><path d="M9 15h2" /><path d="M13 15h2" /><path d="M10 21v-3h4v3" />';
	} elseif ( str_contains( $slug, 'employment' ) || str_contains( $slug, 'labour' ) || str_contains( $slug, 'labor' ) ) {
		$path = '<circle cx="12" cy="7" r="4" /><path d="M19 21v-1a6 6 0 0 0-6-6h-2a6 6 0 0 0-6 6v1" />';
	} elseif ( str_contains( $slug, 'dispute' ) || str_contains( $slug, 'litigation' ) || str_contains( $slug, 'arbitration' ) ) {
		$path = '<path d="m14 13-7.5 7.5a2.12 2.12 0 0 1-3-3L11 10" /><path d="m16 16 6-6" /><path d="m8 8 6-6" /><path d="m9 7 8 8" /><path d="m21 11-8-8" />';
	} elseif ( str_contains( $slug, 'family' ) || str_contains( $slug, 'personal' ) ) {
		$path = '<path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" /><path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" /><path d="M7 21h10" /><path d="M12 3v18" /><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />';
	} else {
		// Corporate, commercial, and anything unrecognised.
		$path = '<rect x="3" y="7" width="18" height="13" rx="2" /><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" /><path d="M3 12h18" />';
	}

	printf(
		'<svg class="mmp-practice__icon-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"'
			. ' stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		$path
	);
}

/**
 * Practice areas for the front page.
 *
 * Real mmp_practice entries win. When none are published the list falls back
 * to the generic headings a commercial firm would expect to see, so the page
 * has a working shape before the client writes their own. Each fallback item
 * carries an empty URL, which the template renders as plain text rather than
 * as a link to nowhere.
 *
 * @param int $limit Maximum number of items.
 * @return array<int, array{title: string, summary: string, url: string, slug: string}>
 */
function mmp_child_practice_items( int $limit = 6 ): array {
	$query = new WP_Query(
		array(
			'post_type'              => 'mmp_practice',
			'post_status'            => 'publish',
			'posts_per_page'         => $limit,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

	$items = array();

	foreach ( $query->posts as $practice ) {
		if ( ! $practice instanceof WP_Post ) {
			continue;
		}

		$permalink = get_permalink( $practice );

		$items[] = array(
			'title'   => get_the_title( $practice ),
			'summary' => has_excerpt( $practice ) ? get_the_excerpt( $practice ) : '',
			'url'     => is_string( $permalink ) ? $permalink : '',
			'slug'    => $practice->post_name,
		);
	}

	if ( array() !== $items ) {
		return $items;
	}

	/**
	 * Placeholder practice areas.
	 *
	 * PLACEHOLDER - shown only while no mmp_practice entries are published.
	 *
	 * @param array<int, array{title: string, summary: string, url: string, slug: string}> $items Placeholder list.
	 */
	return (array) apply_filters(
		'mmp_home_practice_placeholders',
		array(
			array(
				'title'   => __( 'Corporate and commercial', 'mmp-law-child' ),
				'summary' => __( 'Formation, governance, shareholder arrangements and the everyday contracts a business actually runs on.', 'mmp-law-child' ),
				'url'     => '',
				'slug'    => 'corporate-commercial',
			),
			array(
				'title'   => __( 'Banking and finance', 'mmp-law-child' ),
				'summary' => __( 'Lending, security packages and regulatory questions, for borrowers and financiers alike.', 'mmp-law-child' ),
				'url'     => '',
				'slug'    => 'banking-finance',
			),
			array(
				'title'   => __( 'Mergers and acquisitions', 'mmp-law-child' ),
				'summary' => __( 'Diligence that finds the real risk, and documentation that puts it where it belongs.', 'mmp-law-child' ),
				'url'     => '',
				'slug'    => 'mergers-acquisitions',
			),
			array(
				'title'   => __( 'Real estate and construction', 'mmp-law-child' ),
				'summary' => __( 'Acquisition, development and the contractual chain that keeps a project moving.', 'mmp-law-child' ),
				'url'     => '',
				'slug'    => 'real-estate-construction',
			),
			array(
				'title'   => __( 'Employment and labour', 'mmp-law-child' ),
				'summary' => __( 'Workforce structuring, exits, and the disputes that follow when they are handled badly elsewhere.', 'mmp-law-child' ),
				'url'     => '',
				'slug'    => 'employment-labour',
			),
			array(
				'title'   => __( 'Dispute resolution and arbitration', 'mmp-law-child' ),
				'summary' => __( 'Litigation and arbitration led by the people who will argue it, not delegated after the pitch.', 'mmp-law-child' ),
				'url'     => '',
				'slug'    => 'dispute-resolution-arbitration',
			),
		)
	);
}

/**
 * Published lawyers, for the front-page rail.
 *
 * Never falls back to placeholders. Invented practitioners would misrepresent
 * the firm, so the section hides itself instead.
 *
 * @param int $limit Maximum number of profiles.
 */
function mmp_child_lawyers_query( int $limit = 8 ): WP_Query {
	return new WP_Query(
		array(
			'post_type'              => 'mmp_lawyer',
			'post_status'            => 'publish',
			'posts_per_page'         => $limit,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
}

/**
 * Render the closing contact band.
 *
 * Shared by the front page and the About page so the two cannot drift apart.
 * Every element is optional: with no contact page and no firm details saved,
 * the band still renders its statement and simply carries no links, rather
 * than showing a button that goes nowhere.
 *
 * @param string $heading Band heading.
 * @param string $body    Supporting line. Pass an empty string to omit.
 */
function mmp_child_contact_band( string $heading, string $body = '' ): void {
	$contact_url = mmp_child_contact_url();
	$email       = mmp_child_firm_detail( 'email' );
	$phone       = mmp_child_firm_detail( 'phone' );
	$heading_id  = 'mmp-contact-heading';
	?>
	<section class="mmp-contact" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
		<div class="mmp-shell mmp-contact__inner">

			<div class="mmp-contact__copy">
				<p class="mmp-eyebrow"><?php esc_html_e( 'Speak with the firm', 'mmp-law-child' ); ?></p>

				<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="mmp-contact__heading">
					<?php echo esc_html( $heading ); ?>
				</h2>

				<?php if ( '' !== $body ) : ?>
					<p class="mmp-contact__body"><?php echo esc_html( $body ); ?></p>
				<?php endif; ?>
			</div>

			<div class="mmp-contact__actions">
				<?php if ( '' !== $contact_url ) : ?>
					<a class="mmp-button" href="<?php echo esc_url( $contact_url ); ?>">
						<?php esc_html_e( 'Make an enquiry', 'mmp-law-child' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( '' !== $email && is_email( $email ) ) : ?>
					<p class="mmp-contact__line">
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
							<?php echo esc_html( antispambot( $email ) ); ?>
						</a>
					</p>
				<?php endif; ?>

				<?php if ( '' !== $phone ) : ?>
					<p class="mmp-contact__line">
						<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
							<?php echo esc_html( $phone ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>

		</div>
	</section>
	<?php
}

/**
 * Render one lawyer card.
 *
 * Shared by the front-page rail and the About page grid. Must be called
 * inside a loop that has already set up the post.
 */
function mmp_child_person_card(): void {
	$position = (string) get_post_meta( get_the_ID(), 'mmp_position', true );
	?>
	<li class="mmp-person">
		<a class="mmp-person__link" href="<?php the_permalink(); ?>">
			<div class="mmp-person__media">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php
					the_post_thumbnail(
						'medium_large',
						array(
							'class'    => 'mmp-person__image',
							'loading'  => 'lazy',
							'decoding' => 'async',
							'alt'      => '',
						)
					);
					?>
				<?php else : ?>
					<span class="mmp-person__image mmp-person__image--placeholder" aria-hidden="true"></span>
				<?php endif; ?>
			</div>

			<h3 class="mmp-person__name"><?php the_title(); ?></h3>

			<?php if ( '' !== $position ) : ?>
				<p class="mmp-person__position"><?php echo esc_html( $position ); ?></p>
			<?php endif; ?>
		</a>
	</li>
	<?php
}

/**
 * Published articles, optionally limited to a WordPress category.
 *
 * "News" and "Insights" are ordinary post categories rather than bespoke
 * content types. The client can write in the familiar Posts editor, then
 * choose the relevant category. The starter "Hello world" post is always
 * excluded so a new WordPress install never presents sample content as a firm
 * publication.
 *
 * @param string $category_slug Empty for all categories, otherwise a category slug.
 * @param int    $limit         Maximum number of posts.
 */
function mmp_child_articles_query( string $category_slug = '', int $limit = 9 ): WP_Query {
	$default_post_id = (int) get_option( 'default_post' );
	$category_slug   = sanitize_title( $category_slug );

	$args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, $limit ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	if ( '' !== $category_slug ) {
		$args['category_name'] = $category_slug;
	}

	if ( 0 < $default_post_id ) {
		$args['post__not_in'] = array( $default_post_id );
	}

	return new WP_Query( $args );
}

/**
 * Latest published Insights, for the front-page insights band.
 *
 * Never falls back to placeholders, for the same reason as the people rail:
 * a firm cannot display writing it has not published. The default WordPress
 * sample post is excluded by mmp_child_articles_query().
 *
 * @param int $limit Maximum number of posts.
 */
function mmp_child_insights_query( int $limit = 3 ): WP_Query {
	$category_slug = (string) apply_filters( 'mmp_home_insights_category_slug', 'insights' );

	return mmp_child_articles_query( $category_slug, $limit );
}

/**
 * LinkedIn glyph.
 *
 * Inline rather than an icon font or a sprite so it inherits currentColor and
 * costs no extra request. Decorative here: every call site pairs it with a
 * visually hidden label, so it is hidden from assistive technology.
 */
function mmp_child_linkedin_icon(): void {
	echo '<svg class="mmp-icon mmp-icon--linkedin" viewBox="0 0 24 24" fill="currentColor"'
		. ' aria-hidden="true" focusable="false">'
		. '<path d="M6.94 5.5a1.94 1.94 0 1 1-3.88 0 1.94 1.94 0 0 1 3.88 0Z" />'
		. '<path d="M3.2 8.98h3.6V21H3.2V8.98Z" />'
		. '<path d="M9.06 8.98h3.45v1.64h.05c.48-.9 1.65-1.85 3.4-1.85 3.63 0 4.31 2.36 4.31 5.42V21h-3.6'
		. 'v-5.89c0-1.41-.03-3.22-1.98-3.22-1.98 0-2.28 1.53-2.28 3.11V21H9.06V8.98Z" />'
		. '</svg>';
}
