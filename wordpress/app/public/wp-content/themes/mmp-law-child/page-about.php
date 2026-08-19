<?php
/**
 * About page template.
 *
 * WordPress picks this up automatically for the page with the slug "about"
 * (template hierarchy: page-{slug}.php). No template needs to be selected in
 * the editor, and nothing here is tied to a page ID.
 *
 * Content ownership:
 * - Title and the narrative body come from the page itself, so the client
 *   edits them in Gutenberg.
 * - The lede uses the page excerpt when one is set.
 * - People come from the mmp_lawyer post type registered by mmp-law-core, and
 *   render through the same card partial as the front page.
 * - The closing contact band is the shared one from inc/content.php.
 * - The three principles are placeholder copy pending the client's own
 *   wording, filterable via 'mmp_about_principles' so they can later move
 *   into content without editing this template.
 *
 * PHP baseline: 8.1.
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

		$mmp_lede = has_excerpt() ? get_the_excerpt() : '';

		if ( '' === $mmp_lede ) {
			/**
			 * Fallback lede for the About page header.
			 *
			 * PLACEHOLDER - used only until the page excerpt is filled in.
			 *
			 * @param string $lede Introductory sentence.
			 */
			$mmp_lede = (string) apply_filters(
				'mmp_about_lede',
				__( 'A practice built on judgment, discretion and a close reading of the commercial position.', 'mmp-law-child' )
			);
		}
		?>

		<?php
		/*
		 * Every page on the site opens on a dark band: the front page with a
		 * tall hero, inner pages with a short header like this one. Keeping
		 * that consistent is what makes the two read as one site.
		 */
		?>
		<section class="mmp-about__header mmp-band--dark" aria-labelledby="mmp-about-heading">
			<div class="mmp-shell mmp-about__header-inner">
				<p class="mmp-eyebrow"><?php esc_html_e( 'About the firm', 'mmp-law-child' ); ?></p>

				<h1 id="mmp-about-heading" class="mmp-about__heading"><?php the_title(); ?></h1>

				<hr class="mmp-rule" />

				<p class="mmp-about__lede"><?php echo esc_html( $mmp_lede ); ?></p>
			</div>
		</section>

		<?php
		/*
		 * Only render the narrative band when the page actually has body
		 * content, so a half-finished page does not leave an empty section
		 * with its own background colour.
		 */
		if ( '' !== trim( (string) get_the_content() ) ) :
			?>
			<section class="mmp-about__story" aria-labelledby="mmp-about-story-heading">
				<div class="mmp-shell mmp-about__story-inner">

					<h2 id="mmp-about-story-heading" class="mmp-about__story-label">
						<?php esc_html_e( 'The firm', 'mmp-law-child' ); ?>
					</h2>

					<div class="mmp-about__prose entry-content">
						<?php the_content(); ?>
					</div>

				</div>
			</section>
			<?php
		endif;

	endwhile;

	/**
	 * How the firm works.
	 *
	 * PLACEHOLDER copy pending the client's own wording.
	 *
	 * @param array<int, array{title: string, body: string}> $principles Principles.
	 */
	$mmp_principles = (array) apply_filters(
		'mmp_about_principles',
		array(
			array(
				'title' => __( 'Judgment before volume', 'mmp-law-child' ),
				'body'  => __( 'We take on matters where our experience changes the outcome, and we say so plainly when it will not.', 'mmp-law-child' ),
			),
			array(
				'title' => __( 'Commercial clarity', 'mmp-law-child' ),
				'body'  => __( 'Advice framed around your position, your exposure and the decision in front of you, not around the length of the memorandum.', 'mmp-law-child' ),
			),
			array(
				'title' => __( 'Disciplined discretion', 'mmp-law-child' ),
				'body'  => __( 'Sensitive mandates are handled quietly. Confidentiality is a working practice here, not a closing paragraph.', 'mmp-law-child' ),
			),
		)
	);

	if ( array() !== $mmp_principles ) :
		?>
		<section class="mmp-principles" aria-labelledby="mmp-principles-heading">
			<div class="mmp-shell mmp-principles__inner">

				<div class="mmp-principles__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'How we work', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-principles-heading" class="mmp-principles__heading">
						<?php esc_html_e( 'Three commitments that shape every mandate.', 'mmp-law-child' ); ?>
					</h2>
				</div>

				<ol class="mmp-principles__list" role="list">
					<?php
					$mmp_principle_index = 0;

					foreach ( $mmp_principles as $mmp_principle ) :
						if ( empty( $mmp_principle['title'] ) ) {
							continue;
						}

						++$mmp_principle_index;
						?>
						<li class="mmp-principle">
							<span class="mmp-principle__number" aria-hidden="true">
								<?php echo esc_html( str_pad( (string) $mmp_principle_index, 2, '0', STR_PAD_LEFT ) ); ?>
							</span>

							<h3 class="mmp-principle__title">
								<?php echo esc_html( (string) $mmp_principle['title'] ); ?>
							</h3>

							<?php if ( ! empty( $mmp_principle['body'] ) ) : ?>
								<p class="mmp-principle__body">
									<?php echo esc_html( (string) $mmp_principle['body'] ); ?>
								</p>
							<?php endif; ?>
						</li>
						<?php
					endforeach;
					?>
				</ol>

			</div>
		</section>
		<?php
	endif;

	/**
	 * How an engagement runs.
	 *
	 * PLACEHOLDER copy pending the client's own wording. Deliberately about
	 * process rather than history: nothing here asserts a founding date, a
	 * headcount or a credential the firm has not given us.
	 *
	 * Rendered as a description list rather than a third numbered grid - the
	 * principles above already carry that shape, and repeating it would make
	 * the page read as one template applied twice.
	 *
	 * @param array<int, array{stage: string, body: string}> $stages Engagement stages.
	 */
	$mmp_stages = (array) apply_filters(
		'mmp_about_engagement',
		array(
			array(
				'stage' => __( 'The first conversation', 'mmp-law-child' ),
				'body'  => __( 'A senior lawyer hears the matter directly. You leave that conversation knowing whether this is a firm that should be acting for you.', 'mmp-law-child' ),
			),
			array(
				'stage' => __( 'Scope in writing', 'mmp-law-child' ),
				'body'  => __( 'Before any work begins you receive the question being answered, who will answer it and what it will cost. Nothing starts on an open brief.', 'mmp-law-child' ),
			),
			array(
				'stage' => __( 'The work itself', 'mmp-law-child' ),
				'body'  => __( 'The lawyers who scoped the matter are the lawyers who run it. When the position changes you hear it then, not in a closing report.', 'mmp-law-child' ),
			),
			array(
				'stage' => __( 'What you are left with', 'mmp-law-child' ),
				'body'  => __( 'Written advice built to be acted on and re-read months later: the position, the exposure and the decision we would take in your place.', 'mmp-law-child' ),
			),
		)
	);

	if ( array() !== $mmp_stages ) :
		?>
		<section class="mmp-engagement mmp-band--dark" aria-labelledby="mmp-engagement-heading">
			<div class="mmp-shell mmp-engagement__inner">

				<div class="mmp-engagement__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Working with us', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-engagement-heading" class="mmp-engagement__heading">
						<?php esc_html_e( 'How an engagement actually runs.', 'mmp-law-child' ); ?>
					</h2>
				</div>

				<dl class="mmp-engagement__list">
					<?php
					foreach ( $mmp_stages as $mmp_stage ) :
						if ( empty( $mmp_stage['stage'] ) ) {
							continue;
						}
						?>
						<div class="mmp-stage">
							<dt class="mmp-stage__name">
								<?php echo esc_html( (string) $mmp_stage['stage'] ); ?>
							</dt>

							<dd class="mmp-stage__body">
								<?php echo esc_html( (string) ( $mmp_stage['body'] ?? '' ) ); ?>
							</dd>
						</div>
						<?php
					endforeach;
					?>
				</dl>

			</div>
		</section>
		<?php
	endif;

	/*
	 * Practice scope. Titles only, no summaries: the front page and the
	 * practices page both carry the descriptions, and repeating them here
	 * would turn this into a third copy of the same list. Real mmp_practice
	 * entries link through; the generic fallbacks render as plain text.
	 */
	$mmp_scope     = mmp_child_practice_items( 8 );
	$mmp_scope_url = mmp_child_page_url( 'our-practices' );

	if ( array() !== $mmp_scope ) :
		?>
		<section class="mmp-scope" aria-labelledby="mmp-scope-heading">
			<div class="mmp-shell mmp-scope__inner">

				<div class="mmp-scope__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Practice areas', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-scope-heading" class="mmp-scope__heading">
						<?php esc_html_e( 'Where the firm is instructed.', 'mmp-law-child' ); ?>
					</h2>

					<?php if ( '' !== $mmp_scope_url ) : ?>
						<p class="mmp-scope__more">
							<a class="mmp-link" href="<?php echo esc_url( $mmp_scope_url ); ?>">
								<?php esc_html_e( 'See what each area covers', 'mmp-law-child' ); ?>
							</a>
						</p>
					<?php endif; ?>
				</div>

				<ul class="mmp-scope__list" role="list">
					<?php
					foreach ( $mmp_scope as $mmp_scope_item ) :
						if ( empty( $mmp_scope_item['title'] ) ) {
							continue;
						}

						$mmp_scope_item_url = (string) ( $mmp_scope_item['url'] ?? '' );
						?>
						<li class="mmp-scope__item">
							<?php if ( '' !== $mmp_scope_item_url ) : ?>
								<a href="<?php echo esc_url( $mmp_scope_item_url ); ?>">
									<?php echo esc_html( (string) $mmp_scope_item['title'] ); ?>
								</a>
							<?php else : ?>
								<?php echo esc_html( (string) $mmp_scope_item['title'] ); ?>
							<?php endif; ?>
						</li>
						<?php
					endforeach;
					?>
				</ul>

			</div>
		</section>
		<?php
	endif;

	/*
	 * People. Hidden entirely until real profiles exist - inventing
	 * practitioners would misrepresent the firm.
	 */
	$mmp_people = mmp_child_lawyers_query( 12 );

	if ( $mmp_people->have_posts() ) :
		?>
		<section class="mmp-people" aria-labelledby="mmp-people-heading">
			<div class="mmp-shell mmp-people__inner">

				<div class="mmp-people__head">
					<p class="mmp-eyebrow"><?php esc_html_e( 'People', 'mmp-law-child' ); ?></p>

					<h2 id="mmp-people-heading" class="mmp-people__heading">
						<?php esc_html_e( 'The lawyers you will actually work with.', 'mmp-law-child' ); ?>
					</h2>
				</div>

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

	mmp_child_contact_band(
		__( 'Speak with the firm.', 'mmp-law-child' ),
		__( 'Initial enquiries are handled in confidence by a senior lawyer, not a form queue.', 'mmp-law-child' )
	);
	?>

</main>

<?php
get_footer();
