<?php
/**
 * Sprachanbindung an Polylang: Rezepte, Rezeptkategorien und die
 * Merkmals-Taxonomien sind übersetzbar, die festen Texte der Filterzeile
 * lassen sich unter Sprachen → Zeichenketten übersetzen.
 *
 * Ohne Polylang bleibt alles unverändert in der Ausgangssprache.
 *
 * @package NaPurelOn
 */

defined( 'ABSPATH' ) || exit;

/** Name der Zeichenketten-Gruppe in Polylang. */
const NAPURELON_SPRACHGRUPPE = 'NaPurelOn';

/**
 * Inhaltstypen, die Polylang übersetzen soll.
 *
 * @return string[] Namen der Inhaltstypen.
 */
function napurelon_sprache_inhaltstypen() {
	return array( 'rezepte', NAPURELON_FAQ_TYP, NAPURELON_DATENSCHUTZ_TYP );
}

/**
 * Taxonomien, die Polylang übersetzen soll.
 *
 * @return string[] Namen der Taxonomien.
 */
function napurelon_sprache_taxonomien() {
	$taxonomien = array( 'rezeptkategorie', 'rezepttag', NAPURELON_FAQ_GRUPPE );

	foreach ( napurelon_filter_definitionen() as $filter ) {
		if ( isset( $filter['taxonomie'] ) ) {
			$taxonomien[] = $filter['taxonomie'];
		}
	}

	return $taxonomien;
}

/**
 * Meldet die Rezepte bei Polylang als übersetzbar an.
 *
 * @param array $inhaltstypen Bisherige Liste.
 * @param bool  $einstellungen Aufruf aus der Einstellungsseite.
 * @return array Ergänzte Liste.
 */
function napurelon_sprache_inhaltstypen_anmelden( $inhaltstypen, $einstellungen ) {
	if ( $einstellungen ) {
		return $inhaltstypen;
	}

	foreach ( napurelon_sprache_inhaltstypen() as $name ) {
		$inhaltstypen[ $name ] = $name;
	}

	return $inhaltstypen;
}

add_filter( 'pll_get_post_types', 'napurelon_sprache_inhaltstypen_anmelden', 10, 2 );

/**
 * Meldet die Rezept-Taxonomien bei Polylang als übersetzbar an.
 *
 * @param array $taxonomien Bisherige Liste.
 * @param bool  $einstellungen Aufruf aus der Einstellungsseite.
 * @return array Ergänzte Liste.
 */
function napurelon_sprache_taxonomien_anmelden( $taxonomien, $einstellungen ) {
	if ( $einstellungen ) {
		return $taxonomien;
	}

	foreach ( napurelon_sprache_taxonomien() as $name ) {
		$taxonomien[ $name ] = $name;
	}

	return $taxonomien;
}

add_filter( 'pll_get_taxonomies', 'napurelon_sprache_taxonomien_anmelden', 10, 2 );

/**
 * Übersetzt einen festen Text der Oberfläche, sofern Polylang aktiv ist.
 *
 * @param string $text Ausgangstext.
 * @return string Übersetzter Text.
 */
function napurelon_text( $text ) {
	if ( function_exists( 'pll__' ) ) {
		return (string) pll__( $text );
	}

	return $text;
}

/**
 * Satz zur Datenschutzerklärung mit Link als ein einziger übersetzbarer Text.
 *
 * Der Platzhalter %s steht für den Link, damit jede Sprache ihre eigene
 * Wortstellung verwenden kann. Fehlt er in der Übersetzung, gilt der Ausgangstext.
 *
 * @param string $vorlage Ausgangstext mit genau einem %s.
 * @param string $url     Adresse der Datenschutzerklärung oder leer.
 * @return string Escaptes HTML.
 */
function napurelon_datenschutz_satz( $vorlage, $url ) {
	$satz = napurelon_text( $vorlage );

	if ( 1 !== substr_count( $satz, '%' ) || false === strpos( $satz, '%s' ) ) {
		$satz = $vorlage;
	}

	$name = esc_html( napurelon_text( 'Datenschutzerklärung' ) );
	$link = $url
		? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . $name . '</a>'
		: $name;

	return sprintf( esc_html( $satz ), $link );
}

/**
 * Alle festen Texte des Themes, die in Polylang übersetzt werden.
 *
 * @return string[]
 */
function napurelon_sprache_texte() {
	$texte = array();

	foreach ( napurelon_filter_definitionen() as $filter ) {
		$texte[] = $filter['label'];
	}

	foreach ( napurelon_filter_zeitspannen() as $spanne ) {
		$texte[] = $spanne['label'];
	}

	$texte[] = 'Kategorien';
	$texte[] = 'Rezepte filtern';
	$texte[] = 'Anwenden';
	$texte[] = 'Filter zurücksetzen';
	$texte[] = 'In dieser Kategorie nicht verwendet';
	$texte[] = 'Zu dieser Auswahl gibt es keine Rezepte.';
	$texte[] = 'In dieser Kategorie gibt es noch keine Rezepte.';
	$texte[] = 'Mehr anzeigen';
	$texte   = array_merge(
		$texte,
		array(
			'Grunddaten',
			'Zutaten & Zubereitung',
			'Details',
			'Gut zu wissen',
			'Merkmale',
			'Tags',
			'Bilder',
			'Bestätigung',
			'Rezept einreichen',
			'Rezept hinzufügen',
			'Mein Konto',
			'Suchen …',
			'Suchen',
			'Suchen nach:',
			'Suche absenden',
			'Suche',
			'Suchergebnisse für „%s“',
			'Rezepte',
			'Seiten & Beiträge',
			'Seite',
			'Beitrag',
			'Keine Rezepte gefunden.',
			'Rezepte, Zutaten, Kategorien, Tags …',
			'Rezepte, Zutaten, Kategorien und Tags durchsuchen',
			'Suche läuft …',
			'1 Rezept gefunden',
			'%d Rezepte gefunden',
			'Keine Seiten oder Beiträge gefunden.',
			'Bitte gib mindestens zwei Zeichen ein.',
			'Leider haben wir zu „%s“ nichts gefunden. Versuche es mit einem anderen Begriff, zum Beispiel einer Zutat.',
			'Rezepttitel',
			'Zubereitungszeit (Minuten)',
			'Kochzeit (Minuten)',
			'Eine Zutat pro Zeile. Eine Zeile, die mit „:“ endet, wird zur Zwischenüberschrift (z. B. „Teig:“). Zutaten sind erforderlich, außer in „Grundlagen & Wissen“.',
			'Pflichtfeld',
			'Wird gesendet…',
			'Dein Rezept wird vor der Veröffentlichung geprüft.',
			'Bitte melde dich an, um ein Rezept einzureichen.',
			'Anmelden',
			'Registrieren',
			'Weiteres Rezept einreichen',
			'Danke! Dein Rezept wurde eingereicht und wird vor der Veröffentlichung geprüft.',
			'Hauptkategorie',
			'Unterkategorie',
			'Hauptbild',
			'Galeriebilder',
			'Deine Website',
			'— keine —',
			'Bitte wählen',
			'Zubereitung',
			'Eine Zutat pro Zeile. Eine Zeile, die mit „:“ endet, wird zur Zwischenüberschrift (z. B. „Teig:“).',
			'JPG, PNG oder WebP, höchstens 5 MB pro Bild, bis zu 5 Galeriebilder.',
			'Ich habe die Fotos selbst aufgenommen oder besitze die Rechte, sie hier veröffentlichen zu lassen.',
			'Ich räume NaPurelOn das unbefristete Recht ein, mein Rezept und meine Bilder zu veröffentlichen und zu bearbeiten.',
			'Datenschutzerklärung',
			'Ich habe die %s gelesen.',
			'Ich habe die %s gelesen und bin mit der Verarbeitung meiner Angaben einverstanden.',
			'Bitte bestätige die Bildrechte.',
			'Bitte bestätige das Nutzungsrecht.',
			'Bitte bestätige die Datenschutzerklärung.',
			'Bitte gib einen Rezepttitel ein.',
			'Der Titel darf höchstens 120 Zeichen lang sein.',
			'Bitte wähle eine gültige Hauptkategorie.',
			'Bitte wähle eine gültige Unterkategorie.',
			'Bitte beschreibe die Zubereitung.',
			'Die Zubereitung darf höchstens 20.000 Zeichen lang sein.',
			'Bitte gib die Zutaten an.',
			'Dieses Feld darf höchstens 200 Zeichen enthalten.',
			'Dieses Feld darf höchstens 5.000 Zeichen enthalten.',
			'Bitte gib eine gültige HTTP- oder HTTPS-URL ein.',
			'Bitte wähle gültige Merkmale für diese Kategorie.',
			'Bitte wähle gültige Rezept-Tags.',
			'Bitte lade ein Hauptbild hoch.',
			'Bitte lade höchstens 5 Galeriebilder hoch.',
			'Die Dateien müssen JPG, PNG oder WebP sein.',
			'Ein Bild darf höchstens 5 MB groß sein.',
			'Ein Bild konnte nicht gelesen werden.',
			'Der Datei-Upload ist fehlgeschlagen.',
			'Die Dateien sind zu groß. Bitte verkleinere die Bilder.',
			'Die Sitzung ist abgelaufen. Bitte lade die Seite neu.',
			'Du hast in der letzten Stunde bereits drei Rezepte eingereicht. Bitte versuche es später erneut.',
			'Die Bilder konnten nicht gespeichert werden.',
			'Das Rezept konnte nicht gespeichert werden.',
			'Zutaten sind erforderlich, außer in „Grundlagen & Wissen“.',
			'Meine Rezepte',
			'Du hast noch keine Rezepte eingereicht.',
			'Rezept',
			'Status',
			'Eingereicht am',
			'Veröffentlicht',
			'Wird geprüft',
			'Geplant',
			'Entwurf',
			'Privat',
			'Hier siehst du deine <a href="%1$s">eingereichten Rezepte</a> und kannst dein <a href="%2$s">Passwort und deine Kontodetails</a> bearbeiten.',
			'Die Registrierung konnte nicht abgeschlossen werden. Bitte versuche es erneut.',
			'Name',
			'E-Mail',
			'Betreff',
			'Nachricht',
			'Nachricht senden',
			'Bitte prüfe die markierten Felder.',
			'Bitte gib deinen Namen ein.',
			'Der Name darf höchstens 100 Zeichen lang sein.',
			'Bitte gib eine gültige E-Mail-Adresse ein.',
			'Der Betreff darf höchstens 150 Zeichen lang sein.',
			'Bitte schreibe eine Nachricht (mindestens 10 Zeichen).',
			'Die Nachricht darf höchstens 5.000 Zeichen lang sein.',
			'Bitte füge höchstens drei Links ein.',
			'Es wurden zu viele Nachrichten gesendet. Bitte versuche es später erneut.',
			'Die Nachricht konnte nicht gesendet werden. Bitte versuche es später erneut.',
			'Danke für deine Nachricht! Wir melden uns so bald wie möglich.',
			'Weitere Nachricht senden',
			'Konto löschen',
			'Wenn du dein Konto löschst:',
			'werden dein Konto und deine Kontodaten (Name, E-Mail-Adresse, Passwort) endgültig gelöscht,',
			'werden deine noch nicht veröffentlichten Rezepte gelöscht,',
			'bleiben deine veröffentlichten Rezepte auf NaPurelOn, jedoch ohne deinen Namen,',
			'werden deine Kommentare anonymisiert.',
			'Das Löschen kann nicht rückgängig gemacht werden.',
			'Ich möchte mein Konto löschen',
			'Aktuelles Passwort zur Bestätigung',
			'Ich habe verstanden, dass mein Konto endgültig gelöscht wird.',
			'Konto endgültig löschen',
			'Dein Konto wurde gelöscht.',
			'Konten mit Verwaltungsrechten können hier nicht gelöscht werden.',
			'Zu viele Versuche. Bitte versuche es in einer Stunde erneut.',
			'Das Passwort ist nicht korrekt.',
			'Bitte bestätige, dass du dein Konto endgültig löschen möchtest.',
			'Dein Konto konnte nicht gelöscht werden. Bitte kontaktiere uns.',
			'Möchtest du dein Konto wirklich löschen?',
			'Ja, weiter',
			'Nein, Konto behalten',
			'Warum möchtest du dein Konto löschen?',
			'Ich nutze NaPurelOn nicht mehr.',
			'Ich habe nicht die Rezepte gefunden, die ich suche.',
			'Die Website ist mir zu kompliziert.',
			'Ich möchte meine Daten hier nicht mehr speichern.',
			'Ich habe ein anderes Konto.',
			'Sonstiges',
			'Magst du uns mehr erzählen? (optional)',
			'Weiter',
			'Zurück',
			'Bitte wähle aus, warum du dein Konto löschen möchtest.',
			'Dein Konto wurde gelöscht',
			'Hallo %s,',
			'dein Konto bei %s wurde auf deinen Wunsch gelöscht.',
			'Falls du das nicht warst, antworte bitte auf diese E-Mail.',
			'Newsletter',
			'Deine E-Mail-Adresse',
			'Abonnieren',
			'Abmelden ist jederzeit möglich.',
			'Die Anmeldung hat nicht geklappt. Bitte versuche es später erneut.',
			'Bitte bestätige deine Newsletter-Anmeldung',
			'Hallo',
			'Du hast dich für den Newsletter von %s angemeldet. Bitte bestätige deine Anmeldung über diesen Link:',
			'Der Link ist 7 Tage gültig. Wenn du dich nicht angemeldet hast, ignoriere diese E-Mail einfach. Du erhältst dann keine weiteren Nachrichten.',
		)
	);

	if ( function_exists( 'napurelon_newsletter_meldungen' ) ) {
		$texte = array_merge( $texte, array_values( napurelon_newsletter_meldungen() ) );
	}

	$wc_datenschutz = get_option( 'woocommerce_registration_privacy_policy_text', '' );
	if ( is_string( $wc_datenschutz ) && '' !== trim( $wc_datenschutz ) ) {
		$texte[] = $wc_datenschutz;
	}

	foreach ( napurelon_get_rezept_fields() as $key => $field ) {
		if ( '_napurelon_interne_notiz' !== $key ) {
			$texte[] = $field['label'];
		}
	}

	return array_values( array_unique( $texte ) );
}

/**
 * Trägt die festen Texte in Polylang ein.
 */
function napurelon_sprache_zeichenketten() {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	foreach ( napurelon_sprache_texte() as $text ) {
		pll_register_string( $text, $text, NAPURELON_SPRACHGRUPPE );
	}
}

add_action( 'init', 'napurelon_sprache_zeichenketten', 20 );

/**
 * Texte des Astra-Suchfelds (Header, Off-Canvas), unabhängig vom Astra-Sprachpaket.
 *
 * @return array<string,string> Astra-Original => deutscher Text.
 */
function napurelon_astra_suchtexte() {
	return array(
		'Search...'     => 'Suchen …',
		'Search'        => 'Suchen',
		'Search for:'   => 'Suchen nach:',
		'Search Submit' => 'Suche absenden',
	);
}

/**
 * Ersetzt die Suchtexte von Astra durch eigene, über Polylang übersetzbare Texte.
 *
 * @param string $uebersetzung Übersetzter Text.
 * @param string $original     Originaltext.
 * @return string
 */
function napurelon_astra_suchtext( $uebersetzung, $original ) {
	$texte = napurelon_astra_suchtexte();

	return isset( $texte[ $original ] ) ? napurelon_text( $texte[ $original ] ) : $uebersetzung;
}
add_filter( 'gettext_astra', 'napurelon_astra_suchtext', 10, 2 );
add_filter( 'gettext_with_context_astra', 'napurelon_astra_suchtext', 10, 2 );
