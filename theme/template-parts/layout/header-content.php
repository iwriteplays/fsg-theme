<?php
/**
 * Template part for displaying the header content
 *
 * Links come from the "Header menu" location (see inc/navigation.php).
 * At ≤900px the links fold into a menu panel behind the toggle button;
 * javascript/script.js shows the button and opens the panel.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

?>

<div class="fsg-wrap fsg-site-header">
	<header id="masthead" class="fsg-header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="fsg-header__logo">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-lockup-small-color.svg' ); ?>" alt="Future Systems Group" width="143" height="32">
		</a>
		<button type="button" class="fsg-menu-toggle" aria-expanded="false" aria-controls="fsg-primary-nav">
			<span class="fsg-menu-toggle__lines" aria-hidden="true"><span></span><span></span><span></span></span>
			<span class="sr-only"><?php esc_html_e( 'Menu', 'fsg' ); ?></span>
		</button>
		<?php
		wp_nav_menu(
			array(
				'theme_location'       => 'primary',
				'container'            => 'nav',
				'container_class'      => 'fsg-topnav',
				'container_id'         => 'fsg-primary-nav',
				'container_aria_label' => __( 'Main', 'fsg' ),
				'items_wrap'           => '%3$s',
				'depth'                => 1,
				'walker'               => new FSG_Walker_Header(),
				'fallback_cb'          => false,
			)
		);
		?>
	</header>
</div>
