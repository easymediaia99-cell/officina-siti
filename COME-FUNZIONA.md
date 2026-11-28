# Come funziona l'officina — Easy Media

Per il referente dell'officina: dove stanno le cose, chi fa cosa, come si tiene in ordine. Per il lavoro di tutti i giorni basta il *Manuale operativo*.

## 1. Dove sta il sistema
L'officina sta in tre posti.
- **Il computer di chi lavora**: l'app desktop di Claude, scheda Code, aperta sulla cartella `officina-siti`. Ogni computer ha la sua copia della cartella e la sua chiave SSH.
- **GitHub di Easy Media**: il repository privato `officina-siti`. Contiene regole, procedure, tema di base, modulo brief e una cartella per ogni cliente con la sua memoria: brief, scelte di stile, stato dei lavori, note delle sessioni. All'apertura di ogni sessione Claude scarica le novità, e con «chiudiamo» salva le sue. Se un computer si rompe o una persona va via, si riparte da lì.
- **SiteGround di Easy Media**: un sito per ogni cliente e per ogni bozza di trattativa, più il modulo brief su `brief.easymedia-communication.it`. Claude ci lavora via SSH, con la chiave del computer da cui si lavora.

Il cliente finale vede solo due cose: il link del brief e il link di anteprima del suo sito.

## 2. Il modulo brief e le richieste di bozza
- Stanno su `brief.easymedia-communication.it`. Li installa Sharp Metrics alla consegna, e da lì in poi non vanno toccati.
- **Il brief** lo compila il cliente, da un link personale che Claude crea per ogni cliente.
- **La richiesta di bozza** la compila chi segue una trattativa, da un link unico per tutto il team.
- A ogni invio parte un'email di avviso all'indirizzo scelto alla consegna.
- Quando Claude scarica una richiesta di bozza, la sposta nella cartella del cliente e la toglie dal server. Il brief invece resta sul server finché il sito non è pubblicato: allora il link si chiude e i dati si cancellano.
- Le foto restano sul computer e poi vanno sul sito: su GitHub non vanno mai.
- Se il link della richiesta di bozza finisce a qualcuno fuori dall'agenzia, si cambia: «cambia il link per le richieste di bozza».

## 3. Cosa si fa nel pannello di SiteGround
SiteGround non permette di fare tutto da fuori. Queste cose le fa una persona nel pannello, e ogni volta Claude dà i passaggi esatti:
- creare il sito di un cliente o di una bozza (Client Area → Websites → New Website). Serve l'accesso all'account, non solo a Site Tools di un sito;
- importare le chiavi SSH nel sito (Site Tools → Devs → SSH Keys Manager);
- domini e DNS, cambio del dominio principale, certificati se non partono da soli;
- cancellare il sito di una bozza persa;
- utenti, collaboratori, piano e fatture.

Tutto quello che sta dentro WordPress e nei file lo fa Claude: tema, plugin, pagine, foto, copertura, cache, aggiornamenti, controlli. Prima di ogni modifica a un sito pubblicato fa un suo backup, oltre a quelli giornalieri di SiteGround. Un backup più vecchio si ripristina dal pannello (Site Tools → Security → Backups).

**Spazio**: il piano ha un limite di file (inode) e ogni sito WordPress ne usa diverse migliaia. Le bozze ferme si cancellano: la manutenzione del mese le segnala.

## 4. Sicurezza
- **Chiavi SSH**: una per computer, creata da «configura questo computer». La parte pubblica sta in `agenzia/chiavi-ssh/` e si importa in ogni sito su cui quel computer lavora. La parte privata non lascia mai il computer.
- **Password** di SiteGround e di WordPress: mai nel repository e mai in chat con Claude. Claude non le usa, perché lavora con la chiave SSH. In WordPress si entra da Site Tools (WordPress → Install & Manage, accesso al pannello di amministrazione).
- **Cifratura del disco** attiva su ogni computer: BitLocker su Windows, FileVault su Mac. La chiave SSH dell'officina sta lì.
- **Permessi di Claude**: modalità normale, mai quella che salta le conferme. Sui siti pubblicati ogni modifica chiede conferma: è voluto.
- **Privacy di Claude**: «Aiuta a migliorare Claude» spento nelle impostazioni. Sui piani personali, altrimenti, le conversazioni con i dati dei clienti possono servire all'addestramento e restano conservate più a lungo.
- **Il repository è privato.** Contiene i dati dei clienti: si condivide solo con chi lavora con l'officina.

## 5. Account dell'agenzia
Dove sono e a nome di chi, senza password: Claude: un account Pro per ogni persona che lavora con l'officina, attivato con l'email dell'agenzia (gli account non si condividono). GitHub: l'account easymediaia99-cell di Easy Media, repository dell'officina privato. SiteGround: l'account di Easy Media, con i siti dei clienti, i loro domini e i DNS; il modulo brief sta su brief.easymedia-communication.it, nel sito easymedia-communication.it usato solo per l'officina. Tag Manager, GA4, Meta e Google Ads: account del cliente, li crea e li collega Easy Media.

## 6. Persone che arrivano e che vanno
**Chi arriva**
1. Attiva il suo abbonamento Claude con l'email dell'agenzia.
2. Segue la *Guida d'installazione* e alla fine scrive «configura questo computer». Claude gli dice in quali siti importare la sua chiave.
3. Legge il *Manuale operativo*.
4. Prima settimana: modifiche e manutenzione su clienti esistenti. Poi un sito nuovo.

**Chi va via** non porta via niente: è tutto nel repository e negli account dell'agenzia. Si tolgono:
1. l'accesso al repository su GitHub;
2. la sua chiave da ogni sito su SiteGround (Site Tools → Devs → SSH Keys Manager) e il suo file in `agenzia/chiavi-ssh/`;
3. il suo abbonamento Claude, se era dell'agenzia;
4. i suoi accessi al pannello di SiteGround, se ne aveva.

## 7. Gli elenchi dell'officina
Claude li tiene aggiornati da solo. Si possono leggere su GitHub.

| File | Cosa contiene |
|---|---|
| `agenzia/siti.txt` | dove sta ogni sito su SiteGround (niente password) |
| `agenzia/trattative.md` | le bozze di trattativa aperte e com'è andata |
| `agenzia/registro-stili.md` | lo stile di ogni sito, perché non ce ne siano due uguali |
| `agenzia/segnalazioni.md` | i problemi che tornano, annotati da chi lavora |
| `clienti/<cliente>/` | tutto di un cliente: brief, note, stato, sessioni |

## 8. Aggiornamenti dell'officina
Le correzioni e le novità dell'officina arrivano nel repository. Ogni computer le riceve da solo all'apertura della sessione successiva: non c'è niente da installare. Le segnalazioni in `agenzia/segnalazioni.md` tengono traccia di cosa migliorare: rileggetele ogni tanto.
