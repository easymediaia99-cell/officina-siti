#!/usr/bin/env bash
# Il modulo brief sul server, senza ssh a mano (procedura brief-cliente, agente gestore-hosting).
#
#   bash strumenti/brief.sh elenco                          stato dei link di tutti i clienti
#   bash strumenti/brief.sh nuovo <cliente> "<Nome attività>" crea (o ristampa) il link personale
#   bash strumenti/brief.sh scarica <cliente>               dati del server in clienti/<cliente>/brief-ricevuto/
#   bash strumenti/brief.sh chiudi <cliente>                il link smette di funzionare
#   bash strumenti/brief.sh cancella <cliente>              chiude il link e cancella i dati del cliente dal server
#   bash strumenti/brief.sh installa                        copia il modulo sul server (una volta, e per aggiornarlo)
#   bash strumenti/brief.sh squadra [nuovo]                 link del modulo interno «Richiesta di bozza» (nuovo: cambia il codice)
#   bash strumenti/brief.sh richieste                       richieste di bozza arrivate e non ancora scaricate
#   bash strumenti/brief.sh scarica-richiesta <id> <cliente> richiesta in clienti/<cliente>/, poi la toglie dal server
#
# Il sito del modulo è la riga con ambiente «brief» in agenzia/siti.txt.
set -uo pipefail
NOME_STRUMENTO="brief.sh"
. "$(dirname "${BASH_SOURCE[0]}")/_comune.sh"

uso() { sed -n '3,12p' "${BASH_SOURCE[0]}" | sed 's/^# \{0,1\}//' >&2; exit 2; }

case "${1:-}" in elenco|nuovo|scarica|chiudi|cancella|installa|squadra|richieste|scarica-richiesta) ;; *) uso ;; esac
trova_sito "_brief" "brief"

link_php() { # argomenti per strumenti/link.php
  esegui_remoto "$(intestazione_remota)
php \"\$SITO/strumenti/link.php\" $(quota "$@")" </dev/null
}

azione="${1:-}"
case "$azione" in
  elenco) link_php elenco ;;
  nuovo)
    valida_slug "${2:-}"; [ -n "${3:-}" ] || errore "manca il nome dell'attività."
    link_php nuovo "$2" "$3" ;;
  chiudi)
    valida_slug "${2:-}"; link_php chiudi "$2" ;;
  cancella)
    valida_slug "${2:-}"
    esegui_remoto "$(intestazione_remota)
php \"\$SITO/strumenti/link.php\" chiudi $(printf '%q' "$2") >/dev/null 2>&1
D=\"\$SITO/dati/brief/$2\"
[ -d \"\$D\" ] || { echo \"Nessun dato sul server per $2.\"; exit 0; }
rm -rf \"\$D\" && echo \"Cancellati dal server i dati del brief di $2 (link chiuso).\"" </dev/null ;;
  scarica)
    valida_slug "${2:-}"
    cartella="$QUI/clienti/$2"
    [ -d "$cartella" ] || errore "manca la cartella clienti/$2: prima «nuovo cliente»."
    arrivo="$cartella/.brief-in-arrivo"; rm -rf "$arrivo"; mkdir -p "$arrivo"
    if ! esegui_remoto "$(intestazione_remota)
cd \"\$SITO/dati/brief\" 2>/dev/null && [ -d $(printf '%q' "$2") ] || { echo \"Nessun dato sul server per $2: il cliente non ha ancora salvato niente.\" >&2; exit 94; }
tar -cf - $(printf '%q' "$2")" </dev/null | tar -xf - -C "$arrivo"; then
      rm -rf "$arrivo"; exit 1
    fi
    [ -d "$arrivo/$2" ] || { rm -rf "$arrivo"; errore "trasferimento non riuscito."; }
    if [ -d "$cartella/brief-ricevuto" ]; then
      vecchia="$cartella/brief-ricevuto-$(date +%Y%m%d-%H%M%S)"
      mv "$cartella/brief-ricevuto" "$vecchia" && echo "Copia precedente: ${vecchia#$QUI/}"
    fi
    mv "$arrivo/$2" "$cartella/brief-ricevuto" && rm -rf "$arrivo"
    rm -f "$cartella/brief-ricevuto/.blocco"   # file di servizio del modulo sul server, non serve qui
    inviati=$(ls -1 "$cartella/brief-ricevuto" 2>/dev/null | grep -c '^inviato-' || true)
    file=$(ls -1 "$cartella/brief-ricevuto/materiali" 2>/dev/null | wc -l | tr -d ' ')
    echo "Scaricato in clienti/$2/brief-ricevuto: $inviati invii, $file file nei materiali." ;;
  squadra)
    if [ -n "${2:-}" ]; then [ "$2" = nuovo ] || uso; link_php squadra nuovo; else link_php squadra; fi ;;
  richieste) link_php richieste ;;
  scarica-richiesta)
    id="${2:-}"
    [[ "$id" =~ ^[0-9]{8}-[0-9]{6}-[a-z0-9-]{1,60}$ ]] || errore "ID della richiesta non valido: «$id» (lo stampa «brief.sh richieste»)."
    valida_slug "${3:-}"
    cartella="$QUI/clienti/$3"
    [ -d "$cartella" ] || errore "manca la cartella clienti/$3: prima i passi di «nuovo-cliente»."
    arrivo="$cartella/.richiesta-in-arrivo"; rm -rf "$arrivo"; mkdir -p "$arrivo"
    if ! esegui_remoto "$(intestazione_remota)
cd \"\$SITO/dati/richieste\" 2>/dev/null && [ -f $(printf '%q' "$id")/richiesta.json ] || { echo \"Richiesta $id non trovata sul server.\" >&2; exit 94; }
tar -cf - $(printf '%q' "$id")" </dev/null | tar -xf - -C "$arrivo"; then
      rm -rf "$arrivo"; exit 1
    fi
    [ -f "$arrivo/$id/richiesta.json" ] || { rm -rf "$arrivo"; errore "trasferimento non riuscito."; }
    mkdir -p "$cartella/materiali"
    file=0
    for f in "$arrivo/$id/materiali/"*; do
      [ -f "$f" ] || continue
      mv "$f" "$cartella/materiali/" && file=$((file + 1))
    done
    [ -f "$cartella/richiesta-bozza.json" ] && mv "$cartella/richiesta-bozza.json" "$cartella/richiesta-bozza-$(date +%Y%m%d-%H%M%S).json"
    mv "$arrivo/$id/richiesta.json" "$cartella/richiesta-bozza.json" && rm -rf "$arrivo"
    esegui_remoto "$(intestazione_remota)
rm -rf \"\$SITO/dati/richieste/$id\"" </dev/null || echo "Attenzione: scaricata, ma non sono riuscito a toglierla dal server." >&2
    echo "Scaricata in clienti/$3/richiesta-bozza.json, $file file in materiali/. Tolta dal server." ;;
  installa)
    sorgente="$QUI/brief"
    [ -d "$sorgente/public_html" ] && [ -f "$sorgente/strumenti/link.php" ] || errore "manca la cartella brief/ del modulo."
    if grep -q '{{' "$sorgente/esempio-config.json"; then
      errore "brief/esempio-config.json ha ancora segnaposto tra doppie graffe: compilalo prima di installare."
    fi
    tar -cf - "${ESCLUSI[@]}" -C "$sorgente/public_html" . | esegui_remoto "$(intestazione_remota)
tar -xf - -C \"\$PUB\" && echo \"Pagina del modulo copiata in public_html.\"" || exit 1
    tar -cf - "${ESCLUSI[@]}" -C "$sorgente" strumenti | esegui_remoto "$(intestazione_remota)
tar -xf - -C \"\$SITO\" && echo \"Strumenti copiati.\"" || exit 1
    esegui_remoto "$(intestazione_remota)
mkdir -p \"\$SITO/dati/brief\" \"\$SITO/dati/richieste\" && chmod 750 \"\$SITO/dati\" \"\$SITO/dati/brief\" \"\$SITO/dati/richieste\" || exit 1
if [ -f \"\$SITO/dati/config.json\" ]; then cat >/dev/null; echo \"dati/config.json c'è già: non lo tocco.\"
else cat > \"\$SITO/dati/config.json\" && chmod 640 \"\$SITO/dati/config.json\" && echo \"dati/config.json scritto da esempio-config.json.\"; fi" < "$sorgente/esempio-config.json" ;;
  *) uso ;;
esac
