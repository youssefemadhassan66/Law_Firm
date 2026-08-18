<?php
/**
 * Plugin Name: Dodz Hardening
 * Description: Site-level security hardening. Lives in mu-plugins so it cannot be deactivated from the dashboard and survives a theme switch.
 * Version: 1.0.0
 * Author: Youssef Emad
 *
 * Install: copy to wp-content/mu-plugins/dodz-hardening.php
 * (create the mu-plugins directory if it does not exist).
 *
 * @package Dodz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Disable XML-RPC entirely.
 *
 * xmlrpc.php is the single most-attacked endpoint on any WordPress install:
 * it allows password guessing at scale via system.multicall, and it is used
 * for pingback-based DDoS reflection. This site does not use the Jetpack app
 * or remote publishing, so there is no reason to leave it reachable.
 * Also block it at the web-server level (see docs/security.md).
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

add_filter(
	'wp_headers',
	static function ( array $headers ): array {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );

/**
 * Block user enumeration.
 *
 * By default /?author=1 redirects to /author/admin/, and the REST endpoint
 * /wp-json/wp/v2/users lists every account. Both hand an attacker valid
 * usernames, which turns a password-guessing attack into a one-variable
 * problem. Deny both for visitors who are not logged in.
 */
add_action(
	'init',
	static function (): void {
		if ( is_admin() || is_user_logged_in() ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['author'] ) ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	}
);

add_filter(
	'rest_endpoints',
	static function ( array $endpoints ): array {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}

		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );

		return $endpoints;
	}
);

/**
 * Generic login error message.
 *
 * WordPress normally says "unknown username" vs "the password you entered
 * is incorrect", which confirms to an attacker when a username is valid.
 */
add_filter(
	'login_errors',
	static function (): string {
		return __( 'Login failed. Check your credentials and try again.', 'dodz' );
	}
);

/**
 * Security response headers.
 *
 * Content-Security-Policy is deliberately NOT set here: the block editor and
 * most plugins use inline scripts, so a strict CSP breaks wp-admin. Add one
 * later, front-end only, once the plugin set is final.
 */
add_action(
	'send_headers',
	static function (): void {
		if ( is_admin() ) {
			return;
		}

		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Permissions-Policy: geolocation=(), microphone=(), camera=(), interest-cohort=()' );

		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
		}
	}
);

/**
 * Restrict uploads to the file types this site actually needs.
 *
 * The client uploads photos and the occasional PDF. Anything else — SVG in
 * particular, which can carry script — is rejected. Do not "just allow SVG"
 * without a sanitizer; it is a stored-XSS vector.
 *
 * @param array<string, string> $mimes Allowed MIME types.
 * @return array<string, string>
 */
add_filter(
	'upload_mimes',
	static function ( array $mimes ): array {
		return array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'webp'         => 'image/webp',
			'avif'         => 'image/avif',
			'gif'          => 'image/gif',
			'pdf'          => 'application/pdf',
		);
	},
	99
);

/**
 * Force strong passwords for anyone who can publish.
 * Blocks the "reset it to something easy" habit after handover.
 */
add_action(
	'user_profile_update_errors',
	static function ( WP_Error $errors, bool $update, stdClass $user ): void {
		if ( empty( $user->user_pass ) ) {
			return;
		}

		if ( strlen( $user->user_pass ) < 12 ) {
			$errors->add( 'weak_password', __( '<strong>Error</strong>: Password must be at least 12 characters.', 'dodz' ) );
		}
	},
	10,
	3
);
