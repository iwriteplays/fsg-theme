<?php
/**
 * Template part for displaying the footer content
 *
 * Link columns come from the "Footer menu" location (see inc/navigation.php).
 * The Privacy Policy link in the legal line isn't in the comp.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

?>

<footer id="colophon" class="fsg-footer">
	<div class="fsg-wrap">
		<div class="fsg-grid">
			<div class="fsg-footer__logo">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-lockup-small-white.svg' ); ?>" alt="Future Systems Group" width="143" height="32">
			</div>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'depth'          => 2,
					'walker'         => new FSG_Walker_Footer(),
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<div class="fsg-footer__legal">
			<span>&copy; 2026 Future Systems Group</span>
			<?php
			// The page set in Settings → Privacy; prints nothing until that page is published.
			echo get_the_privacy_policy_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
			?>
		</div>
	</div>
</footer><!-- #colophon -->
