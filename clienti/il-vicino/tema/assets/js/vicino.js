/**
 * Il Vicino: lo slider della galleria in home e il pulsante «Top» per tornare in cima.
 * Senza questo script la galleria resta una fila di foto da scorrere col dito o col trackpad.
 */
( function () {
	'use strict';

	var piano = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ? 'auto' : 'smooth';

	/* ---------- Slider: frecce, contatore e barra di avanzamento ---------- */

	function due( n ) {
		return ( n < 10 ? '0' : '' ) + n;
	}

	document.querySelectorAll( '.vi-slider' ).forEach( function ( fila ) {
		var foto = Array.prototype.slice.call( fila.querySelectorAll( ':scope > figure' ) );
		if ( foto.length < 2 ) {
			return;
		}

		fila.setAttribute( 'role', 'region' );
		fila.setAttribute( 'aria-label', 'Galleria fotografica, ' + foto.length + ' foto' );
		fila.setAttribute( 'tabindex', '0' );

		var comandi = document.createElement( 'div' );
		comandi.className = 'vi-slider__comandi';
		comandi.innerHTML =
			'<p class="vi-slider__conta" aria-live="polite"><span class="vi-slider__ora">01</span> / ' + due( foto.length ) + '</p>' +
			'<div class="vi-slider__avanzamento" aria-hidden="true"><span></span></div>' +
			'<button type="button" class="vi-slider__freccia" data-passo="-1" aria-label="Foto precedente">←</button>' +
			'<button type="button" class="vi-slider__freccia" data-passo="1" aria-label="Foto successiva">→</button>';
		fila.insertAdjacentElement( 'afterend', comandi );

		var ora = comandi.querySelector( '.vi-slider__ora' );
		var barra = comandi.querySelector( '.vi-slider__avanzamento span' );
		var indietro = comandi.querySelector( '[data-passo="-1"]' );
		var avanti = comandi.querySelector( '[data-passo="1"]' );
		var attesa = false;

		function margine() {
			return parseFloat( getComputedStyle( fila ).paddingLeft ) || 0;
		}

		function attuale() {
			var inizio = fila.getBoundingClientRect().left + margine();
			var migliore = 0;
			var distanza = Infinity;
			foto.forEach( function ( f, i ) {
				var d = Math.abs( f.getBoundingClientRect().left - inizio );
				if ( d < distanza ) {
					distanza = d;
					migliore = i;
				}
			} );
			return migliore;
		}

		function aggiorna() {
			attesa = false;
			var massimo = fila.scrollWidth - fila.clientWidth;
			var allaFine = fila.scrollLeft >= massimo - 2;
			var i = allaFine ? foto.length - 1 : attuale();
			ora.textContent = due( i + 1 );
			barra.style.transform = 'scaleX(' + ( massimo > 0 ? Math.max( 0.08, fila.scrollLeft / massimo ) : 1 ) + ')';
			indietro.disabled = fila.scrollLeft <= 2;
			avanti.disabled = allaFine;
		}

		function vai( passo ) {
			var i = Math.min( foto.length - 1, Math.max( 0, attuale() + passo ) );
			var x = fila.scrollLeft + foto[ i ].getBoundingClientRect().left - fila.getBoundingClientRect().left - margine();
			fila.scrollTo( { left: x, behavior: piano } );
		}

		indietro.addEventListener( 'click', function () {
			vai( -1 );
		} );
		avanti.addEventListener( 'click', function () {
			vai( 1 );
		} );
		fila.addEventListener( 'keydown', function ( e ) {
			if ( e.target !== fila ) {
				return;
			}
			if ( 'ArrowRight' === e.key || 'ArrowLeft' === e.key ) {
				e.preventDefault();
				vai( 'ArrowRight' === e.key ? 1 : -1 );
			}
		} );
		fila.addEventListener( 'scroll', function () {
			if ( ! attesa ) {
				attesa = true;
				window.requestAnimationFrame( aggiorna );
			}
		}, { passive: true } );
		window.addEventListener( 'resize', aggiorna );
		aggiorna();
	} );

	/* ---------- Pulsante «Top» ---------- */

	var su = document.createElement( 'button' );
	su.type = 'button';
	su.className = 'vi-su';
	su.setAttribute( 'aria-label', 'Torna in cima alla pagina' );
	su.innerHTML = '<span aria-hidden="true">↑</span> Top';
	document.body.appendChild( su );

	var soglia = 600;
	var giro = false;

	function mostra() {
		giro = false;
		su.classList.toggle( 'is-visibile', window.scrollY > soglia );
	}

	window.addEventListener( 'scroll', function () {
		if ( ! giro ) {
			giro = true;
			window.requestAnimationFrame( mostra );
		}
	}, { passive: true } );
	mostra();

	su.addEventListener( 'click', function () {
		window.scrollTo( { top: 0, behavior: piano } );
		var logo = document.querySelector( 'header a' );
		if ( logo ) {
			logo.focus( { preventScroll: true } );
		}
	} );
}() );
