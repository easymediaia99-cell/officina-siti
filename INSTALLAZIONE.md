# Installazione — Officina siti di Easy Media

Mezz'ora per computer, Mac o Windows: si fa una volta su ogni computer da cui si lavora con l'officina. Alla fine Claude ha la cartella dell'officina, sa collegarsi a GitHub e ai siti su SiteGround.

## 1. Prima di iniziare
- Un abbonamento Claude Pro a tuo nome, con l'email dell'agenzia.
- L'invito al repository `officina-siti` su GitHub di Easy Media (lo manda il referente dell'officina in Easy Media).
- Permesso di installare programmi sul computer.

## 2. Programmi
1. **App desktop di Claude**: da https://claude.ai/download. Accedi con il tuo account.
2. **Impostazioni → Privacy**: spegni «Aiuta a migliorare Claude».
3. **Git**
   - Windows: installa Git for Windows da https://git-scm.com/downloads, con le opzioni proposte. Serve anche a Claude per i comandi.
   - Mac: apri il Terminale, scrivi `git --version` e accetta l'installazione degli strumenti per sviluppatori.
4. **GitHub Desktop** (consigliato, se non vuoi usare comandi): da https://desktop.github.com. Accedi con il tuo account GitHub.

## 3. Scaricare il repository
Una delle due strade.

**Con GitHub Desktop**: File → Clone repository → `easymediaia99-cell/officina-siti` → cartella `Documenti/officina-siti` → Clone.

**Con Claude**: apri l'app di Claude, scheda **Code**, una cartella qualsiasi (per esempio Documenti), e incolla questo messaggio:

```
Installa sul mio computer l'officina siti di Easy Media.
1. Controlla che Git sia installato. Se manca, spiegami come installarlo e fermati.
2. Clona https://github.com/easymediaia99-cell/officina-siti nella cartella Documenti/officina-siti. Se serve l'accesso a GitHub, guidami passo passo.
3. Quando hai finito, dimmi di aprire quella cartella in una nuova sessione della scheda Code e di scrivere «configura questo computer».
```

## 4. Aprire l'officina
1. Nell'app di Claude, scheda **Code**, scegli la cartella `Documenti/officina-siti`.
2. Alla domanda se ti fidi della cartella, rispondi di sì: solo così Claude carica permessi, procedure e controllo di avvio.
3. Lascia la modalità normale dei permessi.
4. Scrivi: **configura questo computer**.

La procedura controlla Git e l'accesso a GitHub, crea la tua chiave SSH, ti dice dove importarla su SiteGround, prova i collegamenti e chiude con un riepilogo di cosa funziona e cosa manca. Se manca qualcosa, sistemalo e scrivi di nuovo «configura questo computer»: riparte da dove si era fermata.

## 5. Dopo
Leggi `MANUALE.md`. Per il primo lavoro: «lavoriamo sul sito di <cliente>».
