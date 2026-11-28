---
name: fine-sessione
description: Chiude la sessione di lavoro su un cliente — aggiorna memoria, stato e cantiere, scrive l'handoff per ripartire e salva tutto su GitHub. Usala con «chiudiamo», «fine sessione», «per oggi basta», «salva tutto», quando il limite di Claude è vicino e sempre prima di cambiare cliente.
---

# Fine sessione

1. **Memoria**: controlla che in `clienti/<cliente>/note.md` ci siano tutte le decisioni prese in questa sessione. Aggiungi quelle mancanti con la data.
2. **Cantiere**: se c'è `clienti/<cliente>/cantiere.md`, spunta le fasi finite e scrivi dove si è fermata quella in corso.
3. **Handoff**: scrivi `clienti/<cliente>/handoff/AAAA-MM-GG.md` (se esiste già, aggiungi `-2`):
   - cosa è stato fatto;
   - a che punto è il sito (coperto o pubblicato, cosa funziona);
   - prossimo passo, concreto, e la frase per ripartire («continua il sito di …»);
   - cosa aspettiamo dal cliente e da chi;
   - problemi aperti e file toccati.
   Scritto per chi lo legge domani senza sapere niente di oggi. Corto.
4. **Stato**: aggiorna «Stato» in `clienti/<cliente>/CLAUDE.md` con una riga datata.
5. **Salvataggio**:
   1. `git status --short | head -30`. Le foto (`materiali/`, `brief-ricevuto/materiali/`) e i backup non devono comparire: li esclude `.gitignore`. Se compare un file sopra i 5 MB, una password, un token o una chiave privata, fermati e dillo.
   2. `git add -A` e `git commit -m "<cliente>: <sintesi in poche parole>"`.
   3. `git pull --rebase --quiet`, poi `git push`. Se il `pull` trova un conflitto: `git rebase --abort` e dillo alla persona. Se il push non riesce: dillo chiaramente, il lavoro è solo su questo computer.
6. **Risposta** in tre righe: fatto, prossimo passo, cosa serve dal cliente.
