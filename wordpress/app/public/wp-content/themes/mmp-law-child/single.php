<?php
/**
 * Firm publication template.
 *
 * This serves both Latest News and Our Insights. The post category decides
 * where the reader returns, while every article stays in the standard
 * WordPress Posts editor the client already knows.
 *
 * @package MMP_Law_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$mmp_is_news       = has_category( 'news' );
	$mmp_section_label = $mmp_is_news
		? __( 'Latest news', 'mmp-law-child' )
		: __( 'Our insights', 'mmp-law-child' );
	$mmp_return_label  = $mmp_is_news
		? __( 'Back to latest news', 'mmp-law-child' )
		: __( 'Back to our insights', 'mmp-law-child' );
	$mmp_return_url    = mmp_child_page_url( $mmp_is_news ? 'latest-news' : 'our-insights' );
	$mmp_categories    = get_the_category();
	$mmp_category_name = ! empty( $mmp_categories ) ? (string) $mmp_categories[0]->name : '';
	$mmp_excerpt       = trim( (string) get_the_excerpt() );
	?>

	<main id="mmp-article-page" class="mmp-article-page">
		<article <?php post_class( 'mmp-article' ); ?>>
			<header class="mmp-article-hero mmp-band--dark">
				<div class="mmp-shell">
					<?php if ( '' !== $mmp_return_url ) : ?>
						<a class="mmp-article-hero__back" href="<?php echo esc_url( $mmp_return_url ); ?>">
							<span aria-hidden="true">&#8592;</span>
							<?php echo esc_html( $mmp_return_label ); ?>
						</a>
					<?php endif; ?>

					<div class="mmp-article-hero__grid">
						<div class="mmp-article-hero__copy">
							<p class="mmp-eyebrow"><?php echo esc_html( $mmp_section_label ); ?></p>
							<p class="mmp-article-hero__meta">
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
								<?php if ( '' !== $mmp_category_name ) : ?>
									<span aria-hidden="true">/</span>
									<?php echo esc_html( $mmp_category_name ); ?>
								<?php endif; ?>
							</p>
							<h1 class="mmp-article-hero__title"><?php the_title(); ?></h1>

							<?php if ( '' !== $mmp_excerpt ) : ?>
								<p class="mmp-article-hero__lede"><?php echo esc_html( $mmp_excerpt ); ?></p>
							<?php endif; ?>
						</div>

						<figure class="mmp-article-hero__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async' ) ); ?>
							<?php else : ?>
								<?php mmp_child_arches( 'mmp-article-hero__mark' ); ?>
							<?php endif; ?>
						</figure>
					</div>
				</div>
			</header>

			<div class="mmp-article-body">
				<div class="mmp-shell mmp-article-body__inner">
					<aside class="mmp-article-body__aside" aria-label="<?php esc_attr_e( 'Publication details', 'mmp-law-child' ); ?>">
						<p><?php esc_html_e( 'Firm publication', 'mmp-law-child' ); ?></p>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F Y' ) ); ?></time>
					</aside>

					<div class="mmp-article-body__content entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</article>

		<?php
		mmp_child_contact_band(
			__( 'Begin with a conversation.', 'mmp-law-child' ),
			__( 'For a new matter, contact the firm with a short, non-confidential outline of the issue.', 'mmp-law-child' )
		);
		?>
	</main>

	<?php
endwhile;

get_footer();
