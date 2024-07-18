import 'bootstrap/js/dist/tooltip';

( function( $ ) {
	$( document ).ready( () => {
		// Tooltip
		$( document ).on( 'mouseover', '[data-bs-toggle="tooltip"]', function() {
			$( this ).tooltip( { html: true } );
			$( this ).tooltip( 'show' );
		} );
		// $( "[data-bs-toggle='tooltip']" ).tooltip( { html: true } );

		// Admin Area. Get Footer Default Templates Code
		$( '.js-fill-default-options' ).on( 'click', function() {
			// eslint-disable-next-line
			var footer_type = $( this ).data( 'template' );
			var acf_fields_wrap = $( this ).parents( '.js-fill-default-options-wrap' );
			var confirm_text = 'Your code will be replaced with the default one.\nConfirm your action.';
			var error_text = 'Something went wrong. \nPlease, check the console or talk with the administrator.';

			if ( ! footer_type ) {
				return;
			}
			if ( confirm( confirm_text ) == false ) {
				return;
			}

			jQuery.ajax( {
				url:   ajaxurl,
				nonce: admin.nonce,
				type:  'post',
				data:  {
					action:        'get_default_options_template',
					'footer-type': footer_type,
				},
				success( response ) {
					if ( response ) {
						var acf_textarea = acf_fields_wrap.find( '.acf-input textarea' );

						acf_textarea.val( response );
					} else {
						alert( error_text );
					}
				},
				error( error ) {
					console.log( 'Error' );
				},
			} );
		} );

		// Init CodeMirror.
		// This is the default WP library that beautifies the textarea code.
		// wp.codeEditor.initialize($('.js-code-textarea textarea'), cm_settings);


		// Update Repeater Accordion Labels Text. 
		function update_repeater_accordion_labels () {
			var repeaterAccordion = $('.js-repeater-accordion-label');

			repeaterAccordion.each( function() {
				var labels = $( this ).find( '.acf-fields > .acf-field-accordion' );
				var count  = 1;

				labels.each( function() {
					var label = $(this).find( '.acf-accordion-title label' );

					label.text( label.text() + ' #' + count );

					count++;
				} );

			} );
		}

		update_repeater_accordion_labels()
		
	} );
}( jQuery ) );
