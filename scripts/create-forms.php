<?php
/**
 * Creates (or updates) the FSG Fluent Forms: Contact and Talent Intake.
 *
 * Usage (from the WordPress root):
 *
 *     wp eval-file wp-content/themes/fsg-theme/scripts/create-forms.php
 *
 * Fields follow the client's privacy requirements:
 * field names match the Airtable columns, no file uploads, internal columns
 * (Status, Review status, Internal notes) stay off the forms. Each form is
 * tagged with the Airtable table it feeds (form meta `fsg_airtable_target`);
 * theme/inc/forms.php does the push. Safe to re-run: a form already tagged
 * with a target is updated in place, keeping its ID and shortcode.
 *
 * @package fsg
 */

use FluentForm\App\Models\Form;
use FluentForm\App\Models\FormMeta;

if ( ! defined( 'WP_CLI' ) || ! class_exists( Form::class ) ) {
	echo "Run with `wp eval-file` on a site with Fluent Forms active.\n";
	return;
}

$fsg_defaults = require WP_PLUGIN_DIR . '/fluentform/app/Services/FormBuilder/DefaultElements.php';

/**
 * Returns a Fluent Forms element built from the plugin's defaults.
 *
 * @param array  $defaults Default elements.
 * @param string $type     Element type, e.g. input_text.
 * @param array  $args {
 *     @type string $name         Input name (used by the Airtable map).
 *     @type string $label        Visible label.
 *     @type bool   $required     Required field.
 *     @type array  $options      value => label for select/checkbox fields.
 *     @type string $autocomplete Autocomplete token; 'none' renders no attribute
 *                                (Fluent Forms otherwise adds `url` to URL fields).
 *     @type array  $errors       Validation rule => message, e.g. array( 'required' => '…' ).
 *     @type string $placeholder  Placeholder (selects: the empty option).
 *     @type string $help         Help text under the field.
 *     @type string $html         Custom HTML content.
 *     @type string $tnc          Terms checkbox text.
 *     @type int    $rows         Textarea rows.
 * }
 * @return array
 */
function fsg_form_element( $defaults, $type, $args ) {
	$element = null;
	foreach ( $defaults as $group ) {
		if ( isset( $group[ $type ] ) ) {
			$element = $group[ $type ];
			break;
		}
	}
	if ( ! $element ) {
		WP_CLI::error( "Unknown Fluent Forms element {$type}." );
	}

	unset( $element['index'] );
	$element['uniqElKey'] = 'el_fsg_' . ( isset( $args['name'] ) ? $args['name'] : $type . wp_rand() );

	if ( isset( $args['name'] ) ) {
		$element['attributes']['name'] = $args['name'];
	}
	if ( isset( $element['attributes']['placeholder'] ) ) {
		$element['attributes']['placeholder'] = isset( $args['placeholder'] ) ? $args['placeholder'] : '';
	}
	if ( isset( $args['autocomplete'] ) ) {
		$element['attributes']['autocomplete'] = $args['autocomplete'];
	}
	if ( isset( $args['rows'] ) ) {
		$element['attributes']['rows'] = $args['rows'];
	}
	if ( isset( $args['label'] ) ) {
		$element['settings']['label']             = $args['label'];
		$element['settings']['admin_field_label'] = $args['admin_label'] ?? $args['label'];
	}
	if ( isset( $args['help'] ) ) {
		$element['settings']['help_message'] = $args['help'];
	}
	if ( isset( $args['html'] ) ) {
		$element['settings']['html_codes'] = $args['html'];
	}
	if ( isset( $args['tnc'] ) ) {
		$element['settings']['tnc_html'] = $args['tnc'];
	}
	if ( isset( $element['settings']['validation_rules']['required'] ) ) {
		$element['settings']['validation_rules']['required']['value'] = ! empty( $args['required'] );
	}
	// Field-specific error messages instead of the generic "This field is
	// required", so a screen reader user hears what to fix (WCAG 3.3.1, 3.3.3).
	foreach ( isset( $args['errors'] ) ? $args['errors'] : array() as $rule => $message ) {
		if ( isset( $element['settings']['validation_rules'][ $rule ] ) ) {
			$element['settings']['validation_rules'][ $rule ]['message'] = $message;
			$element['settings']['validation_rules'][ $rule ]['global']  = false;
		}
	}
	if ( isset( $args['options'] ) ) {
		$element['settings']['advanced_options'] = array();
		foreach ( $args['options'] as $value => $label ) {
			$element['settings']['advanced_options'][] = array(
				'label'      => $label,
				'value'      => $value,
				'calc_value' => '',
				'image'      => '',
			);
		}
		if ( isset( $element['options'] ) ) {
			$element['options'] = $args['options'];
		}
		if ( isset( $element['settings']['placeholder'] ) ) {
			$element['settings']['placeholder'] = isset( $args['placeholder'] ) ? $args['placeholder'] : '';
		}
	}
	if ( 'input_number' === $type ) {
		$element['settings']['validation_rules']['min']['value'] = 0;
		$element['settings']['number_step']                      = 1;
	}

	return $element;
}

/**
 * Returns a value => label array where both are the same string.
 *
 * @param string[] $labels Option labels (must match the Airtable choices exactly).
 * @return array
 */
function fsg_form_options( $labels ) {
	return array_combine( $labels, $labels );
}

$fsg_areas = fsg_form_options( array( 'Strategy & Special Projects', 'Finance & Accounting', 'HR & People Operations', 'Recruiting & Search', 'Operations & Systems', 'Growth & Partnerships', 'Other' ) );

// PLACEHOLDER error copy: client to review. Each message names what to fix.
$fsg_email_errors = array(
	'required' => 'Enter your email address.',
	'email'    => 'Enter an email address like name@example.com.',
);
$fsg_url_error    = 'Enter a full web address, starting with https://.';

// Required fields carry no marker; optional ones say "(optional)" in their
// label. This line states the convention up front (WCAG 3.3.2).
$fsg_required_note = array( 'custom_html', array( 'html' => '<p class="fsg-form__note">All fields are required unless marked optional.</p>' ) );

$fsg_forms = array(
	'contact_inquiries' => array(
		'title'   => 'Contact',
		'submit'  => 'Send',
		// PLACEHOLDER confirmation copy: client to replace.
		'message' => 'Thanks for reaching out. We’ll be in touch soon.',
		'fields'  => array(
			$fsg_required_note,
			array( 'input_text', array( 'name' => 'name', 'label' => 'Name', 'required' => true, 'autocomplete' => 'name', 'errors' => array( 'required' => 'Enter your name.' ) ) ),
			array( 'input_email', array( 'name' => 'email', 'label' => 'Email', 'required' => true, 'autocomplete' => 'email', 'errors' => $fsg_email_errors ) ),
			array( 'input_text', array( 'name' => 'organization', 'label' => 'Organization', 'required' => true, 'autocomplete' => 'organization', 'errors' => array( 'required' => 'Enter your organization’s name.' ) ) ),
			array(
				'select',
				array(
					'name'        => 'organization_type',
					'label'       => 'Organization type (optional)',
					'admin_label' => 'Organization type',
					'placeholder' => 'Choose one',
					'options'     => fsg_form_options( array( 'Venture-backed startup', 'Small or mid-sized business', 'Mission-driven organization', 'Investor', 'Other' ) ),
				),
			),
			array(
				'textarea',
				array(
					'name'        => 'message',
					'label'       => 'How can we help?',
					'admin_label' => 'How can we help',
					'required'    => true,
					'rows'        => 4,
					'errors'      => array( 'required' => 'Tell us a little about how we can help.' ),
				),
			),
			// Privacy Policy link above the button, styled like the talent form's
			// consent text (QA, Dec 2026). PLACEHOLDER copy: client to review.
			array(
				'custom_html',
				array(
					'html' => '<p class="fsg-form__consent-intro">See our <a href="{fsg_privacy_url}">Privacy Policy</a> for how we handle what you send us.</p>',
				),
			),
		),
	),
	'talent_intake'     => array(
		'title'   => 'Talent Intake',
		// Same label as the contact form (QA, Dec 2026).
		'submit'  => 'Send',
		// PLACEHOLDER confirmation copy: client to replace.
		'message' => 'Thanks. We’ve received your profile and will be in touch.',
		'fields'  => array(
			$fsg_required_note,
			array( 'input_text', array( 'name' => 'full_name', 'label' => 'Full name', 'required' => true, 'autocomplete' => 'name', 'errors' => array( 'required' => 'Enter your full name.' ) ) ),
			array( 'input_email', array( 'name' => 'email', 'label' => 'Email', 'required' => true, 'autocomplete' => 'email', 'errors' => $fsg_email_errors ) ),
			array( 'input_url', array( 'name' => 'linkedin_url', 'label' => 'LinkedIn URL', 'required' => true, 'autocomplete' => 'none', 'errors' => array( 'required' => 'Enter your LinkedIn profile URL.', 'url' => $fsg_url_error ) ) ),
			array( 'input_url', array( 'name' => 'portfolio_url', 'label' => 'Portfolio or other link (optional)', 'admin_label' => 'Portfolio or other link', 'autocomplete' => 'none', 'errors' => array( 'url' => $fsg_url_error ) ) ),
			array( 'input_text', array( 'name' => 'city_state', 'label' => 'City and state', 'required' => true, 'autocomplete' => 'none', 'errors' => array( 'required' => 'Enter your city and state.' ) ) ),
			array( 'select', array( 'name' => 'primary_area', 'label' => 'Primary area', 'required' => true, 'placeholder' => 'Choose one', 'options' => $fsg_areas, 'errors' => array( 'required' => 'Choose your primary area.' ) ) ),
			array( 'input_checkbox', array( 'name' => 'other_areas', 'label' => 'Other areas (optional)', 'admin_label' => 'Other areas', 'options' => $fsg_areas ) ),
			array( 'select', array( 'name' => 'seniority', 'label' => 'Seniority', 'required' => true, 'placeholder' => 'Choose one', 'options' => fsg_form_options( array( 'Individual contributor', 'Manager', 'Director', 'VP', 'C-level' ) ), 'errors' => array( 'required' => 'Choose your seniority.' ) ) ),
			array( 'input_number', array( 'name' => 'years_experience', 'label' => 'Years of experience', 'required' => true, 'errors' => array( 'required' => 'Enter your years of experience.', 'numeric' => 'Enter your years of experience as a number.', 'min' => 'Enter 0 or more years.' ) ) ),
			array( 'input_checkbox', array( 'name' => 'availability', 'label' => 'Availability', 'required' => true, 'options' => fsg_form_options( array( 'Part time', 'Full time', 'Project-based' ) ), 'errors' => array( 'required' => 'Choose at least one availability option.' ) ) ),
			array( 'input_checkbox', array( 'name' => 'work_location', 'label' => 'Work location', 'required' => true, 'options' => fsg_form_options( array( 'Remote', 'Hybrid', 'On site' ) ), 'errors' => array( 'required' => 'Choose at least one work location.' ) ) ),
			array( 'select', array( 'name' => 'earliest_start', 'label' => 'Earliest start', 'required' => true, 'placeholder' => 'Choose one', 'options' => fsg_form_options( array( 'Now', 'Within 30 days', '1-3 months', 'Just exploring' ) ), 'errors' => array( 'required' => 'Choose when you could start.' ) ) ),
			array( 'input_text', array( 'name' => 'heard_about', 'label' => 'How did you hear about us? (optional)', 'admin_label' => 'How did you hear about us' ) ),
			// Consent block, placed directly above the submit button (client doc).
			// {fsg_privacy_url} is swapped for the Privacy Policy page URL at render.
			array(
				'custom_html',
				array(
					'html' => '<p class="fsg-form__consent-intro">Joining our talent network means we’ll keep your information and may share your professional profile with companies considering you for opportunities, without asking you each time. We won’t share it with any company you list below. You can update that list or leave the network anytime by emailing <a href="mailto:privacy@futuresystemsgroup.com">privacy@futuresystemsgroup.com</a>. See our <a href="{fsg_privacy_url}">Privacy Policy</a>.</p>',
				),
			),
			array(
				'textarea',
				array(
					'name'        => 'companies_not_to_contact',
					'label'       => 'Are there any companies we shouldn’t contact or share your profile with, including your current employer? (optional)',
					'admin_label' => 'Companies not to contact',
					'rows'        => 3,
				),
			),
			array(
				'terms_and_condition',
				array(
					'name'        => 'consent',
					'label'       => '',
					'admin_label' => 'Consent',
					'required'    => true,
					'errors'      => array( 'required' => 'Check the box to agree before you submit.' ),
					'tnc'         => 'I’ve read the Privacy Policy and agree that FSG may share my profile with companies considering me, except any I’ve listed.',
				),
			),
		),
	),
);

foreach ( $fsg_forms as $fsg_target => $fsg_spec ) {
	$fsg_fields = array();
	foreach ( $fsg_spec['fields'] as $fsg_field ) {
		$fsg_fields[] = fsg_form_element( $fsg_defaults, $fsg_field[0], $fsg_field[1] );
	}

	$fsg_form_fields = array(
		'fields'       => $fsg_fields,
		'submitButton' => array(
			'uniqElKey'      => 'el_fsg_submit',
			'element'        => 'button',
			'attributes'     => array(
				'type'  => 'submit',
				'class' => '',
			),
			'settings'       => array(
				'align'            => 'left',
				'button_style'     => '',
				'container_class'  => '',
				'help_message'     => '',
				'background_color' => '',
				'button_size'      => 'md',
				'color'            => '',
				'button_ui'        => array(
					'type'    => 'default',
					'text'    => $fsg_spec['submit'],
					'img_url' => '',
				),
			),
			'editor_options' => array( 'title' => 'Submit Button' ),
		),
	);

	$fsg_existing = FormMeta::where( 'meta_key', 'fsg_airtable_target' )->where( 'value', $fsg_target )->orderBy( 'form_id', 'ASC' )->first();
	$fsg_form     = $fsg_existing ? Form::find( $fsg_existing->form_id ) : null;

	if ( $fsg_form ) {
		$fsg_form->form_fields = wp_json_encode( $fsg_form_fields );
		$fsg_form->updated_at  = current_time( 'mysql' );
		$fsg_form->save();
	} else {
		$fsg_form = Form::create(
			Form::prepare(
				array(
					'title'       => $fsg_spec['title'],
					'form_fields' => wp_json_encode( $fsg_form_fields ),
				)
			)
		);
		FormMeta::persist( $fsg_form->id, 'fsg_airtable_target', $fsg_target );
	}

	// Settings: top labels, no asterisks (optional fields say so in their
	// label instead, matching the comp), same-page confirmation.
	$fsg_settings = FormMeta::retrieve( 'formSettings', $fsg_form->id );
	if ( ! $fsg_settings ) {
		$fsg_settings = Form::getFormsDefaultSettings();
	}
	$fsg_settings['layout']['labelPlacement']             = 'top';
	$fsg_settings['layout']['asteriskPlacement']          = 'none';
	$fsg_settings['layout']['helpMessagePlacement']       = 'under_input';
	$fsg_settings['layout']['errorMessagePlacement']      = 'inline';
	$fsg_settings['confirmation']['redirectTo']           = 'samePage';
	$fsg_settings['confirmation']['samePageFormBehavior'] = 'hide_form';
	$fsg_settings['confirmation']['messageToShow']        = $fsg_spec['message'];
	FormMeta::persist( $fsg_form->id, 'formSettings', $fsg_settings );

	WP_CLI::log( sprintf( '%s form #%d (%s) → Airtable %s', $fsg_existing ? 'Updated' : 'Created', $fsg_form->id, $fsg_spec['title'], $fsg_target ) );
}

WP_CLI::success( 'FSG forms ready.' );
