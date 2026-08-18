<?php
/**
 * Front page template.
 *
 * WordPress uses this automatically for the site front page, whether that is
 * the blog index or a static page.
 *
 * Content strategy: the practice list and insights are driven by real
 * content (mmp_practice post type, standard posts) so the client edits them
 * in the dashboard. Hero copy is currently placeholder text from the
 * approved mockup and is filterable, so it can move into the firm settings
 * added by mmp-law-core without touching this template.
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
$mmp_hero = apply_filters(
	'mmp_home_hero',
	array(
		'heading' => __( 'Clarity in consequential matters.', 'mmp-law-child' ),
		'lede'    => __( 'Independent counsel for business, investment and disputes.', 'mmp-law-child' ),
	)
);
?>

<main id="mmp-home" class="mmp-home">

	<section class="mmp-hero" aria-labelledby="mmp-hero-heading">
		<div class="mmp-hero__inner">

			<div class="mmp-hero__copy">
				<h1 id="mmp-hero-heading" class="mmp-hero__heading">
					<?php echo esc_html( $mmp_hero['heading'] ); ?>
				</h1>

				<p class="mmp-hero__rule" aria-hidden="true"></p>

				<p class="mmp-hero__lede">
					<?php echo esc_html( $mmp_hero['lede'] ); ?>
				</p>
			</div>

			<div class="mmp-hero__media">
				<?php
				/*
				 * The concentric arch motif is taken from the firm's logo mark.
				 * Used deliberately once, here only, per the design direction.
				 * Decorative, so hidden from assistive technology.
				 */
				?>
				<svg class="mmp-hero__arches" viewBox="0 0 240 520" fill="none" aria-hidden="true" focusable="false">
					<path d="M232 520V152C232 76.7 171.3 16 96 16S-40 76.7-40 152v368" stroke="currentColor" stroke-width="2" />
					<path d="M196 520V160C196 99.2 146.8 50 86 50S-24 99.2-24 160v360" stroke="currentColor" stroke-width="2" />
					<path d="M160 520V168C160 121.6 122.4 84 76 84S-8 121.6-8 168v352" stroke="currentColor" stroke-width="2" />
				</svg>

				<?php if ( has_header_image() ) : ?>
					<img
						class="mmp-hero__image"
						src="<?php header_image(); ?>"
						width="<?php echo esc_attr( (string) get_custom_header()->width ); ?>"
						height="<?php echo esc_attr( (string) get_custom_header()->height ); ?>"
						alt=""
						fetchpriority="high"
						decoding="async"
					/>
				<?php else : ?>
					<div class="mmp-hero__image mmp-hero__image--placeholder" role="img"
						aria-label="<?php esc_attr_e( 'Placeholder for firm photography', 'mmp-law-child' ); ?>"></div>
				<?php endif; ?>
			</div>

		</div>
	</section>

	<?php
	$mmp_practices = new WP_Query(
		array(
			'post_type'              => 'mmp_practice',
			'post_status'            => 'publish',
			'posts_per_page'         => 6,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	?>

	<section class="mmp-firm" aria-labelledby="mmp-firm-heading">
		<div class="mmp-firm__inner">

			<div class="mmp-firm__intro">
				<p class="mmp-eyebrow"><?php esc_html_e( 'The Firm', 'mmp-law-child' ); ?></p>

				<h2 id="mmp-firm-heading" class="mmp-firm__heading">
					<?php esc_html_e( 'We are an independent Egyptian law firm dedicated to clarity, judgment and results.', 'mmp-law-child' ); ?>
				</h2>

				<p class="mmp-firm__rule" aria-hidden="true"></p>

				<p class="mmp-firm__body">
					<?php esc_html_e( 'We advise leading businesses, investors and institutions on their most important transactions and disputes. Our approach is practical, discreet and commercial, crafted to protect your position and advance your objectives.', 'mmp-law-child' ); ?>
				</p>
			</div>

			<?php if ( $mmp_practices->have_posts() ) : ?>
				<ol class="mmp-practices" role="list">
					<?php
					$mmp_index = 0;
					while ( $mmp_practices->have_posts() ) :
						$mmp_practices->the_post();
						++$mmp_index;
						?>
						<li class="mmp-practice">
							<span class="mmp-practice__number" aria-hidden="true">
								<?php echo esc_html( str_pad( (string) $mmp_index, 2, '0', STR_PAD_LEFT ) ); ?>
							</span>

							<div class="mmp-practice__body">
								<h3 class="mmp-practice__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>

								<?php if ( has_excerpt() ) : ?>
									<p class="mmp-practice__summary"><?php echo esc_html( get_the_excerpt() ); ?></p>
								<?php endif; ?>
							</div>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ol>
			<?php else : ?>
				<p class="mmp-practices mmp-practices--empty">
					<?php esc_html_e( 'No practice areas have been published yet.', 'mmp-law-child' ); ?>
				</p>
			<?php endif; ?>

		</div>
	</section>

	<?php
	$mmp_insights = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( $mmp_insights->have_posts() ) :
		?>
		<section class="mmp-insights" aria-labelledby="mmp-insights-heading">
			<div class="mmp-insights__inner">

				<div class="mmp-insights__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Insights', 'mmp-law-child' ); ?></p>
					<h2 id="mmp-insights-heading" class="mmp-insights__heading">
						<?php esc_html_e( 'Analysis. Perspectives. Clarity.', 'mmp-law-child' ); ?>
					</h2>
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
		<?php
	endif;
	?>

</main>

<?php
get_footer();
