/**
 * Galeria de imóveis — single-imovel.php
 */
( function() {
	'use strict';

	var galleries = document.querySelectorAll( '[data-cv-gallery]' );

	galleries.forEach( function( gallery ) {
		var main = gallery.querySelector( '[data-cv-gallery-main]' );
		var thumbs = gallery.querySelectorAll( '[data-cv-gallery-thumb]' );

		if ( ! main || thumbs.length === 0 ) {
			return;
		}

		thumbs.forEach( function( thumb ) {
			thumb.addEventListener( 'click', function() {
				thumbs.forEach( function( t ) {
					t.classList.remove( 'is-active' );
				} );

				thumb.classList.add( 'is-active' );
				main.src = thumb.dataset.src;
				main.alt = thumb.dataset.alt || '';
			} );
		} );
	} );
} )();
