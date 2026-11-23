<?php
/**
 * Block: FAQ (fsg/faq)
 *
 * Questions as native <details> accordions: keyboard and screen-reader
 * friendly without script, and the answers stay in the page for search.
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-grid fsg-faq' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="fsg-faq__list">
		<?php while ( have_rows( 'items' ) ) : ?>
			<?php the_row(); ?>
			<details class="fsg-faq__item">
				<summary><span><?php echo esc_html( get_sub_field( 'question' ) ); ?></span><span class="fsg-faq__icon" aria-hidden="true"></span></summary>
				<div class="fsg-faq__answer"><?php echo wp_kses_post( get_sub_field( 'answer' ) ); ?></div>
			</details>
		<?php endwhile; ?>
	</div>
</div>
