# Hosting — SiteGround di Easy Media

Lo leggono l'agente `gestore-hosting` e le procedure. **Niente password o token in questo file.** I punti segnati «da verificare» si confermano al collaudo e poi si tolgono.

## In breve
- Piano: SiteGround GoGeek (due piani da 100 GB).
- Un sito SiteGround per ogni cliente, direttamente sul suo dominio. Più il sito del modulo brief su `brief.easymedia-communication.it` e un sito per ogni bozza di trattativa aperta, su `<cliente>.easymedia-communication.it`.
- Pannello: Client Area (siti, domini, fatture) e, per ogni sito, Site Tools.
- SiteGround non ha un'interfaccia pubblica per creare i siti da fuori, né un server MCP: i passaggi del pannello li fa una persona. Tutto il resto via SSH e WP-CLI, sempre attraverso `strumenti/sito.sh`.

## SSH
- Ogni sito ha il suo utente SSH. Host, utente e porta si leggono in Site Tools → Devs → SSH Keys Manager → SSH Credentials (o nel menu della chiave). Porta: **18765**.
- Chiave: ogni persona ha la sua, `~/.ssh/officina_ed25519` sul suo computer, creata da `configura-computer`. Le chiavi pubbliche stanno in `agenzia/chiavi-ssh/` e si importano in ogni sito su cui la persona lavora (Site Tools → Devs → SSH Keys Manager → Import).
- Da verificare: se la «Multisite SFTP» di SiteGround (una chiave su più siti) vale anche per SSH. Se vale, la chiave si importa una volta sola.
- Percorsi: il sito sta in `~/www/<dominio>/public_html`. Accanto a `public_html` la guardia tiene `officina-backup/` (backup dell'agente) e `officina-tmp/` (file di passaggio), fuori dalla parte pubblica.
- Registro: una riga per sito in `agenzia/siti.txt`. La guardia legge da lì host, utente, porta e percorso: un sito nuovo funziona su tutti i computer appena scaricato il repository.

## WP-CLI
- Comando `wp`, dalla cartella `public_html`. Da verificare al primo collegamento: `bash strumenti/sito.sh <cliente> leggi -- wp --info`.
- Cache: dopo le modifiche `wp cache flush` e, con SiteGround Optimizer attivo, `wp sg purge` (da verificare).

## Creare il sito di un cliente (a mano, 5 minuti)
Prima: il dominio è a nome del cliente e punta a SiteGround (vedi «Domini e DNS»).
1. Client Area → **Websites** → **New Website**.
2. Dominio: quello del cliente (esistente o appena comprato). Per l'eccezione qui sotto: dominio temporaneo.
3. Applicazione: **WordPress**. Email di amministratore: quella dell'agenzia. La password la genera Site Tools e non serve annotarla: in WordPress si entra con l'accesso diretto di Site Tools (WordPress → Install & Manage), e l'agente lavora con la chiave SSH.
4. Niente extra a pagamento. Fine.
5. Site Tools del sito nuovo → **Devs → SSH Keys Manager → Import**: una chiave per ogni file in `agenzia/chiavi-ssh/` (nome della chiave = nome del file).
6. Nello stesso pannello, nel menu ⋮ di una delle chiavi → **Credenziali SSH** (*SSH Credentials*): la persona copia il riquadro (nome host e nome utente) e lo incolla a Claude così com'è. `gestore-hosting` aggiunge la riga in `agenzia/siti.txt` e prova il collegamento.

I nomi dei pulsanti possono cambiare: se non li trovi, cerca la voce più simile e dillo, così si corregge qui.

## Domini e DNS
- Il dominio è sempre a nome del cliente finale. Lo compra o lo rinnova una persona.
- Se il dominio è su un altro registrar: si cambiano **solo** il record A del dominio e quello di `www` verso l'IP del sito SiteGround (Site Tools → Dashboard, informazioni del sito). I nameserver restano dove sono, così la posta del cliente non si tocca.
- Prima di qualsiasi cambio l'agente salva i record attuali (A, AAAA, CNAME di www, MX, TXT, `_dmarc`) in `clienti/<cliente>/dns-AAAA-MM-GG.md`.
- Se il dominio usa già i DNS di SiteGround: Site Tools → Domain → DNS Zone. Mai cancellare record MX, SPF, DKIM o DMARC.

## HTTPS
Certificato Let's Encrypt automatico quando il dominio punta al sito. Se non parte: Site Tools → Security → SSL Manager. Poi Security → HTTPS Enforce acceso.

## Copertura e cache
- Il sito nasce coperto («presto online»): lo accende `crea-sito` con `wp officina copertura accendi`. Con la copertura accesa il tema manda intestazioni che tengono le pagine fuori dalla cache di SiteGround.
- Da verificare al collaudo: chi non ha il cookie di anteprima vede sempre la copertura e chi ce l'ha vede sempre il sito. Se la cache sbaglia, si spegne la cache dinamica (Site Tools → Speed → Caching) fino alla pubblicazione.

## Backup
- SiteGround fa un backup giornaliero (Site Tools → Security → Backups, ripristino dal pannello).
- L'agente fa il suo prima di ogni modifica a un sito pubblicato: database e `wp-content` senza `uploads`, in `officina-backup/`. Tiene gli ultimi 10; se ce n'è uno di meno di 30 minuti non ne rifà un altro.
- Ripristino dell'ultimo backup dell'agente: `bash strumenti/sito.sh <cliente> online ripristina <nome>` (database; con `--file` anche temi e plugin).

## Staging
Non si usa: il sito nasce coperto sul suo dominio. SiteGround ha uno strumento di staging, con limiti di copie e operazioni al giorno: resta fuori dal ciclo.

## Eccezione: cliente con un sito già online
1. Sito nuovo sul dominio temporaneo di SiteGround; riga in `siti.txt` con ambiente `provvisorio`. Si lavora coperti come sempre.
2. Alla pubblicazione la persona cambia il dominio principale: Client Area → Websites → menu ⋯ del sito → **Change Primary Domain**.
3. L'agente aggiorna la riga in `siti.txt` (il percorso può cambiare: si rilegge in Site Tools) e fa `wp search-replace` dal dominio temporaneo a quello vero, prima con `--dry-run`.
4. La persona cambia dal registrar il record A e `www` verso SiteGround, senza toccare la posta. L'agente controlla certificato e sito vero.

## Bozze di trattativa
Procedura `bozza-trattativa`. Una bozza è un sito come gli altri, coperto, su un sottodominio dell'agenzia: se il cliente compra, si porta sul suo dominio con l'eccezione qui sopra, senza rifare niente.
1. Client Area → **Websites** → **New Website** → dominio: sottodominio `<cliente>.easymedia-communication.it` (lo stesso nome della cartella del cliente). Non `easy-media.it`: le bozze stanno tutte su `easymedia-communication.it`, i cui DNS sono su SiteGround. Se il pannello chiede il record DNS del sottodominio, la persona aggiunge nei DNS di `easymedia-communication.it` un record A con nome `<cliente>` e l'IP del sito nuovo (Site Tools → Dashboard: cambia da server a server), senza toccare gli altri record.
2. Applicazione **WordPress**; email di amministratore: quella dell'agenzia, lara@easy-media.it, così le richieste arrivate dal modulo della bozza le vede il team. Poi, come per ogni sito, la persona importa le chiavi e incolla a Claude il riquadro delle credenziali SSH (passi 5-6 qui sopra); l'agente aggiunge la riga in `siti.txt` con ambiente `provvisorio`.
3. Alla vendita: «Eccezione: cliente con un sito già online», passi 2-4, dal sottodominio al dominio del cliente.
4. Trattativa persa: la persona cancella il sito (Client Area → Websites → menu ⋯ del sito → **Delete**), l'agente toglie la riga da `siti.txt`. Ogni bozza occupa spazio sul piano: quelle ferme si segnalano in `manutenzione`.
- Verificato con falegnameria-bianchi (2026-12-01) e pasticceria-nando (2026-12-03): New Website accetta un sottodominio di `easymedia-communication.it`. Il certificato può non partire da solo: per pasticceria-nando la persona ha installato Let's Encrypt da Security → SSL Manager e acceso HTTPS Enforce.
- Da verificare al collaudo: Change Primary Domain da quel sottodominio a un altro dominio; nome esatto della voce per cancellare un sito. Se New Website non accetta il sottodominio, ripiego: sito nuovo con il dominio temporaneo di SiteGround, poi Change Primary Domain alla vendita. Mai sottodomini creati dentro Site Tools di un altro sito: condividerebbero accessi e chiave SSH con quel sito.

## Cosa resta a mano
Creare e cancellare i siti; importare le chiavi; comprare e rinnovare domini; DNS al registrar; cambio del dominio principale; certificati che non partono; utenti, collaboratori, piano e fatture; ripristino dei backup giornalieri di SiteGround.

## Modulo brief
- Sito SiteGround a parte, senza WordPress, su `brief.easymedia-communication.it`: la chiave dell'officina non entra nel sito principale dell'agenzia.
- Riga in `siti.txt` con cliente `_brief` e ambiente `brief`. Sul server: `~/www/brief.easymedia-communication.it/public_html` (il modulo), `strumenti/` (`link.php`) e `dati/` (configurazione, link e brief dei clienti, fuori dalla parte pubblica).
- Si usa con `bash strumenti/brief.sh` (procedura `brief-cliente`); si installa una volta con `bash strumenti/brief.sh installa` (agente `gestore-hosting`, istruzioni in `brief/LEGGIMI.md`).
- Configurazione dell'agenzia: `brief/esempio-config.json`, che sul server diventa `dati/config.json`.
