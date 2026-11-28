---
name: nuovo-cliente
description: Apre un cliente nuovo nell'officina siti — crea la cartella da clienti/_modello, segna dominio e situazione online, poi manda il modulo brief (procedura brief-cliente). Le domande in chat restano per chi non usa il modulo. Usala con «nuovo cliente», «iniziamo il sito di…», «ho venduto un sito a…».
---

# Nuovo cliente

## Passi
1. Chiedi il nome dell'attività e se sono state concordate aggiunte al sito tipo di `agenzia/listino.md`. Nome della cartella: minuscole, trattini, senza forma societaria (`pizzeria-rossi`).
2. Se `clienti/<nome>/` esiste già, non sovrascrivere: leggi `CLAUDE.md`, `note.md` e l'ultimo handoff e riparti da lì. Se la fase è «trattativa», il cliente ha già una bozza: si va a «Trattativa chiusa» di `bozza-trattativa`.
3. Altrimenti copia `clienti/_modello/` in `clienti/<nome>/` e compila l'intestazione di `CLAUDE.md`.
4. **Dominio e sito attuale**, in tre domande: il dominio c'è già ed è intestato al cliente? dove è registrato e chi ha l'accesso? il cliente ha un sito online da tenere acceso fino alla pubblicazione del nuovo? Scrivi le risposte in `CLAUDE.md` («Dominio»). Con un sito da tenere acceso vale l'eccezione del dominio temporaneo (`agenzia/hosting.md`).
5. **Brief**: procedura `brief-cliente`, «crea il link». Se la persona preferisce fare le domande in chat (cliente al telefono, niente modulo): segui l'ordine di `brief.md`, a gruppi di 3-4 domande, e scrivi le risposte con le parole del cliente.
6. **Prima di chiedere, cerca**: se il cliente ha un sito o una scheda Google, leggili e annota in `note.md` cosa si trova già (servizi, orari, indirizzo), con la fonte. Serve a controllare il brief, non a sostituirlo.
7. Aggiorna lo stato in `clienti/<nome>/CLAUDE.md`.

## Chiusura
Tre righe: cartella aperta, link del brief pronto da mandare (con il messaggio), prossimo passo per la persona: quando arriva l'email «Brief ricevuto», «crea il sito di <cliente>». Il sito su SiteGround si può creare già ora, mentre il cliente compila (agente `gestore-hosting`); se no lo chiede `crea-sito`.

Se il sito non è ancora venduto e si vuole far vedere una bozza al potenziale cliente, la procedura è `bozza-trattativa`, che usa da qui solo i passi 1-3.

## Non fare
- Non inventare informazioni: quello che manca resta `[DA CHIEDERE]`.
- Non iniziare la grafica senza foto vere, salvo accordo scritto in `note.md`.
- Non chiedere al cliente cose che si trovano sul suo sito o sulla scheda Google.
