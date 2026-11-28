/**
 * Officina base: eventi per Tag Manager, banner dei cookie, mappa a richiesta.
 * Nessuna libreria. I nomi degli eventi sono quelli di kit/tracciamento/LEGGIMI.md:
 *   modulo_inviato {id_modulo, nome_modulo}
 *   clic_telefono, clic_whatsapp, clic_email {posizione}
 *   consenso_aggiornato {consenso_statistiche, consenso_marketing}
 * «posizione» è la sezione della pagina: l'attributo data-posizione più vicino, altrimenti
 * la classe sezione-<nome> più vicina (es. sezione-prima-schermata → "prima-schermata"),
 * altrimenti "pagina".
 */
( function () {
	'use strict';

	var w = window;
	var d = document;
	w.dataLayer = w.dataLayer || [];
	if ( typeof w.gtag !== 'function' ) {
		w.gtag = function () {
			w.dataLayer.push( arguments );
		};
	}

	/* ---------- Eventi ---------- */

	function posizione( el ) {
		for ( var n = el; n && n !== d.documentElement; n = n.parentElement ) {
			if ( n.getAttribute && n.getAttribute( 'data-posizione' ) ) {
				return n.getAttribute( 'data-posizione' );
			}
			if ( n.classList ) {
				for ( var i = 0; i < n.classList.length; i++ ) {
					if ( n.classList[ i ].indexOf( 'sezione-' ) === 0 ) {
						return n.classList[ i ].slice( 8 );
					}
				}
			}
		}
		return 'pagina';
	}

	function eventoDelLink( a ) {
		var h = ( a.getAttribute( 'href' ) || '' ).trim().toLowerCase();
		if ( h.indexOf( 'tel:' ) === 0 ) {
			return 'clic_telefono';
		}
		if ( h.indexOf( 'mailto:' ) === 0 ) {
			return 'clic_email';
		}
		if ( h.indexOf( 'whatsapp:' ) === 0 || /^https?:\/\/(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com)\//.test( h ) ) {
			return 'clic_whatsapp';
		}
		return '';
	}

	d.addEventListener(
		'click',
		function ( e ) {
			var a = e.target && e.target.closest ? e.target.closest( 'a[href]' ) : null;
			if ( ! a ) {
				return;
			}
			var evento = eventoDelLink( a );
			if ( evento ) {
				w.dataLayer.push( { event: evento, posizione: posizione( a ) } );
			}
		},
		true
	);

	// Contact Form 7: invio riuscito (la mail è partita).
	d.addEventListener( 'wpcf7mailsent', function ( e ) {
		var t = e.target;
		var form = t && t.tagName === 'FORM' ? t : t && t.querySelector ? t.querySelector( 'form' ) : null;
		var dettagli = e.detail || {};
		w.dataLayer.push( {
			event: 'modulo_inviato',
			id_modulo: String( dettagli.contactFormId || '' ),
			nome_modulo: ( form && form.getAttribute( 'data-nome-modulo' ) ) || '',
		} );
	} );

	/* ---------- Mappa di Google a richiesta ---------- */

	d.addEventListener( 'click', function ( e ) {
		var b = e.target && e.target.closest ? e.target.closest( '.officina-mappa__carica' ) : null;
		if ( ! b ) {
			return;
		}
		var box = b.closest( '.officina-mappa' );
		var f = d.createElement( 'iframe' );
		f.src = box.getAttribute( 'data-officina-mappa' );
		f.title = box.getAttribute( 'data-titolo' ) || 'Mappa';
		f.loading = 'lazy';
		f.referrerPolicy = 'no-referrer-when-downgrade';
		f.setAttribute( 'allowfullscreen', '' );
		box.textContent = '';
		box.appendChild( f );
		box.classList.add( 'is-caricata' );
		f.focus();
	} );

	/* ---------- Banner dei cookie ---------- */

	var banner = d.getElementById( 'officina-cookie' );
	if ( ! banner ) {
		return;
	}
	var html = d.documentElement;
	var versione = banner.getAttribute( 'data-versione' ) || '1';
	var scelte = banner.querySelector( '.officina-cookie__scelte' );
	var spuntaStatistiche = banner.querySelector( 'input[name="statistiche"]' );
	var spuntaMarketing = banner.querySelector( 'input[name="marketing"]' );
	var pulsantePersonalizza = banner.querySelector( '[data-cookie="personalizza"]' );
	var pulsanteSalva = banner.querySelector( '[data-cookie="salva"]' );
	var fuocoPrima = null;

	function leggi() {
		var m = d.cookie.match( /(?:^|; )officina_consenso=([^;]*)/ );
		var p = m ? decodeURIComponent( m[ 1 ] ).split( '.' ) : [];
		return p.length === 3 && p[ 0 ] === versione ? { s: p[ 1 ] === '1', m: p[ 2 ] === '1' } : null;
	}

	function stato( si ) {
		return si ? 'granted' : 'denied';
	}

	// Revoca: toglie i cookie già scritti della categoria revocata, su questo dominio.
	var COOKIE_STATISTICHE = /^(_ga|_gid|_gat)/;
	var COOKIE_MARKETING = /^(_gcl_|_fbp|_fbc)/;
	function togliCookie( schema ) {
		var parti = location.hostname.split( '.' );
		d.cookie.split( '; ' ).forEach( function ( c ) {
			var nome = c.split( '=' )[ 0 ];
			if ( ! schema.test( nome ) ) {
				return;
			}
			d.cookie = nome + '=; Max-Age=0; Path=/';
			for ( var i = 0; i < parti.length - 1; i++ ) {
				d.cookie = nome + '=; Max-Age=0; Path=/; Domain=.' + parti.slice( i ).join( '.' );
			}
		} );
	}

	function mostraScelte( si ) {
		scelte.hidden = ! si;
		pulsanteSalva.hidden = ! si;
		pulsantePersonalizza.hidden = si;
		pulsantePersonalizza.setAttribute( 'aria-expanded', si ? 'true' : 'false' );
	}

	function chiudi() {
		banner.classList.remove( 'is-aperto' );
		html.setAttribute( 'data-consenso', 'dato' );
		if ( fuocoPrima && fuocoPrima.focus ) {
			fuocoPrima.focus();
		}
		fuocoPrima = null;
	}

	function salva( statistiche, marketing ) {
		var prima = leggi();
		d.cookie =
			'officina_consenso=' +
			versione + '.' + ( statistiche ? 1 : 0 ) + '.' + ( marketing ? 1 : 0 ) +
			'; Max-Age=15552000; Path=/; SameSite=Lax' +
			( location.protocol === 'https:' ? '; Secure' : '' );
		w.gtag( 'consent', 'update', {
			analytics_storage: stato( statistiche ),
			ad_storage: stato( marketing ),
			ad_user_data: stato( marketing ),
			ad_personalization: stato( marketing ),
		} );
		w.dataLayer.push( {
			event: 'consenso_aggiornato',
			consenso_statistiche: statistiche ? 'si' : 'no',
			consenso_marketing: marketing ? 'si' : 'no',
		} );
		if ( prima && prima.s && ! statistiche ) {
			togliCookie( COOKIE_STATISTICHE );
		}
		if ( prima && prima.m && ! marketing ) {
			togliCookie( COOKIE_MARKETING );
		}
		chiudi();
	}

	function apri() {
		var c = leggi();
		spuntaStatistiche.checked = !! ( c && c.s );
		spuntaMarketing.checked = !! ( c && c.m );
		mostraScelte( true );
		banner.classList.add( 'is-aperto' );
		spuntaStatistiche.focus();
	}

	banner.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( '[data-cookie]' );
		if ( ! b ) {
			return;
		}
		var azione = b.getAttribute( 'data-cookie' );
		if ( azione === 'accetta' ) {
			salva( true, true );
		} else if ( azione === 'rifiuta' ) {
			salva( false, false );
		} else if ( azione === 'salva' ) {
			salva( spuntaStatistiche.checked, spuntaMarketing.checked );
		} else if ( azione === 'personalizza' ) {
			mostraScelte( true );
			spuntaStatistiche.focus();
		} else if ( azione === 'chiudi' ) {
			// Chiudere senza scegliere vale come rifiuto; se la scelta c'è già, si chiude e basta.
			if ( leggi() ) {
				chiudi();
			} else {
				salva( false, false );
			}
		}
	} );

	banner.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			banner.querySelector( '[data-cookie="chiudi"]' ).click();
		}
	} );

	d.addEventListener( 'click', function ( e ) {
		var a = e.target && e.target.closest ? e.target.closest( '[data-officina-cookie="apri"], a[href$="#preferenze-cookie"]' ) : null;
		if ( ! a ) {
			return;
		}
		e.preventDefault();
		fuocoPrima = a;
		apri();
	} );
} )();
