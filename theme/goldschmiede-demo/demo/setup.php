<?php
/**
 * Demo-Setup für WordPress Playground: legt Seiten, Kontaktformular und
 * Cookie-Hinweis an. Läuft nur einmal beim Start des Blueprints.
 * Beispielprojekt, keine echte Firma – alle Daten sind Platzhalter.
 */
require_once '/wordpress/wp-load.php';

$theme_dir = get_stylesheet_directory();

/* Bilder liegen als Base64-Textdateien im Repository (nur Textdateien lassen sich per GitHub-Connector speichern) */
foreach ( glob( $theme_dir . '/assets/images/*.b64' ) as $b64 ) {
	$target = substr( $b64, 0, -4 );
	if ( ! file_exists( $target ) ) {
		file_put_contents( $target, base64_decode( file_get_contents( $b64 ) ) );
	}
	unlink( $b64 );
}

$img_url   = get_stylesheet_directory_uri() . '/assets/images';

/* Kontaktformular (Contact Form 7) */
$form_id = 0;
if ( class_exists( 'WPCF7_ContactForm' ) ) {
	$cf = WPCF7_ContactForm::get_template( array( 'title' => 'Anfrage (Demo)', 'locale' => 'de_DE' ) );
	$cf->set_properties( array(
		'form' =>
"<label>Ihr Name*\n[text* your-name autocomplete:name]</label>\n\n" .
"<label>Ihre E-Mail*\n[email* your-email autocomplete:email]</label>\n\n" .
"<label>Worum geht es?\n[select your-topic include_blank \"Trau- & Eheringe\" \"Schmuck nach Maß\" \"Umarbeitung & Reparatur\" \"Etwas anderes\"]</label>\n\n" .
"<label>Ihre Nachricht*\n[textarea* your-message x6]</label>\n\n" .
"[acceptance your-consent] Ich habe die Datenschutzerklärung (Musterseite) gelesen. [/acceptance]\n\n" .
"[submit \"Anfrage senden\"]",
		'mail' => array(
			'active'             => true,
			'subject'            => 'Demo-Anfrage von [your-name]',
			'sender'             => 'Demo <demo@example.com>',
			'recipient'          => 'demo@example.com',
			'body'               => "Name: [your-name]\nE-Mail: [your-email]\nThema: [your-topic]\n\n[your-message]",
			'additional_headers' => 'Reply-To: [your-email]',
			'attachments'        => '',
			'use_html'           => false,
			'exclude_blank'      => false,
		),
		'messages' => array_merge( $cf->prop( 'messages' ), array(
			'mail_sent_ok'      => 'Danke für Ihre Nachricht! (Demo: Es wurde nichts versendet oder gespeichert.)',
			'mail_sent_ng'      => 'Demo: In dieser Beispielseite wird keine Nachricht versendet.',
			'validation_error'  => 'Bitte prüfen Sie die markierten Felder und versuchen Sie es erneut.',
			'invalid_required'  => 'Bitte füllen Sie dieses Pflichtfeld aus.',
			'invalid_email'     => 'Bitte geben Sie eine gültige E-Mail-Adresse ein.',
			'accept_terms'      => 'Bitte bestätigen Sie, um fortzufahren.',
		) ),
	) );
	$cf->save();
	$form_id = $cf->id();
}
$form_code = $form_id ? '[contact-form-7 id="' . $form_id . '" title="Anfrage (Demo)"]' : '';

/* Seiten */
function gs_make_page( $title, $slug, $file, $repl ) {
	$content = file_get_contents( $file );
	$content = str_replace( array_keys( $repl ), array_values( $repl ), $content );
	return wp_insert_post( array(
		'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title,
		'post_name' => $slug, 'post_content' => $content,
	) );
}
$repl    = array( '{{IMG}}' => $img_url, '{{FORM}}' => $form_code );
$home_id = gs_make_page( 'Startseite', 'startseite', "$theme_dir/content/front-page.html", $repl );
$imp_id  = gs_make_page( 'Impressum (Muster)', 'impressum', "$theme_dir/content/impressum.html", $repl );
$ds_id   = gs_make_page( 'Datenschutz (Muster)', 'datenschutz', "$theme_dir/content/datenschutz.html", $repl );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
update_option( 'blogname', 'Goldschmiede Beispiel' );
update_option( 'blogdescription', 'Beispielprojekt – keine echte Firma' );
update_option( 'blog_public', 0 );
update_option( 'permalink_structure', '' );
update_option( 'WPLANG', '' );

/* Cookie-Hinweis (Cookie Notice) */
$defaults = get_option( 'cookie_notice_options', array() );
$opts     = is_array( $defaults ) ? $defaults : array();
$opts     = array_merge( $opts, array(
	'message_text'  => 'Diese Beispielseite zeigt einen Cookie-Hinweis zu Demonstrationszwecken. Sie können Cookies akzeptieren oder ablehnen.',
	'accept_text'   => 'Akzeptieren',
	'refuse_text'   => 'Ablehnen',
	'refuse_opt'    => true,
	'revoke_cookies'=> true,
	'revoke_message_text' => 'Sie können Ihre Cookie-Auswahl jederzeit ändern.',
	'revoke_text'   => 'Cookie-Einstellungen',
	'see_more'      => true,
	'link_target'   => '_self',
	'link_position' => 'banner',
	'position'      => 'bottom',
	'time'          => 'month',
	'time_rejected' => 'month',
	'hide_effect'   => 'fade',
	'review_notice' => false,
) );
$opts['colors'] = array( 'text' => '#f6f1e8', 'button' => '#a8854f', 'bar' => '#17150f', 'bar_opacity' => 100 );
$opts['see_more_opt'] = array(
	'text'      => 'Datenschutzerklärung (Muster)',
	'link_type' => 'page',
	'id'        => $ds_id,
	'link'      => '',
	'sync'      => false,
);
update_option( 'cookie_notice_options', $opts );
