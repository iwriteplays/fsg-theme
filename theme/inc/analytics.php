<?php
/**
 * Analytics: Google Tag Manager loader
 *
 * The site loads one GTM container and nothing else: no direct gtag.js. GA4
 * and every event are configured in GTM (see docs/ANALYTICS-HANDOFF.md and
 * docs/analytics/fsg-gtm-import.json). Loading gtag.js here as well would
 * count every page view twice.
 *
 * The container loads on every environment (dev, staging, production). Its
 * triggers are guarded by a "Live or debugging" variable, so non-production
 * hosts send nothing to GA4 unless someone is in GTM Preview.
 *
 * Override in wp-config.php:
 *
 *     define( 'FSG_GTM_ID', 'GTM-XXXXXXX' ); // a different container
 *     define( 'FSG_GTM_ID', '' );            // no GTM at all
 *
 * Site events are pushed to window.dataLayer by javascript/script.js.
 *
 * @package fsg
 */

/**
 * The FSG GTM container.
 */
const FSG_GTM_DEFAULT_ID = 'GTM-XXXXXXX';

/**
 * Returns the GTM container ID to load, or '' for none.
 *
 * @return string
 */
function fsg_gtm_id() {
	$id = defined( 'FSG_GTM_ID' ) ? (string) FSG_GTM_ID : FSG_GTM_DEFAULT_ID;
	return preg_match( '/^GTM-[A-Z0-9]+$/', $id ) ? $id : '';
}

/**
 * Prints the GTM script as early in <head> as possible.
 */
function fsg_gtm_head() {
	$id = fsg_gtm_id();
	if ( ! $id ) {
		return;
	}
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'fsg_gtm_head', 1 );

/**
 * Prints GTM's no-script fallback right after <body>.
 */
function fsg_gtm_body() {
	$id = fsg_gtm_id();
	if ( ! $id ) {
		return;
	}
	printf(
		'<!-- Google Tag Manager (noscript) --><noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript><!-- End Google Tag Manager (noscript) -->' . "\n",
		esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $id )
	);
}
add_action( 'wp_body_open', 'fsg_gtm_body', 1 );
