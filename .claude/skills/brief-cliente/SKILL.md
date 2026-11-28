---
name: brief-cliente
description: Gestisce il modulo brief online di un cliente — crea il link personale e il messaggio da mandargli, controlla chi ha inviato, scarica brief e materiali nella cartella del cliente (lo fa da sola anche crea-sito), scrive brief.md e l'elenco di cosa manca, chiude il link a sito pubblicato. Usala con «manda il brief a…», «link del brief per…», «è arrivato il brief di…?», «scarica il brief di…».
---

# Brief del cliente

Il modulo sta su `brief.easymedia-communication.it` (`agenzia/hosting.md`, «Modulo brief»; istruzioni tecniche in `brief/LEGGIMI.md`). Sul server ci si arriva solo con `bash strumenti/brief.sh`.

## Creare il link
1. Serve la cartella del cliente in `clienti/<cliente>/` (se non c'è, prima `nuovo-cliente`).
2. `bash strumenti/brief.sh nuovo <cliente> "<Nome attività>"`. Stampa il link; se il cliente ne aveva già uno attivo, ristampa quello.
3. Scrivi il link in `clienti/<cliente>/note.md`, sezione «Accessi».
4. Prepara il messaggio, che manda la persona da WhatsApp o per email: due righe cordiali, il link, «ci vogliono circa quindici minuti, puoi fermarti e riprendere dallo stesso link», cosa tenere a portata di mano (logo, qualche foto, orari, dati di fatturazione).

## Controllare chi ha inviato
Quando il cliente invia, alla persona arriva già un'email «Brief ricevuto: …». Questo controllo serve se l'email non è arrivata o per sapere a chi mandare un promemoria: `bash strumenti/brief.sh elenco`, per ogni cliente stato (aperto, inviato, chiuso), numero di file, date.

## Scaricare il brief
Lo fa da sola `crea-sito` prima di costruire: la persona non deve chiederlo. A mano serve solo a chi vuole leggere il brief prima.
1. `bash strumenti/brief.sh scarica <cliente>`: copia i dati del server in `clienti/<cliente>/brief-ricevuto/` (una copia precedente viene rinominata con la data).
2. Leggi l'ultimo `inviato-*.json`. Se non ce n'è nessuno, il cliente non ha ancora inviato: usa `bozza.json` solo se la persona lo chiede, e dillo.
3. Materiali: copia i file da `brief-ricevuto/materiali/` in `clienti/<cliente>/materiali/` con nomi leggibili presi da `materiali.file` del brief (`logo.png`, `foto-locale-01.jpg`, `foto-lavori-02.jpg`, `documento-listino.pdf`). Le foto HEIC si convertono in JPG prima di usarle. Le due cartelle di foto non vanno su GitHub (`.gitignore`): su un altro computer si riscaricano con lo stesso comando.
4. Scrivi `clienti/<cliente>/brief.md` seguendo `clienti/_modello/brief.md`, con le parole del cliente. Orari in tabella; i campi vuoti restano `[DA CHIEDERE]`.
5. In fondo a `brief.md`, «Cosa manca»: solo quello che serve davvero per costruire il sito (foto sufficienti, logo o scelta di non averlo, testi se ha detto che li manda lui, dati legali, dominio). Accanto, un messaggio pronto per chiederlo al cliente: può rispondere al messaggio o completare il modulo dallo stesso link e inviarlo di nuovo.
6. Segnala alla persona cosa chiede una decisione: settore sanitario (dati delicati, privacy più attenta), servizi esterni da mettere nella cookie policy, lingue straniere, ID di Tag Manager o GA4 se il cliente li ha già.
7. Aggiorna lo stato in `clienti/<cliente>/CLAUDE.md`. Se ti ha chiamato `crea-sito`, torna lì; altrimenti il prossimo passo è «crea il sito di <cliente>».

## Chiudere
A sito pubblicato (procedura `pubblica`):
1. `bash strumenti/brief.sh chiudi <cliente>`: il link smette di funzionare.
2. Con conferma della persona, `bash strumenti/brief.sh cancella <cliente>`: cancella i dati del cliente dal server. Le risposte restano in `brief-ricevuto/` nel repository; le foto usate stanno nel sito e nei suoi backup.

## Non fare
- Non inventare quello che il cliente non ha scritto. Se una risposta è ambigua, chiedi.
- Non mandare tu messaggi al cliente: prepari il testo, lo manda la persona.
- Non cancellare dati sul server prima che il sito sia pubblicato e senza conferma.
