# Änderungen am NELVUO Handbuch

Neueste Einträge oben. Jede NELVUO-Version, die Funktionen oder Hilfe ändert, bekommt hier einen Eintrag und auf der Seite `/neuigkeiten` einen Abschnitt.

## 02.01.2027 · NELVUO 1.502 · Split-Rechnung für Touridat, Social Deal und andere Vermittler

Mike 02.01.2027: „Bei den Arrangements für Touridat und Social Deals müssen zwei Rechnungsempfänger in der Buchungsakte hinterlegt sein, der Gast zahlt beim OTA und bei uns bekommt er nur Kurtaxe und Parken usw. berechnet.“

**In NELVUO (Repo nelvuo, beta.502)**
- Vermittler-Arrangements (Touridat, Social Deal, Feld „Vorab bezahlt über Vermittler“): Split-Rechnung ab Werk, auch von Hand gebucht; Empfänger ist der Vermittler.

**Im Handbuch**
- Rechnungen: neuer Schritt „Split-Rechnung bei Touridat, Social Deal und anderen Vermittlern“; Neuigkeiten: Abschnitt 1.502.
## 02.01.2027 · NELVUO 1.501 · Keine Pflichtfelder in der Kundenkarte, alle Stammdaten in der Buchungsakte

Mike 02.01.2027: „bitte nimm die Pflichtfelder in der Kundenakte raus, und in der Buchungsakte sollten die kompletten Stammdaten änderbar sein“.

**In NELVUO (Repo nelvuo, beta.501)**
- Kundenkarte, Gästeakte, Neue Buchung, Buchungsassistent: nur Name oder Firma nötig. Kopf der Buchungsakte: Name, Sprache, Vorlieben, „Alle bearbeiten …“; Name zieht in die Buchungen mit. Geburtstag plausibel.

**Im Handbuch**
- Gäste und Kundenkartei: „Neue Gäste anlegen“ ohne Pflichtfelder, neuer Schritt „Stammdaten direkt in der Buchungsakte ändern“; Neuigkeiten: Abschnitt 1.501.
## 02.01.2027 · NELVUO 1.500 · Rechnung aus der Buchungsakte ohne „Kopie“

Mike 02.01.2027: „bitte beim Rechnungs Ausdruck aus der Buchungsakte diese nicht als Kopie bezeichnen, nur wenn die Rechnung aus dem Rechnungsarchiv ausgedruckt oder versand wird“.

**In NELVUO (Repo nelvuo, beta.500)**
- Druck/PDF/E-Mail aus der Buchungsakte = Original („Erneut drucken“); „KOPIE“ nur bei erneuter Ausgabe aus dem Rechnungsarchiv. Journal mit Herkunft.

**Im Handbuch**
- Rechnungen: Schritt „Original oder Kopie“, Neuigkeiten: Abschnitt 1.500.
## 02.01.2027 · NELVUO 1.499 · Check-out-Abfrage nach dem Ausdruck

Mike 02.01.2027: „wenn die Rechnung am Abreisetag bezahlt wird sollte nach dem Ausdruck die Abfrage zum Checkout als Popup aufgehen“.

**In NELVUO (Repo nelvuo, beta.499)**
- Nach dem Druck einer vollständig bezahlten Rechnung (oder der Zahlungsquittung) am Abreisetag: Popup „Rechnung bezahlt. Jetzt auschecken?“. Keine Abfrage bei Teilzahlung oder offener Rechnung.

**Im Handbuch**
- Check-in und Check-out: „Check-out-Abfrage nach dem Ausdruck“ ergänzt, Neuigkeiten: Abschnitt 1.499.

## 02.01.2027 · NELVUO 1.498 · Preis oder Rate am Abreisetag ändern

Mike 02.01.2027: „ich muss Preise auch am Abreisetag ändern können“.

**In NELVUO (Repo nelvuo, beta.498)**
- Dialog „Preis oder Rate ändern“: Abreise heute bleibt stehen, Preis/Rate speicherbar; neue Abreise frühestens morgen. Abgeschaltete Rate behält für bestehende Buchungen ihren Preis.

**Im Handbuch**
- Buchungsakte: „Preis oder Rate ändern“ ergänzt, Neuigkeiten: Abschnitt 1.498.

## 02.01.2027 · NELVUO 1.497 · Zahlungspunkt gelb bei Teilzahlung

Mike 02.01.2027: „bei Teilzahlungen sollte der Punkt gelb sein, grün erst mit vollständiger Begleichung der Rechnung“.

**In NELVUO (Repo nelvuo, beta.497)**
- Zahlungspunkt: bei Split-Rechnung zählt die Gesamtrechnung (Portal + Gast); fehlt ein Teil oder ist er offen, bleibt der Punkt gelb.

**Im Handbuch**
- Rechnungen: Abschnitt „Zahlungspunkt im Belegungsplan“, Neuigkeiten: Abschnitt 1.497.

## 02.01.2027 · NELVUO 1.496 · Knopf „Gesamt“

Mike 02.01.2027: „da sollte ein Button hin ‚Gesamt‘“.

**In NELVUO (Repo nelvuo, beta.496)**
- Kontoblatt und Kassenbuch: Schnellwahl „Gesamt“ ab der ersten Buchung.

**Im Handbuch**
- Finanzen › Kassenbuch ergänzt, Neuigkeiten: Abschnitt 1.496.

## 02.01.2027 · NELVUO 1.495 · Kassenbuch mit „Einkauf eintragen“, Menüpunkt Finanzen

Mike 02.01.2027: „das Kassenbuch in dem ich alle Bewegungen sehe und ich auch Einkäufe eintragen kann“, „leg einen Button Finanzen in das linke Menü unter Verwaltung“.

**In NELVUO (Repo nelvuo, beta.495)**
- Menüpunkt Finanzen unter Verwaltung öffnet das Kassenbuch (vorher „Kassenbericht“) mit Bestand, „Einkauf eintragen“, „Einlage“, Stornieren.

**Im Handbuch**
- Finanzen › Kassenbuch neu, Auswertungen umbenannt, Neuigkeiten: Abschnitt 1.495.

## 01.01.2027 · NELVUO 1.494 · Split-Rechnung für alle Portale mit Vorabzahlung

Mike 01.01.2027: „das war nicht nur für Expedia gedacht, ich habe mehrere OTAs die Vorabzahlung haben“.

**In NELVUO (Repo nelvuo, beta.494)**
- Haken „kassiert vorab“ je Portal in Channel-Manager › Externe Anbieter; Split-Rechnung dort ab Werk an.

**Im Handbuch**
- Rechnungen › Split-Rechnung ergänzt, Neuigkeiten: Abschnitt 1.494.

## 01.01.2027 · NELVUO 1.493 · Split-Rechnung für Portalbuchungen und Teilzahlung

Mike 01.01.2027: „Buchung z. B. von Expedia, der Gast hat nur den Aufenthalt schon vorab bezahlt … eine Debitorenrechnung für den OTA und eine Endkundenrechnung für den Gast“, „bleibt offen bis eingelöst, Button ‚eingelöst am‘“, „Teilzahlungen des Gastes, z. B. 100,- Bar, Rest Karte“.

**In NELVUO (Repo nelvuo, beta.493)**
- Kasten „Split-Rechnung“ in der Buchungsakte, zwei Rechnungen (Portal/Gast), „Eingelöst am …“ in Buchungsakte und Offene Posten, PDF im Rechnungsarchiv.
- Zahlart „Teilzahlung“ beim Erzeugen einer Rechnung.

**Im Handbuch**
- Rechnungen: Abschnitte „Split-Rechnung bei Portalbuchungen“ und „Teilzahlung“.
- Neuigkeiten: Abschnitt 1.493.

## 01.01.2027 · NELVUO 1.492 · „Rechnung als bezahlt setzen“ steht immer da

Mike 01.01.2027 (Bildschirmfoto): „nicht vorhanden“.

**In NELVUO (Repo nelvuo, beta.492)**
- Menüpunkt immer sichtbar, auch ohne NELVUO-Rechnung (nur Zahlungsstand), „(nichts offen)“, „Bezahlt-Markierung zurücknehmen“.

**Im Handbuch**
- Neuigkeiten: Abschnitt 1.492.

## 01.01.2027 · NELVUO 1.491 · „Rechnung als bezahlt setzen“ auch bei Ibelsa-Rechnungen

Mike 01.01.2027: „ich kann den Button nicht finden“.

**In NELVUO (Repo nelvuo, beta.491)**
- Rechtsklick und Aktive Auswahl zeigen „Rechnung als bezahlt setzen“ auch bei Buchungen, deren Rechnung in Ibelsa liegt und laut letztem Ibelsa-Stand offen war. Nur Zahlungsstand, keine Buchung in NELVUO.

**Im Handbuch**
- Neuigkeiten: Abschnitt 1.491.

## 01.01.2027 · NELVUO 1.490 · Automatische Angebote in der Angebotsliste

Mike 01.01.2027 (Bildschirmfoto der Angebotsliste): „Da sollten auch die automatischen Angebote stehen“.

**In NELVUO (Repo nelvuo, beta.490)**
- Verwaltung › Rechnungen & Angebote › Angebote zeigt die automatischen Angebote aus dem Buchungsformular, markiert „automatisch“, Kennung OA-… ohne Nummer aus dem Angebotskreis, Status offen/angenommen/abgelaufen/abgelehnt, Einzelansicht per Klick, Auswahl „Anzeigen“.

**Im Handbuch**
- Seite „Rechnungen, Storno und Versand“: Schritt `automatische-angebote`.
- Seite `/neuigkeiten`: Abschnitt `beta-490`.

## 01.01.2027 · NELVUO 1.489 · „Rechnung als bezahlt setzen“ an der Buchung

Mike 01.01.2027: „Bitte klick auf Buchung, im rechten Menü und unter rechter Maustaste eine Option Rechnung als bezahlt setzen“.

**In NELVUO (Repo nelvuo, beta.489, PR #190)**
- Punkt „Rechnung als bezahlt setzen“ im Rechtsklick-Menü und in der Aktiven Auswahl.

**Im Handbuch**
- Schritt „Rechnung als bezahlt markieren“ ergänzt, Seite `/neuigkeiten`: Abschnitt `beta-489`.

## 01.01.2027 · NELVUO 1.488 · Knopf „Bezahlt“

Mike 01.01.2027: „mach mir einfach einen Button“.

**In NELVUO (Repo nelvuo, beta.488, PR #189)**
- Ein-Klick-Knopf „Bezahlt“ in Offene Posten und in der Buchungsakte.

**Im Handbuch**
- Schritt „Rechnung als bezahlt markieren“ ergänzt, Seite `/neuigkeiten`: Abschnitt `beta-488`.

## 01.01.2027 · NELVUO 1.487 · Rechnung als bezahlt markieren

Mike 01.01.2027: „Ich brauche eine Möglichkeit eine Rechnung manuell als bezahlt zu markieren, durch den verfrühten Abbruch der Verbindung zu Ibelsa sind in NELVUO einige noch offen.“

**In NELVUO (Repo nelvuo, beta.487, PR #188)**
- „Als bezahlt markieren“ in Verwaltung › Offene Posten und in der Buchungsakte (Zahlungen der Rechnung).
- Buchung auf Konto 1590 „Zahlungen außerhalb NELVUO (Ibelsa)“, ohne Kasse und TSE; Rechnungsjournal und Protokoll; eigenes Recht.

**Im Handbuch**
- Seite „Verwaltung“: Schritt „Rechnung als bezahlt markieren“.
- Seite `/neuigkeiten`: Abschnitt `beta-487`.

## 01.01.2027 · NELVUO 1.486 · Bestätigung drucken mit QR-Code, Gast-Storno mit Stornorechnung, Bestätigung für alle Gäste

Mike 01.01.2027: „die Buchungsbestätigung sollte man auch ausdrucken können mit QR-Code für Storno“, kostenlos stornieren innerhalb der Bedingungen, danach Storno durch den Gast mit Stornogebühren und automatischer Stornorechnung per E-Mail an die private Adresse; „alle Gäste erhalten eine automatische Buchungsbestätigung, auch die von Booking und anderen Portalen“.

**In NELVUO (Repo nelvuo, beta.486, PR #187)**
- Knopf „Drucken“ bei der Buchungsbestätigung (Brief, QR-Code zum Stornolink, tonersparend).
- Stornoseite: kostenfrei in der Frist, danach mit Stornokosten, private E-Mail-Adresse, Stornokostenrechnung als PDF.
- Buchungsbestätigung auch für Portalbuchungen.

**Im Handbuch**
- Seite „Stornieren und Nichtanreise“: Schritt „Storno durch den Gast“ neu gefasst.
- Seite `/neuigkeiten`: Abschnitt `beta-486`.

## 01.01.2027 · NELVUO 1.485 · Anzahl beim Zubuchen, Rechnung/Inforechnung, Gesamtpreis bei den Leistungen

Mike 01.01.2027: „Beim zu buchen muss man die Anzahl angeben können“, „Und einen Button Rechnung/Inforechnung“ „In der Buchungsakte“, „Und eine Anzeige Gesamtpreis inklusive Nebenleistung“.

**In NELVUO (Repo nelvuo, beta.485, PR #186)**
- Tabelle „Leistungen“: Einschalten fragt die Anzahl, „Anzahl ändern“, Knöpfe Rechnung/Inforechnung, Zeile „Gesamtpreis inklusive Nebenleistungen“.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-485`.

## 31.12.2026 · NELVUO 1.484 · Artikel „Parken auf Parkplatz Ost“

Mike 31.12.2026: „Bitte leg mir noch einen Artikel „Parken auf Parkplatz Ost“ an, kostet 3,- pro Tag, der muss hinzuzufügen sein und online verfügbar“, „auch für die Rechnung“, „und Systembuchung“.

**In NELVUO (Repo nelvuo, beta.484, PR #185)**
- Artikel per Update: 3,00 € brutto je Nacht, an allen Raten und Arrangements wählbar, online, in der Buchungsakte immer gezeigt, auf der Rechnung.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-484`.

## 31.12.2026 · NELVUO 1.483 · Ibelsa beenden, Testbuchungen Kasse, ohne „Beta“

Mike 31.12.2026: „Ibelsa hat uns den Zugriff abgeschaltet, wir müssen NELVUO scharf schalten“; „bitte noch alle Testkassenbuchungen stornieren, der Gutscheinverkauf muss erhalten bleiben“; „nimm die Bezeichnung beta aus allen Programmpunkten und Namen“.

**In NELVUO (Repo nelvuo, beta.483, PR #184)**
- Knopf „Ibelsa beenden“ (Umstieg ohne Verbindung), Ruhemodus bei gesperrtem Ibelsa, Testbuchungen der Kasse auf Konto 1000 stornieren, Versionen ohne „beta“ als 1.N.0 angezeigt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-483`; Titel aller Neuigkeiten zeigen „NELVUO 1.N“ statt „NELVUO beta.N“ (Anker bleiben).

## 28.12.2026 · NELVUO beta.482 · Restaufenthalt-Gutschein mit Zimmerbelastungen

**In NELVUO (Repo nelvuo, beta.482, PR #183)**
- Fehlerbehebung zu beta.478: Mindestwert des Restaufenthalt-Gutscheins rechnet Zimmerbelastungen der vorab bezahlten Rechnung mit; Test datumsunabhängig.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-482`.

## 28.12.2026 · NELVUO beta.481 · Frühstücks-Tablet groß und im Vollbild

Mike 28.12.2026: „Frühstückcheckin für das Tablet, bitte alles größer darstellen, vollbild auf 10"“, ohne Rahmen, als App für iPad und Android.

**In NELVUO (Repo nelvuo, beta.481, PR #182; NELVUO-App 1.481.0, Repo nelvuo_app PR #4)**
- Tablet-Seite wächst mit dem Bildschirm (10"-Tablet hoch und quer), Vollbild-Manifest, Freischaltcode (6 Ziffern, 10 Minuten), App-Bereich „Frühstücks-Tablet“ ohne Leisten.

**Im Handbuch**
- Seite `/fruehstueck`: Schritt „Frühstücks-Tablet im Vollbild (iPad und Android)“ (`tablet-vollbild`).
- Seite `/neuigkeiten`: Abschnitt `beta-481`.

## 28.12.2026 · NELVUO beta.480 · Listen im Betrieb eingeklappt

Mike 28.12.2026: „bitte blende doch mal alle Listen aus“ (Seite Betrieb).

**In NELVUO (Repo nelvuo, beta.480, PR #181)**
- Alle Listen auf der Seite Betrieb ab Werk eingeklappt, Anzahl neben der Überschrift, Klick klappt auf; bleibt je Sitzung offen.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-480`.

## 27.12.2026 · NELVUO beta.479 · Bondruck in Echtzeit

Mike 27.12.2026 an der Kasse: „Bon Druck Echtzeit“.

**In NELVUO (Repo nelvuo, beta.479, PR #180)**
- Druck an der Kasse vorbereitet (ein stehender Druckrahmen), Einrichtungsdatei für Edge oder Chrome mit Schnelldruck (PrintRasterizationMode).
- Kassen-Einstellung „Bonlänge an den Inhalt anpassen“, „Letzter Bon“ misst auch Nachdrucke.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-479`.

## 27.12.2026 · NELVUO beta.478 · Restaufenthalt als Gutschein

Mike 27.12.2026: „wenn ein Gast aus irgendwelchen Gründen einen Tag früher abreisen will muss der Restaufenthalt in einen Gutschein umgewandelt werden können“.

**In NELVUO (Repo nelvuo, beta.478, PR #179)**
- Buchungsakte und Rechtsklick: „Restaufenthalt als Gutschein“; Buchung endet früher, Wert der entfallenen Nächte wird Wertgutschein ohne USt.
- Ausgestellte Rechnung wird storniert und über den verkürzten Aufenthalt neu ausgestellt, Gezahltes verrechnet.

**Im Handbuch**
- Seite Gutscheine: Abschnitt `restaufenthalt-gutschein`.
- Seite `/neuigkeiten`: Abschnitt `beta-478`.

## 27.12.2026 · NELVUO beta.477 · Daten des Reisenden in der Buchungsakte

Mike 27.12.2026: „mach doch da mal die Daten des Reisenden hin, mit Klick auf das Feld zum bearbeiten“, „Telefonnummern sind wichtig“.

**In NELVUO (Repo nelvuo, beta.477, PR #178)**
- Kopf der Buchungsakte: Telefon, weitere Telefonnummern, E-Mail, Anschrift, Geburtstag aus der Kundenkarte; Klick auf ein Feld bearbeitet es.
- Gespeichert in der Kundenkarte, mit Protokoll; Anschrift keine Pflicht.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-477`.

## 26.12.2026 · NELVUO beta.476 · Thermalbaden ohne Berechnung, nur intern

Mike 26.12.2026: „ich brauche diese beiden Produkte zusätzlich ohne Berechnung nur in der Kundenakte und Interne Buchung, nicht extern oder webform“.

**In NELVUO (Repo nelvuo, beta.476, PR #177)**
- Produkte „Thermalbaden 3h ohne Sauna (inklusive)“ und „Thermalbaden Tageskarte mit Sauna (inklusive)“ mit 0 €, nur Buchungsakte und Neue Buchung; nie online, Webformular, Portale, Kasse.
- Buchungsbestätigung: „inklusive Thermalbaden …“ ohne Betrag.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-476`.

## 26.12.2026 · NELVUO beta.475 · Gesamtpreis in der Buchungsakte fett unterstrichen

Mike 26.12.2026: „Mach bitte den Gesamtpreis fett unterstrichen.“ (Buchungsakte)

**In NELVUO (Repo nelvuo, beta.475, PR #176)**
- Zeile „Mit Zusatzleistungen und Kurtaxe: … €“ im Kasten „Übernachtung brutto“ fett, unterstrichen, dunkel.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-475`.

## 26.12.2026 · NELVUO-App 1.474 · Android direkt aufs Handy

Mike 26.12.2026: „haben wir eine Android version?“ – ja, ohne Google Play.

**In der App (Repo nelvuo_app, PR #3)**
- Mit hinterlegtem Signierschlüssel liegt in jedem Release eine signierte `NELVUO-Android.apk` unter festem Link; Updates ohne Löschen.

**Im Handbuch**
- Startseite (Abschnitt `handy-app`): Android-Installation ergänzt.
- Seite `/neuigkeiten`: Abschnitt `app-android-apk`.

## 26.12.2026 · NELVUO beta.474 · Interne Information zur Buchung

Mike 26.12.2026: „dort wäre ein Feld für interne Informationen nötig, das sollte auch in der Buchungsakte erscheinen und zu bearbeiten sein“.

**In NELVUO (Repo nelvuo, beta.474, PR #175)**
- Feld „Interne Information“ je Zimmer in „Buchung bearbeiten“, eigener Kasten in der Buchungsakte mit „Bearbeiten“; nur für das Haus.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-474`.

## 26.12.2026 · NELVUO beta.473 · Kurtaxe auf Rechnung und Inforechnung

Mike 26.12.2026: „Auf der Inforechnung fehlt die Kurtaxe“, „wahrscheinlich jene welche von Ibelsa übernommen werden“.

**In NELVUO (Repo nelvuo, beta.473, PR #174)**
- Rechnung und Inforechnung ergänzen die aktive Kurtaxe, wenn die Buchung (Ibelsa-Übernahme, Channex) keine gespeichert hat.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-473`.

## 25.12.2026 · NELVUO beta.472 · Handy-Zimmerplan überarbeitet

Mike 25.12.2026: Die Vorlage war nur eine Idee, das Aussehen soll eigenständig sein.

**In NELVUO (Repo nelvuo, beta.472, PR #173)**
- Monat mit Auslastungsbalken und Anreisen „+n“; „Freie Zimmer“ als Übersicht Kategorien × 14 Tage.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-472`.

## 25.12.2026 · NELVUO beta.471 · Zimmerplan fürs Handy

Mike 25.12.2026: „die Buchungsmatrix ist nicht zu bedienen in der App“, dazu Vorlage-Bildschirmfotos (Monat mit Punkten, Verfügbarkeit je Kategorie).

**In NELVUO (Repo nelvuo, beta.471, PR #172)**
- Handy/NELVUO-App: Belegungsplan mit Ansichten Tag, Monat und Verfügbarkeit statt Matrix; Zimmer antippen öffnet die Buchung mit allen Aktionen.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-471`.

## 25.12.2026 · NELVUO beta.470 · Knopf „Angebot annehmen“

Mike 25.12.2026: „bau doch bitte die Funktion mit Button, Angebot annehmen mit in die Angebotsvorlage mit ein, so dass der Gast, wenn er es wünscht, die Reservierung selbst vollziehen kann“.

**In NELVUO (Repo nelvuo, beta.470, PR #170)**
- Knopf „Angebot annehmen“ im Anschreiben, Annahmeseite mit Stornobedingungen; mit Zimmerblockade sofort fest gebucht, sonst Mail an das Haus; abgelaufene Angebote neu anfragen.

**Im Handbuch**
- Seite Reservierung › `angebot-annehmen` (neu, nach `zimmerangebot`).
- Seite `/neuigkeiten`: Abschnitt `beta-470`.

## 25.12.2026 · NELVUO beta.469 · Handy-Ansicht zum Arbeiten

Mike 25.12.2026: „wir müssen ein Design für Mobilfon bauen, mit dem man arbeiten kann“, „in der App alle Verwaltungs- und Administrationsfunktionen heraus, richten uns nach den vereinfachten Darstellungen“.

**In NELVUO (Repo nelvuo, beta.469, PR #169)**
- Handy und NELVUO-App: einfache Ansicht für alle, nur Tagesgeschäft, Leiste unten, Suche, Blätter von unten, Assistent Schritt für Schritt.

**Im Handbuch**
- Seite Start › `handy-app`: Handy-Ansicht statt „volle Ansicht wie am PC“.
- Seite `/neuigkeiten`: Abschnitt `beta-469`.

## 25.12.2026 · NELVUO beta.468 · NELVUO-App für iPhone und iPad im App Store

Mike 25.12.2026: „ich denke wir machen app store“, „also iphone und ipad“.

**In NELVUO (Repo nelvuo, beta.468, PR #168)**
- In der NELVUO-App kein Abo-Link, keine Abo-Preise, kein „App installieren“; Push-Hinweis für Hausmeister/Zimmerservice.

**In der App (Repo nelvuo_app, 1.1.0, PR #1)**
- iPad (Universal-App), Datenschutz-Manifest, Ersatzseite ohne Verbindung, Build mit Xcode 26.

**Im Handbuch**
- Neue Seite `/app-datenschutz` (Datenschutzerklärung der App, Datenschutz-URL für App Store und Google Play).
- Seite Start › `handy-app`: iPad, Ersatzseite, kein Abo-Kauf in der App.
- Seite `/neuigkeiten`: Abschnitt `beta-468`.

## 22.12.2026 · NELVUO beta.467 · Ausweichtermine auch mit 2 Einzelzimmern

Mike 22.12.2026: „bei kein Platz mehr ausweichtermine müssen bleiben“.

**In NELVUO (Repo nelvuo, beta.467, PR #167)**
- Ausweichtermine zählen auch mehrere Einzelzimmer; Sonntagsregel bleibt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-467`.

## 22.12.2026 · NELVUO beta.466 · Fasten online nur sonntags, sonst Nachricht ans Hotel

Mike 22.12.2026: „Online sollte Fasten nur mit Beginn Sonntags gebucht werden können, im System durch Mitarbeiter aber erlaubt … dem Hotel eine Nachricht schreiben kann und wir dann einen gemeinsamen Weg finden.“ Wiederholer-Knopf bleibt.

**In NELVUO (Repo nelvuo, beta.466, PR #166)**
- Ohne Anreisetag an der Rate online immer Sonntag; Knopf „Nachricht an das Hotel schreiben“ für Terminwünsche (noch keine Buchung).

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-466`; Schritt `ausweichtermine-fasten` ergänzt.

## 22.12.2026 · NELVUO beta.465 · Fasten zu zweit in zwei Einzelzimmern

Mike 22.12.2026: „bei Zwei Personen sollte auch die Möglichkeit zwei Einzelzimmer zu nutzen angezeigt werden“ – „bei Angebot und Buchung“.

**In NELVUO (Repo nelvuo, beta.465, PR #165)**
- Zusätzliche Karte „n Einzelzimmer · je 1 Person“ im Fasten-/Arrangementformular.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-465`; Schritt `buchen-oder-angebot` ergänzt.

## 22.12.2026 · NELVUO beta.464 · Rechnung Wertgutschein mit Rechnungsnummer

Mike 22.12.2026: „die Rechnung Wertgutschein muss eine Nummer aus dem Rechnungskreis erhalten“.

**In NELVUO (Repo nelvuo, beta.464)**
- Rechnung Wertgutschein und Stornorechnung Wertgutschein bekommen Nummern aus der Rechnungsfolge; Vergabe im Rechnungsjournal.

**Im Handbuch**
- Gutscheine › „Buchung in einen Gutschein umwandeln“ ergänzt; Neuigkeiten-Abschnitt beta-464.

## 22.12.2026 · NELVUO beta.463 · Plugin-Download unter System, Link „Ein Angebot erhalten“

Mike 22.12.2026: „verleg das mal nach Administration/System/Updates“ und eigener Bereich „Ein Angebot erhalten“ auf der Website.

**In NELVUO (Repo nelvuo, beta.463, PR #163)**
- WordPress-Plugin-Bereich unter Administration › System › Lizenz, Updates & System; Link ?modus=angebot.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-463`; Schritt `buchen-oder-angebot` ergänzt; Pfad zum Plugin-Download angepasst.

## 22.12.2026 · NELVUO beta.462 · Buchung in einen Gutschein umwandeln

Mike 22.12.2026: Buchung (z. B. aus gesundheitlichen Gründen) in der Buchungsakte und im Rechtsklickmenü in eine Gutscheinbuchung umwandeln, mit Rechnung, Eintrag in der Gutscheinverwaltung und Buchung auf das separate Konto.

**In NELVUO (Repo nelvuo, beta.462, PR #162)**
- Storno ohne Stornokosten, Rechnung storniert, Gezahltes auf Gutscheinkonto 1796, Mehrbetrag oder Vorkasse, Rechnung Wertgutschein ohne USt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-462`; Schritt `buchung-in-gutschein` vor „Altgutscheine übernehmen“.

## 22.12.2026 · NELVUO beta.461 · Verbindlich buchen oder Angebot anfordern

Mike 22.12.2026 (mikemuellers.com/anfragen-buchen und badbertrich.com): Gast wählt verbindlich buchen (Eingangsbestätigung) oder Angebot anfordern (Angebotsmail mit Buchen-Knopf, Verfall nach 7 Tagen).

**In NELVUO (Repo nelvuo, beta.461, PR #161)**
- Auswahl in allen Buchungsstrecken, Eingangsbestätigung, Angebotsmail, Seite /buchen/angebot.html, automatischer Verfall.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-461`; Schritt `buchen-oder-angebot` neben „Offene Anfragen übernehmen“.

## 22.12.2026 · NELVUO beta.460 · Fasten zu zweit nur im Superior

Mike 22.12.2026 (Entscheidung „Nein, nur Superior“): „1 Fasten“ online nicht für 2 Personen.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-460`; Abschnitt `beta-459` und Schritt `arrangement-waehlbar` ergänzt.

## 21.12.2026 · NELVUO beta.459 · Fastenpreise inklusive Thermalbaden

Mike 21.12.2026: „bei den Fastenarrangement ab 03.01.2027 ist der Preis inklusive der zwei Thermeneintritte a 3h je Person und sollte nicht hinterher aufsummiert werden“; 2 Personen Superior 7 Nächte = 1.830 € plus Kurtaxe.

**In NELVUO (Repo nelvuo, beta.459, PR #159)**
- 2 Personen im Superior zum 2-Personen-Preis der Kur; Thermalbaden nie obendrauf; Preis von Hand gilt für das ganze Arrangement.

**Im Handbuch**
- Seite `/preise`: Schritt `arrangement-waehlbar` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-459`.

## 21.12.2026 · NELVUO beta.458 · NHZ-Goldlogo auf den Anmeldeseiten

Mike 21.12.2026: „alles mergen“ (freigegebenes gelb-goldenes NHZ-Logo).

**In NELVUO (Repo nelvuo, beta.458)**
- Anmeldung, Einrichtung, Kasse/Frühstück, Hausmeister/Serviceteam und Sperrseite zeigen das gelb-goldene NHZ-Systems-Logo.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-458`.

## 21.12.2026 · NELVUO beta.457 · Rechnung und Inforechnung per E-Mail

Mike 21.12.2026: „da und bei Rechnung braucht es die Option diese per Email zu versenden“.

**Im Handbuch**
- Seite `/rechnungen`: neuer Schritt `per-e-mail`.
- Seite `/neuigkeiten`: Abschnitt `beta-457`.

## 21.12.2026 · NELVUO beta.456 · DKIM-Signierung

Mike 21.12.2026: Anforderung „NELVUO: DKIM-Signierung für den E-Mail-Versand“.

**Im Handbuch**
- Seite `/mail`: neuer Schritt `dkim-signierung`; `spf-dkim-dmarc` und `ersatzweg` angepasst.
- Seite `/neuigkeiten`: Abschnitt `beta-456`.

## 20.12.2026 · NELVUO beta.455 · Eigener Versandserver (SMTP) gegen Spam

Mike 20.12.2026: „Wir müssen unseren eigenen SMTP-Versand einbauen, wir landen zu oft im Spam.“

**Im Handbuch**
- Seite `/mail`: neue Schritte `eigener-versand`, `ersatzweg`, `spf-dkim-dmarc`, `unzustellbar`.
- Seite `/neuigkeiten`: Abschnitt `beta-455`.

## 18.12.2026 · NELVUO beta.454 · PIN bei der Anmeldung verdeckt

Mike 18.12.2026: „bei der Anmeldung bitte die code eingabe verschleiern“.

**Im Handbuch**
- Schritt „1. Anmelden“ ergänzt (PIN als Punkte, Zifferntastatur bleibt).
- Seite `/neuigkeiten`: Abschnitt `beta-454`.

## 18.12.2026 · NELVUO beta.453 · Fastenbuchung abweichend von Start-/Endtagen (nur Admin)

Mike 18.12.2026: „ich brauche die Möglichkeit als Mike Muellers im System auch Fastenbuchungen vorzunehmen die nicht den regulären Start und Endtagen entspricht, z.b. mit ‚Bestätigung Buchung trotzdem anlegen‘“ – „nur dem Admin“.

**Im Handbuch**
- Neuer Schritt `fasten-abweichend` (nach `fasten-anreisetag`).
- Seite `/neuigkeiten`: Abschnitt `beta-453`.

## 17.12.2026 · NELVUO beta.452 · Hund, Therme und Yoga in der Belegungsmatrix

Mike 17.12.2026: „buchungsmatrix, da machen wir einen kleinen Hund rein für Gäste mit Hund“ und ein Thermensymbol für Gäste im Arrangement mit Thermeneintritt, dazu „ein Symbol für Yoga wäre auch top“.

**Im Handbuch**
- Neuer Schritt `symbole-balken` (nach `diagonal`).
- Seite `/neuigkeiten`: Abschnitt `beta-452`.

## 14.12.2026 · NELVUO beta.451 · Wiederholer sichtbar

Mike 14.12.2026: „ich brauche Buchungsherkunft Wiederholer, so dass ich weiß, wie oft der Gast schon einmal bei uns war“, dazu Buchungsmaske, Gastsuche, Gastakte mit Zimmerhistorie, zuletzt gebuchtes Zimmer im Assistenten.

**Im Handbuch**
- Neuer Schritt `wiederholer` (vor `stammgast`).
- Seite `/neuigkeiten`: Abschnitt `beta-451`.

## 14.12.2026 · NELVUO beta.450 · Widerrufsrecht beim Gutscheinverkauf online und am Telefon

Mike 14.12.2026: „beim Gutscheinverkauf online/telefon müssen wir eine spezielle Bestätigungsmail beim Versand des Gutscheines schicken mit Button zur Stornierung/Widerruf 14 Tage“.

**Im Handbuch**
- Seite Gutscheine (`gutscheine`): neuer Schritt `widerruf`.
- Seite `/neuigkeiten`: Abschnitt `beta-450`.

## 13.12.2026 · NELVUO beta.449 · Gutscheinportal (Touridat) mit einem Klick

Mike 13.12.2026: Touridat-Arrangements mit 3 und 5 Nächten, Gast zahlt nur Kurtaxe und Parkplatz, 85 € Umsatz in der Statistik, nur intern.

**Im Handbuch**
- Seite Preise, Schritt `gutscheinportal` neu geschrieben (Knopf, Beispielrechnung, Umsatz).
- Seite `/neuigkeiten`: Abschnitt `beta-449`.

## 11.12.2026 · NELVUO beta.448 · Ausblick nur aus NELVUO-Buchungen

**Im Handbuch**
- Seite `finanzen`, Schritt `logis-herkunft` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-448`.

## 11.12.2026 · NELVUO beta.447 · Hinweis zu Doppelerfassungen

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-447`.

## 11.12.2026 · NELVUO beta.446 · Logis nach Herkunft (Website, Portale, Rezeption)

Mike 11.12.2026: „wieviel Umsatz direkt über unsere Website kommt an normalen Übernachtungen, Fasten ist ja immer direkt“.

**Im Handbuch**
- Seite Verwaltung: Finanzen und Auswertungen (`finanzen`): neuer Schritt `logis-herkunft`.
- Seite `/neuigkeiten`: Abschnitt `beta-446`.

## 11.12.2026 · NELVUO beta.445 · Freier Betrag in der Leistungstabelle

Mike 11.12.2026: „da muss ich einen Preis eintragen können“ (Leistungstabelle der Buchungsakte).

**Im Handbuch**
- Seite Buchungsakte (`buchungsakte`): Schritt `freier-betrag` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-445`.

## 11.12.2026 · NELVUO beta.444 · Produkte markieren und löschen

Mike 11.12.2026: Wellness-Artikel werden vorerst nicht verkauft und sollen aus der Auswahl verschwinden, außer den Thermeneintritten.

**Im Handbuch**
- Seite Wellness (`wellness`): neuer Schritt `artikel-loeschen`, Schritt `ausschalten` ergänzt.
- Seite Raten, Preise und Leistungen (`preise`): neuer Schritt `produkte-loeschen`.
- Seite `/neuigkeiten`: Abschnitt `beta-444`.

## 11.12.2026 · NELVUO beta.443 · Artikel „Rezeptionsverkauf – freier Betrag“

Mike 11.12.2026: Artikel mit freiem Betrag und 19 %, um Gästewünsche bei der Buchung aufs Zimmer zu buchen; für alle Kunden einstellbar.

**Im Handbuch**
- Seite Buchungsakte (`buchungsakte`): neuer Schritt `freier-betrag`.
- Seite Rezeptionsverkauf und Kasse (`rezeption-verkauf`): neuer Schritt `freier-betrag`.
- Seite `/neuigkeiten`: Abschnitt `beta-443`.

## 11.12.2026 · NELVUO beta.442 · Channel-Manager-Hinweise erledigen

Mike 11.12.2026: Unter Channel-Manager › Bitte prüfen ließ sich nicht quittieren, dass der Gast einer Portalbuchung inzwischen ein Zimmer hat.

**Im Handbuch**
- Seite Channel-Manager und Portale (`channelmanager`): neuer Schritt `bitte-pruefen`.
- Seite `/neuigkeiten`: Abschnitt `beta-442`.

## 11.12.2026 · NELVUO beta.441 · Gleiche Buchungsbestätigung bei mehreren Zimmern

Mike 11.12.2026: Die Buchungsbestätigung bei mehreren Zimmern in einer Buchung soll dieselbe sein wie bei einem Zimmer; Gruppen und Eventbuchungen bleiben mit PDF.

**Im Handbuch**
- Seite Gruppenbuchungen (`gruppen`): Schritt `mehrere-zimmer-ein-gast` um die Bestätigung ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-441`.

## 10.12.2026 · NELVUO beta.440 · Storno nach Buchungsänderung

Mike 10.12.2026: Eine zugestimmte Änderung der Buchung soll die Stornofristen nicht neu starten; eine geänderte Buchung wird wie ein Storno am Anreisetag behandelt.

**Im Handbuch**
- Seite Stornieren und Nichtanreise (`storno`): neuer Schritt `nach-aenderung`.
- Seite `/neuigkeiten`: Abschnitt `beta-440`.

## 10.12.2026 · NELVUO beta.439 · Gutscheinportal im Arrangement (Touridat)

Mike 10.12.2026: Touridat-Gutscheine (3 oder 5 Nächte mit Frühstück), Umsatz in der Gruppe Arrangements, Gast zahlt nur Parken und Kurtaxe, nur intern.

**Im Handbuch**
- Seite Preise (`preise`): neuer Schritt `gutscheinportal`.
- Seite `/neuigkeiten`: Abschnitt `beta-439`.

## 09.12.2026 · NELVUO beta.438 · Website-Formular live aus NELVUO

Mike 09.12.2026: „das Formular https://badbertrich.com/buchung/ zeigt noch den alten Stand an“ – „es sollte doch automatisch mitgezogen werden?“.

**Im Handbuch**
- Seite Eigene Onlinebuchung (`onlinebuchung`): neuer Schritt `plugin-live`.
- Seite `/neuigkeiten`: Abschnitt `beta-438`.

## 09.12.2026 · NELVUO beta.437 · Fasten mit Ausweichterminen und Sonntagsstart

Mike 09.12.2026: „das machen wir auch beim Fasten“ und „wir lenken die Fastengäste auf die Anreise sonntags mit freundlichem Hinweis …, Wiederholer können starten, wann sie wollen“.

**Im Handbuch**
- Seite Eigene Onlinebuchung (`onlinebuchung`): neuer Schritt `ausweichtermine-fasten`.
- Seite `/neuigkeiten`: Abschnitt `beta-437`.

## 09.12.2026 · NELVUO beta.436 · Reserve je Portal nur je Kategorie

Mike 09.12.2026: „da muss Reserve weg, da es über alle Zimmerkategorien wirkt“ und „dort sollte es auf die einzelnen Portale wirken und die Zimmer in der Kategorie blockieren“.

**Im Handbuch**
- Seite Channel-Manager: Schritt `reserve-portal` neu geschrieben (Knopf „je Portal …“ in Haus bei Channex).
- Seite `/neuigkeiten`: Abschnitt `beta-436`.

## 09.12.2026 · NELVUO beta.435 · Ausweichtermine statt unpassender Zimmer

Mike 09.12.2026: „wenn keine passenden Zimmer frei sind sollten auch nicht die nichtpassenden angezeigt werden, sondern vielleicht ein Ausweichtermin der in der Nähe liegt“ und „ein Verweis auf unsere Arrangements“.

**Im Handbuch**
- Seite Eigene Onlinebuchung (`onlinebuchung`): neuer Schritt `ausweichtermine`.
- Seite `/neuigkeiten`: Abschnitt `beta-435`.

## 09.12.2026 · NELVUO beta.434 · Reserve je Portal

Mike 09.12.2026: „es sollte immer die höchste Blockade gelten, global 1 Zimmer, jedoch im Channelmanager steht bei HRS 3, dann gilt 3“.

**Im Handbuch**
- Seite Channel-Manager (`channelmanager`): neuer Schritt `reserve-portal`.
- Seite `/neuigkeiten`: Abschnitt `beta-434`.

## 09.12.2026 · NELVUO beta.433 · Zuschläge unsichtbar im Zimmerpreis

Mike 09.12.2026: „der dynamische Zuschlag darf nicht separat aufgelistet sein, das sollte ein Gast nicht sehen, kommt kommentarlos in die Zimmerrate“.

**Im Handbuch**
- Seite Mail (`leistungen-preise`): Zuschläge stecken im Übernachtungspreis.
- Seite `/neuigkeiten`: Abschnitt `beta-433`.

## 09.12.2026 · NELVUO beta.432 · Spam-Knopf im Posteingang

Mike 09.12.2026: „Spam Button, damit das System lernen kann, was wir nicht brauchen, und später gleich selbst löschen“, „kann die vorhandene KI gleich mit auswerten und handeln“.

**Im Handbuch**
- Seite Mail, Vorlagen und Automailing (`mail`): neuer Schritt `spam`.
- Seite `/neuigkeiten`: Abschnitt `beta-432`.

## 09.12.2026 · NELVUO beta.431 · Zimmerreserve auch im Webformular

Mike 09.12.2026: letztes Doppelzimmer per Webformular verkauft, obwohl Reserve 1.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-431`.

## 09.12.2026 · NELVUO beta.430 · Verkauf je Portal sofort stoppen

Mike 09.12.2026: „cool wäre ein Button hinter jedem Anbieter Verkauf sofort stoppen“.

**Im Handbuch**
- Seite Channel-Manager und Portale (`channelmanager`): neuer Schritt `verkauf-stoppen`.
- Seite `/neuigkeiten`: Abschnitt `beta-430`.

## 09.12.2026 · NELVUO beta.429 · Arrangements über den Channel-Manager

Mike 09.12.2026: Social Deal über OpenGDS/Channex, „ich würde dafür je ein Arrangement anlegen wollen“.

**Im Handbuch**
- Seite Channel-Manager und Portale (`channelmanager`): neuer Schritt `arrangements`.
- Seite `/neuigkeiten`: Abschnitt `beta-429`.

## 09.12.2026 · NELVUO-App 1.0.0 · iPhone und Android

Mike 09.12.2026: „wir brauchen eine iphone und android app, bitte mit separatem Projekt in Github“.

**Im Handbuch**
- Seite Willkommen bei NELVUO (`start`): neuer Schritt `handy-app`.
- Seite `/neuigkeiten`: Abschnitt `app-1-0-0`.

## 09.12.2026 · NELVUO beta.428 · Fastenanteil im Umsatzdiagramm

Mike 09.12.2026: „wir können doch sicher im Graf den Fastenanteil grafisch anders darstellen mit einer leichten Grenzmarkierung“.

**Im Handbuch**
- Seite Finanzen (`finanzen`): neuer Schritt `fastenanteil-diagramm`.
- Seite `/neuigkeiten`: Abschnitt `beta-428`.

## 09.12.2026 · NELVUO beta.427 · NELVUO als Desktop-App

Mike 09.12.2026: „können wir nicht eine Chrome Desktop App bauen?“

**Im Handbuch**
- Seite Willkommen bei NELVUO (`start`): neuer Schritt `desktop-app` (Installation in Chrome/Edge).
- Seite `/neuigkeiten`: Abschnitt `beta-427`.

## 08.12.2026 · NELVUO beta.426 · Anfangsbestand der Kasse

Mike 08.12.2026: „wir brauchen eine einmalige Möglichkeit am 01.01.2027 den Bargeldbestand in die Kasse zu schreiben“.

**Im Handbuch**
- Seite Kasse, Bon und TSE (`kasse-tse`): neuer Schritt `anfangsbestand`.
- Seite `/neuigkeiten`: Abschnitt `beta-426`.

## 08.12.2026 · NELVUO beta.425 · Zimmerreserve je Kategorie, Ibelsa nur Rechnungssystem

Mike 08.12.2026: „bei jedem Zimmer die Möglichkeit global eine Zimmerreserve anzulegen die auf allen Buchungskanälen gilt“ (Zimmerkategorie); „wir nutzen nur noch NELVUO, Ibelsa nur als Rechnungserstellungssystem“.

**Im Handbuch**
- Seite Haus, Zimmer und Ausstattung (`zimmer`): neuer Schritt `zimmerreserve`.
- Seite Schnittstellen: Schritt `ibelsa-trotzdem` angepasst.
- Seite `/neuigkeiten`: Abschnitt `beta-425`.

## 08.12.2026 · NELVUO beta.424 · Umbuchen trotz Ibelsa-Ablehnung

Mike 08.12.2026: „das System lässt mich die Buchung nicht auf ein Standard Doppelzimmer verschieben, obwohl noch zwei Zimmer frei sind“.

**Im Handbuch**
- Seite Schnittstellen (`schnittstellen`): neuer Schritt `ibelsa-trotzdem`.
- Seite `/neuigkeiten`: Abschnitt `beta-424`.

## 08.12.2026 · NELVUO beta.423 · Zimmer zeitweise außer Betrieb

Mike 08.12.2026: „man muss Zimmer von heute für eine bestimmte Zeit, die einstellbar sein muss, außer Betrieb nehmen können“.

**Im Handbuch**
- Seite Betrieb und Buchungsplan (`betrieb`): neuer Schritt `ausser-betrieb`.
- Seite Hausmeister: Tipp zum Sperren angepasst.
- Seite `/neuigkeiten`: Abschnitt `beta-423`.

## 07.12.2026 · NELVUO beta.422 · Anreisen morgen und Buchungsassistent als Kacheln

Mike 07.12.2026: „da gehört auch Anreise morgen hin“ und „da gehört der Buchungsassistent hin“ (Rezeptionsarbeitsplatz).

**Im Handbuch**
- Seite Einfache Ansicht: Schritt `kacheln` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-422`.

## 07.12.2026 · NELVUO beta.421 · Fehlerhafte Felder rot umrandet

Mike 07.12.2026: „Super wäre, wenn der Bereich, der falsch ist, in einer Buchungserzeugung einen feinen roten Rahmen bekommt, damit man weiß, was falsch ist.“

**Im Handbuch**
- Seite Reservierung und Anfragen (`reservierung`): neuer Schritt `rot-umrandet`.
- Seite `/neuigkeiten`: Abschnitt `beta-421`.

## 07.12.2026 · NELVUO beta.420 · Arbeitsplätze je Benutzergruppe

Mike 07.12.2026: „Das System ist sehr komplex geworden, wir brauchen für Rezeption eine eigene stark vereinfachte Ansicht, verknüpft mit dem Login und der Gruppenzugehörigkeit, ohne Verwaltung/Administration … genauso für die Verwaltungsgruppe, nur der Admin braucht das komplette Angebot.“

**Im Handbuch**
- Seite Personal, Rechte und Sicherheit (`benutzer`): neuer Schritt `arbeitsplaetze`.
- Seite `/neuigkeiten`: Abschnitt `beta-420`.

## 07.12.2026 · Handbuch aktualisiert sich selbst

Mike 07.12.2026: Handbuch soll wie NELVUO ohne Hochladen von Hand aktuell bleiben; Repo dafür öffentlich (Inhalt steht ohnehin öffentlich auf handbuch.nelvuo.de).

**Technik**
- `.github/workflows/release.yml`: jede Änderung auf `main` baut ein Release `handbuch-<Zeitstempel>` mit `handbuch-<Version>.zip` (nur Website-Dateien + `VERSION.json`) und `manifest.json` (Version, Tag, SHA-256). PHP-Syntaxprüfung vorher, die letzten 20 Releases bleiben.
- `aktualisieren.php`: vom KAS-Cronjob mit `?schluessel=` aufgerufen. Holt `manifest.json` vom neuesten Release (öffentlich ohne Token, privat mit `github_token`), prüft Prüfsumme und Dateinamen, sichert die bisherigen Dateien in `.update/sicherung/` (3 Stände), spielt ein, entfernt weggefallene Dateien, prüft Startseite, `/neuigkeiten` und `?ping=1`; schlägt das fehl, kommt die vorige Fassung zurück. Protokoll `.update/protokoll.log`, `&erzwingen=1` spielt erneut ein.
- `aktualisieren-config.php` (Vorlage `aktualisieren-config.beispiel.php`) liegt nur auf dem Server, wird nie überschrieben, ist per `.htaccess` gesperrt wie `.update/`.
- Fußzeile zeigt „Handbuch-Stand <Version>“.

## 07.12.2026 · NELVUO beta.419 · Wochenbericht Geschäftsentwicklung per Mail

Mike 07.12.2026: „mit mehreren Empfängern ein Kondensat aus Geschäftsentwicklung Vorjahr, laufendes Jahr, Aussicht auf nächstes Jahr, grafisch schick gemacht, Versand immer Montag 1 Uhr, bitte einen Button mit Vorschau und auch manuell auslösbar“.

**Im Handbuch**
- Seite Verwaltung (Berichte): neuer Schritt `wochenbericht`.
- Seite `/neuigkeiten`: Abschnitt `beta-419`.

## 07.12.2026 · NELVUO beta.418 · Stammgast-Stern und Zimmervorschlag

Mike 07.12.2026 nach dem Vergleich mit OPERA Cloud: „Stammgastkennzeichen und Zimmervorschlag“.

**Im Handbuch**
- Seite Gäste und Kundenkartei: neuer Schritt `stammgast`.
- Seite Belegungsplan (`betrieb`): neuer Schritt `zimmervorschlag`.
- Seite `/neuigkeiten`: Abschnitt `beta-418`.

## 07.12.2026 · NELVUO beta.417 · Schnellansicht „Morgen Anreisen“

Mike 07.12.2026: „brauchen wir noch Anreise morgen“.

**Im Handbuch**
- Seite Buchungsplan: Schritt `schnellansichten` nennt „Morgen Anreisen“.
- Seite `/neuigkeiten`: Abschnitt `beta-417`.

## 07.12.2026 · NELVUO beta.416 · Alle Buchungsstrecken mit Termin zuerst

Mike 07.12.2026: „auch da sollte es immer mit Termin/Personenzahl / Auswahl Aufenthaltsdauer beginnen“, „es sollten alle Buchungsstrecken so aufgebaut sein“, „außer Gutschein“.

**Im Handbuch**
- Seite Buchungsplan: Schritt `buchungsassistent` ergänzt (Aufenthaltsdauer, Website und Plugin).
- Seite `/neuigkeiten`: Abschnitt `beta-416`.

## 07.12.2026 · NELVUO beta.415 · Buchungsassistent: buchbare Kuren, Weiter-Knopf, Kundenstamm

Mike 07.12.2026: „nur Kuren anbieten die auch buchbar sind“, „den Weiter Button in Ihre Buchung“, „Ihre Angaben muss auf den Kundenstamm zugreifen“.

**Im Handbuch**
- Seite Buchungsplan: Schritt `buchungsassistent` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-415`.

## 07.12.2026 · NELVUO beta.414 · Fasten und Arrangement als Buchungsstrecke

Mike 07.12.2026: „Bau das mal um als Buchungsstrecke … erst Datum / Personen, dann die Auswahl anhand der Daten“.

**Im Handbuch**
- Seite Buchungsplan: Schritt `buchungsassistent` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-414`.

## 07.12.2026 · NELVUO beta.413 · Buchungsassistent mit Startauswahl

Mike 07.12.2026: „einen zusätzlichen Buchungsassistenten, genau so aufgebaut wie das Buchungsformular, Start mit buchen von: Buchung/Fasten/Arrangement“.

**Im Handbuch**
- Seite Buchungsplan: neuer Schritt `buchungsassistent`.
- Seite `/neuigkeiten`: Abschnitt `beta-413`.

## 05.12.2026 · NELVUO beta.412 · Holi's als Empfehlung im Ort

Mike 05.12.2026: „nein ist ein Restaurant im Ort“.

**Im Handbuch**
- Mail: Schritt `holis-feiertage` neu formuliert.
- Seite `/neuigkeiten`: Abschnitt `beta-412`.

## 05.12.2026 · NELVUO beta.411 · Öffnungszeiten über die Feiertage und Feiertags-Mailing

Mike 05.12.2026: Holi's-Öffnungszeiten in die mehrsprachige Buchungsbestätigung, mehrsprachiges Mailing an alle Gäste über Weihnachten und Neujahr.

**Im Handbuch**
- Mail: neue Schritte `holis-feiertage` und `feiertags-mailing`.
- Seite `/neuigkeiten`: Abschnitt `beta-411`.

## 04.12.2026 · NELVUO beta.410 · Aktive Auswahl mit allen Punkten der rechten Maustaste

Mike 04.12.2026: „Das Seitenmenü um die gleichen Punkte erweitern wie rechte Mousetaste auf Buchung“.

**Im Handbuch**
- Seite Buchungsplan: neuer Schritt `aktive-auswahl`.
- Seite `/neuigkeiten`: Abschnitt `beta-410`.

## 04.12.2026 · NELVUO beta.409 · Bett je Zimmer in der Belegungsmatrix

Mike 04.12.2026: „in der Zimmermatrix brauche ich eine Möglichkeit der Darstellung vom Bett ob zwei getrennte Matratzen oder eine“ – „so ein kleines Icon wie für Wanne oder Balkon“.

**Im Handbuch**
- Seite Haus, Zimmer und Ausstattung: neuer Schritt `bett`; Tipp im Buchungsplan ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-409`.

## 04.12.2026 · NELVUO beta.408 · Kreditkarten in der Buchungsakte

Mike 04.12.2026: „die Möglichkeit eine Kreditkartennummer mit Daten abzuspeichern“, Löschung 14 Tage nach Abreise oder per Knopf, Hinweis zwei Tage vorher, konfigurierbar.

**Im Handbuch**
- Seite Buchungsakte und Historie: neuer Schritt `kreditkarte`.
- Seite `/neuigkeiten`: Abschnitt `beta-408`.

## 04.12.2026 · NELVUO beta.407 · Dokumente in der Buchungsakte

Mike 04.12.2026: „wir brauchen die Möglichkeit ein PDF an eine Buchung zu hängen und diese muss abrufbar sein, z. B. Gutscheine, Kostenübernahmen usw. in die Buchungsakte“.

**Im Handbuch**
- Seite Buchungsakte und Historie: neuer Schritt `dokumente`.
- Seite `/neuigkeiten`: Abschnitt `beta-407`.

## 04.12.2026 · NELVUO beta.406 · Preis oder Rate ändern

Mike 04.12.2026: „dort muss stehen Preis oder Rate ändern“.

**Im Handbuch**
- Seite Buchungsakte und Historie: neuer Schritt `preis-oder-rate`.
- Seite `/neuigkeiten`: Abschnitt `beta-406`.

## 04.12.2026 · NELVUO beta.405 · Buchungen per Doppelklick bearbeiten

Mike 04.12.2026: „wir brauchen eine Option Buchungen per Doppelklick zu bearbeiten, auch wenn mehrere Zimmer gebucht wurden“.

**Im Handbuch**
- Seite Betrieb und Buchungsplan: neuer Schritt `doppelklick-bearbeiten`, Schritt „Buchung öffnen“ angepasst.
- Seite `/neuigkeiten`: Abschnitt `beta-405`.

## 01.12.2026 · NELVUO beta.404 · Freundlicher Hinweis zu Ankunft und Bezahlung

Mike 01.12.2026: Zimmer garantiert ab 15:00 Uhr, gern früher; EC-Karte bevorzugt, Mastercard und Visa, im Notfall bar – freundlich, nicht blockierend.

**Im Handbuch**
- Seite mit Schritt `gut-zu-wissen` neu beschrieben (Texte, Gruppen/Mehrzimmer, eigene Formulierung).
- Seite `/neuigkeiten`: Abschnitt `beta-404`.

## 30.11.2026 · NELVUO beta.403 · Enthaltene Leistungen ohne Einzelpreis

Mike 30.11.2026: integrierte Leistungen (Fasten, z. B. Thermeneintritte) nicht mit Betrag in der Buchungsbestätigung, nur Zusatzleistungen.

**Im Handbuch**
- Seite E-Mail und Vorlagen: Schritt `leistungen-preise` angepasst.
- Seite `/neuigkeiten`: Abschnitt `beta-403`.

## 29.11.2026 · NELVUO beta.402 · Eine Buchungsakte für mehrere Zimmer

Mike 29.11.2026: „bei einer Buchung mit mehreren Zimmern sollte nur eine Buchungsakte vorhanden sein und sich öffnen, egal welches Zimmer ich doppelklicke“.

**Im Handbuch**
- Seite Gruppenbuchungen: Schritt `mehrere-zimmer-ein-gast` um die gemeinsame Akte und die Bestätigung mit allen Zimmern ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-402`.

## 29.11.2026 · NELVUO beta.401 · Mehrere Zimmer: Gesamtrechnung oder einzeln

Mike 29.11.2026: „eine Auswahl, Gesamtrechnung oder Zimmer einzeln“.

**Im Handbuch**
- Seite Gruppenbuchungen: Schritt `mehrere-zimmer-ein-gast` um die Wahl der Abrechnung ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-401`.

## 29.11.2026 · NELVUO beta.400 · Mehrere Zimmer unter einem Gast

Mike 29.11.2026: „man muss mehrere Zimmer mit unterschiedlichen Belegungen buchen können, die dann unter einem Gast laufen“.

**Im Handbuch**
- Seite Gruppenbuchungen: Schritt `mehrere-zimmer-ein-gast` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-400`.
## 29.11.2026 · NELVUO beta.399 · Arrangementpreis in der Buchungsmaske

Mike 29.11.2026: „Buchungsmaske, im Programm, bei Auswahl eines Arrangements gilt der Preis des Arrangements und die Leistungen sind integriert“.

**Im Handbuch**
- Seite Raten, Preise und Leistungen: Schritt `arrangement-buchungsmaske` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-399`.

## 29.11.2026 · NELVUO beta.398 · Leistungen und Preise in der Buchungsbestätigung

Mike 29.11.2026: „in die Buchungsbestätigung muss die Aufstellung der Leistung und Preise“, „also in alle“.

**Im Handbuch**
- Seite E-Mail und Vorlagen: Schritt `leistungen-preise` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-398`.

## 24.11.2026 · NELVUO beta.397 · Berichte-Seiten als Startseite

Mike 24.11.2026: Mitarbeiter soll dauerhaft Berichte › Geschäftsentwicklung als Startseite sehen.

**Im Handbuch**
- Seite Personal, Rechte und Sicherheit: Schritt `startseite-festlegen` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-397`.

## 24.11.2026 · NELVUO beta.396 · Plastischere Übergänge im Belegungsplan

Mike 24.11.2026: „kann man an den Übergängen den Kontrast ein wenig erhöhen und den 3d effekt“.

**Im Handbuch**
- Seite Belegungsplan: Schritt `diagonal` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-396`.

## 23.11.2026 · NELVUO beta.395 · Fehlerbehebung DeepSeek

Mike 23.11.2026: „die Umschaltung auf Deepseek funktioniert nicht“.

**Im Handbuch**
- Seite Mail: Modell deepseek-flash.
- Seite `/neuigkeiten`: Abschnitt `beta-395`.

## 23.11.2026 · NELVUO beta.394 · Vorschlag von Claude / von DeepSeek umschalten

Mike 23.11.2026: „da sollte auch Antwort von Claude stehen“, „auch zum hin und her schalten“.

**Im Handbuch**
- Seite Mail, Vorlagen und Automailing: Schritt `ki-anbieter` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-394`.

## 23.11.2026 · NELVUO beta.393 · KI-Vorschläge mit Marke ihrer KI

Mike 23.11.2026: „wir müssen markieren welche Antwort von welcher KI ist“.

**Im Handbuch**
- Seite Mail, Vorlagen und Automailing: Schritt `ki-anbieter` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-393`.

## 23.11.2026 · NELVUO beta.392 · DeepSeek als zweiter KI-Anbieter im Posteingang

Mike 23.11.2026: Im Bereich Mail einen zweiten KI-Anbieter einbinden (DeepSeek-API), parallel zum ersten.

**Im Handbuch**
- Seite Mail, Vorlagen und Automailing: Schritt `ki-anbieter`.
- Seite `/neuigkeiten`: Abschnitt `beta-392`.

## 23.11.2026 · NELVUO beta.391 · Aufschlag Einzelbelegung je Zuschlagsregel

Mike 23.11.2026: Einzelzimmer-Aufschlag für Doppelzimmer mit einer Person, nur in den dynamischen Preisen.

**Im Handbuch**
- Seite Zuschläge und dynamische Preise: Schritt `einzelbelegung`.
- Seite `/neuigkeiten`: Abschnitt `beta-391`.

## 23.11.2026 · NELVUO beta.390 · Buchungsbedingungen in Zuschlägen und dynamischen Preisen

Mike 23.11.2026: Bei Nürburgring-Veranstaltungen keine Doppelzimmer mit einer Person ohne Frühstück wegbuchen lassen, als Funktion in den einzelnen Konfigurationen der dynamischen Preise.

**Im Handbuch**
- Seite Zuschläge und dynamische Preise: Schritt `bedingungen`.
- Seite `/neuigkeiten`: Abschnitt `beta-390`.

## 23.11.2026 · NELVUO beta.389 · Ideen & Wünsche als Formular im Programm

Mike 23.11.2026: Statt der Ideen-Seite auf nhz.biz ein programminternes Vorschlagsformular mit Vorauswahl des Bereichs.

**Im Handbuch**
- Seite Hilfe, Probleme und Support: Schritt `ideen` neu beschrieben.
- Seite `/neuigkeiten`: Abschnitt `beta-389`.

## 23.11.2026 · NELVUO beta.388 · Ablage am Rezeptions-PC und Kassenabschluss als PDF

Mike 23.11.2026: Datensicherung monatlich auf den Rezeptions-PC, täglicher automatischer Kassenabschluss als unveränderbare PDF, automatischer TSE-Export in einen konfigurierbaren Ordner.

**Im Handbuch**
- Seite Kasse, Bon und TSE: Schritte `ablage`, `zpdf`.
- Seite `/neuigkeiten`: Abschnitt `beta-388`.

## 23.11.2026 · NELVUO beta.387 · Prüferzugang und Datenschutz & Löschfristen

Mike 23.11.2026: Prüferzugang einrichten; DSGVO, Löschung nach maximal erlaubter Haltedauer wählbar.

**Im Handbuch**
- Seite Personal, Rechte und Sicherheit: Schritte `prueferzugang`, `datenschutz`.
- Seite `/neuigkeiten`: Abschnitt `beta-387`.

## 23.11.2026 · NELVUO beta.386 · Betriebs-Registrierung mit Nummernblock

Mike 23.11.2026: Registriersystem zur eindeutigen Identifizierung des Betriebs, mit Nummernblock für vorhandene Kassenplätze.

**Im Handbuch**
- Seite Kasse, Bon und TSE: Schritt `betrieb`.
- Seite `/neuigkeiten`: Abschnitt `beta-386`.

## 23.11.2026 · NELVUO beta.385 · TSE-Karte mit Zertifikaten, ELSTER-Angaben und Inbetriebnahmebeleg

Mike 23.11.2026: Ibelsa-Bereich „Kassensicherungsverordnung“ und „Informationen zur TSE“ – „das sollten wir auch bieten“.

**Im Handbuch**
- Seite Kasse, Bon und TSE: Schritte `tse-karte`, `tse-informationen`.
- Seite `/neuigkeiten`: Abschnitt `beta-385`.

## 22.11.2026 · NELVUO beta.384 · Prüfbereitschaft für Kassen-Nachschau und Betriebsprüfung

Mike 22.11.2026: „falls Kontrolle kommt will ich gerüstet sein“ (GoBD, Kasse, TSE).

**Im Handbuch**
- Seite Verfahrensdokumentation: Schritte `elster`, `pruefbereitschaft`, `kontrolle`.
- Seite `/neuigkeiten`: Abschnitt `beta-384`.

## 22.11.2026 · NELVUO beta.383 · Technische Dokumentation zum Herunterladen

Mike 22.11.2026: technische Dokumentation von NELVUO, „haarklein alles beschrieben“, als Download im Adminbereich.

**Im Handbuch**
- Seite Administration und System: Schritt `technikdoku`.
- Seite `/neuigkeiten`: Abschnitt `beta-383`.

## 22.11.2026 · NELVUO beta.382 · An- und Abreise diagonal im Belegungsplan

Mike 22.11.2026: Zimmerbelegung grafisch mit Diagonalen, Abreise in die eine, Anreise in die andere Richtung, Farben bleiben.

**Im Handbuch**
- Seite Betrieb und Buchungsplan: Schritt `diagonal`.
- Seite `/neuigkeiten`: Abschnitt `beta-382`.

## 22.11.2026 · NELVUO beta.381 · Angebot mit Zimmerblockade

Mike 22.11.2026: Knopf „Angebot“ über der Belegungsmatrix, Zimmer im Angebot blockiert (z. B. 5 Tage), Preise aus NELVUO inklusive dynamischer Anpassung; dasselbe als Antwort im Mail-Bereich.

**Im Handbuch**
- Seite Rechnungen, Storno und Versand: Schritt `zimmerangebot`.
- Seite `/neuigkeiten`: Abschnitt `beta-381`.

## 22.11.2026 · NELVUO beta.380 · Eigene Danke-Seite für Fastenbuchungen

Mike 22.11.2026: unterschiedliche Conversion-Seiten, Direktbuchungen → https://badbertrich.com/danke/, Fasten → https://mikemuellers.com/danke, konfigurierbar.

**Im Handbuch**
- Seite Eigene Onlinebuchung und WordPress: Schritt `danke` auf zwei Danke-Seiten umgestellt.
- Seite `/neuigkeiten`: Abschnitt `beta-380`.

## 21.11.2026 · NELVUO beta.379 · WordPress-Plugin sofort aktuell

Mike 21.11.2026: Thermen-Vorteil auf badbertrich.com nicht sichtbar, weil dort ein älteres Plugin lief.

**Im Handbuch**
- Seite Eigene Onlinebuchung und WordPress: Schritt `plugin-update` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-379`.

## 21.11.2026 · NELVUO beta.378 · Überall „Buchung“, Plugin aktualisiert sich selbst

Mike 21.11.2026 (Testbuchung auf badbertrich.com): überall „Buchung“ statt „Anfrage“, Bestätigungshinweis behalten; Thermen-Vorteil rechts in der Zusammenfassung.

**Im Handbuch**
- Seite Eigene Onlinebuchung und WordPress: Einleitung „Buchungen“, neuer Schritt `plugin-update`, Schritt `danke` angepasst.
- Seite `/neuigkeiten`: Abschnitt `beta-378`.

## 21.11.2026 · NELVUO beta.377 · Direktbucher-Vorteil im Buchungsformular

Mike 21.11.2026: Angebot der Website („Zwei Nächte Auszeit. Drei Stunden Wärme.“) bei Direktbuchungen im Buchungsformular einbauen, Zeitraum beachten.

**Im Handbuch**
- Seite Eigene Onlinebuchung und WordPress: neuer Schritt `direktvorteil`.
- Seite `/neuigkeiten`: Abschnitt `beta-377`.

## 20.11.2026 · NELVUO beta.376 · Feiertagszeiten, Aushänge als Anhang, Parkplatz-Link

Mike 20.11.2026: Google-Maps-Link zum Parkplatz, Restaurantzeiten aus dem Aushang „Wo gibt's was?“, Aushänge „vielleicht als Datei anhängen“, Thermenzeiten an Weihnachten und Silvester.

**Im Handbuch**
- Seite Gäste und Mails: Schritt `umleitung-feiertage` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-376`.

## 20.11.2026 · NELVUO beta.375 · Hinweis zur Anfahrt präzisiert

Mike 20.11.2026: Umleitung nur aus Richtung Frankfurt, Köln/Belgien/Luxemburg nicht betroffen, immer Einfahrt West von Bad Bertrich, Privatparkplatz mit Google-Maps-Eintrag, bis 70 m in die Fußgängerzone.

**Im Handbuch**
- Seite Gäste und Mails: Schritt `umleitung-feiertage` ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-375`.

## 20.11.2026 · NELVUO beta.374 · Umleitung und Gastronomie an den Feiertagen

Mike 20.11.2026: Umleitung von Alf Fabrik über Kinderbeuren nach Bad Bertrich und Hinweis zur Gastronomie an den Feiertagen (Silvesterparty im Fürstenhof, Öffnungszeiten Therme und Restaurants, Reservierung notwendig, Quellenhof ohne Restaurant und ohne Silvesterparty) in Bestätigung und Begrüßung vor Anreise, alle Sprachen, Gastro-Hinweis endet am 31.12.

**In NELVUO (Repo nelvuo, beta.374)**
- Zwei Hinweise unter Gäste & Mails › Automatische Mails, je schaltbar, mit „gilt ab/bis“ und eigenem Wortlaut je Sprache.

**Im Handbuch**
- Seite Gäste und Mails: neuer Schritt `umleitung-feiertage`.
- Seite `/neuigkeiten`: Abschnitt `beta-374`.

## 20.11.2026 · NELVUO beta.373 · „Gut zu wissen“ in jeder Bestätigung, alle Website-Sprachen

Mike 20.11.2026: Ankunft ab 10:00, Zimmer garantiert ab 15:00, Parken und Thermalbaden in der Vulkaneifel-Therme vorher möglich, Bezahlung bei Anreise (Karte bevorzugt, bar akzeptiert, kein Amex), „alle sprachen wie die Hotelwebsite“, auch Türkisch und Persisch.

**In NELVUO (Repo nelvuo, beta.373)**
- Abschnitt „Gut zu wissen“ in jeder Buchungsbestätigung, einstellbar unter Gäste & Mails › Automatische Mails.
- Gästemails in 9 Sprachen (DE, EN, NL, FR, ES, RU, TR, FA, AR), Formulare in 12 Sprachen, Persisch und Arabisch von rechts nach links.

**Im Handbuch**
- Seite Gäste und Mails: neuer Schritt `gut-zu-wissen`.
- Seite `/neuigkeiten`: Abschnitt `beta-373`.

## 20.11.2026 · NELVUO beta.372 · Zugang nur für Auswertungen und Berichte

Mike 20.11.2026: „Ich brauche eine Benutzerrolle, welche nur die Auswertungen und Berichte sieht und wo dies als Startseite festgelegt ist.“

**In NELVUO (Repo nelvuo, beta.372)**
- Ansicht „Nur Auswertungen & Berichte“ (Startseite Auswertungen, nur lesen); Personalakte: Ansicht und Startseite zusammen wählbar.

**Im Handbuch**
- Seite Personal, Rechte und Sicherheit: neuer Schritt `nur-auswertungen`.
- Seite `/neuigkeiten`: Abschnitt `beta-372`.

## 20.11.2026 · NELVUO beta.371 · Buchung statt Anfrage, fester Anreisetag beim Fasten

Mike 20.11.2026: „Buchungsformulare Hotel/Fasten, es darf nicht Anfrage stehen, sondern Buchung mit der Information, dass die Buchung erst mit der Bestätigung des Hotels rechtskräftig zustande kommt“ und „Anreise immer sonntags, Ausnahme Stammgäste“.

**In NELVUO (Repo nelvuo, beta.371)**
- Formulare /buchen und WordPress-Plugin: „Buchung“, Knopf „Kostenpflichtig buchen“, Hinweis zur Rechtsverbindlichkeit, „Vielen Dank für Ihre Buchung“.
- Fastenkuren: Anreisetag der Rate online verbindlich, Stammgast-Haken mit Rückfrage und Prüfung auf frühere Fastenbuchung.

**Im Handbuch**
- Seite Eigene Onlinebuchung und WordPress: Schritt `danke` aktualisiert, neuer Schritt `fasten-anreisetag`.
- Seite `/neuigkeiten`: Abschnitt `beta-371`.

## 20.11.2026 · NELVUO beta.370 · Startseite je Benutzer festlegen

Mike 20.11.2026: „Ich möchte beim Benutzer die Startseite festlegen.“

**In NELVUO (Repo nelvuo, beta.370)**
- Personalakte › Zugang & Rechte: Kasten „Startseite“ mit Auswahl (Bereich oder einfache Ansicht), Reihenfolge Person › Ansicht › Rolle, gilt ab der nächsten Anmeldung.

**Im Handbuch**
- Seite Personal, Rechte und Sicherheit: neuer Schritt `startseite-festlegen`.
- Seite `/neuigkeiten`: Abschnitt `beta-370`.

## 19.11.2026 · NELVUO beta.369 · Check-in am Anreisetag zurücknehmen

Mike 19.11.2026: „am Anreisetag muss man den Check-in noch zurücknehmen können“.

**In NELVUO (Repo nelvuo, beta.369)**
- Knopf „Check-in zurücknehmen“ (nur am Anreisetag) in Buchungsakte, Rechtsklickmenü und einfacher Ansicht, mit Rückfrage und Eintrag im Änderungsverlauf.

**Im Handbuch**
- Seite mit „Check-in durchführen“: neuer Schritt `check-in-zuruecknehmen`.
- Seite `/neuigkeiten`: Abschnitt `beta-369`.

## 19.11.2026 · NELVUO beta.368 · Gastsuche im Belegungsplan

Mike 19.11.2026: „in die Belegungsmatrix muss ein Suchfeld wo ich nach Gastnamen suchen kann“.

**In NELVUO (Repo nelvuo, beta.368)**
- Feld „Gast suchen …“ über der Belegungsmatrix (Vollansicht und einfache Ansicht), Trefferliste, Klick öffnet die Buchungsakte.

**Im Handbuch**
- Seite Betrieb und Buchungsplan: Schritt `gast-suchen`.
- Seite `/neuigkeiten`: Abschnitt `beta-368`.

## 19.11.2026 · NELVUO beta.367 · Rolle in der Personalakte wechseln

Mike 19.11.2026: „ich muss die Rollen wechseln können“.

**In NELVUO (Repo nelvuo, beta.367)**
- Personal › Akte › Zugang & Rechte: Feld „Rolle“ und Knopf „Rolle wechseln“ für die Administration.

**Im Handbuch**
- Seite Personal, Rechte und Sicherheit: Schritt `rolle-wechseln`.
- Seite `/neuigkeiten`: Abschnitt `beta-367`.

## 19.11.2026 · NELVUO beta.366 · Hund bei Fastenaufenthalten wählbar

Mike 19.11.2026: „der Hund muss auch als Option zu den Fastenaufenthalten“.

**In NELVUO (Repo nelvuo, beta.366)**
- Das Haustier-Produkt (Hund) ist in allen Fastenarrangements „wählbar (Aufpreis)“, mit Anzahl der Tiere, je Tier und Nacht.
- Fastenformular und WordPress-Plugin zeigen es bei den Extras; Rezeption bucht es über „Weitere Produkte“.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-366`.

## 19.11.2026 · NELVUO beta.365 · Zweiter Gast in der Anrede, Firma als Buchender

Mike 19.11.2026: „Höflich wäre hier, wenn bei Doppelzimmer und Belegung mit zwei Personen zwei Einträge zur Verfügung stehen würden, einer Pflicht, der zweite optional, und dies dann auch in den Anschreiben benutzt wird; auch sollte die Möglichkeit bestehen, eine Firma mit Firmenanschrift als Buchender, der Gastname dann zusätzlich.“

**In NELVUO (Repo nelvuo, beta.365)**
- Neue Reservierung: Anrede je Gast, zweiter Gast (optional), Haken „Eine Firma bucht (Rechnungsempfänger)“.
- Gästemails nennen beide Gäste; Rechnung, Stornorechnung, Inforechnung und Angebot gehen an die Firma.
- Buchungsakte: Knopf „Zweiter Gast und Firma“, „Firmenkarte“.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-365`.

## 18.11.2026 · NELVUO beta.364 · Belegungsplan scrollt am Ende weiter

Mike 18.11.2026: „scrollen auf der Belegungsmatrix, nach erreichen des unteren Endes scrollt er nicht die komplette seite weiter sondern bleibt hängen wenn die Mouse sich innerhalb der Matrix befindet“.

**In NELVUO (Repo nelvuo, beta.364)**
- Belegungsplan: Am oberen oder unteren Ende gibt das Mausrad an die Seite weiter; waagerecht bleibt alles im Plan.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-364`.

## 17.11.2026 · NELVUO beta.363 · Produkte im bisherigen System auch über den Namen zuordnen

Nachtrag 21.12.2026 (Abgleich): Diese Version fehlte bisher im Handbuch.

**In NELVUO (Repo nelvuo, beta.363)**
- Administration › Schnittstellen › Ibelsa › Schreiben nach Ibelsa › 2.: Die Spalte „Ibelsa-Produkt (Nr. oder Name)“ nimmt auch den genauen Produktnamen; NELVUO holt die Nummer beim Speichern nur lesend.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-363`.

## 17.11.2026 · NELVUO beta.362 · Produktabgleich vor dem Einschalten

Nachtrag 21.12.2026 (Abgleich): Diese Version fehlte bisher im Handbuch.

**In NELVUO (Repo nelvuo, beta.362)**
- Knopf „Produkte in Ibelsa prüfen (nur lesen)“ mit klarem Stand je Produkt; mehrdeutige oder nicht gefundene Produkte werden nie still übertragen und stehen als Warnung in der Vorschau.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-362`.

## 17.11.2026 · NELVUO beta.361 · Parallelbetrieb überträgt mehr

Nachtrag 21.12.2026 (Abgleich): Diese Version fehlte bisher im Handbuch.

**In NELVUO (Repo nelvuo, beta.361)**
- Schreiben ins bisherige Buchungssystem: geänderte Gastdaten werden nachgetragen, der Hinweis nennt Herkunft, Portal-Nummer, Arrangement und Notiz, Portalbuchungen gehen sofort hinüber, eine Vorschau zeigt vor dem Einschalten alle Änderungen.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-361`.

## 17.11.2026 · NELVUO beta.360 · Mailing an Anreisen

Mike 17.11.2026: „ich brauche ein Mailing für meine Fasten Anreisen am Sonntag, mit unserem schönen Fastenbereich dem neuen Button, kein Stornolink“.

**In NELVUO (Repo nelvuo, beta.360)**
- Mail und Mailings › Schreiben & Versand › „Mailing an Anreisen“: Empfänger nach Anreisezeitraum und Fasten/Standard, eigene Mail je Gast, Textvorschlag mit Begleiter-Knopf, nie Stornolink. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-360`; Abschnitt „Mailing an Anreisen“ nach dem Fastengast-Begleiter.

## 17.11.2026 · NELVUO beta.359 · Fastengast-Begleiter und Google-Bewertung für Fastengäste

Mike 17.11.2026: „in die Bestätigung für Fastenbuchung muss zusätzlich noch ein Button für den Fastengastbegleiter … mit dem fixen Code 222222“, „bitte auch in die Benachrichtigung 10 Tage vor Anreise“, „nur für die Fastengäste nach Abreise die Aufforderung zur Bewertungsabgabe auf Google“.

**In NELVUO (Repo nelvuo, beta.359)**
- Fastenbuchungen: Begleiter-Knopf mit Zugangscode in Bestätigung und Begrüßung; Google-Bewertungsknopf im Dank nur für Fastengäste; Einstellungen und Platzhalter. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-359`; Abschnitt „Fastengast-Begleiter und Google-Bewertung für Fastengäste“ bei den automatischen Mails.

## 17.11.2026 · NELVUO beta.358 · Stornoknopf in der Buchungsbestätigung

Mike 17.11.2026: „mach mir da mal einen schönen Button, dass man diesen kryptischen Link nicht sieht“.

**In NELVUO (Repo nelvuo, beta.358)**
- Buchungsbestätigung: Knopf „Buchung kostenfrei stornieren“ statt sichtbarem Stornolink; Textfassung behält den Link. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-358`; Abschnitt „Storno durch den Gast“ angepasst.

## 17.11.2026 · NELVUO beta.357 · Stornokosten nur auf den reinen Übernachtungspreis

Mike 17.11.2026: „Stornogebühren erheben wir nur auf den reinen Übernachtungspreis, alles andere ist rechtlich fraglich“.

**In NELVUO (Repo nelvuo, beta.357)**
- Storno und No-Show nur auf den Übernachtungspreis; Produktauswahl in den Stornobedingungen entfällt; Fehler beim Stornieren von Gruppenbuchungen behoben. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-357`; Seite Stornieren: Abfrage und Nichtanreise angepasst.

## 17.11.2026 · NELVUO beta.356 · Haarlinien zwischen Ober- und Unterreitern

Mike 17.11.2026: „können wir da Haarlinien haben, so das dem Nutzer der Zusammenhang zwischen Oberkategorie und unterkategorie sieht“.

**In NELVUO (Repo nelvuo, beta.356)**
- Administration und Verwaltung: feine Linien von der gewählten Gruppe zu ihren Seiten, Weg zur offenen Seite hervorgehoben. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-356`.

## 17.11.2026 · NELVUO beta.355 · Arrangements und Raten: nur genutzte Produkte

Mike 17.11.2026: „nur die angezeigt bekomme welche ich nutze und neue aus einem Pool mit einem Button Produkt Hinzufügen“, „auch bei den Raten“, „separaten Bereich für Produkte und Zusatzleistungen zum Aufklappen“.

**In NELVUO (Repo nelvuo, beta.355)**
- Arrangement- und Raten-Editor: aufklappbarer Bereich „Produkte und Zusatzleistungen“, nur genutzte Produkte, „+ Produkt hinzufügen“ mit Pool und Suche, Haken weg + Speichern nimmt heraus. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-355`.

## 17.11.2026 · NELVUO beta.354 · Arrangements: nur Frühstück und Tageskarte enthalten

Mike 17.11.2026: „Arrangements enthalten immer eine Tageskarte mit Sauna und das Frühstück, alles andere ist optional und kann zusätzlich gebucht werden“.

**In NELVUO (Repo nelvuo, beta.354)**
- Einmalige Umstellung aller Arrangements außer Fasten: nur Frühstück und Tageskarte enthalten, übrige Leistungen wählbar und online zubuchbar. Hilfe ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-354`; Abschnitt „Arrangements: enthalten oder zubuchbar“ ergänzt.

## 17.11.2026 · NELVUO beta.353 · Ibelsa-Einträge im Belegungsplan anklickbar

Mike 17.11.2026: „Anreise heute, die Buchung lässt sich nicht öffnen, warum?“

**In NELVUO (Repo nelvuo, beta.353)**
- Gestrichelte Balken „Ibelsa · Name“ (nur in Ibelsa, noch keine NELVUO-Buchung) öffnen per Klick ein Fenster mit den Angaben aus Ibelsa, dem Grund und „Als NELVUO-Buchung übernehmen“. Hilfe im Belegungsplan ergänzt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-353`.

## 16.11.2026 · NELVUO beta.352 · Fastenformular: Überschrift und Kostenpflichtig-Hinweis

Mike 16.11.2026: „da muss stehen Buchung Ihres Fastenaufenthaltes, fest gebucht erst durch Bestätigung des Hotels“ und „dem Gast klar sein das dies Kostenpflichtig ist, er jedoch 24h Zeit hat Kostenlos zu stornieren, über link in der Bestätigungsmail“.

**In NELVUO (Repo nelvuo, beta.352)**
- Fastenformular (/buchen und WordPress-Plugin): Überschrift „Buchung Ihres Fastenaufenthaltes“, Hinweis „Fest gebucht erst durch Bestätigung des Hotels.“, Knopf „Kostenpflichtig buchen“ mit 24-h-Stornohinweis. Alle sechs Sprachen.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-352`.

## 16.11.2026 · NELVUO beta.351 · Zusatzleistungen nur zu bestimmten Terminen (Yoga)

Mike 16.11.2026: Yoga-Aufschlag nur zu den Yoga-Terminen, Termine 2027 eingepflegt.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-351`.

## 16.11.2026 · NELVUO beta.350 · Fastenkuren einheitlich bis/ab Stichtag

Mike 16.11.2026: 7 und 21 Nächte einheitlich wie 5 Nächte.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-350`.

## 16.11.2026 · NELVUO beta.349 · Fasten: Einzelzimmer-Aufschlag zubuchbar

Mike 16.11.2026: „Aufschlag Doppel für Einzel Fasten“ stand nach beta.348 noch unter „Enthalten“.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-349`.

## 16.11.2026 · NELVUO beta.348 · Fastenkuren: enthalten oder zubuchbar

Wunsch Mike 16.11.2026: Bei Fasten ist nur Thermalbaden 3h enthalten, alles andere optional und in der Buchungsstrecke zubuchbar.

**In NELVUO (Repo nelvuo, beta.348)**
- Arrangement-Produkte „im Preis enthalten“ oder „wählbar (Aufpreis)“; Formular und WordPress-Plugin zeigen „Enthalten“ und „Zubuchbar“, wählbare als Extras mit Preis.

**Im Handbuch**
- Seite `/preise`: Schritt `#arrangement-waehlbar`.
- Seite `/neuigkeiten`: Abschnitt `beta-348`.

## 16.11.2026 · NELVUO beta.347 · Tagespreise und Sprungleiste

Wunsch Mike 16.11.2026: Ansicht Tagespreise mit Monatsauswahl für alle Mitarbeiter, Knöpfe beim Umschalten oben zum Springen.

**In NELVUO (Repo nelvuo, beta.347)**
- Kachel bzw. Menüpunkt „Tagespreise“: freie Zimmer und Preis je Nacht und Rate mit dynamischen Preisen, Monat wählbar.
- Einfache Ansicht: Sprungleiste mit allen Kacheln oben, sobald eine Kachel offen ist.

**Im Handbuch**
- Neue Seite `/tagespreise` (`#oeffnen`, `#monat`, `#lesen`).
- Seite `/einfache-ansicht`: Schritt `#sprungleiste`, Kacheln ergänzt.
- Seite `/neuigkeiten`: Abschnitt `beta-347`.

## 16.11.2026 · NELVUO beta.346 · Kontrollkopie aller ausgehenden Mails

Wunsch Mike 16.11.2026: ausgehenden Mailverkehr zur Kontrolle in Kopie, konfigurierbar.

**In NELVUO (Repo nelvuo, beta.346)**
- Mail › Einrichtung › Absenderprofil: Feld „Kopie aller ausgehenden Mails an (Kontrolle)“ (leer = aus). Jede ausgehende Mail, auch interne Hinweise ans Haus, geht als Blindkopie dorthin; keine doppelten Kopien.

**Im Handbuch**
- Seite `/mail`: Schritt `#kontrollkopie`.
- Seite `/neuigkeiten`: Abschnitt `beta-346`.

## 16.11.2026 · NELVUO beta.345 · Website-Schlüssel je Website

Wunsch Mike 16.11.2026: Fastenformular auf mikemuellers.com („Website-Schlüssel ungültig“).

**In NELVUO (Repo nelvuo, beta.345)**
- Mehrere benannte Website-Schlüssel (je Website einer), Umbenennen, Erneuern, Entfernen; der bisherige gilt weiter.
- Fehlermeldung im Plugin nennt die letzten vier Zeichen des eingetragenen Schlüssels.

**Im Handbuch**
- Seite `/onlinebuchung`: Schritte `#website-schluessel` und `#nur-fasten`.
- Seite `/neuigkeiten`: Abschnitt `beta-345`.

## 16.11.2026 · NELVUO beta.344 · Sperrzeiten in den Raten und Hotel schließen

Wunsch Mike 16.11.2026: „Sperrzeiten nur für Fasten eintragen“ (als Sperrzeiten in den Raten) und „das Hotel temporär schließen“.

**In NELVUO (Repo nelvuo, beta.344)**
- Ratenpflege: Kasten „Sperrzeiten dieser Rate“. Die Rate ist in den gesperrten Nächten nicht buchbar (Webformular, WordPress-Plugin, Fastenkuren und Arrangements, Channex-Verkaufsstopp).
- Administration › Haus & Zimmer: „Hotel vorübergehend schließen“. Online und über die Portale sind keine Zimmer frei, und der Plan zeigt den Zeitraum rot.

**Im Handbuch**
- Seite `/preise`: Schritt `#sperrzeiten`.
- Seite `/zimmer`: Schritt `#schliesszeiten`.
- Seite `/neuigkeiten`: Abschnitt `beta-344`.

## 15.11.2026 · NELVUO beta.343 · Knopf in der Anfrage-Mail

Wunsch Mike 15.11.2026: „in der Benachrichtigung neue Buchungsanfrage wäre ein Button mit direktlink zu Maske Offene Anfrage nicht schlecht“.

**In NELVUO (Repo nelvuo, beta.343)**
- Mail „Neue Buchungsanfrage“ ans Haus mit Knopf „Anfrage in NELVUO öffnen“; nach der PIN-Anmeldung ist die Anfrage unter „Offene Anfragen“ hervorgehoben.

**Im Handbuch**
- Seite `/reservierung`: Schritt `#anfrage-aus-mail`.
- Seite `/neuigkeiten`: Abschnitt `beta-343`.

## 15.11.2026 · NELVUO beta.342 · Schalter und Regel je automatischer Mail

Wunsch Mike 15.11.2026: „es sollte ein Schalter und Regel für jeden Typ von Automail geben“.

**In NELVUO (Repo nelvuo, beta.342)**
- Kasten „Automatische Mails“ (Administration › Gäste & Mails) mit Übersicht aller 10 Automails: Empfänger, Regel, Schalter.
- Buchungsbestätigung, Begrüßung, Dank: Regeln Herkunft (alle/Direkt/Portal) und Linie (beide/Standard/Fasten); Begrüßung optional ohne kurzfristige Buchungen.
- Neu schaltbar: Stornobestätigung, Gutschein-Bestellbestätigung, Wellness-Eingangsbestätigung, Hinweise ans Haus.

**Im Handbuch**
- Seite `/mail`: Schritte `#automails` und `#automail-regeln` (ersetzt „Automails planen“).
- Seite `/neuigkeiten`: Abschnitt `beta-342`.

## 15.11.2026 · NELVUO beta.341 · Zimmer bei Anfrage blockieren, Übernehmen legt Buchung an

Wunsch Mike 15.11.2026: „nach eingang einer Buchungsanfrage sollte ein Zimmer der Kategorie blockiert sein“ und „mit Buchung übernehmen sollte die Buchung zustande kommen, als Formular mit der Möglichkeit der Zimmervergabe“.

**In NELVUO (Repo nelvuo, beta.341)**
- Offene Anfragen blockieren je Zimmer eine Einheit der Kategorie (Buchungsformular, Channex/Portale, Google, Belegungsplan „ohne Zimmer“) bis Übernahme, Absage, „Blockierung aufheben“ oder Ablauf der Haltefrist (Standard 3 Tage, Einstellung in Gäste & Mails).
- „Übernehmen“ öffnet ein Fenster mit Zimmerauswahl und legt die Buchung direkt an; „Im Formular“ wie bisher.

**Im Handbuch**
- Seite `/reservierung`: Schritt `#anfragen` angepasst, neuer Schritt `#blockieren`.
- Seite `/neuigkeiten`: Abschnitt `beta-341`.

## 15.11.2026 · NELVUO beta.340 · Buchungsanfrage und Danke-Seite

Wunsch Mike 15.11.2026: „da sollte stehen Buchungsanfrage mit dem Hinweis das eine Buchung mit der Bestätigung zustande kommt“ und „nach absenden muss der Kunde zur dankeseite weiter geleitet werden“.

**In NELVUO (Repo nelvuo, beta.340)**
- Knopf „Buchungsanfrage senden“ statt „Unverbindlich anfragen“, Hinweis „Dies ist eine Buchungsanfrage. Die Buchung kommt erst mit unserer Bestätigung per E-Mail zustande. Die Anfrage ist kostenlos.“ (6 Sprachen, /buchen/ und WordPress-Plugin).
- Neue Einstellung „Danke-Seite nach dem Absenden“ in Administration › Gäste & Mails; /buchen/ und Plugin (ab 1.340, sofern dort keine eigene Weiterleitung steht) leiten nach der Anfrage dorthin.

**Im Handbuch**
- Seite `/onlinebuchung`: Einleitung angepasst, neuer Schritt `#danke`.
- Seite `/neuigkeiten`: Abschnitt `beta-340`.

## 15.11.2026 · NELVUO beta.339 · Abmelden-Knopf für den Personalwechsel

Wunsch Mike 15.11.2026: „wir brauchen noch einen abmeldebutton bei Personalwechsel“.

**In NELVUO (Repo nelvuo, beta.339)**
- Roter Knopf „Abmelden“ unten in der Seitenleiste unter dem Namen (eingeklappt als Symbol, schmal in der Kopfzeile); in der einfachen Ansicht oben rechts.
- Ein Klick beendet die Sitzung beim Server, vergisst Ansicht und Startseite und zeigt die PIN-Anmeldung; Rückfrage, wenn eine Akte oder ein Fenster offen ist; Zweitbildschirm-Fenster schließt mit.
- Automatisches Abmelden bleibt aus.

**Im Handbuch**
- Seite `/schnellstart`: Schritt „5. Abmelden bei Personalwechsel“ (`#personalwechsel`).
- Seite `/einfache-ansicht`: Schritt `#abmelden`.
- Seite `/neuigkeiten`: Abschnitt `beta-339`.

## 15.11.2026 · NELVUO beta.338 · Knopf über dem Plan entfällt

Wunsch Mike 15.11.2026: „der Button kann weg, mit dem Reiter elegant gelöst“.

**In NELVUO (Repo nelvuo, beta.338)**
- Knopf „▸ Schnellansichten“ über der Belegungsmatrix entfernt; Auf-/Zuklappen nur noch über den Reiter „» Schnellansichten“ und „«“.

**Im Handbuch**
- Seite `/betrieb`, Schritt `#schnellansichten`: Satz zum Knopf gestrichen.
- Seite `/neuigkeiten`: Abschnitt `beta-338`.

## 15.11.2026 · NELVUO beta.337 · Steueranteile in Raten, Fasten-Betreuung 40 % zu 19 %

Wunsch Mike 15.11.2026: „bei den Fastenraten müssen wir von dem reinen Übernachtungspreis 40% als Betreuungsanteil separat versteuern …“ und „wir müssen das für die bestehenden Fastenprogramme mit einbauen“.

**In NELVUO (Repo nelvuo, beta.337)**
- Rate: „Steueranteile vom Übernachtungspreis“ (Name, Prozent, Steuersatz, Erlöskonto); Vorgabe Fasten Betreuung 40 % zu 19 %, auch für bestehende Fastenraten.
- Rechnung: eigene Zeile je Anteil, Gesamtpreis unverändert.

**Im Handbuch**
- Seite `/preise`: neuer Schritt „Steueranteile, z. B. Betreuung bei Fasten“ (`#steueranteile`).
- Seite `/neuigkeiten`: Abschnitt `beta-337`.

## 15.11.2026 · NELVUO beta.336 · Schnellansichten statt Filter

Wunsch Mike 15.11.2026: „anstatt Filter sollte da auch Schnellansicht stehen, es muss offensichtlich sein das man erweitern kann“.

**In NELVUO (Repo nelvuo, beta.336)**
- Knopf über der Belegungsmatrix „☰ Filter“ → „Schnellansichten“ mit Pfeil (▸ zu, ◂ offen).
- Eingeklappt: schmale Leiste „» Schnellansichten“ links neben der Matrix zum Aufklappen; offen: „«“ neben der Überschrift zum Einklappen.

**Im Handbuch**
- Seite `/betrieb`: neuer Schritt „Schnellansichten auf- und zuklappen“ (`#schnellansichten`).
- Seite `/neuigkeiten`: Abschnitt `beta-336`.

## 15.11.2026 · NELVUO beta.335 · Farbschema im Look des Handbuchs

Wunsch Mike 15.11.2026: „ich finde diese Gelbtöne und das Layout richtig gut, bitte für NELVUO anlegen“.

**In NELVUO (Repo nelvuo, beta.335)**
- Neues Farbschema „Waldgrün & Sonnengelb“ (`handbuch`) mit den Farben aus `style.css` dieses Handbuchs (Waldgrün #173c38, Salbei #eaf2df, Creme #fffdf7, Sonnengelb #f0ca4d, Hellgelb #fff3b7, Gold #c8961c) und dessen Aufbau (weiße Seitenleiste mit gelb-grüner Pille, runde Karten, Tipp-Kästen).
- Wählbar je Benutzer („Mein Farbschema“) oder als Hausstandard; Standard bleibt „Klar“.

**Im Handbuch**
- Seite `/neuigkeiten`: Abschnitt `beta-335`. Keine Änderungen an Farben oder Layout des Handbuchs.

## 15.11.2026 · NELVUO beta.334 · Hilfe verlinkt das Handbuch

Wunsch Mike 15.11.2026: „bitte verlinke aus dem Programm die Hilfethemen … dokumentiere deine Arbeiten dort“.

**In NELVUO (Repo nelvuo, beta.334)**
- Jedes der 49 Hilfethemen zeigt oben den Link „Im Handbuch lesen“ (neuer Tab). Zuordnung in `hilfe.js` (`HELP_HANDBUCH`, `HELP_HANDBUCH_ANKER`, `handbuchLink`).
- Öffnet die Hilfe einen Unterabschnitt (z. B. Verwaltung › Auswertungen), springt der Link direkt zum passenden Abschnitt im Handbuch, soweit es ihn gibt (20 Abschnitte).

**Im Handbuch**
- 20 neue Seiten: Reservierung, Gruppen, Storno, Ressourcen, Tageslisten, Tageswechsel, Hausmeister und Zimmerakte, Einfache Ansicht, Gutscheine, Wellness, Haussafe, Tagesabschluss, Verwaltung/Finanzen, Prüfpaket, Verfahrensdokumentation, Zuschläge, Kontrollansicht, Vertrag, Google Hotels und „Neu in NELVUO“ (jetzt 42 Seiten).
- Neue Abschnitte in bestehenden Seiten: Frühstücks-Tablet, TSE, Zugang für Buchhaltung, Personalakte, Änderungsprotokoll, Lizenz und Datensicherung, Mike, Ideen und Wünsche.
- Jeder Abschnitt hat eine Sprungmarke (`#…`), angesprungene Abschnitte werden hervorgehoben; `#` neben dem Titel kopiert den Link.
- `links.json` 1.1.0 mit allen Seiten, Sprungmarken und der Zuordnung aus NELVUO; `sitemap.xml` mit allen Seiten.
- `werkzeug/pruefe-hilfe-links.mjs` prüft die Zuordnung; `.htaccess` liefert `werkzeug/`, README und CHANGELOG nicht aus.

**Hochladen:** Inhalt des Repos (ohne `.git`) in das Webverzeichnis von handbuch.nelvuo.de; ersetzt `index.php`, `style.css`, `.htaccess`, `links.json`, `sitemap.xml`.
