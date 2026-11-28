/* Dati di esempio per la dimostrazione (?demo=1&esempio=1). Attività inventata. */
window.BRIEF_ESEMPIO = {
  compilato_da: { nome: 'Marta Bianchi', ruolo: 'titolare', email: 'marta@example.com', telefono: '333 000 0000' },
  attivita: {
    nome: 'Trattoria Il Ponte',
    settore: 'ristorazione',
    citta: 'Lucca',
    descrizione: 'Cucina lucchese di casa, a due passi dalle Mura. Pasta fatta a mano ogni mattina, carne alla brace, dolci della nonna.',
    punti_di_forza: 'Pasta tirata a mano ogni giorno.\nVerdure dell\'orto di mio padre a Capannori.\nAperti anche il lunedì sera, quando in centro è chiuso quasi tutto.',
    clienti_tipo: ['famiglie', 'turisti'],
    anno_apertura: '1998',
    tono: ['familiare']
  },
  servizi: {
    elenco: [
      { nome: 'Pranzo di lavoro', descrizione: 'Primo, secondo e caffè, dal lunedì al venerdì', prezzo: 'da 14 €' },
      { nome: 'Cene e domeniche in famiglia', descrizione: 'Menù alla carta con i piatti della tradizione', principale: true },
      { nome: 'Feste ed eventi privati', descrizione: 'Sala riservata fino a 40 persone', prezzo: 'su preventivo' }
    ],
    azione: 'chiamata'
  },
  contatti: {
    sede: 'sede',
    indirizzo: { via: 'Via del Fosso 12', cap: '55100', citta: 'Lucca', provincia: 'LU' },
    telefono: '0583 000000',
    whatsapp_uso: 'stesso',
    email_richieste: 'info@example.com',
    orari: {
      lun: { stato: 'aperto', dalle1: '19:00', alle1: '22:30' },
      mar: { stato: 'chiuso' },
      mer: { stato: 'aperto', dalle1: '12:00', alle1: '14:30', dalle2: '19:00', alle2: '22:30' },
      gio: { stato: 'aperto', dalle1: '12:00', alle1: '14:30', dalle2: '19:00', alle2: '22:30' },
      ven: { stato: 'aperto', dalle1: '12:00', alle1: '14:30', dalle2: '19:00', alle2: '23:00' },
      sab: { stato: 'aperto', dalle1: '12:00', alle1: '15:00', dalle2: '19:00', alle2: '23:00' },
      dom: { stato: 'aperto', dalle1: '12:00', alle1: '15:00' }
    },
    note_orari: 'Chiuso due settimane a gennaio.'
  },
  online: {
    sito_esiste: 'no',
    dominio: { stato: 'non_ho', preferenze: 'trattoriailponte.it' },
    email_dominio: 'no',
    social: { instagram: '@trattoriailponte', facebook: 'Trattoria Il Ponte Lucca' },
    scheda_google: 'si',
    prodotto_agenzia: 'info'
  },
  stile: {
    colori_scelta: 'nessuna',
    atmosfera: ['artigianale', 'naturale'],
    siti_piaciuti: [{ url: 'https://www.example.com', perche: 'Le foto grandi dei piatti, pochi testi' }],
    da_evitare: 'Niente tovaglie a quadretti né il tricolore ovunque.'
  },
  materiali: { stock_ok: true },
  contenuti: {
    testi: 'voi',
    storia: 'L\'ha aperta mia madre nel 1998 in quella che era la rimessa del nonno. Oggi in cucina ci sono io con mio fratello Luca.',
    team: [{ nome: 'Marta', ruolo: 'Sala e cantina' }, { nome: 'Luca', ruolo: 'Cucina' }],
    faq: 'Avete piatti senza glutine?\nSi può prenotare per gruppi numerosi?\nC\'è parcheggio vicino?',
    lingue: ['it', 'en']
  },
  legale: {
    ragione_sociale: 'Il Ponte S.n.c. di Bianchi Marta & C.',
    email_privacy: 'info@example.com',
    servizi_esterni: ['mappa'],
    pubblicita: ['meta']
  }
};
