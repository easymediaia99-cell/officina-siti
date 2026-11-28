<?php
/**
 * Modulo brief — ricevitore. Officina siti (Sharp Metrics Agency).
 *
 * Salva bozze, file e invii in ../dati, fuori dalla cartella pubblica del sito.
 * Ogni richiesta (tranne «config») vale solo con il codice del link personale
 * creato da strumenti/link.php. Nessun database, nessuna dipendenza.
 *
 * Azioni: config · carica · salva · file · elimina · anteprima · invia
 */
declare(strict_types=1);

date_default_timezone_set('Europe/Rome');

const TIPI_FILE = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
    'image/gif' => 'gif',
    'image/heic' => 'heic',
    'image/heif' => 'heif',
    'image/avif' => 'avif',
    'image/svg+xml' => 'svg',
    'application/pdf' => 'pdf',
    'text/plain' => 'txt',
    'application/msword' => 'doc',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
];
const TIPI_ANTEPRIMA = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
const TIPI_MATERIALE = ['logo', 'foto', 'documento'];
const CATEGORIE = ['', 'locale', 'persone', 'lavori', 'altro'];
const MAX_CORPO = 400 * 1024;
const MAX_RICHIESTE_ORA = 900;

$DATI = dirname(__DIR__) . '/dati';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');

/* ── Funzioni ─────────────────────────────────────────── */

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

function leggi_json(string $file, mixed $predefinito = null): mixed
{
    if (!is_file($file)) {
        return $predefinito;
    }
    $dati = json_decode((string) file_get_contents($file), true);
    return is_array($dati) ? $dati : $predefinito;
}

function scrivi_json(string $file, mixed $dati): void
{
    $cartella = dirname($file);
    if (!is_dir($cartella) && !mkdir($cartella, 0750, true) && !is_dir($cartella)) {
        errore('Non riesco a salvare i dati sul server.', 500);
    }
    $temporaneo = $file . '.tmp-' . bin2hex(random_bytes(4));
    $testo = json_encode($dati, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($testo === false || file_put_contents($temporaneo, $testo, LOCK_EX) === false || !rename($temporaneo, $file)) {
        @unlink($temporaneo);
        errore('Non riesco a salvare i dati sul server.', 500);
    }
    @chmod($file, 0640);
}

function con_blocco(string $file, callable $lavoro): mixed
{
    $cartella = dirname($file);
    if (!is_dir($cartella)) {
        @mkdir($cartella, 0750, true);
    }
    $maniglia = fopen($file, 'c');
    if ($maniglia === false) {
        errore('Server occupato, riprova tra poco.', 503);
    }
    flock($maniglia, LOCK_EX);
    try {
        return $lavoro();
    } finally {
        flock($maniglia, LOCK_UN);
        fclose($maniglia);
    }
}

function corpo_json(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        errore('Metodo non ammesso.', 405);
    }
    $testo = file_get_contents('php://input', false, null, 0, MAX_CORPO + 1);
    if ($testo === false || strlen($testo) > MAX_CORPO) {
        errore('Dati troppo grandi.', 413);
    }
    $dati = json_decode($testo, true);
    if (!is_array($dati)) {
        errore('Dati non validi.');
    }
    return $dati;
}

function config_pubblica(array $config): array
{
    $pubblica = [];
    foreach (['agenzia', 'logo', 'privacy_url'] as $chiave) {
        if (isset($config[$chiave]) && is_string($config[$chiave])) {
            $pubblica[$chiave] = $config[$chiave];
        }
    }
    if (isset($config['colore']) && is_string($config['colore']) && preg_match('/^#[0-9a-fA-F]{6}$/', $config['colore'])) {
        $pubblica['colore'] = $config['colore'];
    }
    foreach (['contatto', 'prodotto_agenzia', 'limiti'] as $chiave) {
        if (isset($config[$chiave]) && is_array($config[$chiave])) {
            $pubblica[$chiave] = $config[$chiave];
        }
    }
    return $pubblica;
}

function voce_pubblica(array $voce): array
{
    return array_intersect_key($voce, array_flip(['id', 'nome', 'tipo', 'categoria', 'mime', 'dimensione']));
}

function nome_pulito(string $nome): string
{
    $nome = basename(str_replace('\\', '/', $nome));
    $nome = (string) preg_replace('/[\x00-\x1F\x7F]+/', '', $nome);
    $nome = trim($nome);
    $nome = function_exists('mb_substr') ? mb_substr($nome, 0, 120) : substr($nome, 0, 120);
    return $nome !== '' ? $nome : 'file';
}

function mime_normalizzato(string $mime, string $nome): string
{
    $estensione = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
    if ($estensione === 'docx' && in_array($mime, ['application/zip', 'application/octet-stream'], true)) {
        return 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
    }
    if ($estensione === 'svg' && in_array($mime, ['text/xml', 'application/xml', 'text/plain', 'text/html'], true)) {
        return 'image/svg+xml';
    }
    if (in_array($estensione, ['heic', 'heif'], true) && $mime === 'application/octet-stream') {
        return 'image/' . $estensione;
    }
    return ['image/x-png' => 'image/png', 'image/pjpeg' => 'image/jpeg'][$mime] ?? $mime;
}

function conta_richiesta(string $dati, string $token): void
{
    $cartella = "$dati/contatori";
    $file = "$cartella/$token-" . date('YmdH') . '.txt';
    $numero = con_blocco("$cartella/$token.blocco", function () use ($file): int {
        $numero = (int) @file_get_contents($file) + 1;
        file_put_contents($file, (string) $numero);
        return $numero;
    });
    if (random_int(1, 100) === 1) {
        foreach (glob("$cartella/*.txt") ?: [] as $vecchio) {
            if (filemtime($vecchio) < time() - 172800) {
                @unlink($vecchio);
            }
        }
    }
    if ($numero > MAX_RICHIESTE_ORA) {
        errore("Troppe richieste in poco tempo: riprova tra un po'.", 429);
    }
}

function avvisa(array $config, array $voce, array $brief, int $numero_file): bool
{
    $destinatari = array_filter(array_map('trim', explode(',', (string) ($config['email_notifica'] ?? ''))), static fn ($a) => filter_var($a, FILTER_VALIDATE_EMAIL));
    if (!$destinatari) {
        return false;
    }
    $cliente = (string) $voce['cliente'];
    $nome = trim((string) ($brief['attivita']['nome'] ?? '')) ?: ((string) ($voce['nome'] ?? '') ?: $cliente);
    $chi = $brief['compilato_da'] ?? [];
    $righe = [
        "È arrivato il brief di $nome ($cliente).",
        '',
        'Compilato da: ' . trim(($chi['nome'] ?? '') . (isset($chi['ruolo']) ? " ({$chi['ruolo']})" : '')),
        'Email: ' . ($chi['email'] ?? '—') . '   Telefono: ' . ($chi['telefono'] ?? '—'),
        "File caricati: $numero_file",
        'Inviato il: ' . date('d/m/Y H:i'),
        '',
        "Per costruire il sito, apri l'officina in Claude e scrivi: «crea il sito di {$cliente}».",
    ];
    $host = strtolower((string) preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $host = (string) preg_replace('/[^a-z0-9.-]/', '', $host);
    $mittente = (string) ($config['email_mittente'] ?? '');
    if (!filter_var($mittente, FILTER_VALIDATE_EMAIL)) {
        $mittente = 'brief@' . ($host !== '' ? $host : 'localhost');
    }
    $intestazioni = [
        'From: Brief del sito <' . $mittente . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    $risposta = (string) ($chi['email'] ?? '');
    if (filter_var($risposta, FILTER_VALIDATE_EMAIL)) {
        $intestazioni[] = 'Reply-To: ' . $risposta;
    }
    $oggetto = '=?UTF-8?B?' . base64_encode("Brief ricevuto: $nome") . '?=';
    return @mail(implode(', ', $destinatari), $oggetto, implode("\r\n", $righe), implode("\r\n", $intestazioni));
}

/* ── Richiesta ────────────────────────────────────────── */

$config = leggi_json("$DATI/config.json", []);
$azione = (string) ($_GET['azione'] ?? '');

if ($azione === 'config') {
    rispondi(['ok' => true, 'config' => config_pubblica($config)]);
}

$token = (string) ($_GET['c'] ?? '');
if (!preg_match('/^[a-f0-9]{32}$/', $token)) {
    errore('Il link non è valido.', 403);
}
$elenco_link = leggi_json("$DATI/link.json", []);
$voce = $elenco_link[$token] ?? null;
if (!is_array($voce) || ($voce['stato'] ?? '') === 'chiuso') {
    errore("Questo link non è più attivo. Scrivi all'agenzia per riceverne uno nuovo.", 403);
}
$cliente = (string) ($voce['cliente'] ?? '');
if (!preg_match('/^[a-z0-9][a-z0-9-]{0,59}$/', $cliente)) {
    errore('Il link è configurato male: avvisa l\'agenzia.', 500);
}
$cartella = "$DATI/brief/$cliente";
$blocco = "$cartella/.blocco";
if (!is_dir("$cartella/materiali") && !mkdir("$cartella/materiali", 0750, true) && !is_dir("$cartella/materiali")) {
    errore('Non riesco a preparare la cartella sul server.', 500);
}
conta_richiesta($DATI, $token);

switch ($azione) {
    case 'carica':
        $materiali = array_map('voce_pubblica', array_values(leggi_json("$cartella/materiali.json", []) ?: []));
        rispondi([
            'ok' => true,
            'link' => [
                'cliente' => $cliente,
                'nome' => (string) ($voce['nome'] ?? ''),
                'stato' => (string) ($voce['stato'] ?? 'aperto'),
                'inviato_il' => $voce['inviato_il'] ?? null,
            ],
            'config' => config_pubblica($config),
            'bozza' => leggi_json("$cartella/bozza.json"),
            'materiali' => $materiali,
        ]);

    case 'salva':
        $in = corpo_json();
        if (!isset($in['bozza']) || !is_array($in['bozza'])) {
            errore('Bozza mancante.');
        }
        $bozza = $in['bozza'];
        $bozza['salvata_il'] = date('c');
        scrivi_json("$cartella/bozza.json", $bozza);
        rispondi(['ok' => true, 'salvata_il' => $bozza['salvata_il']]);

    case 'file':
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            errore('Metodo non ammesso.', 405);
        }
        $file = $_FILES['file'] ?? null;
        if (!is_array($file) || !isset($file['error']) || is_array($file['error'])) {
            errore('File mancante.');
        }
        if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            errore('Il file è troppo grande.', 413);
        }
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            errore('Caricamento non riuscito, riprova.');
        }
        $mb = max(1, min(50, (int) ($config['limiti']['mb_file'] ?? 15)));
        if ((int) $file['size'] > $mb * 1048576) {
            errore("Il file è troppo grande (massimo $mb MB).", 413);
        }
        $tipo = (string) ($_POST['tipo'] ?? '');
        if (!in_array($tipo, TIPI_MATERIALE, true)) {
            errore('Tipo di file non valido.');
        }
        $categoria = (string) ($_POST['categoria'] ?? '');
        if (!in_array($categoria, CATEGORIE, true)) {
            $categoria = '';
        }
        $nome = nome_pulito((string) $file['name']);
        $mime = mime_normalizzato((string) ((new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: ''), $nome);
        if (!isset(TIPI_FILE[$mime])) {
            errore('Formato non accettato: usa foto (JPG, PNG, WebP, HEIC), PDF o documenti Word.', 415);
        }
        $massimo = max(1, min(200, (int) ($config['limiti']['file_max'] ?? 60)));
        $esito = con_blocco($blocco, function () use ($cartella, $file, $mime, $tipo, $categoria, $nome, $massimo): array {
            $elenco = leggi_json("$cartella/materiali.json", []) ?: [];
            if (count($elenco) >= $massimo) {
                return ['errore' => "Hai già caricato il numero massimo di file ($massimo)."];
            }
            $id = bin2hex(random_bytes(8));
            $nome_file = $id . '.' . TIPI_FILE[$mime];
            if (!move_uploaded_file($file['tmp_name'], "$cartella/materiali/$nome_file")) {
                return ['errore' => 'Non riesco a salvare il file sul server.'];
            }
            @chmod("$cartella/materiali/$nome_file", 0640);
            $elenco[$id] = [
                'id' => $id,
                'nome' => $nome,
                'tipo' => $tipo,
                'categoria' => $categoria,
                'mime' => $mime,
                'dimensione' => (int) $file['size'],
                'file' => $nome_file,
                'caricato_il' => date('c'),
            ];
            scrivi_json("$cartella/materiali.json", $elenco);
            return ['voce' => $elenco[$id]];
        });
        if (isset($esito['errore'])) {
            errore($esito['errore'], 409);
        }
        rispondi(['ok' => true, 'file' => voce_pubblica($esito['voce'])]);

    case 'elimina':
        $in = corpo_json();
        $id = (string) ($in['id'] ?? '');
        if (!preg_match('/^[a-f0-9]{16}$/', $id)) {
            errore('File non valido.');
        }
        con_blocco($blocco, function () use ($cartella, $id): void {
            $elenco = leggi_json("$cartella/materiali.json", []) ?: [];
            if (isset($elenco[$id])) {
                @unlink("$cartella/materiali/" . basename((string) $elenco[$id]['file']));
                unset($elenco[$id]);
                scrivi_json("$cartella/materiali.json", $elenco);
            }
        });
        rispondi(['ok' => true]);

    case 'anteprima':
        $id = (string) ($_GET['id'] ?? '');
        if (!preg_match('/^[a-f0-9]{16}$/', $id)) {
            errore('File non valido.');
        }
        $elenco = leggi_json("$cartella/materiali.json", []) ?: [];
        $file = $elenco[$id] ?? null;
        if (!is_array($file) || !in_array($file['mime'] ?? '', TIPI_ANTEPRIMA, true)) {
            errore('Anteprima non disponibile.', 404);
        }
        $percorso = "$cartella/materiali/" . basename((string) $file['file']);
        if (!is_file($percorso)) {
            errore('File non trovato.', 404);
        }
        header('Content-Type: ' . $file['mime']);
        header('Content-Length: ' . filesize($percorso));
        header('Content-Disposition: inline');
        header('Cache-Control: private, max-age=3600');
        readfile($percorso);
        exit;

    case 'invia':
        $in = corpo_json();
        $brief = $in['brief'] ?? null;
        if (!is_array($brief)) {
            errore('Brief mancante.');
        }
        if (($brief['consenso_privacy'] ?? null) !== true) {
            errore('Serve il consenso alla privacy per inviare.');
        }
        $adesso = date('c');
        $brief['meta'] = array_merge(is_array($brief['meta'] ?? null) ? $brief['meta'] : [], [
            'cliente' => $cliente,
            'nome' => (string) ($voce['nome'] ?? ''),
            'inviato_il' => $adesso,
        ]);
        scrivi_json("$cartella/inviato-" . date('Ymd-His') . '.json', $brief);
        con_blocco("$DATI/.link.blocco", function () use ($DATI, $token, $adesso): void {
            $elenco = leggi_json("$DATI/link.json", []) ?: [];
            if (isset($elenco[$token])) {
                $elenco[$token]['stato'] = 'inviato';
                $elenco[$token]['inviato_il'] = $adesso;
                scrivi_json("$DATI/link.json", $elenco);
            }
        });
        $numero_file = count(leggi_json("$cartella/materiali.json", []) ?: []);
        rispondi(['ok' => true, 'inviato_il' => $adesso, 'avviso_email' => avvisa($config, $voce, $brief, $numero_file)]);

    default:
        errore('Azione sconosciuta.');
}
