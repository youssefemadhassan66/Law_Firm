<?php
/**
 * Enquiry form: definition, submission handling and rendering.
 *
 * Kept in its own file because this is the only behavioural code in the
 * theme. Everything else here is presentation. If a form plugin is licensed
 * later, or this moves into mmp-law-core where behaviour arguably belongs,
 * deleting this file and its require in functions.php removes the feature
 * cleanly.
 *
 * Design notes:
 *
 * - Submissions are emailed and never written to the database. A law firm's
 *   enquiry text is sensitive by definition; storing it in wp_posts would
 *   make every future admin user a reader of it, and would make the site a
 *   target worth breaching. Email leaves the retention decision with the
 *   firm's own mail system.
 * - Spam is handled without a third-party service (no reCAPTCHA, no external
 *   request): a nonce, a honeypot, a signed submit-time check and a per-IP
 *   rate limit. The IP is hashed before it is used as a cache key, so no raw
 *   address is stored anywhere.
 * - Validation errors round-trip through a short-lived transient keyed by a
 *   random token in the URL. The submitted values themselves never appear in
 *   the query string.
 *
 * PHP baseline: 8.1.
 *
 * @package MMP_Law_Child
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nonce action and the admin-post action name.
 */
const MMP_CHILD_CONTACT_ACTION = 'mmp_contact';

/**
 * Where enquiries are delivered.
 *
 * Prefers the public enquiries address from the mmp-law-core firm settings.
 * Falls back to the site administrator so a half-configured site still
 * delivers mail rather than silently discarding an enquiry.
 */
function mmp_child_contact_recipient(): string {
	$email = mmp_child_firm_detail( 'email' );

	if ( '' !== $email && is_email( $email ) ) {
		return $email;
	}

	$admin = (string) get_option( 'admin_email', '' );

	return is_email( $admin ) ? $admin : '';
}

/**
 * Subject options for the enquiry select.
 *
 * Reuses the practice areas so the select cannot drift away from what the
 * site says the firm does. The leading empty option keeps the field optional
 * without needing a "please select" sentinel value.
 *
 * @return array<int, string>
 */
function mmp_child_contact_subjects(): array {
	$subjects = array();

	foreach ( mmp_child_practice_items( 12 ) as $item ) {
		if ( ! empty( $item['title'] ) ) {
			$subjects[] = (string) $item['title'];
		}
	}

	$subjects[] = __( 'Another matter', 'mmp-law-child' );

	return $subjects;
}

/**
 * Transient key for one round trip of form state.
 *
 * @param string $token Opaque token from the redirect URL.
 */
function mmp_child_contact_state_key( string $token ): string {
	return 'mmp_contact_state_' . $token;
}

/**
 * Read and consume the state left behind by a rejected submission.
 *
 * Read-once: the transient is deleted as soon as it is used, so a reload
 * shows a clean form rather than re-displaying the previous errors, and the
 * submitted values do not sit in the options table any longer than one page
 * view.
 *
 * @return array{status: string, errors: array<string, string>, values: array<string, string>}
 */
function mmp_child_contact_state(): array {
	$empty = array(
		'status' => '',
		'errors' => array(),
		'values' => array(),
	);

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display state, no action taken.
	$status = isset( $_GET['mmp-contact'] ) ? sanitize_key( wp_unslash( $_GET['mmp-contact'] ) ) : '';

	if ( 'sent' !== $status && 'error' !== $status ) {
		return $empty;
	}

	$empty['status'] = $status;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Opaque lookup token, not a privileged action.
	$raw_token = isset( $_GET['mmp-ref'] ) ? (string) wp_unslash( $_GET['mmp-ref'] ) : '';
	$token     = (string) preg_replace( '/[^A-Za-z0-9]/', '', $raw_token );

	if ( '' === $token ) {
		return $empty;
	}

	$state = get_transient( mmp_child_contact_state_key( $token ) );
	delete_transient( mmp_child_contact_state_key( $token ) );

	if ( ! is_array( $state ) ) {
		return $empty;
	}

	return array(
		'status' => $status,
		'errors' => isset( $state['errors'] ) && is_array( $state['errors'] ) ? $state['errors'] : array(),
		'values' => isset( $state['values'] ) && is_array( $state['values'] ) ? $state['values'] : array(),
	);
}

/**
 * Per-sender rate limit.
 *
 * The client IP is hashed with wp_hash() before it becomes a cache key, so
 * the site never stores a raw address. Five submissions per hour is far
 * above what a genuine enquirer needs and far below what a script wants.
 *
 * Returns true when the sender is over the limit.
 */
function mmp_child_contact_rate_limited(): bool {
	$ip = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: '';

	if ( '' === $ip ) {
		return false;
	}

	$key   = 'mmp_contact_rate_' . substr( wp_hash( $ip ), 0, 24 );
	$count = (int) get_transient( $key );

	if ( $count >= 5 ) {
		return true;
	}

	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	return false;
}

/**
 * Redirect back to the form, carrying a status and an optional state token.
 *
 * The submitted values are never placed in the query string; only an opaque
 * token that points at a five-minute transient.
 *
 * @param string                                                   $redirect Target URL.
 * @param string                                                   $status   'sent' or 'error'.
 * @param array{errors: array<string, string>, values: array<string, string>}|null $state Round-trip state.
 */
function mmp_child_contact_redirect( string $redirect, string $status, ?array $state = null ): void {
	$args = array( 'mmp-contact' => $status );

	if ( null !== $state ) {
		$token = wp_generate_password( 20, false, false );

		set_transient( mmp_child_contact_state_key( $token ), $state, 5 * MINUTE_IN_SECONDS );

		$args['mmp-ref'] = $token;
	}

	$url = add_query_arg( $args, $redirect ) . '#mmp-enquiry';

	wp_safe_redirect( $url, 303 );
	exit;
}

/**
 * Handle an enquiry submission.
 *
 * Registered for logged-out and logged-in visitors alike. Every exit path is
 * a redirect, so a reload never resubmits.
 */
function mmp_child_contact_handle(): void {
	/*
	 * Where to send the visitor back to. The form states this explicitly in a
	 * hidden field rather than relying on wp_get_referer(): the referer does
	 * not survive the hop to admin-post.php reliably, and a browser or
	 * extension that suppresses Referer would drop the visitor on the home
	 * page after a successful enquiry.
	 *
	 * wp_validate_redirect() confines the value to this site, so a tampered
	 * field can at worst point at another page of the same site.
	 */
	$posted = isset( $_POST['mmp_redirect'] )
		? esc_url_raw( wp_unslash( $_POST['mmp_redirect'] ) )
		: '';

	$redirect = wp_validate_redirect( $posted, home_url( '/' ) );
	$redirect = remove_query_arg( array( 'mmp-contact', 'mmp-ref' ), $redirect );

	$nonce = isset( $_POST['mmp_contact_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['mmp_contact_nonce'] ) )
		: '';

	if ( ! wp_verify_nonce( $nonce, MMP_CHILD_CONTACT_ACTION ) ) {
		mmp_child_contact_redirect(
			$redirect,
			'error',
			array(
				'errors' => array( 'form' => __( 'Your session expired before the message was sent. Please try again.', 'mmp-law-child' ) ),
				'values' => array(),
			)
		);
	}

	/*
	 * Honeypot. A field no sighted or assistive-technology user is offered;
	 * anything that fills it is automated. Answered with the success path
	 * rather than an error, so a bot learns nothing from the response.
	 */
	$trap = isset( $_POST['mmp_website'] ) ? (string) wp_unslash( $_POST['mmp_website'] ) : '';

	if ( '' !== trim( $trap ) ) {
		mmp_child_contact_redirect( $redirect, 'sent' );
	}

	/*
	 * Submit-time check. The timestamp is signed with wp_hash() so it cannot
	 * be back-dated by editing the markup. A human takes longer than three
	 * seconds to write an enquiry; a script does not.
	 */
	$stamp     = isset( $_POST['mmp_ts'] ) ? (int) wp_unslash( $_POST['mmp_ts'] ) : 0;
	$signature = isset( $_POST['mmp_ts_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['mmp_ts_sig'] ) ) : '';
	$expected  = wp_hash( $stamp . '|' . MMP_CHILD_CONTACT_ACTION );

	if ( ! hash_equals( $expected, $signature ) || ( time() - $stamp ) < 3 ) {
		mmp_child_contact_redirect( $redirect, 'sent' );
	}

	if ( mmp_child_contact_rate_limited() ) {
		mmp_child_contact_redirect(
			$redirect,
			'error',
			array(
				'errors' => array( 'form' => __( 'Several messages have already been sent from this connection. Please telephone the office instead.', 'mmp-law-child' ) ),
				'values' => array(),
			)
		);
	}

	$values = array(
		'name'         => isset( $_POST['mmp_name'] ) ? sanitize_text_field( wp_unslash( $_POST['mmp_name'] ) ) : '',
		'email'        => isset( $_POST['mmp_email'] ) ? sanitize_email( wp_unslash( $_POST['mmp_email'] ) ) : '',
		'phone'        => isset( $_POST['mmp_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['mmp_phone'] ) ) : '',
		'organisation' => isset( $_POST['mmp_organisation'] ) ? sanitize_text_field( wp_unslash( $_POST['mmp_organisation'] ) ) : '',
		'subject'      => isset( $_POST['mmp_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['mmp_subject'] ) ) : '',
		'message'      => isset( $_POST['mmp_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mmp_message'] ) ) : '',
	);

	$consent = isset( $_POST['mmp_consent'] );
	$errors  = array();

	if ( '' === $values['name'] ) {
		$errors['name'] = __( 'Please tell us who you are.', 'mmp-law-child' );
	}

	if ( '' === $values['email'] || ! is_email( $values['email'] ) ) {
		$errors['email'] = __( 'Please give an email address we can reply to.', 'mmp-law-child' );
	}

	if ( '' === $values['message'] ) {
		$errors['message'] = __( 'Please describe the matter, in outline.', 'mmp-law-child' );
	}

	/*
	 * The select is optional, but a value outside the offered list means the
	 * markup was edited. Discard it rather than passing it into the email.
	 */
	if ( '' !== $values['subject'] && ! in_array( $values['subject'], mmp_child_contact_subjects(), true ) ) {
		$values['subject'] = '';
	}

	if ( ! $consent ) {
		$errors['consent'] = __( 'Please confirm you are happy for us to reply to this enquiry.', 'mmp-law-child' );
	}

	if ( array() !== $errors ) {
		mmp_child_contact_redirect(
			$redirect,
			'error',
			array(
				'errors' => $errors,
				'values' => $values,
			)
		);
	}

	if ( ! mmp_child_contact_send( $values ) ) {
		mmp_child_contact_redirect(
			$redirect,
			'error',
			array(
				'errors' => array( 'form' => __( 'The message could not be sent. Please telephone the office, or write to us directly by email.', 'mmp-law-child' ) ),
				'values' => $values,
			)
		);
	}

	mmp_child_contact_redirect( $redirect, 'sent' );
}
add_action( 'admin_post_nopriv_' . MMP_CHILD_CONTACT_ACTION, 'mmp_child_contact_handle' );
add_action( 'admin_post_' . MMP_CHILD_CONTACT_ACTION, 'mmp_child_contact_handle' );

/**
 * Send one validated enquiry.
 *
 * The From address is on the site's own domain. Sending as the enquirer
 * would fail SPF and DMARC at the recipient and land the mail in spam, so
 * the enquirer goes in Reply-To instead, where a reply reaches them anyway.
 *
 * Header values are stripped of line breaks: a newline inside a name is the
 * classic email header injection, and sanitize_text_field() does not remove
 * one.
 *
 * @param array<string, string> $values Validated field values.
 */
function mmp_child_contact_send( array $values ): bool {
	$recipient = mmp_child_contact_recipient();

	if ( '' === $recipient ) {
		return false;
	}

	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$host = (string) preg_replace( '/^www\./i', '', $host );
	$from = 'no-reply@' . $host;

	$reply_name  = trim( (string) preg_replace( '/[\r\n]+/', ' ', $values['name'] ) );
	$reply_email = $values['email'];

	$lines = array(
		/* translators: %s: sender name. */
		sprintf( __( 'Name: %s', 'mmp-law-child' ), $values['name'] ),
		/* translators: %s: sender email address. */
		sprintf( __( 'Email: %s', 'mmp-law-child' ), $values['email'] ),
	);

	if ( '' !== $values['phone'] ) {
		/* translators: %s: sender telephone number. */
		$lines[] = sprintf( __( 'Telephone: %s', 'mmp-law-child' ), $values['phone'] );
	}

	if ( '' !== $values['organisation'] ) {
		/* translators: %s: sender organisation. */
		$lines[] = sprintf( __( 'Organisation: %s', 'mmp-law-child' ), $values['organisation'] );
	}

	if ( '' !== $values['subject'] ) {
		/* translators: %s: selected practice area. */
		$lines[] = sprintf( __( 'Area: %s', 'mmp-law-child' ), $values['subject'] );
	}

	$lines[] = '';
	$lines[] = $values['message'];
	$lines[] = '';
	/* translators: %s: site URL. */
	$lines[] = sprintf( __( 'Sent from the enquiry form at %s', 'mmp-law-child' ), home_url( '/' ) );

	/* translators: %s: sender name. */
	$subject = sprintf( __( 'Website enquiry - %s', 'mmp-law-child' ), $reply_name );

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'From: %s <%s>', wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ), $from ),
		sprintf( 'Reply-To: %s <%s>', $reply_name, $reply_email ),
	);

	return wp_mail( $recipient, $subject, implode( "\n", $lines ), $headers );
}

/**
 * Render one field error message.
 *
 * The id matches the aria-describedby each control sets when it is invalid,
 * so a screen reader announces the reason with the field rather than leaving
 * the user to find it.
 *
 * @param array<string, string> $errors Error messages keyed by field.
 * @param string                $field  Field key.
 */
function mmp_child_contact_error( array $errors, string $field ): void {
	if ( empty( $errors[ $field ] ) ) {
		return;
	}
	?>
	<span class="mmp-field__error" id="<?php echo esc_attr( 'mmp-' . $field . '-error' ); ?>">
		<?php echo esc_html( $errors[ $field ] ); ?>
	</span>
	<?php
}

/**
 * Render the enquiry form.
 *
 * Posts to admin-post.php rather than to the page itself, so no template has
 * to run submission logic and every outcome is a redirect - a reload never
 * resubmits. The nonce is the one thing here that must not be cached; if a
 * page cache is introduced later, this page needs excluding from it.
 */
function mmp_child_render_contact_form(): void {
	$state  = mmp_child_contact_state();
	$errors = $state['errors'];
	$values = $state['values'];
	$stamp  = time();

	/*
	 * The page to come back to. get_permalink() is correct inside the loop;
	 * the fallback covers the form being rendered outside one.
	 */
	$permalink = get_permalink();
	$return    = is_string( $permalink ) && '' !== $permalink ? $permalink : home_url( '/' );

	if ( 'sent' === $state['status'] ) :
		?>
		<p class="mmp-notice mmp-notice--sent" role="status">
			<?php esc_html_e( 'Thank you. Your message has reached the firm, and a lawyer will read it.', 'mmp-law-child' ); ?>
		</p>
		<?php
	endif;

	if ( ! empty( $errors['form'] ) ) :
		?>
		<p class="mmp-notice mmp-notice--error" role="alert">
			<?php echo esc_html( (string) $errors['form'] ); ?>
		</p>
		<?php
	endif;
	?>

	<form class="mmp-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>

		<input type="hidden" name="action" value="<?php echo esc_attr( MMP_CHILD_CONTACT_ACTION ); ?>" />
		<?php wp_nonce_field( MMP_CHILD_CONTACT_ACTION, 'mmp_contact_nonce' ); ?>
		<input type="hidden" name="mmp_ts" value="<?php echo esc_attr( (string) $stamp ); ?>" />
		<input type="hidden" name="mmp_ts_sig" value="<?php echo esc_attr( wp_hash( $stamp . '|' . MMP_CHILD_CONTACT_ACTION ) ); ?>" />
		<input type="hidden" name="mmp_redirect" value="<?php echo esc_url( $return ); ?>" />

		<?php
		/*
		 * Honeypot. Positioned off-screen rather than display:none, because
		 * some bots skip hidden fields, and removed from both the tab order
		 * and the accessibility tree so no real visitor reaches it.
		 */
		?>
		<div class="mmp-form__trap" aria-hidden="true">
			<label for="mmp-website"><?php esc_html_e( 'Leave this field empty', 'mmp-law-child' ); ?></label>
			<input type="text" id="mmp-website" name="mmp_website" value="" tabindex="-1" autocomplete="off" />
		</div>

		<div class="mmp-form__grid">

			<p class="mmp-field">
				<label class="mmp-field__label" for="mmp-name">
					<?php esc_html_e( 'Your name', 'mmp-law-child' ); ?>
					<span class="mmp-field__required" aria-hidden="true">*</span>
				</label>

				<input
					class="mmp-field__control" type="text" id="mmp-name" name="mmp_name"
					autocomplete="name" required
					value="<?php echo esc_attr( (string) ( $values['name'] ?? '' ) ); ?>"
					<?php echo empty( $errors['name'] ) ? '' : 'aria-invalid="true" aria-describedby="mmp-name-error"'; ?>
				/>

				<?php mmp_child_contact_error( $errors, 'name' ); ?>
			</p>

			<p class="mmp-field">
				<label class="mmp-field__label" for="mmp-email">
					<?php esc_html_e( 'Email', 'mmp-law-child' ); ?>
					<span class="mmp-field__required" aria-hidden="true">*</span>
				</label>

				<input
					class="mmp-field__control" type="email" id="mmp-email" name="mmp_email"
					autocomplete="email" required
					value="<?php echo esc_attr( (string) ( $values['email'] ?? '' ) ); ?>"
					<?php echo empty( $errors['email'] ) ? '' : 'aria-invalid="true" aria-describedby="mmp-email-error"'; ?>
				/>

				<?php mmp_child_contact_error( $errors, 'email' ); ?>
			</p>

			<p class="mmp-field">
				<label class="mmp-field__label" for="mmp-phone">
					<?php esc_html_e( 'Telephone', 'mmp-law-child' ); ?>
				</label>

				<input
					class="mmp-field__control" type="tel" id="mmp-phone" name="mmp_phone"
					autocomplete="tel"
					value="<?php echo esc_attr( (string) ( $values['phone'] ?? '' ) ); ?>"
				/>
			</p>

			<p class="mmp-field">
				<label class="mmp-field__label" for="mmp-organisation">
					<?php esc_html_e( 'Company or organisation', 'mmp-law-child' ); ?>
				</label>

				<input
					class="mmp-field__control" type="text" id="mmp-organisation" name="mmp_organisation"
					autocomplete="organization"
					value="<?php echo esc_attr( (string) ( $values['organisation'] ?? '' ) ); ?>"
				/>
			</p>

			<p class="mmp-field mmp-field--wide">
				<label class="mmp-field__label" for="mmp-subject">
					<?php esc_html_e( 'What does this concern?', 'mmp-law-child' ); ?>
				</label>

				<select class="mmp-field__control mmp-field__control--select" id="mmp-subject" name="mmp_subject">
					<option value=""><?php esc_html_e( 'Not sure yet', 'mmp-law-child' ); ?></option>

					<?php foreach ( mmp_child_contact_subjects() as $mmp_subject ) : ?>
						<option
							value="<?php echo esc_attr( $mmp_subject ); ?>"
							<?php selected( (string) ( $values['subject'] ?? '' ), $mmp_subject ); ?>
						>
							<?php echo esc_html( $mmp_subject ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>

			<p class="mmp-field mmp-field--wide">
				<label class="mmp-field__label" for="mmp-message">
					<?php esc_html_e( 'In outline, what has happened?', 'mmp-law-child' ); ?>
					<span class="mmp-field__required" aria-hidden="true">*</span>
				</label>

				<textarea
					class="mmp-field__control mmp-field__control--text" id="mmp-message" name="mmp_message"
					rows="7" required
					<?php echo empty( $errors['message'] ) ? '' : 'aria-invalid="true" aria-describedby="mmp-message-error"'; ?>
				><?php echo esc_textarea( (string) ( $values['message'] ?? '' ) ); ?></textarea>

				<?php mmp_child_contact_error( $errors, 'message' ); ?>
			</p>

		</div>

		<p class="mmp-field mmp-field--check">
			<input
				class="mmp-field__check" type="checkbox" id="mmp-consent" name="mmp_consent" value="1" required
				<?php echo empty( $errors['consent'] ) ? '' : 'aria-invalid="true" aria-describedby="mmp-consent-error"'; ?>
			/>

			<label class="mmp-field__consent" for="mmp-consent">
				<?php esc_html_e( 'I agree that the firm may hold these details in order to respond to this enquiry.', 'mmp-law-child' ); ?>
			</label>

			<?php mmp_child_contact_error( $errors, 'consent' ); ?>
		</p>

		<p class="mmp-form__actions">
			<button class="mmp-button" type="submit">
				<?php esc_html_e( 'Send enquiry', 'mmp-law-child' ); ?>
			</button>
		</p>

	</form>
	<?php
}
