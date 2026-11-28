# Manuale operativo — Officina siti di Easy Media

Per chi lavora con l'officina, oggi e domani. Se sei appena arrivato, leggilo tutto una volta; poi ti servono i capitoli 3, 4 e 5.

## 1. Cos'è
Un ambiente di lavoro con l'AI. Claude Code legge le regole dell'agenzia (`CLAUDE.md`), il contesto di ogni cliente (`clienti/<cliente>/`) e le procedure, e fa il lavoro tecnico: grafica, pagine, plugin, controlli, pubblicazione, aggiornamenti. Tu dai le indicazioni, scegli e approvi.

Il sistema sta in tre posti:
- **il tuo computer**: app desktop di Claude, scheda Code, aperta sulla cartella `officina-siti`;
- **GitHub di Easy Media**: il repository privato `officina-siti` con regole, procedure, tema e una cartella per ogni cliente con la sua memoria. Se un computer si rompe o una persona va via, si riparte da lì;
- **SiteGround di Easy Media**: un sito per ogni cliente, più il modulo brief su `brief.easymedia-communication.it`. Claude ci entra via SSH.

Il cliente finale vede solo due cose: il link del brief e il link di anteprima del suo sito.

## 2. Primo avvio su un computer
Segui `INSTALLAZIONE.md`: app di Claude, Git, download del repository, poi nella scheda Code scrivi «configura questo computer». La procedura controlla Git e GitHub, crea la tua chiave SSH, ti dice dove importarla su SiteGround e prova i collegamenti.

## 3. Come si lavora ogni giorno
- Apri una sessione per un cliente e un lavoro: «lavoriamo sul sito di Pizzeria Rossi, oggi i testi della home».
- All'apertura Claude scarica da solo le novità da GitHub. Se qualcosa non va te lo dice prima di iniziare.
- Claude legge la cartella del cliente e l'ultimo handoff, e riparte da lì.
- Le procedure si chiamano a parole: la tabella è in `CLAUDE.md`, capitolo «Procedure».
- Quando hai finito: «chiudiamo». Claude scrive l'handoff e salva tutto su GitHub.
- Quando Claude chiede il permesso per un comando, leggi cosa fa. Sul sito pubblicato ogni modifica passa da una richiesta di conferma: è voluto.
- Usa la modalità normale dei permessi. Non scegliere quella che salta tutte le conferme.

## 4. Il ciclo di un sito
| # | Passo | Chi | Cosa succede |
|---|---|---|---|
| 1 | Ordine e dominio | tu | sito venduto; il dominio è comprato a nome del cliente, o è già suo, e punta a SiteGround |
| 2 | Nuovo cliente | tu e Claude | «nuovo cliente Pizzeria Rossi»: si apre la cartella del cliente |
| 3 | Brief | Claude, tu, il cliente | Claude crea il link e prepara il messaggio, tu lo mandi. Il cliente compila in circa un quarto d'ora; quando invia arriva un'email «Brief ricevuto: Pizzeria Rossi» |
| 4 | Sito su SiteGround | tu, 5 minuti guidati | crei il sito sul dominio del cliente e importi le chiavi SSH; l'agente `gestore-hosting` ti dà i passaggi esatti. Puoi farlo mentre il cliente compila; se non l'hai fatto, te lo chiede il passo 5 |
| 5 | Costruzione | Claude, circa un'ora | arrivata l'email, «crea il sito di Pizzeria Rossi»: Claude scarica il brief e si ferma solo se manca qualcosa di indispensabile, con il messaggio pronto per il cliente. Poi copertura «presto online», tema, pagine, testi, foto, modulo, cookie, Tag Manager e controllo qualità; alla fine ti dà il messaggio con il link di anteprima. Va a fasi: se arrivi al limite di Claude, «chiudiamo» e poi «continua il sito di…» |
| 6 | Anteprima e modifiche | il cliente e tu | il cliente guarda dal link di anteprima. Se va bene, passo 7. Se chiede modifiche: sessione nuova, «modifiche di Pizzeria Rossi:» e le sue richieste, poi «chiudiamo» |
| 7 | Pubblicazione | tu dai l'ok, Claude esegue | «pubblichiamo»: se serve, Claude rifà da solo il controllo qualità (12 punti; un punto rosso blocca), poi toglie la copertura, accende l'indicizzazione e ricontrolla dal sito vero. Tu mandi la mappa del sito a Search Console e verifichi il tracciamento nell'anteprima di Tag Manager. Il link del brief si chiude |
| 8 | Dopo | Claude, su richiesta | modifiche direttamente sul sito, con backup prima e controllo dopo. Una volta al mese «manutenzione dei siti» |

Il brief scaricato si legge in `clienti/<cliente>/brief.md`. Se vuoi leggerlo prima di costruire: «scarica il brief di Pizzeria Rossi».

**Se il cliente ha già un sito online da tenere acceso fino all'ultimo:**
1. Il sito nuovo nasce sull'indirizzo provvisorio che dà SiteGround, coperto come sempre.
2. Si costruisce e si approva lì.
3. Alla pubblicazione: tu imposti nel pannello il dominio del cliente come dominio principale; Claude aggiorna gli indirizzi nel database; tu cambi dal registrar il record A (e www) verso SiteGround, senza toccare la posta; Claude controlla il certificato e il sito vero.

**Bozza per la trattativa, prima della vendita.** Serve a chiunque del team per far vedere al potenziale cliente un sito pensato per lui.
1. **La richiesta**: chi segue la trattativa compila il modulo interno «Richiesta di bozza», anche dal telefono. Bastano nome, settore, città e chi la chiede; se ci sono, il sito attuale, i profili, cosa ha detto il cliente e qualche foto. Arriva l'email «Richiesta di bozza: …». Senza modulo va bene lo stesso: scrivi le stesse cose a Claude.
   - Il link del modulo è uno per tutto il team: tienilo tra i preferiti del telefono. Se lo perdi, «dammi il link per le richieste di bozza» e Claude lo ristampa.
2. In Claude: «bozza per Pizzeria Rossi». Claude scarica la richiesta e cerca il resto online. Se l'attività ha già un sito, prende da lì servizi, contatti, orari, testi, logo e foto. Non inventa niente, e usa foto di repertorio solo se mancano quelle vere.
3. Tu crei il sito su `pizzeria-rossi.easy-media.it` con i passaggi che ti dà Claude (5 minuti). Alla fine scrivi «ho creato il sito» e incolli il riquadro **Credenziali SSH** del sito, così com'è: Claude ci trova dove collegarsi.
   - Se il sito l'hai già creato prima, dillo subito: «bozza per Pizzeria Rossi, il sito è già creato», con il riquadro. Claude salta i passaggi del pannello.
4. Claude ti dà il messaggio con il link di anteprima: lo manda chi segue la trattativa. La bozza resta coperta, la vede solo chi ha il link.
5. **Se il cliente compra**, «trattativa chiusa con Pizzeria Rossi». Due strade, anche una dopo l'altra:
   - **come la bozza**: chiedi le modifiche a parole («modifiche di Pizzeria Rossi: …»), e Claude prepara il messaggio per farsi mandare quello che manca (dati legali, foto vere, conferma di contatti e orari);
   - **più su misura**: Claude manda il brief, e con «continua il sito di Pizzeria Rossi» rifà stile, testi e foto dalle risposte del cliente.

   Poi si pubblica sul dominio del cliente con i passaggi dell'eccezione qui sopra: il sito non si rifà da capo.
6. **Se la trattativa non va**, «trattativa persa con Pizzeria Rossi»: tu cancelli il sito dal pannello, Claude sistema i registri. Ogni bozza occupa un sito su SiteGround: le trattative aperte stanno in `agenzia/trattative.md`, e la manutenzione del mese ti chiede di quelle ferme da più di 30 giorni.

**La SEO è vostra.** Claude installa Yoast con le impostazioni di base e cura la parte tecnica. Titoli, descrizioni e parole chiave li scrivete voi in Yoast.

## 5. Claude Pro: le abitudini
I limiti di Claude sono una finestra di cinque ore più un tetto settimanale. Un sito si fa, ma si può arrivare al limite a metà: con «chiudiamo» si salva tutto, e nella finestra dopo si riparte dall'handoff.
1. **Una sessione per un cliente e un lavoro.** Finito il lavoro, «chiudiamo» e se ne apre una nuova. Claude rilegge tutta la conversazione a ogni messaggio, quindi una sessione lunga consuma sempre di più.
2. **Richieste precise e una alla volta**: «accorcia i testi dei servizi», non «sistemami il sito».
3. **Documenti e foto nella cartella del cliente**, non incollati in chat: Claude legge solo quello che serve.
4. **Connettori spenti** se non servono: ognuno pesa su ogni messaggio.
5. **La prima costruzione di un sito**, il lavoro più lungo, a inizio finestra.
6. **Per modifiche e manutenzione basta il modello standard**: quelli più potenti consumano il limite più in fretta.
7. **«Aiuta a migliorare Claude» spento**, nelle impostazioni sulla privacy di Claude. Sui piani personali, altrimenti le conversazioni con i dati dei clienti possono servire all'addestramento e restano conservate più a lungo.
8. **Se costruisci siti tutto il giorno** e il limite arriva spesso, il passo dopo è un piano più grande per te.

## 6. SiteGround: cosa fai tu nel pannello
SiteGround non permette di fare tutto da fuori. Queste cose le fai tu, e ogni volta Claude ti dà i passaggi esatti:
- creare il sito di un cliente (Client Area → Websites → New Website);
- importare le chiavi SSH nel sito (Site Tools → Devs → SSH Keys Manager);
- domini e DNS, cambio del dominio principale, certificati se non partono da soli;
- utenti, collaboratori, piano e fatture.

Tutto quello che sta dentro WordPress e nei file lo fa Claude: tema, plugin, pagine, foto, copertura, cache, backup prima di ogni intervento, aggiornamenti, controlli. Oltre ai backup giornalieri di SiteGround, Claude fa il suo prima di ogni modifica a un sito pubblicato.

## 7. Cosa non fa l'AI
Non paga, non compra domini, non accetta contratti, non entra negli account Google e Meta dei clienti, non cambia i DNS, non manda messaggi ai clienti (li prepara e li mandi tu), non inventa informazioni sul cliente, non pubblica senza il tuo ok. Se te lo propone, fermalo.

## 8. Quando qualcosa va storto
- **Il sito pubblicato non va**: «ripristina l'ultimo backup di <cliente>». L'agente `gestore-hosting` rimette il sito com'era prima dell'ultimo intervento, poi si capisce con calma cosa è successo. Se serve un backup più vecchio, quelli giornalieri di SiteGround si ripristinano dal pannello (Site Tools → Security → Backups) con i passaggi che ti dà l'agente.
- **Claude non capisce o gira a vuoto**: chiudi la sessione e aprine una nuova, dicendo il cliente e il lavoro.
- **All'apertura Claude dice che non riesce a scaricare le novità**: controlla la connessione e che GitHub Desktop (o Git) sia collegato. Se due persone hanno toccato gli stessi file, avvisa il referente dell'officina in Easy Media prima di lavorare.
- **Una procedura sbaglia sempre nello stesso punto**: scrivilo in `agenzia/segnalazioni.md` e avvisa il referente dell'officina in Easy Media.
- **Assistenza**: Sharp Metrics Agency, via email, nei 30 giorni dopo la call di formazione.

## 9. Persone che arrivano e che vanno
**Chi arriva**
1. Attiva il suo abbonamento Claude con l'email dell'agenzia (gli account non si condividono).
2. Segue `INSTALLAZIONE.md` e «configura questo computer», poi legge questo manuale e `CLAUDE.md`.
3. Chi crea i siti importa la sua chiave SSH (`agenzia/chiavi-ssh/`) nei siti su cui deve lavorare.
4. Prima settimana: modifiche e manutenzione su clienti esistenti, leggendo i loro handoff; poi un sito nuovo.

**Chi va via** non porta via niente: è tutto nel repository e negli account dell'agenzia. Si tolgono:
1. l'accesso al repository su GitHub;
2. la sua chiave da ogni sito su SiteGround (Site Tools → Devs → SSH Keys Manager) e il file in `agenzia/chiavi-ssh/`;
3. il posto Claude;
4. gli accessi personali al pannello di SiteGround, se ne aveva.

## 10. Account dell'agenzia
Dove sono e a nome di chi, senza password: Claude: un account Pro per ogni persona che lavora con l'officina, attivato con l'email dell'agenzia (gli account non si condividono). GitHub: l'account easymediaia99-cell di Easy Media, repository dell'officina privato. SiteGround: l'account di Easy Media, con i siti dei clienti, i loro domini e i DNS; il modulo brief sta su brief.easymedia-communication.it, nel sito easymedia-communication.it usato solo per l'officina. Tag Manager, GA4, Meta e Google Ads: account del cliente, li crea e li collega Easy Media.

Password di SiteGround e di WordPress: mai nel repository e mai in chat con Claude. Claude non le usa, perché lavora con la chiave SSH. In WordPress si entra da Site Tools (WordPress → Install & Manage, accesso al pannello di amministrazione), senza password.

Sul computer: tieni attiva la cifratura del disco (BitLocker su Windows, FileVault su Mac), perché la chiave SSH dell'officina sta lì.
