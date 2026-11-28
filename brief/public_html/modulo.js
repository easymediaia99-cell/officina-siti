/* Modulo brief — Officina siti (Sharp Metrics Agency).
 * Nessuna dipendenza esterna. Tre modi:
 *   server     ?c=<token>  bozza e file salvati sul server (api.php), invio con avviso email
 *   demo       ?demo=1     tutto nel browser, all'invio scarica brief.json (anche aprendo il file dal disco)
 *   bloccato   senza link  chiede di usare il link personale
 */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  const parametri = new URLSearchParams(location.search);
  const TOKEN = /^[a-f0-9]{32}$/.test(parametri.get('c') || '') ? parametri.get('c') : '';
  const DA_DISCO = location.protocol === 'file:';
  const MODO = TOKEN ? 'server' : (parametri.has('demo') || DA_DISCO ? 'demo' : 'bloccato');
  const API = 'api.php';
  const CHIAVE_LOCALE = 'officina-brief-demo-v1';
  const LATO_MASSIMO = 2400;

  const PREDEFINITA = {
    agenzia: 'Brief del sito',
    logo: '',
    colore: '',
    privacy_url: '',
    contatto: { whatsapp: '', telefono: '', email: '' },
    prodotto_agenzia: { attivo: false, nome: '', domanda: '', spiegazione: '' },
    limiti: { mb_file: 15, file_max: 60 }
  };

  const GIORNI = [['lun', 'Lunedì'], ['mar', 'Martedì'], ['mer', 'Mercoledì'], ['gio', 'Giovedì'], ['ven', 'Venerdì'], ['sab', 'Sabato'], ['dom', 'Domenica']];
  const CATEGORIE_FOTO = [['locale', 'Il locale'], ['persone', 'Le persone'], ['lavori', 'Lavori e prodotti'], ['altro', 'Altro']];

  const form = $('#brief');
  const passi = $$('.passo', form);
  const stato = {
    indice: 0,
    config: PREDEFINITA,
    link: {},
    materiali: [],
    visitati: new Set([0]),
    modificato: false,
    timer: null,
    pronto: false
  };

  /* ── Utilità ─────────────────────────────────────────── */

  function el(tag, classe, testo) {
    const e = document.createElement(tag);
    if (classe) e.className = classe;
    if (testo !== undefined && testo !== null) e.textContent = testo;
    return e;
  }

  function prendi(obj, percorso) {
    return percorso.split('.').reduce((o, k) => (o && typeof o === 'object' ? o[k] : undefined), obj);
  }

  function imposta(obj, percorso, valore) {
    const parti = percorso.split('.');
    let o = obj;
    for (let i = 0; i < parti.length - 1; i++) {
      if (!o[parti[i]] || typeof o[parti[i]] !== 'object') o[parti[i]] = {};
      o = o[parti[i]];
    }
    o[parti[parti.length - 1]] = valore;
  }

  function unisci(base, extra) {
    const out = Array.isArray(base) ? base.slice() : Object.assign({}, base);
    Object.entries(extra || {}).forEach(([k, v]) => {
      out[k] = v && typeof v === 'object' && !Array.isArray(v) && base[k] && typeof base[k] === 'object' ? unisci(base[k], v) : v;
    });
    return out;
  }

  function ora() {
    return new Date().toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' });
  }

  function dataBreve(iso) {
    const d = iso ? new Date(iso) : null;
    return d && !isNaN(d) ? d.toLocaleDateString('it-IT', { day: 'numeric', month: 'long' }) : '';
  }

  function peso(byte) {
    const f = new Intl.NumberFormat('it-IT', { maximumFractionDigits: 1 });
    return byte >= 1048576 ? `${f.format(byte / 1048576)} MB` : `${Math.max(1, Math.round(byte / 1024))} kB`;
  }

  function slug(testo) {
    return (testo || 'brief').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 60) || 'brief';
  }

  function nascosto(e) {
    return !!e.closest('[data-mostra-se][hidden], [data-escluso][hidden]');
  }

  function caricaScript(src) {
    return new Promise(risolvi => {
      const s = document.createElement('script');
      s.src = src;
      s.onload = () => risolvi(true);
      s.onerror = () => risolvi(false);
      document.head.append(s);
    });
  }

  async function chiama(azione, { metodo = 'GET', corpo = null } = {}) {
    const url = new URL(API, location.href);
    url.searchParams.set('azione', azione);
    if (TOKEN) url.searchParams.set('c', TOKEN);
    const risposta = await fetch(url, {
      method: metodo,
      headers: corpo ? { 'Content-Type': 'application/json' } : {},
      body: corpo ? JSON.stringify(corpo) : null,
      credentials: 'same-origin',
      cache: 'no-store'
    });
    let dati = null;
    try { dati = await risposta.json(); } catch (e) { /* risposta non JSON */ }
    if (!risposta.ok || !dati || dati.ok === false) {
      const errore = new Error((dati && dati.errore) || `Errore ${risposta.status}`);
      errore.stato = risposta.status;
      throw errore;
    }
    return dati;
  }

  /* ── Configurazione dell'agenzia ─────────────────────── */

  function applicaConfig(c) {
    const cfg = unisci(PREDEFINITA, c || {});
    stato.config = cfg;
    if (/^#[0-9a-f]{6}$/i.test(cfg.colore || '')) document.documentElement.style.setProperty('--accento', cfg.colore);

    const marchio = $('#marchio');
    marchio.textContent = '';
    if (cfg.logo) {
      const img = new Image();
      img.src = cfg.logo;
      img.alt = cfg.agenzia;
      img.className = 'marchio__logo';
      img.onerror = () => { marchio.textContent = ''; marchio.append(el('span', 'marchio__nome', cfg.agenzia)); };
      marchio.append(img);
    } else {
      marchio.append(el('span', 'marchio__nome', cfg.agenzia));
    }
    document.title = cfg.agenzia && cfg.agenzia !== PREDEFINITA.agenzia ? `Brief del sito · ${cfg.agenzia}` : 'Brief del sito';

    const contatti = $('#aiuto-contatti');
    contatti.textContent = '';
    const voci = [];
    if (cfg.contatto.whatsapp) voci.push(['Scrivici su WhatsApp', `https://wa.me/${String(cfg.contatto.whatsapp).replace(/\D/g, '')}`]);
    if (cfg.contatto.telefono) voci.push([cfg.contatto.telefono, `tel:${String(cfg.contatto.telefono).replace(/[^\d+]/g, '')}`]);
    if (cfg.contatto.email) voci.push([cfg.contatto.email, `mailto:${cfg.contatto.email}`]);
    voci.forEach(([testo, href], i) => {
      const a = el('a', null, testo);
      a.href = href;
      if (href.startsWith('http')) { a.target = '_blank'; a.rel = 'noopener'; }
      if (i) contatti.append(document.createElement('br'));
      contatti.append(a);
    });
    $('#aiuto').hidden = !voci.length;

    const prodotto = cfg.prodotto_agenzia || {};
    const blocco = $('#blocco-prodotto');
    if (prodotto.attivo && prodotto.domanda) {
      blocco.hidden = false;
      $('#prodotto-domanda').textContent = prodotto.domanda;
      $('#prodotto-spiegazione').textContent = prodotto.spiegazione || '';
      $('#prodotto-spiegazione').hidden = !prodotto.spiegazione;
    } else {
      blocco.hidden = true;
    }
    blocco.setAttribute('data-escluso', '');

    if (cfg.privacy_url) {
      const testo = $('#consenso-testo');
      testo.textContent = 'Ho letto l\'';
      const a = el('a', null, 'informativa privacy');
      a.href = cfg.privacy_url;
      a.target = '_blank';
      a.rel = 'noopener';
      testo.append(a, ` di ${cfg.agenzia} e acconsento al trattamento dei miei dati per la realizzazione del sito.`);
    }
  }

  /* ── Costruzione delle parti dinamiche ───────────────── */

  function creaOrari() {
    const contenitore = $('#orari');
    GIORNI.forEach(([k, nome]) => {
      const riga = el('div', 'orari__giorno');
      const etichetta = el('span', 'orari__nome', nome);
      etichetta.id = `g-${k}`;
      const sel = document.createElement('select');
      sel.name = `contatti.orari.${k}.stato`;
      sel.setAttribute('aria-labelledby', `g-${k}`);
      [['', 'Scegli'], ['aperto', 'Aperto'], ['chiuso', 'Chiuso']].forEach(([v, t]) => {
        const o = el('option', null, t);
        o.value = v;
        sel.append(o);
      });
      const fasce = el('div', 'orari__fasce');
      fasce.dataset.mostraSe = `contatti.orari.${k}.stato:aperto`;
      [1, 2].forEach(n => {
        const fascia = el('span', 'fascia');
        ['dalle', 'alle'].forEach((parte, i) => {
          const id = `o-${k}-${parte}${n}`;
          const lab = el('label', 'vh', `${nome}, ${n === 1 ? 'prima' : 'seconda'} fascia, ${parte}`);
          lab.htmlFor = id;
          const inp = document.createElement('input');
          inp.type = 'time';
          inp.id = id;
          inp.step = 900;
          inp.name = `contatti.orari.${k}.${parte}${n}`;
          fascia.append(lab, inp);
          if (i === 0) fascia.append(el('span', 'fascia__trattino', '–'));
        });
        fasce.append(fascia);
      });
      riga.append(etichetta, sel, fasce);
      contenitore.append(riga);
    });
    contenitore.firstElementChild.after($('#copia-orari'));
  }

  function aggiungiRiga(contenitore, valori) {
    const massimo = Number(contenitore.dataset.massimo || 20);
    if ($$('.riga', contenitore).length >= massimo) return null;
    const modello = document.getElementById(`riga-${contenitore.dataset.ripeti}`);
    const riga = modello.content.firstElementChild.cloneNode(true);
    const unico = Math.random().toString(36).slice(2, 8);
    $$('[data-campo]', riga).forEach(campo => {
      const id = `r-${unico}-${campo.dataset.campo}`;
      campo.id = id;
      const etichetta = campo.closest('.campo') ? $('label', campo.closest('.campo')) : null;
      if (etichetta) etichetta.htmlFor = id;
      const v = valori ? valori[campo.dataset.campo] : undefined;
      if (campo.type === 'checkbox') campo.checked = v === true;
      else if (v !== undefined && v !== null) campo.value = String(v);
    });
    $('.riga__togli', riga).addEventListener('click', () => {
      riga.remove();
      numeraRighe(contenitore);
      segnaModifica();
    });
    contenitore.append(riga);
    numeraRighe(contenitore);
    return riga;
  }

  function numeraRighe(contenitore) {
    const righe = $$('.riga', contenitore);
    const minimo = Number(contenitore.dataset.minimo || 0);
    righe.forEach((r, i) => {
      $('.riga__titolo', r).textContent = `${contenitore.dataset.nomeRiga || 'Voce'} ${i + 1}`;
      $('.riga__togli', r).hidden = righe.length <= minimo;
    });
    const pulsante = $(`[data-aggiungi="${contenitore.dataset.ripeti}"]`, form);
    if (pulsante) pulsante.hidden = righe.length >= Number(contenitore.dataset.massimo || 20);
  }

  function preparaRipeti() {
    $$('[data-ripeti]', form).forEach(contenitore => {
      for (let i = $$('.riga', contenitore).length; i < Number(contenitore.dataset.minimo || 0); i++) aggiungiRiga(contenitore);
      numeraRighe(contenitore);
    });
    $$('[data-aggiungi]', form).forEach(pulsante => {
      pulsante.addEventListener('click', () => {
        const contenitore = $(`[data-ripeti="${pulsante.dataset.aggiungi}"]`, form);
        const riga = aggiungiRiga(contenitore);
        if (riga) $('[data-campo]', riga).focus();
      });
    });
  }

  function disegnaIndice() {
    const elenco = $('#indice-passi');
    elenco.textContent = '';
    passi.forEach((p, i) => {
      const voce = el('li');
      const b = el('button', 'indice__voce');
      b.type = 'button';
      b.append(el('span', 'indice__numero', String(i + 1)), el('span', 'indice__titolo', p.dataset.titolo));
      b.addEventListener('click', () => vaiA(i));
      voce.append(b);
      elenco.append(voce);
    });
  }

  function aggiornaIndice() {
    $$('.indice__voce').forEach((b, i) => {
      if (i === stato.indice) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
      b.classList.toggle('indice__voce--fatto', i !== stato.indice && stato.visitati.has(i) && !controllaPasso(i, { segna: false }).length && i < passi.length - 1);
    });
  }

  /* ── Lettura e scrittura dei campi ───────────────────── */

  function valoreCampo(nome) {
    const campi = $$(`[name="${CSS.escape(nome)}"]`, form);
    if (!campi.length) return '';
    const primo = campi[0];
    if (primo.type === 'radio') {
      const scelto = campi.find(c => c.checked);
      return scelto ? scelto.value : '';
    }
    if (primo.type === 'checkbox') {
      if (primo.hasAttribute('data-singolo')) return primo.checked ? primo.value : '';
      return campi.filter(c => c.checked).map(c => c.value);
    }
    return primo.value;
  }

  function leggiModulo() {
    const dati = {};
    const visti = new Set();
    $$('[name]', form).forEach(campo => {
      if (campo.type === 'file' || nascosto(campo)) return;
      const nome = campo.name;
      if (campo.type === 'checkbox') {
        if (campo.hasAttribute('data-singolo')) {
          if (campo.checked) imposta(dati, nome, true);
          return;
        }
        if (visti.has(nome)) return;
        visti.add(nome);
        const valori = $$(`input[type="checkbox"][name="${CSS.escape(nome)}"]`, form).filter(c => c.checked && !nascosto(c)).map(c => c.value);
        if (valori.length) imposta(dati, nome, valori);
        return;
      }
      if (campo.type === 'radio') {
        if (campo.checked) imposta(dati, nome, campo.value);
        return;
      }
      if (campo.type === 'color' && campo.hasAttribute('data-solo-se-toccato') && !campo.dataset.toccato) return;
      const v = campo.value.trim();
      if (v !== '') imposta(dati, nome, v);
    });
    $$('[data-ripeti]', form).forEach(contenitore => {
      if (nascosto(contenitore)) return;
      const righe = $$('.riga', contenitore).map(riga => {
        const o = {};
        $$('[data-campo]', riga).forEach(campo => {
          if (campo.type === 'checkbox') { if (campo.checked) o[campo.dataset.campo] = true; }
          else if (campo.value.trim()) o[campo.dataset.campo] = campo.value.trim();
        });
        return o;
      }).filter(o => Object.values(o).some(v => typeof v === 'string'));
      if (righe.length) imposta(dati, contenitore.dataset.ripeti, righe);
    });
    return dati;
  }

  function compilaModulo(dati) {
    $$('[name]', form).forEach(campo => {
      if (campo.type === 'file') return;
      const v = prendi(dati, campo.name);
      if (campo.type === 'checkbox') {
        campo.checked = campo.hasAttribute('data-singolo') ? (v === true || v === campo.value) : (Array.isArray(v) && v.includes(campo.value));
        return;
      }
      if (campo.type === 'radio') {
        campo.checked = v === campo.value;
        return;
      }
      if (v === undefined || v === null) return;
      campo.value = String(v);
      if (campo.type === 'color') campo.dataset.toccato = '1';
    });
    $$('[data-ripeti]', form).forEach(contenitore => {
      const righe = prendi(dati, contenitore.dataset.ripeti);
      if (!Array.isArray(righe)) return;
      $$('.riga', contenitore).forEach(r => r.remove());
      righe.forEach(valori => aggiungiRiga(contenitore, valori));
      for (let i = righe.length; i < Number(contenitore.dataset.minimo || 0); i++) aggiungiRiga(contenitore);
      numeraRighe(contenitore);
    });
  }

  function aggiornaCondizioni() {
    $$('[data-mostra-se]', form).forEach(blocco => {
      const [nome, attesoGrezzo = ''] = blocco.dataset.mostraSe.split(':');
      const negato = attesoGrezzo.startsWith('!');
      const attesi = (negato ? attesoGrezzo.slice(1) : attesoGrezzo).split('|');
      const v = valoreCampo(nome);
      let visibile = Array.isArray(v) ? v.some(x => attesi.includes(x)) : attesi.includes(v);
      if (negato) visibile = !visibile;
      blocco.hidden = !visibile;
    });
  }

  function aggiornaNomeAttivita() {
    const nome = ($('#f-att-nome').value || '').trim() || stato.link.nome || 'La tua attività';
    $$('[data-nome-attivita]').forEach(s => { s.textContent = nome; });
  }

  /* ── Controlli ───────────────────────────────────────── */

  function segnaErrore(campo, messaggio) {
    campo.setAttribute('aria-invalid', 'true');
    const contenitore = campo.closest('.campo, .gruppo, .scelta') || campo.parentElement;
    let m = $('.campo__errore', contenitore);
    if (!m) {
      m = el('p', 'campo__errore');
      m.id = `err-${Math.random().toString(36).slice(2, 8)}`;
      if (contenitore.classList.contains('scelta')) contenitore.after(m); else contenitore.append(m);
    }
    m.textContent = messaggio;
    campo.setAttribute('aria-describedby', m.id);
  }

  function pulisciErrore(campo) {
    if (campo.getAttribute('aria-invalid') !== 'true') return;
    campo.removeAttribute('aria-invalid');
    const id = campo.getAttribute('aria-describedby');
    if (id) {
      const m = document.getElementById(id);
      if (m && m.classList.contains('campo__errore')) m.remove();
      campo.removeAttribute('aria-describedby');
    }
  }

  function controllaPasso(i, { segna = true } = {}) {
    const p = passi[i];
    const errori = [];
    $$('[data-obbligatorio]', p).forEach(campo => {
      if (nascosto(campo)) return;
      const vuoto = campo.type === 'checkbox' ? !campo.checked : !campo.value.trim();
      if (vuoto) errori.push([campo, campo.type === 'checkbox' ? 'Serve la tua conferma per inviare il brief.' : 'Questo campo serve.']);
    });
    $$('[data-uno-tra]', p).forEach(campo => {
      const almenoUno = campo.dataset.unoTra.split(',').some(n => ((form.elements[n] && form.elements[n].value) || '').trim());
      if (!almenoUno) errori.push([campo, 'Serve almeno uno tra email e telefono.']);
    });
    $$('input[type="email"]', p).forEach(campo => {
      if (!nascosto(campo) && campo.value.trim() && !campo.checkValidity()) errori.push([campo, 'Controlla l\'indirizzo email.']);
    });
    if (segna) {
      $$('[aria-invalid="true"]', p).forEach(pulisciErrore);
      errori.forEach(([campo, messaggio]) => segnaErrore(campo, messaggio));
    }
    return errori;
  }

  function pivaValida(valore) {
    const s = valore.replace(/\s/g, '').replace(/^IT/i, '');
    if (!/^\d{11}$/.test(s)) return false;
    let totale = 0;
    for (let i = 0; i < 10; i++) {
      let n = Number(s[i]);
      if (i % 2 === 1) { n *= 2; if (n > 9) n -= 9; }
      totale += n;
    }
    return (10 - (totale % 10)) % 10 === Number(s[10]);
  }

  function normalizzaUrl(campo) {
    const v = campo.value.trim();
    if (v && !/^[a-z][a-z0-9+.-]*:/i.test(v) && /^[\w-]+(\.[\w-]+)+/.test(v)) campo.value = `https://${v}`;
  }

  /* ── Navigazione ─────────────────────────────────────── */

  function vaiA(i, { focus = true } = {}) {
    const indice = Math.max(0, Math.min(passi.length - 1, i));
    passi.forEach((p, k) => { p.hidden = k !== indice; });
    stato.indice = indice;
    stato.visitati.add(indice);
    const p = passi[indice];
    $('.passo__numero', p).textContent = `${indice + 1} di ${passi.length}`;
    $('#passo-mobile').textContent = `Passo ${indice + 1} di ${passi.length} · ${p.dataset.titolo}`;
    $('#barra').style.width = `${((indice + 1) / passi.length) * 100}%`;
    $('#indietro').disabled = indice === 0;
    $('#avanti').textContent = indice === passi.length - 1 ? 'Invia il brief' : 'Avanti';
    $('#errore-passo').textContent = '';
    if (p.dataset.passo === 'riepilogo') disegnaRiepilogo();
    aggiornaIndice();
    window.scrollTo(0, 0);
    if (focus) $('.passo__titolo', p).focus({ preventScroll: true });
  }

  function avanti() {
    if (stato.indice === passi.length - 1) { invia(); return; }
    const errori = controllaPasso(stato.indice);
    if (errori.length) {
      $('#errore-passo').textContent = 'Completa i campi segnati in rosso.';
      errori[0][0].focus();
      return;
    }
    if (stato.modificato) salva();
    vaiA(stato.indice + 1);
  }

  /* ── Salvataggio ─────────────────────────────────────── */

  function mostraSalvataggio(testo, errore = false) {
    const s = $('#salvataggio');
    s.textContent = testo;
    s.classList.toggle('e-errore', errore);
  }

  function bozzaCorrente() {
    return { versione: 1, passo: stato.indice, dati: leggiModulo(), materiali: materialiPronti() };
  }

  function segnaModifica() {
    if (!stato.pronto) return;
    stato.modificato = true;
    clearTimeout(stato.timer);
    stato.timer = setTimeout(salva, 1200);
  }

  async function salva() {
    clearTimeout(stato.timer);
    if (MODO === 'bloccato' || !stato.pronto) return;
    if (MODO === 'demo') {
      try {
        localStorage.setItem(CHIAVE_LOCALE, JSON.stringify(bozzaCorrente()));
        stato.modificato = false;
        mostraSalvataggio(`Salvato su questo dispositivo alle ${ora()}`);
      } catch (e) {
        mostraSalvataggio('Non riesco a salvare su questo dispositivo', true);
      }
      return;
    }
    mostraSalvataggio('Salvataggio…');
    try {
      await chiama('salva', { metodo: 'POST', corpo: { bozza: bozzaCorrente() } });
      stato.modificato = false;
      mostraSalvataggio(`Salvato alle ${ora()}`);
    } catch (e) {
      mostraSalvataggio(e.stato === 403 ? e.message : 'Non salvato: controlla la connessione. Riprovo da solo.', true);
      if (e.stato !== 403) stato.timer = setTimeout(salva, 8000);
    }
  }

  function salvaSubito() {
    if (!stato.modificato || !stato.pronto) return;
    if (MODO === 'demo') {
      try { localStorage.setItem(CHIAVE_LOCALE, JSON.stringify(bozzaCorrente())); } catch (e) { /* niente */ }
    } else if (MODO === 'server' && navigator.sendBeacon) {
      const corpo = new Blob([JSON.stringify({ bozza: bozzaCorrente() })], { type: 'application/json' });
      navigator.sendBeacon(`${API}?azione=salva&c=${TOKEN}`, corpo);
    }
    stato.modificato = false;
  }

  /* ── Foto e file ─────────────────────────────────────── */

  function materialiPronti() {
    return stato.materiali.filter(m => m.stato === 'pronto').map(({ id, nome, tipo, categoria, mime, dimensione }) => ({ id, nome, tipo, categoria, mime, dimensione }));
  }

  function anteprimaServer(m) {
    return /^image\/(jpeg|png|webp|gif)$/.test(m.mime || '') ? `${API}?azione=anteprima&c=${TOKEN}&id=${m.id}` : '';
  }

  async function riduciImmagine(file) {
    if (!window.createImageBitmap) return null;
    try {
      let bitmap;
      try { bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' }); } catch (e) { bitmap = await createImageBitmap(file); }
      const lato = Math.max(bitmap.width, bitmap.height);
      if (lato <= LATO_MASSIMO && file.size < 1.5 * 1048576 && /jpe?g/i.test(file.type)) { if (bitmap.close) bitmap.close(); return null; }
      const scala = Math.min(1, LATO_MASSIMO / lato);
      const tela = document.createElement('canvas');
      tela.width = Math.round(bitmap.width * scala);
      tela.height = Math.round(bitmap.height * scala);
      const ctx = tela.getContext('2d');
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, tela.width, tela.height);
      ctx.drawImage(bitmap, 0, 0, tela.width, tela.height);
      if (bitmap.close) bitmap.close();
      const blob = await new Promise(r => tela.toBlob(r, 'image/jpeg', 0.86));
      return blob && (blob.size < file.size || scala < 1) ? blob : null;
    } catch (e) {
      return null;
    }
  }

  function caricaSulServer(blob, nome, tipo, categoria, suProgresso) {
    return new Promise((risolvi, rifiuta) => {
      const url = new URL(API, location.href);
      url.searchParams.set('azione', 'file');
      url.searchParams.set('c', TOKEN);
      const dati = new FormData();
      dati.append('file', blob, nome);
      dati.append('tipo', tipo);
      dati.append('categoria', categoria || '');
      const x = new XMLHttpRequest();
      x.open('POST', url);
      x.responseType = 'json';
      x.upload.onprogress = e => { if (e.lengthComputable) suProgresso(e.loaded / e.total); };
      x.onload = () => {
        const d = x.response;
        if (x.status >= 200 && x.status < 300 && d && d.ok) risolvi(d.file);
        else rifiuta(new Error((d && d.errore) || 'Caricamento non riuscito.'));
      };
      x.onerror = () => rifiuta(new Error('Connessione interrotta durante il caricamento.'));
      x.send(dati);
    });
  }

  async function gestisciFile(lista, tipo) {
    const massimo = Number(stato.config.limiti.file_max || 60);
    const mb = Number(stato.config.limiti.mb_file || 15);
    for (const file of Array.from(lista)) {
      if (stato.materiali.length >= massimo) { $('#errore-passo').textContent = `Puoi caricare al massimo ${massimo} file.`; break; }
      if (tipo === 'logo') stato.materiali.filter(m => m.tipo === 'logo').forEach(m => rimuoviMateriale(m, { silenzioso: true }));
      const voce = {
        id: `tmp-${Math.random().toString(36).slice(2, 10)}`,
        nome: file.name, tipo, categoria: tipo === 'foto' ? 'altro' : '',
        mime: file.type, dimensione: file.size,
        stato: 'in_corso', progresso: 0,
        anteprima: /^image\//.test(file.type) && !/svg/.test(file.type) ? URL.createObjectURL(file) : ''
      };
      stato.materiali.push(voce);
      disegnaMateriali();
      try {
        let blob = file;
        let nome = file.name;
        if (tipo === 'foto' && /^image\/(jpeg|png|webp|heic|heif)$/i.test(file.type)) {
          const ridotta = await riduciImmagine(file);
          if (ridotta) { blob = ridotta; nome = `${nome.replace(/\.[^.]+$/, '')}.jpg`; }
        }
        if (blob.size > mb * 1048576) throw new Error(`Troppo grande: massimo ${mb} MB.`);
        if (MODO === 'server') {
          const salvato = await caricaSulServer(blob, nome, tipo, voce.categoria, p => { voce.progresso = p; aggiornaBarra(voce); });
          Object.assign(voce, salvato, { stato: 'pronto', anteprima: voce.anteprima });
        } else {
          Object.assign(voce, { stato: 'pronto', nome, mime: blob.type || voce.mime, dimensione: blob.size });
        }
      } catch (e) {
        voce.stato = 'errore';
        voce.errore = e.message || 'Caricamento non riuscito.';
      }
      disegnaMateriali();
      segnaModifica();
    }
  }

  async function rimuoviMateriale(voce, { silenzioso = false } = {}) {
    stato.materiali = stato.materiali.filter(m => m !== voce);
    if (voce.anteprima && voce.anteprima.startsWith('blob:')) URL.revokeObjectURL(voce.anteprima);
    if (MODO === 'server' && voce.stato === 'pronto' && /^[a-f0-9]{16}$/.test(voce.id)) {
      try { await chiama('elimina', { metodo: 'POST', corpo: { id: voce.id } }); } catch (e) { /* resta sul server: lo pulisce l'agenzia */ }
    }
    if (!silenzioso) { disegnaMateriali(); segnaModifica(); }
  }

  function aggiornaBarra(voce) {
    const barra = document.querySelector(`[data-materiale="${voce.id}"] .miniatura__barra span`);
    if (barra) barra.style.width = `${Math.round(voce.progresso * 100)}%`;
  }

  function disegnaMateriali() {
    $$('[data-elenco]', form).forEach(elenco => {
      const tipo = elenco.dataset.elenco;
      elenco.textContent = '';
      stato.materiali.filter(m => m.tipo === tipo).forEach(voce => {
        const li = el('li', 'miniatura');
        li.dataset.materiale = voce.id;
        if (voce.anteprima && tipo !== 'documento') {
          const img = el('img', 'miniatura__immagine');
          img.src = voce.anteprima;
          img.alt = '';
          img.loading = 'lazy';
          li.append(img);
        } else {
          const estensione = (voce.nome.split('.').pop() || 'file').slice(0, 5);
          li.append(el('div', 'miniatura__segnaposto', estensione));
        }
        const dati = el('div', 'miniatura__dati');
        const nome = el('p', 'miniatura__nome', tipo === 'documento' ? `${voce.nome} · ${peso(voce.dimensione || 0)}` : voce.nome);
        nome.title = voce.nome;
        dati.append(nome);
        if (tipo === 'foto' && voce.stato !== 'errore') {
          const id = `cat-${voce.id}`;
          const lab = el('label', 'vh', `Cosa mostra ${voce.nome}`);
          lab.htmlFor = id;
          const sel = document.createElement('select');
          sel.id = id;
          CATEGORIE_FOTO.forEach(([v, t]) => {
            const o = el('option', null, t);
            o.value = v;
            o.selected = voce.categoria === v;
            sel.append(o);
          });
          sel.addEventListener('change', () => { voce.categoria = sel.value; segnaModifica(); });
          dati.append(lab, sel);
        }
        if (voce.stato === 'in_corso') {
          const barra = el('div', 'miniatura__barra');
          const riempimento = el('span');
          riempimento.style.width = `${Math.round((voce.progresso || 0) * 100)}%`;
          barra.append(riempimento);
          dati.append(barra);
        }
        if (voce.stato === 'errore') dati.append(el('p', 'miniatura__errore', voce.errore));
        const togli = el('button', 'collegamento', voce.stato === 'errore' ? 'Chiudi' : 'Rimuovi');
        togli.type = 'button';
        togli.disabled = voce.stato === 'in_corso';
        togli.addEventListener('click', () => rimuoviMateriale(voce));
        dati.append(togli);
        li.append(dati);
        elenco.append(li);
      });
    });
  }

  /* ── Riepilogo ───────────────────────────────────────── */

  function etichettaDi(campo) {
    if (campo.id) {
      const lab = form.querySelector(`label[for="${CSS.escape(campo.id)}"]`);
      if (lab) return lab.textContent.trim();
    }
    const gruppo = campo.closest('fieldset');
    return gruppo ? $('legend', gruppo).textContent.trim() : '';
  }

  function testoScelta(campo) {
    const lab = campo.closest('label');
    if (!lab) return campo.value;
    const nome = lab.querySelector('b');
    return (nome || lab).textContent.trim();
  }

  function testoValore(campo) {
    if (campo.tagName === 'SELECT') return campo.value ? campo.options[campo.selectedIndex].textContent.trim() : '';
    return campo.value.trim();
  }

  function formatoOrari() {
    if (valoreCampo('contatti.solo_appuntamento')) return 'Solo su appuntamento';
    const righe = GIORNI.map(([k, nome]) => {
      const s = valoreCampo(`contatti.orari.${k}.stato`);
      if (!s) return null;
      if (s === 'chiuso') return `${nome}: chiuso`;
      const fasce = [1, 2].map(n => {
        const d = valoreCampo(`contatti.orari.${k}.dalle${n}`);
        const a = valoreCampo(`contatti.orari.${k}.alle${n}`);
        return d || a ? `${d || '?'}–${a || '?'}` : null;
      }).filter(Boolean);
      return `${nome}: ${fasce.length ? fasce.join(', ') : 'aperto'}`;
    }).filter(Boolean);
    return righe.join('\n');
  }

  function vociDi(unita) {
    if (unita.matches('[data-mostra-se][hidden], [data-escluso][hidden]') || nascosto(unita)) return [];
    const titolo = unita.matches('fieldset') ? $('legend', unita).textContent.trim()
      : unita.matches('details') ? $('summary', unita).textContent.trim()
      : unita.matches('.campo') ? ($('label', unita) || { textContent: '' }).textContent.trim() : '';

    const ripeti = $('[data-ripeti]', unita);
    if (ripeti) {
      const righe = prendi(leggiModulo(), ripeti.dataset.ripeti) || [];
      const testo = righe.map(r => {
        if (ripeti.dataset.ripeti === 'servizi.elenco') return `${r.principale ? '★ ' : ''}${r.nome || ''}${r.prezzo ? ` (${r.prezzo})` : ''}${r.descrizione ? ` — ${r.descrizione}` : ''}`;
        if (ripeti.dataset.ripeti === 'stile.siti_piaciuti') return `${r.url || ''}${r.perche ? ` — ${r.perche}` : ''}`;
        return `${r.nome || ''}${r.ruolo ? `, ${r.ruolo}` : ''}`;
      }).join('\n');
      return testo ? [[titolo, testo]] : [];
    }

    const elenco = $('[data-elenco]', unita);
    if (elenco) {
      const tipo = elenco.dataset.elenco;
      const pronti = stato.materiali.filter(m => m.tipo === tipo && m.stato === 'pronto');
      const extra = $$('input[data-singolo]', unita).filter(c => c.checked && !nascosto(c)).map(testoScelta);
      if (!pronti.length) return extra.length ? [[titolo, extra.join('\n')]] : [];
      if (tipo === 'documento') return [[titolo, pronti.map(m => m.nome).concat(extra).join('\n')]];
      const riquadro = el('div');
      riquadro.append(el('span', null, tipo === 'logo' ? 'Caricato' : `${pronti.length} foto`));
      const foto = el('div', 'sommario__foto');
      pronti.slice(0, 12).forEach(m => {
        if (!m.anteprima) return;
        const img = el('img');
        img.src = m.anteprima;
        img.alt = '';
        foto.append(img);
      });
      if (foto.childElementCount) riquadro.append(foto);
      extra.forEach(t => riquadro.append(el('p', 'sommario__nota', t)));
      return [[titolo, riquadro]];
    }

    if ($('#orari', unita)) {
      const parti = [formatoOrari()];
      const note = valoreCampo('contatti.note_orari');
      if (note) parti.push(`Note: ${note}`);
      const testo = parti.filter(Boolean).join('\n');
      return testo ? [[titolo, testo]] : [];
    }

    if ($('[name="contatti.indirizzo.via"]', unita)) {
      const v = n => valoreCampo(`contatti.indirizzo.${n}`).trim();
      const riga = [v('via'), [v('cap'), v('citta')].filter(Boolean).join(' ')].filter(Boolean).join(', ') + (v('provincia') ? ` (${v('provincia').toUpperCase()})` : '');
      return riga ? [[titolo, riga]] : [];
    }

    const parti = [];
    const visti = new Set();
    $$('[name]', unita).forEach(campo => {
      if (nascosto(campo) || visti.has(campo.name) || campo.type === 'file') return;
      visti.add(campo.name);
      let testo = '';
      if (campo.type === 'radio') {
        const scelto = $$(`[name="${CSS.escape(campo.name)}"]`, unita).find(c => c.checked);
        testo = scelto ? testoScelta(scelto) : '';
      } else if (campo.type === 'checkbox' && !campo.hasAttribute('data-singolo')) {
        testo = $$(`[name="${CSS.escape(campo.name)}"]`, unita).filter(c => c.checked).map(testoScelta).join(', ');
      } else if (campo.type === 'checkbox') {
        testo = campo.checked ? testoScelta(campo) : '';
      } else if (campo.type === 'color') {
        testo = campo.dataset.toccato ? campo.value : '';
      } else {
        testo = testoValore(campo);
      }
      if (!testo) return;
      const sotto = campo.id ? form.querySelector(`label.sottocampo[for="${CSS.escape(campo.id)}"]`) : null;
      const etichetta = sotto && campo.type !== 'radio' ? sotto.textContent.trim() : '';
      parti.push(etichetta ? `${etichetta}${/[?:]$/.test(etichetta) ? ' ' : ': '}${testo}` : testo);
    });
    return parti.length ? [[titolo || etichettaDi($('[name]', unita)), parti.join('\n')]] : [];
  }

  function disegnaRiepilogo() {
    const sommario = $('#sommario');
    sommario.textContent = '';
    passi.slice(0, -1).forEach((p, i) => {
      const sezione = el('section', 'sommario__sezione');
      const testa = el('div', 'sommario__testa');
      const modifica = el('button', 'collegamento', 'Modifica');
      modifica.type = 'button';
      modifica.addEventListener('click', () => vaiA(i));
      testa.append(el('h3', 'sommario__titolo', p.dataset.titolo), modifica);
      sezione.append(testa);
      const voci = $$('.campi > *', p).flatMap(vociDi);
      if (!voci.length) {
        sezione.append(el('p', 'sommario__vuoto', 'Nessuna risposta.'));
      } else {
        const dl = el('dl', 'sommario__dati');
        voci.forEach(([chiave, valore]) => {
          dl.append(el('dt', null, chiave));
          const dd = el('dd');
          if (valore instanceof Node) dd.append(valore); else dd.textContent = valore;
          dl.append(dd);
        });
        sezione.append(dl);
      }
      sommario.append(sezione);
    });
    disegnaMancanze();
  }

  function disegnaMancanze() {
    const d = leggiModulo();
    const pronti = tipo => stato.materiali.filter(m => m.tipo === tipo && m.stato === 'pronto').length;
    const indiceDi = nome => passi.findIndex(p => p.dataset.passo === nome);
    const consigliati = [
      [!!prendi(d, 'attivita.descrizione'), 'Cosa fa l\'attività', 'attivita'],
      [(prendi(d, 'servizi.elenco') || []).length > 0, 'Almeno un servizio', 'servizi'],
      [!!prendi(d, 'servizi.azione'), 'Cosa deve fare chi visita il sito', 'servizi'],
      [!!(prendi(d, 'contatti.telefono') || prendi(d, 'contatti.email_richieste')), 'Un telefono o un\'email per i clienti', 'contatti'],
      [!!prendi(d, 'contatti.solo_appuntamento') || Object.values(prendi(d, 'contatti.orari') || {}).some(g => g && g.stato === 'aperto'), 'Gli orari', 'contatti'],
      [!!prendi(d, 'stile.logo_assente') || pronti('logo') > 0, 'Il logo, oppure la spunta «Non ho un logo»', 'stile'],
      [!!prendi(d, 'materiali.stock_ok') || pronti('foto') >= 3, 'Almeno tre foto', 'materiali'],
      [!!prendi(d, 'legale.ragione_sociale'), 'La ragione sociale', 'legale'],
      [!!prendi(d, 'legale.piva'), 'La partita IVA', 'legale']
    ];
    const elenco = $('#mancanze-elenco');
    elenco.textContent = '';
    consigliati.filter(([ok]) => !ok).forEach(([, testo, passo]) => {
      const li = el('li');
      const b = el('button', 'collegamento', testo);
      b.type = 'button';
      b.addEventListener('click', () => vaiA(indiceDi(passo)));
      li.append(b);
      elenco.append(li);
    });
    $('#mancanze').hidden = !elenco.childElementCount;
  }

  /* ── Invio ───────────────────────────────────────────── */

  function costruisciBrief() {
    const d = leggiModulo();
    d.materiali = Object.assign({}, d.materiali || {}, { file: materialiPronti() });
    return Object.assign({
      versione: 1,
      meta: {
        cliente: stato.link.cliente || '',
        nome: stato.link.nome || '',
        compilato_il: new Date().toISOString(),
        modo: MODO
      }
    }, d);
  }

  function scaricaJson(dati, nomeFile) {
    const blob = new Blob([JSON.stringify(dati, null, 2)], { type: 'application/json' });
    const a = el('a');
    a.href = URL.createObjectURL(blob);
    a.download = nomeFile;
    document.body.append(a);
    a.click();
    setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 1000);
  }

  async function invia() {
    for (let i = 0; i < passi.length; i++) {
      const errori = controllaPasso(i, { segna: false });
      if (errori.length) {
        vaiA(i);
        controllaPasso(i);
        $('#errore-passo').textContent = 'Prima di inviare completa i campi segnati in rosso.';
        errori[0][0].focus();
        return;
      }
    }
    if (stato.materiali.some(m => m.stato === 'in_corso')) {
      $('#errore-passo').textContent = 'Aspetta che finisca il caricamento dei file.';
      return;
    }
    const pulsante = $('#avanti');
    pulsante.disabled = true;
    pulsante.textContent = 'Invio in corso…';
    const brief = costruisciBrief();
    try {
      if (MODO === 'demo') {
        scaricaJson(brief, `brief-${slug(prendi(brief, 'attivita.nome'))}.json`);
        try { localStorage.setItem(CHIAVE_LOCALE, JSON.stringify(bozzaCorrente())); } catch (e) { /* niente */ }
      } else {
        await chiama('salva', { metodo: 'POST', corpo: { bozza: bozzaCorrente() } });
        await chiama('invia', { metodo: 'POST', corpo: { brief } });
      }
      stato.modificato = false;
      mostraEsito(brief);
    } catch (e) {
      $('#errore-passo').textContent = e.message || 'Invio non riuscito. Riprova tra poco.';
    } finally {
      pulsante.disabled = false;
      pulsante.textContent = 'Invia il brief';
    }
  }

  function mostraEsito(brief) {
    form.hidden = true;
    $('#comandi').hidden = true;
    $('#passo-mobile').hidden = true;
    const nome = (prendi(brief, 'compilato_da.nome') || '').split(' ')[0];
    $('#esito-titolo').textContent = nome ? `Grazie, ${nome}. Abbiamo ricevuto tutto.` : 'Grazie, abbiamo ricevuto tutto.';
    if (MODO === 'demo') $('#esito-testo').textContent = 'Modalità dimostrazione: il brief è stato scaricato come file JSON, quello che riceverebbe l\'agenzia. In uso reale arriva sul server insieme a logo e foto, con un avviso via email.';
    mostraSalvataggio(MODO === 'demo' ? '' : `Inviato alle ${ora()}`);
    $('#barra').style.width = '100%';
    const esito = $('#esito');
    esito.hidden = false;
    esito.focus();
  }

  function mostraBlocco(messaggio) {
    form.hidden = true;
    $('#comandi').hidden = true;
    $('#passo-mobile').hidden = true;
    $('.indice').hidden = true;
    if (messaggio) $('#blocco-testo').textContent = messaggio;
    $('#blocco').hidden = false;
  }

  /* ── Eventi ──────────────────────────────────────────── */

  function collegaEventi() {
    form.addEventListener('submit', e => e.preventDefault());
    form.addEventListener('input', e => {
      const t = e.target;
      if (t.type === 'file') return;
      if (t.type === 'color') t.dataset.toccato = '1';
      if (t.id === 'f-att-nome') aggiornaNomeAttivita();
      pulisciErrore(t);
      if (t.dataset.unoTra || t.name === 'compilato_da.telefono') $$('[data-uno-tra]', form).forEach(pulisciErrore);
      segnaModifica();
    });
    form.addEventListener('change', e => {
      const t = e.target;
      if (t.type === 'file') return;
      const gruppo = t.closest('[data-massimo]');
      if (t.type === 'checkbox' && t.checked && gruppo && gruppo.matches('fieldset')) {
        const scelti = $$(`input[type="checkbox"][name="${CSS.escape(t.name)}"]`, gruppo).filter(c => c.checked);
        if (scelti.length > Number(gruppo.dataset.massimo)) {
          t.checked = false;
          $('#errore-passo').textContent = `Puoi sceglierne al massimo ${gruppo.dataset.massimo}.`;
        }
      }
      if (t.name === 'legale.servizi_esterni' && t.checked) {
        $$('input[name="legale.servizi_esterni"]', form).forEach(c => { if ((t.value === 'nessuno') !== (c.value === 'nessuno')) c.checked = false; });
      }
      aggiornaCondizioni();
      segnaModifica();
    });
    form.addEventListener('focusout', e => {
      const t = e.target;
      if (t.type === 'url' || t.name === 'materiali.video') normalizzaUrl(t);
      if (t.dataset.controllo === 'piva') $('#piva-avviso').hidden = !t.value.trim() || pivaValida(t.value);
    });

    $('#avanti').addEventListener('click', avanti);
    $('#indietro').addEventListener('click', () => vaiA(stato.indice - 1));
    $('#riapri').addEventListener('click', () => {
      $('#esito').hidden = true;
      form.hidden = false;
      $('#comandi').hidden = false;
      $('#passo-mobile').hidden = false;
      vaiA(passi.length - 1);
    });

    $('#copia-orari').addEventListener('click', () => {
      ['mar', 'mer', 'gio', 'ven'].forEach(g => {
        ['stato', 'dalle1', 'alle1', 'dalle2', 'alle2'].forEach(c => {
          form.elements[`contatti.orari.${g}.${c}`].value = form.elements[`contatti.orari.lun.${c}`].value;
        });
      });
      aggiornaCondizioni();
      segnaModifica();
    });

    [['#f-foto', 'foto'], ['#f-logo', 'logo'], ['#f-doc', 'documento']].forEach(([sel, tipo]) => {
      const input = $(sel);
      input.addEventListener('change', () => {
        if (input.files.length) gestisciFile(input.files, tipo);
        input.value = '';
      });
    });
    const zona = $('[data-carica="foto"]');
    ['dragenter', 'dragover'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.add('e-sopra'); }));
    ['dragleave', 'drop'].forEach(n => zona.addEventListener(n, e => { e.preventDefault(); zona.classList.remove('e-sopra'); }));
    zona.addEventListener('drop', e => {
      const immagini = Array.from(e.dataTransfer.files || []).filter(f => f.type.startsWith('image/'));
      if (immagini.length) gestisciFile(immagini, 'foto');
    });

    document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'hidden') salvaSubito(); });
    window.addEventListener('pagehide', salvaSubito);
  }

  /* ── Avvio ───────────────────────────────────────────── */

  async function avvia() {
    creaOrari();
    preparaRipeti();
    disegnaIndice();
    collegaEventi();

    if (MODO === 'bloccato') {
      try { const d = await chiama('config'); applicaConfig(d.config); } catch (e) { applicaConfig({}); }
      mostraBlocco();
      return;
    }

    let passoIniziale = 0;
    if (MODO === 'server') {
      mostraSalvataggio('Caricamento…');
      let d;
      try {
        d = await chiama('carica');
      } catch (e) {
        applicaConfig({});
        mostraBlocco(e.stato === 403 ? e.message : 'Non riesco a caricare il modulo. Controlla la connessione e riapri il link.');
        mostraSalvataggio('');
        return;
      }
      stato.link = d.link || {};
      applicaConfig(d.config);
      stato.materiali = (d.materiali || []).map(m => Object.assign({}, m, { stato: 'pronto', anteprima: anteprimaServer(m) }));
      if (d.bozza && d.bozza.dati) {
        compilaModulo(d.bozza.dati);
        const categorie = {};
        (d.bozza.materiali || []).forEach(m => { categorie[m.id] = m.categoria; });
        stato.materiali.forEach(m => { if (categorie[m.id] !== undefined) m.categoria = categorie[m.id]; });
        passoIniziale = Number(d.bozza.passo) || 0;
      } else if (stato.link.nome) {
        $('#f-att-nome').value = stato.link.nome;
      }
      mostraSalvataggio(stato.link.stato === 'inviato' ? `Inviato il ${dataBreve(stato.link.inviato_il)}: puoi aggiornarlo e inviarlo di nuovo` : '');
    } else {
      $('#dove-salva').textContent = 'quello che scrivi resta salvato su questo dispositivo';
      let config = {};
      if (!DA_DISCO) { try { config = (await chiama('config')).config; } catch (e) { /* demo senza server */ } }
      applicaConfig(config);
      stato.link = { cliente: 'demo', nome: parametri.get('nome') || '' };
      let bozza = null;
      try { bozza = JSON.parse(localStorage.getItem(CHIAVE_LOCALE) || 'null'); } catch (e) { bozza = null; }
      if (parametri.has('esempio') && await caricaScript('esempio.js') && window.BRIEF_ESEMPIO) bozza = { dati: window.BRIEF_ESEMPIO, passo: 0 };
      if (bozza && bozza.dati) {
        compilaModulo(bozza.dati);
        passoIniziale = Number(bozza.passo) || 0;
      } else if (stato.link.nome) {
        $('#f-att-nome').value = stato.link.nome;
      }
      if (parametri.has('passo')) passoIniziale = Math.max(0, Number(parametri.get('passo')) - 1 || 0);
      mostraSalvataggio(DA_DISCO ? 'Dimostrazione' : 'Dimostrazione: si salva solo su questo dispositivo');
    }

    if (stato.link.nome) {
      $('#brief-per').textContent = `Per ${stato.link.nome}`;
      $('#brief-per').hidden = false;
    }
    aggiornaCondizioni();
    aggiornaNomeAttivita();
    disegnaMateriali();
    for (let i = 0; i <= passoIniziale; i++) stato.visitati.add(i);
    vaiA(passoIniziale, { focus: false });
    stato.pronto = true;
  }

  avvia();
})();
