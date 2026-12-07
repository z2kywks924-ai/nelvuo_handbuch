<?php
declare(strict_types=1);

/*
 * NELVUO Handbuch – Selbst-Update (seit 07.12.2026).
 *
 * Ein Cronjob im KAS ruft diese Datei regelmäßig auf:
 *     https://handbuch.nelvuo.de/aktualisieren.php?schluessel=<Schlüssel aus aktualisieren-config.php>
 * Sie fragt bei GitHub das neueste Release (öffentliches Repo: ohne Token; privat: github_token in der Config) von z2kywks924-ai/nelvuo_handbuch ab. Gibt es eine neue Fassung,
 * lädt sie das Paket, prüft die SHA-256-Prüfsumme aus manifest.json und jeden Dateinamen, sichert die
 * bisherigen Dateien in .update/sicherung/, spielt das Paket ein und ruft danach die Startseite auf.
 * Antwortet die nicht richtig, kommt die Sicherung sofort zurück.
 *
 * Zugangsdaten liegen NIE im Repo: aktualisieren-config.php wird einmal auf dem Server angelegt
 * (siehe Vorlage aktualisieren-config.beispiel.php) und vom Update nie überschrieben.
 * Ohne Schlüssel antwortet die Datei nur auf ?ping=1 (Selbsttest) und sonst mit 403.
 */

const HB_REPO = 'z2kywks924-ai/nelvuo_handbuch';
const HB_MAX_ZIP = 20 * 1024 * 1024;
const HB_KEEP_BACKUPS = 3;
/* Diese Namen fasst das Update nie an. */
const HB_PROTECTED = ['aktualisieren-config.php', '.update', '.well-known', 'cgi-bin'];

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

if (isset($_GET['ping'])) { echo "NELVUO-Handbuch-Updater bereit\n"; exit; }

$base = __DIR__;
$cfgFile = $base . '/aktualisieren-config.php';
$cfg = is_file($cfgFile) ? (include $cfgFile) : null;
if (!is_array($cfg) || strlen((string)($cfg['schluessel'] ?? '')) < 20) {
    http_response_code(503);
    echo "Selbst-Update ist noch nicht eingerichtet (aktualisieren-config.php fehlt oder Schlüssel kürzer als 20 Zeichen).\n";
    exit;
}
if (!hash_equals((string)$cfg['schluessel'], (string)($_GET['schluessel'] ?? ''))) {
    http_response_code(403);
    echo "Kein Zugriff.\n";
    exit;
}

$state = $base . '/.update';
hb_mkdir($state);
hb_mkdir($state . '/sicherung');
if (!is_file($state . '/.htaccess')) file_put_contents($state . '/.htaccess', "Require all denied\n");

$lock = fopen($state . '/lauf.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) { echo "Ein anderer Lauf ist gerade aktiv.\n"; exit; }

$token = trim((string)($cfg['github_token'] ?? ''));
$site = rtrim((string)($cfg['adresse'] ?? 'https://handbuch.nelvuo.de'), '/');
$force = !empty($_GET['erzwingen']);

try {
    $installed = hb_json(@file_get_contents($state . '/installiert.json')) ?? [];
    if ($token === '') {
        // Öffentliches Repo: Download-Links von github.com, ohne API (kein Abfragelimit für geteilte Server-Adressen).
        $manifest = hb_json(hb_download('https://github.com/' . HB_REPO . '/releases/latest/download/manifest.json', '', 64 * 1024));
        $tag = (string)($manifest['tag'] ?? '');
        $zipName = (string)($manifest['datei'] ?? '');
        if (!preg_match('/^[0-9A-Za-z._-]{1,80}$/', $tag) || !preg_match('/^[0-9A-Za-z._-]{1,120}\.zip$/', $zipName)) throw new RuntimeException('manifest.json ist unvollständig (oder Repo privat: dann github_token eintragen).');
        $zipUrl = 'https://github.com/' . HB_REPO . '/releases/download/' . $tag . '/' . $zipName;
    } else {
        // Privates Repo: über die API mit Nur-Lese-Token.
        [$status, $body] = hb_get('https://api.github.com/repos/' . HB_REPO . '/releases/latest', 'application/vnd.github+json', $token, 2 * 1024 * 1024);
        if ($status === 401 || $status === 403 || $status === 404) throw new RuntimeException("GitHub verweigert den Zugriff (HTTP $status). Ist github_token in aktualisieren-config.php gültig und nicht abgelaufen?");
        if ($status !== 200) throw new RuntimeException("GitHub antwortet mit HTTP $status.");
        $assets = [];
        foreach ((array)(hb_json($body)['assets'] ?? []) as $a) {
            $url = (string)($a['url'] ?? '');
            if (str_starts_with($url, 'https://api.github.com/repos/' . HB_REPO . '/releases/assets/')) $assets[(string)$a['name']] = $url;
        }
        if (!isset($assets['manifest.json'])) throw new RuntimeException('Das Release hat keine manifest.json.');
        $manifest = hb_json(hb_download($assets['manifest.json'], $token, 64 * 1024));
        $zipName = (string)($manifest['datei'] ?? '');
        if (!isset($assets[$zipName])) throw new RuntimeException('Das Paket aus manifest.json fehlt im Release.');
        $zipUrl = $assets[$zipName];
    }
    $version = (string)($manifest['version'] ?? '');
    $sha = strtolower((string)($manifest['sha256'] ?? ''));
    if (!preg_match('/^[0-9A-Za-z._-]{1,64}$/', $version) || !preg_match('/^[a-f0-9]{64}$/', $sha)) throw new RuntimeException('manifest.json ist unvollständig.');

    if (!$force && ($installed['version'] ?? '') === $version) { hb_log($state, "aktuell $version"); echo "Handbuch ist aktuell ($version).\n"; exit; }

    $zipBytes = hb_download($zipUrl, $token, HB_MAX_ZIP);
    if (!hash_equals($sha, hash('sha256', $zipBytes))) throw new RuntimeException('Die Prüfsumme des Pakets stimmt nicht. Es wird nichts installiert.');

    $tmpZip = $state . '/paket.zip';
    file_put_contents($tmpZip, $zipBytes);
    $zip = new ZipArchive();
    if ($zip->open($tmpZip) !== true) throw new RuntimeException('Das Paket lässt sich nicht öffnen.');
    $files = [];
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = (string)$zip->getNameIndex($i);
        if (str_ends_with($name, '/')) continue;
        if (!hb_safe_name($name)) { $zip->close(); throw new RuntimeException("Unzulässiger Dateiname im Paket: $name"); }
        $files[$name] = $i;
    }
    $meta = hb_json(isset($files['VERSION.json']) ? $zip->getFromIndex($files['VERSION.json']) : '');
    if (!isset($files['index.php'], $files['aktualisieren.php']) || ($meta['version'] ?? '') !== $version) { $zip->close(); throw new RuntimeException('Das Paket ist unvollständig oder passt nicht zur Version.'); }

    // Sicherung der bisherigen Dateien
    $backup = $state . '/sicherung/' . gmdate('Ymd-His') . '_' . preg_replace('/[^0-9A-Za-z._-]/', '', (string)($installed['version'] ?? 'erstinstallation'));
    hb_mkdir($backup);
    $old = array_values(array_filter((array)($installed['dateien'] ?? []), 'hb_safe_name'));
    $saved = [];
    foreach (array_unique(array_merge($old, array_keys($files))) as $name) {
        if (is_file("$base/$name")) { hb_mkdir(dirname("$backup/$name")); copy("$base/$name", "$backup/$name"); $saved[] = $name; }
    }
    file_put_contents("$backup/gesichert.json", json_encode(['dateien' => $saved, 'version' => $installed['version'] ?? null], JSON_UNESCAPED_SLASHES));

    // Einspielen: jede Datei erst daneben schreiben, dann umbenennen
    $written = [];
    try {
        foreach ($files as $name => $idx) {
            $data = $zip->getFromIndex($idx);
            if ($data === false) throw new RuntimeException("Datei $name lässt sich nicht lesen.");
            hb_mkdir(dirname("$base/$name"));
            $part = "$base/$name.neu-" . bin2hex(random_bytes(4));
            if (file_put_contents($part, $data) !== strlen($data) || !rename($part, "$base/$name")) { @unlink($part); throw new RuntimeException("Datei $name lässt sich nicht schreiben."); }
            $written[] = $name;
        }
        $zip->close();
        // Dateien, die es in der neuen Fassung nicht mehr gibt
        foreach (array_diff($old, array_keys($files)) as $gone) if (is_file("$base/$gone")) unlink("$base/$gone");
        if (function_exists('opcache_reset')) @opcache_reset();
        hb_selftest($site);
    } catch (Throwable $e) {
        hb_restore($base, $backup, $saved, $written);
        throw new RuntimeException($e->getMessage() . ' Die vorige Fassung ist wiederhergestellt.');
    }

    file_put_contents($state . '/installiert.json', json_encode(['version' => $version, 'sha256' => $sha, 'commit' => $meta['commit'] ?? null, 'installiert' => gmdate('c'), 'dateien' => array_keys($files)], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n");
    @unlink($tmpZip);
    hb_prune($state . '/sicherung');
    hb_log($state, 'installiert ' . $version . ' (vorher ' . ($installed['version'] ?? '–') . ')');
    echo "Handbuch aktualisiert auf $version (vorher " . ($installed['version'] ?? 'unbekannt') . ").\n";
} catch (Throwable $e) {
    @unlink($state . '/paket.zip');
    hb_log($state, 'FEHLER ' . $e->getMessage());
    http_response_code(500);
    echo 'Fehler: ' . $e->getMessage() . "\n";
}

function hb_mkdir(string $dir): void { if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) throw new RuntimeException("Ordner $dir lässt sich nicht anlegen."); }

function hb_json($s): ?array { $d = is_string($s) ? json_decode($s, true) : null; return is_array($d) ? $d : null; }

function hb_log(string $state, string $line): void
{
    $f = $state . '/protokoll.log';
    if (is_file($f) && filesize($f) > 256 * 1024) rename($f, $f . '.alt');
    file_put_contents($f, gmdate('Y-m-d H:i:s') . " UTC  $line\n", FILE_APPEND | LOCK_EX);
}

/* Nur einfache relative Namen; nie Konfiguration, Status-Ordner oder Wege nach oben. */
function hb_safe_name(string $name): bool
{
    if ($name === '' || strlen($name) > 200 || !preg_match('#^(\.htaccess|[A-Za-z0-9_][A-Za-z0-9._-]*)(/(\.htaccess|[A-Za-z0-9_][A-Za-z0-9._-]*))*$#', $name)) return false;
    if (str_contains($name, '..') || preg_match('/\.neu-[0-9a-f]{8}$/', $name)) return false;
    return !in_array(explode('/', $name)[0], HB_PROTECTED, true);
}

/* GET ohne automatische Weiterleitung; Token nur an api.github.com. Liefert [Status, Inhalt, Location]. */
function hb_get(string $url, string $accept, string $token, int $max): array
{
    if (parse_url($url, PHP_URL_SCHEME) !== 'https') throw new RuntimeException('Nur HTTPS ist erlaubt.');
    $headers = ['Accept: ' . $accept, 'User-Agent: NELVUO-Handbuch-Updater', 'X-GitHub-Api-Version: 2022-11-28'];
    if ($token !== '' && parse_url($url, PHP_URL_HOST) === 'api.github.com') $headers[] = 'Authorization: Bearer ' . $token;
    $location = null;
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false, CURLOPT_TIMEOUT => 90, CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_HTTPHEADER => $headers,
        CURLOPT_HEADERFUNCTION => function ($c, $line) use (&$location) { if (stripos($line, 'location:') === 0) $location = trim(substr($line, 9)); return strlen($line); }]);
    $body = curl_exec($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if ($body === false) throw new RuntimeException('Abruf fehlgeschlagen: ' . $error);
    if (strlen((string)$body) > $max) throw new RuntimeException('Abruf ist größer als erlaubt.');
    return [$status, (string)$body, $location];
}

/* Datei laden; GitHub leitet auf kurzlebige Download-Links um (höchstens 3 Sprünge, nur zu GitHub, Token nie mit). */
function hb_download(string $url, string $token, int $max): string
{
    for ($hop = 0; $hop < 4; $hop++) {
        [$status, $body, $location] = hb_get($url, 'application/octet-stream', $hop === 0 ? $token : '', $max);
        if (!in_array($status, [301, 302, 303, 307, 308], true) || !$location) break;
        $host = (string)parse_url($location, PHP_URL_HOST);
        if (!preg_match('/(^|\.)(githubusercontent\.com|github\.com)$/', $host)) throw new RuntimeException("Unerwartete Weiterleitung nach $host.");
        $url = $location;
    }
    if ($status !== 200) throw new RuntimeException("Download fehlgeschlagen (HTTP $status).");
    return $body;
}

/* Nach dem Einspielen: Startseite, eine Unterseite und der Updater selbst müssen antworten. */
function hb_selftest(string $site): void
{
    foreach (['/' => '<footer>', '/neuigkeiten' => '<footer>', '/aktualisieren.php?ping=1' => 'Updater bereit'] as $path => $needle) {
        $ch = curl_init($site . $path . (str_contains($path, '?') ? '&' : '?') . 't=' . time());
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_FOLLOWLOCATION => false, CURLOPT_HTTPHEADER => ['User-Agent: NELVUO-Handbuch-Updater', 'Cache-Control: no-cache']]);
        $body = (string)curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($status !== 200 || !str_contains($body, $needle)) throw new RuntimeException("Selbsttest: $path antwortet nicht richtig (HTTP $status).");
    }
}

function hb_restore(string $base, string $backup, array $saved, array $written): void
{
    foreach ($written as $name) if (!in_array($name, $saved, true) && is_file("$base/$name")) @unlink("$base/$name");
    foreach ($saved as $name) { hb_mkdir(dirname("$base/$name")); @copy("$backup/$name", "$base/$name"); }
    if (function_exists('opcache_reset')) @opcache_reset();
}

function hb_prune(string $dir): void
{
    $all = glob($dir . '/*', GLOB_ONLYDIR) ?: [];
    sort($all);
    foreach (array_slice($all, 0, max(0, count($all) - HB_KEEP_BACKUPS)) as $old) hb_rrmdir($old);
}

function hb_rrmdir(string $dir): void
{
    foreach (scandir($dir) ?: [] as $f) { if ($f === '.' || $f === '..') continue; is_dir("$dir/$f") && !is_link("$dir/$f") ? hb_rrmdir("$dir/$f") : unlink("$dir/$f"); }
    rmdir($dir);
}
