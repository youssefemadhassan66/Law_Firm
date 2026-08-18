<?php
/**
 * Central firm contact details.
 *
 * @package MMP_Law_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class MMP_Law_Core_Settings {

	const OPTION_NAME = 'mmp_firm_details';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_settings_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Add the Firm Details page under Settings.
	 */
	public static function add_settings_page() {
		add_options_page(
			__( 'Firm Details', 'mmp-law-core' ),
			__( 'Firm Details', 'mmp-law-core' ),
			'manage_options',
			'mmp-firm-details',
			array( __CLASS__, 'render_settings_page' )
		);
	}

	/**
	 * Register a single validated settings record.
	 */
	public static function register_settings() {
		register_setting(
			'mmp_firm_details_group',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'default'           => array(),
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
			)
		);

		add_settings_section(
			'mmp_firm_contact_section',
			__( 'Public contact information', 'mmp-law-core' ),
			array( __CLASS__, 'render_section_intro' ),
			'mmp-firm-details'
		);

		foreach ( self::get_fields() as $key => $field ) {
			add_settings_field(
				'mmp_firm_' . $key,
				$field['label'],
				array( __CLASS__, 'render_field' ),
				'mmp-firm-details',
				'mmp_firm_contact_section',
				array(
					'key'         => $key,
					'type'        => $field['type'],
					'description' => $field['description'],
				)
			);
		}
	}

	/**
	 * Define available public details.
	 *
	 * @return array<string,array<string,string>>
	 */
	private static function get_fields() {
		return array(
			'phone' => array(
				'label'       => __( 'Phone', 'mmp-law-core' ),
				'type'        => 'tel',
				'description' => __( 'The main public office number.', 'mmp-law-core' ),
			),
			'email' => array(
				'label'       => __( 'Email', 'mmp-law-core' ),
				'type'        => 'email',
				'description' => __( 'Use a public enquiries address, not a personal administrator email.', 'mmp-law-core' ),
			),
			'address' => array(
				'label'       => __( 'Office address', 'mmp-law-core' ),
				'type'        => 'textarea',
				'description' => __( 'Enter the public postal address.', 'mmp-law-core' ),
			),
			'map_url' => array(
				'label'       => __( 'Map URL', 'mmp-law-core' ),
				'type'        => 'url',
				'description' => __( 'A full link to the office location on the approved map service.', 'mmp-law-core' ),
			),
			'linkedin_url' => array(
				'label'       => __( 'LinkedIn URL', 'mmp-law-core' ),
				'type'        => 'url',
				'description' => __( 'The firm profile URL.', 'mmp-law-core' ),
			),
		);
	}

	/**
	 * Sanitize the whole option with a field allowlist.
	 *
	 * @param mixed $input Submitted settings.
	 * @return array<string,string>
	 */
	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$sanitized = array();
		foreach ( self::get_fields() as $key => $field ) {
			$value = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : '';

			switch ( $field['type'] ) {
				case 'email':
					$value = sanitize_email( $value );
					break;
				case 'url':
					$value = esc_url_raw( $value );
					break;
				case 'textarea':
					$value = sanitize_textarea_field( $value );
					break;
				default:
					$value = sanitize_text_field( $value );
			}

			if ( '' !== $value ) {
				$sanitized[ $key ] = $value;
			}
		}

		return $sanitized;
	}

	/**
	 * Explain what belongs in this screen.
	 */
	public static function render_section_intro() {
		echo '<p>' . esc_html__( 'These values can be reused in the header, footer, contact page, and structured data. Do not enter confidential client information.', 'mmp-law-core' ) . '</p>';
	}

	/**
	 * Render one validated setting field.
	 *
	 * @param array<string,string> $args Field arguments.
	 */
	public static function render_field( $args ) {
		$options = get_option( self::OPTION_NAME, array() );
		$key     = $args['key'];
		$value   = isset( $options[ $key ] ) ? $options[ $key ] : '';
		$name    = self::OPTION_NAME . '[' . $key . ']';

		if ( 'textarea' === $args['type'] ) {
			printf(
				'<textarea class="large-text" id="%1$s" name="%2$s" rows="4">%3$s</textarea>',
				esc_attr( 'mmp-firm-' . $key ),
				esc_attr( $name ),
				esc_textarea( $value )
			);
		} else {
			printf(
				'<input class="regular-text" id="%1$s" name="%2$s" type="%3$s" value="%4$s">',
				esc_attr( 'mmp-firm-' . $key ),
				esc_attr( $name ),
				esc_attr( $args['type'] ),
				esc_attr( $value )
			);
		}

		if ( ! empty( $args['description'] ) ) {
			echo '<p class="description">' . esc_html( $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render the settings screen.
	 */
	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Firm Details', 'mmp-law-core' ); ?></h1>
			<form action="options.php" method="post">
				<?php
				settings_fields( 'mmp_firm_details_group' );
				do_settings_sections( 'mmp-firm-details' );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
