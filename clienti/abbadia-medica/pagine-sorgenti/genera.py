"""Genera le pagine in blocchi di Abbadia Medica in ../pagine/.

Uso: python3 -I genera.py            (dalla cartella pagine-sorgenti)
Legge specialita.json, professionisti.txt e media.json (chiave -> {"id", "url"}, scritto dopo
l'importazione delle foto e dei PDF sul sito). Testi presi da abbadiamedica.it (2026-12-16).
"""
import html
import json
import os
import re
import unicodedata

QUI = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.join(QUI, '..', 'pagine')
SPEC = json.load(open(os.path.join(QUI, 'specialita.json'), encoding='utf-8'))
MEDIA = {}
if os.path.exists(os.path.join(QUI, 'media.json')):
    MEDIA = json.load(open(os.path.join(QUI, 'media.json'), encoding='utf-8'))

TEL_A, TEL_F = 'tel:+390763301592', 'tel:+390763630216'
NUM_A, NUM_F = '0763 301592', '0763 630216'
WA_A, WA_F = 'https://wa.me/390763301592', 'https://wa.me/390763630216'
MAPPA_A = 'https://www.google.com/maps/search/?api=1&query=Abbadia+Medica+Strada+dell%27Arcone+13Q+Orvieto'
MAPPA_F = 'https://www.google.com/maps/search/?api=1&query=Abbadia+Medica+Piazza+del+Fanello+22+Orvieto'


def e(t):
    return html.escape(t, quote=False)


def a(attrs):
    return (' ' + json.dumps(attrs, ensure_ascii=False, separators=(',', ':'))) if attrs else ''


# ---------- blocchi ----------

def p(testo, cls=None):
    at = {'className': cls} if cls else {}
    c = f' class="{cls}"' if cls else ''
    return f'<!-- wp:paragraph{a(at)} -->\n<p{c}>{testo}</p>\n<!-- /wp:paragraph -->'


def h(livello, testo, cls=None, ident=None):
    at = {}
    if livello != 2:
        at['level'] = livello
    if cls:
        at['className'] = cls
    classi = 'wp-block-heading' + (' ' + cls if cls else '')
    i = f' id="{ident}"' if ident else ''
    return f'<!-- wp:heading{a(at)} -->\n<h{livello} class="{classi}"{i}>{testo}</h{livello}>\n<!-- /wp:heading -->'


def gruppo(dentro, cls, tag='div', full=False, layout='default', ident=None):
    at = {}
    if tag != 'div':
        at['tagName'] = tag
    if full:
        at['align'] = 'full'
    at['className'] = cls
    at['layout'] = {'type': layout}
    classi = 'wp-block-group' + (' alignfull' if full else '') + ' ' + cls
    i = f' id="{ident}"' if ident else ''
    corpo = '\n\n'.join(x for x in dentro if x)
    return f'<!-- wp:group{a(at)} -->\n<{tag} class="{classi}"{i}>{corpo}</{tag}>\n<!-- /wp:group -->'


def sezione(dentro, cls, tenue=False, scuro=False):
    """Sezione a tutta larghezza con contenuto largo. scuro: pannello notte (stile scuro del tema padre)."""
    stile = ' is-style-sezione-tenue' if tenue else (' is-style-sezione-scura' if scuro else '')
    interno = gruppo(dentro, 'am-largo', layout='default')
    at = {'tagName': 'section', 'align': 'full', 'className': cls + stile, 'layout': {'type': 'constrained', 'wideSize': '1200px', 'contentSize': '1200px'}}
    return (f'<!-- wp:group{a(at)} -->\n<section class="wp-block-group alignfull {cls}{stile}">{interno}</section>\n<!-- /wp:group -->')


def ul(voci, cls=None):
    at = {'className': cls} if cls else {}
    classi = 'wp-block-list' + (' ' + cls if cls else '')
    li = ''.join(f'<!-- wp:list-item -->\n<li>{v}</li>\n<!-- /wp:list-item -->' for v in voci)
    return f'<!-- wp:list{a(at)} -->\n<ul class="{classi}">{li}</ul>\n<!-- /wp:list -->'


def pulsanti(lista, cls=None):
    at = {'className': cls} if cls else {}
    classi = 'wp-block-buttons' + (' ' + cls if cls else '')
    out = []
    for etichetta, href, stile in lista:
        bat = {'className': 'is-style-outline'} if stile == 'contorno' else {}
        bcl = 'wp-block-button' + (' is-style-outline' if stile == 'contorno' else '')
        out.append(f'<!-- wp:button{a(bat)} -->\n<div class="{bcl}"><a class="wp-block-button__link wp-element-button" href="{href}">{etichetta}</a></div>\n<!-- /wp:button -->')
    return f'<!-- wp:buttons{a(at)} -->\n<div class="{classi}">' + '\n\n'.join(out) + '</div>\n<!-- /wp:buttons -->'


def prenota(grande=True, solo_fanello=False):
    cls = 'am-prenota' + (' am-prenota--grande' if grande else '')
    if solo_fanello:
        return pulsanti([(f'Prenota a Fanello<span class="am-numero">{NUM_F}</span>', TEL_F, '')], cls)
    return pulsanti([
        (f'Arcone<span class="am-numero">{NUM_A}</span>', TEL_A, ''),
        (f'Fanello<span class="am-numero">{NUM_F}</span>', TEL_F, ''),
    ], cls)


def img(chiave, alt, cls=None, didascalia=None):
    m = MEDIA.get(chiave, {'id': 0, 'url': f'#{chiave}'})
    at = {'id': m['id'], 'sizeSlug': 'large', 'linkDestination': 'none'}
    if cls:
        at['className'] = cls
    classi = 'wp-block-image size-large' + (' ' + cls if cls else '')
    cap = f'<figcaption class="wp-element-caption">{didascalia}</figcaption>' if didascalia else ''
    return (f'<!-- wp:image{a(at)} -->\n<figure class="{classi}"><img src="{m["url"]}" alt="{html.escape(alt)}" '
            f'class="wp-image-{m["id"]}"/>{cap}</figure>\n<!-- /wp:image -->')


def blocco_html(raw):
    return f'<!-- wp:html -->\n{raw}\n<!-- /wp:html -->'


def shortcode(s):
    return f'<!-- wp:shortcode -->\n{s}\n<!-- /wp:shortcode -->'


def dettagli(titolo, dentro, ident, cls='am-voce'):
    corpo = '\n\n'.join(dentro)
    return (f'<!-- wp:details {{"className":"{cls}"}} -->\n<details class="wp-block-details {cls}" id="{ident}">'
            f'<summary>{titolo}</summary>{corpo}</details>\n<!-- /wp:details -->')


def ricerca(ident, con_esito=False):
    esito = '\n<p class="am-esito" id="am-esito" aria-live="polite"></p>' if con_esito else ''
    return blocco_html(
        f'<form class="am-ricerca" role="search" action="/visite-ed-esami/" method="get">'
        f'<label for="{ident}">Cerca una visita o un esame</label>'
        f'<div class="am-ricerca__campo"><input type="search" id="{ident}" name="cerca" '
        f'placeholder="Es. cardiologia, Rx ginocchio" autocomplete="off">'
        f'<button type="submit">Cerca</button></div></form>{esito}')


# ---------- dati ----------

NOMI = {
    'RISONANZA MAGNETICA SETTORIALE TOTAL BODY APERTA': 'Risonanza magnetica aperta',
    'FOOTBALANCE': 'Plantari Footbalance',
    'MOC': 'MOC, densitometria ossea',
    'ECODOPPLER VENOSO ARTERIOSO': 'Ecodoppler venoso e arterioso',
    'SCIENZE DELLA ALIMENTAZIONE': "Scienze dell'alimentazione",
    'VISITE PER PATENTE DI GUIDA': 'Visite per la patente di guida',
    'ECOGRAFIA': 'Ecografia ed ecocolordoppler',
    'MAMMOGRAFIA': 'Mammografia con tomosintesi',
}
AREE_LINK = {
    'prelievi.html': '/punto-prelievi/', 'risonanza.html': '/risonanza-magnetica/', 'radiologia.html': '/radiologia/',
    'moc.html': '/moc/', 'diagnostica_ecografica.html': '/ecografia/', 'mammografia.html': '/mammografia/',
}


def nome(t):
    t = re.sub(r'\s+', ' ', t).strip()
    if t in NOMI:
        return NOMI[t]
    return t[:1].upper() + t[1:].lower()


def voce_testo(t):
    t = re.sub(r'\s+', ' ', t).strip().rstrip('.')
    if t == 'ALTRO':
        return 'Altri distretti, da chiedere alla segreteria'
    if t.isupper() and len(t) > 3:
        t = t[:1] + t[1:].lower()
    return t[:1].upper() + t[1:]


def pulisci(t):
    t = re.sub(r'\s+', ' ', t).strip()
    t = t.replace('diabete). aneurismi', 'diabete, aneurismi).').replace('sull’ ', 'sull’').replace("sull' ", "sull'")
    t = re.sub(r',(?=[A-Za-zÀ-ÿ])', ', ', t)
    t = re.sub(r'(\.\s+)([a-zàèéìòù])', lambda m: m.group(1) + m.group(2).upper(), t)
    if t and t[-1] not in '.!?)':
        t += '.'
    return t


def chiave_ordine(t):
    return unicodedata.normalize('NFD', t.lower()).encode('ascii', 'ignore').decode()


VOCI = []
for o in SPEC:
    slug = o['link'].replace('.html', '').replace('_', '-')
    VOCI.append({'nome': nome(o['titolo']), 'slug': slug, 'descrizione': pulisci(o['descrizione']),
                 'prestazioni': [voce_testo(x) for x in o['prestazioni']], 'pagina': AREE_LINK.get(o['link'])})
VOCI.sort(key=lambda v: chiave_ordine(v['nome']))

AREE = [
    {'slug': 'risonanza-magnetica', 'titolo': 'Risonanza magnetica aperta', 'colore': 'risonanza', 'foto': 'risonanza',
     'alt': 'Apparecchio per la risonanza magnetica aperta', 'breve': 'Settoriale total body, a campo aperto.'},
    {'slug': 'radiologia', 'titolo': 'Radiologia tradizionale', 'colore': 'blu', 'foto': 'radiologia',
     'alt': 'Apparecchio per la radiologia tradizionale', 'breve': 'Torace, scheletro e addome: 27 esami Rx.'},
    {'slug': 'moc', 'titolo': 'MOC', 'colore': '', 'foto': 'moc',
     'alt': 'Lettino del densitometro per la MOC', 'breve': 'Densitometria ossea con tecnica DEXA.'},
    {'slug': 'ecografia', 'titolo': 'Ecografia ed ecocolordoppler', 'colore': 'ecografia', 'foto': 'ecografia',
     'alt': 'Ecografo in ambulatorio', 'breve': 'Tiroide, addome, mammella, pelvi, muscoli e tendini.'},
    {'slug': 'mammografia', 'titolo': 'Mammografia', 'colore': 'blu', 'foto': 'mammografia',
     'alt': 'Mammografo con tomosintesi', 'breve': 'Con tomosintesi, a basso dosaggio.'},
    {'slug': 'punto-prelievi', 'titolo': 'Punto prelievi', 'colore': 'prelievi', 'foto': 'prelievi',
     'alt': 'Provette per le analisi del sangue', 'breve': 'Sangue, urine e tamponi, nella sede di Fanello.',
     'nota': 'Martedì e venerdì 8:00-10:00, senza prenotazione'},
]


def tessera(ar, con_foto=True):
    cls = 'am-area' + (f' am-area--{ar["colore"]}' if ar['colore'] else '')
    dentro = []
    if con_foto:
        dentro.append(img(ar['foto'], ar['alt']))
    testo = [h(3, f'<a href="/{ar["slug"]}/">{ar["titolo"]}</a>')]
    if con_foto:
        testo.append(p(ar['breve']))
        if ar.get('nota'):
            testo.append(p(ar['nota'], 'am-area__nota'))
    dentro.append(gruppo(testo, 'am-area__testo'))
    return gruppo(dentro, cls)


def sedi(con_email=False):
    def scheda(foto, alt, titolo, indirizzo, extra, num, tel, wa, mappa):
        righe = [h(3, titolo), p(indirizzo, 'am-tenue')]
        if extra:
            righe.append(p(extra))
        if con_email:
            righe.append(p('<a href="mailto:segreteria@abbadiamedica.it">segreteria@abbadiamedica.it</a>'))
        righe.append(pulsanti([(f'Chiama {num}', tel, ''), ('WhatsApp', wa, 'contorno'), ('Indicazioni', mappa, 'contorno')]))
        return gruppo([img(foto, alt), gruppo(righe, 'am-sede__testo')], 'am-sede')
    return gruppo([
        scheda('sede-arcone', "Facciata della sede di Arcone con l'insegna Abbadia Medica, Studi medici, Radiologia",
               'Sede Arcone', "Strada dell'Arcone 13Q, Orvieto", '', NUM_A, TEL_A, WA_A, MAPPA_A),
        scheda('sede-fanello', 'Facciata della sede di Fanello con la scritta Abbadia Medica',
               'Sede Fanello', 'Piazza del Fanello 22, Orvieto', 'Qui c’è il punto prelievi.', NUM_F, TEL_F, WA_F, MAPPA_F),
    ], 'am-sedi')


ORARI = 'Dal lunedì al venerdì dalle 9:00 alle 20:00, il sabato dalle 9:00 alle 12:00. Chiuso la domenica, nelle festività e il 19 marzo, San Giuseppe, patrono di Orvieto.'


def numeri(cls='am-numeri'):
    return gruppo([
        p("<strong>30.000+</strong> pazienti l'anno"),
        p('<strong>60+</strong> specialità'),
        p('<strong>80+</strong> medici specialisti'),
    ], cls)


def invito(titolo='Prenota una visita <em>o un esame</em>', testo=None):
    testo = testo or 'La segreteria risponde per informazioni su prestazioni, orari e appuntamenti. ' + ORARI.split('. Chiuso')[0] + '.'
    return sezione([gruppo([h(2, titolo), p(testo, 'am-tenue'), prenota()], 'am-invito')], 'sezione-invito am-sezione am-invito-sez')


def intestazione(titolo, frase, briciole=None, extra=None):
    dentro = []
    if briciole:
        dentro.append(p(briciole, 'am-briciole'))
    dentro += [h(1, titolo), p(frase, 'am-frase')]
    dentro += extra or []
    return sezione([gruppo(dentro, 'am-intestazione')], 'sezione-intestazione-pagina am-intestazione-sez am-pannello am-nebbia am-righe')


# ---------- pagine ----------

def home():
    eroe = sezione([gruppo([
        gruppo([
            h(1, 'Visite specialistiche ed esami a Orvieto, <em>in due sedi</em>'),
            p('Abbadia Medica è un ambulatorio medico polispecialistico: ha selezionato consulenti medici e sanitari per offrirti 80 attività specialistiche e diagnostiche, ognuna con il suo professionista.', 'am-frase'),
            ricerca('am-cerca-home'),
            p('Oppure chiama la sede che preferisci:', 'am-ricerca__aiuto'),
            prenota(),
            gruppo([
                p('<strong>Orari</strong>Lunedì-venerdì 9:00-20:00, sabato 9:00-12:00'),
                p('<strong>Punto prelievi a Fanello</strong>Martedì e venerdì 8:00-10:00, senza prenotazione'),
            ], 'am-fatti'),
        ], 'am-eroe__testo'),
        img('eroe-sedi', "A sinistra la sede di Fanello con l'insegna Abbadia Medica, a destra l'ingresso della sede di Arcone con la pensilina e le piante", 'am-eroe__foto',
            '<span class="am-eroe__etichetta am-eroe__etichetta--sx"><strong>Sede Fanello</strong><span class="am-eroe__indirizzo"> · Piazza del Fanello 22</span></span>'
            '<span class="am-eroe__etichetta am-eroe__etichetta--dx"><strong>Sede Arcone</strong><span class="am-eroe__indirizzo"> · Strada dell’Arcone 13Q</span></span>'),
    ], 'am-eroe__griglia')], 'sezione-prima-schermata am-eroe am-pannello am-scuro', scuro=True)

    diagnostica = sezione([
        gruppo([h(2, 'Diagnostica <em>ed esami</em>'), p('Apparecchi di ultima generazione per la diagnostica per immagini e un punto prelievi per tutte le analisi di laboratorio.')], 'am-titolo-sezione am-titolo-sezione--centro'),
        gruppo([tessera(x) for x in AREE], 'am-aree'),
    ], 'sezione-diagnostica am-sezione')

    az = sezione([
        gruppo([h(2, 'Visite specialistiche <em>dalla A alla Z</em>'), p('80 attività specialistiche e diagnostiche. Tocca un nome per vedere le prestazioni e come prenotare.')], 'am-titolo-sezione am-titolo-sezione--centro'),
        ul([f'<a href="{v["pagina"] or "/visite-ed-esami/#" + v["slug"]}">{e(v["nome"])}</a>' for v in VOCI], 'am-az'),
        pulsanti([('Cerca tra visite ed esami', '/visite-ed-esami/', 'contorno')], 'am-centrati'),
    ], 'sezione-specialita am-sezione am-pannello am-nebbia am-righe')

    centro = sezione([
        gruppo([
            h(2, 'Un solo centro, <em>tanti specialisti</em> che lavorano insieme'),
            gruppo([
                p('Abbadia Medica ha scelto medici e professionisti sanitari per offrire visite ed esami in molte specialità, con attrezzature di ultima generazione. I medici si confrontano tra loro: chi ti segue può chiedere un approfondimento, una terapia o un percorso di riabilitazione restando nello stesso centro.'),
                p('E se un esame qui non si fa, la segreteria ti aiuta lo stesso: la direzione sanitaria, con i suoi contatti nell’alta specializzazione, organizza per esempio scintigrafie, coronarografie, arteriografie e consulenze di cardiochirurgia, chirurgia vascolare e toracica.', 'am-tenue'),
                pulsanti([('Chi siamo e i professionisti', '/chi-siamo/', 'contorno')]),
            ], 'am-centro__testo'),
        ], 'am-due am-due--titolo'),
        numeri(),
    ], 'sezione-chi-siamo am-sezione am-centro am-pannello am-scuro', scuro=True)

    sedi_s = sezione([
        gruppo([h(2, 'Due sedi <em>a Orvieto</em>'), p(ORARI)], 'am-titolo-sezione am-titolo-sezione--riga'),
        sedi(),
    ], 'sezione-sedi am-sezione')
    return '\n\n'.join([eroe, diagnostica, az, centro, sedi_s, invito()])


def visite():
    lettere = {}
    for v in VOCI:
        lettere.setdefault(chiave_ordine(v['nome'])[0].upper(), []).append(v)
    indice = blocco_html('<nav class="am-indice" aria-label="Indice alfabetico">' + ''.join(
        f'<a href="#lettera-{l.lower()}">{l}</a>' for l in lettere) + '</nav>')
    blocchi = []
    for l, vv in lettere.items():
        voci = []
        for v in vv:
            dentro = [p(e(v['descrizione']))]
            prest = [x for x in v['prestazioni'] if x]
            if prest:
                dentro.append(ul([e(x) for x in prest], 'am-prestazioni'))
            if v['pagina']:
                dentro.append(p(f'<a href="{v["pagina"]}">Tutto su {e(v["nome"].lower())}</a>'))
            if v['slug'] == 'prelievi':
                dentro.append(p(f'Prenota alla sede Fanello: <a href="{TEL_F}">{NUM_F}</a>', 'am-voce__prenota'))
            else:
                dentro.append(p(f'Prenota: Arcone <a href="{TEL_A}">{NUM_A}</a> · Fanello <a href="{TEL_F}">{NUM_F}</a>', 'am-voce__prenota'))
            voci.append(dettagli(e(v['nome']), dentro, v['slug']))
        blocchi.append(gruppo([h(2, l)] + voci, 'am-lettera', ident=f'lettera-{l.lower()}'))
    vuoto = gruppo([h(3, 'Non trovi quello che cerchi?'),
                    p('Chiama la segreteria: ti dice se la visita o l’esame si fa da noi e, se non si fa in sede, ti aiuta a trovare la soluzione.'),
                    prenota(False)], 'am-vuoto am-riquadro')
    vuoto = vuoto.replace('class="wp-block-group am-vuoto am-riquadro"', 'class="wp-block-group am-vuoto am-riquadro" id="am-vuoto" hidden')
    testa = intestazione('Visite <em>ed esami</em>',
                         'Le 80 attività specialistiche e diagnostiche di Abbadia Medica. Cerca per nome: per ognuna trovi le prestazioni e il numero per prenotare.',
                         extra=[ricerca('am-cerca', True)])
    diag = sezione([h(2, 'Diagnostica'), gruppo([tessera(x, False) for x in AREE], 'am-aree am-aree--compatte')], 'sezione-diagnostica am-sezione am-sezione--stretta')
    elenco = sezione([indice] + blocchi + [vuoto], 'sezione-specialita am-sezione am-sezione--stretta')
    return '\n\n'.join([testa, diag, elenco, invito('Non sai a quale <em>specialista</em> rivolgerti?', 'Chiama la segreteria: ti aiuta a scegliere la visita giusta e ti dice dove e quando.')])


def pagina_area(slug):
    ar = next(x for x in AREE if x['slug'] == slug)
    v = next(x for x in VOCI if x['pagina'] == f'/{slug}/')
    colore = f' am-area--{ar["colore"]}' if ar['colore'] else ''
    testi = {
        'risonanza-magnetica': ('Risonanza magnetica settoriale total body <em>aperta</em>',
                                'Una risonanza magnetica aperta di ultima generazione, con immagini di elevata qualità, per le articolazioni, la colonna e altri distretti.'),
        'radiologia': ('Radiologia <em>tradizionale</em>',
                       'La diagnostica per immagini più classica e più usata per studiare diverse strutture anatomiche.'),
        'moc': ('MOC, <em>densitometria ossea</em>',
                'Un esame semplice, affidabile e a bassa esposizione radiante che misura la densità minerale delle ossa.'),
        'ecografia': ('Ecografia <em>ed ecocolordoppler</em>',
                      'Diagnostica per immagini con gli ultrasuoni: affidabile, immediata, veloce e sicura, praticamente senza controindicazioni.'),
        'mammografia': ('Mammografia <em>con tomosintesi</em>',
                        'Un esame radiologico con raggi X a basso dosaggio che permette di vedere eventuali noduli non palpabili.'),
        'punto-prelievi': ('Punto <em>prelievi</em>',
                           'Nella sede di Fanello: prelievi per tutte le analisi di laboratorio, breath test all’urea per l’Helicobacter pylori e prelievi a domicilio.'),
    }
    titolo, frase = testi[slug]
    solo_f = slug == 'punto-prelievi'
    testa = intestazione(titolo, frase, '<a href="/visite-ed-esami/">Visite ed esami</a> › Diagnostica', [prenota(True, solo_f)])

    if slug == 'risonanza-magnetica':
        corpo = [h(2, 'Gli esami'), p('Le articolazioni:'),
                 ul(v['prestazioni'][:8], 'am-prestazioni'),
                 p('E, con immagini ad altissima definizione:'), ul(v['prestazioni'][8:], 'am-prestazioni')]
    elif slug == 'radiologia':
        corpo = [h(2, 'Gli esami'),
                 p('È l’esame di prima scelta per il torace, con informazioni sull’apparato respiratorio e cardiovascolare, per lo scheletro e, in casi particolari, per l’addome.'),
                 ul(v['prestazioni'], 'am-prestazioni')]
    elif slug == 'moc':
        corpo = [h(2, 'L’esame'),
                 p('La densitometria ossea (MOC) con tecnica a doppio raggio X (DEXA) analizza la densità minerale dello scheletro, cioè la massa e la quantità di minerali presenti, tra cui il fosfato di calcio, a livello della colonna vertebrale e del femore prossimale.'),
                 p('Valutare la densità minerale ossea è un passo importante nella diagnosi di fragilità scheletrica, perché permette di stimare il rischio di frattura.'),
                 ul(v['prestazioni'], 'am-prestazioni')]
    elif slug == 'ecografia':
        corpo = [h(2, 'Gli esami'),
                 p('L’ecografia usa onde sonore, gli ultrasuoni. L’ecodoppler sfrutta l’effetto Doppler dei fluidi in movimento e mostra il passaggio del sangue nei vasi. Permette di esaminare molti organi e tessuti del corpo.'),
                 ul(v['prestazioni'], 'am-prestazioni'),
                 p('Cerchi un ecodoppler? <a href="/visite-ed-esami/#diagnostica-ecodoppler">Ecodoppler venoso e arterioso</a> e <a href="/visite-ed-esami/#ecodoppler-cardiaco">ecodoppler cardiaco</a>.')]
    elif slug == 'mammografia':
        corpo = [h(2, 'L’esame'), ul(v['prestazioni'], 'am-prestazioni'),
                 p('Per la visita al seno con ecografia vedi anche la <a href="/visite-ed-esami/#senologia">senologia</a>.')]
    else:
        tabella = blocco_html(
            '<table class="am-orari-prelievi"><thead><tr><th scope="col">Servizio</th><th scope="col">Quando</th><th scope="col">Come</th></tr></thead><tbody>'
            '<tr><td>Prelievi per analisi di laboratorio</td><td>Martedì e venerdì, 8:00-10:00</td><td>Senza prenotazione</td></tr>'
            f'<tr><td>Tamponi rapidi</td><td>Martedì e venerdì</td><td>Con prenotazione: <a href="{TEL_F}">{NUM_F}</a></td></tr>'
            f'<tr><td>Tamponi molecolari</td><td>Martedì e venerdì</td><td>Con prenotazione: <a href="{TEL_F}">{NUM_F}</a></td></tr>'
            f'<tr><td>Breath test all’urea per Helicobacter pylori</td><td>Giovedì</td><td>Con prenotazione: <a href="{TEL_F}">{NUM_F}</a></td></tr>'
            f'<tr><td>Prelievi a domicilio</td><td>Martedì e venerdì</td><td>Con prenotazione: <a href="{TEL_F}">{NUM_F}</a></td></tr>'
            '</tbody></table>')
        corpo = [h(2, 'Orari e prenotazioni'), tabella,
                 h(2, 'Le analisi'),
                 p('Le analisi si eseguono in un laboratorio ad alta tecnologia con sistema di gestione della qualità certificato UNI EN ISO 9001, con risposte in tempi rapidissimi: esami di base, esami speciali, esami rari.'),
                 h(2, 'Moduli da portare al prelievo'),
                 p('Per fare prima, scarica e compila i moduli prima di venire:'),
                 ul([f'<a href="{MEDIA.get("pdf-modulo", {}).get("url", "#pdf-modulo")}">Modulo di raccolta dati per il prelievo (PDF)</a>',
                     f'<a href="{MEDIA.get("pdf-consenso", {}).get("url", "#pdf-consenso")}">Consenso informato per l’analisi quantitativa SARS-CoV-2 (PDF)</a>'])]
    laterale = [img(ar['foto'], ar['alt']),
                gruppo([h(3, 'Come prenotare'),
                        p(f'Chiama la sede Fanello al <a href="{TEL_F}">{NUM_F}</a>.' if solo_f else
                          f'Chiama la sede Arcone al <a href="{TEL_A}">{NUM_A}</a> o la sede Fanello al <a href="{TEL_F}">{NUM_F}</a>.'),
                        p(ORARI, 'am-tenue')], 'am-riquadro')]
    corpo_s = sezione([gruppo([gruppo(corpo, 'am-area-corpo' + colore), gruppo(laterale, 'am-area-lato')], 'am-due am-due--area')], 'sezione-esami am-sezione am-sezione--stretta')
    altre = sezione([h(2, 'Altri esami <em>di diagnostica</em>'), gruppo([tessera(x, False) for x in AREE if x['slug'] != slug], 'am-aree am-aree--compatte')], 'sezione-altri-esami am-sezione am-sezione--stretta am-pannello am-nebbia')
    return '\n\n'.join([testa, corpo_s, altre, invito()])


def chi_siamo():
    righe = [r.rstrip('\n') for r in open(os.path.join(QUI, 'professionisti.txt'), encoding='utf-8')]
    medici, sport, in_sport = [], [], False
    for r in righe:
        if not r or r.startswith('# '):
            continue
        if r.startswith('## '):
            in_sport = True
            continue
        if in_sport:
            sport.append(r)
        else:
            n, s = r.split('|')
            medici.append(f'<strong>{e(n)}</strong> {e(s)}')
    testa = intestazione('Chi <em>siamo</em>',
                         'Abbadia Medica è un poliambulatorio medico specialistico autorizzato dalla Regione Umbria, con due sedi a Orvieto. Il direttore sanitario è il dott. Giampiero Giordano.')
    filosofia = sezione([gruppo([
        gruppo([h(2, 'Specialisti della diagnosi, <em>della cura</em> e della riabilitazione'),
                p('La nostra filosofia parte dall’accoglienza e dal lavoro di squadra. Il poliambulatorio offre visite specialistiche, un punto prelievi per tutti gli esami ematochimici, diagnostica per immagini, fisioterapia e palestre attrezzate per il mantenimento e il potenziamento muscolare.'),
                p('La multidisciplinarietà si vede ogni volta che un medico chiede per il suo paziente un approfondimento diagnostico, una terapia fisica o un percorso di riabilitazione. Grazie al confronto continuo tra i professionisti del centro, il medico segue passo passo il percorso che ha prescritto, e il paziente ha un solo riferimento affidabile, senza perdere tempo a cercarne altri.'),
                p('Accanto alle specialità mediche ci sono attività per il benessere della persona: la palestra per la riabilitazione, per l’attività motoria individuale e di gruppo e per il relax.')], 'am-due__testo'),
        img('apertura', "Ingresso della sede di Arcone, con le vetrate e le piante in vaso"),
    ], 'am-due')], 'sezione-chi-siamo am-sezione')
    segreteria = sezione([
        h(2, 'Una segreteria <em>che ti orienta</em>'),
        p('La segreteria è a disposizione per ogni richiesta: se la visita o l’esame si fa nel centro, ti prenota; se non si fa in sede, ti aiuta a trovare la soluzione.'),
        p('La direzione sanitaria mette a disposizione i suoi contatti nell’alta specializzazione e organizza, per esempio, scintigrafie, coronarografie e arteriografie, oltre a consulenze di cardiochirurgia, chirurgia vascolare e chirurgia toracica.'),
        p('Ambienti confortevoli, rispetto degli orari degli appuntamenti, materiale informativo su carta e online, tutela della privacy: fanno parte del nostro modo di lavorare.'),
        numeri(),
    ], 'sezione-segreteria am-sezione am-stretto am-pannello am-scuro am-centro', scuro=True)
    prof = sezione([
        gruppo([h(2, 'I <em>professionisti</em>'), p('Nel centro si alternano professionisti di molte specializzazioni, che affrontano ogni problema con percorsi personalizzati, tecniche moderne e strumenti diagnostici all’avanguardia.')], 'am-titolo-sezione'),
        ul(medici, 'am-professionisti'),
        h(3, 'Fisioterapia e riabilitazione con SportSalus'),
        p('Fisioterapia, riabilitazione, rieducazione, posturologia e osteopatia: ' + ', '.join(e(x) for x in sport) + '.'),
        pulsanti([('Scarica la brochure (PDF)', MEDIA.get('pdf-brochure', {}).get('url', '#pdf-brochure'), 'contorno')]),
    ], 'sezione-professionisti am-sezione')
    return '\n\n'.join([testa, filosofia, segreteria, prof, invito()])


def contatti():
    testa = intestazione('Contatti <em>e prenotazioni</em>',
                         'La segreteria è a disposizione per qualsiasi informazione su prestazioni, orari e appuntamenti.', extra=[prenota()])
    sedi_s = sezione([sedi(True)], 'sezione-contatti am-sezione am-sezione--stretta')
    orari = sezione([gruppo([
        gruppo([h(2, 'Orari'), shortcode('[officina_orari]'), p('Gli orari valgono per tutte e due le sedi. Punto prelievi a Fanello: martedì e venerdì 8:00-10:00, senza prenotazione.', 'am-tenue')], 'am-colonna'),
        gruppo([h(2, 'Mappa della sede di Arcone'), shortcode('[officina_mappa]'), p(f'Per la sede di Fanello: <a href="{MAPPA_F}">indicazioni su Google Maps</a>.')], 'am-colonna'),
    ], 'am-due am-due--alto')], 'sezione-mappa am-sezione am-sezione--stretta am-pannello am-nebbia')
    modulo = sezione([gruppo([
        h(2, 'Scrivici'),
        p('Per una richiesta non urgente. Per prenotare è più rapido telefonare.', 'am-tenue'),
        shortcode('[officina_modulo]'),
        p('Oppure scrivi a <a href="mailto:segreteria@abbadiamedica.it">segreteria@abbadiamedica.it</a> o, per l’amministrazione, a <a href="mailto:amministrazione@abbadiamedica.it">amministrazione@abbadiamedica.it</a>.'),
    ], 'am-stretto')], 'sezione-contatti-modulo am-sezione')
    return '\n\n'.join([testa, sedi_s, orari, modulo])


PAGINE = {'home': home(), 'visite-ed-esami': visite(), 'chi-siamo': chi_siamo(), 'contatti': contatti()}
for ar in AREE:
    PAGINE[ar['slug']] = pagina_area(ar['slug'])

mancano = sorted({k for k in ['apertura', 'sede-arcone', 'sede-fanello', 'ambulatorio', 'pdf-brochure', 'pdf-modulo', 'pdf-consenso'] + [x['foto'] for x in AREE] if k not in MEDIA})
for nome_p, testo in PAGINE.items():
    with open(os.path.join(OUT, f'{nome_p}.html'), 'w', encoding='utf-8') as f:
        f.write(testo + '\n')
    print(f'{nome_p}.html', len(testo), 'caratteri, H1:', testo.count('<h1'))
print('voci:', len(VOCI), '| media mancanti:', ', '.join(mancano) or 'nessuno')
