# Tema base

Tema WordPress a blocchi su cui nasce ogni sito. Sono due temi:

- **`officina-base/`, il tema padre**, uguale per tutti i siti. Porta l'impianto: dati dell'attività, contatti, modulo, eventi per Tag Manager, banner dei cookie, copertura «presto online», pagine legali, comandi WP-CLI. Le correzioni al padre arrivano a tutti i siti con la manutenzione.
- **`figlio-modello/`, il tema figlio di esempio**, da copiare in `clienti/<cliente>/tema/` per ogni cliente. Contiene solo l'aspetto: `theme.json` (colori, caratteri, misure), i file dei caratteri, `assets/css/cliente.css`.

Niente page builder, niente librerie, niente servizi esterni. Provato su WordPress 7.1 con PHP 8.3, Contact Form 7 6.2, Flamingo 2.6 e Yoast 28.9 (25/11/2026).

## Come si mette su un sito

Con WP-CLI sul sito, nell'ordine (lo farà la procedura `crea-sito`):

1. Caricare `officina-base/` e il tema del cliente in `wp-content/themes/`, poi `wp theme activate <slug-del-figlio>`.
2. `wp officina copertura accendi`: da qui chi visita vede «presto online». È il primo comando dopo l'attivazione.
3. Dati dell'attività: `wp option update officina_attivita "$(cat attivita.json)" --format=json` (chiavi più sotto).
4. `wp plugin install contact-form-7 flamingo wordpress-seo --activate`, poi `wp language plugin install --all it_IT`.
5. `wp officina modulo` crea il modulo di contatto standard.
6. `wp officina pagine-legali` crea Privacy policy e Cookie policy dai modelli.
7. Pagine: contenuto a blocchi copiato dai pattern (sotto), con testi e foto del cliente. Home come pagina statica: `wp option update show_on_front page` e `wp option update page_on_front <ID>`.
8. Menu e icona: vedi «Menu» più sotto. Icona del sito (logo quadrato, almeno 512 px): `wp option update site_icon <ID>`.
9. `wp officina controlla` prima di mostrare il sito; `wp officina controlla --pubblicazione` prima di pubblicare.
10. Link per il cliente: `wp officina anteprima`.

## Dati dell'attività (`officina_attivita`)

Un oggetto JSON con gli stessi nomi del modulo brief. Si scrive con WP-CLI o da **Aspetto → Dati dell'attività**: la pagina tiene le chiavi che non conosce. Un dato vuoto o mancante sparisce dal sito (i pulsanti WhatsApp senza numero, per esempio, non si vedono).

| Chiave | Esempio | Note |
|---|---|---|
| `nome` | `"Panificio Rossi"` | obbligatorio |
| `tipo` | `"Bakery"` | tipo schema.org in inglese; se manca, `LocalBusiness` |
| `descrizione` | una o due frasi vere | dati per Google e descrizione di riserva della home |
| `indirizzo` | `{"via","cap","citta","provincia","paese"}` | `paese` di due lettere, `IT` se manca; accetta anche una stringa unica |
| `coordinate` | `{"lat":"45.69","lng":"9.67"}` | facoltative: mappa più precisa e `geo` |
| `zona_servita` | `"Bergamo e provincia"` | facoltativa |
| `prezzi` | `"€€"` | facoltativo |
| `telefono`, `whatsapp` | `"035 123 4567"` | senza prefisso = numero italiano |
| `email` | `"info@…"` | riceve anche le richieste del modulo |
| `orari` | `{"lun":{"stato":"aperto","dalle1":"09:00","alle1":"13:00","dalle2":"15:00","alle2":"19:00"}, "dom":{"stato":"chiuso"}}` | giorni `lun mar mer gio ven sab dom`; accetta anche `"09:00-13:00, 15:00-19:00"` |
| `solo_appuntamento`, `note_orari` | `true`, `"Ad agosto chiuso"` | sotto la tabella degli orari |
| `link_google` | link della scheda Google | pulsante delle recensioni e `sameAs` |
| `social` | `{"instagram":"…","facebook":"…"}` | `sameAs` nei dati per Google |
| `immagine` | URL | facoltativa: foto per Google (altrimenti logo o foto in evidenza della home) |
| `gtm_id` | `"GTM-XXXXXXX"` | vuoto o non valido = niente Tag Manager e niente banner |
| `legale` | `{"ragione_sociale","piva","codice_fiscale","sede_legale","pec","email_privacy","rea","conservazione_richieste","gestore_sito","hosting","pubblicita":["google","meta"],"servizi_esterni":["mappa","video","chat"]}` | per piè di pagina, privacy e cookie policy. Senza `sede_legale` vale l'indirizzo; senza `email_privacy` vale `email` |

Esempio completo: `products/officina-siti-ai/sviluppo/contenuti/attivita-esempio.json` (nel nostro workspace, non nel kit).

## Comandi `wp officina`

Esistono solo con il tema (o un suo figlio) attivo.

| Comando | Cosa fa |
|---|---|
| `wp officina copertura accendi` | copertura accesa, «scoraggia i motori di ricerca» acceso, stampa il link di anteprima, svuota la cache di SiteGround se c'è il loro plugin |
| `wp officina copertura spegni` | sito visibile a tutti e indicizzabile (`blog_public = 1`), svuota la cache |
| `wp officina copertura stato` | stato, motori di ricerca, link di anteprima, avvisi se non sono allineati |
| `wp officina copertura stato --porcelain` | stampa solo `accesa` o `spenta` (per la guardia `sito.sh`) |
| `wp officina anteprima` | stampa il link di anteprima. `--nuovo`: codice nuovo, i link già mandati smettono di funzionare |
| `wp officina modulo` | crea il modulo standard di Contact Form 7 e ne salva l'ID. `--sovrascrivi`: riscrive campi ed email |
| `wp officina pagine-legali` | crea Privacy policy e Cookie policy. `--sovrascrivi`: riscrive il testo |
| `wp officina controlla` | controlli tecnici: dati, dati strutturati, home statica, un H1 per pagina, `[DA CHIEDERE]`, testo alternativo, modulo, pagine legali, Tag Manager, Yoast. Esce con errore se c'è un punto rosso. `--pubblicazione`: anche copertura o `noindex` accesi sono rossi |

## Copertura «presto online»

Con la copertura accesa:
- chi visita vede la pagina «presto online»: nome, telefono, WhatsApp, email, indirizzo. Si modifica in Aspetto → Editor → Parti → «Presto online», oppure con `parts/presto-online.html` nel tema figlio;
- il sito vero lo vede chi apre il link di anteprima (`/?anteprima=<codice>`): già alla prima richiesta, senza redirect (così PageSpeed Insights sul link misura la pagina vera), e il tema lascia un cookie tecnico `officina_anteprima` di 30 giorni per le pagine successive. In cima alla pagina compare la striscia «Anteprima: il sito non è ancora pubblico. Esci». Lo vede anche chi è collegato a WordPress da redattore in su, con l'avviso nella barra in alto;
- Tag Manager e banner sono spenti per chi vede «presto online»; per chi guarda l'anteprima ci sono, così si prova il tracciamento;
- tutte le pagine hanno `noindex, nofollow` (meta e intestazione `X-Robots-Tag`), anche con Yoast;
- intestazioni fuori dalla cache: `Cache-Control: no-cache, must-revalidate, max-age=0, no-store, private`, `Vary: Cookie`, più `X-Officina-Copertura: accesa` per i controlli. Il cookie dell'anteprima è nell'elenco dei cookie che saltano la cache del plugin Speed Optimizer di SiteGround;
- la pagina «presto online» ha sempre la classe `officina-copertura` sul `<body>`: è il segno che cerca la guardia (`strumenti/sito.sh <cliente> esterno`). Non si toglie, nemmeno modificando la parte;
- le API REST di WordPress (`/wp-json/wp/v2`) non danno i contenuti a chi non vede il sito. Il modulo continua a funzionare.

Controllo da terminale: `curl -sI https://dominio/ | grep -i -E 'x-officina|x-robots|cache-control|x-proxy-cache'`. Su SiteGround `x-proxy-cache: BYPASS` vuol dire che la pagina non arriva dalla cache.

## Pattern (categoria «Officina · sezioni»)

I file stanno in `officina-base/patterns/`. Per una pagina: si copia il markup dei pattern, si cambiano i testi, si mettono le foto. Ogni sezione ha la classe `sezione-<nome>`: da lì esce il parametro `posizione` degli eventi.

| Pattern | Classe | Cosa c'è |
|---|---|---|
| `prima-schermata` | `sezione-prima-schermata` | foto a tutta larghezza (blocco Copertina), **H1**, una frase, pulsanti Chiama e WhatsApp |
| `intestazione-pagina` | `sezione-intestazione-pagina` | **H1** e una frase su fondo tenue, per le pagine interne a sezioni |
| `servizi` | `sezione-servizi` | titolo, frase, griglia di schede |
| `chi-siamo` | `sezione-chi-siamo` | testo e foto affiancati |
| `galleria` | `sezione-galleria` | galleria su tre colonne (due su telefono) |
| `recensioni` | `sezione-recensioni` | tre recensioni vere e pulsante «Leggi tutte le recensioni su Google» |
| `contatti` | `sezione-contatti` | elenco contatti, orari, modulo |
| `mappa-orari` | `sezione-mappa` | mappa che si carica solo su richiesta, indirizzo, indicazioni stradali, orari |
| `domande` | `sezione-domande` | domande e risposte che si aprono |
| `invito` | `sezione-invito` | fascia colorata con frase e pulsanti |
| `pagina-home` | — | tutte le sezioni del sito tipo, in ordine (proposta quando si crea una pagina) |
| `privacy-policy`, `cookie-policy` | — | modelli delle pagine legali (categoria «Officina · pagine») |

Le recensioni sono solo quelle vere (scheda Google o cliente). Il tema non pubblica stelle né valutazioni nei dati per Google.

**Foto in WebP.** Si caricano già in WebP, qualità circa 80, lato lungo 1920 px per la prima schermata e 1600 px per le altre (per esempio `cwebp -q 80 -resize 1600 0 foto.jpg -o foto.webp` per un'orizzontale e `-resize 0 1600` per una verticale, o con lo strumento che c'è sul computer). Da un originale WebP WordPress crea tutte le misure in WebP (provato: 300, 480, 768, 1024, 1536). Il testo alternativo si scrive al caricamento (`wp media import foto.webp --alt="…"`) e descrive la foto; vuoto solo per la foto di sfondo della prima schermata.

**Foto nei blocchi.** Nel blocco Copertina la foto va come nell'editor: attributi `"url"` e `"id"` nel commento e `<img class="wp-block-cover__image-background wp-image-<ID>" alt="" src="…" data-object-fit="cover"/>` subito prima dello `<span>` del fondo (alt vuoto: è decorativa). Nei blocchi Immagine: `{"id":<ID>,"sizeSlug":"large","linkDestination":"none"}` e `class="wp-image-<ID>"` sull'immagine, con il testo alternativo. Un blocco immagine senza foto non si vede. WordPress aggiunge da solo dimensioni, `srcset` e caricamento differito; il tema carica subito solo la prima immagine della pagina e crea una misura intermedia da 480 px (vale per le foto caricate con il tema attivo; per le altre `wp media regenerate`).

## Menu

Il blocco Navigazione dell'intestazione usa l'ultimo menu pubblicato (un post `wp_navigation`); su telefono diventa il menu a icona. Senza menu mostra l'elenco di tutte le pagine, privacy e cookie comprese: il menu va sempre creato. Con WP-CLI:

```
wp post create --post_type=wp_navigation --post_status=publish --post_title="Menu principale" \
  --post_content='<!-- wp:navigation-link {"label":"Home","type":"page","id":<ID>,"url":"<URL>","kind":"post-type"} /--><!-- wp:navigation-link {"label":"Contatti","type":"page","id":<ID>,"url":"<URL>","kind":"post-type"} /-->'
```

Voci brevi, al massimo cinque o sei. Privacy e cookie policy stanno nel piè di pagina, non nel menu. Il cliente lo cambia poi da Aspetto → Editor → Navigazione.

## Modelli e titolo H1

- `front-page` (pagina iniziale) e `page-sezioni` («Pagina a sezioni»): non stampano il titolo, l'H1 è nella prima sezione (`prima-schermata` o `intestazione-pagina`).
- `page` (pagina normale, per testi come privacy e cookie policy): il titolo della pagina è l'H1, nel contenuto niente H1.
- `single`, `index`, `home` (notizie), `404`: H1 nel modello.
- Parti: `header`, `footer`, `barra-mobile` (pulsanti Chiama e WhatsApp fissi in basso su telefono), `presto-online`.

## Dati nei blocchi e shortcode

Pulsanti, titoli e paragrafi si collegano ai dati con i collegamenti di WordPress (sorgente `officina/attivita`):
`<!-- wp:button {"metadata":{"bindings":{"url":{"source":"officina/attivita","args":{"key":"link_telefono"}}}}} -->`.
Chiavi: `nome`, `descrizione`, `telefono`, `whatsapp`, `email`, `indirizzo`, `zona_servita`, `link_telefono`, `link_whatsapp`, `link_email`, `link_mappa`, `link_google`, e ogni dato semplice anche a punti (`legale.piva`). Un blocco collegato a un dato vuoto non si stampa.

| Shortcode | Cosa stampa |
|---|---|
| `[officina_contatti]` | elenco di telefono, WhatsApp, email, indirizzo presenti |
| `[officina_contatto tipo="telefono\|whatsapp\|email\|indirizzo" testo="…"]` | un solo link |
| `[officina_orari]` | tabella degli orari con le note |
| `[officina_mappa]` | mappa di Google che si carica solo con il pulsante «Mostra la mappa» (niente cookie prima) |
| `[officina_modulo]` | il modulo standard |
| `[officina_dato chiave="legale.piva"]` | un dato; se manca stampa `[DA CHIEDERE]` |
| `[officina_dati_legali]`, `[officina_link_legali]` | righe del piè di pagina: ragione sociale, P.IVA ecc.; privacy, cookie e «Preferenze cookie» |
| `[officina_elenco_cookie]` | tabella dei cookie, ricavata da Tag Manager e dalla pubblicità indicata |
| `[officina_preferenze_cookie testo="…"]` | pulsante che riapre il banner |
| `[officina_come_scegliere]` | paragrafo «Come scegliere» della cookie policy: con il banner le scelte, senza Tag Manager «solo cookie tecnici» (e la mappa, se c'è) |
| `[officina_anno]`, `[officina_link_home]`, `[officina_data_aggiornamento]` | anno, link alla home, data di modifica della pagina |

## Eventi e consenso

I nomi sono quelli di `tracciamento/LEGGIMI.md` § «Cosa fa il tema»:
- `clic_telefono`, `clic_whatsapp`, `clic_email` con `posizione`: l'attributo `data-posizione` più vicino, altrimenti la classe `sezione-<nome>` più vicina (`intestazione`, `piede`, `barra-mobile`, `prima-schermata`, `contatti`, `mappa`…), altrimenti `pagina`;
- `modulo_inviato` con `id_modulo` (ID del modulo) e `nome_modulo` (titolo del modulo), quando Contact Form 7 ha spedito la mail;
- consenso: nella testata, prima del contenitore, `gtag('consent','default',…)` con `ad_storage`, `ad_user_data`, `ad_personalization`, `analytics_storage` a `denied` e `wait_for_update: 500`. Chi ha già scelto riceve subito dopo `gtag('consent','update',…)` con la sua scelta, sempre prima del contenitore. Alla scelta nel banner: `gtag('consent','update',…)` e `dataLayer.push({event:'consenso_aggiornato', consenso_statistiche:'si'|'no', consenso_marketing:'si'|'no'})`.

Gli eventi entrano nel `dataLayer` sempre; è Tag Manager a decidere cosa inviare in base al consenso.

## Banner dei cookie

Uguale su tutti i siti, con i colori del tema. Compare solo se c'è Tag Manager. «Rifiuta» e «Accetta tutti» hanno lo stesso peso; «Personalizza» apre due scelte, statistiche (`analytics_storage`) e marketing (le tre `ad_*`). La × ed Esc valgono come rifiuto. La scelta dura 6 mesi (cookie `officina_consenso`, valore `versione.statistiche.marketing`, per esempio `1.1.0`). Se la persona revoca una categoria, il tema cancella i cookie di quella categoria già scritti (`_ga…`, `_gcl_…`, `_fbp`, `_fbc`). Si riapre da «Preferenze cookie» nel piè di pagina. Per far ricomparire il banner a tutti (per esempio quando un sito aggiunge la pubblicità): filtro `officina_versione_consenso` nel tema figlio.

Privacy e cookie policy sono modelli: l'elenco dei cookie e il paragrafo «Come scegliere» (`[officina_come_scegliere]`: banner o solo cookie tecnici, secondo Tag Manager) si aggiornano da soli, ma il testo lo verificano l'agenzia e il cliente.

## SEO: solo la base tecnica

Il tema non scrive titoli, canonical, Open Graph né meta robots propri: li fa Yoast, che l'agente installa e l'agenzia cura. Il tema dà: un H1 per pagina; dati dell'attività `LocalBusiness` sulla home (con Yoast dentro il suo grafo, quindi un solo blocco JSON-LD); un solo `<title>` anche con Yoast; descrizione di riserva quando la pagina non ne ha una (riassunto della pagina, per la home la `descrizione` dell'attività: quella scritta in Yoast vince sempre); mappa del sito di WordPress senza l'elenco degli utenti (con Yoast vale la sua); archivi degli autori chiusi.

## Prestazioni

CSS piccoli scritti dentro la pagina (nessun file che blocca la prima schermata), stili solo dei blocchi presenti, un solo script del tema (`defer`), script del modulo solo nelle pagine con il modulo e differiti, caratteri dal sito con precaricamento del primo file di «testo» e «titoli» del `theme.json` attivo, prima immagine con priorità alta e le altre differite, icona vuota di riserva finché non c'è quella del sito.

Misura del 25/11/2026 nel WordPress di prova (DDEV, Lighthouse 12.8 su mobile, con Yoast e un finto Tag Manager): home con tutte le sezioni 98-99 / 100 / 100 / 100 (prestazioni, accessibilità, buone pratiche, SEO), LCP 2,2 s, CLS 0; Contatti 99 / 100 / 100 / 100; Privacy 100 su tutto; «presto online» 100 / 100 / 100 (SEO bassa apposta per il `noindex`). Con il contenitore vero di Tag Manager le prestazioni calano: si rimisura sul sito.

## Tema figlio di un cliente

- In `style.css`: `Theme Name`, `Text Domain` e `Template: officina-base` (quest'ultimo non si cambia).
- In `theme.json` si cambiano palette, caratteri, misure (`custom.raggio`, `custom.raggio-pulsante`) e stili. **Gli slug restano gli stessi**, perché li usano pattern e CSS del padre:
  - colori `sfondo`, `superficie`, `testo`, `testo-tenue`, `bordo`, `primario`, `su-primario`, `scuro`, `su-scuro`;
  - caratteri `testo` e `titoli`.
  La palette del figlio sostituisce tutta quella del padre: vanno scritti tutti e nove i colori e tutte e due le famiglie di caratteri. Contrasto del testo almeno 4,5:1.
- Caratteri in `assets/fonts/` del figlio (woff2, con la licenza). Un file citato nel `theme.json` del figlio e assente lì viene preso dal padre (l'esempio usa così Instrument Sans).
- `assets/css/cliente.css` si carica da solo se c'è. Solo quello che `theme.json` non fa, sempre con i preset (`var(--wp--preset--color--primario)`).
- Sezioni con fondo: stili «Sezione tenue», «Sezione scura», «Sezione colore primario» (classi `is-style-sezione-…`), definiti in `officina-base/styles/` con i colori della palette.
- Parti e modelli con lo stesso nome nel figlio sostituiscono quelli del padre (per esempio `parts/header.html`).

## Per chi sviluppa

Filtri: `officina_dati_strutturati` (nodo LocalBusiness), `officina_tracciamento_attivo`, `officina_banner_attivo`, `officina_versione_consenso`, `officina_gtm_src` (indirizzo dello script del contenitore: Tag Manager su dominio proprio o prove in locale). Azione `officina_copertura_cambiata` (vero o falso).

Opzioni: `officina_attivita`, `officina_copertura` (`attiva`, `codice`, `dal`), `officina_modulo_id`, `officina_pagina_cookie`; la Privacy policy è `wp_page_for_privacy_policy`.

WordPress di prova: `products/officina-siti-ai/sviluppo/` nel workspace Sharp Metrics (non nel kit).
