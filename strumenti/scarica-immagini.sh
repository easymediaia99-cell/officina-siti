#!/usr/bin/env bash
# Scarica immagini dal web nella cartella materiali/ di un cliente (procedure bozza-trattativa e crea-sito).
#
#   bash strumenti/scarica-immagini.sh <cliente> <prefisso> <url> [url…]
#
# <prefisso>: «sito» per le immagini del sito o dei profili dell'attività, «logo» per il logo,
# «repertorio» per le foto a licenza libera (Pexels, Unsplash).
# Tiene solo le immagini vere (JPG, PNG, WebP, GIF, AVIF, SVG) fino a 20 MB e stampa per ognuna
# «file ← indirizzo», da copiare in note.md come fonte. Solo download: non manda niente a nessuno.
set -uo pipefail
NOME_STRUMENTO="scarica-immagini.sh"
. "$(dirname "${BASH_SOURCE[0]}")/_comune.sh"

[ $# -ge 3 ] || { sed -n '3,9p' "${BASH_SOURCE[0]}" | sed 's/^# \{0,1\}//' >&2; exit 2; }
cliente="$1"; prefisso="$2"; shift 2
valida_slug "$cliente"
case "$prefisso" in sito|logo|repertorio) ;; *) errore "prefisso non valido: «$prefisso» (sito, logo o repertorio)." ;; esac
cartella="$QUI/clienti/$cliente"
[ -d "$cartella" ] || errore "manca la cartella clienti/$cliente."
mkdir -p "$cartella/materiali"
temporaneo="$cartella/materiali/.in-arrivo"
trap 'rm -f "$temporaneo"' EXIT

prossimo() { # primo numero libero per il prefisso
  local n=1
  while compgen -G "$cartella/materiali/$prefisso-$(printf '%02d' "$n").*" >/dev/null; do n=$((n + 1)); done
  printf '%02d' "$n"
}

tipo_di() { # estensione dai primi byte del file, vuoto se non è un'immagine
  local testa
  testa=$(head -c 16 "$1" | od -An -tx1 | tr -d ' \n')
  case "$testa" in
    ffd8ff*) echo jpg ;;
    89504e47*) echo png ;;
    47494638*) echo gif ;;
    52494646????????57454250*) echo webp ;;
    ????????6674797061766966*) echo avif ;;
    *) head -c 2048 "$1" | tr -d '\0' | grep -qi '<svg' && echo svg ;;
  esac
}

salvate=0
for indirizzo in "$@"; do
  [[ "$indirizzo" =~ ^https?:// ]] || { echo "Saltato (non è un indirizzo web): $indirizzo" >&2; continue; }
  if ! curl -fsSL --proto '=http,https' --max-time 40 --max-filesize 20971520 -A "Mozilla/5.0 (officina siti)" -o "$temporaneo" "$indirizzo"; then
    echo "Non scaricata: $indirizzo" >&2; continue
  fi
  estensione=$(tipo_di "$temporaneo")
  if [ -z "$estensione" ]; then
    echo "Saltata (non è un'immagine): $indirizzo" >&2; continue
  fi
  nome="$prefisso-$(prossimo).$estensione"
  mv "$temporaneo" "$cartella/materiali/$nome"
  echo "$nome ← $indirizzo"
  salvate=$((salvate + 1))
done
echo "Immagini salvate in clienti/$cliente/materiali/: $salvate."
[ "$salvate" -gt 0 ]
