<?php
/**
 * Editorial About page.
 *
 * The page title, excerpt and body remain editable in Gutenberg. Structured
 * practice areas and people come from mmp-law-core; the surrounding visual
 * system belongs to the child theme.
 *
 * @package MMP_Law_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="mmp-about" class="mmp-about">
	<?php
	while ( have_posts() ) :
		the_post();

		$mmp_page_title = trim( (string) get_the_title() );
		$mmp_heading    = ( '' !== $mmp_page_title && 'about' !== strtolower( $mmp_page_title ) )
			? $mmp_page_title
			: __( 'Counsel shaped by judgment.', 'mmp-law-child' );
		$mmp_heading    = (string) apply_filters( 'mmp_about_hero_heading', $mmp_heading );
		$mmp_lede       = has_excerpt()
			? get_the_excerpt()
			: __( 'Independent counsel for business, investment and disputes.', 'mmp-law-child' );
		$mmp_hero_image = (string) apply_filters(
			'mmp_about_hero_image',
			get_stylesheet_directory_uri() . '/assets/images/about-office-v2.jpg'
		);
		?>

		<section class="mmp-about-hero mmp-band--dark" aria-labelledby="mmp-about-heading">
			<div class="mmp-shell mmp-about-hero__inner">
				<div class="mmp-about-hero__copy">
					<p class="mmp-eyebrow"><?php esc_html_e( 'About the firm', 'mmp-law-child' ); ?></p>
					<h1 id="mmp-about-heading" class="mmp-about-hero__heading"><?php echo esc_html( $mmp_heading ); ?></h1>
					<hr class="mmp-rule" />
					<p class="mmp-about-hero__lede"><?php echo esc_html( $mmp_lede ); ?></p>
				</div>

				<figure class="mmp-about-hero__media">
					<div class="mmp-about-hero__arch-lines" aria-hidden="true">
						<span></span><span></span><span></span><span></span>
					</div>
					<div class="mmp-about-hero__frame">
						<img class="mmp-about-hero__image" src="<?php echo esc_url( $mmp_hero_image ); ?>"
							alt="" width="1811" height="868" loading="eager" fetchpriority="high" decoding="async" />
					</div>
				</figure>
			</div>
		</section>

		<section class="mmp-about-story" aria-labelledby="mmp-about-story-heading">
			<div class="mmp-shell mmp-about-story__inner">
				<div class="mmp-about-story__statement">
					<p class="mmp-eyebrow"><?php esc_html_e( 'The firm', 'mmp-law-child' ); ?></p>
					<h2 id="mmp-about-story-heading" class="mmp-about-story__heading">
						<?php esc_html_e( 'Clear thinking for consequential matters.', 'mmp-law-child' ); ?>
					</h2>
				</div>

				<div class="mmp-about-story__prose entry-content">
					<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
						<?php the_content(); ?>
					<?php else : ?>
						<p><?php esc_html_e( 'Mohamed Mahmoud & Partners approaches legal work through the commercial decision behind it. We listen closely, define the position clearly and build advice that can be acted on.', 'mmp-law-child' ); ?></p>
						<p><?php esc_html_e( 'The result is a focused relationship: direct access to the lawyers responsible for the matter, careful handling of sensitive information and communication without unnecessary complexity.', 'mmp-law-child' ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<?php
		/**
		 * Placeholder principles pending approved client copy.
		 *
		 * @param array<int, array{title: string, body: string}> $principles Principles.
		 */
		$mmp_principles = (array) apply_filters(
			'mmp_about_principles',
			array(
				array(
					'title' => __( 'Judgment before volume', 'mmp-law-child' ),
					'body'  => __( 'A focused view of the legal position, the commercial exposure and the decision that follows.', 'mmp-law-child' ),
				),
				array(
					'title' => __( 'Commercial clarity', 'mmp-law-child' ),
					'body'  => __( 'Advice written to be understood, discussed and used—not simply filed away.', 'mmp-law-child' ),
				),
				array(
					'title' => __( 'Disciplined discretion', 'mmp-law-child' ),
					'body'  => __( 'Sensitive mandates handled carefully, with direct communication and appropriate restraint.', 'mmp-law-child' ),
				),
			)
		);

		if ( array() !== $mmp_principles ) :
			?>
			<section class="mmp-principles mmp-band--dark" aria-labelledby="mmp-principles-heading">
				<div class="mmp-shell mmp-principles__inner">
					<div class="mmp-principles__head">
						<p class="mmp-eyebrow"><?php esc_html_e( 'How we work', 'mmp-law-child' ); ?></p>
						<h2 id="mmp-principles-heading" class="mmp-principles__heading">
							<?php esc_html_e( 'Three principles. One standard of attention.', 'mmp-law-child' ); ?>
						</h2>
					</div>

					<ol class="mmp-principles__list" role="list">
						<?php foreach ( $mmp_principles as $mmp_index => $mmp_principle ) : ?>
							<?php if ( ! empty( $mmp_principle['title'] ) ) : ?>
								<li class="mmp-principle">
									<span class="mmp-principle__number" aria-hidden="true">
										<?php echo esc_html( str_pad( (string) ( $mmp_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?>
									</span>
									<div>
										<h3 class="mmp-principle__title"><?php echo esc_html( (string) $mmp_principle['title'] ); ?></h3>
										<?php if ( ! empty( $mmp_principle['body'] ) ) : ?>
											<p class="mmp-principle__body"><?php echo esc_html( (string) $mmp_principle['body'] ); ?></p>
										<?php endif; ?>
									</div>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ol>
				</div>
			</section>
			<?php
		endif;

		$mmp_scope     = mmp_child_practice_items( 8 );
		$mmp_scope_url = mmp_child_page_url( 'our-practices' );

		if ( array() !== $mmp_scope ) :
			?>
			<section class="mmp-scope" aria-labelledby="mmp-scope-heading">
				<div class="mmp-shell mmp-scope__inner">
					<div class="mmp-scope__head">
						<p class="mmp-eyebrow"><?php esc_html_e( 'Practice areas', 'mmp-law-child' ); ?></p>
						<h2 id="mmp-scope-heading" class="mmp-scope__heading"><?php esc_html_e( 'Where the firm is instructed.', 'mmp-law-child' ); ?></h2>
						<?php if ( '' !== $mmp_scope_url ) : ?>
							<a class="mmp-link" href="<?php echo esc_url( $mmp_scope_url ); ?>"><?php esc_html_e( 'Explore all practices', 'mmp-law-child' ); ?></a>
						<?php endif; ?>
					</div>

					<ol class="mmp-scope__list" role="list">
						<?php foreach ( $mmp_scope as $mmp_index => $mmp_item ) : ?>
							<?php if ( ! empty( $mmp_item['title'] ) ) : ?>
								<li class="mmp-scope__item">
									<span aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $mmp_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
									<?php if ( ! empty( $mmp_item['url'] ) ) : ?>
										<a href="<?php echo esc_url( (string) $mmp_item['url'] ); ?>"><?php echo esc_html( (string) $mmp_item['title'] ); ?></a>
									<?php else : ?>
										<strong><?php echo esc_html( (string) $mmp_item['title'] ); ?></strong>
									<?php endif; ?>
								</li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ol>
				</div>
			</section>
			<?php
		endif;

		$mmp_people = mmp_child_lawyers_query( 12 );

		if ( $mmp_people->have_posts() ) :
			?>
			<section class="mmp-people" aria-labelledby="mmp-people-heading">
				<div class="mmp-shell mmp-people__inner">
					<p class="mmp-eyebrow"><?php esc_html_e( 'People', 'mmp-law-child' ); ?></p>
					<h2 id="mmp-people-heading" class="mmp-people__heading"><?php esc_html_e( 'The lawyers responsible for the work.', 'mmp-law-child' ); ?></h2>
					<ul class="mmp-people__rail" role="list">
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
			<?php
		endif;

	endwhile;

	mmp_child_contact_band(
		__( 'Speak with the firm.', 'mmp-law-child' ),
		__( 'Initial enquiries are handled in confidence and reviewed by the legal team.', 'mmp-law-child' )
	);
	?>
</main>

<?php
get_footer();
