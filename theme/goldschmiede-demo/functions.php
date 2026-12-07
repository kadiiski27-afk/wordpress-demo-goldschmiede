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
	$out .= '<a href="' . esc_url( gs_page_url( 'datenschutz' ) ) . '">Datenschutz (Muster)</a>';
	$out .= '<a href="#" data-gs-cookie-open>Cookie-Einstellungen</a></div>';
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

/**
 * Cookie-Hinweis (eigene, schlanke Umsetzung).
 * Bewusst ohne Plugin: Viele Cookie-Plugins zeigen sich nicht, wenn die Seite
 * in einem iframe läuft (z. B. in WordPress Playground).
 * Die Wahl wird nur lokal im Browser gespeichert (localStorage), es werden keine Tracking-Skripte geladen.
 */
add_action( 'wp_footer', function () {
	?>
	<div id="gs-cookie" class="gs-cookie" role="dialog" aria-label="Cookie-Hinweis" hidden>
		<p>Diese Beispielseite zeigt einen Cookie-Hinweis zu Demonstrationszwecken. Sie können Cookies akzeptieren oder ablehnen. <a href="<?php echo esc_url( gs_page_url( 'datenschutz' ) ); ?>">Datenschutzerklärung (Muster)</a></p>
		<div class="gs-cookie-btns">
			<button type="button" data-gs-consent="accepted">Akzeptieren</button>
			<button type="button" data-gs-consent="declined" class="gs-cookie-secondary">Ablehnen</button>
		</div>
	</div>
	<script>
	(function () {
		var KEY = 'gs_cookie_consent', box = document.getElementById('gs-cookie');
		if (!box) { return; }
		function get() { try { return window.localStorage.getItem(KEY); } catch (e) { return null; } }
		function set(v) { try { window.localStorage.setItem(KEY, v); } catch (e) {} }
		if (!get()) { box.hidden = false; }
		document.addEventListener('click', function (e) {
			var choice = e.target.closest('[data-gs-consent]');
			if (choice) { set(choice.getAttribute('data-gs-consent')); box.hidden = true; return; }
			if (e.target.closest('[data-gs-cookie-open]')) { e.preventDefault(); box.hidden = false; }
		});
	})();
	</script>
	<?php
}, 50 );
