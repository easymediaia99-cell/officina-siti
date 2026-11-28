---
name: controllo-qualita
description: Controlla un sito prima di mostrarlo al cliente o di pubblicarlo, e dopo i cambi grandi — telefono e computer, velocità, moduli, eventi di tracciamento, cookie e consenso, SEO tecnica, testi, design, copertura e indicizzazione — e salva l'esito. Un punto rosso blocca la pubblicazione. Usala con «controllo qualità», «è pronto?», «controlla il sito».
---

# Controllo qualità

Sul sito coperto si controlla con il link di anteprima (`bash strumenti/sito.sh <cliente> leggi -- wp officina anteprima`); sul sito pubblicato dal sito vero. Ogni punto ha un esito: ✅ passa, ⚠️ da sistemare ma non blocca, ❌ blocca la pubblicazione.

Si parte dai controlli del tema, che coprono in un colpo dati dell'attività, copertura e indicizzazione, dati strutturati, H1, `[DA CHIEDERE]`, testi alternativi, modulo, pagine legali e Tag Manager: `bash strumenti/sito.sh <cliente> leggi -- wp officina controlla` (dopo la pubblicazione con `--pubblicazione`). Poi i punti che chiedono il browser o uno sguardo.

| # | Punto | Come |
|---|---|---|
| 1 | Telefono e computer | nel browser a 375 px e a 1440 px: niente elementi tagliati o sovrapposti, testo leggibile, pulsanti facili da toccare |
| 2 | Velocità | PageSpeed Insights su mobile, sull'indirizzo con il codice di anteprima finché il sito è coperto: prestazioni ≥ 90, accessibilità ≥ 95, buone pratiche ≥ 95, SEO ≥ 95 (con la copertura il punteggio SEO risente del `noindex`: lì vale ⚠️, non ❌). Sotto le soglie: ❌ |
| 3 | Immagini | peso ragionevole, misure giuste, testo alternativo su tutte |
| 4 | Modulo | invio di prova: la mail arriva al destinatario giusto, la richiesta compare in Flamingo, c'è il messaggio di conferma, il consenso privacy è obbligatorio |
| 5 | Eventi | modulo, telefono, WhatsApp, email mandano `modulo_inviato`, `clic_telefono`, `clic_whatsapp`, `clic_email` con i parametri di `tracciamento/LEGGIMI.md` (console del browser: `dataLayer`) |
| 6 | Contatti | numeri, indirizzo e orari uguali al brief e a `attivita.json`; link `tel:` e WhatsApp funzionano |
| 7 | Link | nessun link rotto, all'indirizzo provvisorio o con il codice di anteprima |
| 8 | SEO tecnica | un solo H1 per pagina; dati dell'attività validi (Rich Results Test); mappa del sito `/sitemap_index.xml` raggiungibile. Titoli e descrizioni di Yoast li cura l'agenzia: non si controllano qui |
| 9 | Cookie e consenso | senza ID di Tag Manager: nessun banner, e privacy e cookie policy parlano di soli cookie tecnici (niente statistiche, pubblicità o «Preferenze cookie»). Con Tag Manager: banner presente; prima della scelta nel `dataLayer` c'è il consenso predefinito negato (`ad_storage`, `ad_user_data`, `ad_personalization`, `analytics_storage`) e nessun tag parte; dopo la scelta `consenso_aggiornato`; privacy e cookie policy con i dati legali del brief, senza `[DA CHIEDERE]` |
| 10 | Testi | nessun `[DA CHIEDERE]`, nessun testo segnaposto, nessuna frase fatta, nessun dato inventato |
| 11 | Design | revisione con `.claude/skills/audit-ai-design-slop`; lo stile è quello registrato per il cliente in `note.md` |
| 12 | Copertura e indicizzazione | `bash strumenti/sito.sh <cliente> esterno` e `stato`. **Prima della pubblicazione**: da fuori si vede «presto online» con `noindex`; indicizzazione spenta. **Dopo**: copertura spenta, indicizzazione accesa, nessun `noindex` nella pagina né nelle intestazioni, `robots.txt` senza `Disallow: /`. Qualsiasi altra combinazione: ❌ |

## Esito
- Salva la tabella con gli esiti in `clienti/<cliente>/controlli/AAAA-MM-GG.md`.
- Con un ❌ il sito non si pubblica: elenca cosa correggere e con quale procedura.
- Prima della prima pubblicazione chiedi anche la revisione indipendente dell'agente `revisore-sito`.
- Riferimenti: `.claude/skills/core-web-vitals`, `accessibility`, `seo`.
