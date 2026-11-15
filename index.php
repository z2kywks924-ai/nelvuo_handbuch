<?php
declare(strict_types=1);

/*
 * NELVUO Handbuch – statische PHP-Wissensbasis.
 * Neue Themen nur in $pages ergänzen. Jede Seite ist direkt über /<slug> erreichbar.
 */
$pages = [
    'start' => [
        'title' => 'Willkommen bei NELVUO', 'group' => 'Start', 'icon' => '⌂',
        'intro' => 'Dieses Handbuch begleitet Sie freundlich durch den Hotelalltag. Sie müssen nicht alles auf einmal kennen: Beginnen Sie mit dem Bereich, den Sie gerade brauchen.',
        'steps' => [
            ['title'=>'So finden Sie sich zurecht', 'text'=>'Links stehen die Arbeitsbereiche. Oben rechts sehen Sie Ihren Namen, Ihre Rolle und die Hilfe. Mit der vierstelligen persönlichen PIN melden Sie sich sicher an.'],
            ['title'=>'Im Alltag starten', 'text'=>'Für Anreisen, Abreisen und Zimmerbelegung öffnen Sie Betrieb. Für eine einzelne Reservierung öffnen Sie die Buchungsakte.'],
            ['title'=>'Hilfe holen', 'text'=>'Das Fragezeichen öffnet die Hilfe zur aktuellen Seite. Mike, der digitale Assistent, erklärt Begriffe in einfachen Worten und zeigt passende nächste Schritte.'],
        ],
        'tips' => ['Arbeiten Sie immer mit Ihrer persönlichen PIN. So bleibt nachvollziehbar, wer etwas erledigt hat.', 'Änderungen an Rechnungen, Kasse und Buchungen werden in der Historie dokumentiert.'],
    ],
    'schnellstart' => [
        'title'=>'Schnellstart für die Rezeption', 'group'=>'Start', 'icon'=>'⚡',
        'intro'=>'In wenigen Minuten sehen Sie, was heute wichtig ist: Anreisen, Abreisen, freie Zimmer und offene Aufgaben.',
        'steps'=>[
            ['title'=>'1. Anmelden','text'=>'Wählen Sie Ihren Namen und geben Sie Ihre vierstellige PIN ein.'],
            ['title'=>'2. Betrieb öffnen','text'=>'Im Buchungsplan sehen Sie Zimmer, Belegung und den heutigen Tag auf einen Blick.'],
            ['title'=>'3. Tagesliste prüfen','text'=>'Öffnen Sie Anreisen und Abreisen. Notieren Sie Besonderheiten direkt in der Buchungsakte.'],
            ['title'=>'4. Offene Aufgaben erledigen','text'=>'Prüfen Sie Housekeeping, Frühstück, Nachrichten und Zahlungen.'],
        ],
        'tips'=>['Wenn Sie unsicher sind, öffnen Sie die Buchungsakte statt Daten an mehreren Stellen zu ändern.'],
    ],
    'betrieb' => [
        'title'=>'Betrieb und Buchungsplan', 'group'=>'Tagesgeschäft', 'icon'=>'▦',
        'intro'=>'Der Buchungsplan ist Ihre zentrale Arbeitsfläche. Jede Zeile steht für ein Zimmer, jeder Balken für einen Aufenthalt.',
        'steps'=>[
            ['title'=>'Zeitraum wählen','text'=>'Wählen Sie die 8-Tage- oder 22-Tage-Ansicht. Der Plan beginnt immer am Vortag und enthält den heutigen Tag. Horizontal und vertikal können Sie bequem scrollen.'],
            ['title'=>'Balken lesen','text'=>'Im Belegungsbalken stehen Zimmernummer, Gastname und Rate. Farben zeigen den Status, etwa bestätigt, Anreise oder Abreise.'],
            ['title'=>'Buchung öffnen','text'=>'Klicken Sie auf einen Balken, um die Buchungsakte zu öffnen. Hier ändern Sie nur das, was wirklich geändert werden soll.'],
            ['title'=>'Zimmer wechseln','text'=>'Ziehen Sie eine Buchung nur dann in ein anderes Zimmer, wenn dieses im gesamten Zeitraum frei und passend ist. NELVUO prüft dies vor dem Speichern.'],
        ],
        'tips'=>['Die Symbole hinter der Zimmernummer zeigen Ausstattung wie Balkon oder Badewanne.', 'Nutzen Sie den zweiten Bildschirm für den Buchungsplan, wenn die Rezeption damit arbeitet.'],
    ],
    'buchungsakte' => [
        'title'=>'Buchungsakte und Historie', 'group'=>'Tagesgeschäft', 'icon'=>'▤',
        'intro'=>'Die Buchungsakte ist der eine verlässliche Ort für einen Aufenthalt – vom ersten Kontakt bis zur Rechnung.',
        'steps'=>[
            ['title'=>'Stammdaten prüfen','text'=>'Kontrollieren Sie Gast, An- und Abreise, Zimmer, Personen, Rate und Zahlungsart. Bestehende Gäste können Sie aus der Kundenkartei übernehmen.'],
            ['title'=>'Leistungen bearbeiten','text'=>'Frühstück, Zusatzleistungen, Roomservice und Rezeptionsverkauf werden als einzelne Leistungen geführt. Prüfen Sie Menge, Datum und Mehrwertsteuer.'],
            ['title'=>'Kommunikation ansehen','text'=>'Angebote, Buchungsbestätigungen und eingegangene E-Mails sind mit der Buchung verknüpft.'],
            ['title'=>'Historie lesen','text'=>'Die Historie zeigt verständlich, wer wann was geändert hat. Sie ist zum Nachvollziehen da und wird nicht nachträglich verändert.'],
        ],
        'tips'=>['Eine Rechnungsanschrift können Sie vor Rechnungsfreigabe korrigieren. Inhaltliche Rechnungsänderungen erfolgen über Storno und Neurechnung.'],
    ],
    'gaeste' => [
        'title'=>'Gäste und Kundenkartei', 'group'=>'Gäste & Verkauf', 'icon'=>'☺',
        'intro'=>'Die Kundenkartei spart Zeit und macht den Aufenthalt persönlicher – ohne unnötige Daten zu sammeln.',
        'steps'=>[
            ['title'=>'Gast suchen','text'=>'Suchen Sie nach Name, E-Mail, Telefon oder Ort. Vor dem Anlegen eines neuen Gasts prüfen Sie immer zuerst, ob der Gast schon vorhanden ist.'],
            ['title'=>'Neue Gäste anlegen','text'=>'Tragen Sie Anschrift, PLZ und Ort ein. NELVUO unterstützt bei der Ortszuordnung. Geburtsdatum und Vorlieben sind freiwillig und nur für berechtigte Personen sichtbar.'],
            ['title'=>'Historie nutzen','text'=>'In der Kundenkarte sehen Sie frühere Aufenthalte, das zuletzt belegte Zimmer, Wünsche und offene Vorgänge.'],
        ],
        'tips'=>['Speichern Sie Vorlieben nur, wenn sie wirklich für den Aufenthalt hilfreich sind und datenschutzrechtlich zulässig erhoben wurden.'],
    ],
    'anreise-abreise' => [
        'title'=>'Anreise, Aufenthalt und Abreise', 'group'=>'Tagesgeschäft', 'icon'=>'↔',
        'intro'=>'Diese Ansicht hilft Ihnen, Gäste freundlich und zügig durch An- und Abreise zu begleiten.',
        'steps'=>[
            ['title'=>'Anreise vorbereiten','text'=>'Prüfen Sie Zimmerstatus, Meldedaten, Zahlungsmethode, besondere Wünsche und ob der Schlüssel bereitliegt.'],
            ['title'=>'Check-in durchführen','text'=>'Öffnen Sie die Buchungsakte, bestätigen Sie die Anreise und ergänzen Sie nur geprüfte Daten.'],
            ['title'=>'Während des Aufenthalts','text'=>'Buchen Sie Leistungen zeitnah auf das Gästekonto. Das verhindert vergessene Positionen bei der Abreise.'],
            ['title'=>'Check-out','text'=>'Prüfen Sie alle Leistungen, Zahlungen und die Rechnungsadresse. Danach erstellen Sie die Rechnung oder den Kassenbeleg.'],
        ],
        'tips'=>['Bei einer unklaren Zahlung nicht raten: markieren Sie den Vorgang und holen Sie die zuständige Person hinzu.'],
    ],
    'fruehstueck' => [
        'title'=>'Frühstück', 'group'=>'Tagesgeschäft', 'icon'=>'☕',
        'intro'=>'Die Frühstücksseite zeigt, wer heute zum Frühstück erwartet wird – sauber getrennt nach Zimmer, Personen und Hinweisen.',
        'steps'=>[
            ['title'=>'Liste öffnen','text'=>'Wählen Sie den gewünschten Tag. Prüfen Sie Zimmer, Personenzahl und besondere Hinweise.'],
            ['title'=>'Frühstück aufbuchen','text'=>'Bei einer Zimmerbuchung wird Frühstück als Leistung auf das Gästekonto gebucht. Bei externen Gästen kassieren Sie direkt bar oder mit Karte.'],
            ['title'=>'Änderungen erfassen','text'=>'Korrigieren Sie fehlende oder zusätzliche Personen am selben Tag. Die Buchungsakte hält die Änderung fest.'],
        ],
        'tips'=>['Frühstück und Getränke können unterschiedliche Mehrwertsteuersätze haben. Ändern Sie diese Zuordnung nur in der Konfiguration.'],
    ],
    'housekeeping' => [
        'title'=>'Housekeeping und Zimmerstatus', 'group'=>'Tagesgeschäft', 'icon'=>'♧',
        'intro'=>'Housekeeping arbeitet auf einer eigenen, einfachen Seite. So bleiben Rezeption und Reinigung gut abgestimmt.',
        'steps'=>[
            ['title'=>'Zimmerliste ansehen','text'=>'Die Liste zeigt Abreisen, Bleiber und freie Zimmer. Filtern Sie bei Bedarf nach Etage oder Haus.'],
            ['title'=>'Status melden','text'=>'Markieren Sie ein Zimmer erst als sauber, wenn es vollständig geprüft ist. Mängel erfassen Sie direkt mit einer kurzen Beschreibung.'],
            ['title'=>'Probleme weitergeben','text'=>'Dringende Störungen gehen an Hausmeister oder Verwaltung. Die Rückmeldung bleibt am Zimmer nachvollziehbar.'],
        ],
        'tips'=>['Ein Zimmer erst nach bestätigtem Status als bezugsfertig behandeln.'],
    ],
    'roomservice' => [
        'title'=>'Roomservice', 'group'=>'Tagesgeschäft', 'icon'=>'⌑',
        'intro'=>'Roomservice erfasst Leistungen direkt dort, wo sie entstehen. Das spart Zettel und vermeidet Nachfragen an der Rezeption.',
        'steps'=>[
            ['title'=>'Mit PIN anmelden','text'=>'Mitarbeitende melden sich mit der persönlichen vierstelligen PIN an.'],
            ['title'=>'Zimmer wählen','text'=>'Wählen Sie das Zimmer und prüfen Sie den Gastnamen vor dem Buchen.'],
            ['title'=>'Leistung buchen','text'=>'Artikel, Menge und gegebenenfalls Hinweis auswählen. Die Leistung erscheint sofort auf dem Gästekonto.'],
        ],
        'tips'=>['Bei falscher Buchung nicht einfach eine Gegenbuchung erfinden: nutzen Sie die vorgesehene Korrektur mit Begründung.'],
    ],
    'rezeption-verkauf' => [
        'title'=>'Rezeptionsverkauf und Kasse', 'group'=>'Gäste & Verkauf', 'icon'=>'€',
        'intro'=>'Hier verkaufen Sie Artikel und Leistungen wie Bademantel, Frühstück oder Gutscheine – aufs Zimmer oder direkt bezahlt.',
        'steps'=>[
            ['title'=>'Artikel wählen','text'=>'Wählen Sie Produkt oder Leistung. Preis und Steuer kommen aus der Artikelkonfiguration.'],
            ['title'=>'Zahlungsweg festlegen','text'=>'Bei Hotelgästen wählen Sie „aufs Zimmer“. Externe Gäste zahlen direkt bar oder mit Karte.'],
            ['title'=>'Beleg ausgeben','text'=>'Nach Abschluss wird der Beleg erzeugt. Beim angeschlossenen Bondrucker wird der Bon ohne zusätzliche Nachfrage gedruckt.'],
        ],
        'tips'=>['Barverkauf und Zimmerbuchung niemals vertauschen: das beeinflusst Kasse, Forderung und Rechnung.'],
    ],
    'kasse-tse' => [
        'title'=>'Kasse, Bon und TSE', 'group'=>'Büro', 'icon'=>'▣',
        'intro'=>'Die Kasse ist für bar und Karte. Fiskalische Vorgänge werden nachvollziehbar geführt; für den rechtssicheren Betrieb ist eine korrekt eingerichtete TSE nötig.',
        'steps'=>[
            ['title'=>'Vor Verkauf prüfen','text'=>'Kontrollieren Sie Kassenstatus, Drucker und TSE-Status. Bei einer Störung folgen Sie dem angezeigten Ausfallverfahren.'],
            ['title'=>'Verkauf abschließen','text'=>'Zahlungsart wählen, Betrag prüfen und Beleg ausgeben. Stornos erfolgen immer über die vorgesehene Stornofunktion.'],
            ['title'=>'Nachschau und Export','text'=>'Kassenberichte, DSFinV-K- und Prüfexporte gehören in den Bereich Kasse & Nachschau. Zugriff nur für berechtigte Personen.'],
        ],
        'tips'=>['NELVUO unterstützt Prozesse und Dokumentation. Steuerliche und fiskalische Verantwortung bleibt beim Betrieb und seinen Fachleuten.'],
    ],
    'rechnungen' => [
        'title'=>'Rechnungen, Storno und Versand', 'group'=>'Büro', 'icon'=>'▧',
        'intro'=>'Rechnungen werden aus geprüften Leistungen erstellt. Nach dem Freigeben bleibt der Inhalt nachvollziehbar dokumentiert.',
        'steps'=>[
            ['title'=>'Entwurf prüfen','text'=>'Kontrollieren Sie Empfänger, Aufenthaltsdaten, Leistungen, Steueraufteilung, Zahlungen und Rechnungsnummer.'],
            ['title'=>'Rechnung erzeugen','text'=>'Drucken Sie die Rechnung oder senden Sie sie per E-Mail. Wenn konfiguriert, erstellt NELVUO zusätzlich ZUGFeRD- oder XRechnung-Daten.'],
            ['title'=>'Rechnung berichtigen','text'=>'Eine inhaltliche Änderung erfolgt über Storno der alten Rechnung und eine neue Rechnung. Die Verbindung bleibt in der Historie sichtbar.'],
            ['title'=>'Anschrift ändern','text'=>'Eine reine Anschriftskorrektur ist nur im dafür vorgesehenen Verfahren möglich. Prüfen Sie vorher, ob steuerlich eine Berichtigung erforderlich ist.'],
        ],
        'tips'=>['Rechnungen nicht löschen. Fragen Sie bei Unsicherheit die Buchhaltung oder Steuerberatung.'],
    ],
    'preise' => [
        'title'=>'Raten, Preise und Leistungen', 'group'=>'Administration', 'icon'=>'≋',
        'intro'=>'Raten bestimmen den Zimmerpreis. Leistungen ergänzen den Aufenthalt, zum Beispiel Frühstück, Kurtaxe oder Wellness.',
        'steps'=>[
            ['title'=>'Rate anlegen','text'=>'Vergeben Sie einen verständlichen Namen, Gültigkeit, Zimmerkategorie, Belegung und Preis. Legen Sie fest, ob sie online buchbar ist.'],
            ['title'=>'Frühstück und Extras','text'=>'Konfigurieren Sie Zuschläge pro Person und Nacht oder pro Zimmer und Nacht. Hinterlegen Sie den korrekten Steuersatz.'],
            ['title'=>'Tagespreise','text'=>'Für Feiertage, Wochenenden oder Aktionen setzen Sie zeitlich begrenzte Preise und Verkaufsregeln.'],
            ['title'=>'Externe Portale','text'=>'Freigegebene Raten können je Portal einen eigenen Aufschlag erhalten. Prüfen Sie die Preisvorschau vor dem Senden.'],
        ],
        'tips'=>['Ändern Sie Steuerlogik nicht rückwirkend an bereits abgerechneten Leistungen.'],
    ],
    'zimmer' => [
        'title'=>'Haus, Zimmer und Ausstattung', 'group'=>'Administration', 'icon'=>'⌂',
        'intro'=>'Hier pflegen Sie die Grundlage für Buchungsplan, Preise, Housekeeping und Vertrieb.',
        'steps'=>[
            ['title'=>'Zimmer anlegen','text'=>'Erfassen Sie Nummer, Kategorie, Etage, Größe in m², Betten und maximale Personen.'],
            ['title'=>'Ausstattung pflegen','text'=>'Balkon, Badewanne und weitere Merkmale helfen bei der Beratung und werden im Buchungsplan als Symbol angezeigt.'],
            ['title'=>'Zimmer sperren','text'=>'Für Reparaturen oder Eigenbedarf sperren Sie das Zimmer mit Zeitraum und Begründung.'],
        ],
        'tips'=>['Die Zimmernummer sollte eindeutig sein und nach dem Start nur in Ausnahmefällen geändert werden.'],
    ],
    'mail' => [
        'title'=>'Mail, Vorlagen und Automailing', 'group'=>'Gäste & Verkauf', 'icon'=>'✉',
        'intro'=>'NELVUO bündelt Kommunikation zur Buchung. Vorlagen helfen, freundlich und zuverlässig zu antworten.',
        'steps'=>[
            ['title'=>'Posteingang zuordnen','text'=>'Ordnen Sie eine Nachricht der passenden Buchung zu. Die KI kann Vorschläge machen; die Entscheidung bleibt bei Ihnen.'],
            ['title'=>'Vorlagen verwenden','text'=>'Nutzen Sie Angebot, Buchungsbestätigung, Anreisehinweise und Dank. Platzhalter werden mit Buchungsdaten gefüllt.'],
            ['title'=>'Automails planen','text'=>'Legen Sie Zeitpunkt, Zielgruppe und Vorlage fest. Testen Sie neue Vorlagen zuerst an sich selbst.'],
            ['title'=>'Versand prüfen','text'=>'Im Kommunikationsverlauf sehen Sie, was versendet wurde und ob eine Zustellung dokumentiert ist.'],
        ],
        'tips'=>['Kontrollieren Sie bei neuen Vorlagen immer Anrede, Datum, Sprache und Empfänger.'],
    ],
    'onlinebuchung' => [
        'title'=>'Eigene Onlinebuchung und WordPress', 'group'=>'Schnittstellen', 'icon'=>'⌁',
        'intro'=>'Das NELVUO-Buchungsformular zeigt Verfügbarkeit und Bruttopreise auf Ihrer Website und legt unverbindliche Anfragen direkt in NELVUO an.',
        'steps'=>[
            ['title'=>'Formular einbinden','text'=>'Das WordPress-Plugin nutzt einen eigenen Website-Schlüssel. Die Adresse von NELVUO wird ohne /app eingetragen.'],
            ['title'=>'Anfragen bearbeiten','text'=>'Online-Anfragen erscheinen im Betrieb unter offenen Anfragen. Erst die Übernahme durch die Rezeption macht daraus eine feste Buchung.'],
            ['title'=>'Fasten und Gruppen','text'=>'Für Fastenkuren und Gruppen stehen eigene Formulare bereit. Prüfen Sie deren Texte und Raten getrennt.'],
        ],
        'tips'=>['Nach Änderungen immer die öffentliche Seite testen, nicht nur den WordPress-Editor.'],
    ],
    'channelmanager' => [
        'title'=>'Channel-Manager und Portale', 'group'=>'Schnittstellen', 'icon'=>'⇄',
        'intro'=>'Channex verbindet NELVUO mit Portalen. Es sendet Verfügbarkeit, Preise und Regeln und übernimmt neue Buchungen sowie Stornos.',
        'steps'=>[
            ['title'=>'Vorher im Portal vorbereiten','text'=>'Zimmer und Raten werden zuerst im jeweiligen Portal angelegt. Dort wird Channex als Channel-Manager ausgewählt.'],
            ['title'=>'Portal verbinden','text'=>'In NELVUO hinterlegen Sie die Hotel-ID und wählen die Raten, die an Channex gehen sollen.'],
            ['title'=>'Zuordnen','text'=>'In Channex ordnen Sie jeden Portal-Zimmertyp und jede Portal-Rate genau einer NELVUO-Kategorie bzw. Rate zu.'],
            ['title'=>'Kontrolliert einschalten','text'=>'Prüfen Sie erst Preise und Verfügbarkeit im Portal. Ein Portal darf immer nur an einem führenden System hängen.'],
        ],
        'tips'=>['Bei parallelem Betrieb mit Ihrem derzeitigen Buchungssystem bleibt die Richtung zunächst kontrolliert und eindeutig. Keine doppelte Booking.com-Anbindung aktivieren.'],
    ],
    'buchhaltung' => [
        'title'=>'Buchhaltung, DATEV und Lexware', 'group'=>'Büro', 'icon'=>'▤',
        'intro'=>'NELVUO bereitet Ihre Buchungen nachvollziehbar für Buchhaltung und Steuerberatung vor.',
        'steps'=>[
            ['title'=>'Konten zuordnen','text'=>'Ordnen Sie Raten, Artikel und Zahlungsarten den passenden Erlös- und Zahlungskonten zu.'],
            ['title'=>'DATEV exportieren','text'=>'Erzeugen Sie den Export für den abgestimmten Zeitraum und übergeben Sie ihn an Steuerberatung oder Buchhaltung.'],
            ['title'=>'Lexware Office','text'=>'Je nach Einstellung erstellt NELVUO Rechnungen intern oder über Lexware Office. Die Lexware-Software selbst ist nicht Bestandteil von NELVUO.'],
            ['title'=>'Abstimmen','text'=>'Vergleichen Sie offene Posten, Zahlungen und Exporte regelmäßig. Unklare Differenzen zuerst dokumentieren, dann korrigieren.'],
        ],
        'tips'=>['Die richtige Kontenzuordnung wird gemeinsam mit Ihrer Buchhaltung eingerichtet und danach nur bewusst geändert.'],
    ],
    'benutzer' => [
        'title'=>'Personal, Rechte und Sicherheit', 'group'=>'Administration', 'icon'=>'♙',
        'intro'=>'Jede Person arbeitet mit eigener PIN und passenden Rechten. Das schützt Gäste, Kasse und Mitarbeitende.',
        'steps'=>[
            ['title'=>'Mitarbeitende anlegen','text'=>'Name, Bereich und Rolle erfassen. Die PIN wird persönlich vergeben und nicht geteilt.'],
            ['title'=>'Rollen wählen','text'=>'Rezeption, Frühstück, Roomservice, Housekeeping, Verwaltung und Administration sehen nur, was sie für ihre Aufgabe brauchen.'],
            ['title'=>'Rechte überprüfen','text'=>'Prüfen Sie Rechte bei Aufgabenwechsel oder Austritt sofort. Sperren Sie nicht mehr benötigte Zugänge.'],
        ],
        'tips'=>['Die Administration sollte nur wenige, vertrauenswürdige Personen erhalten.'],
    ],
    'schnittstellen' => [
        'title'=>'Schnittstellen, API und Lizenz', 'group'=>'Schnittstellen', 'icon'=>'⌘',
        'intro'=>'Schnittstellen verbinden NELVUO kontrolliert mit anderen Systemen. Jede Verbindung braucht einen klaren Zweck und passende Berechtigungen.',
        'steps'=>[
            ['title'=>'API-Schlüssel verwalten','text'=>'Erstellen Sie Schlüssel nur für konkrete Anwendungen und speichern Sie sie sicher. Ein neuer Schlüssel kann einen alten ungültig machen.'],
            ['title'=>'Partner-API','text'=>'Externe Tools erhalten nur die Daten und Funktionen, die für ihre Aufgabe freigegeben sind.'],
            ['title'=>'Lizenzserver','text'=>'Der NHZ-Lizenzserver verwaltet Lizenz, Module und bereitgestellte Dokumente. Prüfen Sie dort den Modulstatus.'],
            ['title'=>'Datenübernahme aus Ihrem derzeitigen Buchungssystem','text'=>'Die Übernahme erfolgt schrittweise und zunächst nur lesend. Jeder Import wird kontrolliert, bevor weitere Daten folgen.'],
        ],
        'tips'=>['Teilen Sie API-Schlüssel nie per E-Mail, Chat oder Screenshot.'],
    ],
    'verwaltung' => [
        'title'=>'Administration und System', 'group'=>'Administration', 'icon'=>'⚙',
        'intro'=>'In der Administration richten Sie das Haus ein. Nehmen Sie Änderungen ruhig und einzeln vor – vieles wirkt sich auf Rechnungen, Portale oder Formulare aus.',
        'steps'=>[
            ['title'=>'Unternehmensdaten','text'=>'Name, Anschrift, Steuerangaben, Bankdaten und Rechnungsfuß werden hier gepflegt.'],
            ['title'=>'Betriebsmodus','text'=>'Wählen Sie Hotel/Pension, Ferienwohnungen oder mehrere Objekte. Begriffe und Ansichten passen sich daran an.'],
            ['title'=>'Updates','text'=>'Prüfen Sie Version, Änderungsübersicht und Sicherung. Installieren Sie Updates geplant und nachvollziehbar.'],
            ['title'=>'Technische Einstellungen','text'=>'E-Mail, Drucker, Schnittstellen und Zweitmonitor werden nur von berechtigten Personen eingerichtet.'],
        ],
        'tips'=>['Vor größeren Änderungen erst prüfen, dann speichern und anschließend die betroffene Funktion testen.'],
    ],
    'hilfe' => [
        'title'=>'Hilfe, Probleme und Support', 'group'=>'Hilfe', 'icon'=>'?',
        'intro'=>'Probleme sind lösbar. Wichtig ist, ruhig zu bleiben und die Meldung genau festzuhalten.',
        'steps'=>[
            ['title'=>'Meldung lesen','text'=>'Notieren Sie Wortlaut, Zeitpunkt und die letzte Aktion. Machen Sie bei Bedarf einen Screenshot ohne sensible Gastdaten.'],
            ['title'=>'Nicht mehrfach klicken','text'=>'Warten Sie nach Speichern, Senden oder Stornieren auf die Rückmeldung. So vermeiden Sie doppelte Vorgänge.'],
            ['title'=>'Kontext-Hilfe öffnen','text'=>'Das Fragezeichen erklärt die aktuelle Seite. Mike kann Begriffe und übliche Abläufe verständlich erklären.'],
            ['title'=>'Support kontaktieren','text'=>'Bei technischen Problemen nennen Sie Version, Bereich und Fehlermeldung. Bei steuerlichen Fragen wenden Sie sich an Ihre Fachleute.'],
        ],
        'tips'=>['Senden Sie niemals PINs, API-Schlüssel oder Zahlungsdaten an den Support.'],
    ],
];

$requested = trim((string)($_GET['seite'] ?? ''));
if ($requested === '') {
    $path = trim((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $requested = $path !== '' ? basename($path) : 'start';
}
$slug = array_key_exists($requested, $pages) ? $requested : 'start';
$page = $pages[$slug];
$groups = [];
foreach ($pages as $key => $item) { $groups[$item['group']][$key] = $item; }

function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
function url_for(string $slug): string { return $slug === 'start' ? '/' : '/'.rawurlencode($slug); }
?><!doctype html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($page['title'])?> · NELVUO Handbuch</title><meta name="description" content="Das einfache Online-Handbuch für NELVUO."><link rel="stylesheet" href="/style.css">
</head><body>
<header><a class="brand" href="/"><span>N</span><strong>NELVUO</strong><em>Handbuch</em></a><form method="get" action="/" class="search"><input name="suche" id="suche" placeholder="Thema suchen, z. B. Rechnung" autocomplete="off"><button aria-label="Thema finden">⌕ <b>Finden</b></button></form><a class="help-link" href="/hilfe">? <span>Hilfe</span></a></header>
<div class="layout"><aside><p class="aside-title">Handbuch</p><?php foreach($groups as $group=>$items): ?><section><h2><?=h($group)?></h2><?php foreach($items as $key=>$item): ?><a class="<?= $key===$slug?'active':'' ?>" href="<?=h(url_for($key))?>"><span><?=h($item['icon'])?></span><?=h($item['title'])?></a><?php endforeach; ?></section><?php endforeach; ?></aside>
<main><nav class="crumb"><a href="/">Handbuch</a><span>›</span><span><?=h($page['group'])?></span></nav><article><div class="hero"><div class="hero-icon"><?=h($page['icon'])?></div><div><p><?=h($page['group'])?></p><h1><?=h($page['title'])?></h1><div class="version">Gültig für NELVUO Beta · Stand 15. November 2026</div></div></div><p class="lead"><?=h($page['intro'])?></p>
<section class="demo-callout" aria-label="NELVUO-Demo"><div class="demo-mark">▦</div><div><p>Interaktive Ansicht</p><h2>Direkt in der NELVUO-Demo ausprobieren</h2><span>Mit Beispieldaten können Sie die beschriebene Funktion selbst ansehen – ganz ohne etwas am eigenen Haus zu verändern.</span></div><a href="https://demo.nelvuo.de/app/index.html" target="_blank" rel="noopener">Demo öffnen <b>↗</b></a></section>
<h2>So gehen Sie vor</h2><ol class="steps"><?php foreach($page['steps'] as $step): ?><li><strong><?=h($step['title'])?></strong><p><?=h($step['text'])?></p></li><?php endforeach; ?></ol>
<?php if(!empty($page['tips'])): ?><aside class="tip"><strong>Gut zu wissen</strong><?php foreach($page['tips'] as $tip): ?><p><?=h($tip)?></p><?php endforeach; ?></aside><?php endif; ?>
<div class="next"><span>Sie sind fertig?</span><a href="/schnellstart">Zurück zum Schnellstart</a><a href="/hilfe">Hilfe bei einem Problem</a></div></article>
<section class="cards"><h2>Direkt zu häufigen Themen</h2><div><?php foreach(['betrieb','buchungsakte','rechnungen','channelmanager','verwaltung','hilfe'] as $key): ?><a href="<?=h(url_for($key))?>"><span><?=h($pages[$key]['icon'])?></span><strong><?=h($pages[$key]['title'])?></strong><small><?=h($pages[$key]['intro'])?></small></a><?php endforeach; ?></div></section></main></div>
<footer>NELVUO made by NHZ · Dieses Handbuch ergänzt die individuelle Einrichtung Ihres Hauses.</footer>
<script>const q=document.getElementById('suche'), pages=<?=json_encode(array_map(fn($p)=>['t'=>$p['title'].' '.$p['intro'].' '.implode(' ',array_column($p['steps'],'text'))],$pages),JSON_UNESCAPED_UNICODE)?>;q?.addEventListener('input',()=>{const x=q.value.toLowerCase().trim();if(x.length<3)return;for(const [key,p]of Object.entries(pages)){if(p.t.toLowerCase().includes(x)){location.href='/'+key;break}}});</script>
</body></html>
