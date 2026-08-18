<?php
/**
 * JSON-LD structured data.
 *
 * An SEO plugin (Rank Math / Yoast) handles titles, meta descriptions, OG tags,
 * sitemaps and canonicals. It does NOT know this is a law firm, so the
 * LegalService graph is written by hand here.
 *
 * @package Dodz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Edit these to match the client. Everything else is derived.
 *
 * @return array<string, mixed>
 */
function dodz_business_info(): array {
	return array(
		'name'      => get_bloginfo( 'name' ),
		'telephone' => '+20 10 0000 0000',
		'email'     => 'info@example.com',
		'street'    => '',
		'city'      => 'Cairo',
		'region'    => 'Cairo Governorate',
		'postal'    => '',
		'country'   => 'EG',
		'hours'     => array( 'Su-Th 09:00-17:00' ),
		'profiles'  => array(),
	);
}

/**
 * Build the organization node.
 *
 * @param string $home Home URL without trailing slash.
 * @return array<string, mixed>
 */
function dodz_schema_organization( string $home ): array {
	$info = dodz_business_info();

	$organization = array(
		'@type'       => 'LegalService',
		'@id'         => $home . '/#organization',
		'name'        => $info['name'],
		'url'         => $home . '/',
		'description' => get_bloginfo( 'description' ),
		'telephone'   => $info['telephone'],
		'email'       => $info['email'],
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => 'Egypt',
		),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $info['street'],
			'addressLocality' => $info['city'],
			'addressRegion'   => $info['region'],
			'postalCode'      => $info['postal'],
			'addressCountry'  => $info['country'],
		),
	);

	if ( ! empty( $info['hours'] ) ) {
		$organization['openingHours'] = $info['hours'];
	}

	if ( ! empty( $info['profiles'] ) ) {
		$organization['sameAs'] = $info['profiles'];
	}

	if ( has_custom_logo() ) {
		$logo_src = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
		if ( $logo_src ) {
			$organization['logo'] = array(
				'@type'  => 'ImageObject',
				'url'    => $logo_src[0],
				'width'  => $logo_src[1],
				'height' => $logo_src[2],
			);
		}
	}

	return $organization;
}

/**
 * Build the BlogPosting node for a single post.
 *
 * @param int    $post_id Post ID.
 * @param string $home    Home URL without trailing slash.
 * @return array<string, mixed>
 */
function dodz_schema_article( int $post_id, string $home ): array {
	$article = array(
		'@type'            => 'BlogPosting',
		'@id'              => get_permalink( $post_id ) . '#article',
		'headline'         => wp_strip_all_tags( get_the_title( $post_id ) ),
		'description'      => wp_strip_all_tags( get_the_excerpt( $post_id ) ),
		'datePublished'    => get_the_date( 'c', $post_id ),
		'dateModified'     => get_the_modified_date( 'c', $post_id ),
		'mainEntityOfPage' => array( '@id' => get_permalink( $post_id ) ),
		'author'           => array(
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
		),
		'publisher'        => array( '@id' => $home . '/#organization' ),
	);

	if ( has_post_thumbnail( $post_id ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( $post_id ), 'full' );
		if ( $img ) {
			$article['image'] = array(
				'@type'  => 'ImageObject',
				'url'    => $img[0],
				'width'  => $img[1],
				'height' => $img[2],
			);
		}
	}

	return $article;
}

/**
 * Output the JSON-LD graph in the document head.
 */
function dodz_print_schema(): void {
	$home = untrailingslashit( home_url() );

	$graph = array(
		dodz_schema_organization( $home ),
		array(
			'@type'           => 'WebSite',
			'@id'             => $home . '/#website',
			'url'             => $home . '/',
			'name'            => get_bloginfo( 'name' ),
			'publisher'       => array( '@id' => $home . '/#organization' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => array(
					'@type'       => 'EntryPoint',
					'urlTemplate' => $home . '/?s={search_term_string}',
				),
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	if ( is_singular( 'post' ) ) {
		$post_id     = (int) get_the_ID();
		$blog_page   = (int) get_option( 'page_for_posts' );
		$blog_url    = $blog_page ? get_permalink( $blog_page ) : $home . '/blog/';

		$graph[] = dodz_schema_article( $post_id, $home );
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => __( 'Home', 'dodz' ),
					'item'     => $home . '/',
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => __( 'Blog', 'dodz' ),
					'item'     => $blog_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => wp_strip_all_tags( get_the_title( $post_id ) ),
				),
			),
		);
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">'
		. wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
		. '</script>' . "\n";
}
add_action( 'wp_head', 'dodz_print_schema', 20 );
