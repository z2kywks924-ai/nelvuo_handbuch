<?php
/*
 * Vorlage für das Selbst-Update des Handbuchs.
 * Auf dem Server als aktualisieren-config.php (ohne „.beispiel“) neben index.php ablegen und ausfüllen.
 * Diese Datei gehört NIE ins Repo; das Update überschreibt sie nie.
 */
return [
    // Geheimer Schlüssel für den Cronjob-Aufruf, mindestens 20 Zeichen (nur Buchstaben und Ziffern).
    // Cronjob-Adresse: https://handbuch.nelvuo.de/aktualisieren.php?schluessel=<dieser Schlüssel>
    'schluessel' => 'HIER-ZUFAELLIGEN-SCHLUESSEL-EINTRAGEN',

    // Nur nötig, solange das Repo nelvuo_handbuch privat ist: GitHub-Token mit Nur-Lese-Recht „Contents“
    // für genau dieses Repo. Bei öffentlichem Repo leer lassen.
    'github_token' => '',

    // Adresse des Handbuchs für den Selbsttest nach jedem Update.
    'adresse' => 'https://handbuch.nelvuo.de',
];
