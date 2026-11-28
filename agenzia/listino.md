# Listino — il sito tipo di Easy Media

Deciso alla call di avvio del 25/11/2026. **Un solo tipo di sito**, nella fascia di prezzo dell'agenzia (300-500 €): il prezzo lo decide l'agenzia caso per caso, la struttura resta questa. Le procedure `crea-sito` e `costruisci-sito` creano le pagine da qui.

## Struttura
Un sito vetrina con le sezioni principali, uguali per tutti i clienti come struttura e diverse come grafica:
- **Home**: chi è e cosa fa, i servizi principali, perché sceglierlo, contatti e mappa
- **Chi siamo**: storia, persone, luogo
- **Servizi**: una pagina con tutti i servizi; una pagina per servizio solo se sono pochi e ognuno merita spazio
- **Contatti**: modulo, telefono, WhatsApp, indirizzo, orari, mappa
- **Privacy e cookie policy**, dal modello

## Aggiunte possibili
Si fanno solo se sono scritte nel `CLAUDE.md` del cliente.

Nessuna fissa. Una sezione o una pagina in più (galleria, menu o listino, domande frequenti, recensioni, una pagina per servizio) si fa quando l'agenzia l'ha venduta e l'ha scritta nel `CLAUDE.md` del cliente.

## Giri di modifiche inclusi
Non si contano: ogni revisione è una richiesta a Claude. Quante revisioni dare al cliente lo decide l'agenzia nel preventivo.

## Sempre inclusi
- Modulo di contatto con copia delle richieste nel sito
- Privacy e cookie policy dal modello; banner dei cookie con Consent Mode v2 quando il sito ha Tag Manager (senza, il sito usa solo cookie tecnici e non serve)
- Dati dell'attività per Google, mappa del sito, Yoast con le impostazioni di base (titoli e descrizioni li cura l'agenzia)
- Tracciamento standard, se il cliente ha gli account
- Copertura «presto online» e link di anteprima fino alla pubblicazione

## Non inclusi
- Negozio online, prenotazioni o pagamenti
- Aree riservate e iscrizioni
- Blog con articoli scritti dall'agente
- Sito in più lingue
- Trasferimento di un sito esistente con i suoi contenuti (dal vecchio sito si riprendono testi e dati, non si copia il sito)

## Privacy dei siti
Dati dell'agenzia che finiscono nella privacy policy di ogni sito (`legale` in `attivita.json`, `crea-sito/comandi.md`):
- Chi gestisce il sito: Easy Media
- Hosting: SiteGround
- Per quanto si tengono le richieste arrivate dal modulo: 12 mesi
