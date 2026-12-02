"""Genera le pagine di Easy Media in blocchi (clienti/easy-media/pagine/*.html).
Si lancia con: python3 -I clienti/easy-media/pagine/genera.py
I testi stanno qui; i blocchi escono uguali per tutte le pagine."""
import json, os, html as H

QUI = os.path.dirname(os.path.abspath(__file__))
U = "https://demo.easymedia-communication.it/wp-content/uploads/2026/12/"
FOTO = {
    6: ("foto-uffici-01.webp", "L'ingresso degli uffici di Easy Media a Orvieto Scalo"),
    7: ("foto-uffici-02.webp", "La sala d'attesa degli uffici di Easy Media"),
    8: ("foto-uffici-03.webp", "Una scrivania degli uffici di Easy Media"),
    9: ("foto-uffici-04.webp", "L'open space degli uffici di Easy Media"),
}


def j(d):
    return json.dumps(d, ensure_ascii=False, separators=(",", ":"))


def sez(cls, *inner, anchor=None, chiara=False, top="60", bottom="60", tag="section"):
    classi = cls + (" em-chiara" if chiara else "")
    a = {"tagName": tag, "align": "full"}
    if anchor:
        a["anchor"] = anchor
    a.update({"className": classi, "style": {"spacing": {"padding": {"top": f"var:preset|spacing|{top}", "bottom": f"var:preset|spacing|{bottom}"}}},
              "layout": {"type": "constrained", "contentSize": "1200px"}})
    idattr = f' id="{anchor}"' if anchor else ""
    return (f"<!-- wp:group {j(a)} -->\n<{tag}{idattr} class=\"wp-block-group alignfull {classi}\" style=\"padding-top:var(--wp--preset--spacing--{top});padding-bottom:var(--wp--preset--spacing--{bottom})\">"
            + "\n\n".join(inner) + f"</{tag}>\n<!-- /wp:group -->")


def grp(cls, *inner):
    a = {"className": cls, "layout": {"type": "default"}}
    return f"<!-- wp:group {j(a)} -->\n<div class=\"wp-block-group {cls}\">" + "\n\n".join(inner) + "</div>\n<!-- /wp:group -->"


def occ(t):
    return p(t, "em-occhiello")


def p(t, cls=None):
    if cls:
        return f"<!-- wp:paragraph {j({'className': cls})} -->\n<p class=\"{cls}\">{t}</p>\n<!-- /wp:paragraph -->"
    return f"<!-- wp:paragraph -->\n<p>{t}</p>\n<!-- /wp:paragraph -->"


def h(t, livello=2, size=None, cls=None):
    a = {}
    if livello != 2:
        a["level"] = livello
    c = "wp-block-heading"
    if cls:
        a["className"] = cls
        c += " " + cls
    if size:
        a["fontSize"] = size
        c += f" has-{size}-font-size"
    aa = (" " + j(a)) if a else ""
    return f"<!-- wp:heading{aa} -->\n<h{livello} class=\"{c}\">{t}</h{livello}>\n<!-- /wp:heading -->"


def bottoni(*b):
    out = []
    for etichetta, href, *resto in b:
        outline = bool(resto and resto[0])
        a = " " + j({"className": "is-style-outline"}) if outline else ""
        c = "wp-block-button is-style-outline" if outline else "wp-block-button"
        out.append(f"<!-- wp:button{a} -->\n<div class=\"{c}\"><a class=\"wp-block-button__link wp-element-button\" href=\"{href}\">{etichetta}</a></div>\n<!-- /wp:button -->")
    st = {"style": {"spacing": {"margin": {"top": "var:preset|spacing|40"}}}}
    return f"<!-- wp:buttons {j(st)} -->\n<div class=\"wp-block-buttons\" style=\"margin-top:var(--wp--preset--spacing--40)\">" + "\n\n".join(out) + "</div>\n<!-- /wp:buttons -->"


def colonne(*cols, cls=None, centro=False):
    a = {"style": {"spacing": {"blockGap": {"left": "var:preset|spacing|50"}}}}
    c = "wp-block-columns"
    if centro:
        a["verticalAlignment"] = "center"
        c += " are-vertically-aligned-center"
    if cls:
        a["className"] = cls
        c += " " + cls
    out = []
    for larg, *inner in cols:
        ca = {"width": larg}
        cc = "wp-block-column"
        if centro:
            ca = {"verticalAlignment": "center", "width": larg}
            cc += " is-vertically-aligned-center"
        out.append(f"<!-- wp:column {j(ca)} -->\n<div class=\"{cc}\" style=\"flex-basis:{larg}\">" + "\n\n".join(inner) + "</div>\n<!-- /wp:column -->")
    return f"<!-- wp:columns {j(a)} -->\n<div class=\"{c}\">" + "\n\n".join(out) + "</div>\n<!-- /wp:columns -->"


def raw(x):
    return f"<!-- wp:html -->\n{x}\n<!-- /wp:html -->"


def sc(x):
    return f"<!-- wp:shortcode -->\n{x}\n<!-- /wp:shortcode -->"


def fascia(fid):
    f, alt = FOTO[fid]
    a = {"id": fid, "sizeSlug": "full", "linkDestination": "none", "align": "full", "className": "em-fascia-foto"}
    return f"<!-- wp:image {j(a)} -->\n<figure class=\"wp-block-image alignfull size-full em-fascia-foto\"><img src=\"{U}{f}\" alt=\"{H.escape(alt)}\" class=\"wp-image-{fid}\"/></figure>\n<!-- /wp:image -->"


def intestazione(occhiello, titolo, intro, *extra):
    return sez("sezione-intestazione-pagina", occ(occhiello), h(titolo, 1), p(intro, "officina-introduzione"), *extra, top="50", bottom="60")


def invito(titolo="Parliamo del <span class=\"em-accento\">tuo progetto.</span>", testo="Raccontaci in poche righe cosa vuoi ottenere. Ti rispondiamo noi per capire da dove partire."):
    return sez("sezione-invito em-invito", occ("Contatti"), h(titolo), p(testo), bottoni(("Parliamo del tuo progetto", "/contatti/")))


def blocco(numero, titolo, *inner):
    return colonne(("34%", occ(numero), h(titolo)), ("66%", *inner), cls="em-caso-blocco")


def passi(*righe):
    li = "".join(f"<li><strong>{t}</strong><span>{d}</span></li>" for t, d in righe)
    return raw(f"<ol class=\"em-passi-righe\">{li}</ol>")


# ---------- Servizi e progetti: dati comuni ----------

SERVIZI = [
    ("digital-advertising", "Digital advertising", "Campagne Google Ads e Meta Ads costruite intorno a un risultato: richieste, vendite, prenotazioni."),
    ("social-media-content", "Social media content", "Contenuti per Instagram e Facebook pensati per il pubblico e pronti a diventare annunci."),
    ("ai-automazioni", "AI e automazioni", "Più idee da provare, varianti creative e risposte automatiche alle richieste."),
    ("landing-page-tracciamento", "Landing page e tracciamento", "La pagina dove arriva chi clicca, e gli strumenti per sapere cosa succede dopo."),
]

PROGETTI = {
    "bolsena-yachting": ("Bolsena Yachting", "E-commerce di kayak, nautica e pesca", "Prima il sito, poi le campagne: più kayak da pesca venduti online.", ["Google Ads", "Meta Ads", "Restyling e-commerce"]),
    "discopiu": ("Discopiù", "E-commerce di attrezzatura per dj e studi", "Vendite spostate da Amazon al proprio e-commerce con Google Shopping e Facebook.", ["Google Shopping", "Facebook Ads", "E-commerce"]),
    "mente-autism": ("Mente Autism", "Dispositivo medico per l'autismo", "Campagne mostrate solo a neurologi, pediatri e cliniche specializzate.", ["Meta Ads", "Google Ads", "Pubblico di specialisti"]),
}


def pannello(slug, grande=False):
    nome, _, _, canali = PROGETTI[slug]
    li = "".join(f"<li>{c}</li>" for c in canali)
    g = " em-pannello--grande" if grande else ""
    return f"<div class=\"em-pannello{g}\" aria-hidden=\"true\"><span class=\"em-pannello__nome\">{nome}</span><ul class=\"em-pannello__canali\">{li}</ul></div>"


def card(slug):
    nome, settore, riga, _ = PROGETTI[slug]
    return (f"<li><a class=\"em-card\" href=\"/progetti/{slug}/\">{pannello(slug)}"
            f"<span class=\"em-card__nome\">{nome}</span><span class=\"em-card__settore\">{settore}</span>"
            f"<span class=\"em-card__riga\">{riga}</span></a></li>")


def schede():
    li = "".join(
        f"<li><a href=\"/servizi/{s}/\"><span class=\"em-schede__numero\">0{i}</span><span class=\"em-schede__titolo\">{t}</span>"
        f"<span class=\"em-schede__testo\">{d}</span><span class=\"em-schede__vai\">Scopri il servizio</span></a></li>"
        for i, (s, t, d) in enumerate(SERVIZI, 1))
    return raw(f"<ul class=\"em-schede\">{li}</ul>")


def progetto_collegato(slug, testo):
    nome = PROGETTI[slug][0]
    return sez("sezione-progetto-collegato", colonne(
        ("55%", raw(f"<a class=\"em-card\" href=\"/progetti/{slug}/\" aria-label=\"{nome}: leggi il progetto\">{pannello(slug)}</a>")),
        ("45%", occ("Un progetto"), h(nome, size="molto-grande"), p(testo), p(f"<a href=\"/progetti/{slug}/\">Leggi il progetto →</a>", "em-link-freccia")),
        centro=True))


# ---------- Home ----------

home = "\n\n".join([
    sez("sezione-prima-schermata em-apertura",
        colonne(("54%", occ("Social · Advertising · AI · Orvieto Scalo, dal 1997"),
                 h("Strategia, social e <span class=\"em-accento\">AI</span> per il tuo marketing.", 1),
                 p("Creiamo contenuti, li testiamo in campagna e usiamo i dati per capire su quali idee investire.", "officina-introduzione"),
                 bottoni(("Parliamo del tuo progetto", "/contatti/"), ("Esplora i progetti", "/progetti/", True))),
                ("46%", "<!-- wp:pattern {\"slug\":\"easy-media/percorso\"} /-->"), centro=True),
        top="50", bottom="60"),
    sez("sezione-servizi",
        colonne(("50%", occ("Servizi"), h("Quattro servizi.<br>Un solo percorso.", size="molto-grande")),
                ("50%", p("Creiamo contenuti per i social e li mettiamo alla prova nelle campagne. I risultati ci dicono quali idee sviluppare e dove investire. Contenuti, annunci e pagine li fa la stessa squadra, così ogni pezzo è pensato per il successivo."),
                 p("<a href=\"/servizi/\">Trova il servizio per il tuo obiettivo →</a>", "em-link-freccia"))),
        schede()),
    fascia(9),
    sez("sezione-metodo",
        colonne(("40%", occ("Metodo"), h("Si crea.<br>Si prova.<br>Si investe.", size="molto-grande"),
                 p("L'AI entra in due punti precisi: per sviluppare più idee e varianti, e per automatizzare le risposte. Il resto lo decidono le persone, guardando i dati."),
                 p("<a href=\"/agenzia/#metodo\">Il metodo per intero →</a>", "em-link-freccia")),
                ("60%", passi(("Obiettivo", "Partiamo da cosa vuoi ottenere e da quanto vuoi investire."),
                              ("Creatività", "Video, grafiche e testi. Con l'AI esploriamo più idee e prepariamo più varianti."),
                              ("Test in campagna", "Le varianti vanno online insieme, collegate a una landing o a un modulo."),
                              ("Investimento", "Il budget si sposta su quello che porta contatti e vendite.")))),
        chiara=True),
    sez("sezione-richiamo-progetti",
        occ("Progetti"),
        h("E-commerce, turismo, medicale.<br>Ogni lavoro con il suo obiettivo.", size="molto-grande", cls="em-titolo-due-righe"),
        p("<a href=\"/progetti/\">Esplora i progetti</a>", "em-richiamo")),
    invito(),
])

# ---------- Servizi (panoramica) ----------

obiettivi = [
    ("Ti servono richieste o vendite, e presto", "digital-advertising", "Digital advertising"),
    ("Sui social pubblichi poco, o senza un piano", "social-media-content", "Social media content"),
    ("Vuoi provare più idee e rispondere prima a chi ti scrive", "ai-automazioni", "AI e automazioni"),
    ("Le campagne portano clic, ma pochi contatti", "landing-page-tracciamento", "Landing page e tracciamento"),
]
lista_obiettivi = "".join(
    f"<li><a href=\"/servizi/{s}/\"><span class=\"em-obiettivi__se\">{o}</span><span class=\"em-obiettivi__servizio\">{t}</span><span class=\"em-obiettivi__freccia\" aria-hidden=\"true\">→</span></a></li>"
    for o, s, t in obiettivi)

servizi = "\n\n".join([
    intestazione("Servizi", "Parti dal tuo obiettivo.", "Quattro servizi che lavorano insieme. Scegli la situazione più vicina alla tua: se serve anche il resto, te lo diciamo noi."),
    sez("sezione-obiettivi", occ("Da dove parti?"), raw(f"<ul class=\"em-obiettivi\">{lista_obiettivi}</ul>"), top="30"),
    sez("sezione-servizi", schede(), chiara=False, top="30"),
    sez("sezione-altro",
        colonne(("40%", occ("Facciamo anche"), h("Reputazione e siti.")),
                ("60%", p("<strong>Reputazione online.</strong> Raccolta delle recensioni e cura della presenza su Google, per farti scegliere da chi ti cerca."),
                 p("<strong>Siti web ed e-commerce.</strong> Siti per aziende e attività, e negozi online da collegare alle campagne."))),
        chiara=True),
    invito(),
])

# ---------- Pagine dei servizi ----------

def pagina_servizio(n, slug, titolo, intro, problema, come, ricevi, misura, foto, collegato=None):
    parti = [
        intestazione(f"<a href=\"/servizi/\">Servizi</a> · 0{n}", titolo, intro),
        sez("sezione-servizio", blocco("Il problema", "Da dove si parte", p(problema)),
            blocco("Il lavoro", "Come si svolge", passi(*come)),
            blocco("Per te", "Cosa ricevi", p(ricevi)),
            blocco("La misura", "Come si vede l'esito", p(misura)), chiara=True),
        fascia(foto),
    ]
    if collegato:
        parti.append(progetto_collegato(*collegato))
    parti.append(invito())
    return "\n\n".join(parti)


pagine_servizi = {
    "digital-advertising": pagina_servizio(
        1, "digital-advertising", "Digital advertising.",
        "Campagne Google Ads e Meta Ads costruite intorno a un risultato preciso: richieste, vendite, prenotazioni.",
        "Si spende in pubblicità senza sapere cosa rende. Gli annunci arrivano a persone che non compreranno, e il budget resta diviso in parti uguali tra idee che non valgono uguale.",
        [("Obiettivo e pubblico", "Stabiliamo cosa conta come risultato e a chi parlare: chi cerca su Google, chi scorre Instagram e Facebook."),
         ("Struttura delle campagne", "Ricerca, Shopping, Display e campagne Meta, scelte in base al prodotto e al mercato, anche estero."),
         ("Varianti in test", "Più annunci per ogni campagna, per capire presto quali funzionano."),
         ("Ottimizzazione", "Il budget passa alle campagne che portano risultati; le altre si fermano.")],
        "Le campagne impostate e gestite sui tuoi account pubblicitari, le creatività degli annunci, un resoconto periodico con spesa, risultati e prossime mosse.",
        "Contiamo le azioni che contano per te: richieste dal modulo, chiamate, acquisti. Per ciascuna guardiamo quanto costa e da quale campagna arriva.",
        8, ("discopiu", "Google Shopping e Facebook per portare i clienti dal marketplace al sito del negozio.")),
    "social-media-content": pagina_servizio(
        2, "social-media-content", "Social media content.",
        "Contenuti per Instagram e Facebook pensati per il tuo pubblico e pronti a diventare annunci.",
        "Profili aggiornati a fatica, post che non portano a niente, contenuti che non si possono usare nelle campagne.",
        [("Piano editoriale", "Temi, formati e calendario, decisi a partire dai tuoi obiettivi."),
         ("Produzione", "Reel, storie, grafiche e testi. Le proposte visive le coordina la nostra art director."),
         ("Pubblicazione e gestione", "Pubblichiamo e seguiamo i profili, con te che approvi prima."),
         ("Dai social alle campagne", "I contenuti che funzionano meglio diventano annunci.")],
        "Un piano editoriale, i contenuti da approvare prima della pubblicazione, la gestione dei profili e un resoconto su cosa ha funzionato.",
        "Guardiamo le azioni che portano un passo più vicino a un cliente: visite al sito, messaggi, richieste. Like e follower da soli non bastano.",
        7),
    "ai-automazioni": pagina_servizio(
        3, "ai-automazioni", "AI e automazioni.",
        "Usiamo l'intelligenza artificiale dove fa provare più idee o fa risparmiare tempo. Le scelte restano alle persone.",
        "Si testano poche idee perché produrle costa, e le richieste aspettano ore prima di una risposta.",
        [("Ideazione", "Partiamo da obiettivo e pubblico e usiamo l'AI per esplorare più spunti, che il team valuta e sceglie."),
         ("Varianti creative", "Da un'idea approvata, più versioni di titolo, testo e immagine da mettere a confronto."),
         ("Chatbot e automazioni", "Risposte automatiche ai primi messaggi e richieste passate subito a chi le segue."),
         ("Campagne", "Nelle campagne Google e Meta usiamo i nostri strumenti di AI, come il sistema T11, per migliorare i risultati.")],
        "Più varianti da testare per ogni campagna, chatbot e automazioni impostati e spiegati, e una descrizione chiara di cosa fa l'AI e cosa fanno le persone.",
        "Tempo di risposta alle richieste, numero di varianti messe alla prova e, soprattutto, i risultati delle campagne che le usano.",
        6, ("mente-autism", "Campagne per specialisti e visibilità nei motori di ricerca con i nostri strumenti di AI.")),
    "landing-page-tracciamento": pagina_servizio(
        4, "landing-page-tracciamento", "Landing page e tracciamento.",
        "La pagina dove arriva chi clicca su un annuncio, e gli strumenti per sapere cosa succede dopo.",
        "Gli annunci portano visite alla home, dove le persone si perdono. E nessuno sa dire quale campagna ha portato una richiesta.",
        [("Landing per l'annuncio", "Una pagina per ogni offerta, con lo stesso messaggio dell'annuncio e un solo invito."),
         ("Modulo e contatti", "Modulo breve, chiamata o messaggio, collegati a chi risponde."),
         ("Tracciamento", "Le azioni importanti misurate con Google Tag Manager e Analytics, nel rispetto del consenso dei visitatori."),
         ("Comportamento", "Registrazioni delle sessioni e mappe di calore per vedere dove le persone si fermano.")],
        "La landing online, il modulo collegato, il tracciamento impostato e un primo resoconto su cosa migliorare.",
        "Quante visite diventano contatti, per ogni campagna e per ogni pagina.",
        9, ("bolsena-yachting", "Prima di investire in pubblicità abbiamo tolto gli ostacoli nel percorso d'acquisto dell'e-commerce.")),
}

# ---------- Progetti ----------

progetti = "\n\n".join([
    intestazione("Portfolio", "Progetti", "Advertising, contenuti e siti per aziende in Italia e all'estero. Per ogni lavoro: l'obiettivo di partenza, la scelta che abbiamo fatto e cosa è cambiato."),
    sez("sezione-griglia-progetti", raw("<ul class=\"em-griglia-progetti\">" + "".join(card(s) for s in PROGETTI) + "</ul>"), top="30"),
    invito("Il prossimo <span class=\"em-accento\">progetto?</span>"),
])

# ---------- Case study ----------

def caso(slug, sintesi, servizi_txt, contesto, scelta, risultati, servizio):
    nome, settore, _, _ = PROGETTI[slug]
    s_slug, s_nome = servizio
    return "\n\n".join([
        sez("sezione-intestazione-pagina em-caso-apertura",
            occ(f"<a href=\"/progetti/\">Progetti</a> · {settore}"), h(nome, 1), p(sintesi, "officina-introduzione"),
            colonne(("64%", raw(pannello(slug, grande=True))),
                    ("36%", p(f"<span class=\"em-voce__nome\">Cliente</span>{nome}", "em-voce"),
                     p(f"<span class=\"em-voce__nome\">Settore</span>{settore}", "em-voce"),
                     p(f"<span class=\"em-voce__nome\">Servizi</span>{servizi_txt}", "em-voce"),
                     p("<span class=\"em-voce__nome\">Periodo</span>[DA CHIEDERE]", "em-voce")),
                    cls="em-caso-testa"),
            top="50", bottom="50"),
        sez("sezione-caso", blocco("01 · Contesto", "Il punto di partenza", *[p(x) for x in contesto]),
            blocco("02 · Scelta", "Cosa abbiamo deciso, e perché", *[p(x) for x in scelta]), chiara=True),
        sez("sezione-materiali", occ("03 · Materiali"), h("Reel, annunci, landing"),
            raw("<div class=\"em-materiali\">"
                "<figure class=\"em-slot em-slot--reel\"><span class=\"em-slot__vuoto\">Reel verticale<br>in attesa del materiale</span><figcaption>Reel</figcaption></figure>"
                "<figure class=\"em-slot em-slot--annuncio\"><span class=\"em-slot__vuoto\">Annuncio<br>in attesa del materiale</span><figcaption>Annuncio</figcaption></figure>"
                "<figure class=\"em-slot em-slot--landing\"><span class=\"em-slot__vuoto\">Landing o sito<br>in attesa del materiale</span><figcaption>Landing</figcaption></figure>"
                "</div>")),
        sez("sezione-risultati", blocco("04 · Risultati", "Cosa è cambiato", *[p(x) for x in risultati]), chiara=True),
        sez("sezione-invito em-invito", occ(f"Servizio collegato · <a href=\"/servizi/{s_slug}/\">{s_nome}</a>"),
            h("Hai un obiettivo <span class=\"em-accento\">simile?</span>"),
            bottoni(("Parliamo del tuo progetto", "/contatti/"), (s_nome, f"/servizi/{s_slug}/", True))),
    ])


casi = {
    "bolsena-yachting": caso(
        "bolsena-yachting",
        "Un e-commerce di kayak da pesca che voleva vendere di più online. Abbiamo sistemato il sito, poi lanciato campagne Google e Meta rivolte a chi pesca in kayak.",
        "Digital advertising, sito e percorso d'acquisto",
        ["Bolsena Yachting vende online kayak e attrezzatura per la nautica e la pesca, con una specializzazione nei kayak da pesca.",
         "L'obiettivo era migliorare le prestazioni dell'e-commerce, vendere più kayak da pesca e rafforzare la posizione sul mercato."],
        ["Prima di spendere in pubblicità abbiamo guardato il sito: i punti in cui il percorso d'acquisto si bloccava e le pagine lente. Lo abbiamo rifatto per convertire meglio. Mandare traffico su un sito che perde clienti avrebbe sprecato budget.",
         "Poi sono partite le campagne Google Ads e Meta Ads, concentrate sui kayak da pesca, con messaggi scritti per parlare direttamente agli appassionati."],
        ["Fatturato cresciuto di oltre 200.000 € e vendite di kayak da pesca aumentate del 24%. Periodo e base di confronto: [DA CHIEDERE].",
         "Bolsena Yachting è diventato il primo rivenditore in Europa di Hobie Kayak."],
        ("digital-advertising", "Digital advertising")),
    "discopiu": caso(
        "discopiu",
        "Un negozio storico per dj che vendeva soprattutto su Amazon, con margini bassi. Abbiamo portato i clienti sul suo e-commerce.",
        "Digital advertising",
        ["Discopiù è un marchio storico tra i dj italiani: sul suo e-commerce vende mixer, console, dischi, amplificatori e attrezzatura per studi professionali.",
         "Gran parte delle vendite passava da Amazon, che portava volumi ma abbassava gli utili. L'obiettivo era spostare le vendite sul sito del negozio."],
        ["Abbiamo puntato su Google Shopping, dove le persone confrontano i prodotti prima di comprare, e su Facebook, per raggiungere gli appassionati.",
         "Così chi cerca un mixer o una console arriva direttamente sul sito di Discopiù, invece che sulla scheda del marketplace."],
        ["Nel primo anno di collaborazione il fatturato è cresciuto del 63% rispetto all'anno precedente, mentre le vendite su Amazon sono diminuite. Anno: [DA CHIEDERE].",
         "Nello stesso periodo il sito ha avuto 250.000 utenti in più rispetto all'anno prima."],
        ("digital-advertising", "Digital advertising")),
    "mente-autism": caso(
        "mente-autism",
        "Un dispositivo per il supporto terapeutico dei bambini con autismo, da far conoscere a neurologi, pediatri e cliniche. Campagne mostrate solo agli specialisti.",
        "Digital advertising, AI per la visibilità sui motori di ricerca",
        ["Mente Autism è un dispositivo sviluppato da un'azienda di Malta per il supporto terapeutico dei bambini con disturbi dello spettro autistico.",
         "Serviva visibilità presso neurologi, pediatri, cliniche specializzate e studi medici: un pubblico piccolo e molto profilato, da raggiungere senza sprecare budget."],
        ["Campagne Meta Ads e Google Ads mostrate solo a specialisti del settore sanitario, con un linguaggio vicino a quello medico-scientifico.",
         "In parallelo abbiamo lavorato sulla visibilità nei motori di ricerca con i nostri strumenti di AI, per allargare il pubblico qualificato."],
        ["Più visibilità tra medici e professionisti sanitari, e più richieste qualificate da studi medici, ospedali e centri specializzati. Numeri e periodo: [DA CHIEDERE].",
         "In seguito il dispositivo è stato acquisito da Neurotech International."],
        ("ai-automazioni", "AI e automazioni")),
}

# ---------- Agenzia ----------

with open(os.path.join(QUI, "team-griglia.html")) as f:
    team = f.read().strip()

agenzia = "\n\n".join([
    intestazione("Agenzia", "Persone, metodo, strumenti.", "Easy Media lavora dal 1997 a Orvieto Scalo, con clienti in Italia e all'estero. Siamo una squadra di specialisti: advertising, contenuti, sviluppo e intelligenza artificiale."),
    fascia(9),
    sez("sezione-metodo",
        colonne(("40%", occ("Metodo"), h("Dal brief<br>al risultato.", size="molto-grande"),
                 p("Cinque passaggi, sempre gli stessi. Cambiano i canali e i materiali, non il modo di decidere.")),
                ("60%", passi(("Obiettivo e brief", "Un incontro per capire cosa vuoi ottenere, il pubblico, il budget e i vincoli. Ne esce un piano scritto."),
                              ("Ideazione", "Il team propone le idee. L'AI ci aiuta a esplorarne di più, ma a scegliere sono le persone."),
                              ("Produzione", "Video, grafiche, testi e landing, coordinati dalla nostra art director."),
                              ("Test", "Le idee vanno in campagna in più varianti, con budget contenuti."),
                              ("Ottimizzazione", "I risultati decidono dove investire: le varianti migliori crescono, le altre si fermano.")))),
        anchor="metodo", chiara=True),
    sez("sezione-decisioni",
        colonne(("40%", occ("Chi decide"), h("Le scelte<br>restano umane.", size="molto-grande")),
                ("60%", p("Le decisioni creative passano da Silvia, la nostra art director, che coordina l'immagine di ogni cliente e lavora direttamente alle proposte. Strategia digitale e testi li segue Francesco."),
                 p("Le campagne le gestiscono specialisti per piattaforma: Simone per Google Ads, Damiano per Facebook e Instagram. Leandro e Letizia sono il riferimento quotidiano dei clienti."),
                 p("Flavio si occupa di intelligenza artificiale, chatbot e automazioni: imposta gli strumenti e decide con il team dove servono. Quello che l'AI produce lo rivede sempre una persona prima di andare online.")))),
    sez("em-team sezione-team", occ("Il team"), h("Le persone.", size="molto-grande"), team, chiara=True),
    invito(),
])

# ---------- Contatti ----------

contatti = "\n\n".join([
    sez("sezione-intestazione-pagina sezione-contatti em-contatti",
        colonne(("45%", occ("Contatti"), h("Parliamo del tuo <span class=\"em-accento\">progetto.</span>", 1),
                 p("Raccontaci in poche righe cosa vuoi ottenere. Ti risponde una persona del nostro ufficio di Orvieto Scalo.", "officina-introduzione"),
                 h("Recapiti", 2, size="medio"), sc("[officina_contatti]"),
                 h("Orari", 2, size="medio"), sc("[officina_orari]")),
                ("55%", grp("em-modulo", sc("[contact-form-7 id=\"34\" title=\"Parliamo del tuo progetto\"]")))),
        top="50"),
    sez("sezione-mappa", occ("Dove siamo"), h("Via Angelo Costanzi 98, Orvieto Scalo.", size="grande"), sc("[officina_mappa]"), chiara=True),
])

# ---------- Scrittura ----------

out = {"home": home, "servizi": servizi, "progetti": progetti, "agenzia": agenzia, "contatti": contatti}
out.update({f"servizio-{k}": v for k, v in pagine_servizi.items()})
out.update({f"progetto-{k}": v for k, v in casi.items()})
for nome, testo in out.items():
    with open(os.path.join(QUI, f"{nome}.html"), "w") as f:
        f.write(testo + "\n")
print(len(out), "pagine scritte")
