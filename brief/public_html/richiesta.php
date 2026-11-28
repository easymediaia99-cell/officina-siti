<?php
/**
 * Richiesta di bozza — ricevitore del modulo interno. Officina siti (Sharp Metrics Agency).
 *
 * Lo usa solo il team dell'agenzia, con il link di squadra creato da
 * `php strumenti/link.php squadra`. Ogni richiesta finisce in ../dati/richieste/<id>/,
 * fuori dalla cartella pubblica, e all'agenzia arriva un avviso email.
 * Nessun database, nessuna dipendenza.
 *
 * Azioni: verifica · invia
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Rome');

const TIPI_FILE = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/heic' => 'heic',
    'image/heif' => 'heif',
    'image/svg+xml' => 'svg',
    'application/pdf' => 'pdf',
];
const MAX_FILE = 15;
const MAX_MB = 15;
const MAX_INVII_ORA = 30;
const CAMPI = [
    'nome' => 120,
    'settore' => 160,
    'citta' => 120,
    'sito' => 300,
    'profili' => 800,
    'note' => 4000,
    'stile' => 800,
    'chi' => 80,
];
const OBBLIGATORI = ['nome', 'settore', 'citta', 'chi'];

$DATI = dirname(__DIR__) . '/dati';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');

function rispondi(array $dati, int $codice = 200): never
{
    http_response_code($codice);
    echo json_encode($dati, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function errore(string $messaggio, int $codice = 400): never
{
    rispondi(['ok' => false, 'errore' => $messaggio], $codice);
}

function leggi_json(string $file): array
{
    if (!is_file($file)) {
        return [];
    }
    $dati = json_decode((string) file_get_contents($file), true);
    return is_array($dati) ? $dati : [];
}

function taglia(string $testo, int $massimo): string
{
    return function_exists('mb_substr') ? mb_substr($testo, 0, $massimo) : substr($testo, 0, $massimo);
}

function slug(string $testo): string
{
    $testo = strtr(strtolower($testo), [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ç' => 'c', 'ñ' => 'n', "'" => '', '’' => '',
        'À' => 'a', 'È' => 'e', 'É' => 'e', 'Ì' => 'i', 'Ò' => 'o', 'Ù' => 'u',
    ]);
    $testo = trim((string) preg_replace('/[^a-z0-9]+/', '-', $testo), '-');
    return substr($testo, 0, 50) ?: 'bozza';
}

function conta_invio(string $dati): void
{
    $cartella = "$dati/contatori";
    if (!is_dir($cartella)) {
        mkdir($cartella, 0750, true);
    }
    $file = "$cartella/squadra-" . date('YmdH');
    $maniglia = fopen($file, 'c+');
    if ($maniglia === false) {
        return;
    }
    flock($maniglia, LOCK_EX);
    $numero = (int) stream_get_contents($maniglia) + 1;
    ftruncate($maniglia, 0);
    rewind($maniglia);
    fwrite($maniglia, (string) $numero);
    flock($maniglia, LOCK_UN);
    fclose($maniglia);
    foreach (glob("$cartella/squadra-*") ?: [] as $vecchio) {
        if ($vecchio !== $file && filemtime($vecchio) < time() - 7200) {
            @unlink($vecchio);
        }
    }
    if ($numero > MAX_INVII_ORA) {
        errore("Troppe richieste in poco tempo: riprova tra un po'.", 429);
    }
}

/** Elenco piatto dei file arrivati in un campo multiplo (name="file[]"). */
function file_arrivati(string $campo): array
{
    $f = $_FILES[$campo] ?? null;
    if (!is_array($f) || !isset($f['name'])) {
        return [];
    }
    if (!is_array($f['name'])) {
        return [$f];
    }
    $elenco = [];
    foreach (array_keys($f['name']) as $i) {
        $elenco[] = [
            'name' => $f['name'][$i],
            'type' => $f['type'][$i] ?? '',
            'tmp_name' => $f['tmp_name'][$i] ?? '',
            'error' => $f['error'][$i] ?? UPLOAD_ERR_NO_FILE,
            'size' => $f['size'][$i] ?? 0,
        ];
    }
    return $elenco;
}

function mime_di(string $percorso, string $nome): string
{
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = (string) finfo_file($finfo, $percorso);
        finfo_close($finfo);
    }
    $estensione = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
    if (in_array($mime, ['', 'application/octet-stream', 'text/xml', 'application/xml', 'text/plain'], true)) {
        $mime = ['svg' => 'image/svg+xml', 'heic' => 'image/heic', 'heif' => 'image/heif'][$estensione] ?? $mime;
    }
    return $mime;
}

function avvisa(array $config, array $richiesta, int $numero_file): bool
{
    $destinatari = array_filter(
        array_map('trim', explode(',', (string) ($config['email_notifica'] ?? ''))),
        static fn ($a) => filter_var($a, FILTER_VALIDATE_EMAIL)
    );
    if (!$destinatari) {
        return false;
    }
    $a = $richiesta['attivita'];
    $righe = [
        "Richiesta di bozza per {$a['nome']} ({$a['settore']}, {$a['citta']}).",
        '',
        'Chiesta da: ' . $richiesta['chiesta_da'],
        'Sito attuale: ' . ($richiesta['online']['sito'] ?? '—'),
        "Foto e file: $numero_file",
        'Inviata il: ' . date('d/m/Y H:i'),
        '',
        "Per costruirla, apri l'officina in Claude e scrivi: «bozza per {$a['nome']}».",
    ];
    $host = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $host = (string) preg_replace('/[^a-z0-9.-]/', '', $host);
    $mittente = (string) ($config['email_mittente'] ?? '');
    if (!filter_var($mittente, FILTER_VALIDATE_EMAIL)) {
        $mittente = 'brief@' . ($host !== '' ? $host : 'localhost');
    }
    $intestazioni = [
        'From: Officina siti <' . $mittente . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    $oggetto = '=?UTF-8?B?' . base64_encode("Richiesta di bozza: {$a['nome']}") . '?=';
    return @mail(implode(', ', $destinatari), $oggetto, implode("\r\n", $righe), implode("\r\n", $intestazioni));
}

/* ── Richiesta ────────────────────────────────────────── */

$config = leggi_json("$DATI/config.json");
$squadra = leggi_json("$DATI/squadra.json");
$chiave = (string) ($_GET['k'] ?? '');
$token = (string) ($squadra['token'] ?? '');

if (strlen($token) < 32 || !preg_match('/^[a-f0-9]{32,64}$/', $chiave) || !hash_equals($token, $chiave)) {
    usleep(400000);
    errore("Link non valido. Chiedi il link aggiornato a chi gestisce l'officina.", 403);
}

$azione = (string) ($_GET['azione'] ?? '');

if ($azione === 'verifica') {
    $pubblica = ['agenzia' => (string) ($config['agenzia'] ?? ''), 'logo' => (string) ($config['logo'] ?? '')];
    if (preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($config['colore'] ?? ''))) {
        $pubblica['colore'] = $config['colore'];
    }
    rispondi(['ok' => true, 'config' => $pubblica, 'limiti' => ['file' => MAX_FILE, 'mb' => MAX_MB]]);
}

if ($azione !== 'invia' || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    errore('Azione non valida.', 405);
}

conta_invio($DATI);

$campi = [];
foreach (CAMPI as $campo => $massimo) {
    $valore = str_replace("\0", '', (string) ($_POST[$campo] ?? ''));
    $valore = trim((string) preg_replace('/\r\n?/', "\n", $valore));
    if ($valore !== '') {
        $campi[$campo] = taglia($valore, $massimo);
    }
}
foreach (OBBLIGATORI as $campo) {
    if (!isset($campi[$campo])) {
        errore('Mancano dei campi obbligatori: nome, settore, città e chi la chiede.', 422);
    }
}
if (isset($campi['sito']) && !preg_match('#^https?://#i', $campi['sito'])) {
    $campi['sito'] = 'https://' . $campi['sito'];
}

$arrivati = array_values(array_filter(
    array_merge(
        array_map(static fn ($f) => $f + ['tipo' => 'logo'], file_arrivati('logo')),
        array_map(static fn ($f) => $f + ['tipo' => 'foto'], file_arrivati('foto'))
    ),
    static fn ($f) => ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
));
if (count($arrivati) > MAX_FILE) {
    errore('Troppi file: al massimo ' . MAX_FILE . '.', 413);
}
foreach ($arrivati as $f) {
    if (($f['error'] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $f['tmp_name'])) {
        errore('Un file non è arrivato: riprova, o mandalo senza quel file.', 400);
    }
    if ((int) $f['size'] > MAX_MB * 1048576) {
        errore('Un file supera ' . MAX_MB . ' MB.', 413);
    }
    if (!isset(TIPI_FILE[mime_di((string) $f['tmp_name'], (string) $f['name'])])) {
        errore('Formato non accettato: foto JPG, PNG, WebP o HEIC, logo anche SVG o PDF.', 415);
    }
}

$id = date('Ymd-His') . '-' . slug($campi['nome']);
$cartella = "$DATI/richieste/$id";
if (is_dir($cartella)) {
    $id .= '-' . bin2hex(random_bytes(2));
    $cartella = "$DATI/richieste/$id";
}
if (!mkdir("$cartella/materiali", 0750, true)) {
    errore('Non riesco a salvare la richiesta sul server.', 500);
}

$materiali = [];
foreach ($arrivati as $i => $f) {
    $estensione = TIPI_FILE[mime_di((string) $f['tmp_name'], (string) $f['name'])];
    $nome_file = sprintf('%s-%02d-%s.%s', $f['tipo'], $i + 1, bin2hex(random_bytes(4)), $estensione);
    if (!move_uploaded_file((string) $f['tmp_name'], "$cartella/materiali/$nome_file")) {
        errore('Non riesco a salvare un file sul server.', 500);
    }
    @chmod("$cartella/materiali/$nome_file", 0640);
    $materiali[] = [
        'file' => $nome_file,
        'tipo' => $f['tipo'],
        'nome_originale' => taglia((string) preg_replace('/[^\w .()-]+/u', '', (string) $f['name']), 120),
    ];
}

$richiesta = [
    'versione' => 1,
    'id' => $id,
    'inviata_il' => date('c'),
    'chiesta_da' => $campi['chi'],
    'attivita' => ['nome' => $campi['nome'], 'settore' => $campi['settore'], 'citta' => $campi['citta']],
    'online' => array_filter(['sito' => $campi['sito'] ?? null, 'profili' => $campi['profili'] ?? null]),
    'trattativa' => array_filter(['note' => $campi['note'] ?? null, 'stile' => $campi['stile'] ?? null]),
    'materiali' => $materiali,
];
$json = json_encode($richiesta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($json === false || file_put_contents("$cartella/richiesta.json", $json, LOCK_EX) === false) {
    errore('Non riesco a salvare la richiesta sul server.', 500);
}
@chmod("$cartella/richiesta.json", 0640);

$avvisato = avvisa($config, $richiesta, count($materiali));
rispondi(['ok' => true, 'id' => $id, 'nome' => $campi['nome'], 'avviso' => $avvisato]);
