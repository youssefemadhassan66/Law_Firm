<?php
/**
 * People landing page.
 *
 * Lawyer profiles come from the mmp_lawyer post type. The page never creates
 * stand-in lawyers: while the firm is collecting approved biographies and
 * portraits, it renders a designed publishing state instead of fabricated
 * profiles.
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
	$mmp_heading    = ( '' !== $mmp_page_title && 'people' !== strtolower( $mmp_page_title ) )
		? $mmp_page_title
		: __( 'Counsel led by experience.', 'mmp-law-child' );
	$mmp_heading    = (string) apply_filters( 'mmp_people_hero_heading', $mmp_heading );
	$mmp_lede       = has_excerpt()
		? get_the_excerpt()
		: __( 'Meet the lawyers responsible for the work and the relationships that support it.', 'mmp-law-child' );
	$mmp_people     = mmp_child_lawyers_query( 24 );
	$mmp_has_people = $mmp_people->have_posts();
	$mmp_demo_team  = array(
		array(
			'name'  => __( 'Demo profile 01', 'mmp-law-child' ),
			'role'  => __( 'Partner', 'mmp-law-child' ),
			'image' => 'assets/images/demo-team/demo-profile-01.png',
		),
		array(
			'name'  => __( 'Demo profile 02', 'mmp-law-child' ),
			'role'  => __( 'Counsel', 'mmp-law-child' ),
			'image' => 'assets/images/demo-team/demo-profile-02.png',
		),
		array(
			'name'  => __( 'Demo profile 03', 'mmp-law-child' ),
			'role'  => __( 'Associate', 'mmp-law-child' ),
			'image' => 'assets/images/demo-team/demo-profile-03.png',
		),
		array(
			'name'  => __( 'Demo profile 04', 'mmp-law-child' ),
			'role'  => __( 'Senior counsel', 'mmp-law-child' ),
			'image' => 'assets/images/demo-team/demo-profile-04.png',
		),
		array(
			'name'  => __( 'Demo profile 05', 'mmp-law-child' ),
			'role'  => __( 'Associate', 'mmp-law-child' ),
			'image' => 'assets/images/demo-team/demo-profile-05.png',
		),
	);
	?>

	<main id="mmp-people-page" class="mmp-editorial-page mmp-people-page">
		<section class="mmp-people-hero mmp-band--dark" aria-labelledby="mmp-people-page-heading">
			<div class="mmp-shell mmp-people-hero__inner">
				<div class="mmp-people-hero__copy">
					<p class="mmp-eyebrow"><?php esc_html_e( 'Our people', 'mmp-law-child' ); ?></p>
					<hr class="mmp-rule" />
					<h1 id="mmp-people-page-heading" class="mmp-people-hero__heading"><?php echo esc_html( $mmp_heading ); ?></h1>
					<p class="mmp-people-hero__lede"><?php echo esc_html( $mmp_lede ); ?></p>
					<p class="mmp-people-hero__action">
						<a class="mmp-button mmp-button--ghost" href="#mmp-people-profiles">
							<?php esc_html_e( 'Meet the team', 'mmp-law-child' ); ?>
						</a>
					</p>
					<?php if ( ! $mmp_has_people ) : ?>
						<p class="mmp-people-hero__demo-note">
							<?php esc_html_e( 'Temporary local demo profiles — replace before launch.', 'mmp-law-child' ); ?>
						</p>
					<?php endif; ?>
				</div>

				<?php if ( $mmp_has_people ) : ?>
					<ul id="mmp-people-profiles" class="mmp-people-hero__rail mmp-people__rail" role="list" tabindex="0" data-mmp-people-marquee aria-label="<?php esc_attr_e( 'Lawyers', 'mmp-law-child' ); ?>">
						<?php
						while ( $mmp_people->have_posts() ) :
							$mmp_people->the_post();
							mmp_child_person_card();
						endwhile;
						wp_reset_postdata();
						?>
					</ul>
				<?php else : ?>
					<ul id="mmp-people-profiles" class="mmp-people-hero__rail mmp-people__rail mmp-people-hero__rail--demo" role="list" tabindex="0" data-mmp-people-marquee aria-label="<?php esc_attr_e( 'Temporary demo lawyer profiles', 'mmp-law-child' ); ?>">
						<?php foreach ( $mmp_demo_team as $mmp_demo_profile ) : ?>
							<li class="mmp-person mmp-person--demo">
								<article class="mmp-person__link">
									<div class="mmp-person__media">
										<img class="mmp-person__image" src="<?php echo esc_url( get_theme_file_uri( $mmp_demo_profile['image'] ) ); ?>" alt="" loading="lazy" decoding="async" />
									</div>
									<h3 class="mmp-person__name"><?php echo esc_html( $mmp_demo_profile['name'] ); ?></h3>
									<p class="mmp-person__position"><?php echo esc_html( $mmp_demo_profile['role'] ); ?></p>
								</article>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<section class="mmp-editorial-content mmp-people-page__content" aria-label="<?php esc_attr_e( 'Additional information about the team', 'mmp-law-child' ); ?>">
				<div class="mmp-shell entry-content"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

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
