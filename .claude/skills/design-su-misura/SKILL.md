---
name: design-su-misura
description: Propone 2-3 direzioni di stile per un sito vetrina, diverse tra loro e da quelle già usate dall'agenzia, partendo da brief, foto vere e concorrenti; le mostra come anteprime e registra la scelta. Si usa su richiesta, quando la direzione unica di crea-sito non basta. Usala con «fammi vedere delle alternative», «rifacciamo la grafica», «non mi piace lo stile».
---

# Design su misura

Obiettivo: un sito che sembri pensato da un designer per quel cliente, non generato. Di solito la direzione la sceglie `crea-sito` (fase 1); questa procedura serve quando la persona o il cliente vogliono scegliere tra più idee, o rifare la grafica di un sito esistente.

## Prima di proporre
1. Leggi `brief.md` e `note.md` del cliente e guarda le foto in `materiali/`, piccole: colori dominanti, luce, ambienti, persone.
2. Apri due o tre siti dei concorrenti e quelli che piacciono al cliente, leggendo il testo prima degli screenshot. Annota cosa fanno tutti nel settore (da non ripetere) e cosa funziona.
3. Leggi `agenzia/registro-stili.md` e `.claude/skills/no-ai-design-slop/SKILL.md`: le sue regole valgono sempre.
4. Scegli 1-2 playbook dalla tabella e leggili.

## Le direzioni
2 o 3 direzioni **davvero diverse** (non tre varianti dello stesso sito). Per ognuna:
- un nome e l'idea in una frase legata al cliente («la bottega vista da vicino», non «moderno e pulito»);
- coppia di caratteri da Google Fonts;
- palette di 4-5 colori, presi anche da foto e logo;
- struttura della home: ordine delle sezioni;
- un dettaglio distintivo (fotografia a tutta pagina, servizi numerati, cornici sottili, titoli grandi in serif…);
- cosa evita di proposito.

Per ogni direzione un'anteprima HTML statica (prima schermata e una sezione, con le foto vere) in `clienti/<cliente>/design/`, da aprire nel browser. Le anteprime servono a scegliere: non sono il sito.

## Scelta
Sceglie la persona, da sola o con il cliente. Poi:
1. scrivi la direzione scelta in `note.md`, sezione «Stile scelto»;
2. aggiungi o correggi la riga in `agenzia/registro-stili.md`;
3. sito ancora da costruire: si continua con `crea-sito`; sito già costruito: `costruisci-sito` applica lo stile nuovo al tema figlio.

## Playbook di riferimento
| Attività | Playbook |
|---|---|
| saloni, estetica, benessere, studi medici, ospitalità | `editorial-service-booking` |
| attività che vivono di foto: ristoranti, artigiani, immobili | `image-first-grid-layout` |
| studi professionali, consulenti, imprese | `agency-grid-layout-minimal`, `nested-container-clean-agency` |
| toni caldi e quieti | `clean-minimal-beige-light-mode` |

Dettagli: `beautiful-shadows`, `number-details`, `animation-on-scroll`, `staggered-word-reveal` (animazioni leggere, mai sui testi lunghi). Per descrivere bene una sezione: `design-first-ui-prompting`. Revisione finale: `audit-ai-design-slop`.

I playbook mostrano esempi in HTML e Tailwind: prendi composizione, tipografia, spaziature e ritmo. Nel sito si traducono in `theme.json` e CSS del tema figlio, senza Tailwind.

## Regole
- Prima il telefono: la direzione deve funzionare su uno schermo stretto.
- Nessuna combinazione già nel registro degli stili.
- Niente foto di repertorio generiche nella prima schermata.
