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
 * - People come from the mmp_lawyer post type registered by mmp-law-core.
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

		<section class="mmp-about__header" aria-labelledby="mmp-about-heading">
			<div class="mmp-shell mmp-about__header-inner">
				<p class="mmp-eyebrow"><?php esc_html_e( 'About', 'mmp-law-child' ); ?></p>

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

	$mmp_people = new WP_Query(
		array(
			'post_type'              => 'mmp_lawyer',
			'post_status'            => 'publish',
			'posts_per_page'         => 12,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);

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

				<ul class="mmp-people__list" role="list">
					<?php
					while ( $mmp_people->have_posts() ) :
						$mmp_people->the_post();

						$mmp_position = (string) get_post_meta( get_the_ID(), 'mmp_position', true );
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

								<?php if ( '' !== $mmp_position ) : ?>
									<p class="mmp-person__position"><?php echo esc_html( $mmp_position ); ?></p>
								<?php endif; ?>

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

	$mmp_contact_url = mmp_child_contact_url();
	?>

	<section class="mmp-about__cta mmp-band--dark" aria-labelledby="mmp-about-cta-heading">
		<div class="mmp-shell mmp-about__cta-inner">

			<h2 id="mmp-about-cta-heading" class="mmp-about__cta-heading">
				<?php esc_html_e( 'Speak with the firm.', 'mmp-law-child' ); ?>
			</h2>

			<?php if ( '' !== $mmp_contact_url ) : ?>
				<a class="mmp-link mmp-about__cta-link" href="<?php echo esc_url( $mmp_contact_url ); ?>">
					<?php esc_html_e( 'Make an enquiry', 'mmp-law-child' ); ?>
				</a>
			<?php endif; ?>

		</div>
	</section>

</main>

<?php
get_footer();
