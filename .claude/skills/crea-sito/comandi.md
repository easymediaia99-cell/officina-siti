# Comandi per costruire e cambiare un sito

Li usano `crea-sito` e `costruisci-sito`. Leggi solo la sezione che serve. In tutti gli esempi `S` sta per `bash strumenti/sito.sh <cliente>`: sul sito coperto si scrive con `bozza`, sul sito pubblicato con `online` (backup prima, conferma della persona).

I file locali passano dal sito con `carica`: `S bozza carica <cartella o file> tmp` li mette in `officina-tmp/`, accanto a `public_html`, e dai comandi `wp` si raggiungono con `../officina-tmp/<nome>`.

Dove un comando è segnato «da verificare», al primo uso controlla l'esito e, se serve, correggi questa pagina.

## Tema padre
```
grep -m1 'Version:' tema-base/officina-base/style.css
S leggi -- wp theme list --fields=name,status,version
S bozza carica tema-base/officina-base wp-content/themes/officina-base
S bozza -- wp theme activate officina-base        # solo su un sito nuovo, prima del figlio
```
`carica` su `wp-content/themes/<nome>` sostituisce la cartella intera e tiene la versione precedente in `officina-tmp/temi-prima/`.

## Copertura e anteprima
```
S bozza -- wp officina copertura accendi
S leggi -- wp officina copertura stato             # stato, indicizzazione e link (--porcelain: solo accesa o spenta)
S leggi -- wp officina anteprima                   # stampa il link di anteprima
S esterno                                          # cosa vede chi non ha il link
```

## Tema figlio
Si parte da una copia di `tema-base/figlio-modello/` in `clienti/<cliente>/tema/`; slug = nome della cartella del cliente. Se il modello manca o è diverso da qui, vale il modello e il suo `LEGGIMI.md`.

`style.css`:
```css
/*
Theme Name: <Nome attività>
Template: officina-base
Version: 1.0.0
Text Domain: <cliente>
*/
```
Il modello ha anche `Author` e `Description` «di esempio»: riscrivili (autore Easy Media, descrizione «Tema del sito di <Nome attività>»).

`theme.json` (si somma a quello del padre: scrivi solo quello che cambia):
```json
{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 3,
  "settings": {
    "color": { "palette": [ { "slug": "<slug del padre>", "name": "…", "color": "#……" } ] },
    "typography": {
      "fontFamilies": [
        { "slug": "<slug del padre>", "name": "…", "fontFamily": "\"…\", serif",
          "fontFace": [ { "fontFamily": "…", "fontWeight": "400 700", "fontStyle": "normal",
                          "src": [ "file:./assets/fonts/<file>.woff2" ] } ] }
      ]
    }
  },
  "styles": { }
}
```
Gli slug di colori e caratteri sono quelli del padre (`tema-base/LEGGIMI.md`), così pattern e copertura prendono lo stile del cliente senza toccarli.

Caratteri in locale: scarica i file woff2 da Google Fonts in `tema/assets/fonts/` (il CSS di `https://fonts.googleapis.com/css2?family=<Nome>:wght@400;700&display=swap`, chiesto con un user agent di browser, elenca i file woff2). Solo i pesi usati.

```
S bozza carica clienti/<cliente>/tema wp-content/themes/<cliente>
S bozza -- wp theme activate <cliente>
```

## Dati dell'attività
`clienti/<cliente>/attivita.json`, dal brief (niente segreti, resta in git):
```json
{
  "nome": "Trattoria Il Ponte",
  "indirizzo": { "via": "Via del Fosso 12", "cap": "55100", "citta": "Lucca", "provincia": "LU" },
  "telefono": "0583 000000",
  "whatsapp": "0583 000000",
  "email": "info@example.com",
  "orari": {
    "lun": { "stato": "aperto", "dalle1": "19:00", "alle1": "22:30" },
    "mar": { "stato": "chiuso" }
  },
  "gtm_id": "",
  "legale": {
    "ragione_sociale": "…", "piva": "…", "codice_fiscale": "…", "sede_legale": "…",
    "pec": "…", "email_privacy": "…", "rea": "…", "servizi_esterni": "…"
  }
}
```
Le chiavi seguono il modulo brief (orari: `lun`…`dom` con `stato`, `dalle1`, `alle1`, `dalle2`, `alle2`; legale: quelle di `legale` del brief). Se `tema-base/LEGGIMI.md` dice altro, vale quello.

Tre chiavi di `legale` il brief non le chiede, perché sono dell'agenzia: senza, privacy e cookie policy escono con `[DA CHIEDERE]`. Mettile sempre: `"gestore_sito": "Easy Media"`, `"hosting": "SiteGround"`, `"conservazione_richieste"`: il periodo scritto in `agenzia/listino.md` («Privacy dei siti»). Poi:
```
S bozza attivita                                   # scrive l'opzione officina_attivita
S leggi -- wp option get officina_attivita --format=json
```

## Pulizia e impostazioni
```
S leggi -- wp post list --post_type=post,page --fields=ID,post_title,post_status
S bozza -- wp post delete <ID dell'articolo d'esempio> <ID della pagina d'esempio> --force
S leggi -- wp plugin list --fields=name,status
S bozza -- wp plugin delete hello akismet          # solo quelli d'esempio, se ci sono
S bozza -- wp language core install it_IT --activate
S bozza -- wp option update timezone_string Europe/Rome
S bozza -- wp rewrite structure /%postname%/
S bozza -- wp option update blogname "<Nome attività>"   # l'intestazione mostra il nome del sito: un WordPress nuovo dice «Il mio sito»
S bozza -- wp option update blogdescription ""
```
I plugin di SiteGround (Optimizer, Security) restano.

## Pagine
Ogni pagina in `clienti/<cliente>/pagine/<slug>.html`, in blocchi (`<!-- wp:… -->`), con i pattern del tema.
```
S bozza carica clienti/<cliente>/pagine tmp
S bozza -- wp post create ../officina-tmp/pagine/home.html --post_type=page --post_title=Home --post_name=home --post_status=publish --porcelain
S bozza -- wp post create ../officina-tmp/pagine/servizi.html --post_type=page --post_title=Servizi --post_name=servizi --post_status=publish --page_template=page-sezioni --porcelain
S bozza -- wp post update <ID> ../officina-tmp/pagine/home.html     # per riscriverla
S bozza -- wp option update show_on_front page
S bozza -- wp option update page_on_front <ID della home>
```
Le pagine interne che cominciano con la sezione `intestazione-pagina` (H1 nel contenuto) vanno con `--page_template=page-sezioni`: il modello normale stampa anche il titolo e le pagine avrebbero due H1. La home usa da sola `front-page`.

Le pagine si pubblicano anche con la copertura accesa: le vede solo chi ha il link di anteprima.

## Foto
Prima convertile in WebP (`tema-base/LEGGIMI.md`, «Foto in WebP») in `clienti/<cliente>/materiali/web/`, che resta fuori da git come tutta `materiali/`, e carica solo quella cartella: gli originali pesano decine di MB. Con `cwebp` il lato lungo si fissa così: `-resize 1600 0` per le orizzontali, `-resize 0 1600` per le verticali.
```
S bozza carica clienti/<cliente>/materiali/web tmp
S bozza -- wp media import ../officina-tmp/web/foto-locale-01.webp --title="Sala principale" --alt="Sala con tavoli in legno e luce dalle vetrate" --porcelain
S bozza -- wp option update site_logo <ID del logo>
S bozza -- wp option update site_icon <ID dell'icona>
```
Una foto per comando, ognuna con il suo testo alternativo. Le foto oltre i 2560 px le riduce WordPress.

## Pagine legali
```
S bozza attivita                                   # con «legale» compilato
S bozza -- wp officina pagine-legali               # Privacy policy e Cookie policy dal modello del tema
S bozza -- wp officina pagine-legali --sovrascrivi # per riscriverle dopo un cambio dei dati
```
Il testo segue il sito: con Tag Manager parla di statistiche, pubblicità e banner; senza, di soli cookie tecnici (e della mappa, se c'è in `servizi_esterni`). Se il `gtm_id` arriva o cambia dopo, rifai le pagine con `--sovrascrivi`.

## Modulo
```
S bozza -- wp plugin install contact-form-7 flamingo --activate
S bozza -- wp language plugin install contact-form-7 it_IT   # prima del modulo: i messaggi di conferma si salvano nella lingua che c'è
S bozza -- wp language plugin install flamingo it_IT         # un plugin per comando: con due nomi WP-CLI prende il secondo per una lingua (verificato il 2026-12-04)
S bozza -- wp officina modulo                      # modulo standard del tema, shortcode [officina_modulo]
```
Il modulo standard prende destinatario e dati da `officina_attivita`. Solo se il brief chiede campi diversi, un modulo su misura: scrivi i campi in `clienti/<cliente>/modulo.txt` con la sintassi di Contact Form 7, con il consenso:
`[acceptance privacy] Ho letto l'<a href="/privacy-policy/">informativa privacy</a> [/acceptance]`. Poi:
```
S bozza carica clienti/<cliente>/modulo.txt tmp
S bozza -- wp eval '$f = WPCF7_ContactForm::get_template(array("title" => "Contatti")); $p = $f->get_properties(); $p["form"] = file_get_contents("../officina-tmp/modulo.txt"); $p["mail"]["recipient"] = "<email delle richieste>"; $p["mail"]["subject"] = "Richiesta dal sito"; $f->set_properties($p); echo $f->save();'
```
Stampa l'ID del modulo: va nella sezione contatti con lo shortcode `[contact-form-7 id="<ID>"]` o con il blocco del tema. Mittente delle email: un indirizzo del dominio del sito (es. `sito@<dominio>`). Partono dal server di SiteGround, che con i DNS da loro firma già SPF e DKIM: nessun plugin SMTP. Da verificare al primo uso: l'email arriva e non finisce nello spam.

## Yoast
```
S bozza -- wp plugin install wordpress-seo --activate
S bozza -- wp option patch update wpseo_titles company_or_person company
S bozza -- wp option patch update wpseo_titles company_name "<Nome attività>"
S bozza -- wp option patch update wpseo_titles disable-author true --format=json
S bozza -- wp option patch update wpseo_titles disable-date true --format=json
```
Chiavi da verificare al primo uso con `S leggi -- wp option get wpseo_titles --format=json | head -c 800`. La mappa del sito di Yoast è `/sitemap_index.xml`. Titoli e descrizioni: li cura l'agenzia.

## Cache
```
S bozza -- wp cache flush
S bozza -- wp sg purge                             # con SiteGround Optimizer, da verificare
```

## Sul sito pubblicato
Gli stessi comandi con `online` al posto di `bozza`. Ogni chiamata `online` fa prima il backup (o usa quello di meno di 30 minuti) e chiede conferma alla persona: raggruppa le modifiche e controlla dopo (`S esterno`, la pagina toccata nel browser, il modulo se l'hai toccato).
