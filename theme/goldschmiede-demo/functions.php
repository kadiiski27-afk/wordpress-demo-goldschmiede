<?php
/**
 * Goldschmiede Beispiel (Demo) – Block-Theme.
 * Beispielprojekt, keine echte Firma.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'goldschmiede-demo', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'responsive-embeds' );
} );

/** Seiten-Link per Slug (Muster-Seiten), mit Fallback. */
function gs_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : home_url( '/' );
}

/** Navigation: Anker-Links auf die Startseite. */
add_shortcode( 'gs_nav', function () {
	$home  = trailingslashit( home_url( '/' ) );
	$items = array(
		'#atelier'   => 'Atelier',
		'#kollektion' => 'Leistungen',
		'#galerie'   => 'Galerie',
		'#ablauf'    => 'Ablauf',
		'#kontakt'   => 'Kontakt',
	);
	$out = '<nav class="gs-nav" aria-label="Hauptnavigation">';
	foreach ( $items as $anchor => $label ) {
		$out .= '<a href="' . esc_url( $home . $anchor ) . '">' . esc_html( $label ) . '</a>';
	}
	return $out . '</nav>';
} );

/** Footer mit Hinweis und Links zu den Musterseiten. */
add_shortcode( 'gs_footer', function () {
	$out  = '<div class="gs-footer-inner">';
	$out .= '<div><p><strong>Goldschmiede Beispiel</strong> &ndash; Beispielprojekt, keine echte Firma.</p>';
	$out .= '<p>Alle Texte, Namen und Bilder sind frei erfunden bzw. KI-generiert. Keine Preise, keine echten Kontaktdaten.</p>';
	$out .= '<p>Umsetzung als Portfolio-Demo: Ivan Kadiysky &ndash; <a href="https://clever-web-and-workflows.lovable.app" target="_blank" rel="noopener">clever-web-and-workflows.lovable.app</a></p></div>';
	$out .= '<div class="gs-footer-links"><a href="' . esc_url( gs_page_url( 'impressum' ) ) . '">Impressum (Muster)</a>';
	$out .= '<a href="' . esc_url( gs_page_url( 'datenschutz' ) ) . '">Datenschutz (Muster)</a></div>';
	$out .= '</div>';
	return $out;
} );

/** Inhalt ist deutsch: lang-Attribut entsprechend setzen. */
add_filter( 'language_attributes', function ( $output ) {
	return preg_replace( '/lang="[^"]*"/', 'lang="de-DE"', $output );
} );

/** Demo: Kontaktformular verschickt und speichert nichts. */
add_filter( 'wpcf7_skip_mail', '__return_true' );
add_filter( 'wpcf7_flamingo_submit_if', '__return_empty_array' );

/** Saubere Ansicht der Demo (keine Admin-Leiste im Frontend). */
add_filter( 'show_admin_bar', '__return_false' );
