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
            ['id'=>'personalwechsel', 'title'=>'5. Abmelden bei Personalwechsel','text'=>'Bei Schichtwechsel oder wenn jemand anderes an den Rezeptions-PC geht: unten in der Seitenleiste, direkt unter Ihrem Namen, auf den roten Knopf „Abmelden“ klicken (in der einfachen Ansicht oben rechts). NELVUO zeigt sofort die Anmeldung; die nächste Person wählt ihren Namen und gibt ihre eigene PIN ein. Ist noch eine Buchungsakte offen, fragt NELVUO vorher nach. Ein offenes Fenster „Zweiter Bildschirm“ schließt mit. An der Kasse gilt weiter „Bediener wechseln“.'],
        ],
        'tips'=>['Wenn Sie unsicher sind, öffnen Sie die Buchungsakte statt Daten an mehreren Stellen zu ändern.'],
    ],
    'einfache-ansicht' => [
        'title'=>'Einfache Ansicht', 'group'=>'Start', 'icon'=>'▢',
        'intro'=>'Die einfache Ansicht ist eine aufgeräumte Startseite für die Rezeption: wenige große Kacheln, große Schrift und große Knöpfe. Welche Kacheln erscheinen, legt die Administration je Benutzergruppe fest.',
        'steps'=>[
            ['id'=>'kacheln', 'title'=>'Die Kacheln', 'text'=>'Anreisen heute, Abreisen heute, Gäste im Haus, Neue Buchung, Belegungsplan, Tagespreise, Kasse, Frühstück, Zimmer & Reinigung und Tageswechsel. Die Zahl auf einer Kachel zeigt, was noch offen ist. „Tagespreise“ hat jede Person, sie lässt sich nicht abwählen.'],
            ['id'=>'sprungleiste', 'title'=>'Zwischen den Kacheln springen', 'text'=>'Ist eine Kachel geöffnet, stehen alle Kacheln als kleine Knöpfe oben in einer Leiste. Ein Klick springt direkt zur nächsten Ansicht, z. B. von „Anreisen heute“ zu „Tagespreise“, ohne Umweg über die Startseite. Die Leiste bleibt beim Blättern oben stehen und erscheint auch auf Tageslisten, E-Mail, Unser Gast und Rezeptionsverkauf. „⌂ Start“ führt zu den großen Kacheln.'],
            ['id'=>'vollansicht', 'title'=>'Zur Vollansicht wechseln', 'text'=>'Wer es darf, kommt über den Knopf „Vollansicht“ zu allen Bereichen. „Einfache Ansicht“ führt zurück; die Wahl gilt bis zum Abmelden.'],
            ['id'=>'abmelden', 'title'=>'Abmelden bei Personalwechsel', 'text'=>'Oben rechts steht der rote Knopf „Abmelden“. Ein Klick beendet Ihre Anmeldung und zeigt die PIN-Anmeldung für die nächste Person.'],
            ['id'=>'sprache', 'title'=>'Sprache wählen', 'text'=>'Der Sprachknopf oben (z. B. 🌐 DE) bietet Deutsch, Englisch, Polnisch, Russisch, Kroatisch und Bosnisch. Die Wahl gilt für Ihren Benutzer an jedem Arbeitsplatz.'],
        ],
        'tips'=>['„⌂ Start“ in der Leiste oder „Startseite“ oben führt immer zu den Kacheln zurück.'],
    ],
    'betrieb' => [
        'title'=>'Betrieb und Buchungsplan', 'group'=>'Tagesgeschäft', 'icon'=>'▦',
        'intro'=>'Der Buchungsplan ist Ihre zentrale Arbeitsfläche. Jede Zeile steht für ein Zimmer, jeder Balken für einen Aufenthalt.',
        'steps'=>[
            ['title'=>'Zeitraum wählen','text'=>'Wählen Sie die 8-Tage- oder 22-Tage-Ansicht. Der Plan beginnt immer am Vortag und enthält den heutigen Tag. Horizontal und vertikal können Sie bequem scrollen.'],
            ['id'=>'schnellansichten', 'title'=>'Schnellansichten auf- und zuklappen','text'=>'Links neben dem Plan liegen die Schnellansichten (Alle Zimmer, Heute Anreisen, Heute Abreisen, Housekeeping, Ressourcen und die Kategorien). Ist die Leiste eingeklappt, steht ganz links der Reiter „» Schnellansichten“ – ein Klick klappt sie auf. Mit „«“ oben in der Leiste klappen Sie sie wieder ein.'],
            ['title'=>'Balken lesen','text'=>'Im Belegungsbalken stehen Zimmernummer, Gastname und Rate. Farben zeigen den Status, etwa bestätigt, Anreise oder Abreise.'],
            ['id'=>'diagonal', 'title'=>'An- und Abreise diagonal','text'=>'Seit beta.382 deckt ein Balken An- und Abreisetag schräg ab, wie im klassischen Hotelplan: am Anreisetag ein Dreieck unten rechts, am Abreisetag ein Dreieck oben links. Am Wechseltag teilen sich abreisender und anreisender Gast die Zelle entlang der Diagonale. Die Farben bleiben gleich; jede Schräge hat seit beta.396 eine feine dunkle Kante mit Licht- bzw. Schattenkante, damit sich beide Gäste klar abheben. Der Knopf „An-/Abreise diagonal: an“ vorn in der Legende unter dem Plan schaltet auf die bisherigen geraden Balken um; die Einstellung gilt für diesen Arbeitsplatz. Zum Verlängern oder Verkürzen an der Schräge ziehen, zum Verschieben in der Mitte.'],
            ['id'=>'gast-suchen', 'title'=>'Gast suchen','text'=>'Im Feld „Gast suchen …“ links über dem Plan den Namen eintippen (ab 2 Zeichen). NELVUO sucht in allen Buchungen, auch vergangenen, künftigen und stornierten: Gastname, zweiter Gast, buchende Firma und Buchungsnummer des Portals, dazu die gestrichelten Ibelsa-Einträge. Die Treffer stehen als Liste mit Name, Zeitraum, Zimmer und Stand, Gäste im Haus zuerst. Ein Klick (oder Enter) öffnet die Buchungsakte, „im Plan“ springt im Plan zur Anreise und markiert die Buchung. Gilt auch in der einfachen Rezeptionsansicht.'],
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
    'reservierung' => [
        'title'=>'Reservierung und Anfragen', 'group'=>'Tagesgeschäft', 'icon'=>'✎',
        'intro'=>'Unter Betrieb › Reservierung & Anfragen legen Sie neue Buchungen an, übernehmen Anfragen von der Website und verwalten befristete Optionen.',
        'steps'=>[
            ['id'=>'neu', 'title'=>'Neue Reservierung anlegen', 'text'=>'Tippen Sie den Nachnamen ein. Schon ab zwei Buchstaben schlägt NELVUO vorhandene Gäste mit Ort und letztem Aufenthalt vor. Ein Klick übernimmt die Angaben. Nach einer vollständigen Postleitzahl ergänzt NELVUO den Ort von selbst.'],
            ['id'=>'aufenthalt', 'title'=>'Aufenthalt festlegen', 'text'=>'Wählen Sie Anreise, Abreise, Zimmerkategorie, Rate und Zimmer. Ein Arrangement setzt Kategorie, Rate und Abreise selbst. Der Preis ist immer brutto: Preis der Rate, pro Nacht oder gesamt für den Aufenthalt.'],
            ['id'=>'anfragen', 'title'=>'Offene Anfragen übernehmen', 'text'=>'Anfragen aus dem Buchungsformular und dem WordPress-Plugin sind noch keine Buchung. „Übernehmen“ öffnet ein Fenster mit allen Angaben: Zimmer wählen (ein freies Zimmer der Kategorie oder „ohne Zimmer“), Bestätigungsmail an- oder abwählen, „Buchung anlegen“ – fertig. „Im Formular“ trägt die Anfrage stattdessen ins Formular „Neue Reservierung“ ein, etwa für eine andere Kategorie oder einen anderen Preis. „Ablehnen“ verlangt einen Grund. „Alle Angaben anzeigen“ zeigt alles, was auch in der Mail an das Haus steht.'],
            ['id'=>'anfrage-aus-mail', 'title'=>'Aus der Mail direkt zur Anfrage','text'=>'Die Mail „Neue Buchungsanfrage“ an das Haus hat den Knopf „Anfrage in NELVUO öffnen“. Nach der Anmeldung mit Ihrer PIN zeigt NELVUO „Offene Anfragen“ und hebt die Anfrage gelb hervor; in der einfachen Ansicht öffnet sich die Kachel „Neue Buchung“. Ist die Anfrage schon übernommen oder abgelehnt, sagt NELVUO das.'],
            ['id'=>'blockieren', 'title'=>'Zimmer bei Anfrage blockiert', 'text'=>'Solange eine Anfrage offen ist, hält sie je angefragtem Zimmer eine Einheit ihrer Kategorie fest, ohne ein bestimmtes Zimmer. Buchungsformular und Portale (über Channex) sehen dann eine Einheit weniger frei; im Belegungsplan steht die Anfrage gestrichelt gelb in der Zeile „ohne Zimmer“, ein Klick öffnet „Anfrage übernehmen“. Frei wird die Einheit mit „Übernehmen“, „Ablehnen“, „Blockierung aufheben“ oder nach der Haltefrist (Standard 3 Tage). Einstellung unter Administration › Betrieb › Gäste & Mails › Buchungsformular für Gäste.'],
            ['id'=>'optionen', 'title'=>'Optionen', 'text'=>'Eine Option hält ein Zimmer bis zu einem Datum frei. Läuft sie ab, ist das Zimmer automatisch wieder frei.'],
        ],
        'tips'=>['Hat eine Rate feste Anreisetage, warnt das Formular bei einem anderen Termin. Mit „Abweichung mit dem Gast abgestimmt?“ buchen Sie trotzdem; die Buchung erhält einen Vermerk.'],
    ],
    'gruppen' => [
        'title'=>'Gruppenbuchungen', 'group'=>'Tagesgeschäft', 'icon'=>'⧉',
        'intro'=>'Eine Gruppenbuchung fasst mehrere Zimmer unter einem Bucher zusammen. Jedes Zimmer bleibt trotzdem eine eigene Buchung mit eigener Akte.',
        'steps'=>[
            ['id'=>'anlegen', 'title'=>'Gruppe anlegen', 'text'=>'Betrieb › Gruppen › „Neue Gruppenbuchung“ oder der Knopf „Gruppenbuchung“ über dem Belegungsplan: Name der Gruppe, Bucher, Zeitraum und die Anzahl der Zimmer. NELVUO schlägt die ersten freien Zimmer vor; Sie haken an, welche genau.'],
            ['id'=>'ganz-oder-gar-nicht', 'title'=>'Ganz oder gar nicht', 'text'=>'Ist ein Zimmer im Zeitraum belegt, legt NELVUO nichts an und nennt das Zimmer. So entsteht nie eine halbe Gruppe.'],
            ['id'=>'gruppenakte', 'title'=>'Gruppenakte nutzen', 'text'=>'In der Gruppenakte fügen Sie Zimmer hinzu, ordnen Gäste zu, buchen Produkte je Zimmer (z. B. ein Lunchpaket nur für Zimmer 3), lösen eine Buchung aus der Gruppe oder stornieren die Gruppe.'],
            ['id'=>'abrechnung', 'title'=>'Abrechnen', 'text'=>'Abgerechnet wird getrennt (jedes Zimmer selbst) oder über die Gruppe: als Gruppenrechnung an den Bucher, als Einzelrechnung je Zimmer oder als aufgeteilte Rechnung. Alles zusammen ergibt immer genau die Gesamtsumme.'],
        ],
        'tips'=>['Für Gruppen ab drei Zimmern können eigene Stornobedingungen gelten.'],
    ],
    'storno' => [
        'title'=>'Stornieren und Nichtanreise', 'group'=>'Tagesgeschäft', 'icon'=>'✕',
        'intro'=>'Storno und Nichtanreise (No-Show) sehen ähnlich aus, werden steuerlich aber unterschiedlich behandelt. NELVUO führt Sie durch beide Wege.',
        'steps'=>[
            ['id'=>'stornieren', 'title'=>'Stornieren', 'text'=>'Der Gast sagt vor der Anreise ab. Rechtsklick auf den Balken im Belegungsplan › „Stornieren …“ oder in der Buchungsakte „Stornieren“. Stornokosten sind pauschalierter Schadensersatz ohne Umsatzsteuer.'],
            ['id'=>'noshow', 'title'=>'Nichtanreise (No-Show)', 'text'=>'Der Gast erscheint ohne Absage nicht. Der Knopf ist ab dem Anreisetag aktiv. Berechnet wird der eingestellte Anteil des Übernachtungspreises mit dem Steuersatz der Übernachtung.'],
            ['id'=>'abfrage', 'title'=>'Die Abfrage', 'text'=>'Oben stehen die geltenden Bedingungen, die Tage bis zur Anreise und die greifende Stufe, z. B. „13 bis 8 Tage vor Anreise: 50 %“. Grundlage ist nur der reine Übernachtungspreis (bei Arrangements mit Anteilen der Übernachtungsanteil). Frühstück, Kurtaxe, Parken, Wellness, Produkte, Arrangement-Leistungen und Zimmerbelastungen stehen durchgestrichen daneben und werden nie berechnet. Ändern Sie den Prozentsatz, ist ein Grund Pflicht.'],
            ['id'=>'gutschrift', 'title'=>'Gutschrift als Gutschein', 'text'=>'Bei Fastenbuchungen kann statt Stornokosten eine Gutschrift als Gutschein ausgestellt werden. NELVUO legt dafür einen echten Gutschein mit Nummer und Code an.'],
            ['id'=>'gast-storniert', 'title'=>'Storno durch den Gast', 'text'=>'Bei Direktbuchungen enthält die Buchungsbestätigung den Knopf „Buchung kostenfrei stornieren“, mit dem der Gast innerhalb von 24 Stunden kostenfrei storniert. Mailprogramme, die nur Text zeigen, zeigen stattdessen den Link. In eigenen Vorlagen setzt der Platzhalter {{storno_link}} den Knopf. Das Haus erhält zu jedem Storno eine Mail.'],
        ],
        'tips'=>['Nach dem Storno ist das Zimmer sofort wieder frei, auch für die angeschlossenen Portale.'],
    ],
    'ressourcen' => [
        'title'=>'Ressourcen: Räume, Fahrzeuge, Geräte', 'group'=>'Tagesgeschäft', 'icon'=>'◫',
        'intro'=>'Ressourcen sind alles, was zusätzlich zu den Zimmern gebucht wird: Yogaraum, Seminarraum, Sauna, Kleinbus oder Fahrräder. Jede Ressource hat eine eigene Zeile im Belegungsplan.',
        'steps'=>[
            ['id'=>'anlegen', 'title'=>'Ressource anlegen', 'text'=>'Administration › Haus & Zimmer › Ressourcen › „Neue Ressource“: Name, Art, Plätze, exklusiv oder geteilt, Beschreibung und Preis. Ressourcen werden nicht gelöscht, nur deaktiviert.'],
            ['id'=>'buchen', 'title'=>'Einer Buchung hinzufügen', 'text'=>'In der Buchungsakte unter „Ressourcen“ oder per Doppelklick auf einen Tag in der Zeile der Ressource. Gebucht werden ganze Tage innerhalb des Aufenthalts, wahlweise mit Uhrzeit.'],
            ['id'=>'ueberschneidung', 'title'=>'Überschneidungen', 'text'=>'Exklusive Ressourcen lassen keine Überschneidung zu. Bei geteilten Ressourcen dürfen sich Belegungen überschneiden, solange die Plätze reichen.'],
            ['id'=>'gruppenanfrage', 'title'=>'In der Gruppenanfrage anbieten', 'text'=>'Mit „In der Gruppenanfrage (Website) anbieten“ erscheint die Ressource mit Preis in der Gruppenanfrage des Buchungsformulars.'],
        ],
        'tips'=>['Eine Ressourcenbelegung erzeugt keine Rechnungsposition. Soll sie etwas kosten, buchen Sie ein Produkt auf die Buchung.'],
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
            ['id'=>'check-in-zuruecknehmen', 'title'=>'Check-in zurücknehmen','text'=>'Versehentlich oder zu früh eingecheckt? Am Anreisetag steht bei eingecheckten Gästen der Knopf „Check-in zurücknehmen“: in der Buchungsakte, im Rechtsklickmenü des Belegungsplans und in der einfachen Ansicht unter Anreisen heute › Heute schon eingecheckt. Nach einer Rückfrage (Grund optional) ist die Buchung wieder eine erwartete Anreise, das Zimmer wieder sauber und frei für den Check-in. Rechnungen, Zimmerbelastungen, Haussafe und Frühstück bleiben unverändert; der Vorgang steht im Änderungsverlauf. Ab dem Folgetag ist das nicht mehr möglich.'],
            ['title'=>'Während des Aufenthalts','text'=>'Buchen Sie Leistungen zeitnah auf das Gästekonto. Das verhindert vergessene Positionen bei der Abreise.'],
            ['title'=>'Check-out','text'=>'Prüfen Sie alle Leistungen, Zahlungen und die Rechnungsadresse. Danach erstellen Sie die Rechnung oder den Kassenbeleg.'],
        ],
        'tips'=>['Bei einer unklaren Zahlung nicht raten: markieren Sie den Vorgang und holen Sie die zuständige Person hinzu.'],
    ],
    'tageslisten' => [
        'title'=>'Tageslisten zum Drucken', 'group'=>'Tagesgeschäft', 'icon'=>'☰',
        'intro'=>'Die Tageslisten zeigen auf Papier, was heute zu tun ist: Anreisen und Abreisen, Hausgäste, Zimmerservice, Frühstück und Hausmeister.',
        'steps'=>[
            ['id'=>'oeffnen', 'title'=>'Listen öffnen', 'text'=>'Oben in der Kopfleiste auf „Listen“, im Betrieb über „Tageslisten“ oder in der einfachen Ansicht über die Kachel. Den Tag wählen Sie mit ◀ ▶, dem Kalender, „Heute“ oder „Morgen“.'],
            ['id'=>'inhalt', 'title'=>'Welche Listen es gibt', 'text'=>'Anreisen & Abreisen nach Zimmer sortiert, Hausgäste der Nacht, Zimmerservice mit End- und Zwischenreinigung, Frühstück mit Zimmern und Fasten, Hausmeister mit allen offenen Aufträgen.'],
            ['id'=>'drucken', 'title'=>'Drucken', 'text'=>'„Liste drucken“ druckt die gewählte Liste auf A4, „Alle Listen drucken“ jede Liste auf eine eigene Seite. Die Kästchen links sind zum Abhaken auf Papier.'],
        ],
        'tips'=>['Ein Klick auf eine Buchung in der Liste öffnet direkt die Buchungsakte.'],
    ],
    'tagespreise' => [
        'title'=>'Tagespreise', 'group'=>'Tagesgeschäft', 'icon'=>'€',
        'intro'=>'Tagespreise zeigt für einen ganzen Monat, was eine Nacht kostet: je Zimmerkategorie die freien Zimmer und je Rate der Preis jeder Nacht, brutto je Zimmer bei voller Belegung, so wie ihn eine neue Buchung heute bekäme. Ideal für Anfragen am Telefon, seit es dynamische Preise gibt.',
        'steps'=>[
            ['id'=>'oeffnen', 'title'=>'Öffnen', 'text'=>'In der einfachen Ansicht über die Kachel „Tagespreise“ (für alle Mitarbeiter), in der Vollansicht über Tagesgeschäft › „Tagespreise“.'],
            ['id'=>'monat', 'title'=>'Monat wählen', 'text'=>'Mit ◀ ▶, der Auswahlliste (ein Monat zurück bis 18 Monate voraus) oder „Dieser Monat“. Bei mehreren Häusern wählt „Objekt“ das Haus, „Rate“ zeigt nur eine Rate.'],
            ['id'=>'lesen', 'title'=>'Tabelle lesen', 'text'=>'Die Zeile der Kategorie zeigt die freien Zimmer je Nacht (rot = ausgebucht, gelb = höchstens 2 frei). Darunter je Rate der Preis: Ratenpreis plus Zuschläge und dynamische Preise. Orange = Zuschlag, grün = Abschlag, blau = Last Minute. Die Maus auf dem Preis zeigt Grundpreis und Grund. Punktiert unterstrichen = an dem Tag keine Anreise mit dieser Rate, „zu“ = Haus geschlossen, „gesperrt“ = Sperrzeit der Rate, „fest“ = Rate ohne Zuschläge.'],
        ],
        'tips'=>['Die Ansicht ändert nichts. Gezeigt wird der Preis bei voller Belegung; Unterbelegung und Arrangements rechnet „Neue Reservierung“.', 'Eigene Tagespreise für Booking.com & Co. (Channel-Manager) erscheinen hier nicht.'],
    ],
    'tageswechsel' => [
        'title'=>'Geschäftstag und Tageswechsel', 'group'=>'Tagesgeschäft', 'icon'=>'◐',
        'intro'=>'Alles, was in NELVUO „heute“ ist – Anreisen, Abreisen, Frühstück, Kasse und Buchungsdatum – richtet sich nach dem Geschäftstag. Die Rezeption sieht ihn oben im Betrieb.',
        'steps'=>[
            ['id'=>'automatisch', 'title'=>'Automatischer Wechsel', 'text'=>'Der Tag wechselt zur eingestellten Uhrzeit, ab Werk um Mitternacht.'],
            ['id'=>'manuell', 'title'=>'Manueller Wechsel', 'text'=>'Nach Mitternacht zeigt die Rezeption „Tageswechsel durchführen“. Die Prüfliste nennt Anreisen ohne Check-in, Abreisen ohne Check-out, offene Kassenvorgänge und das Frühstück am neuen Morgen.'],
            ['id'=>'einstellen', 'title'=>'Einstellen', 'text'=>'Administration › Kasse & Finanzen › Kasse & Meldungen › Tageswechsel, wahlweise mit automatischem Z-Bericht.'],
        ],
        'tips'=>['Beim Wechsel werden keine Buchungen verändert. Offene Anreisen und Abreisen klärt die Rezeption.'],
    ],
    'fruehstueck' => [
        'title'=>'Frühstück', 'group'=>'Tagesgeschäft', 'icon'=>'☕',
        'intro'=>'Die Frühstücksseite zeigt, wer heute zum Frühstück erwartet wird – sauber getrennt nach Zimmer, Personen und Hinweisen.',
        'steps'=>[
            ['title'=>'Liste öffnen','text'=>'Wählen Sie den gewünschten Tag. Prüfen Sie Zimmer, Personenzahl und besondere Hinweise.'],
            ['title'=>'Frühstück aufbuchen','text'=>'Bei einer Zimmerbuchung wird Frühstück als Leistung auf das Gästekonto gebucht. Bei externen Gästen kassieren Sie direkt bar oder mit Karte.'],
            ['title'=>'Änderungen erfassen','text'=>'Korrigieren Sie fehlende oder zusätzliche Personen am selben Tag. Die Buchungsakte hält die Änderung fest.'],
            ['id'=>'tablet', 'title'=>'Frühstücks-Tablet am Eingang', 'text'=>'Am Eingang des Frühstücksraums melden sich Gäste mit der Zimmernummer an. Die Rezeption sieht sofort, wer schon da war. Eine Teilnahme erzeugt keine Belastung.'],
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
    'hausmeister' => [
        'title'=>'Hausmeister und Zimmerakte', 'group'=>'Tagesgeschäft', 'icon'=>'⚒',
        'intro'=>'Jedes Zimmer hat eine Zimmerakte mit zwei Bereichen: Hausmeister (Störungen, Reparaturen, Wartung) und Zimmerservice (Reinigung, Ausstattung, Wäsche). Unterwegs arbeiten beide mit dem Telefon.',
        'steps'=>[
            ['id'=>'zimmerakte', 'title'=>'Zimmerakte öffnen', 'text'=>'Im Belegungsplan auf die Zimmernummer klicken und „Zimmerakte öffnen“ wählen. Betrieb › Hausmeister & Zimmerservice zeigt alle offenen Aufträge. Zimmer mit offenen Aufträgen tragen im Plan ein kleines 🔧.'],
            ['id'=>'auftrag', 'title'=>'Auftrag eintragen', 'text'=>'Akte, Art, Priorität (Sofort, Hoch, Normal, Niedrig), Kurzbeschreibung und auf Wunsch Termin und Zuständige. Ohne Zuständige sehen alle Mitarbeitenden der Akte den Auftrag.'],
            ['id'=>'handy', 'title'=>'Am Handy arbeiten', 'text'=>'Die Seiten /hausmeister und /zimmerservice sind für das Telefon gemacht. Anmelden mit Namen und PIN. „Übernehmen“ zeigt allen, dass Sie dran sind, „Erledigt“ meldet den Auftrag an die Rezeption zurück.'],
            ['id'=>'push', 'title'=>'Benachrichtigungen', 'text'=>'„Benachrichtigungen einschalten“ meldet das Handy für neue Aufträge an. Auf dem iPhone zuerst in Safari „Zum Home-Bildschirm“ wählen und die App von dort öffnen.'],
        ],
        'tips'=>['Ein Auftrag sperrt das Zimmer nicht. Muss es gesperrt werden, setzen Sie den Zimmerstatus auf „Außer Betrieb“.'],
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
    'haussafe' => [
        'title'=>'Haussafe', 'group'=>'Gäste & Verkauf', 'icon'=>'⛁',
        'intro'=>'Bargeld, das ein Gast zur Aufbewahrung gibt, ist fremdes Geld. Es wird nicht in der Kasse gebucht, sondern im Verwahrbuch der Buchung geführt.',
        'steps'=>[
            ['id'=>'einlagern', 'title'=>'Geld einlagern', 'text'=>'Buchungsakte › Haussafe › „Geld einlagern“: Betrag, Eigentümer und optional Umschlag oder Fach.'],
            ['id'=>'abgeben', 'title'=>'Geld abgeben', 'text'=>'Auch in Teilbeträgen, höchstens der aktuelle Bestand. Jede Bewegung erhält eine Nummer HS-… und eine Quittung mit zwei Unterschriftsfeldern.'],
            ['id'=>'uebergabe', 'title'=>'Schichtübergabe', 'text'=>'Rezeptionsverkauf › Bargeld & Haussafe zeigt alle Buchungen mit Geld im Safe und die Summe.'],
        ],
        'tips'=>['Eine Korrektur ist nur per Storno mit Grund möglich.'],
    ],
    'tagesabschluss' => [
        'title'=>'Tagesabschluss (Z-Bericht)', 'group'=>'Gäste & Verkauf', 'icon'=>'Σ',
        'intro'=>'Mit dem Tagesabschluss schließen Sie die Kasse ab. Die Vorschau zeigt alle offenen Vorgänge je Steuersatz und Zahlart.',
        'steps'=>[
            ['id'=>'zaehlen', 'title'=>'Kasse zählen', 'text'=>'Tragen Sie die Anzahl je Schein und Münze ein. NELVUO rechnet Soll-Bestand, Ist-Bestand und Differenz.'],
            ['id'=>'anfangsbestand', 'title'=>'Anfangsbestand', 'text'=>'Beim ersten Abschluss tragen Sie einmal das Wechselgeld ein. Danach übernimmt NELVUO den Endbestand des letzten Abschlusses.'],
            ['id'=>'differenz', 'title'=>'Differenz und Entnahme', 'text'=>'Eine Differenz wird in der Notiz begründet und gebucht. Eine Entnahme, z. B. in den Tresor oder zur Bank, ist optional.'],
            ['id'=>'abschliessen', 'title'=>'Abschließen', 'text'=>'Der Abschluss erhält eine Z-Nummer und ist danach unveränderbar. Mehrere Abschlüsse am Tag sind möglich.'],
        ],
        'tips'=>['Der Tagesabschluss kann auch automatisch beim Tageswechsel entstehen.'],
    ],
    'kasse-tse' => [
        'title'=>'Kasse, Bon und TSE', 'group'=>'Büro', 'icon'=>'▣',
        'intro'=>'Die Kasse ist für bar und Karte. Fiskalische Vorgänge werden nachvollziehbar geführt; für den rechtssicheren Betrieb ist eine korrekt eingerichtete TSE nötig.',
        'steps'=>[
            ['title'=>'Vor Verkauf prüfen','text'=>'Kontrollieren Sie Kassenstatus, Drucker und TSE-Status. Bei einer Störung folgen Sie dem angezeigten Ausfallverfahren.'],
            ['title'=>'Verkauf abschließen','text'=>'Zahlungsart wählen, Betrag prüfen und Beleg ausgeben. Stornos erfolgen immer über die vorgesehene Stornofunktion.'],
            ['title'=>'Nachschau und Export','text'=>'Kassenberichte, DSFinV-K- und Prüfexporte gehören in den Bereich Kasse & Nachschau. Zugriff nur für berechtigte Personen.'],
            ['id'=>'tse', 'title'=>'TSE und Monatsmeldung', 'text'=>'Die TSE signiert jeden Kassenvorgang. Eingerichtet wird sie in NELVUO unter Administration › Kasse & Finanzen › Kasse & Meldungen. Prüfen Sie regelmäßig Signatur und QR-Code auf den Belegen.'],
            ['id'=>'tse-karte', 'title'=>'TSE-Karte', 'text'=>'Unter Verwaltung › Kasse & Nachschau zeigt die TSE-Karte ganz oben, ob die TSE arbeitet: grün „Aktiviert“, gelb bei ausstehenden Signaturen oder Testumgebung, rot ohne TSE oder bei Ausfall. Dazu Seriennummern, letzte Signatur, letzter Tagesabschluss, letzter TSE-Export und wie lange das Zertifikat noch gilt. Die Kacheln führen zu Transaktionsprotokoll (auch als CSV), TSE-Export, DSFinV-K und Nachschau, Kassenabschlüssen mit Z-Bon und den TSE-Informationen.'],
            ['id'=>'tse-informationen', 'title'=>'TSE-Informationen für ELSTER', 'text'=>'Die Kachel „TSE-Informationen“ sammelt alles für die Meldung der Kasse über „Mein ELSTER“: installierte TSE, Zertifizierungs-ID, Seriennummer der TSE und der Kasse, Anzahl und Art der Aufzeichnungssysteme, Datum der Bereitstellung. Darunter legen Sie je Zahlweg den Typ der Zahlart nach DSFinV-K fest (Bar, EC-Karte, Kreditkarte, Unbar, Guthabenkarte) und speichern. „Inbetriebnahmebeleg“ erzeugt einen A4-Beleg zum Drucken oder als PDF. Aufklappbar: das Zertifikat der TSE zum Herunterladen und der Link „Aktuelle Zertifikate“ zur BSI-Liste. Das Zertifikat liest die TSE-Brücke selbst vom Stick; es steht auch im DSFinV-K-Export.'],
            ['id'=>'ablage', 'title'=>'Ablage am Rezeptions-PC', 'text'=>'Mit dem Swissbit-Stick legt die TSE-Brücke am Rezeptions-PC automatisch Kopien in einen Ordner: die verschlüsselte Datensicherung (Standard monatlich am 1.), den TSE-Export direkt vom Stick (Rhythmus wählbar, Kopie auch auf dem Server) und jeden Kassenabschluss als PDF. Einstellen unter Administration › Kasse & Finanzen › Kasse & Meldungen › „Ablage am Rezeptions-PC“: Ordner (leer = Dokumente\\NELVUO-Ablage, auch Netzlaufwerk), Rhythmus und Haken. Alle Dateien sind schreibgeschützt und werden über ihre Prüfsumme geprüft; Pruefsummen.txt im Ordner nennt sie. Ohne Sicherungspasswort gibt es keine Sicherung zum Ablegen. Der PC muss eingeschaltet sein; Verpasstes holt die Brücke beim nächsten Start nach. Nach einem Ordnerwechsel „Alles erneut ablegen“.'],
            ['id'=>'zpdf', 'title'=>'Täglicher Kassenabschluss als PDF', 'text'=>'Der Tageswechsel macht für jede Kasse mit Umsatz automatisch den Z-Abschluss (Haken „Täglicher automatischer Kassenabschluss“). Zu jedem Abschluss entsteht sofort eine unveränderbare PDF/A mit Z-Bericht, Zahlarten, Kassenbestand und Zählprotokoll, Tagesjournal mit allen Bons, TSE-Angaben und Prüfsummen; die Prüfsumme steht im Änderungsprotokoll. „PDF“ neben jedem Abschluss (Kasse › Abschlüsse oder Verwaltung › Kasse & Nachschau) lädt sie herunter, auch für den Prüferzugang.'],
            ['id'=>'betrieb', 'title'=>'Betriebs-Registrierung und Nummernblock', 'text'=>'Unter Administration › System › „Betrieb und Nummernblock“ steht, woran NHZ Systems und das Finanzamt Ihren Betrieb erkennen: die Kundennummer (z. B. N10001, kommt mit der Lizenzprüfung vom NHZ-Lizenzserver) und die sechsstellige Hotel-PIN für Rückfragen beim Support. Darunter liegt ein fester Nummernblock: Kassen mit TSE heißen Kundennummer-K01 bis -K09, Kassenplätze wie Rezeption, Restaurant oder Frühstück Kundennummer-T01 bis -T99. Vorhandene Kassenplätze sind übernommen; ein neuer Kassenplatz bekommt beim ersten Bon die nächste freie Nummer, oder Sie legen ihn vorab an. Eine schon bei der TSE registrierte Kassen-Seriennummer bleibt immer gleich. Die Nummern stehen auch in den ELSTER-Angaben, im Inbetriebnahmebeleg, in der Verfahrensdokumentation und im DSFinV-K-Export.'],
        ],
        'tips'=>['NELVUO unterstützt Prozesse und Dokumentation. Steuerliche und fiskalische Verantwortung bleibt beim Betrieb und seinen Fachleuten.'],
    ],
    'finanzen' => [
        'title'=>'Verwaltung: Finanzen und Auswertungen', 'group'=>'Büro', 'icon'=>'▥',
        'intro'=>'Der Menüpunkt Verwaltung bündelt alles rund um Finanzen: Auswertungen, Berichte, Rechnungen, Kasse und Buchhaltung, dazu DATEV und Lexware.',
        'steps'=>[
            ['id'=>'auswertungen', 'title'=>'Auswertungen', 'text'=>'Tagesbericht, Umsatz, Kassenbericht, Zahlungen, Segmente sowie Storno und No-Show. Der gewählte Zeitraum gilt für alle Auswertungen; jede lässt sich drucken und als CSV laden.'],
            ['id'=>'berichte', 'title'=>'Berichte', 'text'=>'Monatsmeldung an das Statistische Landesamt, Kurtaxe, Geschäftsentwicklung und Kennzahlen.'],
            ['id'=>'rechnungen', 'title'=>'Rechnungen und Angebote', 'text'=>'Offene Posten, Rechnungsausgangsbuch und Angebote an einem Ort.'],
            ['id'=>'nachschau', 'title'=>'Kasse und Nachschau', 'text'=>'Kassenberichte und Exporte für eine Kassen-Nachschau, nur für berechtigte Personen.'],
            ['id'=>'einrichtung', 'title'=>'Einrichtung', 'text'=>'Zahlungsarten, Kontenplan, DATEV und Lexware richten Sie unter Administration › Kasse & Finanzen › Konten, DATEV & Lexware ein.'],
        ],
        'tips'=>['Alle Beträge sind brutto, wo nicht anders genannt. Gutscheinverkäufe stehen getrennt, weil sie kein Umsatz sind.'],
    ],
    'rechnungen' => [
        'title'=>'Rechnungen, Storno und Versand', 'group'=>'Büro', 'icon'=>'▧',
        'intro'=>'Rechnungen werden aus geprüften Leistungen erstellt. Nach dem Freigeben bleibt der Inhalt nachvollziehbar dokumentiert.',
        'steps'=>[
            ['title'=>'Entwurf prüfen','text'=>'Kontrollieren Sie Empfänger, Aufenthaltsdaten, Leistungen, Steueraufteilung, Zahlungen und Rechnungsnummer.'],
            ['title'=>'Rechnung erzeugen','text'=>'Drucken Sie die Rechnung oder senden Sie sie per E-Mail. Wenn konfiguriert, erstellt NELVUO zusätzlich ZUGFeRD- oder XRechnung-Daten.'],
            ['title'=>'Rechnung berichtigen','text'=>'Eine inhaltliche Änderung erfolgt über Storno der alten Rechnung und eine neue Rechnung. Die Verbindung bleibt in der Historie sichtbar.'],
            ['id'=>'zimmerangebot','title'=>'Angebot mit Zimmerblockade','text'=>'Knopf „Angebot“ über der Belegungsmatrix oder im Posteingang „Mit Angebot antworten“: Empfänger, Zeitraum und freie Zimmer wählen. Die Preise kommen aus NELVUO, mit Zuschlägen und dynamischen Preisen; ein individueller Gesamtpreis ist möglich. Das Angebot geht per E-Mail mit PDF hinaus und blockiert die Zimmer bis zum Ende der Gültigkeit (Vorschlag unter Administration › Gäste & Mails, ab Werk 5 Tage). Danach werden sie von selbst frei. Sagt der Gast zu: im Angebot „Angenommen: fest buchen“ – die Buchungen entstehen zum angebotenen Preis.'],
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
            ['id'=>'steueranteile', 'title'=>'Steueranteile, z. B. Betreuung bei Fasten','text'=>'Im Bereich „Steueranteile vom Übernachtungspreis“ legen Sie fest, welcher Teil des reinen Übernachtungspreises getrennt versteuert wird: Name, Prozent, Steuersatz und Erlöskonto. Bei Fastenraten ist „Betreuung 40 % zu 19 %“ vorgegeben (Knopf „Vorgabe Fasten“). Auf der Rechnung steht der Anteil als eigene Zeile, der Gesamtpreis bleibt gleich. Den Steuersatz stimmen Sie mit Ihrer Steuerberatung ab.'],
            ['id'=>'sperrzeiten', 'title'=>'Sperrzeiten einer Rate, z. B. kein Fasten über Weihnachten','text'=>'Beim Bearbeiten der Rate im Kasten „Sperrzeiten dieser Rate“ die erste und die letzte gesperrte Nacht eintragen, optional mit Grund; „Sperrzeit hinzufügen“ ergänzt weitere Zeiträume. In diesen Nächten ist nur diese Rate nicht buchbar: Sie fehlt im Webformular und im WordPress-Plugin, Fastenkuren und Arrangements auf dieser Rate sind an diesem Anreisetag gesperrt, und die Portale bekommen über Channex einen Verkaufsstopp. Zimmer mit anderen Raten bleiben buchbar. An der Rezeption geht eine Buchung nur nach Rückfrage.'],
            ['id'=>'arrangement-waehlbar', 'title'=>'Arrangements: enthalten oder zubuchbar','text'=>'Im Arrangement (Administration › Preise › Arrangements › Bearbeiten) hat jedes angehakte Produkt die Auswahl „im Preis enthalten“ oder „wählbar (Aufpreis)“. Wählbare Produkte stecken nicht im Preis: Der Gast sieht sie im Fastenformular und im WordPress-Plugin als „Zubuchbar“ und bucht sie unter „Extras dazubuchen“ mit eigenem Bruttopreis dazu. Auch ein Bestandteil der Rate (z. B. Parken) kann im Arrangement wählbar sein; dann gilt er dort nicht als enthalten, auch nicht auf der Rechnung. Bei den Fastenkuren ist nur Thermalbaden 3h enthalten. Bei allen anderen Arrangements (z. B. „Kleiner Urlaub mit Sauna und Thermalbaden“) sind seit beta.354 nur Frühstück und die Tageskarte mit Sauna enthalten; Parken, Thermalbaden 3h bzw. 2h, Haustierrate usw. sind zubuchbar.'],
            ['title'=>'Externe Portale','text'=>'Freigegebene Raten können je Portal einen eigenen Aufschlag erhalten. Prüfen Sie die Preisvorschau vor dem Senden.'],
        ],
        'tips'=>['Ändern Sie Steuerlogik nicht rückwirkend an bereits abgerechneten Leistungen.'],
    ],
    'zuschlaege' => [
        'title'=>'Zuschläge und dynamische Preise', 'group'=>'Administration', 'icon'=>'↗',
        'intro'=>'Unter Administration › Betrieb › Preise & Angebote › Zuschläge und dynamische Preise legen Sie fest, wann der Zimmerpreis steigt oder sinkt.',
        'steps'=>[
            ['id'=>'arten', 'title'=>'Arten von Zuschlägen', 'text'=>'Verlängertes Wochenende, Nacht vor einem Feiertag, Veranstaltung aus dem Kalender, fester Zeitraum oder bestimmte Wochentage – in Prozent oder Euro, negativ als Abschlag.'],
            ['id'=>'dynamisch', 'title'=>'Dynamisch nach Auslastung', 'text'=>'Ab einer Auslastung steigt der Preis um einen Prozentsatz, z. B. ab 80 % um 10 %. Es gilt die höchste erreichte Stufe.'],
            ['id'=>'lastminute', 'title'=>'Last Minute', 'text'=>'Steht eine Nacht kurz bevor und sind noch viele Zimmer frei, entfallen alle Zuschläge und es gilt der Normalpreis der Rate.'],
            ['id'=>'bedingungen', 'title'=>'Buchungsbedingungen: Mindestaufenthalt, Mindestbelegung, nur mit Frühstück', 'text'=>'Jede Regel hat den aufklappbaren Bereich „Buchungsbedingungen in diesen Nächten“, z. B. für das Nürburgring-Wochenende: Mindestaufenthalt in Nächten, Mindestbelegung je Zimmer (z. B. 2 = Doppelzimmer nur mit 2 Personen; Einzelzimmer bleiben buchbar) und „Nur mit Frühstück für alle Personen“. Eine Regel darf auch nur Bedingungen haben (Höhe 0). Sie gelten, sobald eine Nacht des Aufenthalts in die Regel fällt. Online (Buchungsformular und WordPress-Plugin) sieht der Gast einen Hinweis in seiner Sprache und kann nur buchen, was passt. Booking.com & Co. bekommen über Channex Mindestaufenthalt, keinen günstigeren Einzelpreis und Verkaufsstopp für Raten ohne Frühstück. An der Rezeption fragt NELVUO nach und bucht mit OK trotzdem; die Ausnahme steht in der Historie. Fastenraten sind ausgenommen.'],
            ['id'=>'einzelbelegung', 'title'=>'Aufschlag Einzelbelegung', 'text'=>'Im selben Bereich „Buchungsbedingungen in diesen Nächten“ steht das Feld „Aufschlag Einzelbelegung“ (Euro brutto je Nacht, z. B. 30). In den Nächten der Regel kostet ein Zimmer mit mindestens 2 Betten, das nur mit 1 Person belegt ist, so viel mehr: im Buchungsformular und WordPress-Plugin im Preis für 1 Person, an der Rezeption in den Zuschlägen der Buchung und bei Channex auf dem Preis für Belegung 1 (nur Ratenpläne mit Preis je Personenzahl). Er kommt zu den anderen Zuschlägen dazu, Last Minute hebt ihn nicht auf. Wer Einzelbelegung lieber teurer statt gesperrt haben will, lässt die Mindestbelegung leer.'],
        ],
        'tips'=>['Die Vorschau zeigt vor dem Speichern, wie sich die Regeln auf die nächsten Nächte auswirken.'],
    ],
    'zimmer' => [
        'title'=>'Haus, Zimmer und Ausstattung', 'group'=>'Administration', 'icon'=>'⌂',
        'intro'=>'Hier pflegen Sie die Grundlage für Buchungsplan, Preise, Housekeeping und Vertrieb.',
        'steps'=>[
            ['title'=>'Zimmer anlegen','text'=>'Erfassen Sie Nummer, Kategorie, Etage, Größe in m², Betten und maximale Personen.'],
            ['title'=>'Ausstattung pflegen','text'=>'Balkon, Badewanne und weitere Merkmale helfen bei der Beratung und werden im Buchungsplan als Symbol angezeigt.'],
            ['title'=>'Zimmer sperren','text'=>'Für Reparaturen oder Eigenbedarf sperren Sie das Zimmer mit Zeitraum und Begründung.'],
            ['id'=>'schliesszeiten', 'title'=>'Hotel vorübergehend schließen','text'=>'Unter Administration › Betrieb › Haus & Zimmer „Hotel schließen“ wählen und die erste und letzte Nacht eintragen, in der das Haus geschlossen ist. Im Zeitraum nehmen Webformular, WordPress-Plugin, Fastenformular und Gruppenanfrage keine Anfragen an, die Portale melden über Channex 0 frei, und der Belegungsplan zeigt den Zeitraum rot. Gutscheine bleiben bestellbar. Bestehende Buchungen bleiben bestehen. „Aufheben“ gibt den Zeitraum sofort wieder frei.'],
        ],
        'tips'=>['Die Zimmernummer sollte eindeutig sein und nach dem Start nur in Ausnahmefällen geändert werden.'],
    ],
    'gutscheine' => [
        'title'=>'Gutscheine', 'group'=>'Gäste & Verkauf', 'icon'=>'✦',
        'intro'=>'Unter Gutscheine verkaufen, drucken und verwalten Sie Wertgutscheine. Eingelöst werden sie an der Kasse, an der Rechnung oder direkt in der Buchungsakte.',
        'steps'=>[
            ['id'=>'verkaufen', 'title'=>'Gutschein verkaufen', 'text'=>'Wert, Zahlart und auf Wunsch Käufer, beschenkte Person und Widmung eintragen. Beim Tippen im Feld Käufer schlägt NELVUO vorhandene Kontakte vor. Jeder Gutschein erhält eine Nummer mit Datum und einen Code aus acht Zeichen.'],
            ['id'=>'drucken', 'title'=>'Drucken', 'text'=>'„Gutschein drucken“ liefert den Gutschein zum Verschenken ohne Zahlungsangaben, „Kassenbeleg“ den Beleg für den Käufer.'],
            ['id'=>'einloesen', 'title'=>'In der Buchungsakte einlösen', 'text'=>'Der Knopf „Gutschein einlösen“ sucht im Gutscheinbestand nach Nummer, Code oder Name und rechnet den Betrag auf die Rechnung an. Ein Teilbetrag ist möglich; der Rest bleibt auf dem Gutschein.'],
            ['id'=>'altgutscheine', 'title'=>'Altgutscheine übernehmen', 'text'=>'Gutscheine aus der Zeit vor NELVUO erfassen Sie einzeln beim Einlösen oder als Liste unter Gutscheine › „Altgutscheine übernehmen“. Die alte Nummer bleibt suchbar.'],
            ['id'=>'steuer', 'title'=>'Umsatzsteuer', 'text'=>'Wertgutscheine sind Mehrzweckgutscheine. Der Verkauf ist ohne Umsatzsteuer und kein Erlös; die Steuer entsteht erst beim Einlösen.'],
        ],
        'tips'=>['Stornieren, Gültigkeit ändern und Restwert ausbuchen darf nur die Verwaltung.'],
    ],
    'wellness' => [
        'title'=>'Wellness-Karte und Anfragen', 'group'=>'Gäste & Verkauf', 'icon'=>'❀',
        'intro'=>'Mit der Wellness-Karte wählen Gäste Anwendungen auf der Website aus und fragen Wunschtermine unverbindlich an. Der Bereich lässt sich jederzeit ein- und ausschalten.',
        'steps'=>[
            ['id'=>'karte', 'title'=>'Die Wellness-Karte', 'text'=>'Alle Anwendungen nach Gruppen mit Bild, Dauer und Bruttopreis. Der Gast wählt Anwendungen, Personenzahl und je Anwendung einen Wunschtag mit Tageszeit.'],
            ['id'=>'einrichten', 'title'=>'Anwendungen einrichten', 'text'=>'Administration › Betrieb › Wellness: Anwendungen und Einstellungen der Karte an einem Ort. In der Rate fügen Sie Anwendungen über „+ Wellness-Anwendung hinzufügen“ hinzu.'],
            ['id'=>'ausschalten', 'title'=>'Wellness ein- oder ausschalten', 'text'=>'Mit dem Haken „Wellness anbieten“ erscheinen oder verschwinden Menüpunkt, Karte und „Wellness dazubuchen“ in allen Buchungsstrecken.'],
        ],
        'tips'=>['Anfragen sind unverbindlich. Die Rezeption bestätigt die Termine anschließend.'],
    ],
    'mail' => [
        'title'=>'Mail, Vorlagen und Automailing', 'group'=>'Gäste & Verkauf', 'icon'=>'✉',
        'intro'=>'NELVUO bündelt Kommunikation zur Buchung. Vorlagen helfen, freundlich und zuverlässig zu antworten.',
        'steps'=>[
            ['title'=>'Posteingang zuordnen','text'=>'Ordnen Sie eine Nachricht der passenden Buchung zu. Die KI kann Vorschläge machen; die Entscheidung bleibt bei Ihnen.'],
            ['id'=>'ki-anbieter', 'title'=>'Zwei KI-Anbieter parallel: Claude und DeepSeek','text'=>'Seit beta.392 kann der Posteingang zwei KI-Anbieter nutzen. Einrichtung unter Mail und Mailings › Einrichtung (Administration): „Erster KI-Anbieter“ (Claude oder ein OpenAI-kompatibler Dienst) und „Zweiter KI-Anbieter: DeepSeek“ mit API-Schlüssel von platform.deepseek.com, Modell (leer = deepseek-flash; das frühere deepseek-chat hat DeepSeek abgeschaltet) und „DeepSeek verwenden“; „DeepSeek testen“ prüft die Verbindung. Darunter wählen Sie, wer neue Mails automatisch auswertet: der erste Anbieter, DeepSeek oder beide parallel (dann stehen zwei Vorschläge an der Mail). Mit „Bei Ausfall eines Anbieters automatisch den anderen nehmen“ springt der zweite ein, wenn der erste nicht antwortet. An jeder offenen Mail stehen die Knöpfe „Vorschlag von Claude“ und „Vorschlag von DeepSeek“: Liegt der Vorschlag schon vor, schaltet der Knopf den Antworttext nur um, ohne neu zu rechnen, und so lässt sich zwischen beiden hin- und herschalten (der aktive Knopf ist mit ✓ markiert). Fehlt einer, holt der Knopf ihn. Haben Sie den Text schon geändert, fragt NELVUO vor dem Umschalten nach. „Neu auswerten“ nennt dahinter die KI, z. B. „(Claude + DeepSeek)“. Jeder Vorschlag trägt die farbige Marke seiner KI (Claude oder DeepSeek), und über dem Antwortfeld steht, von welcher KI der Text stammt. Nach dem Senden zeigt die Mail „Beantwortet: Vorschlag von …“ mit „geändert“ oder „unverändert übernommen“, ebenso die Versandliste und das Änderungsprotokoll. Datenschutz: DeepSeek ist ein Anbieter aus China. Ohne Zustimmung des Betriebs entfernt NELVUO vor dem Senden Name, E-Mail-Adresse, Telefonnummer, Anschrift und IBAN aus der Mail und setzt den Namen danach im Vorschlag wieder ein. Vollständige Mails nur mit dem Haken „Zustimmung des Betriebs“ (Standard aus, steht im Änderungsprotokoll) und nach Klärung mit der Datenschutzberatung; dann DeepSeek in der Datenschutzerklärung nennen. Gesendet wird immer erst nach Ihrem Klick.'],
            ['title'=>'Vorlagen verwenden','text'=>'Nutzen Sie Angebot, Buchungsbestätigung, Anreisehinweise und Dank. Platzhalter werden mit Buchungsdaten gefüllt.'],
            ['id'=>'automails', 'title'=>'Automatische Mails ein- und ausschalten','text'=>'Administration › Betrieb › Gäste & Mails › „Automatische Mails“. Oben steht eine Übersicht aller Mails, die NELVUO von selbst verschickt, mit Empfänger (Gast oder Haus), Regel und Schalter ein/aus. Ein Klick auf eine Zeile führt zur Einstellung, gespeichert wird mit „Einstellungen speichern“.'],
            ['id'=>'fasten-begleiter', 'title'=>'Fastengast-Begleiter und Google-Bewertung für Fastengäste','text'=>'Fastenbuchungen bekommen in Buchungsbestätigung und Begrüßung vor Anreise den Knopf „Zum Fastengast-Begleiter“ mit Zugangscode, im Dank nach Abreise nur Fastengäste den Knopf „Bewertung auf Google abgeben“. Einstellen im Kasten „Fastengast-Begleiter“ unter den automatischen Mails: Adresse, Zugangscode, Google-Link, je ein Schalter. Mit „Testmail an mich“ in der Fasten-Fassung sehen Sie die Knöpfe.'],
            ['id'=>'mailing-anreisen', 'title'=>'Mailing an Anreisen (z. B. alle Fastengäste am Sonntag)','text'=>'Unter Mail und Mailings › Schreiben & Versand › „Mailing an Anreisen“ schreiben Sie allen Gästen, die in einem Zeitraum anreisen, eine Mail. Anreise von/bis wählen (ab Werk der nächste Sonntag), „nur Fastenbuchungen“, „nur Standardbuchungen“ oder „alle Buchungen“ einstellen und „Empfänger anzeigen“ klicken. NELVUO sucht die Gäste mit Mailadresse selbst heraus, auch Ibelsa-Buchungen; einzelne Gäste lassen sich abhaken. „Textvorschlag Fasten-Anreise einsetzen“ füllt Betreff und Text mit Anrede, Anreisedatum, dem Knopf „Zum Fastengast-Begleiter“ und dem Zugangscode. Mit „Vorschau“ prüfen, dann „An angehakte Gäste senden“. Jeder Gast bekommt eine eigene Mail mit seinem Namen; ein Stornolink kommt in dieses Mailing nie hinein.'],
            ['id'=>'automail-regeln', 'title'=>'Regel je Mail festlegen','text'=>'Buchungsbestätigung, Begrüßung vor Anreise und Dank haben neben Zeitpunkt und Vorlage zwei Regeln: Herkunft (alle Buchungen, nur Direktbuchungen oder nur Portalbuchungen wie Booking.com) und Linie (Standard und Fasten, nur Standard oder nur Fasten). Bei der Begrüßung legen Sie fest, ob auch kurzfristig Gebuchte sie bekommen. Stornobestätigung, Gutschein- und Wellness-Bestätigung sowie die Hinweise ans Haus lassen sich einzeln ausschalten. Testen Sie neue Vorlagen zuerst mit „Testmail an mich“.'],
            ['id'=>'gut-zu-wissen', 'title'=>'„Gut zu wissen“: Anreise, Zimmer und Bezahlung in der Bestätigung','text'=>'Seit beta.373 enthält jede Buchungsbestätigung in der Sprache des Gastes den Abschnitt „Gut zu wissen“: Anreise ab 10:00 Uhr möglich, Zimmer garantiert ab 15:00 Uhr; Parken und zum Beispiel Thermalbaden in der benachbarten Vulkaneifel-Therme schon vorher; Bezahlung bei Anreise, Kartenzahlung bevorzugt, Barzahlung möglich, kein American Express. Einstellen unter Administration › Betrieb › Gäste & Mails › Automatische Mails › „Gut zu wissen: Anreise und Bezahlung“ (Zeiten, Name der Therme, einzelne Teile an/aus, auch in den Buchungsformularen). Eigene Vorlagen bleiben unverändert, der Hinweis kommt beim Versand vor den Gruß; mit dem Platzhalter {{stay_notice}} lässt er sich selbst platzieren. Gästemails gibt es in Deutsch, Englisch, Niederländisch, Französisch, Spanisch, Russisch, Türkisch, Persisch und Arabisch, die Buchungsformulare zusätzlich in Polnisch, Kroatisch und Bosnisch. Persisch und Arabisch stehen von rechts nach links.'],
            ['id'=>'umleitung-feiertage', 'title'=>'Umleitung und Gastronomie an den Feiertagen in Bestätigung und Begrüßung','text'=>'Seit beta.374 enthalten Buchungsbestätigung und Begrüßung vor Anreise zwei zusätzliche Hinweise in der Sprache des Gastes: „Hinweis zur Anfahrt“ mit der Umleitungsstrecke (ab Werk Alf (Fabrik) → Kinderbeuren → Bad Bertrich) und „Gastronomie an den Feiertagen“ (Reservierung notwendig, kein eigenes Restaurant und keine Silvesterparty im Haus, Silvesterparty im Fürstenhof, Öffnungszeiten von Therme und Restaurants). Einstellen unter Administration › Betrieb › Gäste & Mails › Automatische Mails: je Hinweis an/aus, in Bestätigung und/oder Begrüßung, „gilt für Aufenthalte ab“, „gilt bis einschließlich“ und ein eigener Wortlaut je Sprache. Nach „gilt bis“ verschickt NELVUO den Hinweis nicht mehr; der Gastro-Hinweis gilt ab Werk bis 31.12.2026. Öffnungszeiten trägt das Haus selbst ein, am besten nur Daten und Uhrzeiten; leere Felder werden nicht genannt. Platzhalter {{detour_notice}} und {{holiday_notice}} zum selbst Platzieren. Seit beta.375 nennt der Anfahrtshinweis zusätzlich: Umleitung nur aus Richtung Frankfurt, aus Köln, Belgien und Luxemburg nicht betroffen; immer Einfahrt West von Bad Bertrich; kostenpflichtiger Privatparkplatz bei Google Maps (Link als Feld); bis 70 m in die Fußgängerzone. Jeder Teil hat einen eigenen Haken. Seit beta.376 sind der Google-Maps-Link zum Parkplatz, die Feiertagszeiten der Vulkaneifel-Therme und die Restaurants von Bad Bertrich (Aushang „Wo gibt\'s was?“, Winter 2026/27, je Zeile ein Lokal) hinterlegt; danach folgt der Satz, dass die Gastronomie sich kurzfristige Änderungen vorbehält. Im Kasten „Anhänge: Aushänge“ lassen sich bis zu 5 Bilder oder PDF hochladen, die an Bestätigung und Begrüßung angehängt werden, mit eigenem „gilt bis“.'],
            ['title'=>'Versand prüfen','text'=>'Im Kommunikationsverlauf sehen Sie, was versendet wurde und ob eine Zustellung dokumentiert ist.'],
            ['id'=>'kontrollkopie', 'title'=>'Kopie aller ausgehenden Mails zur Kontrolle','text'=>'Mail › Einrichtung › Absenderprofil: Tragen Sie bei „Kopie aller ausgehenden Mails an (Kontrolle)“ eine Adresse ein, zum Beispiel das Postfach der Hotelleitung, und speichern Sie. Dann geht jede Mail, die NELVUO verschickt, als unsichtbare Blindkopie dorthin: Gästemails von Hand und automatisch, Rechnungen, Angebote, Gutscheine und auch die Hinweise ans Haus (neue Buchungsanfragen, Stornos, Gutschein- und Wellness-Bestellungen). Der Empfänger sieht die Kopie nicht. Ist die Adresse gleich der Kopieadresse darüber oder dem Empfänger, kommt nur eine Mail an. Testmails bekommen keine Kopie. Feld leeren schaltet die Kontrollkopie aus.'],
        ],
        'tips'=>['Kontrollieren Sie bei neuen Vorlagen immer Anrede, Datum, Sprache und Empfänger.'],
    ],
    'onlinebuchung' => [
        'title'=>'Eigene Onlinebuchung und WordPress', 'group'=>'Schnittstellen', 'icon'=>'⌁',
        'intro'=>'Das NELVUO-Buchungsformular zeigt Verfügbarkeit und Bruttopreise auf Ihrer Website und legt Buchungen direkt in NELVUO an. Die Buchung kommt rechtsverbindlich erst mit Ihrer Bestätigung per E-Mail zustande.',
        'steps'=>[
            ['title'=>'Formular einbinden','text'=>'Das WordPress-Plugin nutzt einen Website-Schlüssel. Die Adresse von NELVUO wird ohne /app eingetragen.'],
            ['id'=>'website-schluessel','title'=>'Mehrere Websites, je ein Schlüssel','text'=>'Seit beta.345 hat jede Website ihren eigenen Schlüssel. Unter Administration › Gäste & Mails › WordPress-Plugin den Namen der Website eintragen (z. B. mikemuellers.com) und „Schlüssel für diese Website erzeugen“ klicken. Den Schlüssel sofort in WordPress unter NHZ NELVUO Buchungsformular › Einstellungen einfügen; er wird nur einmal angezeigt. Die anderen Websites behalten ihren Schlüssel. Meldet das Plugin „Website-Schlüssel ist nicht bekannt“, nennt die Meldung die letzten vier Zeichen; dann für diese Website „Erneuern“ und neu eintragen.'],
            ['id'=>'fasten-anreisetag','title'=>'Fastenkuren: fester Anreisetag, Ausnahme Stammgäste','text'=>'Seit beta.371 gilt bei Fastenkuren der Anreisetag der Rate (Administration › Preise › Raten › Bearbeiten › „Anreise- und Abreisetag“, z. B. Anreise sonntags) online verbindlich. Wählt ein Gast einen anderen Tag, erscheint der Haken „Ich bin Stammgast und möchte an diesem Tag anreisen“. Ohne Haken geht es nicht weiter; mit Haken kommt die Buchung unter „Offene Anfragen“ mit dem Hinweis „Rückfrage nötig: Stammgast-Ausnahme …“ an. NELVUO schreibt dazu, ob es mit derselben E-Mail-Adresse schon eine Fastenbuchung gibt. Passt es nicht, rufen Sie den Gast an, bevor Sie übernehmen.'],
            ['id'=>'nur-fasten','title'=>'Formular nur für Fasten','text'=>'Auf einer eigenen Fasten-Seite (z. B. mikemuellers.com) den Kurzcode [nelvuo_fasten gutschein="0" wellness="0" gruppe="0" weiterleitung="https://…/danke/"] einfügen. Er zeigt nur die Fastenkuren, ohne Kacheln für Gutschein, Wellness und Gruppe. Bei den Fasten-Arrangements muss „Plugin-Fastenformular“ angehakt sein.'],
            ['id'=>'direktvorteil','title'=>'Direktbucher-Vorteil: Thermalbaden inklusive','text'=>'Seit beta.377 lässt sich im Formular eine Aktion für Direktbucher anbieten: Administration › Gäste & Mails › Buchungsformular › „Direktbucher-Vorteil“. Dort Zeitraum (Anreise frühestens, Abreise spätestens; der Aufenthalt muss vollständig darin liegen), Mindestnächte, „nur mit gebuchtem Frühstück“, Stunden Thermalbaden und den Namen der Therme eintragen. Ab Werk: 01.12. bis 20.12.2026, ab 2 Nächten, mit Frühstück, 3 Stunden Vulkaneifel-Therme, ein Eintritt pro erwachsener Person und Aufenthalt, ohne Sauna. Das Formular (auch das WordPress-Plugin) zeigt die Aktion in allen Sprachen schon bei den Reisedaten und sagt dem Gast, ob sein Aufenthalt passt oder ob nur noch das Frühstück fehlt. NELVUO prüft die Bedingungen beim Absenden selbst; unter offenen Anfragen steht „✓ Direktbucher-Vorteil“. Beim Übernehmen steht der Vorteil in der Buchungsakte unter Leistungen (0 €, schaltbar) und in Bestätigung und Begrüßung vor Anreise. Bei einer telefonischen Direktbuchung, die die Bedingungen erfüllt, schalten Sie ihn in der Leistungstabelle ein. Nicht für Portale, Fastenkuren, Arrangements und Gruppen.'],
            ['id'=>'plugin-update','title'=>'Plugin aktualisiert sich selbst','text'=>'Seit beta.378 (Plugin 1.378.0) installiert WordPress neue Fassungen des Plugins automatisch im Hintergrund, seit beta.379 wenige Minuten nachdem NELVUO aktualisiert wurde (beim nächsten Aufruf des Buchungsformulars). Ist auf der Website noch eine ältere Fassung, am sichersten in NELVUO unter Administration › Gäste & Mails › WordPress-Plugin „Plugin herunterladen“ und in WordPress unter Plugins › Installieren › Plugin hochladen „Ersetzen“. Zeigt Ihre Website noch alte Texte wie „Buchungsanfrage senden“, läuft dort ein älteres Plugin: in WordPress unter Plugins bei „NHZ NELVUO Buchungsformular“ einmal „Jetzt aktualisieren“ klicken (oder unter Dashboard › Aktualisierungen „Erneut prüfen“) und einen Seiten-Cache leeren.'],
            ['title'=>'Anfragen bearbeiten','text'=>'Online-Anfragen erscheinen im Betrieb unter offenen Anfragen. Erst die Übernahme durch die Rezeption macht daraus eine feste Buchung.'],
            ['title'=>'Fasten und Gruppen','text'=>'Für Fastenkuren und Gruppen stehen eigene Formulare bereit. Prüfen Sie deren Texte und Raten getrennt.'],
            ['id'=>'danke', 'title'=>'Kostenpflichtig buchen und Danke-Seite','text'=>'Im letzten Schritt buchen Gäste mit „Kostenpflichtig buchen“ (seit beta.371; vorher „Buchungsanfrage senden“). Darunter steht: „Mit dem Absenden buchen Sie Ihren Aufenthalt kostenpflichtig. Rechtsverbindlich zustande kommt die Buchung erst mit der Bestätigung des Hotels per E-Mail.“ Die Buchung landet unter „Offene Anfragen“ und wird mit „Übernehmen“ bestätigt. Für reine Info-Fragen ist das Kontaktformular der Website da. Unter Administration › Betrieb › Gäste & Mails › Buchungsformular für Gäste gibt es seit beta.380 zwei Danke-Seiten: „Danke-Seite Direktbuchungen“ (Zimmer, Arrangements, Gruppen, Wellness) und „Danke-Seite Fastenbuchungen“ (Fastenkuren und jede Buchung mit einer Fastenrate). Tragen Sie jeweils die passende Seite Ihrer Website ein (https://…), zum Beispiel https://badbertrich.com/danke/ und https://mikemuellers.com/danke. So misst jede Website ihre eigene Conversion, wenn das Google-Analytics- oder Ads-Tag nur auf der jeweiligen Danke-Seite sitzt. Ist die Fasten-Seite leer, gilt die für Direktbuchungen; sind beide leer, bleibt der Dank im Formular stehen. Ein Kurzcode mit weiterleitung="…" im WordPress-Plugin geht immer vor. Gutscheinbestellungen leiten nicht weiter.'],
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
            ['id'=>'konten', 'title'=>'Konten zuordnen','text'=>'Ordnen Sie Raten, Artikel und Zahlungsarten den passenden Erlös- und Zahlungskonten zu.'],
            ['id'=>'datev', 'title'=>'DATEV exportieren','text'=>'Erzeugen Sie den Export für den abgestimmten Zeitraum und übergeben Sie ihn an Steuerberatung oder Buchhaltung.'],
            ['id'=>'lexware', 'title'=>'Lexware Office','text'=>'Je nach Einstellung erstellt NELVUO Rechnungen intern oder über Lexware Office. Die Lexware-Software selbst ist nicht Bestandteil von NELVUO.'],
            ['title'=>'Abstimmen','text'=>'Vergleichen Sie offene Posten, Zahlungen und Exporte regelmäßig. Unklare Differenzen zuerst dokumentieren, dann korrigieren.'],
            ['id'=>'buchhaltungsansicht', 'title'=>'Zugang für Buchhaltung und Steuerberatung', 'text'=>'Die Rolle Buchhaltung sieht in der Verwaltung die Finanzseiten und DATEV nur lesend und lädt den DATEV-Export herunter.'],
        ],
        'tips'=>['Die richtige Kontenzuordnung wird gemeinsam mit Ihrer Buchhaltung eingerichtet und danach nur bewusst geändert.'],
    ],
    'pruefpaket' => [
        'title'=>'Prüfpaket für die Betriebsprüfung', 'group'=>'Büro', 'icon'=>'⎙',
        'intro'=>'Unter Verwaltung › Buchhaltung & Archiv › Prüfpaket Betriebsprüfung entsteht für einen Zeitraum ein ZIP mit allem, was eine Prüfung zu Rechnungen und Kasse sehen will.',
        'steps'=>[
            ['id'=>'inhalt', 'title'=>'Inhalt', 'text'=>'Rechnungsausgangsbuch mit Positionen und Prüfsummenkette, versiegelte Rechnungsfassungen, Kasse und TSE (DSFinV-K, Z-Berichte, signierte Vorgänge, TSE-Exporte) sowie Kontenplan und Buchungsjournal.'],
            ['id'=>'format', 'title'=>'Format', 'text'=>'Die Tabellen sind CSV mit einer Beschreibung index.xml nach GDPdU-Standard, wie Prüfprogramme sie einlesen. Eine Datei mit Prüfsummen liegt bei.'],
            ['id'=>'tse', 'title'=>'TSE-Exporte ablegen', 'text'=>'Wer den TSE-Export unter Verwaltung › Kasse und Nachschau herunterlädt, legt automatisch eine Kopie auf dem Server ab.'],
        ],
        'tips'=>['Rechnungen sind acht Jahre, Bücher zehn Jahre aufzubewahren.'],
    ],
    'verfahrensdokumentation' => [
        'title'=>'Verfahrensdokumentation', 'group'=>'Büro', 'icon'=>'§',
        'intro'=>'Das Finanzamt erwartet für jede Kasse eine Beschreibung, wie Umsätze erfasst, gesichert und aufbewahrt werden. NELVUO schreibt diese Verfahrensdokumentation für Sie.',
        'steps'=>[
            ['id'=>'erzeugen', 'title'=>'Erzeugen', 'text'=>'Administration › Kasse & Finanzen › Verfahrensdokumentation. NELVUO übernimmt Unternehmen, Kasse, TSE, Zahlarten, Abläufe, Rechte, Schnittstellen und Datensicherung aus der Einrichtung.'],
            ['id'=>'ergaenzen', 'title'=>'Ergänzen', 'text'=>'Was nur Sie wissen, tragen Sie einmal ein: Verantwortliche, Steuerberatung, Stichtag, Kassenführung, Aufbewahrungsort der TSE-PIN (nur den Ort, nie die PIN).'],
            ['id'=>'fortschreiben', 'title'=>'Fortschreiben', 'text'=>'Ändert sich die Einrichtung, zeigt die Seite die Unterschiede. Auf Wunsch entsteht die neue Fassung automatisch; jede Fassung bleibt unverändert erhalten.'],
            ['id'=>'elster', 'title'=>'ELSTER-Meldung eintragen', 'text'=>'Kasse und TSE müssen innerhalb eines Monats nach Inbetriebnahme über „Mein ELSTER“ gemeldet werden. Die Angaben dafür stehen unter Administration › Kasse & Finanzen › Kasse & Meldungen. Nach der Meldung das Datum im Feld „Meldung von Kasse und TSE über ELSTER übermittelt am“ eintragen; bei jedem Stick-Wechsel neu melden.'],
            ['id'=>'pruefbereitschaft', 'title'=>'Prüfbereitschaft (Ampel)', 'text'=>'Seit beta.384 prüft oben auf der Seite eine Ampel, ob Sie für Kassen-Nachschau und Betriebsprüfung gerüstet sind: TSE, Zertifikat, unsignierte Vorgänge, Tagesabschluss, TSE-Export im letzten Monat, ELSTER-Meldung, Prüfsummen von Rechnungen und Z-Berichten, gesperrtes Änderungsprotokoll, Datensicherung, Pflichtangaben und Verfahrensdokumentation. Rot = sofort erledigen, Gelb = bald, Grün = in Ordnung. Jede Zeile nennt, wo Sie es erledigen.'],
            ['id'=>'kontrolle', 'title'=>'Wenn das Finanzamt kommt', 'text'=>'Kassen-Nachschau: Verwaltung › Kasse & Nachschau, DSFinV-K-Export und Nachschau-Paket für den Zeitraum herunterladen, am Rezeptions-PC den TSE-Export, dazu die Verfahrensdokumentation. Betriebsprüfung: Verwaltung › Buchhaltung & Archiv › Prüfpaket je Jahr; es enthält Rechnungen, Kasse und TSE, Buchungsjournal, den steuerlich relevanten Teil des Änderungsprotokolls und die Verfahrensdokumentation. Immer die Steuerberatung informieren.'],
        ],
        'tips'=>['Ein Programm-Update allein erzeugt keine neue Fassung; Programmänderungen stehen im Änderungsprotokoll.'],
    ],
    'benutzer' => [
        'title'=>'Personal, Rechte und Sicherheit', 'group'=>'Administration', 'icon'=>'♙',
        'intro'=>'Jede Person arbeitet mit eigener PIN und passenden Rechten. Das schützt Gäste, Kasse und Mitarbeitende.',
        'steps'=>[
            ['title'=>'Mitarbeitende anlegen','text'=>'Name, Bereich und Rolle erfassen. Die PIN wird persönlich vergeben und nicht geteilt.'],
            ['title'=>'Rollen wählen','text'=>'Rezeption, Frühstück, Roomservice, Housekeeping, Verwaltung und Administration sehen nur, was sie für ihre Aufgabe brauchen.'],
            ['title'=>'Rechte überprüfen','text'=>'Prüfen Sie Rechte bei Aufgabenwechsel oder Austritt sofort. Sperren Sie nicht mehr benötigte Zugänge.'],
            ['id'=>'rolle-wechseln', 'title'=>'Rolle wechseln','text'=>'Personal › Akte der Person öffnen › Reiter „Zugang & Rechte“ › bei „Rolle“ die neue Rolle wählen (z. B. Verwaltung statt Rezeption) › „Rolle wechseln“ und bestätigen. Das darf nur die Administration. Die Rechte richten sich danach nach der neuen Rolle, einzeln geänderte Rechte werden zurückgesetzt, und eine laufende Sitzung der Person endet. Die eigene Rolle ändert eine andere Administration. Alternativ: Administration › Benutzer & Sicherheit, Rolle in der Zeile der Person wählen.'],
            ['id'=>'nur-auswertungen', 'title'=>'Zugang nur für Auswertungen und Berichte','text'=>'Für Personen, die nur die Zahlen sehen sollen: Personal › Akte öffnen › „Zugang & Rechte“ › Rolle „Buchhaltung“, dann im Kasten „Ansicht & Startseite“ die Ansicht „Nur Auswertungen & Berichte“ wählen (beim ersten Mal „Vorlage: …“, sie wird angelegt) und speichern. Die Person startet direkt in Verwaltung › Auswertungen und sieht nur Auswertungen (Tagesbericht, Umsatz, Kasse, Zahlungen, Segmente, Storno) und Berichte (Statistik, Kurtaxe, Geschäftsentwicklung, Kennzahlen). Rechnungen, Kasse, Konten, DATEV und Lexware sind ausgeblendet und gesperrt; alles nur lesend.'],
            ['id'=>'startseite-festlegen', 'title'=>'Startseite festlegen','text'=>'Personal › Akte der Person öffnen › Reiter „Zugang & Rechte“ › Kasten „Startseite“. Dort steht, welche Seite die Person nach der Anmeldung öffnet. Einen Bereich wählen (z. B. E-Mail, Verwaltung, Kasse, Betrieb & Belegungsplan) oder die einfache Ansicht mit Kacheln und „Startseite speichern“ klicken; „Wie Ansicht/Rolle“ nimmt die persönliche Wahl zurück. Es gilt: Person vor Ansicht vor Rolle. Zur Wahl stehen nur Bereiche, die die Ansicht der Person zeigt. Seit beta.397 auch einzelne Seiten von Auswertungen und Berichte, z. B. „Berichte › Geschäftsentwicklung“, „Berichte › Kennzahlen“ oder „Auswertungen › Tagesbericht“: Die Person landet nach der Anmeldung direkt auf dieser Seite. Diese Wahl gibt es für Verwaltung, Administration und Buchhaltung, wenn die Ansicht „Verwaltung“ oder „Auswertungen & Berichte“ zeigt oder keine Ansicht gilt. Gilt ab der nächsten Anmeldung. Das darf nur die Administration. Zimmerservice, Frühstück und Hausmeister öffnen immer ihre eigene Seite.'],
            ['id'=>'prueferzugang', 'title'=>'Prüferzugang für Betriebsprüfung und Steuerberatung', 'text'=>'Administration › Benutzer & Sicherheit › Prüferzugang › Name (z. B. „Betriebsprüfung Finanzamt“) und „Gültig bis“ eintragen › „Prüferzugang anlegen“. NELVUO zeigt die PIN genau einmal; geben Sie sie der prüfenden Person persönlich. Der Zugang ist nur lesend und zeigt ausschließlich Rechnungen, Kasse und TSE, Buchungsjournal, Exporte (DSFinV-K, TSE-Export), Prüfpaket, Auswertungen und die Verfahrensdokumentation. Belegungsplan, Gästedaten, Personal und Einstellungen bleiben gesperrt. Jeder Zugriff, auch ein abgelehnter, steht im Protokoll des Zugangs. Am Ablaufdatum endet der Zugang von selbst; „Frist ändern“ verlängert ihn, „Beenden“ sperrt ihn sofort, „Neue PIN“ vergibt eine neue PIN.'],
            ['id'=>'datenschutz', 'title'=>'Datenschutz & Löschfristen (DSGVO)', 'text'=>'Administration › Benutzer & Sicherheit › Datenschutz & Löschfristen. Für jede Datenart (Buchungen ohne Beleg, Anfragen, Gästekartei, E-Mails, Angebote, Ibelsa-Spiegel) wählen Sie, wie lange NELVUO sie aufbewahrt, höchstens bis zur gesetzlich erlaubten Dauer. Steuerlich relevante Unterlagen (Rechnungen, Kasse, TSE, Journal, Buchungen mit Beleg) bleiben immer 8 bzw. 10 Jahre, gerechnet ab Ende des Kalenderjahres, und lassen sich nicht kürzer stellen. „Vorschau“ zeigt, was beim nächsten Lauf anonymisiert würde; „Löschlauf jetzt ausführen“ fragt vorher nach. Personenbezogene Angaben werden dabei unkenntlich gemacht, Beträge und Belege bleiben. Jeder Lauf steht im Protokoll. Den täglichen automatischen Lauf schalten Sie erst ein, wenn die Fristen mit Steuerberatung und Datenschutz abgestimmt sind; die offenen Fragen dazu stehen in der Hilfe und in der Verfahrensdokumentation.'],
            ['id'=>'personalakte', 'title'=>'Personalakte und Rechte', 'text'=>'Unter Personal führen Sie die Personalakte und legen fest, welche Rechte eine Person über ihre Rolle hinaus erhält oder nicht erhält.'],
        ],
        'tips'=>['Die Administration sollte nur wenige, vertrauenswürdige Personen erhalten.'],
    ],
    'kontrollansicht' => [
        'title'=>'Unterseiten prüfen (Kontrollansicht)', 'group'=>'Administration', 'icon'=>'⧉',
        'intro'=>'Der Knopf „⧉ Seiten prüfen“ öffnet ein großes Fenster mit allen Unterseiten von NELVUO. So kontrollieren Sie alles, ohne sich neu anzumelden.',
        'steps'=>[
            ['id'=>'seiten', 'title'=>'Welche Seiten', 'text'=>'Hauptsystem, Kasse und Frühstück in Tablet-Breite, die Handyseiten für Hausmeister und Zimmerservice, die einfache Ansicht je Benutzergruppe und die Buchungsformulare.'],
            ['id'=>'bedienung', 'title'=>'Bedienung', 'text'=>'Handy, Tablet und Volle Breite stellen die Breite um. „Eigenes Fenster“ öffnet die Seite außerhalb mit derselben Anmeldung.'],
            ['id'=>'hinweise', 'title'=>'Gut zu wissen', 'text'=>'Die Seiten arbeiten mit den echten Daten des Hauses. Was Sie im Rahmen speichern, ist wirklich gespeichert.'],
        ],
        'tips'=>['Den Knopf sieht nur, wer das Recht „Unterseiten zur Kontrolle öffnen“ hat.'],
    ],
    'google-hotels' => [
        'title'=>'Google Hotels', 'group'=>'Schnittstellen', 'icon'=>'G',
        'intro'=>'Mit Google Hotels erscheint Ihr Haus in der Google-Suche und in Google Maps mit Preisen, freien Terminen und einem kostenlosen Buchungslink. NELVUO nutzt dafür den Channel-Manager.',
        'steps'=>[
            ['id'=>'einrichten', 'title'=>'Einrichten', 'text'=>'Channel-Manager einrichten, dann unter Administration › Schnittstellen › Google Hotels Kartenposition, Beschreibung und Fotos eintragen und die Hausdaten senden. Im Channel-Manager den Kanal Google Hotel Search anlegen.'],
            ['id'=>'pruefliste', 'title'=>'Prüfliste', 'text'=>'Die Prüfliste zeigt, was für die Freischaltung noch fehlt. Name, Anschrift und Telefon müssen genau wie im Google-Unternehmensprofil lauten.'],
            ['id'=>'buchungen', 'title'=>'Buchungen', 'text'=>'Buchungen kommen wie Portalbuchungen automatisch in den Belegungsplan.'],
        ],
        'tips'=>['Google prüft neue Häuser etwa einmal pro Woche.'],
    ],
    'schnittstellen' => [
        'title'=>'Schnittstellen, API und Lizenz', 'group'=>'Schnittstellen', 'icon'=>'⌘',
        'intro'=>'Schnittstellen verbinden NELVUO kontrolliert mit anderen Systemen. Jede Verbindung braucht einen klaren Zweck und passende Berechtigungen.',
        'steps'=>[
            ['title'=>'API-Schlüssel verwalten','text'=>'Erstellen Sie Schlüssel nur für konkrete Anwendungen und speichern Sie sie sicher. Ein neuer Schlüssel kann einen alten ungültig machen.'],
            ['title'=>'Partner-API','text'=>'Externe Tools erhalten nur die Daten und Funktionen, die für ihre Aufgabe freigegeben sind.'],
            ['title'=>'Lizenzserver','text'=>'Der NHZ-Lizenzserver verwaltet Lizenz, Module und bereitgestellte Dokumente. Prüfen Sie dort den Modulstatus.'],
            ['id'=>'datenuebernahme', 'title'=>'Datenübernahme aus Ihrem derzeitigen Buchungssystem','text'=>'Die Übernahme erfolgt schrittweise und zunächst nur lesend. Jeder Import wird kontrolliert, bevor weitere Daten folgen.'],
        ],
        'tips'=>['Teilen Sie API-Schlüssel nie per E-Mail, Chat oder Screenshot.'],
    ],
    'verwaltung' => [
        'title'=>'Administration und System', 'group'=>'Administration', 'icon'=>'⚙',
        'intro'=>'In der Administration richten Sie das Haus ein. Nehmen Sie Änderungen ruhig und einzeln vor – vieles wirkt sich auf Rechnungen, Portale oder Formulare aus.',
        'steps'=>[
            ['id'=>'unternehmensdaten', 'title'=>'Unternehmensdaten','text'=>'Name, Anschrift, Steuerangaben, Bankdaten und Rechnungsfuß werden hier gepflegt.'],
            ['title'=>'Betriebsmodus','text'=>'Wählen Sie Hotel/Pension, Ferienwohnungen oder mehrere Objekte. Begriffe und Ansichten passen sich daran an.'],
            ['id'=>'updates', 'title'=>'Updates','text'=>'Prüfen Sie Version, Änderungsübersicht und Sicherung. Installieren Sie Updates geplant und nachvollziehbar.'],
            ['title'=>'Technische Einstellungen','text'=>'E-Mail, Drucker, Schnittstellen und Zweitmonitor werden nur von berechtigten Personen eingerichtet.'],
            ['id'=>'aenderungsprotokoll', 'title'=>'Änderungsprotokoll', 'text'=>'„Was ist neu“ zeigt alle Versionen, „Letzte Datenänderungen“ wer wann was geändert hat. Das Protokoll ist nur lesend.'],
            ['id'=>'technikdoku', 'title'=>'Technische Dokumentation', 'text'=>'Unter Administration › System lädt die Administration mit „Als ZIP herunterladen“ die vollständige technische Beschreibung von NELVUO herunter: Aufbau, Datenhaltung, Rollen und Rechte, alle Schnittstellen, Kasse und Rechnungen, Updates, Sicherung und Betrieb. Die Dateien (Markdown) öffnen Sie mit jedem Texteditor. Geben Sie sie bei Bedarf an Betriebsprüfung, Steuerberatung, Datenschutz oder Entwickler weiter. Sie enthält keine Zugangsdaten und keine Gästedaten und passt immer zur installierten Version.'],
            ['id'=>'datensicherung', 'title'=>'Lizenz und Datensicherung', 'text'=>'Lizenzstatus und Datensicherung stehen unter Administration › System. Prüfen Sie, dass die Sicherung regelmäßig läuft.'],
        ],
        'tips'=>['Vor größeren Änderungen erst prüfen, dann speichern und anschließend die betroffene Funktion testen.'],
    ],
    'vertrag' => [
        'title'=>'Vertrag und Rechtliches', 'group'=>'Administration', 'icon'=>'✍',
        'intro'=>'Unter Vertrag & Rechtliches finden Sie die Vertragsdokumente zwischen Ihrem Unternehmen und NHZ Systems und bestätigen sie elektronisch.',
        'steps'=>[
            ['id'=>'dokumente', 'title'=>'Dokumente', 'text'=>'Allgemeine Geschäftsbedingungen, Auftragsverarbeitung mit technischen und organisatorischen Maßnahmen, Haftungsausschluss für Kasse, TSE und Steuern sowie die Datenschutzinformation. Jedes Dokument lässt sich lesen und als PDF laden.'],
            ['id'=>'bestaetigen', 'title'=>'Elektronisch bestätigen', 'text'=>'Unternehmen, Name und Funktion eintragen, jedem Dokument zustimmen und den eigenen Namen als Unterschrift eintippen. Der Nachweis wird unveränderlich gespeichert.'],
            ['id'=>'siegel', 'title'=>'Online-Siegel', 'text'=>'NHZ Systems versiegelt den Nachweis online. „Online prüfen“ öffnet die Prüfseite.'],
        ],
        'tips'=>['Für Endeinrichtung und Kontrolle der TSE sowie die Meldung an das Finanzamt ist der Betrieb selbst verantwortlich.'],
    ],
    'hilfe' => [
        'title'=>'Hilfe, Probleme und Support', 'group'=>'Hilfe', 'icon'=>'?',
        'intro'=>'Probleme sind lösbar. Wichtig ist, ruhig zu bleiben und die Meldung genau festzuhalten.',
        'steps'=>[
            ['title'=>'Meldung lesen','text'=>'Notieren Sie Wortlaut, Zeitpunkt und die letzte Aktion. Machen Sie bei Bedarf einen Screenshot ohne sensible Gastdaten.'],
            ['title'=>'Nicht mehrfach klicken','text'=>'Warten Sie nach Speichern, Senden oder Stornieren auf die Rückmeldung. So vermeiden Sie doppelte Vorgänge.'],
            ['title'=>'Kontext-Hilfe öffnen','text'=>'Das Fragezeichen erklärt die aktuelle Seite. Mike kann Begriffe und übliche Abläufe verständlich erklären.'],
            ['id'=>'support', 'title'=>'Support kontaktieren','text'=>'Bei technischen Problemen nennen Sie Version, Bereich und Fehlermeldung. Bei steuerlichen Fragen wenden Sie sich an Ihre Fachleute.'],
            ['id'=>'mike', 'title'=>'Mike, Ihre Hilfe im Programm', 'text'=>'Der Knopf mit Mikes Bild neben dem Fragezeichen beantwortet Fragen zum Programm und zeigt, wo etwas zu finden ist. Jede Hilfeseite in NELVUO hat zusätzlich den Link „Im Handbuch lesen“, der direkt zur passenden Seite hier führt.'],
            ['id'=>'ideen', 'title'=>'Ideen und Wünsche', 'text'=>'Unter Mitgestalten › Ideen & Wünsche (in der einfachen Ansicht der Knopf oben) öffnet sich ein Formular im Programm. Wählen Sie den Bereich (vorbelegt mit der Seite, auf der Sie gerade sind), die Art (neue Funktion, Verbesserung oder Fehler), einen Titel, eine Beschreibung und die Dringlichkeit. Ihr Name, Ihre Rolle und der Betrieb gehen automatisch mit; Gästedaten gehören nicht hinein. Unter „Meine Vorschläge“ sehen Sie, ob NHZ Systems den Vorschlag prüft, plant oder umgesetzt hat, und die Antwort.'],
        ],
        'tips'=>['Senden Sie niemals PINs, API-Schlüssel oder Zahlungsdaten an den Support.'],
    ],
    'neuigkeiten' => [
        'title'=>'Neu in NELVUO', 'group'=>'Hilfe', 'icon'=>'★',
        'intro'=>'Hier steht, was sich in NELVUO zuletzt geändert hat – kurz und verständlich. Die vollständige Liste finden Sie im Programm unter Änderungsprotokoll › „Was ist neu“.',
        'steps'=>[
            ['id'=>'beta-397', 'title'=>'NELVUO beta.397 · 24.11.2026: Geschäftsentwicklung als Startseite', 'text'=>'Als Startseite lassen sich jetzt auch einzelne Seiten von Auswertungen und Berichte wählen, zum Beispiel Berichte › Geschäftsentwicklung. Wer so eingestellt ist, sieht nach der Anmeldung sofort diese Seite. Einstellen in der Personalakte unter „Zugang & Rechte“ › Startseite. Siehe Seite Personal, Rechte und Sicherheit › Startseite festlegen.'],
            ['id'=>'beta-396', 'title'=>'NELVUO beta.396 · 24.11.2026: Plastischere Übergänge im Belegungsplan', 'text'=>'Die schrägen An- und Abreise-Enden der Balken haben jetzt eine feine dunkle Kante, bei der Anreise eine helle Lichtkante und bei der Abreise einen weichen Schatten. Der Glanz auf den Balken ist etwas kräftiger. Am Wechseltag heben sich abreisender und anreisender Gast so deutlich voneinander ab. Im Druck bleibt alles schlicht.'],
            ['id'=>'beta-395', 'title'=>'NELVUO beta.395 · 23.11.2026: Vorschläge von DeepSeek funktionieren wieder', 'text'=>'DeepSeek hat sein bisheriges Modell deepseek-chat abgeschaltet; deshalb kamen keine Vorschläge. NELVUO nutzt jetzt deepseek-flash und stellt alte Einträge selbst um. Der Knopf „Vorschlag von DeepSeek“ zeigt, dass gerade gerechnet wird, und klappt etwas nicht, steht der Grund dauerhaft an der Mail.'],
            ['id'=>'beta-394', 'title'=>'NELVUO beta.394 · 23.11.2026: Zwischen den Vorschlägen von Claude und DeepSeek umschalten', 'text'=>'An jeder Mail stehen jetzt gleichwertig die Knöpfe „Vorschlag von Claude“ und „Vorschlag von DeepSeek“. Ein Klick schaltet den Antworttext zwischen beiden Vorschlägen hin und her, ohne neu zu rechnen; eigene Änderungen gehen nicht ohne Nachfrage verloren. „Neu auswerten“ zeigt, welche KI rechnet. Siehe Seite Mail, Vorlagen und Automailing › Zwei KI-Anbieter.'],
            ['id'=>'beta-393', 'title'=>'NELVUO beta.393 · 23.11.2026: Jede KI-Antwort zeigt, von welcher KI sie stammt', 'text'=>'Antwortvorschläge im Posteingang tragen jetzt eine farbige Marke ihrer KI (Claude oder DeepSeek) mit Modell, auch über dem Antwortfeld. Nach dem Senden steht an der Mail, in der Versandliste und im Änderungsprotokoll, welcher Vorschlag verwendet wurde und ob er geändert wurde. Der Gast sieht davon nichts. Siehe Seite Mail, Vorlagen und Automailing › Zwei KI-Anbieter.'],
            ['id'=>'beta-392', 'title'=>'NELVUO beta.392 · 23.11.2026: DeepSeek als zweiter KI-Anbieter im Posteingang', 'text'=>'Neben Claude kann NELVUO jetzt DeepSeek nutzen, und zwar parallel: Sie legen fest, wer neue Mails automatisch auswertet (erster Anbieter, DeepSeek oder beide mit zwei Vorschlägen zum Vergleich), und bei Ausfall springt der andere ein. An jeder Mail holt ein Knopf den zweiten Vorschlag, „Diesen Vorschlag übernehmen“ setzt ihn in die Antwort. DeepSeek ist ein Anbieter aus China: Ohne Ihre ausdrückliche Zustimmung gehen Mails nur ohne Name, Adresse, Telefon, E-Mail und IBAN dorthin. Siehe Seite Mail, Vorlagen und Automailing › Zwei KI-Anbieter.'],
            ['id'=>'beta-391', 'title'=>'NELVUO beta.391 · 23.11.2026: Aufschlag Einzelbelegung je Zuschlagsregel', 'text'=>'Jede Regel in den Zuschlägen und dynamischen Preisen kann jetzt einen Aufschlag für Einzelbelegung haben: ein fester Euro-Betrag je Nacht, wenn ein Doppelzimmer nur mit einer Person belegt ist. Er gilt online, an der Rezeption und bei den Portalen (Preis für eine Person). Siehe Seite Zuschläge und dynamische Preise › Aufschlag Einzelbelegung.'],
            ['id'=>'beta-390', 'title'=>'NELVUO beta.390 · 23.11.2026: Mindestaufenthalt, Mindestbelegung und Frühstück je Zuschlagsregel', 'text'=>'In den Zuschlägen und dynamischen Preisen kann jede Regel jetzt Buchungsbedingungen haben: mindestens so viele Nächte, Doppelzimmer nur mit 2 Personen, nur mit Frühstück. So werden zum Beispiel am Nürburgring-Wochenende keine Doppelzimmer mehr für eine Nacht mit einer Person ohne Frühstück weggebucht. Online und bei den Portalen gilt das sofort, mit verständlichem Hinweis für den Gast; die Rezeption darf nach Rückfrage trotzdem buchen. Siehe Seite Zuschläge und dynamische Preise › Buchungsbedingungen.'],
            ['id'=>'beta-389', 'title'=>'NELVUO beta.389 · 23.11.2026: Ideen & Wünsche als Formular im Programm', 'text'=>'Vorschläge schicken Sie jetzt direkt aus NELVUO an NHZ Systems, ohne fremde Webseite: Unter Mitgestalten › Ideen & Wünsche wählen Sie den Bereich (vorbelegt mit der aktuellen Seite), die Art, Titel, Beschreibung und Dringlichkeit. Absender und Betrieb setzt NELVUO selbst. Unter „Meine Vorschläge“ stehen Status (Eingegangen, In Prüfung, Geplant, Umgesetzt, Nicht geplant) und die Antwort von NHZ Systems; neue Rückmeldungen sind markiert.'],
            ['id'=>'beta-388', 'title'=>'NELVUO beta.388 · 23.11.2026: Ablage am Rezeptions-PC und Kassenabschluss als PDF', 'text'=>'Der Tagesabschluss der Kasse läuft jetzt jeden Tag automatisch beim Tageswechsel, und jeder Abschluss wird als unveränderbare PDF/A mit allen Unterlagen gespeichert. Mit dem Swissbit-Stick legt die TSE-Brücke Datensicherung, TSE-Export und diese PDFs automatisch in einen wählbaren Ordner am Rezeptions-PC, schreibgeschützt und mit Prüfsummen. Siehe Seite Kasse, Bon und TSE › Ablage am Rezeptions-PC und › Täglicher Kassenabschluss als PDF.'],
            ['id'=>'beta-387', 'title'=>'NELVUO beta.387 · 23.11.2026: Prüferzugang und Datenschutz & Löschfristen', 'text'=>'Für eine Betriebsprüfung legt die Administration jetzt mit einem Klick einen eigenen Prüferzugang an: nur lesend, nur Rechnungen, Kasse, Journal, Exporte, Prüfpaket und Verfahrensdokumentation, mit Ablaufdatum und Protokoll jedes Zugriffs. Neu ist auch „Datenschutz & Löschfristen“: Für Gäste- und Kontaktdaten ohne steuerliche Bedeutung wählen Sie die Aufbewahrungsdauer, steuerlich relevante Unterlagen bleiben immer 8 bzw. 10 Jahre. Vorschau, Löschlauf mit Rückfrage und Protokoll; der automatische Lauf ist ab Werk aus. Siehe Seite Personal, Rechte und Sicherheit › Prüferzugang und › Datenschutz & Löschfristen.'],
            ['id'=>'beta-386', 'title'=>'NELVUO beta.386 · 23.11.2026: Betriebs-Registrierung mit Nummernblock', 'text'=>'Jeder Betrieb hat jetzt eine feste Kundennummer und eine Hotel-PIN, vergeben vom NHZ-Lizenzserver. Darunter liegt ein Nummernblock für Kassen (K01 bis K09) und Kassenplätze (T01 bis T99): Ihre bisherigen Kassenplätze wie Rezeption und Restaurant sind automatisch übernommen, neue bekommen beim ersten Bon die nächste Nummer. Die bestehende Kassen-Seriennummer bleibt unverändert. Zu finden unter Administration › System › Betrieb und Nummernblock, außerdem in den ELSTER-Angaben und im Inbetriebnahmebeleg.'],
            ['id'=>'beta-385', 'title'=>'NELVUO beta.385 · 23.11.2026: TSE-Karte mit Zertifikaten, ELSTER-Angaben und Inbetriebnahmebeleg', 'text'=>'Unter Verwaltung › Kasse & Nachschau zeigt eine neue Karte auf einen Blick, ob die TSE arbeitet, und führt direkt zu Transaktionsprotokoll, TSE-Export, DSFinV-K, Kassenabschlüssen (Z-Bon) und den TSE-Informationen. Dort stehen alle Angaben für die ELSTER-Meldung, der Typ der Zahlart nach DSFinV-K je Zahlweg und der Inbetriebnahmebeleg zum Drucken. Das Zertifikat der TSE liest die TSE-Brücke selbst vom Stick, es lässt sich herunterladen und steht jetzt auch im DSFinV-K-Export.'],
            ['id'=>'beta-384', 'title'=>'NELVUO beta.384 · 22.11.2026: Prüfbereitschaft für Kassen-Nachschau und Betriebsprüfung', 'text'=>'Unter Administration › Kasse & Finanzen › Verfahrensdokumentation zeigt eine Ampel, ob alles bereit ist, falls das Finanzamt kommt: TSE, Tagesabschlüsse, TSE-Export, ELSTER-Meldung, Prüfsummen, Datensicherung und Dokumentation. Das Änderungsprotokoll wird jede Nacht zusätzlich mit einer Prüfsumme gesichert, sodass auch ein Eingriff direkt in der Datenbank auffällt. Das Prüfpaket enthält jetzt auch den Protokollauszug und die Verfahrensdokumentation. Neues Feld für das Datum der ELSTER-Meldung.'],
            ['id'=>'beta-383', 'title'=>'NELVUO beta.383 · 22.11.2026: Technische Dokumentation zum Herunterladen', 'text'=>'NELVUO ist jetzt vollständig technisch beschrieben, in 20 Kapiteln von Aufbau und Datenhaltung über Rechte und Schnittstellen bis zu Kasse, Rechnungen, Updates und Betrieb. Die Administration lädt sie unter Administration › System › „Technische Dokumentation“ als ZIP herunter. Gedacht für Betriebsprüfung, Steuerberatung, Datenschutz und Entwickler; ohne Zugangsdaten und ohne Gästedaten.'],
            ['id'=>'beta-382', 'title'=>'NELVUO beta.382 · 22.11.2026: An- und Abreise diagonal im Belegungsplan', 'text'=>'Die Balken im Belegungsplan haben jetzt schräge Enden wie im klassischen Hotelplan: Am Anreisetag füllt die Buchung das Dreieck unten rechts, am Abreisetag das Dreieck oben links. Am Wechseltag sieht man so auf einen Blick, wer geht und wer kommt. Alle Farben bleiben, wie sie sind. Wer lieber die geraden Balken möchte, schaltet vorn in der Legende „An-/Abreise diagonal“ aus (gilt je Arbeitsplatz).'],
            ['id'=>'beta-381', 'title'=>'NELVUO beta.381 · 22.11.2026: Angebot mit Zimmerblockade', 'text'=>'Über der Belegungsmatrix gibt es den Knopf „Angebot“, im Posteingang „Mit Angebot antworten“. Sie wählen freie Zimmer, NELVUO rechnet die Preise wie bei einer Buchung (auch Zuschläge und dynamische Preise) und hält die Zimmer bis zum Ende der Gültigkeit frei – im Plan grün gestrichelt. Danach werden sie automatisch wieder frei. Nimmt der Gast an, macht ein Klick auf „Angenommen: fest buchen“ daraus feste Buchungen zum angebotenen Preis.'],
            ['id'=>'beta-380', 'title'=>'NELVUO beta.380 · 22.11.2026: Eigene Danke-Seite für Fastenbuchungen', 'text'=>'Nach dem Absenden kommen Gäste jetzt je nach Buchung auf eine eigene Danke-Seite: Direktbuchungen (Zimmer, Arrangements) auf die Danke-Seite des Hotels, Fastenbuchungen auf die Danke-Seite der Fasten-Website, auch wenn eine Fastenrate im normalen Zimmerformular gewählt wurde. Beide Seiten tragen Sie unter Administration › Betrieb › Gäste & Mails › Buchungsformular ein; beim Quellenhof sind https://badbertrich.com/danke/ und https://mikemuellers.com/danke vorbelegt. So zählt jede Website ihre eigenen Buchungen (Conversion). Siehe Eigene Onlinebuchung › Kostenpflichtig buchen und Danke-Seite.'],
            ['id'=>'beta-379', 'title'=>'NELVUO beta.379 · 21.11.2026: WordPress-Plugin sofort aktuell', 'text'=>'Ist NELVUO neuer als das Plugin auf Ihrer Website, lässt das Plugin WordPress die neue Fassung gleich im Hintergrund installieren. Neue Funktionen wie der Direktbucher-Vorteil erscheinen so wenige Minuten nach dem Update auf der Website. Einmalig muss ein älteres Plugin noch per „Plugin herunterladen“ und „Ersetzen“ auf 1.379 gebracht werden.'],
            ['id'=>'beta-378', 'title'=>'NELVUO beta.378 · 21.11.2026: Überall „Buchung“, Plugin aktualisiert sich selbst', 'text'=>'Das Buchungsformular sagt jetzt auch in den letzten Fehlermeldungen „Buchung“ statt „Anfrage“, in allen 12 Sprachen; der Hinweis bleibt, dass die Buchung erst mit der Bestätigung des Hotels rechtsverbindlich zustande kommt. Das WordPress-Plugin installiert neue Fassungen ab jetzt automatisch (einmalig vorher noch „Jetzt aktualisieren“ klicken). Der Direktbucher-Vorteil steht hervorgehoben rechts in „Ihre Buchung“, sobald der Aufenthalt passt. Die Hotelmail zu neuen Buchungen nennt, bis wann ein Zimmer freigehalten wird.'],
            ['id'=>'beta-377', 'title'=>'NELVUO beta.377 · 21.11.2026: Direktbucher-Vorteil im Buchungsformular', 'text'=>'Das Buchungsformular (eigene Buchungsseite und WordPress-Plugin) kann jetzt eine Aktion für Direktbucher zeigen, zum Beispiel „ab 2 Nächten mit Frühstück einmal 3 Stunden Thermalbaden in der Vulkaneifel-Therme inklusive“ für Aufenthalte vom 01. bis 20.12.2026. Der Gast sieht in seiner Sprache, ob sein Aufenthalt die Bedingungen erfüllt. Nach dem Übernehmen steht der Vorteil in der Buchungsakte unter Leistungen und in Bestätigung und Begrüßung vor Anreise. Einstellen unter Administration › Gäste & Mails › Buchungsformular.'],
            ['id'=>'beta-376', 'title'=>'NELVUO beta.376 · 20.11.2026: Feiertagszeiten und Aushänge als Anhang', 'text'=>'Der Feiertags-Hinweis nennt jetzt die Öffnungszeiten der Vulkaneifel-Therme an Weihnachten und Silvester und alle Restaurants von Bad Bertrich mit Ruhetagen und Betriebsferien (Aushang „Wo gibt\'s was?“), dazu den Hinweis auf kurzfristige Änderungen. Aushänge wie „Wo gibt\'s was?“ lassen sich als Bild oder PDF an Bestätigung und Begrüßung anhängen, mit Ablaufdatum. Der Anfahrtshinweis enthält den Google-Maps-Link zum Privatparkplatz.'],
            ['id'=>'beta-375', 'title'=>'NELVUO beta.375 · 20.11.2026: Hinweis zur Anfahrt präzisiert', 'text'=>'Der Anfahrtshinweis in Bestätigung und Begrüßung sagt jetzt in allen 9 Sprachen: Umleitung bei Anreise aus Richtung Frankfurt, aus Köln, Belgien und Luxemburg nicht betroffen; zum Hotel immer über die Einfahrt West von Bad Bertrich; kostenpflichtiger Privatparkplatz bei Google Maps; bis zu 70 m in die Fußgängerzone hineinfahren erlaubt. Den Google-Maps-Link trägt das Haus unter Gäste & Mails › Automatische Mails ein.'],
            ['id'=>'beta-374', 'title'=>'NELVUO beta.374 · 20.11.2026: Umleitung und Gastronomie an den Feiertagen', 'text'=>'Bestätigung und Begrüßung vor Anreise nennen jetzt in allen 9 Gastsprachen die Umleitung zur Anfahrt (Alf (Fabrik) → Kinderbeuren → Bad Bertrich) und die Lage in der Gastronomie an den Feiertagen: Reservierung notwendig, kein eigenes Restaurant und keine Silvesterparty im Haus, Silvesterparty im Fürstenhof, Öffnungszeiten von Therme und Restaurants. Beide Hinweise sind einzeln schaltbar und haben ein Ablaufdatum; der Gastro-Hinweis endet nach dem 31.12.2026 von selbst. Siehe Seite Gäste und Mails › „Umleitung und Gastronomie an den Feiertagen“.'],
            ['id'=>'beta-373', 'title'=>'NELVUO beta.373 · 20.11.2026: „Gut zu wissen“ und alle Sprachen der Hotelwebsite', 'text'=>'Jede Buchungsbestätigung nennt jetzt in der Sprache des Gastes: Anreise ab 10 Uhr, Zimmer garantiert ab 15 Uhr, Parken und Thermalbaden in der Vulkaneifel-Therme schon vorher, Bezahlung bei Anreise (Karte bevorzugt, bar möglich, kein American Express). Gästemails gibt es jetzt in allen Sprachen der Hotelwebsite, neu Französisch, Spanisch, Russisch, Türkisch, Persisch und Arabisch; die Buchungsformulare haben 12 Sprachen. Siehe Seite Gäste und Mails › „Gut zu wissen“.'],
            ['id'=>'beta-372', 'title'=>'NELVUO beta.372 · 20.11.2026: Zugang nur für Auswertungen und Berichte', 'text'=>'Neue Ansicht „Nur Auswertungen & Berichte“: Wer sie hat, sieht nach der Anmeldung direkt die Auswertungen und daneben nur noch die Berichte, alles nur lesend. In der Personalakte unter „Zugang & Rechte“ lassen sich jetzt Ansicht und Startseite zusammen wählen. Siehe Seite Personal, Rechte und Sicherheit › Zugang nur für Auswertungen und Berichte.'],
            ['id'=>'beta-371', 'title'=>'NELVUO beta.371 · 20.11.2026: Buchung statt Anfrage, fester Anreisetag beim Fasten', 'text'=>'Die Buchungsformulare für Zimmer, Fastenkuren und Arrangements (eigene Buchungsseite und WordPress-Plugin) sprechen jetzt von „Buchung“ statt „Anfrage“. Der Knopf heißt „Kostenpflichtig buchen“, darunter steht, dass die Buchung erst mit der Bestätigung des Hotels per E-Mail rechtsverbindlich zustande kommt; die Danke-Seite sagt „Vielen Dank für Ihre Buchung“. Bei Fastenkuren lässt sich online nur der feste Anreisetag der Rate wählen (z. B. sonntags). Stammgäste setzen für einen anderen Tag den Haken „Ich bin Stammgast“; die Buchung kommt dann mit Rückfrage an, und NELVUO zeigt, ob es schon eine frühere Fastenbuchung mit derselben E-Mail-Adresse gibt. Reine Info-Fragen gehören ins Kontaktformular der Website.'],
            ['id'=>'beta-370', 'title'=>'NELVUO beta.370 · 20.11.2026: Startseite je Benutzer festlegen', 'text'=>'In der Personalakte unter „Zugang & Rechte“ legt die Administration jetzt fest, mit welcher Seite eine Person nach der Anmeldung startet, zum Beispiel E-Mail für das Sekretariat, Verwaltung für die Buchhaltung oder die einfache Ansicht für die Rezeption. Gilt ab der nächsten Anmeldung. Siehe Seite Personal, Rechte und Sicherheit › Startseite festlegen.'],
            ['id'=>'beta-369', 'title'=>'NELVUO beta.369 · 19.11.2026: Check-in am Anreisetag zurücknehmen', 'text'=>'Wurde ein Gast versehentlich eingecheckt, lässt sich das am Anreisetag mit „Check-in zurücknehmen“ rückgängig machen (Buchungsakte, Rechtsklick im Belegungsplan, einfache Ansicht). Die Buchung ist danach wieder erwartet, das Zimmer wieder sauber; der Vorgang steht im Änderungsverlauf.'],
            ['id'=>'beta-368', 'title'=>'NELVUO beta.368 · 19.11.2026: Gastsuche im Belegungsplan', 'text'=>'Über dem Belegungsplan steht jetzt das Feld „Gast suchen …“. Ab 2 Zeichen erscheinen alle passenden Buchungen als Liste, auch vergangene und künftige, mit Zeitraum, Zimmer und Stand. Gefunden werden auch der zweite Gast und die buchende Firma. Ein Klick öffnet die Buchungsakte, „im Plan“ springt zur Buchung. Siehe Betrieb und Buchungsplan › Gast suchen.'],
            ['id'=>'beta-367', 'title'=>'NELVUO beta.367 · 19.11.2026: Rolle direkt in der Personalakte wechseln', 'text'=>'In der Personalakte unter „Zugang & Rechte“ kann die Administration die Rolle jetzt direkt wechseln, zum Beispiel aus einer Rezeptionskraft eine Verwaltungskraft machen: Rolle wählen, „Rolle wechseln“ klicken, bestätigen. Die Rechte passen sich der neuen Rolle an, eine laufende Sitzung der Person endet. Siehe Seite Personal, Rechte und Sicherheit › Rolle wechseln.'],
            ['id'=>'beta-366', 'title'=>'NELVUO beta.366 · 19.11.2026: Hund bei Fastenaufenthalten wählbar', 'text'=>'Der Hund (Haustier-Produkt) lässt sich jetzt zu jedem Fastenaufenthalt dazubuchen, wie der Yoga-Aufschlag. Im Fastenformular und im WordPress-Plugin steht er bei den Extras; mehrmals antippen bedeutet mehrere Tiere. Berechnet wird je Tier und Nacht, zusätzlich zum Preis der Fastenkur. An der Rezeption kommt er über „Weitere Produkte“ mit Anzahl in die Buchung. Preis und Text stehen unter Administration › Preise › Produkte.'],
            ['id'=>'beta-365', 'title'=>'NELVUO beta.365 · 19.11.2026: Zweiter Gast in der Anrede, Firma als Buchender', 'text'=>'Im Formular „Neue Reservierung“ steht vor dem Namen jetzt die Anrede (Frau, Herr, Frau Dr., Herr Dr., Familie). Bei zwei Personen lässt sich ein zweiter Gast eintragen; Buchungsbestätigung, Begrüßung, Dank und Stornobestätigung nennen dann beide, z. B. „Sehr geehrte Frau Muster, sehr geehrter Herr Beispiel“. Mit dem Haken „Eine Firma bucht“ wird eine Firma mit Anschrift Rechnungsempfänger (im Datenbestand suchen oder neu erfassen): Rechnung, Stornorechnung, Inforechnung und Angebot gehen an die Firma, der Gast bleibt der Gast. In der Buchungsakte ändert der Knopf „Zweiter Gast und Firma“ beides nachträglich.'],
            ['id'=>'beta-364', 'title'=>'NELVUO beta.364 · 18.11.2026: Belegungsplan scrollt am Ende weiter', 'text'=>'Wer mit dem Mausrad über dem Belegungsplan nach unten scrollt, kommt jetzt ohne Umweg weiter: Ist das untere Ende der Zimmerliste erreicht, scrollt die ganze Seite weiter, auch wenn die Maus noch im Plan steht. Waagerechtes Wischen blättert wie bisher tageweise durch den Plan.'],
            ['id'=>'beta-360', 'title'=>'NELVUO beta.360 · 17.11.2026: Mailing an Anreisen', 'text'=>'Neu unter Mail und Mailings › Schreiben & Versand: „Mailing an Anreisen“. Eine Mail an alle Gäste mit Anreise im gewählten Zeitraum, auf Wunsch nur an Fastengäste. NELVUO sucht die Empfänger selbst heraus (auch Ibelsa-Buchungen), jeder Gast bekommt eine eigene Mail mit seinem Namen. Ein Textvorschlag für Fasten-Anreisen enthält den Knopf „Zum Fastengast-Begleiter“ und den Zugangscode; ein Stornolink kommt nie hinein.'],
            ['id'=>'beta-359', 'title'=>'NELVUO beta.359 · 17.11.2026: Fastengast-Begleiter und Google-Bewertung für Fastengäste', 'text'=>'Buchungen mit Fastenrate oder Fastenarrangement bekommen in der Buchungsbestätigung und in der Begrüßung vor Anreise den Knopf „Zum Fastengast-Begleiter“ mit dem Zugangscode daneben (ab Werk mikemuellers.com/fastenbereich und Code 222222). Im Dank nach Abreise bekommen nur Fastengäste zusätzlich den Knopf „Bewertung auf Google abgeben“. Adresse, Code, Google-Link und die Schalter stehen unter Administration › Betrieb › Gäste & Mails › Automatische Mails im Kasten „Fastengast-Begleiter“. Eigene Vorlagen können den Platz mit {{fasten_begleiter_link}}, {{fasten_begleiter_code}} und {{fasten_review_link}} selbst bestimmen.'],
            ['id'=>'beta-358', 'title'=>'NELVUO beta.358 · 17.11.2026: Stornoknopf in der Buchungsbestätigung', 'text'=>'In der Buchungsbestätigung für Direktbuchungen steht statt des langen Stornolinks jetzt ein blauer Knopf „Buchung kostenfrei stornieren“ (englisch und niederländisch übersetzt). Das gilt auch für die mitgelieferten Vorlagen und für eigene Vorlagen mit dem Platzhalter {{storno_link}}. Mailprogramme, die nur Text anzeigen, sehen weiter den Link, damit der Gast immer stornieren kann.'],
            ['id'=>'beta-357', 'title'=>'NELVUO beta.357 · 17.11.2026: Stornokosten nur auf den reinen Übernachtungspreis', 'text'=>'Stornokosten und Kosten bei Nichtanreise (No-Show) berechnet NELVUO nur noch auf den reinen Übernachtungspreis, bei Arrangements mit Anteilen (z. B. Fasten) auf den Übernachtungsanteil. Frühstück, Kurtaxe, Parken, Wellness, Produkte, Arrangement-Leistungen und Zimmerbelastungen bleiben immer außen vor. Die lange Produktauswahl „Bei Stornierung nicht berechnet“ in den Stornobedingungen gibt es deshalb nicht mehr. Die Rechnung nennt „… % des Übernachtungspreises“. Außerdem lässt sich eine Gruppenbuchung wieder ohne Fehler stornieren.'],
            ['id'=>'beta-356', 'title'=>'NELVUO beta.356 · 17.11.2026: Haarlinien zwischen Ober- und Unterreitern', 'text'=>'In der Administration und in der Verwaltung stehen oben die Gruppen (z. B. Betrieb, Kasse & Finanzen, System) und darunter die Seiten der gewählten Gruppe. Jetzt verbindet eine feine Linie die gewählte Gruppe mit ihren Seiten darunter; der Weg zur gerade geöffneten Seite ist etwas kräftiger. So sieht man auf einen Blick, welche Seiten zu welcher Gruppe gehören. Auf schmalen Bildschirmen, wenn die Gruppen in zwei Zeilen stehen, bleibt es bei der einfachen Trennlinie.'],
            ['id'=>'beta-355', 'title'=>'NELVUO beta.355 · 17.11.2026: Arrangements und Raten – nur genutzte Produkte, „Produkt hinzufügen“', 'text'=>'Beim Bearbeiten eines Arrangements oder einer Rate stand bisher jedes Produkt des Katalogs mit Haken in einer langen Liste. Jetzt gibt es einen eigenen Bereich „Produkte und Zusatzleistungen“ zum Aufklappen. Zugeklappt nennt er die gewählten Produkte, aufgeklappt zeigt er nur diese mit Anzahl und „im Preis enthalten“ oder „wählbar (Aufpreis)“. Weitere Produkte kommen über „+ Produkt hinzufügen“ aus dem Pool aller übrigen Produkte, mit Suche nach Name oder Nummer. Haken entfernen und speichern nimmt ein Produkt wieder heraus; es steht dann wieder im Pool. Bei Raten gilt das für die Bestandteile im Ratenpreis und die Zusatzprodukte. Preise und Buchungen ändern sich dadurch nicht.'],
            ['id'=>'beta-354', 'title'=>'NELVUO beta.354 · 17.11.2026: Arrangements – nur Frühstück und Tageskarte enthalten', 'text'=>'Bei Arrangements wie „Drei/Vier/Sechs Nächte ein Kleiner Urlaub mit Sauna und Thermalbaden“ zeigte das Buchungsformular alle Leistungen unter „Enthalten“. Jetzt sind nur Frühstück und die Thermalbaden-Tageskarte mit Sauna im Preis enthalten. Parken, Thermalbaden 3h ohne Sauna, Thermalbaden 2h mit Sauna, Haustierrate usw. sind wählbar und lassen sich im Webformular und im WordPress-Plugin als Extras dazubuchen. Der Arrangementpreis bleibt gleich. Die Umstellung passiert einmal beim Update (nur Arrangements mit festem Preis); einzelne Produkte lassen sich unter Administration › Preise › Arrangements weiter auf „enthalten“ oder „wählbar“ stellen.'],
            ['id'=>'beta-353', 'title'=>'NELVUO beta.353 · 17.11.2026: Ibelsa-Einträge im Belegungsplan anklickbar', 'text'=>'Gestrichelte Balken „Ibelsa · Name“ im Belegungsplan sind Aufenthalte, die nur in Ibelsa stehen und noch keine NELVUO-Buchung sind. Ein Klick zeigt jetzt die Angaben aus Ibelsa und den Grund, warum noch keine NELVUO-Buchung besteht (zum Beispiel: Zimmer in NELVUO schon belegt, mit Knopf zur überschneidenden Buchungsakte). Ist das Zimmer frei, legt „Als NELVUO-Buchung übernehmen“ die Buchung sofort an und öffnet die Buchungsakte.'],
            ['id'=>'beta-352', 'title'=>'NELVUO beta.352 · 16.11.2026: Fastenformular „Buchung Ihres Fastenaufenthaltes“', 'text'=>'Das Fastenformular (eigene Buchungsseite und WordPress-Plugin) heißt jetzt „Buchung Ihres Fastenaufenthaltes“, darunter steht „Fest gebucht erst durch Bestätigung des Hotels.“ Der Knopf heißt „Kostenpflichtig buchen“; darüber erfährt der Gast, dass die Buchung kostenpflichtig ist, mit der Bestätigung des Hotels fest wird und innerhalb von 24 Stunden nach der Bestätigung über den Link in der Bestätigungsmail kostenlos storniert werden kann. In allen sechs Sprachen.'],
            ['id'=>'beta-351', 'title'=>'NELVUO beta.351 · 16.11.2026: Zusatzleistungen nur zu bestimmten Terminen (Yoga)', 'text'=>'Ein Produkt kann eigene Termine mit eigenem Preis bekommen (Administration › Preise › Produkte › Bearbeiten › „Nur zu bestimmten Terminen buchbar“: Anreise- und Abreisetag, Bruttopreis). Gäste sehen es im Formular nur, wenn die Anreise in einen Termin fällt. Der Yoga-Aufschlag (10 Einheiten, pro Person) ist mit den fünf Yoga-Terminen 2027 zu je 100 € eingetragen und bei den Fastenkuren zubuchbar.'],
            ['id'=>'beta-350', 'title'=>'NELVUO beta.350 · 16.11.2026: Fastenkuren einheitlich „bis“ und „ab“', 'text'=>'Alle Fastenkuren stehen jetzt als eigene Angebote „bis 02.01.2027“ und „ab 03.01.2027“ im Formular, auch 7 und 21 Nächte. Preise und bestehende Buchungen bleiben gleich.'],
            ['id'=>'beta-349', 'title'=>'NELVUO beta.349 · 16.11.2026: Fasten – Einzelzimmer-Aufschlag zubuchbar', 'text'=>'Auch der „Aufschlag Doppel für Einzel Fasten“ ist jetzt zubuchbar statt enthalten. Bei den Fastenkuren steckt nur Thermalbaden 3h im Preis.'],
            ['id'=>'beta-348', 'title'=>'NELVUO beta.348 · 16.11.2026: Fastenkuren – enthalten oder zubuchbar', 'text'=>'Bei Fastenkuren und Arrangements ist jedes Produkt entweder im Preis enthalten oder zubuchbar. Das Buchungsformular nennt unter „Enthalten“ nur noch, was im Preis steckt (bei Fasten: Thermalbaden 3h). Parken, Thermalbaden 2h, Tageskarte, Haustier und der Einzelzimmer-Aufschlag stehen als „Zubuchbar“ und lassen sich in der Buchungsstrecke unter „Extras dazubuchen“ mit Preis dazubuchen. Die Preise der Kuren bleiben gleich.'],
            ['id'=>'beta-347', 'title'=>'NELVUO beta.347 · 16.11.2026: Tagespreise mit Monatsauswahl und Sprungleiste', 'text'=>'Neue Ansicht „Tagespreise“ für alle Mitarbeiter: Monat wählen, je Zimmerkategorie die freien Zimmer und je Rate der Preis jeder Nacht mit den dynamischen Preisen. In der einfachen Ansicht stehen beim Öffnen einer Kachel alle Kacheln als Knöpfe oben, so springen Sie direkt weiter. Siehe Seiten Tagespreise und Einfache Ansicht.'],
            ['id'=>'beta-346', 'title'=>'NELVUO beta.346 · 16.11.2026: Kopie aller ausgehenden Mails zur Kontrolle', 'text'=>'Unter Mail › Einrichtung › Absenderprofil gibt es das Feld „Kopie aller ausgehenden Mails an (Kontrolle)“. Eingetragen, bekommt diese Adresse jede Mail, die NELVUO verschickt, als unsichtbare Kopie, auch die Hinweise ans Haus. Leer = aus. Siehe Seite Mail, Abschnitt „Kopie aller ausgehenden Mails zur Kontrolle“.'],
            ['id'=>'beta-345', 'title'=>'NELVUO beta.345 · 16.11.2026: Ein Website-Schlüssel je Website', 'text'=>'Das Buchungsformular läuft jetzt auf mehreren WordPress-Websites gleichzeitig, z. B. badbertrich.com und das Fastenformular auf mikemuellers.com. Jede Website bekommt unter Administration › Gäste & Mails › WordPress-Plugin ihren eigenen Schlüssel; ein neuer Schlüssel macht die anderen nicht mehr ungültig. Die Liste zeigt je Website die letzte Anfrage und die Plugin-Fassung.'],
            ['id'=>'beta-344', 'title'=>'NELVUO beta.344 · 16.11.2026: Sperrzeiten in den Raten und Hotel schließen', 'text'=>'Jede Rate hat jetzt Sperrzeiten, zum Beispiel für Fastenkuren über Weihnachten. Zimmer mit anderen Raten bleiben buchbar. Außerdem lässt sich das ganze Haus vorübergehend schließen: Dann sind online und über die Portale keine Zimmer frei.'],
            ['id'=>'beta-343', 'title'=>'NELVUO beta.343 · 15.11.2026: Aus der Anfrage-Mail direkt zur Anfrage', 'text'=>'Die Mail „Neue Buchungsanfrage“ an das Haus hat jetzt den Knopf „Anfrage in NELVUO öffnen“. Ein Klick, PIN eingeben, und NELVUO zeigt die Anfrage unter „Offene Anfragen“ hervorgehoben, bereit zum Übernehmen.'],
            ['id'=>'beta-342', 'title'=>'NELVUO beta.342 · 15.11.2026: Schalter und Regel für jede automatische Mail', 'text'=>'Unter Administration › Gäste & Mails zeigt der Kasten „Automatische Mails“ jetzt alle zehn Mails, die NELVUO von selbst verschickt, mit Schalter ein/aus. Buchungsbestätigung, Begrüßung und Dank lassen sich auf Direkt- oder Portalbuchungen und auf Standard oder Fasten beschränken; die Begrüßung kann kurzfristige Buchungen auslassen. Stornobestätigung, Gutschein- und Wellness-Bestätigung sowie die Hinweise ans Haus sind einzeln abschaltbar. Ab Werk bleibt alles wie bisher.'],
            ['id'=>'beta-341', 'title'=>'NELVUO beta.341 · 15.11.2026: Anfrage blockiert ein Zimmer, Übernehmen legt die Buchung an', 'text'=>'Eine neue Buchungsanfrage hält sofort eine Einheit der gewünschten Kategorie fest: Im Buchungsformular und bei den Buchungsportalen ist dann eine weniger frei, im Belegungsplan steht die Anfrage gestrichelt gelb unter „ohne Zimmer“. Frei wird sie mit Übernehmen, Ablehnen, „Blockierung aufheben“ oder nach der Haltefrist (Standard 3 Tage). „Übernehmen“ öffnet jetzt ein Fenster mit Zimmerauswahl und legt die Buchung mit einem Klick an.'],
            ['id'=>'beta-340', 'title'=>'NELVUO beta.340 · 15.11.2026: Buchungsanfrage und Danke-Seite im Buchungsformular', 'text'=>'Der letzte Knopf im Buchungsformular heißt jetzt „Buchungsanfrage senden“, mit dem Hinweis, dass die Buchung erst mit Ihrer Bestätigung per E-Mail zustande kommt (in allen sechs Sprachen). Neu unter Administration › Gäste & Mails: „Danke-Seite nach dem Absenden“. Ist sie eingetragen, kommen Gäste nach der Anfrage auf diese Seite, auch über das WordPress-Plugin.'],
            ['id'=>'beta-339', 'title'=>'NELVUO beta.339 · 15.11.2026: Abmelden-Knopf für den Personalwechsel', 'text'=>'Unten in der Seitenleiste steht unter Ihrem Namen der rote Knopf „Abmelden“ (in der einfachen Ansicht oben rechts, bei eingeklappter Leiste als Symbol). Ein Klick meldet Sie ab und zeigt sofort die PIN-Anmeldung, damit sich die nächste Person mit ihrer eigenen PIN anmeldet. Das automatische Abmelden bleibt ausgeschaltet.'],
            ['id'=>'beta-337', 'title'=>'NELVUO beta.337 · 15.11.2026: Betreuungsanteil bei Fastenraten getrennt versteuert', 'text'=>'Raten können Anteile vom Übernachtungspreis mit eigenem Steuersatz haben. Fastenraten weisen 40 % des reinen Übernachtungspreises als Betreuung zu 19 % aus, als eigene Zeile auf der Rechnung; der Gesamtpreis bleibt gleich. Bestehende Fastenraten haben die Vorgabe mit dem Update bekommen, alles bleibt je Rate änderbar (Administration › Betrieb › Preise & Angebote › Raten).'],
            ['id'=>'beta-338', 'title'=>'NELVUO beta.338 · 15.11.2026: Schnellansichten nur über den Reiter', 'text'=>'Der Knopf „Schnellansichten“ über dem Belegungsplan ist weg. Die Leiste klappen Sie über den Reiter „» Schnellansichten“ links auf und mit „«“ wieder zu.'],
            ['id'=>'beta-336', 'title'=>'NELVUO beta.336 · 15.11.2026: Schnellansichten sichtbar aufklappbar', 'text'=>'Der Knopf über dem Belegungsplan heißt jetzt „Schnellansichten“ statt „Filter“. Ein Pfeil zeigt, ob die Leiste offen ist. Ist sie eingeklappt, steht links ein schmaler Streifen „» Schnellansichten“ zum Aufklappen; „«“ klappt sie wieder ein.'],
            ['id'=>'beta-335', 'title'=>'NELVUO beta.335 · 15.11.2026: Farbschema im Look dieses Handbuchs', 'text'=>'Neu ist das Farbschema „Waldgrün & Sonnengelb“ mit den Gelb- und Grüntönen dieses Handbuchs: cremiger Grund, helle Seitenleiste mit gelb markierter Seite, waldgrüne Schaltflächen und runde Karten. Jeder wählt es über seinen Namen unten in der Seitenleiste („Mein Farbschema“), die Administration für alle unter Administration › System › „Hausstandard auswählen“. Der Hausstandard bleibt „Klar“.'],
            ['id'=>'beta-334', 'title'=>'NELVUO beta.334 · 15.11.2026: Hilfe verlinkt das Handbuch', 'text'=>'Jedes Hilfethema in NELVUO hat jetzt den Link „Im Handbuch lesen“. Er öffnet die passende Seite dieses Handbuchs, oft direkt am richtigen Abschnitt. Dazu kamen 19 neue Handbuchseiten, etwa Reservierung, Gruppen, Storno, Gutscheine, Tagesabschluss und Google Hotels.'],
            ['id'=>'beta-333', 'title'=>'NELVUO beta.333 · 15.11.2026: Gutschein in der Buchungsakte einlösen', 'text'=>'Der Knopf „Gutschein einlösen“ sucht im Gutscheinbestand und rechnet den Gutschein auf die Rechnung an. Altgutscheine aus der Zeit vor NELVUO lassen sich einzeln oder als Liste übernehmen.'],
            ['id'=>'beta-332', 'title'=>'NELVUO beta.332 · 15.11.2026: Käufer aus den Kontakten', 'text'=>'Beim Gutscheinverkauf schlägt das Feld Käufer vorhandene Kontakte vor. Die Gästeakte zeigt „Gekaufte Gutscheine“.'],
            ['id'=>'beta-331', 'title'=>'NELVUO beta.331 · 14.11.2026: WordPress-Plugin aus NELVUO', 'text'=>'Das Buchungsformular-Plugin kommt mit jedem NELVUO-Update mit und aktualisiert sich in WordPress selbst.'],
            ['id'=>'beta-330', 'title'=>'NELVUO beta.330 · 14.11.2026: Kostenfrei stornieren in 24 Stunden', 'text'=>'Direktbuchungen erhalten in der Bestätigung einen Link, mit dem der Gast innerhalb von 24 Stunden kostenfrei storniert.'],
        ],
        'tips'=>['Jede neue Version von NELVUO wird hier ergänzt.'],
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
// Sprungmarke eines Abschnitts: feste 'id' (von NELVUO verlinkt) oder aus dem Titel gebildet.
function step_id(array $step): string {
    if (!empty($step['id'])) return (string)$step['id'];
    $t = strtr(mb_strtolower($step['title'], 'UTF-8'), ['ä'=>'ae','ö'=>'oe','ü'=>'ue','ß'=>'ss']);
    return trim((string)preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}
?><!doctype html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($page['title'])?> · NELVUO Handbuch</title><meta name="description" content="Das einfache Online-Handbuch für NELVUO."><link rel="stylesheet" href="/style.css">
</head><body>
<header><a class="brand" href="/"><span>N</span><strong>NELVUO</strong><em>Handbuch</em></a><form method="get" action="/" class="search"><input name="suche" id="suche" placeholder="Thema suchen, z. B. Rechnung" autocomplete="off"><button aria-label="Thema finden">⌕ <b>Finden</b></button></form><a class="help-link" href="/hilfe">? <span>Hilfe</span></a></header>
<div class="layout"><aside><p class="aside-title">Handbuch</p><?php foreach($groups as $group=>$items): ?><section><h2><?=h($group)?></h2><?php foreach($items as $key=>$item): ?><a class="<?= $key===$slug?'active':'' ?>" href="<?=h(url_for($key))?>"><span><?=h($item['icon'])?></span><?=h($item['title'])?></a><?php endforeach; ?></section><?php endforeach; ?></aside>
<main><nav class="crumb"><a href="/">Handbuch</a><span>›</span><span><?=h($page['group'])?></span></nav><article><div class="hero"><div class="hero-icon"><?=h($page['icon'])?></div><div><p><?=h($page['group'])?></p><h1><?=h($page['title'])?></h1><div class="version">Gültig für NELVUO Beta · Stand 15. November 2026</div></div></div><p class="lead"><?=h($page['intro'])?></p>
<section class="demo-callout" aria-label="NELVUO-Demo"><div class="demo-mark">▦</div><div><p>Interaktive Ansicht</p><h2>Direkt in der NELVUO-Demo ausprobieren</h2><span>Mit Beispieldaten können Sie die beschriebene Funktion selbst ansehen – ganz ohne etwas am eigenen Haus zu verändern.</span></div><a href="https://demo.nelvuo.de/app/index.html" target="_blank" rel="noopener">Demo öffnen <b>↗</b></a></section>
<h2>So gehen Sie vor</h2><ol class="steps"><?php foreach($page['steps'] as $step): $sid = step_id($step); ?><li id="<?=h($sid)?>"><strong><?=h($step['title'])?> <a class="anchor" href="#<?=h($sid)?>" aria-label="Link zu diesem Abschnitt">#</a></strong><p><?=h($step['text'])?></p></li><?php endforeach; ?></ol>
<?php if(!empty($page['tips'])): ?><aside class="tip"><strong>Gut zu wissen</strong><?php foreach($page['tips'] as $tip): ?><p><?=h($tip)?></p><?php endforeach; ?></aside><?php endif; ?>
<div class="next"><span>Sie sind fertig?</span><a href="/schnellstart">Zurück zum Schnellstart</a><a href="/hilfe">Hilfe bei einem Problem</a></div></article>
<section class="cards"><h2>Direkt zu häufigen Themen</h2><div><?php foreach(['betrieb','buchungsakte','rechnungen','channelmanager','verwaltung','hilfe'] as $key): ?><a href="<?=h(url_for($key))?>"><span><?=h($pages[$key]['icon'])?></span><strong><?=h($pages[$key]['title'])?></strong><small><?=h($pages[$key]['intro'])?></small></a><?php endforeach; ?></div></section></main></div>
<footer>NELVUO made by NHZ · Dieses Handbuch ergänzt die individuelle Einrichtung Ihres Hauses.</footer>
<script>const q=document.getElementById('suche'), pages=<?=json_encode(array_map(fn($p)=>['t'=>$p['title'].' '.$p['intro'].' '.implode(' ',array_column($p['steps'],'text'))],$pages),JSON_UNESCAPED_UNICODE)?>;q?.addEventListener('input',()=>{const x=q.value.toLowerCase().trim();if(x.length<3)return;for(const [key,p]of Object.entries(pages)){if(p.t.toLowerCase().includes(x)){location.href='/'+key;break}}});</script>
</body></html>
