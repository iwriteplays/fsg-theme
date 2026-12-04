<?php
/**
 * Block: Results (fsg/results)
 *
 * Result cards, one per service: a small label, a split-flap headline and one
 * short line, two to a row, or three to a row on wide screens when there
 * are exactly three cards (Home). Every card has the off-white fill. An
 * optional text link sits under the cards.
 *
 * Word headlines share one column count (the longest word in any of them,
 * plus one), so every word card's board is the same width and tile size.
 *
 * Screen readers hear each card as its label (a heading), then the headline
 * and line as one sr-only sentence, e.g. "20+ to 15. Days to close the books
 * each month." The tiles and the visible line are aria-hidden (see
 * fsg_stat_sr_text() for why the two can't be split across spans).
 *
 * @package fsg
 *
 * @var array $block      ACF block settings.
 * @var bool  $is_preview Whether this is the editor preview.
 */

$fsg_link    = get_field( 'link' );
$fsg_cards   = (array) get_field( 'cards' );
$fsg_cols    = 0;
foreach ( $fsg_cards as $fsg_card ) {
	$fsg_text = (string) ( $fsg_card['headline'] ?? '' );
	if ( preg_match( '/\p{L}/u', $fsg_text ) ) {
		$fsg_cols = max( $fsg_cols, fsg_headline_longest( $fsg_text ) + 1 );
	}
}
?>

<div<?php echo fsg_block_attrs( $block, 'fsg-part fsg-results' . ( 3 === count( $fsg_cards ) ? ' fsg-results--thirds' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<ul class="fsg-results__list" role="list">
		<?php while ( have_rows( 'cards' ) ) : ?>
			<?php
			the_row();
			$fsg_headline = (string) get_sub_field( 'headline' );
			?>
			<li class="fsg-result">
				<h3 class="fsg-result__label"><?php echo esc_html( get_sub_field( 'label' ) ); ?></h3>
				<?php fsg_flap_headline( $fsg_headline, array( 'cols' => $fsg_cols ) ); ?>
				<?php $fsg_caption = (string) get_sub_field( 'caption' ); ?>
				<p class="fsg-result__caption"><span class="sr-only"><?php echo esc_html( fsg_headline_text( $fsg_headline ) . '. ' . $fsg_caption ); ?></span><span aria-hidden="true"><?php echo esc_html( $fsg_caption ); ?></span></p>
			</li>
		<?php endwhile; ?>
	</ul>
	<?php
	if ( ! empty( $fsg_link['url'] ) ) {
		echo '<p class="fsg-results__more">' . fsg_get_link( $fsg_link, '', 'fsg-text-link' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	}
	?>
</div>
