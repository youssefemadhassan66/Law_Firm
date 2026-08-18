<?php
/**
 * Native secure editing fields for lawyer profiles.
 *
 * @package MMP_Law_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class MMP_Law_Core_Meta_Boxes {

	const NONCE_ACTION = 'mmp_lawyer_details_save';
	const NONCE_NAME   = 'mmp_lawyer_details_nonce';

	/**
	 * Register hooks.
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post_' . MMP_Law_Core_Content_Types::LAWYER_POST_TYPE, array( __CLASS__, 'save_lawyer' ) );
	}

	/**
	 * Add the profile details panel.
	 */
	public static function add_meta_boxes() {
		add_meta_box(
			'mmp-lawyer-details',
			__( 'Lawyer Details', 'mmp-law-core' ),
			array( __CLASS__, 'render_lawyer_meta_box' ),
			MMP_Law_Core_Content_Types::LAWYER_POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * Render secure native fields.
	 *
	 * @param WP_Post $post Current lawyer profile.
	 */
	public static function render_lawyer_meta_box( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

		$position       = get_post_meta( $post->ID, 'mmp_position', true );
		$email          = get_post_meta( $post->ID, 'mmp_email', true );
		$phone          = get_post_meta( $post->ID, 'mmp_phone', true );
		$linkedin_url   = get_post_meta( $post->ID, 'mmp_linkedin_url', true );
		$qualifications = get_post_meta( $post->ID, 'mmp_qualifications', true );
		$selected_areas = MMP_Law_Core_Content_Types::sanitize_practice_area_ids(
			(array) get_post_meta( $post->ID, 'mmp_practice_area_ids', true )
		);
		$practice_areas = get_posts(
			array(
				'post_type'      => MMP_Law_Core_Content_Types::PRACTICE_POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => -1,
				'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			)
		);
		?>
		<table class="form-table" role="presentation">
			<tbody>
				<tr>
					<th scope="row"><label for="mmp-position"><?php esc_html_e( 'Position or title', 'mmp-law-core' ); ?></label></th>
					<td><input class="regular-text" id="mmp-position" name="mmp_position" type="text" value="<?php echo esc_attr( $position ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mmp-email"><?php esc_html_e( 'Public email', 'mmp-law-core' ); ?></label></th>
					<td><input class="regular-text" id="mmp-email" name="mmp_email" type="email" value="<?php echo esc_attr( $email ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mmp-phone"><?php esc_html_e( 'Public phone', 'mmp-law-core' ); ?></label></th>
					<td><input class="regular-text" id="mmp-phone" name="mmp_phone" type="tel" value="<?php echo esc_attr( $phone ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mmp-linkedin-url"><?php esc_html_e( 'LinkedIn URL', 'mmp-law-core' ); ?></label></th>
					<td><input class="large-text" id="mmp-linkedin-url" name="mmp_linkedin_url" type="url" value="<?php echo esc_attr( $linkedin_url ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="mmp-qualifications"><?php esc_html_e( 'Qualifications and admissions', 'mmp-law-core' ); ?></label></th>
					<td>
						<textarea class="large-text" id="mmp-qualifications" name="mmp_qualifications" rows="5"><?php echo esc_textarea( $qualifications ); ?></textarea>
						<p class="description"><?php esc_html_e( 'Enter one item per line.', 'mmp-law-core' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Practice areas', 'mmp-law-core' ); ?></th>
					<td>
						<?php if ( $practice_areas ) : ?>
							<fieldset>
								<legend class="screen-reader-text"><?php esc_html_e( 'Select practice areas', 'mmp-law-core' ); ?></legend>
								<?php foreach ( $practice_areas as $practice_area ) : ?>
									<label style="display:block;margin-block-end:6px;">
										<input name="mmp_practice_area_ids[]" type="checkbox" value="<?php echo esc_attr( $practice_area->ID ); ?>" <?php checked( in_array( $practice_area->ID, $selected_areas, true ) ); ?>>
										<?php echo esc_html( get_the_title( $practice_area ) ); ?>
									</label>
								<?php endforeach; ?>
							</fieldset>
						<?php else : ?>
							<p><?php esc_html_e( 'Create a Practice Area first, then return here to connect it.', 'mmp-law-core' ); ?></p>
						<?php endif; ?>
					</td>
				</tr>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Validate and save lawyer metadata.
	 *
	 * @param int $post_id Lawyer post ID.
	 */
	public static function save_lawyer( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_NAME ] ) ) {
			return;
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) );
		if ( ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array(
			'mmp_position'       => 'sanitize_text_field',
			'mmp_email'          => 'sanitize_email',
			'mmp_phone'          => 'sanitize_text_field',
			'mmp_linkedin_url'   => 'esc_url_raw',
			'mmp_qualifications' => 'sanitize_textarea_field',
		);

		foreach ( $fields as $field => $sanitize_callback ) {
			$value = isset( $_POST[ $field ] ) ? call_user_func( $sanitize_callback, wp_unslash( $_POST[ $field ] ) ) : '';
			self::update_or_delete_meta( $post_id, $field, $value );
		}

		$practice_ids = isset( $_POST['mmp_practice_area_ids'] )
			? MMP_Law_Core_Content_Types::sanitize_practice_area_ids( wp_unslash( $_POST['mmp_practice_area_ids'] ) )
			: array();

		self::update_or_delete_meta( $post_id, 'mmp_practice_area_ids', $practice_ids );
	}

	/**
	 * Keep the database clean when an optional value is empty.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Metadata key.
	 * @param mixed  $value   Sanitized value.
	 */
	private static function update_or_delete_meta( $post_id, $key, $value ) {
		if ( '' === $value || array() === $value ) {
			delete_post_meta( $post_id, $key );
			return;
		}

		update_post_meta( $post_id, $key, $value );
	}
}
