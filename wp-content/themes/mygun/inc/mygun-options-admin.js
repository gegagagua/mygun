/* MyGun Content — media picker for image fields, and repeater rows */
( function ( $ ) {
	'use strict';

	/* ----------------------------------------------------------- *
	 * Media picker
	 * ----------------------------------------------------------- */

	$( document ).on( 'click', '.mygun-image-select', function ( e ) {
		e.preventDefault();

		var $field = $( this ).closest( '.mygun-image-field' );
		var frame  = wp.media( {
			title: 'Select image',
			button: { text: 'Use this image' },
			library: { type: 'image' },
			multiple: false
		} );

		frame.on( 'select', function () {
			var attachment = frame.state().get( 'selection' ).first().toJSON();
			var url = ( attachment.sizes && attachment.sizes.medium ) ? attachment.sizes.medium.url : attachment.url;
			$field.find( '.mygun-image-id' ).val( attachment.id );
			$field.find( '.mygun-image-preview' ).html( '<img src="' + url + '" />' );
			$field.find( '.mygun-image-remove' ).show();
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.mygun-image-remove', function ( e ) {
		e.preventDefault();
		var $field = $( this ).closest( '.mygun-image-field' );
		$field.find( '.mygun-image-id' ).val( '' );
		$field.find( '.mygun-image-preview' ).empty();
		$( this ).hide();
	} );

	/* ----------------------------------------------------------- *
	 * Repeaters
	 * ----------------------------------------------------------- */

	function escapeRegExp( string ) {
		return string.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
	}

	/**
	 * Renumber every input in a repeater so the posted array stays sequential
	 * after rows are added, removed or dragged.
	 */
	function reindex( $repeater ) {
		var prefix = 'mygun_field[' + $repeater.data( 'key' ) + ']';
		var re     = new RegExp( '^' + escapeRegExp( prefix ) + '\\[[^\\]]*\\]' );

		$repeater.children( '.mygun-repeater-rows' ).children( '.mygun-repeater-row' ).each( function ( index ) {
			$( this ).find( 'input, textarea, select' ).each( function () {
				var name = $( this ).attr( 'name' );
				if ( name ) {
					$( this ).attr( 'name', name.replace( re, prefix + '[' + index + ']' ) );
				}
			} );
			$( this ).find( '.mygun-repeater-row-number' ).text( index + 1 );
		} );
	}

	$( document ).on( 'click', '.mygun-repeater-add', function ( e ) {
		e.preventDefault();

		var $repeater = $( this ).closest( '.mygun-repeater' );
		var html      = $repeater.children( '.mygun-repeater-template' ).html();

		$repeater.children( '.mygun-repeater-rows' ).append( html );
		reindex( $repeater );
	} );

	$( document ).on( 'click', '.mygun-repeater-remove', function ( e ) {
		e.preventDefault();

		var $repeater = $( this ).closest( '.mygun-repeater' );
		$( this ).closest( '.mygun-repeater-row' ).remove();
		reindex( $repeater );
	} );

	$( function () {
		$( '.mygun-repeater' ).each( function () {
			var $repeater = $( this );
			reindex( $repeater );

			if ( $.fn.sortable ) {
				$repeater.children( '.mygun-repeater-rows' ).sortable( {
					handle: '.mygun-repeater-handle',
					axis: 'y',
					placeholder: 'mygun-repeater-placeholder',
					forcePlaceholderSize: true,
					update: function () {
						reindex( $repeater );
					}
				} );
			}
		} );
	} );
} )( jQuery );
