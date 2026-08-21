<?php
/**
 * Practice Areas landing page.
 *
 * The surrounding layout belongs to the theme. Individual practice areas are
 * editable mmp_practice posts supplied by mmp-law-core. Until the firm adds
 * those entries, mmp_child_practice_items() uses its generic, non-factual
 * working list so the layout can be reviewed locally.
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
	$mmp_heading    = ( '' !== $mmp_page_title && 'our-practices' !== strtolower( $mmp_page_title ) )
		? $mmp_page_title
		: __( 'Where we bring clarity.', 'mmp-law-child' );
	$mmp_heading    = (string) apply_filters( 'mmp_practices_hero_heading', $mmp_heading );
	$mmp_lede       = has_excerpt()
		? get_the_excerpt()
		: __( 'Focused advice across the legal questions that shape commercial decisions.', 'mmp-law-child' );
	$mmp_practices  = mmp_child_practice_items( 12 );
	$mmp_contact    = mmp_child_contact_url();
	$mmp_image      = (string) apply_filters(
		'mmp_practices_editorial_image',
		get_stylesheet_directory_uri() . '/assets/images/contact-office.jpg'
	);
	?>

	<main id="mmp-practices-page" class="mmp-editorial-page mmp-practices-page">
		<section class="mmp-directory-hero" aria-labelledby="mmp-practices-heading">
			<div class="mmp-shell mmp-directory-hero__inner">
				<p class="mmp-eyebrow"><?php esc_html_e( 'Practice areas', 'mmp-law-child' ); ?></p>
				<h1 id="mmp-practices-heading" class="mmp-directory-hero__heading"><?php echo esc_html( $mmp_heading ); ?></h1>
				<hr class="mmp-rule" />
				<p class="mmp-directory-hero__lede"><?php echo esc_html( $mmp_lede ); ?></p>
			</div>
		</section>

		<section class="mmp-practice-directory" aria-labelledby="mmp-practice-directory-heading">
			<div class="mmp-shell mmp-practice-directory__inner">
				<h2 id="mmp-practice-directory-heading" class="mmp-visually-hidden">
					<?php esc_html_e( 'Practice area directory', 'mmp-law-child' ); ?>
				</h2>

				<ol class="mmp-practice-directory__list" role="list">
					<?php foreach ( $mmp_practices as $mmp_index => $mmp_practice ) : ?>
						<?php if ( empty( $mmp_practice['title'] ) ) : ?>
							<?php continue; ?>
						<?php endif; ?>
						<li class="mmp-practice-directory__item">
							<span class="mmp-practice-directory__index" aria-hidden="true">
								<?php echo esc_html( str_pad( (string) ( $mmp_index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?>
							</span>

							<h3 class="mmp-practice-directory__title">
								<?php if ( ! empty( $mmp_practice['url'] ) ) : ?>
									<a href="<?php echo esc_url( (string) $mmp_practice['url'] ); ?>">
										<?php echo esc_html( (string) $mmp_practice['title'] ); ?>
									</a>
								<?php else : ?>
									<?php echo esc_html( (string) $mmp_practice['title'] ); ?>
								<?php endif; ?>
							</h3>

							<?php if ( ! empty( $mmp_practice['summary'] ) ) : ?>
								<p class="mmp-practice-directory__summary">
									<?php echo esc_html( (string) $mmp_practice['summary'] ); ?>
								</p>
							<?php endif; ?>

							<?php if ( 3 === $mmp_index ) : ?>
								<figure class="mmp-practice-directory__image">
									<img src="<?php echo esc_url( $mmp_image ); ?>" alt="" width="1536" height="1024" loading="lazy" decoding="async" />
								</figure>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>

		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<section class="mmp-editorial-content" aria-label="<?php esc_attr_e( 'Additional practice area information', 'mmp-law-child' ); ?>">
				<div class="mmp-shell entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

		<section class="mmp-editorial-cta mmp-band--dark" aria-labelledby="mmp-practice-cta-heading">
			<?php mmp_child_arches( 'mmp-editorial-cta__arches' ); ?>
			<div class="mmp-shell mmp-editorial-cta__inner">
				<div>
					<p class="mmp-eyebrow"><?php esc_html_e( 'A considered next step', 'mmp-law-child' ); ?></p>
					<h2 id="mmp-practice-cta-heading" class="mmp-editorial-cta__heading">
						<?php esc_html_e( 'Discuss a matter with the firm.', 'mmp-law-child' ); ?>
					</h2>
				</div>
				<?php if ( '' !== $mmp_contact ) : ?>
					<a class="mmp-link mmp-editorial-cta__link" href="<?php echo esc_url( $mmp_contact ); ?>">
						<?php esc_html_e( 'Make an enquiry', 'mmp-law-child' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</section>
	</main>

	<?php
endwhile;

get_footer();
