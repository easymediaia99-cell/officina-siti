# Tracciamento standard

Un solo contenitore Google Tag Manager per tutti i siti: `gtm-modello.json`. Lo prepara Sharp Metrics. Per ogni cliente si importa nel suo contenitore e si cambiano solo le variabili «Costante», con gli ID del cliente. Funziona su ogni sito perché il tema base manda sempre gli stessi eventi e gestisce il consenso sempre nello stesso modo.

## Cosa fa il tema (interfaccia comune)
Tema, contenitore e procedure si appoggiano a queste regole. Se ne cambia una, vanno aggiornati tutti e tre.

**ID del contenitore.** Sta nell'opzione del tema `officina_attivita`, chiave `gtm_id` (es. `GTM-XXXXXXX`). Se è vuota, il tema non carica Tag Manager.

**Eventi nel `dataLayer`.**

| Evento | Quando | Parametri |
|---|---|---|
| `modulo_inviato` | invio riuscito di un modulo Contact Form 7 | `id_modulo`, `nome_modulo` |
| `clic_telefono` | clic su un link `tel:` | `posizione` (sezione della pagina) |
| `clic_whatsapp` | clic su un link WhatsApp | `posizione` |
| `clic_email` | clic su un link `mailto:` | `posizione` |

Esempio: `dataLayer.push({event: 'clic_telefono', posizione: 'intestazione'})`.

**Consenso (Consent Mode v2).**
1. Prima del codice di Tag Manager il tema chiama `gtag('consent', 'default', {...})` con `ad_storage`, `ad_user_data`, `ad_personalization` e `analytics_storage` a `denied` e un `wait_for_update`.
2. Quando il visitatore sceglie nel banner, il tema chiama `gtag('consent', 'update', {...})` con le sue scelte e poi `dataLayer.push({event: 'consenso_aggiornato'})`.
3. Nelle pagine successive, chi ha già scelto non vede il banner: il tema applica la scelta salvata con `gtag('consent', 'update', {...})` subito dopo il default, prima del codice di Tag Manager. Così i tag trovano il consenso già deciso al caricamento della pagina.

## Cosa c'è nel contenitore
Gli elementi sono divisi in cartelle «Officina · …».

**Da compilare per ogni cliente** (variabili costanti, tutte con il valore `DA_COMPILARE`):

| Variabile | Cosa mettere | Se resta `DA_COMPILARE` |
|---|---|---|
| `Costante - ID misurazione GA4` | ID dello stream web, `G-…` (GA4 → Amministrazione → Stream di dati → Web) | **obbligatoria**: GA4 non funziona |
| `Costante - ID pixel Meta` | il numero del pixel (dataset) Meta | i tag Meta non partono |
| `Costante - ID conversione Google Ads` | il numero dopo `AW-` (se si incolla anche `AW-` va bene) | linker e conversioni Ads non partono |
| `Costante - Etichetta Ads modulo_inviato` | etichetta della conversione «modulo», la parte dopo la barra in `AW-…/etichetta` | quella conversione non parte |
| `Costante - Etichetta Ads clic_telefono` | etichetta della conversione «chiamata» | quella conversione non parte |
| `Costante - Etichetta Ads clic_whatsapp` | etichetta della conversione «WhatsApp» | quella conversione non parte |
| `Costante - Etichetta Ads clic_email` | etichetta della conversione «email» | quella conversione non parte |

Si può usare la stessa etichetta per più eventi, se in Google Ads c'è una sola conversione «contatto».

**Livello dati e supporto** (non si toccano): `DL - id_modulo`, `DL - nome_modulo`, `DL - posizione` leggono i parametri degli eventi; `JS - ID pixel Meta (solo cifre)` e `JS - ID conversione Ads (solo cifre)` puliscono gli ID e restano vuote finché la costante non è compilata.

**GA4**
- `GA4 - Tag Google`: su tutte le pagine, manda `page_view`.
- `GA4 - modulo_inviato` (con `id_modulo`, `nome_modulo`), `GA4 - clic_telefono`, `GA4 - clic_whatsapp`, `GA4 - clic_email` (con `posizione`).

**Meta**
- `Meta - Pixel base e PageView`: una volta per pagina, al caricamento se il visitatore ha già accettato, altrimenti al momento in cui accetta (`consenso_aggiornato`).
- `Meta - Lead (modulo inviato)` su `modulo_inviato`.
- `Meta - Contact (telefono, WhatsApp, email)` sui tre clic, con il canale in `content_category` e la `posizione` in `content_name`.

**Google Ads**
- `Ads - Linker di conversione`: su tutte le pagine e di nuovo a `consenso_aggiornato`, per salvare il clic dall'annuncio.
- `Ads - Conversione modulo_inviato`, `… clic_telefono`, `… clic_whatsapp`, `… clic_email`.

**Consenso dei tag**
- GA4 e Google Ads usano il consenso integrato di Google (impostazione «Non è richiesto alcun consenso aggiuntivo»): senza consenso non scrivono cookie e mandano a Google solo segnali anonimi. È la modalità «avanzata» di Consent Mode. Se un cliente vuole che GA4 non mandi nulla prima del consenso, nei tag GA4 si imposta «Richiedi consenso aggiuntivo» → `analytics_storage`.
- I tag Meta partono solo con `ad_storage` concesso («Richiedi consenso aggiuntivo» → `ad_storage`).

## Cliente nuovo, passo passo
**Prima**, a nome del cliente: account Tag Manager con un contenitore **Web**, proprietà GA4 con uno stream web; se servono, pixel Meta e conversioni Google Ads (una per «modulo» e, se le vuole, per chiamata, WhatsApp, email). Annota gli ID in `note.md` del cliente.

1. Scarica `gtm-modello.json`.
2. In Tag Manager apri il contenitore del cliente → **Amministrazione** → **Importa contenitore**.
3. Scegli il file, poi l'area di lavoro **Esistente** (quella predefinita).
4. Opzione di importazione: **Unisci**, poi **Rinomina tag, attivatori e variabili in conflitto**. In un contenitore nuovo non ci sono conflitti.
5. Controlla l'anteprima dell'importazione (13 tag, 14 attivatori, 12 variabili) e conferma.
6. **Variabili** → apri le sette «Costante - …» e sostituisci `DA_COMPILARE` con gli ID del cliente. Quelle che il cliente non usa (Meta, Ads o una singola conversione) restano `DA_COMPILARE`.
7. Scrivi l'ID del contenitore (`GTM-…`) in `note.md` del cliente: Claude lo mette nel sito da solo (`crea-sito`, o `costruisci-sito` «Dati dell'attività» se il sito c'è già).
8. Fai la verifica qui sotto. Solo dopo: **Invia** → **Pubblica**, con nome versione «Modello Officina + ID cliente».
9. In GA4: **Amministrazione → Eventi** segna `modulo_inviato` (e, se servono, i clic) come **eventi chiave**; **Amministrazione → Definizioni personalizzate** crea le dimensioni con ambito evento `id_modulo`, `nome_modulo`, `posizione`, per vederle nei rapporti.

Se il sito nasce sotto la copertura «presto online», Tag Manager parte solo per chi ha il link di anteprima: per la verifica apri il sito con quel link.

## Verifica in anteprima (la fa una persona)
In Tag Manager clicca **Anteprima**, inserisci l'indirizzo del sito (con il link di anteprima, se c'è la copertura) e apri il sito in una finestra anonima, così il banner compare di nuovo.

1. **Prima di scegliere nel banner.** Nel riquadro di Tag Assistant, alla voce **Consenso**: i quattro consensi sono «Negato» nello stato predefinito. Su «Container Loaded» `GA4 - Tag Google` e il linker sono partiti; i tag Meta sono **bloccati dal consenso**. Nel browser (Strumenti per sviluppatori → Applicazione → Cookie) non c'è il cookie `_ga`.
2. **Rifiuta tutto.** Compare l'evento `consenso_aggiornato`; i consensi restano «Negato»; i tag Meta restano bloccati.
3. **Nuova finestra anonima, accetta tutto.** A `consenso_aggiornato` i consensi diventano «Concesso» e parte `Meta - Pixel base e PageView`. Ricaricando la pagina il banner non compare e il pixel parte già al caricamento.
4. **Eventi.** Clicca il telefono, WhatsApp e l'email, e invia un modulo di prova. Per ogni evento controlla:
   - che l'evento compaia nell'elenco a sinistra con i parametri giusti (scheda **Livello dati**);
   - che partano `GA4 - <evento>`, `Meta - Lead` o `Meta - Contact` e, se compilati, `Ads - Conversione <evento>`.
5. **GA4.** In GA4 → **Amministrazione → DebugView** arrivano `page_view` e gli eventi, con `posizione` o `id_modulo` e `nome_modulo`.
6. **Meta.** Con l'estensione Meta Pixel Helper, o in Gestione eventi → **Eventi di test**, compaiono PageView, Lead e Contact solo dopo l'accettazione.
7. **ID non compilati.** I tag Meta o Ads di un cliente che non li usa compaiono tra i «Tag non attivati»: è giusto.

Se un tag non parte con ID compilato, apri l'evento in anteprima → scheda **Variabili** e controlla `JS - ID … (solo cifre)` e le etichette.

## Per Sharp Metrics: modificare il modello
Il JSON non si modifica a mano. Si cambia `strumenti/genera_modello.py` e si rigenera, dalla cartella `tracciamento`:

```bash
python3 strumenti/genera_modello.py
```

Lo script scrive `gtm-modello.json` e lo verifica: JSON valido, formato di esportazione (versione 2, contenitore Web), riferimenti a variabili, attivatori e cartelle esistenti, impostazioni di consenso dei tag, controllo sugli ID di Meta e Ads in ogni attivatore, nessun ID vero nel file. `--verifica` controlla il file senza rigenerarlo.
