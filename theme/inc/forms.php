<?php
/**
 * Fluent Forms → Airtable
 *
 * Per the client's privacy requirements:
 * - Each form sends to the client's Airtable base.
 * - Nothing is saved on the website: submissions are sent to Airtable from
 *   `fluentform/before_insert_submission`, after validation and the spam
 *   check, and the request ends there, so Fluent Forms never writes the entry
 *   (or the visitor's IP and browser) to the database.
 * - Notification emails link to the Airtable record instead of including the
 *   submitted answers.
 *
 * Forms are created by `scripts/create-forms.php`, which tags each with an
 * Airtable target in form meta `fsg_airtable_target`.
 *
 * Configuration, in wp-config.php:
 *
 *     // Required. The token needs data.records:write on the base.
 *     define( 'FSG_AIRTABLE_TOKEN', '…' );
 *     define( 'FSG_AIRTABLE_BASE', 'app…' );
 *     define( 'FSG_AIRTABLE_CONTACT_TABLE', 'tbl…' );
 *     define( 'FSG_AIRTABLE_TALENT_TABLE', 'tbl…' );
 *
 *     // Optional, comma-separated. Who hears about new submissions (default
 *     // hello@futuresystemsgroup.com) and about failed deliveries (default:
 *     // the same people).
 *     define( 'FSG_FORM_NOTIFY_TO', '…' );
 *     define( 'FSG_FORM_ALERT_TO', '…' );
 *
 * If the push fails (a missing constant, Airtable down, a field rejected),
 * nothing is kept. A network error, rate limit or Airtable server error is
 * retried once. If that fails too, the visitor sees an error asking them to
 * try again or email instead, and an alert goes out, at most one per 30
 * minutes. Logs and alerts carry only the form, the time and Airtable's error
 * code, never submitted values. Admins also see a warning in wp-admin while a required
 * constant is missing, since a migration that drops wp-config.php constants
 * breaks every submission.
 *
 * @package fsg
 */

/**
 * Returns the required Airtable constants that wp-config.php doesn't define.
 *
 * @return string[] Constant names.
 */
function fsg_airtable_missing_config() {
	$required = array( 'FSG_AIRTABLE_TOKEN', 'FSG_AIRTABLE_BASE', 'FSG_AIRTABLE_CONTACT_TABLE', 'FSG_AIRTABLE_TALENT_TABLE' );
	return array_values(
		array_filter(
			$required,
			function ( $name ) {
				return ! defined( $name ) || ! constant( $name );
			}
		)
	);
}

/**
 * Airtable targets: table, what to call it in emails, and how each Airtable
 * column is filled from the form. Column names must match Airtable exactly.
 *
 * Map values are a Fluent Forms input name, or array( input name, type ) where
 * type is `list` (multiple select), `number`, or `bool` (checkbox).
 *
 * @return array
 */
function fsg_airtable_targets() {
	return array(
		'contact_inquiries' => array(
			'table' => defined( 'FSG_AIRTABLE_CONTACT_TABLE' ) ? FSG_AIRTABLE_CONTACT_TABLE : '',
			'label' => 'contact inquiry',
			'map'   => array(
				'Name'              => 'name',
				'Email'             => 'email',
				'Organization'      => 'organization',
				'Organization type' => 'organization_type',
				'How can we help'   => 'message',
			),
		),
		'talent_intake'     => array(
			'table' => defined( 'FSG_AIRTABLE_TALENT_TABLE' ) ? FSG_AIRTABLE_TALENT_TABLE : '',
			'label' => 'talent network profile',
			'map'   => array(
				'Full name'                 => 'full_name',
				'Email'                     => 'email',
				'LinkedIn URL'              => 'linkedin_url',
				'Portfolio or other link'   => 'portfolio_url',
				'City and state'            => 'city_state',
				'Primary area'              => 'primary_area',
				'Other areas'               => array( 'other_areas', 'list' ),
				'Seniority'                 => 'seniority',
				'Years of experience'       => array( 'years_experience', 'number' ),
				'Availability'              => array( 'availability', 'list' ),
				'Work location'             => array( 'work_location', 'list' ),
				'Earliest start'            => 'earliest_start',
				'How did you hear about us' => 'heard_about',
				'Companies not to contact'  => 'companies_not_to_contact',
				'Consent'                   => array( 'consent', 'bool' ),
			),
		),
	);
}

/**
 * Returns the Airtable target for a Fluent Forms form, if it has one.
 *
 * @param int $form_id Form ID.
 * @return array|null Target settings plus its `key`.
 */
function fsg_airtable_target_for_form( $form_id ) {
	if ( ! class_exists( '\FluentForm\App\Models\FormMeta' ) ) {
		return null;
	}
	$key     = \FluentForm\App\Models\FormMeta::retrieve( 'fsg_airtable_target', $form_id );
	$targets = fsg_airtable_targets();
	return ( is_string( $key ) && isset( $targets[ $key ] ) ) ? array_merge( $targets[ $key ], array( 'key' => $key ) ) : null;
}

/**
 * Builds the Airtable `fields` object from submitted form data.
 *
 * @param array $map       Airtable column => input name or array( input, type ).
 * @param array $form_data Submitted data keyed by input name.
 * @return array
 */
function fsg_airtable_fields( $map, $form_data ) {
	$fields = array();
	foreach ( $map as $column => $source ) {
		list( $input, $type ) = is_array( $source ) ? $source : array( $source, 'text' );
		$value                = isset( $form_data[ $input ] ) ? $form_data[ $input ] : null;
		if ( null === $value || '' === $value || array() === $value ) {
			continue;
		}
		switch ( $type ) {
			case 'list':
				$fields[ $column ] = array_values( array_filter( (array) $value, 'strlen' ) );
				break;
			case 'number':
				$fields[ $column ] = is_numeric( $value ) ? 0 + $value : null;
				break;
			case 'bool':
				$fields[ $column ] = true;
				break;
			default:
				$fields[ $column ] = is_array( $value ) ? implode( ', ', $value ) : (string) $value;
		}
		if ( null === $fields[ $column ] ) {
			unset( $fields[ $column ] );
		}
	}
	$fields['Submitted'] = gmdate( 'Y-m-d\TH:i:s.000\Z' );
	return $fields;
}

/**
 * Creates one Airtable record.
 *
 * @param string $table  Table ID.
 * @param array  $fields Record fields.
 * @return string|WP_Error Record ID.
 */
function fsg_airtable_create_record( $table, $fields ) {
	$missing = fsg_airtable_missing_config();
	if ( $missing ) {
		return new WP_Error( 'fsg_airtable_not_configured', sprintf( 'Not set in wp-config.php: %s', implode( ', ', $missing ) ) );
	}

	$response = wp_remote_post(
		sprintf( 'https://api.airtable.com/v0/%s/%s', FSG_AIRTABLE_BASE, $table ),
		array(
			'timeout' => 10,
			'headers' => array(
				'Authorization' => 'Bearer ' . FSG_AIRTABLE_TOKEN,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode( array( 'fields' => $fields ) ),
		)
	);
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'fsg_airtable_request', 'Request to Airtable failed: ' . $response->get_error_code() );
	}

	$code = wp_remote_retrieve_response_code( $response );
	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $code || empty( $body['id'] ) ) {
		// Airtable's error *message* can quote submitted values, so keep only
		// its error type (e.g. INVALID_VALUE_FOR_COLUMN).
		$type = isset( $body['error']['type'] ) ? $body['error']['type'] : ( isset( $body['error'] ) && is_string( $body['error'] ) ? $body['error'] : 'UNEXPECTED_RESPONSE' );
		return new WP_Error( 'fsg_airtable_http_' . $code, sprintf( 'Airtable returned %d %s', $code, sanitize_key( $type ) ) );
	}

	return $body['id'];
}

/**
 * Notification recipients.
 *
 * @return string[]
 */
function fsg_form_notify_recipients() {
	$to = defined( 'FSG_FORM_NOTIFY_TO' ) && FSG_FORM_NOTIFY_TO ? FSG_FORM_NOTIFY_TO : 'hello@futuresystemsgroup.com';
	return array_filter( array_map( 'trim', explode( ',', $to ) ), 'is_email' );
}

/**
 * Delivery-failure alert recipients.
 *
 * @return string[]
 */
function fsg_form_alert_recipients() {
	if ( ! defined( 'FSG_FORM_ALERT_TO' ) || ! FSG_FORM_ALERT_TO ) {
		return fsg_form_notify_recipients();
	}
	return array_filter( array_map( 'trim', explode( ',', FSG_FORM_ALERT_TO ) ), 'is_email' );
}

/**
 * Whether an Airtable failure is worth one retry: a network error, a rate
 * limit, or an Airtable server error. Missing configuration or a rejected
 * field fails the same way twice.
 *
 * @param WP_Error $error Error from fsg_airtable_create_record().
 * @return bool
 */
function fsg_airtable_error_is_transient( $error ) {
	$code = $error->get_error_code();
	if ( 'fsg_airtable_request' === $code ) {
		return true;
	}
	$status = (int) str_replace( 'fsg_airtable_http_', '', $code );
	return 429 === $status || $status >= 500;
}

/**
 * Creates an Airtable record, retrying once after a transient failure.
 *
 * @param string $table  Table ID.
 * @param array  $fields Record fields.
 * @return string|WP_Error Record ID.
 */
function fsg_airtable_create_record_with_retry( $table, $fields ) {
	$record = fsg_airtable_create_record( $table, $fields );
	if ( is_wp_error( $record ) && fsg_airtable_error_is_transient( $record ) ) {
		sleep( 2 );
		$record = fsg_airtable_create_record( $table, $fields );
	}
	return $record;
}

/**
 * Emails a delivery-failure alert, at most one per 30 minutes so an outage
 * doesn't flood the inbox. Failures in between are counted and reported in
 * the next alert. The alert names the form, the time and Airtable's error
 * code, never the visitor's answers.
 *
 * @param \FluentForm\App\Models\Form $form   Form.
 * @param array                       $target Airtable target.
 * @param WP_Error                    $error  The failure.
 */
function fsg_form_send_failure_alert( $form, $target, $error ) {
	$recipients = fsg_form_alert_recipients();
	if ( ! $recipients ) {
		return;
	}
	if ( get_transient( 'fsg_form_alert_sent' ) ) {
		update_option( 'fsg_form_alert_suppressed', (int) get_option( 'fsg_form_alert_suppressed', 0 ) + 1, false );
		return;
	}
	set_transient( 'fsg_form_alert_sent', 1, 30 * MINUTE_IN_SECONDS );
	$suppressed = (int) get_option( 'fsg_form_alert_suppressed', 0 );
	delete_option( 'fsg_form_alert_suppressed' );

	$body = sprintf(
		"A visitor's %1\$s couldn't be delivered to Airtable, so it was lost.\n\nForm: %2\$s (#%3\$d)\nTime: %4\$s\nError: %5\$s\n\nNothing was kept on the website. The visitor was asked to try again or email hello@futuresystemsgroup.com.\n",
		$target['label'],
		$form->title,
		$form->id,
		wp_date( 'M j, Y g:i a T' ),
		$error->get_error_message()
	);
	if ( $suppressed ) {
		$body .= sprintf( "\n%d more failed submission(s) since the last alert weren't emailed separately.\n", $suppressed );
	}
	if ( 'fsg_airtable_not_configured' === $error->get_error_code() ) {
		$body .= "\nFix: add the missing constants to wp-config.php. Every submission fails until they're restored.\n";
	}
	$body .= "\nAlerts are sent at most once every 30 minutes.\n";

	wp_mail( $recipients, sprintf( '[FSG website] Form delivery failed: %s', $target['label'] ), $body );
}

/**
 * Warns admins in wp-admin while any required Airtable constant is missing.
 */
function fsg_form_config_notice() {
	$missing = fsg_airtable_missing_config();
	if ( ! $missing || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s</p></div>',
		esc_html__( 'Website forms are not working.', 'fsg' ),
		esc_html(
			sprintf(
				/* translators: %s: comma-separated list of PHP constant names. */
				__( 'Every contact and talent submission fails until these are added to wp-config.php: %s', 'fsg' ),
				implode( ', ', $missing )
			)
		)
	);
}
add_action( 'admin_notices', 'fsg_form_config_notice' );

/**
 * Returns a form's same-page confirmation message.
 *
 * @param int $form_id Form ID.
 * @return string
 */
function fsg_form_confirmation_message( $form_id ) {
	$settings = \FluentForm\App\Models\FormMeta::retrieve( 'formSettings', $form_id );
	$message  = isset( $settings['confirmation']['messageToShow'] ) ? $settings['confirmation']['messageToShow'] : '';
	return $message ? $message : __( 'Thanks. Your message has been sent.', 'fsg' );
}

/**
 * Removes the talent form's primary area from its "Other areas" answers, so
 * the same area can't be sent as both. The front end disables that checkbox
 * (javascript/script.js); this covers submissions made without scripts.
 *
 * @param array $form_data Submitted values.
 * @return array
 */
function fsg_form_drop_primary_from_other_areas( $form_data ) {
	if ( empty( $form_data['primary_area'] ) || empty( $form_data['other_areas'] ) || ! is_array( $form_data['other_areas'] ) ) {
		return $form_data;
	}
	$form_data['other_areas'] = array_values(
		array_diff( $form_data['other_areas'], array( $form_data['primary_area'] ) )
	);
	return $form_data;
}

/**
 * Sends a submission to Airtable instead of saving it, then ends the request.
 *
 * Runs on `fluentform/before_insert_submission`, which fires after validation
 * and the honeypot check and immediately before Fluent Forms writes the entry.
 * Both outcomes respond to the browser and exit, so the write never happens.
 *
 * @param array                       $insert_data Entry Fluent Forms is about to save; `response` holds the sanitized answers.
 * @param array                       $raw_data    Raw request data (unused: only sanitized values are sent).
 * @param \FluentForm\App\Models\Form $form        Form.
 */
function fsg_send_submission_to_airtable( $insert_data, $raw_data, $form ) {
	$target = fsg_airtable_target_for_form( $form->id );
	if ( ! $target ) {
		return;
	}

	$form_data  = json_decode( isset( $insert_data['response'] ) ? $insert_data['response'] : '', true );
	$form_data  = fsg_form_drop_primary_from_other_areas( is_array( $form_data ) ? $form_data : array() );
	$record     = fsg_airtable_create_record_with_retry( $target['table'], fsg_airtable_fields( $target['map'], $form_data ) );
	$recipients = fsg_form_notify_recipients();

	if ( is_wp_error( $record ) ) {
		error_log( sprintf( '[fsg] Airtable push failed for form %d: %s', $form->id, $record->get_error_message() ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		fsg_form_send_failure_alert( $form, $target, $record );
		wp_send_json(
			array(
				'errors'    => __( 'Sorry, we couldn’t send that just now. Please try again in a few minutes, or email us at hello@futuresystemsgroup.com.', 'fsg' ),
				// Lets the front end report a delivery failure (not a validation error) to analytics.
				'fsg_error' => 'delivery',
			),
			422
		);
	}

	if ( $recipients ) {
		wp_mail(
			$recipients,
			sprintf( 'New %s', $target['label'] ),
			sprintf(
				"A new %s came in through the website.\n\nView it in Airtable:\n%s\n",
				$target['label'],
				sprintf( 'https://airtable.com/%s/%s/%s', FSG_AIRTABLE_BASE, $target['table'], $record )
			)
		);
	}

	// Same response shape Fluent Forms sends after saving an entry, minus the entry.
	wp_send_json_success(
		array(
			'insert_id' => null,
			'result'    => array(
				'message' => fsg_form_confirmation_message( $form->id ),
				'action'  => 'hide_form',
			),
			'error'     => '',
		)
	);
}
add_action( 'fluentform/before_insert_submission', 'fsg_send_submission_to_airtable', 20, 3 );

/**
 * Swaps the {fsg_privacy_url} placeholder in form HTML for the Privacy Policy
 * page URL (Settings → Privacy).
 *
 * @param string $html Field HTML.
 * @return string
 */
function fsg_form_privacy_url( $html ) {
	if ( false === strpos( $html, '{fsg_privacy_url}' ) ) {
		return $html;
	}
	$url = get_privacy_policy_url();
	return str_replace( '{fsg_privacy_url}', esc_url( $url ? $url : '#' ), $html );
}
add_filter( 'fluentform/rendering_field_html_custom_html', 'fsg_form_privacy_url' );

/*
 * Fluent Forms' default visual theme fights the comp's form styling; keep only
 * its structural stylesheet and style fields in tailwind/custom/components.
 */
add_filter( 'fluentform/load_default_public', '__return_false' );

/**
 * Loads Fluent Forms' structural styles in the block editor canvas so form
 * previews in blocks match the front end.
 */
function fsg_enqueue_form_editor_styles() {
	if ( is_admin() && defined( 'FLUENTFORM_VERSION' ) ) {
		wp_enqueue_style( 'fsg-fluent-forms-editor', plugins_url( 'fluentform/assets/css/fluent-forms-public.css' ), array(), FLUENTFORM_VERSION );
	}
}
add_action( 'enqueue_block_assets', 'fsg_enqueue_form_editor_styles' );

/**
 * Lists Fluent Forms forms in the Form block's "Form" picker.
 *
 * @param array $field ACF field.
 * @return array
 */
function fsg_form_picker_choices( $field ) {
	$field['choices'] = array();
	if ( class_exists( '\FluentForm\App\Models\Form' ) ) {
		foreach ( \FluentForm\App\Models\Form::orderBy( 'id', 'ASC' )->get( array( 'id', 'title' ) ) as $form ) {
			$field['choices'][ (string) $form->id ] = sprintf( '%s (#%d)', $form->title, $form->id );
		}
	}
	return $field;
}
add_filter( 'acf/load_field/key=field_fsg_contact_form_form', 'fsg_form_picker_choices' );

/**
 * Returns the form ID for a Form block: the picked form, or the Contact form.
 *
 * @param mixed $picked Picked form ID.
 * @return int
 */
function fsg_form_block_form_id( $picked ) {
	if ( $picked ) {
		return (int) $picked;
	}
	if ( ! class_exists( '\FluentForm\App\Models\FormMeta' ) ) {
		return 0;
	}
	$meta = \FluentForm\App\Models\FormMeta::where( 'meta_key', 'fsg_airtable_target' )->where( 'value', 'contact_inquiries' )->orderBy( 'form_id', 'ASC' )->first();
	return $meta ? (int) $meta->form_id : 0;
}

/**
 * Turns on Fluent Forms' honeypot spam check for the FSG forms, whatever the
 * global setting, so it ships with the theme.
 *
 * @param bool     $enabled Global honeypot status.
 * @param int|bool $form_id Form ID.
 * @return bool
 */
function fsg_form_honeypot( $enabled, $form_id ) {
	return $enabled || ( $form_id && fsg_airtable_target_for_form( $form_id ) );
}
add_filter( 'fluentform/honeypot_status', 'fsg_form_honeypot', 10, 2 );

/**
 * The form name analytics events use: `contact`, `talent_intake`, or
 * `form-{id}` for forms without an Airtable target.
 *
 * @param int $form_id Form ID.
 * @return string
 */
function fsg_form_analytics_name( $form_id ) {
	$target = fsg_airtable_target_for_form( $form_id );
	$names  = array(
		'contact_inquiries' => 'contact',
		'talent_intake'     => 'talent_intake',
	);
	return ( $target && isset( $names[ $target['key'] ] ) ) ? $names[ $target['key'] ] : 'form-' . (int) $form_id;
}

/**
 * Gives checkbox groups a group label (WCAG 1.3.1, 4.1.2).
 *
 * Fluent Forms prints the question ("Availability") as a <label> tied to no
 * input, so each checkbox is announced only by its option ("Part time").
 * This turns the question into the accessible name of a role="group" around
 * the options, and drops each box's aria-required, which told screen readers
 * that every box must be checked. Errors land inside the group, and the
 * front-end script ties them to it (javascript/script.js).
 *
 * @param string $html Field HTML.
 * @param mixed  $data Field data (in practice, the HTML again).
 * @param object $form Form.
 * @return string
 */
function fsg_form_checkbox_group( $html, $data, $form ) {
	static $count = 0;
	++$count;
	// Fluent Forms passes $data through a deprecated filter that returns the
	// HTML, so read the field name from the markup.
	$name = preg_match( '/data-name="([a-z0-9_-]+)"/i', $html, $m ) ? $m[1] : 'group';
	$id   = sprintf( 'fsg_group_%d_%s_%d', isset( $form->id ) ? (int) $form->id : 0, $name, $count );

	// The question: <label  >Availability</label> → <span id=…>.
	$html = preg_replace(
		'#<label\s*>(.*?)</label>#s',
		'<span id="' . esc_attr( $id ) . '" class="fsg-form__group-label">$1</span>',
		$html,
		1,
		$labelled
	);
	if ( ! $labelled ) {
		return $html;
	}

	// The options' wrapper becomes the group.
	$html = preg_replace(
		"#<div class='ff-el-input--content'>#",
		"<div class='ff-el-input--content' role='group' aria-labelledby='" . esc_attr( $id ) . "'>",
		$html,
		1
	);

	// Each option is already labelled by its <label for>; the duplicate
	// aria-label and the per-box aria-required go.
	return preg_replace( array( "# aria-label='[^']*'#", '# aria-required=(true|false)#' ), '', $html );
}
add_filter( 'fluentform/rendering_field_html_input_checkbox', 'fsg_form_checkbox_group', 10, 3 );

/**
 * Cleans up the consent checkbox markup.
 *
 * Fluent Forms puts an aria-label on the <label> itself, which ARIA doesn't
 * allow on that element, and wraps the text in a <div>, which a <label> can't
 * contain. The label's own text already names the checkbox, so the aria-label
 * goes and the <div> becomes a <span>.
 *
 * @param string $html Field HTML.
 * @return string
 */
function fsg_form_consent_markup( $html ) {
	$html = preg_replace( "#(<label) aria-label='[^']*'#", '$1', $html, 1 );
	return preg_replace( "#<div class='ff_t_c'>(.*?)</div>(\s*</label>)#s", "<span class='ff_t_c'>$1</span>$2", $html, 1 );
}
add_filter( 'fluentform/rendering_field_html_terms_and_condition', 'fsg_form_consent_markup' );
