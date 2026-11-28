# Parti comuni di sito.sh e brief.sh: registro dei siti e collegamento SSH.
# Si carica con `. strumenti/_comune.sh`, non si lancia da solo.
# Usa solo bash, ssh, base64 e tar: funziona anche in Git Bash su Windows.

QUI="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
SITI="${OFFICINA_SITI:-$QUI/agenzia/siti.txt}"
CHIAVE="${OFFICINA_CHIAVE:-$HOME/.ssh/officina_ed25519}"
export COPYFILE_DISABLE=1   # su Mac tar non aggiunge i file ._

errore() { printf '%s: %s\n' "$NOME_STRUMENTO" "$*" >&2; exit 2; }
rifiuta() { printf 'GUARDIA: %s\n' "$*" >&2; exit 3; }

pulisci() { local v="${1//$'\r'/}"; v="${v#"${v%%[![:space:]]*}"}"; printf '%s' "${v%"${v##*[![:space:]]}"}"; }

valida_slug() { [[ "$1" =~ ^[a-z0-9_][a-z0-9-]*$ ]] || errore "nome non valido: «$1» (minuscole, numeri e trattini)"; }

# trova_sito <cliente> <ambienti ammessi separati da spazio>
# Imposta CLIENTE AMBIENTE HOST UTENTE PORTA PERCORSO leggendo agenzia/siti.txt.
trova_sito() {
  [ -f "$SITI" ] || errore "registro non trovato: $SITI"
  local cercato="$1" ammessi=" $2 " c a h u p r trovati=0
  while IFS='|' read -r c a h u p r _; do
    c=$(pulisci "$c")
    case "$c" in ''|'#'*) continue ;; esac
    [ "$c" = "$cercato" ] || continue
    a=$(pulisci "$a")
    case "$ammessi" in *" $a "*) ;; *) continue ;; esac
    trovati=$((trovati + 1))
    [ "$trovati" -gt 1 ] && continue
    CLIENTE="$c"; AMBIENTE="$a"; HOST=$(pulisci "$h"); UTENTE=$(pulisci "$u"); PORTA=$(pulisci "$p"); PERCORSO=$(pulisci "$r")
  done < "$SITI"
  [ "$trovati" -eq 0 ] && errore "«$cercato» non è in agenzia/siti.txt (ambiente: $2). Prima l'agente gestore-hosting deve registrare il sito."
  [ "$trovati" -gt 1 ] && errore "«$cercato» compare $trovati volte in agenzia/siti.txt: deve esserci una riga sola."
  [[ "$HOST" =~ ^[A-Za-z0-9.-]+$ ]] || errore "host non valido per «$cercato» in siti.txt"
  [[ "$UTENTE" =~ ^[A-Za-z0-9._-]+$ ]] || errore "utente non valido per «$cercato» in siti.txt"
  [[ "$PORTA" =~ ^[0-9]+$ ]] || errore "porta non valida per «$cercato» in siti.txt"
  [[ "$PERCORSO" =~ ^(~/|/)[A-Za-z0-9._/-]+/public_html$ ]] || errore "percorso non valido per «$cercato» in siti.txt: deve finire con /public_html"
  case "$PERCORSO" in *..*) errore "percorso non valido per «$cercato»: niente «..»" ;; esac
  return 0
}

# Percorso del registro come espressione per la shell remota (la tilde resta da espandere).
percorso_remoto() {
  case "$PERCORSO" in
    "~/"*) printf '~/%q' "${PERCORSO#\~/}" ;;
    *) printf '%q' "$PERCORSO" ;;
  esac
}

# Intestazione di ogni script remoto: variabili dei percorsi e cartella del sito.
#   PUB  = public_html   SITO = cartella del sito   B = backup dell'officina   T = file di passaggio
intestazione_remota() {
  printf 'set -o pipefail\nPUB=%s\nSITO="${PUB%%/public_html}"\nB="$SITO/officina-backup"\nT="$SITO/officina-tmp"\n' "$(percorso_remoto)"
  printf 'cd "$PUB" 2>/dev/null || { echo "GUARDIA: cartella del sito non trovata sul server ($PUB)" >&2; exit 90; }\n'
}

# Argomenti quotati per la shell remota.
quota() { local out="" a; for a in "$@"; do out+=" $(printf '%q' "$a")"; done; printf '%s' "${out# }"; }

# esegui_remoto <script>: lo esegue sul sito con bash; lo standard input passa al comando remoto.
esegui_remoto() {
  [ -f "$CHIAVE" ] || errore "chiave SSH non trovata ($CHIAVE): prima «configura questo computer»."
  local b64
  b64=$(printf '%s' "$1" | base64 | tr -d '\n')
  ssh -p "$PORTA" -i "$CHIAVE" -o IdentitiesOnly=yes -o BatchMode=yes -o ConnectTimeout=20 \
      -o StrictHostKeyChecking=accept-new -o LogLevel=ERROR \
      "$UTENTE@$HOST" "bash -c \"\$(echo $b64 | base64 -d)\""
}

# Esclusioni per i file caricati sul server.
ESCLUSI=(--exclude=.git --exclude=.ddev --exclude=node_modules --exclude=.DS_Store --exclude=Thumbs.db)
