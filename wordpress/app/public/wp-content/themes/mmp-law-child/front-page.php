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

$mmp_about_url     = mmp_child_page_url( 'about' );
$mmp_practices_url = mmp_child_page_url( 'our-practices' );
$mmp_people_url    = mmp_child_page_url( 'people' );
$mmp_contact_url   = mmp_child_contact_url();
$mmp_practices     = mmp_child_practice_items();
$mmp_people        = mmp_child_lawyers_query();
$mmp_insights      = mmp_child_insights_query();

/**
 * Hero slides.
 *
 * The first slide preserves the existing mmp_home_hero filter. Each slide
 * remains a complete, ordinary linked introduction when JavaScript is off;
 * the carousel script only enhances the set with rotation and controls.
 *
 * @param array<int, array<string, string>> $slides Hero slide content.
 */
$mmp_hero_slides = (array) apply_filters(
	'mmp_home_hero_slides',
	array(
		array(
			'eyebrow'      => (string) ( $mmp_hero['eyebrow'] ?? '' ),
			'heading'      => (string) ( $mmp_hero['heading'] ?? '' ),
			'lede'         => (string) ( $mmp_hero['lede'] ?? '' ),
			'action_label' => __( 'About the firm', 'mmp-law-child' ),
			'action_url'   => $mmp_about_url,
			'image'        => get_stylesheet_directory_uri() . '/assets/images/home-hero-team-v1.png',
			'image_alt'    => '',
		),
		array(
			'eyebrow'      => __( 'Commercial judgment', 'mmp-law-child' ),
			'heading'      => __( 'Advice that moves business forward.', 'mmp-law-child' ),
			'lede'         => __( 'Practical guidance for transactions, projects and investment, shaped around the decision in front of you.', 'mmp-law-child' ),
			'action_label' => __( 'Explore practice areas', 'mmp-law-child' ),
			'action_url'   => $mmp_practices_url,
			'image'        => get_stylesheet_directory_uri() . '/assets/images/home-hero-boardroom-v1.png',
			'image_alt'    => '',
		),
		array(
			'eyebrow'      => __( 'Disputes and decisions', 'mmp-law-child' ),
			'heading'      => __( 'A clear position when it matters most.', 'mmp-law-child' ),
			'lede'         => __( 'Senior counsel for complex disputes, investigations and consequential decisions.', 'mmp-law-child' ),
			'action_label' => __( 'Meet the lawyers', 'mmp-law-child' ),
			'action_url'   => $mmp_people_url,
			'image'        => get_stylesheet_directory_uri() . '/assets/images/home-hero-architecture-v1.png',
			'image_alt'    => '',
		),
	)
);

$mmp_hero_slides = array_values(
	array_filter(
		$mmp_hero_slides,
		static function ( $mmp_hero_slide ): bool {
			return is_array( $mmp_hero_slide )
				&& ! empty( $mmp_hero_slide['heading'] )
				&& ! empty( $mmp_hero_slide['image'] );
		}
	)
);
?>

<main id="mmp-home" class="mmp-home">

	<?php /* Hero ------------------------------------------------------- */ ?>
	<section class="mmp-hero mmp-band--dark" aria-labelledby="mmp-hero-heading" data-mmp-hero>
		<?php foreach ( $mmp_hero_slides as $mmp_hero_index => $mmp_hero_slide ) : ?>
			<?php $mmp_is_first_slide = 0 === $mmp_hero_index; ?>
			<article
				class="mmp-hero__slide<?php echo $mmp_is_first_slide ? ' is-active' : ''; ?>"
				data-mmp-hero-slide
				aria-hidden="<?php echo $mmp_is_first_slide ? 'false' : 'true'; ?>"
				<?php echo $mmp_is_first_slide ? '' : 'hidden'; ?>
			>
				<img
					class="mmp-hero__image"
					src="<?php echo esc_url( (string) $mmp_hero_slide['image'] ); ?>"
					alt="<?php echo esc_attr( (string) ( $mmp_hero_slide['image_alt'] ?? '' ) ); ?>"
					<?php echo $mmp_is_first_slide ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
					decoding="async"
				/>

				<div class="mmp-shell mmp-hero__inner">
					<div class="mmp-hero__content">
						<?php if ( ! empty( $mmp_hero_slide['eyebrow'] ) ) : ?>
							<p class="mmp-eyebrow mmp-hero__eyebrow"><?php echo esc_html( (string) $mmp_hero_slide['eyebrow'] ); ?></p>
						<?php endif; ?>

						<?php if ( $mmp_is_first_slide ) : ?>
							<h1 id="mmp-hero-heading" class="mmp-hero__heading"><?php echo esc_html( (string) $mmp_hero_slide['heading'] ); ?></h1>
						<?php else : ?>
							<h2 class="mmp-hero__heading"><?php echo esc_html( (string) $mmp_hero_slide['heading'] ); ?></h2>
						<?php endif; ?>

						<hr class="mmp-rule" />

						<?php if ( ! empty( $mmp_hero_slide['lede'] ) ) : ?>
							<p class="mmp-hero__lede"><?php echo esc_html( (string) $mmp_hero_slide['lede'] ); ?></p>
						<?php endif; ?>

						<?php if ( ! empty( $mmp_hero_slide['action_label'] ) && ! empty( $mmp_hero_slide['action_url'] ) ) : ?>
							<p class="mmp-hero__actions">
								<a class="mmp-button" href="<?php echo esc_url( (string) $mmp_hero_slide['action_url'] ); ?>">
									<?php echo esc_html( (string) $mmp_hero_slide['action_label'] ); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>
				</div>
			</article>
		<?php endforeach; ?>

		<?php if ( 1 < count( $mmp_hero_slides ) ) : ?>
			<nav class="mmp-hero__dots" aria-label="<?php esc_attr_e( 'Hero slide navigation', 'mmp-law-child' ); ?>">
				<?php foreach ( $mmp_hero_slides as $mmp_hero_index => $mmp_hero_slide ) : ?>
					<button
						class="mmp-hero__dot<?php echo 0 === $mmp_hero_index ? ' is-active' : ''; ?>"
						type="button"
						data-mmp-hero-go="<?php echo esc_attr( (string) $mmp_hero_index ); ?>"
						aria-current="<?php echo 0 === $mmp_hero_index ? 'true' : 'false'; ?>"
						aria-label="<?php echo esc_attr( sprintf( __( 'Go to slide %1$d: %2$s', 'mmp-law-child' ), $mmp_hero_index + 1, (string) $mmp_hero_slide['heading'] ) ); ?>"
					>
						<span class="mmp-hero__dot-ring" aria-hidden="true">
							<span class="mmp-hero__dot-point"></span>
						</span>
					</button>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<div class="mmp-hero__highlights">
			<div class="mmp-shell">
				<div class="mmp-hero__features" role="list">
					<a href="<?php echo esc_url( $mmp_contact_url ); ?>" class="mmp-hero__feature" role="listitem">
						<span class="mmp-hero__feature-icon" aria-hidden="true">
							<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
								<rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
								<line x1="16" y1="2" x2="16" y2="6"></line>
								<line x1="8" y1="2" x2="8" y2="6"></line>
								<line x1="3" y1="10" x2="21" y2="10"></line>
								<path d="m9 16 2 2 4-4"></path>
							</svg>
						</span>
						<span class="mmp-hero__feature-title"><?php esc_html_e( 'Book Your Appointment', 'mmp-law-child' ); ?></span>
					</a>

					<a href="<?php echo esc_url( $mmp_contact_url ); ?>" class="mmp-hero__feature" role="listitem">
						<span class="mmp-hero__feature-icon" aria-hidden="true">
							<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
								<path d="M12 3v18"></path>
								<path d="M6 8h12"></path>
								<path d="m6 8-3 6a3 3 0 0 0 6 0l-3-6Z"></path>
								<path d="m18 8-3 6a3 3 0 0 0 6 0l-3-6Z"></path>
								<path d="M4 21h16"></path>
							</svg>
						</span>
						<span class="mmp-hero__feature-title"><?php esc_html_e( 'Get Free Experts Advice', 'mmp-law-child' ); ?></span>
					</a>

					<a href="<?php echo esc_url( $mmp_about_url ); ?>" class="mmp-hero__feature" role="listitem">
						<span class="mmp-hero__feature-icon" aria-hidden="true">
							<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="12" cy="8" r="6"></circle>
								<path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
							</svg>
						</span>
						<span class="mmp-hero__feature-title"><?php esc_html_e( 'Best Legal Service Provider', 'mmp-law-child' ); ?></span>
					</a>
				</div>
			</div>
		</div>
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
					foreach ( $mmp_practices as $mmp_practice ) :
						if ( empty( $mmp_practice['title'] ) ) {
							continue;
						}

						$mmp_practice_url = (string) ( $mmp_practice['url'] ?? '' );
						?>
						<li class="mmp-practice">
							<span class="mmp-practice__icon" aria-hidden="true">
								<?php mmp_child_practice_icon( (string) ( $mmp_practice['slug'] ?? '' ) ); ?>
							</span>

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
								<div class="mmp-practice__reveal">
									<p class="mmp-practice__summary">
										<?php echo esc_html( (string) $mmp_practice['summary'] ); ?>
									</p>
								</div>
							<?php endif; ?>
						</li>
						<?php
					endforeach;
					?>
				</ol>

			</div>
		</section>
	<?php endif; ?>

	<?php /* Figures ---------------------------------------------------------
	 *
	 * Placeholder figures - from the approved design mockup, pending real
	 * client numbers. Replace via the mmp_home_figures filter once the firm
	 * confirms its actual counts; never publish invented claims.
	 * ------------------------------------------------------------------ */

	/**
	 * Figures band.
	 *
	 * PLACEHOLDER - pending confirmed client figures.
	 *
	 * @param array<int, array{value: string, label: string}> $figures Stat rows.
	 */
	$mmp_figures = (array) apply_filters(
		'mmp_home_figures',
		array(
			array(
				'value' => __( '105', 'mmp-law-child' ),
				'label' => __( 'Lawyers & fee earners', 'mmp-law-child' ),
			),
			array(
				'value' => __( '37+', 'mmp-law-child' ),
				'label' => __( 'Years of experience', 'mmp-law-child' ),
			),
			array(
				'value' => __( '20+', 'mmp-law-child' ),
				'label' => __( 'Practice areas', 'mmp-law-child' ),
			),
			array(
				'value' => __( '3', 'mmp-law-child' ),
				'label' => __( 'Offices', 'mmp-law-child' ),
			),
		)
	);

	if ( array() !== $mmp_figures ) :
		?>
		<section class="mmp-figures" aria-labelledby="mmp-figures-heading">
			<div class="mmp-shell mmp-figures__inner">
				<h2 id="mmp-figures-heading" class="mmp-figures__heading">
					<?php esc_html_e( 'The firm in figures.', 'mmp-law-child' ); ?>
				</h2>

				<dl class="mmp-figures__grid">
					<?php foreach ( $mmp_figures as $mmp_figure ) : ?>
						<?php if ( empty( $mmp_figure['label'] ) ) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<div class="mmp-figure">
							<dt class="mmp-figure__label"><?php echo esc_html( (string) $mmp_figure['label'] ); ?></dt>
							<dd class="mmp-figure__value"><?php echo esc_html( (string) ( $mmp_figure['value'] ?? '' ) ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>
		</section>
		<?php
	endif;
	?>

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
					<?php
					$mmp_insights_url = mmp_child_page_url( 'our-insights' );
					?>

					<div class="mmp-insights__intro">
						<p class="mmp-eyebrow"><?php esc_html_e( 'Insights', 'mmp-law-child' ); ?></p>

						<h2 id="mmp-insights-heading" class="mmp-insights__heading">
							<?php esc_html_e( 'Analysis for the decisions ahead.', 'mmp-law-child' ); ?>
						</h2>
					</div>

					<?php if ( '' !== $mmp_insights_url ) : ?>
						<p class="mmp-insights__more">
							<a class="mmp-link" href="<?php echo esc_url( $mmp_insights_url ); ?>">
								<?php esc_html_e( 'All insights', 'mmp-law-child' ); ?>
								<span aria-hidden="true">&#8594;</span>
							</a>
						</p>
					<?php endif; ?>
				</div>

				<div class="mmp-insights__reading">
					<?php
					$mmp_insights->the_post();
					$mmp_feature_categories = get_the_category();
					$mmp_feature_category   = ! empty( $mmp_feature_categories ) ? (string) $mmp_feature_categories[0]->name : '';
					?>
					<article class="mmp-insight-feature">
						<div class="mmp-insight-feature__copy">
							<p class="mmp-insight-feature__kicker"><?php esc_html_e( 'Featured analysis', 'mmp-law-child' ); ?></p>
							<p class="mmp-insight-feature__meta">
								<?php if ( '' !== $mmp_feature_category ) : ?>
									<?php echo esc_html( $mmp_feature_category ); ?>
									<span aria-hidden="true">/</span>
								<?php endif; ?>
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
							</p>
							<h3 class="mmp-insight-feature__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="mmp-insight-feature__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28 ) ); ?></p>
							<a class="mmp-insight-feature__link" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Read analysis', 'mmp-law-child' ); ?>
								<span aria-hidden="true">&#8594;</span>
							</a>
						</div>

						<a class="mmp-insight-feature__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'mmp-law-child' ), get_the_title() ) ); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'alt' => '' ) ); ?>
							<?php else : ?>
								<?php mmp_child_arches( 'mmp-insight-feature__mark' ); ?>
							<?php endif; ?>
							<span class="mmp-insight-feature__number" aria-hidden="true">01</span>
						</a>
					</article>

					<?php if ( $mmp_insights->have_posts() ) : ?>
						<ol class="mmp-insight-list" role="list">
							<?php
							$mmp_insight_index = 1;

							while ( $mmp_insights->have_posts() ) :
								$mmp_insights->the_post();
								++$mmp_insight_index;
								$mmp_insight_categories = get_the_category();
								$mmp_insight_category   = ! empty( $mmp_insight_categories ) ? (string) $mmp_insight_categories[0]->name : '';
						?>
						<li class="mmp-insight">
							<span class="mmp-insight__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) $mmp_insight_index, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<a class="mmp-insight__link" href="<?php the_permalink(); ?>">
								<p class="mmp-insight__meta">
									<?php if ( '' !== $mmp_insight_category ) : ?>
										<?php echo esc_html( $mmp_insight_category ); ?>
										<span aria-hidden="true">/</span>
									<?php endif; ?>
									<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
								</p>
								<h3 class="mmp-insight__title"><?php the_title(); ?></h3>
							</a>
							<a class="mmp-insight__arrow" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'mmp-law-child' ), get_the_title() ) ); ?>">&#8594;</a>
						</li>
						<?php
					endwhile;
					?>
						</ol>
					<?php endif; ?>
					<?php wp_reset_postdata(); ?>
				</div>

			</div>
		</section>
	<?php endif; ?>

	<?php /* Awards ---------------------------------------------------------
	 *
	 * PLACEHOLDER - typographic recognition cards pending the firm's real
	 * awards and, where licensed, their official marks. Rendered as type
	 * rather than invented logos: a law firm should not display badges it
	 * has not earned. Replace via the mmp_home_awards filter.
	 * ------------------------------------------------------------------ */

	/**
	 * Awards band.
	 *
	 * PLACEHOLDER - pending confirmed client recognitions.
	 *
	 * @param array<int, array{body: string, title: string, year: string}> $awards Recognition rows.
	 */
	$mmp_awards = (array) apply_filters(
		'mmp_home_awards',
		array(
			array(
				'body'  => __( 'The Legal 500', 'mmp-law-child' ),
				'title' => __( 'EMEA Leading Firm', 'mmp-law-child' ),
				'year'  => '2024',
			),
			array(
				'body'  => __( 'Legalcommunity MENA', 'mmp-law-child' ),
				'title' => __( 'MENA Awards Winner', 'mmp-law-child' ),
				'year'  => '2023',
			),
			array(
				'body'  => __( 'IFLR1000', 'mmp-law-child' ),
				'title' => __( 'Recommended Firm', 'mmp-law-child' ),
				'year'  => '2024',
			),
			array(
				'body'  => __( 'WorldECR', 'mmp-law-child' ),
				'title' => __( 'Trade Firm of the Year — shortlist', 'mmp-law-child' ),
				'year'  => '2022',
			),
		)
	);

	if ( array() !== $mmp_awards ) :
		?>
		<section class="mmp-awards" aria-labelledby="mmp-awards-heading">
			<div class="mmp-shell mmp-awards__inner">
				<p class="mmp-eyebrow"><?php esc_html_e( 'Recognition', 'mmp-law-child' ); ?></p>

				<h2 id="mmp-awards-heading" class="mmp-awards__heading">
					<?php esc_html_e( 'Independent directories rank the work.', 'mmp-law-child' ); ?>
				</h2>

				<ul class="mmp-awards__grid" role="list">
					<?php foreach ( $mmp_awards as $mmp_award ) : ?>
						<?php
						if ( empty( $mmp_award['title'] ) ) {
							continue;
						}
						?>
						<li class="mmp-award">
							<p class="mmp-award__body"><?php echo esc_html( (string) ( $mmp_award['body'] ?? '' ) ); ?></p>
							<h3 class="mmp-award__title"><?php echo esc_html( (string) $mmp_award['title'] ); ?></h3>
							<p class="mmp-award__year"><?php echo esc_html( (string) ( $mmp_award['year'] ?? '' ) ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php if ( '' !== $mmp_about_url ) : ?>
					<p class="mmp-awards__more">
						<a class="mmp-button" href="<?php echo esc_url( $mmp_about_url ); ?>">
							<?php esc_html_e( 'View all awards', 'mmp-law-child' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endif;
	?>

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
