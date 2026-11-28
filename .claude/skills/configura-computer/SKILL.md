---
name: configura-computer
description: Prepara un computer per l'officina — controlla Git, identità e accesso a GitHub, crea la chiave SSH della persona e dice dove importarla su SiteGround, prova i collegamenti al modulo brief e ai siti, ricorda le impostazioni di Claude, e chiude con un riepilogo di cosa funziona e cosa manca. Usala con «configura questo computer», la prima volta su un computer o quando una persona nuova inizia. Si può rilanciare e rifà solo quello che manca.
---

# Configura questo computer

Parla semplice: chi la usa può non aver mai aperto un terminale. Un passo alla volta; se un passo richiede la persona, dille esattamente cosa fare e aspetta. Comandi con output breve.

## 1. Sistema
`uname -s`: `MINGW…` o `MSYS…` è Windows (Git Bash), `Darwin` è Mac, `Linux` è Linux. Ricordalo per i passi dopo.

## 2. Git e identità
1. `git --version`. Se manca: spiega come installarlo (`INSTALLAZIONE.md` § 2) e fermati.
2. `git config --global user.name` e `git config --global user.email`. Se mancano, chiedi nome e cognome ed email dell'agenzia e impostali con `git config --global`.

## 3. GitHub
1. `git remote -v` deve puntare a `easymediaia99-cell/officina-siti`.
2. `GIT_TERMINAL_PROMPT=0 git fetch --quiet` e `git status -sb | head -1`.
3. Se `fetch` non riesce per l'accesso: con GitHub Desktop basta essere collegati con l'account che ha l'invito al repository; altrimenti al primo `git pull` Git apre il browser per l'accesso. Guida la persona e riprova.
4. `git pull --ff-only` per avere l'ultima versione.

## 4. Chiave SSH
1. Se esiste `~/.ssh/officina_ed25519.pub`, usa quella e salta al punto 3.
2. Altrimenti, dopo aver detto cosa fai: `mkdir -p ~/.ssh` e `ssh-keygen -t ed25519 -N "" -f ~/.ssh/officina_ed25519 -C "officina-<nome>-<computer>"` (nome della persona e nome del computer, minuscole, senza spazi). Senza frase segreta: la protegge l'accesso al computer, con il disco cifrato (`COME-FUNZIONA.md`, «Sicurezza»).
3. Copia la chiave pubblica in `agenzia/chiavi-ssh/<nome>-<computer>.pub` (solo il file `.pub`, mai l'altro).
4. Di' alla persona dove importarla, sito per sito, per ogni riga di `agenzia/siti.txt` su cui lavorerà: Site Tools del sito → Devs → SSH Keys Manager → Import, nome `<nome>-<computer>`, incolla il contenuto del file `.pub`. Mostrale il contenuto con `cat`.
5. La chiave privata `~/.ssh/officina_ed25519` non si copia, non si manda, non si mette nel repository.

## 5. Prova dei collegamenti
- Se `agenzia/siti.txt` non ha ancora righe: dillo e salta (si prova quando c'è il primo sito).
- Modulo brief, se c'è la riga `_brief`: `bash strumenti/brief.sh elenco`.
- Un sito cliente, il primo della lista: `bash strumenti/sito.sh <cliente> stato`.
- Se un collegamento non va: chiave non importata in quel sito (la causa più frequente), host o utente sbagliati in `siti.txt`, rete. Di' quale controllare.

## 6. Impostazioni di Claude (le fa la persona)
- Impostazioni → Privacy: «Aiuta a migliorare Claude» spento.
- Modalità dei permessi normale, non quella che salta le conferme.
- Connettori spenti se non servono.
Chiedi conferma, non puoi verificarle tu.

## 7. Riepilogo
Tabella con ✅ / ❌ per: Git, identità, GitHub, ultima versione scaricata, chiave SSH, chiave importata nei siti provati, modulo brief, sito di prova, impostazioni di Claude. Sotto, cosa manca e chi lo fa. Se hai aggiunto la chiave pubblica in `agenzia/chiavi-ssh/`, salvala su GitHub con `fine-sessione`.

## Non fare
- Non leggere, stampare o spostare chiavi private, password o token.
- Non cambiare impostazioni del computer oltre a quelle scritte qui.
- Non sovrascrivere una chiave esistente.
