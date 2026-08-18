<?php
/**
 * Registers the firm's structured content.
 *
 * @package MMP_Law_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class MMP_Law_Core_Content_Types {

	const LAWYER_POST_TYPE  = 'mmp_lawyer';
	const PRACTICE_POST_TYPE = 'mmp_practice';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register post types and their REST-visible metadata.
	 */
	public static function register() {
		self::register_lawyer_post_type();
		self::register_practice_post_type();
		self::register_lawyer_meta();
	}

	/**
	 * Register lawyer profiles.
	 */
	private static function register_lawyer_post_type() {
		$labels = array(
			'name'                  => _x( 'Lawyers', 'Post type general name', 'mmp-law-core' ),
			'singular_name'         => _x( 'Lawyer', 'Post type singular name', 'mmp-law-core' ),
			'menu_name'             => _x( 'Lawyers', 'Admin menu text', 'mmp-law-core' ),
			'name_admin_bar'        => _x( 'Lawyer', 'Add new on toolbar', 'mmp-law-core' ),
			'add_new'               => __( 'Add New', 'mmp-law-core' ),
			'add_new_item'          => __( 'Add New Lawyer', 'mmp-law-core' ),
			'new_item'              => __( 'New Lawyer', 'mmp-law-core' ),
			'edit_item'             => __( 'Edit Lawyer', 'mmp-law-core' ),
			'view_item'             => __( 'View Lawyer', 'mmp-law-core' ),
			'all_items'             => __( 'All Lawyers', 'mmp-law-core' ),
			'search_items'          => __( 'Search Lawyers', 'mmp-law-core' ),
			'not_found'             => __( 'No lawyers found.', 'mmp-law-core' ),
			'not_found_in_trash'    => __( 'No lawyers found in Trash.', 'mmp-law-core' ),
			'featured_image'        => __( 'Portrait', 'mmp-law-core' ),
			'set_featured_image'    => __( 'Set portrait', 'mmp-law-core' ),
			'remove_featured_image' => __( 'Remove portrait', 'mmp-law-core' ),
			'use_featured_image'    => __( 'Use as portrait', 'mmp-law-core' ),
			'archives'              => __( 'Lawyer archives', 'mmp-law-core' ),
	);

		register_post_type(
			self::LAWYER_POST_TYPE,
			array(
				'labels'             => $labels,
				'public'             => true,
				'publicly_queryable' => true,
				'show_in_rest'       => true,
				'menu_icon'          => 'dashicons-businessperson',
				'has_archive'        => 'lawyers',
				'rewrite'            => array(
					'slug'       => 'lawyers',
					'with_front' => false,
				),
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
				'menu_position'      => 20,
			)
		);
	}

	/**
	 * Register practice areas.
	 */
	private static function register_practice_post_type() {
		$labels = array(
			'name'               => _x( 'Practice Areas', 'Post type general name', 'mmp-law-core' ),
			'singular_name'      => _x( 'Practice Area', 'Post type singular name', 'mmp-law-core' ),
			'menu_name'          => _x( 'Practice Areas', 'Admin menu text', 'mmp-law-core' ),
			'name_admin_bar'     => _x( 'Practice Area', 'Add new on toolbar', 'mmp-law-core' ),
			'add_new'            => __( 'Add New', 'mmp-law-core' ),
			'add_new_item'       => __( 'Add New Practice Area', 'mmp-law-core' ),
			'new_item'           => __( 'New Practice Area', 'mmp-law-core' ),
			'edit_item'          => __( 'Edit Practice Area', 'mmp-law-core' ),
			'view_item'          => __( 'View Practice Area', 'mmp-law-core' ),
			'all_items'          => __( 'All Practice Areas', 'mmp-law-core' ),
			'search_items'       => __( 'Search Practice Areas', 'mmp-law-core' ),
			'not_found'          => __( 'No practice areas found.', 'mmp-law-core' ),
			'not_found_in_trash' => __( 'No practice areas found in Trash.', 'mmp-law-core' ),
			'archives'           => __( 'Practice area archives', 'mmp-law-core' ),
		);

		register_post_type(
			self::PRACTICE_POST_TYPE,
			array(
				'labels'             => $labels,
				'public'             => true,
				'publicly_queryable' => true,
				'show_in_rest'       => true,
				'menu_icon'          => 'dashicons-index-card',
				'has_archive'        => 'practice-areas',
				'rewrite'            => array(
					'slug'       => 'practice-areas',
					'with_front' => false,
				),
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
				'menu_position'      => 21,
			)
		);
	}

	/**
	 * Register lawyer metadata for the REST API and revisions.
	 */
	private static function register_lawyer_meta() {
		$text_fields = array(
			'mmp_position'       => 'sanitize_text_field',
			'mmp_email'          => 'sanitize_email',
			'mmp_phone'          => 'sanitize_text_field',
			'mmp_linkedin_url'   => 'esc_url_raw',
			'mmp_qualifications' => 'sanitize_textarea_field',
		);

		foreach ( $text_fields as $meta_key => $sanitize_callback ) {
			register_post_meta(
				self::LAWYER_POST_TYPE,
				$meta_key,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => $sanitize_callback,
					'auth_callback'     => array( __CLASS__, 'can_edit_meta' ),
					'revisions_enabled' => true,
				)
			);
		}

		register_post_meta(
			self::LAWYER_POST_TYPE,
			'mmp_practice_area_ids',
			array(
				'type'              => 'array',
				'single'            => true,
				'default'           => array(),
				'show_in_rest'      => array(
					'schema' => array(
						'type'  => 'array',
						'items' => array( 'type' => 'integer' ),
					),
				),
				'sanitize_callback' => array( __CLASS__, 'sanitize_practice_area_ids' ),
				'auth_callback'     => array( __CLASS__, 'can_edit_meta' ),
				'revisions_enabled' => true,
			)
		);
	}

	/**
	 * Restrict metadata changes to users who can edit the profile.
	 *
	 * @param bool   $allowed   Whether access is currently allowed.
	 * @param string $meta_key  Metadata key.
	 * @param int    $object_id Lawyer post ID.
	 * @return bool
	 */
	public static function can_edit_meta( $allowed, $meta_key, $object_id ) {
		return current_user_can( 'edit_post', (int) $object_id );
	}

	/**
	 * Sanitize a list of related practice area IDs.
	 *
	 * @param mixed $value Submitted value.
	 * @return int[]
	 */
	public static function sanitize_practice_area_ids( $value ) {
		if ( ! is_array( $value ) ) {
			return array();
		}

		$ids = array_map( 'absint', $value );
		$ids = array_filter(
			$ids,
			static function ( $post_id ) {
				return self::PRACTICE_POST_TYPE === get_post_type( $post_id );
			}
		);

		return array_values( array_unique( $ids ) );
	}
}
