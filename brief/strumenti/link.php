<?php
/**
 * Link personali del modulo brief. Si usa solo da riga di comando (SSH), mai dal web.
 *
 *   php strumenti/link.php nuovo <cliente> "<Nome attività>"
 *   php strumenti/link.php elenco
 *   php strumenti/link.php chiudi <cliente>
 *   php strumenti/link.php riapri <cliente>
 *   php strumenti/link.php cartella <cliente>
 *   php strumenti/link.php squadra [nuovo]       link del modulo interno «Richiesta di bozza» (nuovo: cambia il codice)
 *   php strumenti/link.php richieste             richieste di bozza arrivate e non ancora scaricate
 *
 * <cliente> è il nome della cartella del cliente nell'officina: minuscole e trattini (es. trattoria-il-ponte).
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
date_default_timezone_set('Europe/Rome');

$DATI = dirname(__DIR__) . '/dati';
$FILE_LINK = "$DATI/link.json";

function esci(string $messaggio, int $codice = 1): never
{
    fwrite($codice === 0 ? STDOUT : STDERR, $messaggio . PHP_EOL);
    exit($codice);
}

function leggi(string $file): array
{
    if (!is_file($file)) {
        return [];
    }
    $dati = json_decode((string) file_get_contents($file), true);
    return is_array($dati) ? $dati : [];
}

function scrivi(string $file, array $dati): void
{
    if (!is_dir(dirname($file))) {
        mkdir(dirname($file), 0750, true);
    }
    $temporaneo = "$file.tmp";
    file_put_contents($temporaneo, json_encode($dati, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    rename($temporaneo, $file);
    @chmod($file, 0640);
}

function indirizzo(array $config, string $token): string
{
    $base = rtrim((string) ($config['url_modulo'] ?? ''), '/');
    return ($base !== '' ? $base : 'http://127.0.0.1:8095') . '/?c=' . $token;
}

function cliente_valido(string $cliente): string
{
    if (!preg_match('/^[a-z0-9][a-z0-9-]{0,59}$/', $cliente)) {
        esci("Nome cliente non valido: «{$cliente}». Usa minuscole, numeri e trattini (es. trattoria-il-ponte).");
    }
    return $cliente;
}

$config = leggi("$DATI/config.json");
$comando = $argv[1] ?? '';

switch ($comando) {
    case 'nuovo':
        $cliente = cliente_valido((string) ($argv[2] ?? ''));
        $nome = trim((string) ($argv[3] ?? '')) ?: $cliente;
        $link = leggi($FILE_LINK);
        foreach ($link as $token => $voce) {
            if (($voce['cliente'] ?? '') === $cliente && ($voce['stato'] ?? '') !== 'chiuso') {
                fwrite(STDERR, "Il cliente ha già un link attivo (stato: {$voce['stato']}). Eccolo:" . PHP_EOL);
                esci(indirizzo($config, $token), 0);
            }
        }
        $token = bin2hex(random_bytes(16));
        $link[$token] = [
            'cliente' => $cliente,
            'nome' => $nome,
            'stato' => 'aperto',
            'creato_il' => date('c'),
        ];
        scrivi($FILE_LINK, $link);
        esci(indirizzo($config, $token), 0);

    case 'elenco':
        $link = leggi($FILE_LINK);
        if (!$link) {
            esci('Nessun link creato.', 0);
        }
        printf("%-28s %-10s %-9s %-12s %s\n", 'CLIENTE', 'STATO', 'FILE', 'CREATO', 'INVIATO');
        foreach ($link as $voce) {
            $file = count(leggi("$DATI/brief/{$voce['cliente']}/materiali.json"));
            printf(
                "%-28s %-10s %-9d %-12s %s\n",
                $voce['cliente'],
                $voce['stato'] ?? '',
                $file,
                substr((string) ($voce['creato_il'] ?? ''), 0, 10),
                substr((string) ($voce['inviato_il'] ?? ''), 0, 10) ?: '—'
            );
        }
        exit(0);

    case 'chiudi':
    case 'riapri':
        $cliente = cliente_valido((string) ($argv[2] ?? ''));
        $link = leggi($FILE_LINK);
        $trovati = 0;
        foreach ($link as $token => $voce) {
            if (($voce['cliente'] ?? '') === $cliente) {
                $link[$token]['stato'] = $comando === 'chiudi' ? 'chiuso' : (isset($voce['inviato_il']) ? 'inviato' : 'aperto');
                $trovati++;
            }
        }
        if (!$trovati) {
            esci("Nessun link per «{$cliente}».");
        }
        scrivi($FILE_LINK, $link);
        esci(($comando === 'chiudi' ? 'Chiuso' : 'Riaperto') . " il link di {$cliente}.", 0);

    case 'cartella':
        $cliente = cliente_valido((string) ($argv[2] ?? ''));
        $percorso = realpath("$DATI/brief/$cliente");
        if ($percorso === false) {
            esci("Nessun dato ricevuto per «{$cliente}».");
        }
        esci($percorso, 0);

    case 'squadra':
        $file = "$DATI/squadra.json";
        $squadra = leggi($file);
        $rinnova = ($argv[2] ?? '') === 'nuovo';
        if ($rinnova || !isset($squadra['token'])) {
            $squadra = ['token' => bin2hex(random_bytes(20)), 'creato_il' => date('c')];
            scrivi($file, $squadra);
            if ($rinnova) {
                fwrite(STDERR, "Codice cambiato: il link vecchio non funziona più. Mandate a tutto il team questo:" . PHP_EOL);
            }
        }
        $base = rtrim((string) ($config['url_modulo'] ?? ''), '/');
        esci(($base !== '' ? $base : 'http://127.0.0.1:8095') . '/bozza.html?k=' . $squadra['token'], 0);

    case 'richieste':
        $cartelle = glob("$DATI/richieste/*/richiesta.json") ?: [];
        if (!$cartelle) {
            esci('Nessuna richiesta di bozza da scaricare.', 0);
        }
        printf("%-48s %-28s %-16s %-6s %s\n", 'ID', 'ATTIVITÀ', 'CHIESTA DA', 'FILE', 'INVIATA');
        foreach ($cartelle as $f) {
            $r = leggi($f);
            printf(
                "%-48s %-28s %-16s %-6d %s\n",
                (string) ($r['id'] ?? basename(dirname($f))),
                (string) ($r['attivita']['nome'] ?? ''),
                (string) ($r['chiesta_da'] ?? ''),
                count($r['materiali'] ?? []),
                str_replace('T', ' ', substr((string) ($r['inviata_il'] ?? ''), 0, 16))
            );
        }
        exit(0);

    default:
        esci("Uso:\n  php strumenti/link.php nuovo <cliente> \"<Nome attività>\"\n  php strumenti/link.php elenco\n  php strumenti/link.php chiudi|riapri|cartella <cliente>\n  php strumenti/link.php squadra [nuovo]\n  php strumenti/link.php richieste");
}
