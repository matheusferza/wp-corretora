/**
 * Galeria de fotos do CPT Imóvel — Corretora Val Core
 */
( function( $ ) {
	'use strict';

	$( function() {
		var $preview = $( '#cv-gallery-preview' );
		var $input   = $( '#cv_galeria' );
		var $addBtn  = $( '#cv-add-images' );
		var frame;

		if ( ! $preview.length || ! $input.length || ! $addBtn.length ) {
			return;
		}

		function getIds() {
			return $input.val().split( ',' ).filter( function( id ) {
				return '' !== id;
			} );
		}

		function setIds( ids ) {
			$input.val( ids.join( ',' ) );
		}

		function buildItem( id, url ) {
			var $item = $( '<div class="cvc-gallery__item" data-id="' + id + '">' );
			$item.append( '<img class="cvc-gallery__img" src="' + url + '" alt="">' );
			$item.append( '<button type="button" class="cvc-gallery__remove" aria-label="' + cvcGallery.l10n.remove + '">&times;</button>' );
			return $item;
		}

		$addBtn.on( 'click', function( e ) {
			e.preventDefault();

			if ( frame ) {
				frame.open();
				return;
			}

			frame = wp.media( {
				title: cvcGallery.l10n.title,
				button: { text: cvcGallery.l10n.add },
				library: { type: 'image' },
				multiple: true,
			} );

			frame.on( 'select', function() {
				var attachments = frame.state().get( 'selection' ).toJSON();
				var ids = getIds();

				$.each( attachments, function( index, attachment ) {
					var id = String( attachment.id );

					if ( ids.indexOf( id ) !== -1 ) {
						return;
					}

					ids.push( id );
					var url = ( attachment.sizes && attachment.sizes.thumbnail ) ? attachment.sizes.thumbnail.url : attachment.url;
					$preview.append( buildItem( id, url ) );
				} );

				setIds( ids );
			} );

			frame.open();
		} );

		$preview.on( 'click', '.cvc-gallery__remove', function( e ) {
			e.preventDefault();

			var $item = $( this ).closest( '.cvc-gallery__item' );
			var id = $item.data( 'id' );

			$item.remove();
			setIds( getIds().filter( function( current ) {
				return current !== String( id );
			} ) );
		} );
	} );
} )( jQuery );
