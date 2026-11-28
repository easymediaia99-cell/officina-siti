#!/usr/bin/env bash
# Guardia dei siti dell'officina: l'unica strada con cui Claude lavora sui siti dei clienti.
#
#   bash strumenti/sito.sh elenco                                    i siti del registro
#   bash strumenti/sito.sh dns <dominio>                             record DNS attuali, da salvare prima di un cambio
#   bash strumenti/sito.sh <cliente> stato                           WordPress, copertura, indicizzazione, aggiornamenti, backup
#   bash strumenti/sito.sh <cliente> esterno                         cosa vede chi visita, senza cookie di anteprima
#   bash strumenti/sito.sh <cliente> backup                          database e wp-content (senza uploads)
#   bash strumenti/sito.sh <cliente> leggi  -- wp <comando>          solo comandi che non scrivono
#   bash strumenti/sito.sh <cliente> bozza  -- wp <comando>          solo con la copertura accesa (o sito nuovo)
#   bash strumenti/sito.sh <cliente> online -- wp <comando>          sito pubblicato: backup prima
#   bash strumenti/sito.sh <cliente> bozza|online carica <file o cartella> tmp|wp-content/themes/<nome>
#   bash strumenti/sito.sh <cliente> bozza|online attivita           carica clienti/<cliente>/attivita.json
#   bash strumenti/sito.sh <cliente> leggi scarica <percorso nella cartella del sito> <cartella locale>
#   bash strumenti/sito.sh <cliente> online ripristina <backup> [--file]
#
# Registro: agenzia/siti.txt. Chiave: ~/.ssh/officina_ed25519. Permessi in .claude/settings.json:
# leggi e bozza passano, online chiede conferma alla persona.
set -uo pipefail
NOME_STRUMENTO="sito.sh"
. "$(dirname "${BASH_SOURCE[0]}")/_comune.sh"

uso() { sed -n '3,15p' "${BASH_SOURCE[0]}" | sed 's/^# \{0,1\}//' >&2; exit 2; }

# --- Classificazione dei comandi wp -------------------------------------------------------------
LETTURA=" get list status version check-update verify-checksums is-installed is-active exists path info count pluck search tables size stato anteprima controlla describe type has-update "
SCRITTURA=" update create delete add set patch install activate deactivate toggle uninstall import export reset drop empty flush regenerate generate replace accendi spegni run eval eval-file shell query edit upgrade enable disable purge optimize schedule unschedule switch-language structure trash untrash spam unspam remove move rename restore start stop download clean "

posizionali() { # primi tre argomenti che non sono opzioni, dopo «wp»
  local a n=0
  POS=()
  for a in "${@:2}"; do
    case "$a" in -*) continue ;; esac
    POS+=("$a"); n=$((n + 1)); [ "$n" -ge 3 ] && break
  done
}

ha_opzione() { local o="$1" a; shift; for a in "$@"; do case "$a" in "$o"|"$o="*) return 0 ;; esac; done; return 1; }

controlla_wp() { # $1 modo, poi il comando
  local modo="$1"; shift
  [ "$#" -ge 1 ] && [ "$1" = "wp" ] || rifiuta "dopo «--» serve un comando che inizia con wp."
  posizionali "$@"
  local p0="${POS[0]:-}" p1="${POS[1]:-}" p
  # Vietati sempre: cancellano il sito o mettono il database in un file pubblico. Backup e ripristino hanno i loro comandi.
  case "$p0 $p1" in
    "db drop"|"db reset"|"db clean"|"db import"|"db export"|"site empty"|"site delete")
      rifiuta "«wp $p0 $p1» non si usa qui. Backup: «sito.sh <cliente> backup»; ripristino: «sito.sh <cliente> online ripristina <backup>»." ;;
  esac
  [ "$modo" != "leggi" ] && return 0
  ha_opzione --exec "$@" && rifiuta "--exec esegue codice: in lettura non è ammesso."
  ha_opzione --require "$@" && rifiuta "--require carica codice: in lettura non è ammesso."
  if [ -z "$p0" ]; then
    ha_opzione --info "$@" || ha_opzione --version "$@" || rifiuta "comando wp senza sottocomando."
    return 0
  fi
  if [ "$p0" = "search-replace" ]; then
    ha_opzione --dry-run "$@" || rifiuta "search-replace in lettura solo con --dry-run."
    return 0
  fi
  if [ "$p0" = "cli" ]; then
    case "$p1" in version|info) return 0 ;; *) rifiuta "in lettura di «wp cli» solo version e info." ;; esac
  fi
  local letto=0
  for p in "${POS[@]}"; do
    case "$SCRITTURA" in *" $p "*) rifiuta "«wp ${POS[*]}» scrive sul sito: in lettura non è ammesso. Usa bozza (sito coperto) oppure online (sito pubblicato)." ;; esac
    case "$LETTURA" in *" $p "*) letto=1 ;; esac
  done
  [ "$letto" -eq 1 ] || rifiuta "«wp ${POS[*]}» non risulta un comando di sola lettura. Usa bozza o online."
}

# --- Parti degli script remoti -------------------------------------------------------------------
# Bozza: si scrive solo se la copertura è accesa, oppure se il sito è nuovo (niente dati
# dell'attività e al massimo 3 contenuti pubblicati, quelli d'esempio di WordPress).
CONTROLLO_BOZZA='
s=$(wp officina copertura stato --porcelain 2>/dev/null) || s=""
case "$s" in
  accesa) ;;
  *)
    # Con il tema attivo l opzione ha un valore predefinito vuoto: contano solo dati veri.
    a=$(wp option get officina_attivita --format=json 2>/dev/null) || a=""
    case "$a" in
      ""|"[]"|"{}"|"null"|"\"\"") ;;
      *) echo "GUARDIA: il sito risulta pubblicato (copertura: ${s:-comando assente}). Con bozza non si scrive: serve online, con la conferma della persona." >&2; exit 91 ;;
    esac
    n=$(wp post list --post_type=page,post --post_status=publish --format=count 2>/dev/null) || n=99
    case "$n" in ""|*[!0-9]*) n=99 ;; esac
    if [ "$n" -gt 3 ]; then
      echo "GUARDIA: copertura spenta e $n contenuti pubblicati: lo tratto come un sito pubblicato. Serve online." >&2; exit 91
    fi
    echo "Nota: sito nuovo, copertura non ancora accesa. Accendila appena il tema è attivo." >&2 ;;
esac
'

FUNZIONE_BACKUP='
fai_backup() {
  mkdir -p "$B" && chmod 700 "$B" || return 1
  if [ "${1:-0}" != 1 ]; then
    r=$(find "$B" -maxdepth 1 -name "*.sql.gz" -mmin -30 2>/dev/null | sort | tail -1)
    if [ -n "$r" ]; then r=${r##*/}; echo "Backup recente, uso quello: ${r%.sql.gz}" >&2; return 0; fi
  fi
  t=$(date +%Y%m%d-%H%M%S)
  wp db export - --quiet | gzip > "$B/$t.sql.gz" || { rm -f "$B/$t.sql.gz"; return 1; }
  [ "$(gzip -dc "$B/$t.sql.gz" | head -c 4096 | wc -c)" -gt 200 ] || { rm -f "$B/$t.sql.gz"; return 1; }
  tar -czf "$B/$t-file.tar.gz" -C "$PUB" --exclude=wp-content/uploads --exclude=wp-content/cache --exclude=wp-content/upgrade wp-content \
    || { rm -f "$B/$t.sql.gz" "$B/$t-file.tar.gz"; return 1; }
  ls -1 "$B"/*.sql.gz 2>/dev/null | sort | head -n -10 | while read -r v; do rm -f "$v" "${v%.sql.gz}-file.tar.gz"; done
  echo "Backup fatto: $t" >&2
}
'

prima_di_scrivere() { # parte di script per il modo
  case "$1" in
    bozza) printf '%s\n' "$CONTROLLO_BOZZA" ;;
    online) printf '%s\nfai_backup || { echo "GUARDIA: backup non riuscito, non tocco il sito." >&2; exit 93; }\n' "$FUNZIONE_BACKUP" ;;
  esac
}

# --- Comandi ------------------------------------------------------------------------------------
cmd_elenco() {
  [ -f "$SITI" ] || errore "registro non trovato: $SITI"
  local c a h u p r n=0
  while IFS='|' read -r c a h u p r _; do
    c=$(pulisci "$c"); case "$c" in ''|'#'*) continue ;; esac
    printf '%-24s %-12s %s\n' "$c" "$(pulisci "$a")" "$(pulisci "$r")"; n=$((n + 1))
  done < "$SITI"
  [ "$n" -eq 0 ] && echo "Nessun sito in agenzia/siti.txt."
  return 0
}

cmd_dns() {
  local d="${1:-}"
  [[ "$d" =~ ^[a-z0-9.-]+\.[a-z]{2,}$ ]] || errore "dominio non valido: «$d»"
  echo "| Nome | Tipo | Valore |"
  echo "|---|---|---|"
  local voce nome tipo risposta riga t v
  for voce in "$d A" "$d AAAA" "$d MX" "$d TXT" "$d NS" "www.$d CNAME" "www.$d A" "_dmarc.$d TXT"; do
    nome=${voce% *}; tipo=${voce#* }
    risposta=$(curl -s --max-time 15 "https://dns.google/resolve?name=$nome&type=$tipo") || { echo "| $nome | $tipo | (nessuna risposta) |"; continue; }
    riga=0
    while IFS= read -r v; do
      t=$(printf '%s' "$v" | sed -E 's/^"type":([0-9]+).*/\1/')
      case "$t" in 1) t=A ;; 28) t=AAAA ;; 5) t=CNAME ;; 15) t=MX ;; 16) t=TXT ;; 2) t=NS ;; 6) continue ;; esac
      v=$(printf '%s' "$v" | sed -E 's/.*"data":"(.*)"$/\1/; s/\\"/"/g; s/\|/\\|/g')
      echo "| $nome | $t | $v |"; riga=1
    done < <(printf '%s' "$risposta" | grep -oE '"type":[0-9]+,"TTL":[0-9]+,"data":"([^"\\]|\\.)*"')
    [ "$riga" -eq 0 ] && echo "| $nome | $tipo | (nessun record) |"
  done
  return 0
}

certificato() { # scadenza del certificato, se c'è openssl
  command -v openssl >/dev/null 2>&1 || { echo "Certificato: openssl non disponibile su questo computer"; return 0; }
  local fine
  fine=$(echo | openssl s_client -connect "$1:443" -servername "$1" 2>/dev/null | openssl x509 -noout -enddate 2>/dev/null | sed 's/^notAfter=//')
  echo "Certificato: ${fine:-nessun certificato valido su $1}"
}

cmd_stato() {
  local script uscita
  script="$(intestazione_remota)
echo \"URL: \$(wp option get home 2>/dev/null)\"
echo \"WordPress: \$(wp core version 2>/dev/null) \$(v=\$(wp core check-update --field=version --quiet 2>/dev/null | head -1); [ -n \"\$v\" ] && echo \"(aggiornamento disponibile: \$v)\" || echo \"(aggiornato)\")\"
echo \"Tema attivo: \$(wp theme list --status=active --field=name 2>/dev/null) · officina-base \$(wp theme get officina-base --field=version 2>/dev/null || echo assente)\"
c=\$(wp officina copertura stato --porcelain 2>/dev/null) || c=\"comando assente\"
echo \"Copertura: \$c\"
[ \"\$(wp option get blog_public 2>/dev/null)\" = 1 ] && echo \"Indicizzazione: accesa\" || echo \"Indicizzazione: spenta\"
echo \"Plugin da aggiornare: \$(wp plugin list --update=available --format=count 2>/dev/null || echo ?) · temi: \$(wp theme list --update=available --format=count 2>/dev/null || echo ?)\"
echo \"Spazio: \$(du -sh \"\$SITO\" 2>/dev/null | cut -f1)\"
u=\$(ls -1 \"\$B\"/*.sql.gz 2>/dev/null | sort | tail -1); u=\${u##*/}; u=\${u%.sql.gz}
echo \"Ultimo backup dell'officina: \${u:-nessuno}\""
  uscita=$(esegui_remoto "$script" </dev/null) || { printf '%s\n' "$uscita"; errore "collegamento a «$CLIENTE» non riuscito. Controlla che la chiave sia importata nel sito e che host e utente in siti.txt siano giusti."; }
  printf 'Sito: %s (%s)\n%s\n' "$CLIENTE" "$AMBIENTE" "$uscita"
  local h; h=$(printf '%s\n' "$uscita" | sed -n 's|^URL: https://\([^/:]*\).*|\1|p')
  [ -n "$h" ] && certificato "$h"
  return 0
}

cmd_esterno() {
  local home h pagina intest codice
  home=$(esegui_remoto "$(intestazione_remota)
wp option get home" </dev/null) || errore "non riesco a leggere l'indirizzo del sito «$CLIENTE»."
  home=$(pulisci "$home"); home=${home%/}
  h=${home#*://}; h=${h%%/*}; h=${h%%:*}
  echo "Indirizzo: $home (visto da fuori, senza cookie)"
  codice=$(curl -s -o /dev/null -w '%{http_code}' --max-time 20 "$home/") || codice="nessuna risposta"
  echo "Risposta della home: $codice"
  case "$home" in https://*) certificato "$h" ;; *) echo "HTTPS: l'indirizzo del sito non è https" ;; esac
  local loc; loc=$(curl -sI --max-time 15 "http://$h/" | tr -d '\r' | sed -n 's/^[Ll]ocation: *//p' | head -1)
  echo "http → https: ${loc:-nessun reindirizzamento}"
  pagina=$(curl -s --max-time 20 "$home/")
  intest=$(curl -sI --max-time 20 "$home/" | tr -d '\r')
  if printf '%s' "$pagina" | grep -qE 'class="[^"]*officina-copertura[ "]'; then echo "Copertura: VISTA (chi visita vede «presto online»)"; else echo "Copertura: non vista"; fi
  local meta xr
  meta=$(printf '%s' "$pagina" | grep -ioE '<meta[^>]+name=.?robots[^>]*>' | grep -io 'noindex' | head -1)
  xr=$(printf '%s\n' "$intest" | grep -i '^x-robots-tag' | head -1)
  [ -n "$meta" ] && meta="sì" || meta="no"
  echo "noindex nella pagina: $meta · intestazione X-Robots-Tag: ${xr:-nessuna}"
  local rob; rob=$(curl -s --max-time 15 "$home/robots.txt" | tr -d '\r' | grep -iE '^disallow:[[:space:]]*/[[:space:]]*$' | head -1)
  [ -n "$rob" ] && rob="sì (Disallow: /)" || rob="no"
  echo "robots.txt blocca tutto: $rob"
  echo "Mappa del sito /sitemap_index.xml: $(curl -s -o /dev/null -w '%{http_code}' --max-time 15 "$home/sitemap_index.xml")"
  local gtm; gtm=$(printf '%s' "$pagina" | grep -oE 'GTM-[A-Z0-9]{4,10}' | head -1)
  echo "Tag Manager nella pagina: ${gtm:-nessuno}"
  if printf '%s' "$pagina" | grep -qE "consent['\"]?[[:space:]]*,[[:space:]]*['\"]default"; then echo "Consenso predefinito (Consent Mode): presente"; else echo "Consenso predefinito (Consent Mode): non trovato"; fi
  local cache; cache=$(printf '%s\n' "$intest" | grep -iE '^(x-proxy-cache|cache-control):' | tr '\n' ' ')
  echo "Cache: ${cache:-nessuna intestazione}"
  return 0
}

cmd_backup() {
  local script
  script="$(intestazione_remota)
$FUNZIONE_BACKUP
fai_backup 1 || { echo \"GUARDIA: backup non riuscito.\" >&2; exit 93; }
ls -1 \"\$B\"/*.sql.gz 2>/dev/null | sort | tail -3 | while read -r f; do n=\${f##*/}; echo \"\${n%.sql.gz}  \$(du -h \"\$f\" | cut -f1)\"; done"
  esegui_remoto "$script" </dev/null
}

cmd_wp() { # $1 modo, poi il comando wp
  local modo="$1"; shift
  controlla_wp "$modo" "$@"
  local script
  script="$(intestazione_remota)
$(prima_di_scrivere "$modo")
$(quota "$@")"
  esegui_remoto "$script" </dev/null
}

cmd_carica() { # $1 modo, $2 sorgente locale, $3 destinazione
  local modo="$1" sorgente="${2:-}" dest="${3:-}"
  [ "$modo" = "leggi" ] && rifiuta "carica scrive sul sito: serve bozza o online."
  [ -e "$sorgente" ] || errore "non trovo «$sorgente» su questo computer."
  local nome padre finale
  nome=$(basename "$sorgente"); padre=$(dirname "$sorgente")
  [[ "$nome" =~ ^[A-Za-z0-9._-]+$ ]] || errore "nome di file non adatto: «$nome» (niente spazi né accenti)"
  case "$dest" in
    tmp) finale='$T/'"$nome" ;;
    wp-content/themes/*)
      local slug="${dest#wp-content/themes/}"
      [[ "$slug" =~ ^[a-z0-9][a-z0-9_-]*$ ]] || errore "nome del tema non valido: «$slug»"
      [ -d "$sorgente" ] || errore "un tema si carica come cartella."
      finale='$PUB/wp-content/themes/'"$slug" ;;
    *) rifiuta "destinazione ammessa: tmp oppure wp-content/themes/<nome>." ;;
  esac
  local script
  script="$(intestazione_remota)
$(prima_di_scrivere "$modo")
mkdir -p \"\$T\" || exit 1
arrivo=\"\$T/arrivo-\$\$\"; rm -rf \"\$arrivo\"; mkdir -p \"\$arrivo\" || exit 1
tar -xf - -C \"\$arrivo\" || { rm -rf \"\$arrivo\"; echo \"GUARDIA: trasferimento non riuscito.\" >&2; exit 95; }
FINALE=\"$finale\"
case \"\$FINALE\" in
  \"\$PUB\"/wp-content/themes/*)
    mkdir -p \"\$T/temi-prima\"; rm -rf \"\$T/temi-prima/\${FINALE##*/}\"
    [ -d \"\$FINALE\" ] && mv \"\$FINALE\" \"\$T/temi-prima/\${FINALE##*/}\" ;;
  *) rm -rf \"\$FINALE\" ;;
esac
mv \"\$arrivo/$nome\" \"\$FINALE\" && rm -rf \"\$arrivo\" && echo \"Caricato: \${FINALE#\$SITO/}\""
  tar -cf - "${ESCLUSI[@]}" -C "$padre" "$nome" | esegui_remoto "$script"
}

cmd_attivita() {
  local modo="$1" file="$QUI/clienti/$CLIENTE/attivita.json" json
  [ "$modo" = "leggi" ] && rifiuta "attivita scrive sul sito: serve bozza o online."
  [ -f "$file" ] || errore "manca clienti/$CLIENTE/attivita.json (modello in .claude/skills/crea-sito/comandi.md)."
  json=$(tr -d '\r' < "$file")
  case "$(pulisci "$json")" in "{"*"}") ;; *) errore "attivita.json non sembra un oggetto JSON." ;; esac
  cmd_wp "$modo" wp option update officina_attivita "$json" --format=json
}

cmd_scarica() {
  local modo="$1" remoto="${2:-}" locale="${3:-}"
  [ "$modo" = "leggi" ] || rifiuta "scarica si usa con leggi."
  [[ "$remoto" =~ ^[A-Za-z0-9._/-]+$ ]] || errore "percorso non valido: «$remoto»"
  case "$remoto" in /*|*..*) errore "percorso relativo alla cartella del sito, senza «..»" ;; esac
  [ -n "$locale" ] || errore "manca la cartella locale di arrivo."
  case "$remoto" in public_html/wp-config.php|*/.env) rifiuta "questo file contiene password: non si scarica." ;; esac
  mkdir -p "$locale" || errore "non riesco a creare «$locale»."
  esegui_remoto "$(intestazione_remota)
cd \"\$SITO\" && tar -cf - $(printf '%q' "$remoto")" </dev/null | tar -xf - -C "$locale" && echo "Scaricato in $locale/$remoto"
}

cmd_ripristina() {
  local modo="$1" nome="${2:-}" file=0
  [ "$modo" = "online" ] || rifiuta "il ripristino si fa solo con online."
  [[ "$nome" =~ ^[0-9]{8}-[0-9]{6}$ ]] || errore "nome del backup non valido: «$nome» (es. 20261125-101500, da «stato» o «backup»)"
  [ "${3:-}" = "--file" ] && file=1
  local script
  script="$(intestazione_remota)
$FUNZIONE_BACKUP
N=$nome
[ -f \"\$B/\$N.sql.gz\" ] || { echo \"GUARDIA: backup \$N non trovato.\" >&2; exit 94; }
fai_backup 1 || { echo \"GUARDIA: non riesco a salvare lo stato attuale, non ripristino.\" >&2; exit 93; }
gzip -dc \"\$B/\$N.sql.gz\" | wp db import - --quiet || { echo \"GUARDIA: importazione del database non riuscita.\" >&2; exit 95; }
echo \"Database ripristinato da \$N\"
if [ $file = 1 ]; then
  [ -f \"\$B/\$N-file.tar.gz\" ] || { echo \"GUARDIA: file del backup \$N non trovati.\" >&2; exit 94; }
  R=\"\$T/ripristino-\$N\"; rm -rf \"\$R\"; mkdir -p \"\$R\"
  tar -xzf \"\$B/\$N-file.tar.gz\" -C \"\$R\" || exit 95
  P=\"\$T/prima-del-ripristino-\$(date +%Y%m%d-%H%M%S)\"; mkdir -p \"\$P\"
  for d in themes plugins; do
    if [ -d \"\$R/wp-content/\$d\" ]; then mv \"\$PUB/wp-content/\$d\" \"\$P/\$d\" && mv \"\$R/wp-content/\$d\" \"\$PUB/wp-content/\$d\"; fi
  done
  rm -rf \"\$R\"
  echo \"Temi e plugin ripristinati da \$N (quelli di prima in \${P#\$SITO/})\"
fi
wp cache flush >/dev/null 2>&1; wp sg purge >/dev/null 2>&1; true"
  esegui_remoto "$script" </dev/null
}

# --- Smistamento ---------------------------------------------------------------------------------
[ "$#" -ge 1 ] || uso
case "$1" in
  elenco) cmd_elenco; exit $? ;;
  dns) cmd_dns "${2:-}"; exit $? ;;
  -h|--help|aiuto) uso ;;
esac

valida_slug "$1"
trova_sito "$1" "sito provvisorio"
azione="${2:-}"
case "$azione" in
  stato) cmd_stato ;;
  esterno) cmd_esterno ;;
  backup) cmd_backup ;;
  leggi|bozza|online)
    modo="$azione"
    shift 2
    case "${1:-}" in
      --) shift; [ "$#" -ge 1 ] || uso; cmd_wp "$modo" "$@" ;;
      carica) cmd_carica "$modo" "${2:-}" "${3:-}" ;;
      attivita) cmd_attivita "$modo" ;;
      scarica) cmd_scarica "$modo" "${2:-}" "${3:-}" ;;
      ripristina) cmd_ripristina "$modo" "${2:-}" "${3:-}" ;;
      *) uso ;;
    esac ;;
  *) uso ;;
esac
