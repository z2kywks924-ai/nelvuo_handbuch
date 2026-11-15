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

Stand: 15. November 2026.
