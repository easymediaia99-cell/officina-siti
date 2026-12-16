/* Abbadia Medica — ricerca nella pagina Visite ed esami. Senza JavaScript la pagina mostra tutto. */
( function () {
	var campo = document.getElementById( 'am-cerca' );
	if ( ! campo ) { return; }
	var voci = Array.prototype.slice.call( document.querySelectorAll( '.am-voce' ) );
	var lettere = Array.prototype.slice.call( document.querySelectorAll( '.am-lettera' ) );
	var esito = document.getElementById( 'am-esito' );
	var vuoto = document.getElementById( 'am-vuoto' );
	var modulo = campo.form;
	var norma = function ( t ) {
		return ( t || '' ).toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ).replace( /\s+/g, ' ' ).trim();
	};
	voci.forEach( function ( v ) { v.dataset.testo = norma( v.textContent ); } );

	function filtra( apri ) {
		var q = norma( campo.value );
		var parole = q ? q.split( ' ' ) : [];
		var trovate = 0;
		voci.forEach( function ( v ) {
			var ok = parole.every( function ( p ) { return v.dataset.testo.indexOf( p ) !== -1; } );
			v.hidden = ! ok;
			if ( ok ) { trovate++; }
		} );
		lettere.forEach( function ( l ) {
			var visibili = l.querySelectorAll( '.am-voce:not([hidden])' ).length;
			l.hidden = visibili === 0;
			var link = document.querySelector( '.am-indice a[href="#' + l.id + '"]' );
			if ( link ) { link.hidden = visibili === 0; }
		} );
		if ( esito ) {
			esito.textContent = q ? ( trovate === 1 ? '1 risultato' : trovate + ' risultati' ) : '';
		}
		if ( vuoto ) { vuoto.hidden = trovate !== 0; }
		if ( apri && q && trovate > 0 && trovate <= 3 ) {
			voci.forEach( function ( v ) { if ( ! v.hidden ) { v.open = true; } } );
		}
	}

	function vaiAlleVoci() {
		var s = document.querySelector( '.sezione-specialita' );
		if ( ! s ) { return; }
		var piano = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		s.scrollIntoView( { behavior: piano ? 'auto' : 'smooth', block: 'start' } );
	}

	var attesa;
	campo.addEventListener( 'input', function () {
		clearTimeout( attesa );
		attesa = setTimeout( function () { filtra( false ); }, 120 );
	} );
	if ( modulo ) {
		modulo.addEventListener( 'submit', function ( e ) { e.preventDefault(); filtra( true ); vaiAlleVoci(); } );
	}

	var parametri = new URLSearchParams( window.location.search );
	if ( parametri.get( 'cerca' ) ) {
		campo.value = parametri.get( 'cerca' );
		filtra( true );
		vaiAlleVoci();
	}

	function apriDaIndirizzo() {
		if ( ! window.location.hash ) { return; }
		var v = document.getElementById( decodeURIComponent( window.location.hash.slice( 1 ) ) );
		if ( v && v.classList.contains( 'am-voce' ) ) { v.open = true; }
	}
	apriDaIndirizzo();
	window.addEventListener( 'hashchange', apriDaIndirizzo );
} )();
