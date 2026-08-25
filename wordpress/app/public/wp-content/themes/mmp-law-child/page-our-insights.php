<?php
/**
 * Insights landing page.
 *
 * Standard posts assigned to the "insights" category appear here. This is
 * kept separate from Latest News so the firm can distinguish considered
 * analysis from current announcements without maintaining a second editor.
 *
 * @package MMP_Law_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$mmp_page_title = trim( (string) get_the_title() );
	$mmp_heading    = ( '' !== $mmp_page_title && 'our insights' !== strtolower( $mmp_page_title ) )
		? $mmp_page_title
		: __( 'Analysis for decisions that matter.', 'mmp-law-child' );
	$mmp_heading    = (string) apply_filters( 'mmp_insights_hero_heading', $mmp_heading );
	$mmp_lede       = has_excerpt()
		? get_the_excerpt()
		: __( 'In-depth perspectives on legal developments and commercial dynamics shaping business in Egypt.', 'mmp-law-child' );
	$mmp_category   = (string) apply_filters( 'mmp_insights_category_slug', 'insights' );
	$mmp_insights   = mmp_child_articles_query( $mmp_category, 4 );

	/* Original architectural artwork created for this theme's Insights hero. */
	$mmp_hero_image = (string) apply_filters(
		'mmp_insights_hero_image',
		get_stylesheet_directory_uri() . '/assets/images/insights-architecture-v2.png'
	);
	?>

	<main id="mmp-insights-page" class="mmp-editorial-page mmp-insights-page">
		<section class="mmp-insights-hero mmp-band--dark" aria-labelledby="mmp-insights-heading">
			<div class="mmp-shell mmp-insights-hero__inner">
				<div class="mmp-insights-hero__copy">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Our insights', 'mmp-law-child' ); ?></p>
					<h1 id="mmp-insights-heading" class="mmp-insights-hero__heading"><?php echo esc_html( $mmp_heading ); ?></h1>
					<p class="mmp-insights-hero__lede"><?php echo esc_html( $mmp_lede ); ?></p>

					<p class="mmp-insights-hero__cta">
						<a class="mmp-link" href="#mmp-insights-listing">
							<?php esc_html_e( 'Explore our work', 'mmp-law-child' ); ?>
							<span class="mmp-link-arrow" aria-hidden="true">&#8594;</span>
						</a>
					</p>
				</div>

				<figure class="mmp-insights-hero__media">
					<div class="mmp-insights-hero__arch-lines" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
					<div class="mmp-insights-hero__frame">
						<img src="<?php echo esc_url( $mmp_hero_image ); ?>" alt="" loading="eager" fetchpriority="high" decoding="async" />
					</div>
				</figure>
			</div>
		</section>

		<section id="mmp-insights-listing" class="mmp-insights-listing" aria-labelledby="mmp-insights-listing-heading">
			<div class="mmp-shell mmp-insights-listing__inner">
				<h2 id="mmp-insights-listing-heading" class="mmp-visually-hidden">
					<?php esc_html_e( 'Insights articles', 'mmp-law-child' ); ?>
				</h2>

				<?php if ( $mmp_insights->have_posts() ) : ?>
					<div class="mmp-insights-board">
						<?php
						$mmp_insights->the_post();
						?>
						<div class="mmp-insights-board__essay">
							<p class="mmp-eyebrow"><?php esc_html_e( 'Featured essay', 'mmp-law-child' ); ?></p>

							<h3 class="mmp-insight-feature__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

							<hr class="mmp-rule mmp-rule--short" />

							<p class="mmp-insight-feature__excerpt"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 32 ) ); ?></p>

							<a class="mmp-link" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Read the essay', 'mmp-law-child' ); ?>
								<span class="mmp-link-arrow" aria-hidden="true">&#8594;</span>
							</a>
						</div>

						<a class="mmp-insights-board__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'mmp-law-child' ), get_the_title() ) ); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'alt' => '' ) ); ?>
							<?php else : ?>
								<?php mmp_child_arches( 'mmp-insight-feature__mark' ); ?>
							<?php endif; ?>

							<span class="mmp-insights-board__index" aria-hidden="true">01</span>
						</a>

						<?php if ( $mmp_insights->have_posts() ) : ?>
							<div class="mmp-insights-board__side">
								<ol class="mmp-insight-feed" role="list">
									<?php
									$mmp_insights_index = 1;

									while ( $mmp_insights->have_posts() ) :
										$mmp_insights->the_post();
										++$mmp_insights_index;
										$mmp_categories = get_the_category();
										$mmp_category_name = ! empty( $mmp_categories ) ? (string) $mmp_categories[0]->name : '';
										?>
										<li class="mmp-insight-feed__item">
											<span class="mmp-insight-feed__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) $mmp_insights_index, 2, '0', STR_PAD_LEFT ) ); ?></span>
											<div class="mmp-insight-feed__body">
												<p class="mmp-article-meta">
													<?php if ( '' !== $mmp_category_name ) : ?><?php echo esc_html( $mmp_category_name ); ?><span aria-hidden="true">|</span><?php endif; ?>
													<?php echo esc_html( get_the_date( 'j M Y' ) ); ?>
												</p>
												<h4 class="mmp-insight-feed__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
											</div>
										</li>
									<?php endwhile; ?>
								</ol>
							</div>
						<?php endif; ?>
						<?php wp_reset_postdata(); ?>
					</div>
				<?php else : ?>
					<div class="mmp-archive-empty">
						<?php mmp_child_arches( 'mmp-archive-empty__arches' ); ?>
						<p class="mmp-eyebrow"><?php esc_html_e( 'Editorial desk', 'mmp-law-child' ); ?></p>
						<h3><?php esc_html_e( 'The firm has no published insights yet.', 'mmp-law-child' ); ?></h3>
						<p><?php esc_html_e( 'Posts assigned to the Insights category will appear here automatically.', 'mmp-law-child' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<section class="mmp-editorial-content" aria-label="<?php esc_attr_e( 'Additional insights information', 'mmp-law-child' ); ?>">
				<div class="mmp-shell entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

		<?php
		mmp_child_contact_band(
			__( 'Bring the question to the table.', 'mmp-law-child' ),
			__( 'The firm can discuss the legal and commercial context of a prospective matter.', 'mmp-law-child' )
		);
		?>
	</main>

	<?php
endwhile;

get_footer();
