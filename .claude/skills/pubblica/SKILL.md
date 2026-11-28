---
name: pubblica
description: Scopre il sito di un cliente sul suo dominio — spegne la copertura «presto online», accende l'indicizzazione, svuota la cache e controlla dal sito vero; nell'eccezione con il dominio temporaneo guida cambio del dominio principale, wp search-replace e DNS. Rifà da sola il controllo qualità se manca o è vecchio; pubblica solo senza punti rossi e con l'ok scritto della persona. Usala con «pubblichiamo», «mettiamo online», «andiamo live».
---

# Pubblica

## Condizioni (tutte)
1. In `clienti/<cliente>/controlli/` c'è un esito di oggi o di ieri senza ❌, senza modifiche al sito fatte dopo (guarda l'ultimo handoff), e per la prima pubblicazione anche la revisione di `revisore-sito`. Se manca o è vecchio, non mandare la persona a chiederlo: fallo tu (`controllo-qualita`, e `revisore-sito` se serve). Con un ❌ correggi quello che non chiede niente al cliente (`costruisci-sito`, dicendo alla persona cosa cambi) e ripeti il controllo; per quello che serve dal cliente fermati e prepara il messaggio da mandargli.
2. Lara ha scritto in chat l'ok a pubblicare.
3. Il dominio è intestato al cliente. Nel caso normale punta già al sito e l'HTTPS risponde (`bash strumenti/sito.sh <cliente> esterno`).
4. Per un sito nato da una bozza di trattativa: in `clienti/<cliente>/CLAUDE.md` la fase è «venduto» e in `note.md` la sezione «Da sistemare prima di pubblicare» è vuota (niente foto di repertorio o prese dal web, niente dati non confermati dal cliente).

Se manca la 2, la 3 o la 4, fermati e di' quale. Per la 4 prepara il messaggio per il cliente con quello che serve.

## Caso normale: sito sul dominio del cliente
I comandi di scrittura passano da `online`: la guardia fa il backup e l'app chiede conferma.
1. `bash strumenti/sito.sh <cliente> online -- wp officina copertura spegni`: spegne la copertura e accende l'indicizzazione (`blog_public` = 1).
2. `bash strumenti/sito.sh <cliente> online -- wp cache flush`, poi `wp sg purge` se c'è SiteGround Optimizer.
3. `bash strumenti/sito.sh <cliente> leggi -- wp officina controlla --pubblicazione`: nessun punto rosso.
4. **Controllo dal sito vero**, senza cookie di anteprima: `bash strumenti/sito.sh <cliente> esterno` deve dire HTTPS valido, copertura non vista, nessun `noindex`, `robots.txt` aperto, mappa del sito raggiungibile, Tag Manager e consenso predefinito presenti (se c'è l'ID GTM). Poi nel browser: home su telefono, invio del modulo, banner dei cookie, eventi nel `dataLayer`.
5. Se un controllo non passa e non si sistema in pochi minuti: riaccendi la copertura (`online -- wp officina copertura accendi`) e dillo alla persona.

## Eccezione: sito sul dominio temporaneo (`provvisorio` in `siti.txt`)
Vale per il cliente che aveva già un sito online e per le bozze di trattativa vendute, che stanno su un sottodominio dell'agenzia.
1. Salva i DNS del dominio (agente `gestore-hosting`) e annota l'indirizzo temporaneo: `bash strumenti/sito.sh <cliente> leggi -- wp option get home`.
2. La persona cambia il dominio principale: Client Area → Websites → menu ⋯ del sito → Change Primary Domain → il dominio del cliente. Aspetta che ti dica che ha finito.
3. Rileggi host, utente e percorso in Site Tools e aggiorna la riga in `agenzia/siti.txt` con ambiente `sito`. Prova con `stato`.
4. `bash strumenti/sito.sh <cliente> leggi -- wp search-replace '<indirizzo temporaneo>' 'https://<dominio>' --all-tables --precise --dry-run`, mostra quante sostituzioni, poi lo stesso comando con `online` e senza `--dry-run`.
5. La persona cambia dal registrar il record A del dominio e quello di `www` verso l'IP del sito (Site Tools → Dashboard). Nameserver e posta non si toccano.
6. Quando il dominio risponde e il certificato c'è (Site Tools → Security → SSL Manager, se non parte da solo): passi 1-5 del caso normale.

## Dopo
1. Cosa resta alla persona, con i passaggi: mappa del sito `https://<dominio>/sitemap_index.xml` in Search Console del cliente; verifica del tracciamento nell'anteprima di Tag Manager, accettando e rifiutando i cookie; collegamento della scheda Google al sito; titoli e descrizioni in Yoast.
2. Modulo brief: «Chiudere» di `brief-cliente`.
3. Aggiorna `note.md` (data e URL di pubblicazione), lo stato in `clienti/<cliente>/CLAUDE.md` e, se c'era, `cantiere.md`. Per una bozza di trattativa anche la riga in `agenzia/trattative.md` (esito «pubblicata»).
4. Bozza di messaggio per il cliente, che manda la persona: il link al sito, cosa può cambiare da solo dall'editor (testi e foto) e come, a chi scrivere per il resto.

## Non fare
- Non pubblicare con un punto rosso aperto, nemmeno se è «una cosa piccola».
- Non cancellare record DNS esistenti (posta del cliente!) e non cambiarli tu: li cambia la persona.
- Non lasciare il sito a metà: o è pubblicato e controllato, o la copertura torna accesa.
