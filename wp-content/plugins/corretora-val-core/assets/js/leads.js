/**
 * Formulário de leads — Corretora Val Core
 */
( function() {
	'use strict';

	document.querySelectorAll( '[data-cv-lead-form]' ).forEach( function( form ) {
		var statusEl = form.querySelector( '.cv-lead-form__status' );
		var submitBtn = form.querySelector( 'button[type="submit"]' );

		function setStatus( message, isError ) {
			if ( ! statusEl ) {
				return;
			}

			statusEl.textContent = message;
			statusEl.classList.toggle( 'is-error', !! isError );
		}

		form.addEventListener( 'submit', function( event ) {
			event.preventDefault();

			var nome = ( form.querySelector( 'input[name="nome"]' ).value || '' ).trim();
			var email = ( form.querySelector( 'input[name="email"]' ).value || '' ).trim();
			var telefone = ( form.querySelector( 'input[name="telefone"]' ).value || '' ).trim();

			if ( ! nome || ( ! email && ! telefone ) ) {
				setStatus( cvLeads.messages.error, true );
				return;
			}

			if ( submitBtn ) {
				submitBtn.disabled = true;
			}

			var data = new FormData( form );
			data.append( 'action', 'cv_lead_submit' );
			data.append( 'nonce', cvLeads.nonce );

			fetch( cvLeads.ajaxUrl, {
				method: 'POST',
				body: data,
			} )
				.then( function( response ) {
					return response.json();
				} )
				.then( function( result ) {
					if ( result && result.success ) {
						setStatus( result.data.message || cvLeads.messages.success, false );
						form.reset();
					} else {
						var msg = ( result && result.data && result.data.message ) || cvLeads.messages.error;
						setStatus( msg, true );
					}
				} )
				.catch( function() {
					setStatus( cvLeads.messages.error, true );
				} )
				.finally( function() {
					if ( submitBtn ) {
						submitBtn.disabled = false;
					}
				} );
		} );
	} );
} )();
