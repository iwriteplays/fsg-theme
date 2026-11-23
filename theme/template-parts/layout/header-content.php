<?php
/**
 * Template part for displaying the header content
 *
 * Links come from the "Header menu" location (see inc/navigation.php).
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package fsg
 */

?>

<div class="fsg-wrap">
	<header id="masthead" class="fsg-header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="fsg-header__logo">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/fsg-lockup-small-color.svg' ); ?>" alt="Future Systems Group" width="143" height="32">
		</a>
		<?php
		wp_nav_menu(
			array(
				'theme_location'       => 'primary',
				'container'            => 'nav',
				'container_class'      => 'fsg-topnav',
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
