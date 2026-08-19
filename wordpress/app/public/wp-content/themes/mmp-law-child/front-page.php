<?php
/**
 * Front page template.
 *
 * WordPress uses this automatically for the site front page, whether that is
 * the blog index or a static page.
 *
 * Content strategy: practice areas, people and insights are driven by real
 * content (mmp_practice, mmp_lawyer, standard posts) so the client edits them
 * in the dashboard.
 *
 * Where content does not exist yet the sections behave differently on
 * purpose. Practice areas fall back to generic headings, because those are
 * category names rather than claims about the firm. People and insights hide
 * themselves, because inventing practitioners or articles would misrepresent
 * the practice. There is no client testimonial band for the same reason - the
 * statement band in its place quotes the firm's own position, attributed to
 * the firm, and can be swapped for real approved client quotes later.
 *
 * All hero and section copy is filterable, so it can move into firm settings
 * or into page content without editing this template.
 *
 * PHP baseline: 8.1.
 *
 * @package MMP_Law_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

/**
 * Hero copy.
 *
 * PLACEHOLDER - from the approved design mockup, pending final client copy.
 *
 * @param array<string, string> $hero Hero strings.
 */
$mmp_hero = (array) apply_filters(
	'mmp_home_hero',
	array(
		'eyebrow' => __( 'Cairo, Egypt', 'mmp-law-child' ),
		'heading' => __( 'Clarity in consequential matters.', 'mmp-law-child' ),
		'lede'    => __( 'Independent counsel for business, investment and disputes, led by the lawyers who advise you.', 'mmp-law-child' ),
	)
);

$mmp_about_url   = mmp_child_page_url( 'about' );
$mmp_contact_url = mmp_child_contact_url();
$mmp_practices   = mmp_child_practice_items();
$mmp_people      = mmp_child_lawyers_query();
$mmp_insights    = mmp_child_insights_query();
?>

<main id="mmp-home" class="mmp-home">

	<?php /* Hero ------------------------------------------------------- */ ?>
	<section class="mmp-hero mmp-band--dark" aria-labelledby="mmp-hero-heading">

		<?php if ( has_header_image() ) : ?>
			<img
				class="mmp-hero__backdrop"
				src="<?php header_image(); ?>"
				width="<?php echo esc_attr( (string) get_custom_header()->width ); ?>"
				height="<?php echo esc_attr( (string) get_custom_header()->height ); ?>"
				alt=""
				fetchpriority="high"
				decoding="async"
			/>
		<?php endif; ?>

		<?php
		/*
		 * The concentric arch motif from the firm's logo. Used once here at
		 * full height, and once more at small size in the footer. Deliberately
		 * not repeated between them.
		 */
		mmp_child_arches( 'mmp-hero__arches' );
		?>

		<div class="mmp-shell mmp-hero__inner">

			<?php if ( ! empty( $mmp_hero['eyebrow'] ) ) : ?>
				<p class="mmp-eyebrow mmp-hero__eyebrow"><?php echo esc_html( (string) $mmp_hero['eyebrow'] ); ?></p>
			<?php endif; ?>

			<h1 id="mmp-hero-heading" class="mmp-hero__heading">
				<?php echo esc_html( (string) ( $mmp_hero['heading'] ?? '' ) ); ?>
			</h1>

			<hr class="mmp-rule" />

			<?php if ( ! empty( $mmp_hero['lede'] ) ) : ?>
				<p class="mmp-hero__lede"><?php echo esc_html( (string) $mmp_hero['lede'] ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $mmp_about_url || '' !== $mmp_contact_url ) : ?>
				<p class="mmp-hero__actions">
					<?php if ( '' !== $mmp_about_url ) : ?>
						<a class="mmp-button" href="<?php echo esc_url( $mmp_about_url ); ?>">
							<?php esc_html_e( 'About the firm', 'mmp-law-child' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( '' !== $mmp_contact_url ) : ?>
						<a class="mmp-button mmp-button--ghost" href="<?php echo esc_url( $mmp_contact_url ); ?>">
							<?php esc_html_e( 'Get in touch', 'mmp-law-child' ); ?>
						</a>
					<?php endif; ?>
				</p>
			<?php endif; ?>

		</div>

		<a class="mmp-hero__cue" href="#mmp-firm">
			<span class="mmp-hero__cue-text"><?php esc_html_e( 'The firm', 'mmp-law-child' ); ?></span>
			<span class="mmp-hero__cue-line" aria-hidden="true"></span>
		</a>
	</section>

	<?php /* Firm ------------------------------------------------------- */ ?>
	<section id="mmp-firm" class="mmp-firm" aria-labelledby="mmp-firm-heading">
		<div class="mmp-shell mmp-firm__inner">

			<div class="mmp-firm__intro">
				<p class="mmp-eyebrow"><?php esc_html_e( 'The firm', 'mmp-law-child' ); ?></p>

				<h2 id="mmp-firm-heading" class="mmp-firm__heading">
					<?php esc_html_e( 'An independent Egyptian practice built on judgment, not volume.', 'mmp-law-child' ); ?>
				</h2>
			</div>

			<div class="mmp-firm__detail">
				<p class="mmp-firm__body">
					<?php esc_html_e( 'We advise leading businesses, investors and institutions on their most important transactions and disputes. Our approach is practical, discreet and commercial, shaped to protect your position and advance your objectives.', 'mmp-law-child' ); ?>
				</p>

				<p class="mmp-firm__body">
					<?php esc_html_e( 'Matters are led by senior lawyers from first meeting to conclusion. You will know who is handling your file, and you will hear from them directly.', 'mmp-law-child' ); ?>
				</p>

				<?php if ( '' !== $mmp_about_url ) : ?>
					<p class="mmp-firm__more">
						<a class="mmp-link" href="<?php echo esc_url( $mmp_about_url ); ?>">
							<?php esc_html_e( 'More about the firm', 'mmp-law-child' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>

		</div>
	</section>

	<?php /* Practice areas ----------------------------------------------- */ ?>
	<?php if ( array() !== $mmp_practices ) : ?>
		<section class="mmp-practices" aria-labelledby="mmp-practices-heading">
			<div class="mmp-shell mmp-practices__inner">

				<div class="mmp-practices__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Practice areas', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-practices-heading" class="mmp-practices__heading">
						<?php esc_html_e( 'Where the firm does its best work.', 'mmp-law-child' ); ?>
					</h2>
				</div>

				<ol class="mmp-practices__list" role="list">
					<?php
					$mmp_practice_index = 0;

					foreach ( $mmp_practices as $mmp_practice ) :
						if ( empty( $mmp_practice['title'] ) ) {
							continue;
						}

						++$mmp_practice_index;
						$mmp_practice_url = (string) ( $mmp_practice['url'] ?? '' );
						?>
						<li class="mmp-practice">
							<span class="mmp-practice__number" aria-hidden="true">
								<?php echo esc_html( str_pad( (string) $mmp_practice_index, 2, '0', STR_PAD_LEFT ) ); ?>
							</span>

							<div class="mmp-practice__body">
								<h3 class="mmp-practice__title">
									<?php if ( '' !== $mmp_practice_url ) : ?>
										<a href="<?php echo esc_url( $mmp_practice_url ); ?>">
											<?php echo esc_html( (string) $mmp_practice['title'] ); ?>
										</a>
									<?php else : ?>
										<?php echo esc_html( (string) $mmp_practice['title'] ); ?>
									<?php endif; ?>
								</h3>

								<?php if ( ! empty( $mmp_practice['summary'] ) ) : ?>
									<p class="mmp-practice__summary">
										<?php echo esc_html( (string) $mmp_practice['summary'] ); ?>
									</p>
								<?php endif; ?>
							</div>
						</li>
						<?php
					endforeach;
					?>
				</ol>

			</div>
		</section>
	<?php endif; ?>

	<?php /* People --------------------------------------------------------
	 *
	 * Hidden entirely until real profiles exist. See the file header.
	 * ------------------------------------------------------------------- */ ?>
	<?php if ( $mmp_people->have_posts() ) : ?>
		<section class="mmp-people" aria-labelledby="mmp-people-heading">
			<div class="mmp-shell mmp-people__inner">

				<div class="mmp-people__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Our people', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-people-heading" class="mmp-people__heading">
						<?php esc_html_e( 'The lawyers you will actually work with.', 'mmp-law-child' ); ?>
					</h2>

					<p class="mmp-people__body">
						<?php esc_html_e( 'Small teams, senior attention, and one point of contact who stays with the matter from start to finish.', 'mmp-law-child' ); ?>
					</p>

					<?php
					$mmp_lawyer_archive = get_post_type_archive_link( 'mmp_lawyer' );

					if ( is_string( $mmp_lawyer_archive ) && '' !== $mmp_lawyer_archive ) :
						?>
						<p class="mmp-people__more">
							<a class="mmp-link" href="<?php echo esc_url( $mmp_lawyer_archive ); ?>">
								<?php esc_html_e( 'View all lawyers', 'mmp-law-child' ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>

				<?php
				/*
				 * A scroll-snapping rail rather than a scripted carousel: it
				 * works without JavaScript, keeps every profile reachable by
				 * keyboard and screen reader, and degrades to a plain stacked
				 * list on narrow screens.
				 */
				?>
				<ul class="mmp-people__rail" role="list"
					tabindex="0" aria-label="<?php esc_attr_e( 'Lawyers', 'mmp-law-child' ); ?>">
					<?php
					while ( $mmp_people->have_posts() ) :
						$mmp_people->the_post();
						mmp_child_person_card();
					endwhile;

					wp_reset_postdata();
					?>
				</ul>

			</div>
		</section>
	<?php endif; ?>

	<?php
	/* Statement ---------------------------------------------------------
	 *
	 * This band occupies the slot a testimonial carousel would take on a
	 * comparable firm's site. It quotes the firm's own position and is
	 * attributed to the firm, so nothing here can read as an invented client
	 * endorsement. Replace via the filter once the client supplies quotes
	 * they have written permission to publish.
	 * ------------------------------------------------------------------ */

	/**
	 * Statement band.
	 *
	 * PLACEHOLDER - the firm's own words, pending final client copy.
	 *
	 * @param array<string, string> $statement Quote and attribution.
	 */
	$mmp_statement = (array) apply_filters(
		'mmp_home_statement',
		array(
			'quote'  => __( 'A client should never have to guess where they stand. Our job is to make the position plain, then defend it.', 'mmp-law-child' ),
			'source' => get_bloginfo( 'name' ),
		)
	);

	if ( ! empty( $mmp_statement['quote'] ) ) :
		?>
		<section class="mmp-statement mmp-band--dark" aria-labelledby="mmp-statement-heading">
			<div class="mmp-shell mmp-statement__inner">
				<h2 id="mmp-statement-heading" class="mmp-visually-hidden">
					<?php esc_html_e( 'How the firm works', 'mmp-law-child' ); ?>
				</h2>

				<figure class="mmp-statement__figure">
					<blockquote class="mmp-statement__quote">
						<p><?php echo esc_html( (string) $mmp_statement['quote'] ); ?></p>
					</blockquote>

					<?php if ( ! empty( $mmp_statement['source'] ) ) : ?>
						<figcaption class="mmp-statement__source">
							<?php echo esc_html( (string) $mmp_statement['source'] ); ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			</div>
		</section>
		<?php
	endif;
	?>

	<?php /* Insights ------------------------------------------------------ */ ?>
	<?php if ( $mmp_insights->have_posts() ) : ?>
		<section class="mmp-insights" aria-labelledby="mmp-insights-heading">
			<div class="mmp-shell mmp-insights__inner">

				<div class="mmp-insights__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Insights', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-insights-heading" class="mmp-insights__heading">
						<?php esc_html_e( 'Analysis. Perspectives. Clarity.', 'mmp-law-child' ); ?>
					</h2>

					<?php
					$mmp_posts_page = (int) get_option( 'page_for_posts' );
					$mmp_posts_url  = $mmp_posts_page > 0 ? (string) get_permalink( $mmp_posts_page ) : '';

					if ( '' !== $mmp_posts_url ) :
						?>
						<p class="mmp-insights__more">
							<a class="mmp-link" href="<?php echo esc_url( $mmp_posts_url ); ?>">
								<?php esc_html_e( 'All insights', 'mmp-law-child' ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>

				<ul class="mmp-insight-list" role="list">
					<?php
					while ( $mmp_insights->have_posts() ) :
						$mmp_insights->the_post();
						?>
						<li class="mmp-insight">
							<a class="mmp-insight__link" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<div class="mmp-insight__media">
										<?php
										the_post_thumbnail(
											'medium_large',
											array(
												'class'    => 'mmp-insight__image',
												'loading'  => 'lazy',
												'decoding' => 'async',
												'alt'      => '',
											)
										);
										?>
									</div>
								<?php endif; ?>

								<time class="mmp-insight__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
									<?php echo esc_html( get_the_date() ); ?>
								</time>

								<h3 class="mmp-insight__title"><?php the_title(); ?></h3>
							</a>
						</li>
						<?php
					endwhile;

					wp_reset_postdata();
					?>
				</ul>

			</div>
		</section>
	<?php endif; ?>

	<?php
	/* Contact -----------------------------------------------------------
	 *
	 * Stands in for the newsletter band on a comparable firm's site. A live
	 * subscribe form would mean storing personal data, which needs a decision
	 * about an email provider and a privacy notice before it can ship, so this
	 * offers the same prominence with a direct route to the firm and no data
	 * collection. Shared with the About page so the two close identically.
	 * ------------------------------------------------------------------ */

	mmp_child_contact_band(
		__( 'Tell us where you stand. We will tell you what it means.', 'mmp-law-child' ),
		__( 'Initial enquiries are handled in confidence by a senior lawyer, not a form queue.', 'mmp-law-child' )
	);
	?>

</main>

<?php
get_footer();
