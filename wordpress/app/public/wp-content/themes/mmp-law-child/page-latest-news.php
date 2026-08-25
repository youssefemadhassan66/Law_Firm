<?php
/**
 * Latest News landing page.
 *
 * Standard WordPress posts assigned to the "news" category appear here.
 * Keeping news in Posts means the client has one familiar editorial workflow
 * for both news and insights. The category slug is filterable in case the
 * final content plan uses another word.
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
	$mmp_heading    = ( '' !== $mmp_page_title && 'latest-news' !== strtolower( $mmp_page_title ) )
		? $mmp_page_title
		: __( 'From the firm.', 'mmp-law-child' );
	$mmp_heading    = (string) apply_filters( 'mmp_news_hero_heading', $mmp_heading );
	$mmp_lede       = has_excerpt()
		? get_the_excerpt()
		: __( 'Updates, announcements and publications from Mohamed Mahmoud & Partners.', 'mmp-law-child' );
	$mmp_category   = (string) apply_filters( 'mmp_news_category_slug', 'news' );
	$mmp_news       = mmp_child_articles_query( $mmp_category, 9 );
	$mmp_insights_url = mmp_child_page_url( 'our-insights' );

	/**
	 * Editorial desk overview.
	 *
	 * This keeps the landing page useful before the first News post is
	 * published. The entries are filterable so firm settings can own them in a
	 * future phase without changing this template.
	 *
	 * @param array<int, array{title: string, body: string}> $focus_items Desk entries.
	 */
	$mmp_focus_items = (array) apply_filters(
		'mmp_news_focus_items',
		array(
			array(
				'title' => __( 'Firm updates', 'mmp-law-child' ),
				'body'  => __( 'Appointments, milestones and news from the practice.', 'mmp-law-child' ),
			),
			array(
				'title' => __( 'Legal developments', 'mmp-law-child' ),
				'body'  => __( 'Selected developments relevant to businesses, investors and institutions.', 'mmp-law-child' ),
			),
			array(
				'title' => __( 'Selected commentary', 'mmp-law-child' ),
				'body'  => __( 'Practical perspective when a development deserves a closer look.', 'mmp-law-child' ),
			),
		)
	);
	?>

	<main id="mmp-news-page" class="mmp-editorial-page mmp-news-page">
		<section class="mmp-news-hero" aria-labelledby="mmp-news-heading">
			<div class="mmp-shell mmp-news-hero__inner">
				<p class="mmp-eyebrow"><?php esc_html_e( 'Latest news', 'mmp-law-child' ); ?></p>
				<h1 id="mmp-news-heading" class="mmp-news-hero__heading"><?php echo esc_html( $mmp_heading ); ?></h1>
				<p class="mmp-news-hero__lede"><?php echo esc_html( $mmp_lede ); ?></p>
			</div>
		</section>

		<section class="mmp-news-listing" aria-labelledby="mmp-news-listing-heading">
			<div class="mmp-shell mmp-news-listing__inner">
				<h2 id="mmp-news-listing-heading" class="mmp-visually-hidden">
					<?php esc_html_e( 'News articles', 'mmp-law-child' ); ?>
				</h2>

				<?php if ( $mmp_news->have_posts() ) : ?>
					<?php
					$mmp_news->the_post();
					$mmp_categories = get_the_category();
					$mmp_category_name = ! empty( $mmp_categories ) ? (string) $mmp_categories[0]->name : '';
					?>
					<article class="mmp-news-feature">
						<div class="mmp-news-feature__copy">
							<p class="mmp-article-meta">
								<?php echo esc_html( get_the_date( 'j F Y' ) ); ?>
								<?php if ( '' !== $mmp_category_name ) : ?>
									<span aria-hidden="true">/</span> <?php echo esc_html( $mmp_category_name ); ?>
								<?php endif; ?>
							</p>
							<h3 class="mmp-news-feature__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="mmp-news-feature__excerpt">
								<?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 34 ) ); ?>
							</p>
							<a class="mmp-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read the update', 'mmp-law-child' ); ?></a>
						</div>

						<a class="mmp-news-feature__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'mmp-law-child' ), get_the_title() ) ); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'alt' => '' ) ); ?>
							<?php else : ?>
								<?php mmp_child_arches( 'mmp-news-feature__mark' ); ?>
							<?php endif; ?>
						</a>
					</article>

					<ol class="mmp-news-feed" role="list">
						<?php
						$mmp_news_index = 1;

						while ( $mmp_news->have_posts() ) :
							$mmp_news->the_post();
							++$mmp_news_index;
							$mmp_categories = get_the_category();
							$mmp_category_name = ! empty( $mmp_categories ) ? (string) $mmp_categories[0]->name : '';
							?>
							<li class="mmp-news-feed__item">
								<span class="mmp-news-feed__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) $mmp_news_index, 2, '0', STR_PAD_LEFT ) ); ?></span>
								<p class="mmp-article-meta">
									<?php echo esc_html( get_the_date( 'j M Y' ) ); ?>
									<?php if ( '' !== $mmp_category_name ) : ?>
										<span aria-hidden="true">/</span> <?php echo esc_html( $mmp_category_name ); ?>
									<?php endif; ?>
								</p>
								<h3 class="mmp-news-feed__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<a class="mmp-news-feed__arrow" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read %s', 'mmp-law-child' ), get_the_title() ) ); ?>">&#8594;</a>
							</li>
						<?php endwhile; ?>
					</ol>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<div class="mmp-archive-empty">
						<?php mmp_child_arches( 'mmp-archive-empty__arches' ); ?>
						<p class="mmp-eyebrow"><?php esc_html_e( 'News desk', 'mmp-law-child' ); ?></p>
						<h3><?php esc_html_e( 'The firm has no published news yet.', 'mmp-law-child' ); ?></h3>
						<p><?php esc_html_e( 'Posts assigned to the News category will appear here automatically.', 'mmp-law-child' ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<section class="mmp-editorial-content" aria-label="<?php esc_attr_e( 'Additional news information', 'mmp-law-child' ); ?>">
				<div class="mmp-shell entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

		<?php if ( array() !== $mmp_focus_items ) : ?>
			<section class="mmp-news-focus mmp-band--dark" aria-labelledby="mmp-news-focus-heading">
				<?php mmp_child_arches( 'mmp-news-focus__arches' ); ?>

				<div class="mmp-shell mmp-news-focus__inner">
					<div class="mmp-news-focus__intro">
						<p class="mmp-eyebrow"><?php esc_html_e( 'Editorial desk', 'mmp-law-child' ); ?></p>
						<h2 id="mmp-news-focus-heading" class="mmp-news-focus__heading">
							<?php esc_html_e( 'Updates with a practical point of view.', 'mmp-law-child' ); ?>
						</h2>
						<p class="mmp-news-focus__lede">
							<?php esc_html_e( 'We publish when there is something useful to share, not simply to add to the noise.', 'mmp-law-child' ); ?>
						</p>

						<?php if ( '' !== $mmp_insights_url ) : ?>
							<p class="mmp-news-focus__more">
								<a class="mmp-link" href="<?php echo esc_url( $mmp_insights_url ); ?>">
									<?php esc_html_e( 'Explore our insights', 'mmp-law-child' ); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>

					<ol class="mmp-news-focus__list" role="list">
						<?php $mmp_focus_index = 0; ?>
						<?php foreach ( $mmp_focus_items as $mmp_focus_item ) : ?>
							<?php if ( empty( $mmp_focus_item['title'] ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<?php ++$mmp_focus_index; ?>
							<li class="mmp-news-focus__item">
								<span class="mmp-news-focus__index" aria-hidden="true">
									<?php echo esc_html( str_pad( (string) $mmp_focus_index, 2, '0', STR_PAD_LEFT ) ); ?>
								</span>
								<div>
									<h3 class="mmp-news-focus__title"><?php echo esc_html( (string) $mmp_focus_item['title'] ); ?></h3>
									<?php if ( ! empty( $mmp_focus_item['body'] ) ) : ?>
										<p class="mmp-news-focus__body"><?php echo esc_html( (string) $mmp_focus_item['body'] ); ?></p>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			</section>
		<?php endif; ?>

		<?php
		mmp_child_contact_band(
			__( 'Have a matter to discuss?', 'mmp-law-child' ),
			__( 'Send a concise, non-confidential outline and the firm will respond directly.', 'mmp-law-child' )
		);
		?>
	</main>

	<?php
endwhile;

get_footer();
