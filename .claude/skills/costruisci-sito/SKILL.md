---
name: costruisci-sito
description: Cambia un sito già creato — struttura, grafica del tema figlio, pagine, testi, foto, modulo — sul sito coperto o su quello pubblicato, con backup prima e controllo dopo. Per il primo sito da zero si usa crea-sito. Usala con «modifiche di <cliente>…», «cambia…», «aggiungi la pagina…», «sostituisci le foto…», «applica il nuovo stile».
---

# Costruisci sito (modifiche)

## Prima di iniziare
1. Leggi `clienti/<cliente>/CLAUDE.md`, `note.md` (stile, decisioni, cose da non fare) e l'ultimo handoff.
2. `bash strumenti/sito.sh <cliente> stato`: dice se il sito è **coperto** (si lavora con `bozza`) o **pubblicato** (si lavora con `online`).
3. Comandi pronti: `.claude/skills/crea-sito/comandi.md`, solo la sezione che serve.
4. Se la persona incolla le richieste del cliente, falle in un giro solo. Prima di' in due righe cosa farai e cosa no (fuori dal sito tipo, informazioni che mancano). Foto e documenti nuovi li trovi in `clienti/<cliente>/materiali/`.

## Sul sito coperto
Si cambia con `bozza`, senza backup. Si guarda con il link di anteprima (`wp officina anteprima`). A fine giro, il messaggio per il cliente, che manda la persona: cosa è cambiato e lo stesso link di anteprima.

Se in `CLAUDE.md` la fase è «trattativa», è una bozza da mostrare prima della vendita: valgono anche le regole di `bozza-trattativa` (dati solo pubblici o detti dalla persona, `email` vuota in `attivita.json`, foto di repertorio in «Da sistemare prima di pubblicare»).

## Sul sito pubblicato
1. Scrivi alla persona, in due righe, cosa cambi e dove.
2. Ogni comando di scrittura passa da `bash strumenti/sito.sh <cliente> online …`: la guardia fa il backup e l'app chiede conferma. Raggruppa le modifiche per non chiedere dieci volte.
3. Dopo: `bash strumenti/sito.sh <cliente> esterno`, la pagina toccata nel browser a 375 px e a 1440 px, l'invio del modulo se l'hai toccato.
4. Se qualcosa si rompe e non si sistema in pochi minuti: «ripristina l'ultimo backup» (agente `gestore-hosting`), poi si capisce con calma.

## Cosa si cambia e dove
- **Grafica**: `clienti/<cliente>/tema/` (`theme.json`, `style.css`, parti e modelli del figlio), poi `carica` sul sito. Il tema padre `officina-base` non si cambia per un cliente: se serve una correzione al padre, scrivila in `agenzia/segnalazioni.md`.
- **Pagine e testi**: `clienti/<cliente>/pagine/<slug>.html`, poi `wp post update`. Struttura di `agenzia/listino.md` e aggiunte nel `CLAUDE.md` del cliente; una pagina in più solo con l'ok scritto in `note.md`.
- **Foto**: come in `comandi.md` § Foto, con testo alternativo.
- **Dati dell'attività** (telefono, orari, indirizzo, ID Tag Manager): `clienti/<cliente>/attivita.json`, poi `bash strumenti/sito.sh <cliente> <bozza|online> attivita`.
- **Stile nuovo** scelto con `design-su-misura`: aggiorna il tema figlio e la riga in `agenzia/registro-stili.md`.

## Regole
- Testi scritti per questo cliente, senza dati inventati né frasi fatte (`.claude/skills/copywriting/SKILL.md`).
- Prima di cancellare o sovrascrivere contenuti spiega cosa succede e chiedi. `wp search-replace` sempre prima con `--dry-run`.
- Niente plugin fuori dallo Stack senza ok scritto in `note.md`.
- Annota in `note.md` le scelte approvate dal cliente.
- Dopo un cambio grande di grafica: `controllo-qualita`.
