/**
 * Home di La Tua Reputazione: confronto, indice a cinque stelle, demo a richiesta.
 */
( function () {
	'use strict';

	var d = document;
	var tutti = function ( q ) {
		return Array.prototype.slice.call( d.querySelectorAll( q ) );
	};

	/* Confronto «Senza cura / Seguita da noi» */
	var scelte = tutti( '.scelta button' );
	scelte.forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			scelte.forEach( function ( x ) {
				x.setAttribute( 'aria-pressed', String( x === b ) );
			} );
			tutti( '.scheda [data-s]' ).forEach( function ( x ) {
				x.hidden = x.getAttribute( 'data-s' ) !== b.getAttribute( 'data-v' );
			} );
		} );
	} );

	/* Le stelle si riempiono scorrendo i cinque lavori */
	var lavori = tutti( '.lavoro' );
	var voci = tutti( '.indice a' );
	var attesa = false;
	function stelle() {
		var n = 0;
		attesa = false;
		lavori.forEach( function ( l, i ) {
			if ( l.getBoundingClientRect().top < window.innerHeight * 0.5 ) {
				n = i + 1;
			}
		} );
		voci.forEach( function ( v, i ) {
			v.classList.toggle( 'fatto', i < n );
			if ( i === n - 1 ) {
				v.setAttribute( 'aria-current', 'true' );
			} else {
				v.removeAttribute( 'aria-current' );
			}
		} );
	}
	window.addEventListener( 'scroll', function () {
		if ( ! attesa ) {
			attesa = true;
			window.requestAnimationFrame( stelle );
		}
	}, { passive: true } );
	stelle();

	/* Demo: si carica nella pagina solo al clic. Il secondo clic la apre in una scheda nuova. */
	var demo = d.querySelector( '.tr-demo a' );
	if ( demo ) {
		demo.addEventListener( 'click', function apri( e ) {
			if ( e.metaKey || e.ctrlKey || e.shiftKey ) {
				return;
			}
			e.preventDefault();
			var f = d.createElement( 'iframe' );
			f.src = demo.href;
			f.title = 'Demo della piattaforma La Tua Reputazione';
			demo.closest( '.riquadro' ).appendChild( f );
			demo.textContent = 'Apri a tutto schermo';
			demo.target = '_blank';
			demo.rel = 'noopener';
			demo.removeEventListener( 'click', apri );
		} );
	}
}() );
