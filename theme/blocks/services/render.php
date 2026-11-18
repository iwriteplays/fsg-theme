<?php
/**
 * Block: Our services (fsg/services)
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<section<?php echo fsg_block_attrs( $block, 'fsg-band-dark', array( 'aria-labelledby' => fsg_heading_id( $block ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-wrap">
		<?php fsg_section_head( $block, $is_preview ); ?>
		<div class="fsg-grid fsg-cards fsg-cards--services">
			<?php while ( have_rows( 'services' ) ) : ?>
				<?php
				the_row();
				$fsg_title = (string) get_sub_field( 'title' );
				?>
				<div class="fsg-card-4">
					<div class="fsg-service__tile" aria-hidden="true">
						<?php
						echo fsg_get_flap_tile( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
							'',
							array(
								'size'    => 'mini',
								'color'   => get_sub_field( 'color' ) ? get_sub_field( 'color' ) : 'pink',
								'animate' => false,
							)
						);
						?>
					</div>
					<h3 class="fsg-h3"><?php echo esc_html( $fsg_title ); ?></h3>
					<p class="fsg-body"><?php echo esc_html( get_sub_field( 'body' ) ); ?></p>
					<?php
					echo fsg_get_link( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
						get_sub_field( 'link' ),
						'Learn more',
						'fsg-text-link fsg-service__link',
						'<span class="sr-only"> about ' . esc_html( strtolower( $fsg_title ) ) . '</span>'
					);
					?>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
