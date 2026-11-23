<?php
/**
 * Block: Form (fsg/contact-form)
 *
 * Intro and email on the left, a Fluent Forms form on the right (the Contact
 * form by default). Submissions go to Airtable via inc/forms.php.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_email   = (string) get_field( 'email' );
$fsg_form_id = fsg_form_block_form_id( get_field( 'form' ) );
$fsg_after   = get_field( 'after_link' );
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-grid fsg-contact-form' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-contact-form__intro">
		<p class="fsg-lede"<?php echo fsg_inline( 'intro' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'intro' ) ); ?></p>
		<?php if ( $fsg_email ) : ?>
			<a href="<?php echo esc_url( 'mailto:' . $fsg_email ); ?>" class="fsg-text-link fsg-contact-form__email"><?php echo esc_html( $fsg_email ); ?></a>
		<?php endif; ?>
	</div>
	<div class="fsg-form"<?php echo $fsg_form_id ? ' data-fsg-form="' . esc_attr( fsg_form_analytics_name( $fsg_form_id ) ) . '"' : ''; ?>>
		<?php
		if ( $fsg_form_id ) {
			echo do_shortcode( sprintf( '[fluentform id="%d"]', $fsg_form_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fluent Forms output.
		} elseif ( $is_preview ) {
			echo '<p>' . esc_html__( 'Pick a form in the block settings.', 'fsg' ) . '</p>';
		}
		?>
		<?php if ( ! empty( $fsg_after['url'] ) ) : ?>
			<p class="fsg-form__after"><?php echo fsg_get_link( $fsg_after, '', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></p>
		<?php endif; ?>
	</div>
</div>
