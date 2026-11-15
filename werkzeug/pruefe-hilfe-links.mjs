// Prüft, ob jedes Hilfethema von NELVUO auf eine vorhandene Handbuchseite (und Sprungmarke) zeigt.
// Aufruf:  node werkzeug/pruefe-hilfe-links.mjs <Pfad zu nelvuo>/php-beta/public-site/app/hilfe.js
// Braucht PHP (liest $pages aus index.php). Ergebnis „ok“ oder eine Liste der fehlenden Ziele.
import fs from 'fs'; import os from 'os'; import path from 'path'; import { execFileSync } from 'child_process';
const hilfe = process.argv[2]; if (!hilfe) { console.error('Pfad zu hilfe.js fehlt'); process.exit(2); }
const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'hb-')); fs.copyFileSync(hilfe, path.join(tmp, 'hilfe.mjs'));
fs.writeFileSync(path.join(tmp, 'support.js'), "export const SUPPORT_TEL_ANZEIGE=''; export const supportTelLink=()=>'';");
const h = await import(path.join(tmp, 'hilfe.mjs'));
const root = path.resolve(path.dirname(new URL(import.meta.url).pathname), '..');
const hb = JSON.parse(execFileSync('php', ['-r', `$_GET["seite"]="start"; $_SERVER["REQUEST_URI"]="/"; ob_start(); include ${JSON.stringify(path.join(root, 'index.php'))}; ob_end_clean(); $o=[]; foreach($pages as $k=>$p){ $o[$k]=array_map("step_id",$p["steps"]); } echo json_encode($o);`]).toString());
let bad = 0; const err = (m) => { bad++; console.log('FEHLT', m); };
const ok = (ziel) => { const [s, a] = ziel.split('#'); return hb[s] && (!a || hb[s].includes(a)); };
for (const t of h.HELP_TOPICS) { const z = h.HELP_HANDBUCH[t.id]; if (!z) err(`Zuordnung ${t.id}`); else if (!ok(z)) err(`Handbuch ${t.id} → ${z}`); }
for (const [k, z] of Object.entries(h.HELP_HANDBUCH_ANKER)) { const [id, a] = k.split('#'); const t = h.HELP_TOPICS.find((x) => x.id === id); if (!t || !t.body.includes(`data-anchor="${a}"`)) err(`Hilfeabschnitt ${k}`); if (!ok(z)) err(`Handbuch ${k} → ${z}`); }
for (const id of Object.keys(h.HELP_HANDBUCH)) if (!h.HELP_TOPICS.some((t) => t.id === id)) err(`unbekanntes Thema ${id}`);
console.log(bad ? `${bad} Fehler` : `ok: ${h.HELP_TOPICS.length} Hilfethemen, ${Object.keys(h.HELP_HANDBUCH_ANKER).length} Abschnitte, ${Object.keys(hb).length} Handbuchseiten`);
process.exit(bad ? 1 : 0);
