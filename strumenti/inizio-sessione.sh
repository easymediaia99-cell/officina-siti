#!/usr/bin/env bash
# Hook SessionStart (.claude/settings.json): scarica le novità da GitHub prima di iniziare.
# Non stampa niente se va tutto bene; se c'è un problema scrive un «AVVISO OFFICINA» che Claude
# riferisce alla persona prima di iniziare. Non blocca mai l'avvio della sessione.
cd "${CLAUDE_PROJECT_DIR:-$(dirname "$0")/..}" 2>/dev/null || exit 0
git rev-parse --is-inside-work-tree >/dev/null 2>&1 || exit 0
export GIT_TERMINAL_PROMPT=0

avvisi=""
aggiungi() { avvisi="${avvisi}- $1"$'\n'; }

sporchi=$(git status --porcelain 2>/dev/null | head -8 | cut -c4- | tr '\n' ' ')
[ -n "$sporchi" ] && aggiungi "Ci sono modifiche non salvate su GitHub, forse da una sessione chiusa senza «chiudiamo»: ${sporchi}"

if ! out=$(git pull --ff-only --quiet 2>&1); then
  out=$(printf '%s' "$out" | tr '\n' ' ' | cut -c1-300)
  aggiungi "Non sono riuscito a scaricare le novità da GitHub (connessione, accesso o modifiche in conflitto): ${out:-nessun dettaglio}. Si rischia di lavorare su una copia vecchia."
fi

avanti=$(git rev-list --count '@{u}..HEAD' 2>/dev/null || echo 0)
[ "${avanti:-0}" -gt 0 ] 2>/dev/null && aggiungi "Ci sono $avanti salvataggi fatti su questo computer e non ancora inviati a GitHub."

[ -z "$avvisi" ] && exit 0
printf 'AVVISO OFFICINA — dillo alla persona con parole semplici prima di iniziare il lavoro:\n%s' "$avvisi"
exit 0
