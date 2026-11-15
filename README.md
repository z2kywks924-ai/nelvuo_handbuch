# NELVUO Handbuch

Eigenständiges, WordPress-freies Online-Handbuch für [handbuch.nelvuo.de](https://handbuch.nelvuo.de/).

## Betrieb

- PHP 8.1 oder neuer
- Keine Datenbank, keine externen Bibliotheken
- Dokumentationsseiten liegen zentral in `index.php` im Array `$pages`.
- Jede Seite hat eine kurze, dauerhafte Adresse, z. B. `/buchungsakte`, `/rechnungen` oder `/channelmanager`.
- NELVUO kann diese Zieladressen direkt aus der Kontext-Hilfe verlinken.

## Auslieferung

Den Inhalt dieses Ordners in das Webverzeichnis der Subdomain `handbuch.nelvuo.de` hochladen. Die Datei `.htaccess` sorgt für die kurzen Adressen.

## Redaktion

Neue Inhalte ergänzen Sie als weiteren Eintrag im Array `$pages`. Jede Anleitung nutzt eine freundliche Einleitung, klare Arbeitsschritte und einen kurzen Hinweis für den sicheren Alltag.

## Verknüpfung mit der Hilfe in NELVUO (seit NELVUO beta.334)

- Jedes Hilfethema in NELVUO zeigt oben den Link **„Im Handbuch lesen“**. Er öffnet die passende Seite hier im neuen Tab, bei Unterabschnitten direkt an der Sprungmarke (z. B. `/storno#noshow`).
- Die Zuordnung steht in NELVUO in `php-beta/public-site/app/hilfe.js` (`HELP_HANDBUCH` für Themen, `HELP_HANDBUCH_ANKER` für Abschnitte). `links.json` enthält dieselbe Zuordnung zum Nachschlagen.
- Jeder Abschnitt (`steps`) hat eine Sprungmarke: das Feld `'id'` oder, wenn es fehlt, der Titel in Kleinbuchstaben mit Bindestrichen. **Verlinkte `'id'`-Werte und Seiten-Schlüssel nie umbenennen**, sonst laufen Links aus NELVUO ins Leere.
- Prüfen: `node werkzeug/pruefe-hilfe-links.mjs <nelvuo>/php-beta/public-site/app/hilfe.js` meldet jedes Hilfethema ohne passende Seite oder Sprungmarke.
- Neues Hilfethema in NELVUO → hier eine Seite bzw. einen Abschnitt ergänzen, `sitemap.xml` und `links.json` nachziehen.

## Dokumentation der Entwicklung

Jede Änderung an NELVUO wird auch hier dokumentiert (Wunsch Mike, 15.11.2026):
- `CHANGELOG.md`: was am Handbuch und an der Verknüpfung geändert wurde, je NELVUO-Version.
- Seite **„Neu in NELVUO“** (`/neuigkeiten`): je Version ein kurzer, verständlicher Abschnitt für Anwender.
- Betrifft eine Version eine beschriebene Funktion, wird die passende Seite angepasst.

Stand: 15. November 2026 (NELVUO beta.334).
