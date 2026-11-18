<?php
/**
 * Block: Our track record (fsg/track-record)
 *
 * Digit-flap stats, the partner quote card, and case studies, all inside one
 * white band.
 *
 * OPEN (see HANDOFF.md):
 * - "Proof points headline TK" is a placeholder for the final copy.
 * - Testimonial wording is pending.
 * - Large, cropped brandmark watermark pending the client's sign-off.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_quote = (string) get_field( 'quote' );
?>

<section<?php echo fsg_block_attrs( $block, 'fsg-band', array( 'aria-labelledby' => fsg_heading_id( $block ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-wrap">
		<?php fsg_section_head( $block, $is_preview ); ?>

		<?php if ( have_rows( 'stats' ) ) : ?>
			<div class="fsg-grid fsg-stats">
				<?php while ( have_rows( 'stats' ) ) : ?>
					<?php
					the_row();
					$fsg_before = (string) get_sub_field( 'before' );
					$fsg_after  = (string) get_sub_field( 'after' );
					$fsg_color  = get_sub_field( 'highlight' ) ? 'pink' : 'ink';
					$fsg_parts  = '' === $fsg_after
						? array( array( $fsg_before, $fsg_color ) )
						: array( $fsg_before, '→', array( $fsg_after, $fsg_color ) );
					?>
					<div>
						<?php
						fsg_flap_digits(
							$fsg_parts,
							array(
								'onview' => true,
								'class'  => 'fsg-digits--wrap',
							)
						);
						?>
						<p class="fsg-stat__caption"><span class="sr-only"><?php echo esc_html( fsg_stat_sr_text( $fsg_before, $fsg_after ) ); ?></span><?php echo esc_html( get_sub_field( 'caption' ) ); ?></p>
					</div>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>

		<?php if ( '' !== $fsg_quote || $is_preview ) : ?>
			<div class="fsg-grid fsg-testimonial">
				<div class="fsg-testimonial__card">
					<img class="fsg-testimonial__mark" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-brandmark-color.svg' ); ?>" alt="" aria-hidden="true">
					<p class="fsg-eyebrow fsg-testimonial__eyebrow"<?php echo fsg_inline( 'quote_eyebrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'quote_eyebrow' ) ); ?></p>
					<figure class="fsg-testimonial__quote">
						<blockquote>
							<p>“<?php echo esc_html( $fsg_quote ); ?>”</p>
						</blockquote>
						<figcaption>&ndash; <?php echo esc_html( get_field( 'quote_attribution' ) ); ?></figcaption>
					</figure>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( have_rows( 'cases' ) ) : ?>
			<div class="fsg-cases">
				<p class="fsg-eyebrow"<?php echo fsg_inline( 'cases_label' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( get_field( 'cases_label' ) ); ?></p>
				<div class="fsg-grid">
					<?php while ( have_rows( 'cases' ) ) : ?>
						<?php the_row(); ?>
						<div class="fsg-card-4">
							<h3 class="fsg-h3"><?php echo esc_html( get_sub_field( 'title' ) ); ?></h3>
							<p class="fsg-body"><?php echo esc_html( get_sub_field( 'body' ) ); ?></p>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
