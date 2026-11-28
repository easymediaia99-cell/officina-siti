---
name: manutenzione
description: Giro di manutenzione dei siti pubblicati — backup, aggiornamenti di WordPress, plugin, traduzioni e tema padre con controllo dopo, prova del modulo, copertura e indicizzazione, certificati e spazio — con un rapporto per sito e uno riassuntivo. Usala una volta al mese con «manutenzione dei siti», o per un solo cliente.
---

# Manutenzione

Per ogni riga di `agenzia/siti.txt` con ambiente `sito` (o solo per il cliente indicato). Per tenere basso il consumo, con più di tre siti fai fare il giro di `stato` all'agente `gestore-hosting` e lavora qui solo sui siti con qualcosa da fare.

1. **Stato**: `bash strumenti/sito.sh <cliente> stato` ed `esterno`. Un sito pubblicato con la copertura accesa, l'indicizzazione spenta o un `noindex`: ❌, si sistema per primo e si dice alla persona.
2. **Aggiornamenti** con `online` (la guardia fa il backup e l'app chiede conferma), uno per comando:
   - `wp core update --minor`, `wp plugin update --all --minor`, `wp language core update`, `wp language plugin update --all`;
   - versioni principali di WordPress o dei plugin: una alla volta, leggendo prima le note di versione, con il controllo del punto 4 dopo ognuna.
3. **Tema padre**: se `tema-base/officina-base/` nel repository ha una versione più nuova di quella sul sito, caricalo (`comandi.md` § Tema padre) con `online carica`. Il tema figlio non cambia.
4. **Controllo dopo**: home su telefono, una pagina interna, invio del modulo, banner dei cookie. Se qualcosa si rompe: `bash strumenti/sito.sh <cliente> online ripristina <backup di oggi> --file`, annota, e non riprovare finché non si capisce la causa.
5. **Scadenze**: certificato e spazio (da `stato` ed `esterno`), dominio se lo sappiamo.
6. **Rapporto**: `clienti/<cliente>/manutenzione/AAAA-MM.md` (cosa è stato aggiornato, esiti, problemi) e una riga per sito in `agenzia/manutenzione-AAAA-MM.md`.
7. **Trattative**: in `agenzia/trattative.md` le bozze senza esito aperte da più di 30 giorni. Elencale alla persona e chiedi per ognuna se la trattativa è chiusa, persa o ancora aperta (`bozza-trattativa`). Le bozze non si aggiornano: se una trattativa si chiude, il sito si aggiorna quando si completa.

Chiusura: elenco dei siti a posto e di quelli con problemi, con il prossimo passo per ciascuno.
