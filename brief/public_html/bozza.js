/* Richiesta di bozza — modulo interno del team. Officina siti (Sharp Metrics Agency). */
(function () {
  'use strict';

  const API = 'richiesta.php';
  const LATO_MASSIMO = 2400;
  const CHIAVE = new URLSearchParams(location.search).get('k') || '';
  const $ = s => document.querySelector(s);
  let limiti = { file: 15, mb: 15 };

  function mostra(id) {
    ['#non-valido', '#richiesta', '#fatto'].forEach(s => { $(s).hidden = s !== id; });
    const titolo = $(id + ' .passo__titolo');
    if (titolo) titolo.focus({ preventScroll: true });
  }

  function marchio(cfg) {
    if (/^#[0-9a-f]{6}$/i.test(cfg.colore || '')) document.documentElement.style.setProperty('--accento', cfg.colore);
    const box = $('#marchio');
    const nome = cfg.agenzia || 'Officina siti';
    const testo = () => { box.textContent = ''; const s = document.createElement('span'); s.className = 'marchio__nome'; s.textContent = nome; box.append(s); };
    if (!cfg.logo) { testo(); return; }
    const img = new Image();
    img.src = cfg.logo;
    img.alt = nome;
    img.className = 'marchio__logo';
    img.onerror = testo;
    box.textContent = '';
    box.append(img);
  }

  async function riduciImmagine(file) {
    if (!window.createImageBitmap || !/^image\/(jpeg|png|webp|heic|heif)$/i.test(file.type)) return file;
    try {
      let bitmap;
      try { bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' }); } catch (e) { bitmap = await createImageBitmap(file); }
      const lato = Math.max(bitmap.width, bitmap.height);
      if (lato <= LATO_MASSIMO && file.size < 1.5 * 1048576 && /jpe?g/i.test(file.type)) { if (bitmap.close) bitmap.close(); return file; }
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
      if (!blob || (blob.size >= file.size && scala === 1)) return file;
      return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' });
    } catch (e) {
      return file;
    }
  }

  function errore(testo, campo) {
    const box = $('#errore');
    box.textContent = testo;
    box.hidden = !testo;
    document.querySelectorAll('[aria-invalid]').forEach(c => c.removeAttribute('aria-invalid'));
    if (campo) { campo.setAttribute('aria-invalid', 'true'); campo.focus(); }
  }

  function invia(dati) {
    return new Promise((risolvi, rifiuta) => {
      const url = new URL(API, location.href);
      url.searchParams.set('azione', 'invia');
      url.searchParams.set('k', CHIAVE);
      const xhr = new XMLHttpRequest();
      xhr.open('POST', url);
      xhr.responseType = 'json';
      xhr.upload.onprogress = e => { if (e.lengthComputable) $('#stato').textContent = `Invio… ${Math.round(e.loaded / e.total * 100)}%`; };
      xhr.onload = () => {
        const r = xhr.response || {};
        if (xhr.status === 200 && r.ok) risolvi(r);
        else rifiuta(new Error(r.errore || 'Invio non riuscito: riprova tra poco.'));
      };
      xhr.onerror = () => rifiuta(new Error('Connessione assente: riprova quando sei in linea. Quello che hai scritto resta qui.'));
      xhr.send(dati);
    });
  }

  async function quandoInvia(evento) {
    evento.preventDefault();
    errore('');
    const modulo = $('#richiesta');
    for (const id of ['nome', 'settore', 'citta', 'chi']) {
      const campo = $('#' + id);
      if (!campo.value.trim()) { errore('Compila i campi con l\'asterisco.', campo); return; }
    }
    const logo = $('#logo').files[0];
    const foto = Array.from($('#foto').files);
    if (foto.length + (logo ? 1 : 0) > limiti.file) { errore(`Al massimo ${limiti.file} file in tutto.`, $('#foto')); return; }

    const pulsante = $('#invia');
    pulsante.disabled = true;
    $('#stato').textContent = foto.length ? 'Preparo le foto…' : 'Invio…';
    try {
      const dati = new FormData();
      ['nome', 'settore', 'citta', 'sito', 'profili', 'note', 'stile', 'chi'].forEach(id => dati.append(id, modulo.elements[id].value));
      if (logo) dati.append('logo', logo, logo.name);
      for (const f of foto) {
        const pronto = await riduciImmagine(f);
        if (pronto.size > limiti.mb * 1048576) throw new Error(`«${f.name}» supera ${limiti.mb} MB.`);
        dati.append('foto[]', pronto, pronto.name);
      }
      try { localStorage.setItem('officina-chi', modulo.elements.chi.value.trim()); } catch (e) { /* niente */ }
      const r = await invia(dati);
      $('#fatto-testo').textContent = `La richiesta per ${r.nome} è arrivata${r.avviso ? ' ed è partito l\'avviso email' : ''}. Per costruire la bozza, in Claude si scrive «bozza per ${r.nome}».`;
      modulo.reset();
      mostra('#fatto');
    } catch (e) {
      errore(e.message);
    } finally {
      pulsante.disabled = false;
      $('#stato').textContent = '';
    }
  }

  async function avvio() {
    if (!/^[a-f0-9]{32,64}$/.test(CHIAVE)) { mostra('#non-valido'); return; }
    try {
      const url = new URL(API, location.href);
      url.searchParams.set('azione', 'verifica');
      url.searchParams.set('k', CHIAVE);
      const risposta = await fetch(url, { cache: 'no-store' });
      const r = await risposta.json();
      if (!r.ok) { mostra('#non-valido'); return; }
      marchio(r.config || {});
      if (r.limiti) limiti = r.limiti;
    } catch (e) {
      mostra('#non-valido');
      return;
    }
    try { const chi = localStorage.getItem('officina-chi'); if (chi) $('#chi').value = chi; } catch (e) { /* niente */ }
    $('#richiesta').addEventListener('submit', quandoInvia);
    $('#altra').addEventListener('click', () => { errore(''); const chi = $('#chi'); try { chi.value = localStorage.getItem('officina-chi') || ''; } catch (e) { /* niente */ } mostra('#richiesta'); });
    mostra('#richiesta');
  }

  avvio();
})();
