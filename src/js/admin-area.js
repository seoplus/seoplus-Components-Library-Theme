import 'bootstrap/js/dist/tooltip';

(function ($) {
	$(document).ready(() => {
		// Tooltip
		$(document).on('mouseover', '[data-bs-toggle="tooltip"]', function () {
			$(this).tooltip({ html: true });
			$(this).tooltip('show');
		});
		// $( "[data-bs-toggle='tooltip']" ).tooltip( { html: true } );

		// Admin Area. Get Footer Default Templates Code
		$('.js-fill-default-options').on('click', function () {
			// eslint-disable-next-line
			var footer_type = $(this).data('template');
			var acf_fields_wrap = $(this).parents('.js-fill-default-options-wrap');
			var confirm_text = 'Your code will be replaced with the default one.\nConfirm your action.';
			var error_text = 'Something went wrong. \nPlease, check the console or talk with the administrator.';

			if (!footer_type) {
				return;
			}
			if (confirm(confirm_text) == false) {
				return;
			}

			jQuery.ajax({
				url: ajaxurl,
				nonce: admin.nonce,
				type: 'post',
				data: {
					action: 'get_default_options_template',
					'footer-type': footer_type,
				},
				success(response) {
					if (response) {
						var acf_textarea = acf_fields_wrap.find('.acf-input textarea');

						acf_textarea.val(response);
					} else {
						alert(error_text);
					}
				},
				error(error) {
					console.log('Error');
				},
			});
		});

		// Init CodeMirror.
		function initCodeMirror() {
			if ( typeof wp !== 'undefined' && wp.codeEditor ) {
				$('.js-code-textarea textarea').each(function () {
					if ( !$(this).data('codemirror-initialized') ) {
						wp.codeEditor.initialize(this, {
							codemirror: {
								lineNumbers: true,
								mode:        'htmlmixed',
								theme:       'default',
							},
						});
						$(this).data('codemirror-initialized', true);
					}
				});
			}
		}

		initCodeMirror();

		// Reinitialize when a new flexible content layout is added
		if ( typeof acf !== 'undefined' ) {
			acf.addAction('append', function ($el) {
				var $newTextarea = $el.find('.js-code-textarea textarea');
				if ($newTextarea.length) {
					initCodeMirror($newTextarea);
				}
			});
		}

		// Update Repeater Accordion Labels Text. 
		/**
		 * 
		 * @param {*} repeaterClass - Class of the repeater element. 
		 * @param {*} customText - Custom text format. Example: Slide {$count} - {$plain_text}. Where {$count} is the number of the slide and {$plain_text} is the default text of the label.
		 * @returns void.
		 */
		function update_repeater_accordion_labels(repeaterClass, customText = '') {
			var repeaterSlides = $(repeaterClass);

			// Check if repeaterClass is empty or the element doesn't exist.
			if (!repeaterClass || repeaterSlides.length === 0) {
				return;
			}

			// Loop through each component.
			repeaterSlides.each(function () {
				var accordionItems = $(this).find('.acf-row');
				var count = 1;

				// Loop through each accordion label.
				accordionItems.each(function () {
					var labels = $(this).find('.acf-accordion-title label');

					// Loop through each label.
					labels.each(function () {
						// Skip 'Team Member' labels
						if ($(this).text() === 'Team Member') {
							return;
						}

						// Use the custom text format if provided.
						if (customText) {
							var plainText = $(this).text();
							var newText = customText
								.replace('{$plain_text}', plainText)
								.replace('{$count}', count);
							$(this).text(newText);
						} else {
							// Default text format if no custom text is provided
							$(this).text($(this).text() + ' #' + count);
						}

						count++;
					});
				});
			});
		}


		update_repeater_accordion_labels('.js-repeater-accordion-label');
		update_repeater_accordion_labels('.js-repeater-hero-slider-label', 'Slide {$count} - {$plain_text}');


		function formatOption(option) {

			if (!option.id) {
				return option.text;
			}
			var $option = $(option.element).data('html');

			return $($option);
		}

		function formatSelection(option) {
			//console.log('Test: ' + $(option.element).text() );

			var $option = $(option.element).data('html');
			return $($option);
		}

		$('[data-name="sp_select_icon"] select').select2({
			templateResult: formatOption,
			templateSelection: formatSelection,
			escapeMarkup: function (markup) {
				return markup;
			}
		});

		if (typeof acf !== 'undefined') {

			// Wysiwyg Block Height.
			acf.add_action(
				'wysiwyg_tinymce_init',
				function (ed, id, mceInit, $field) {

					// Set height of wysiwyg on frontend.
					var minHeight = 100;
					var mceHeight = $(ed.iframeElement).contents().find('html').height();

					if ((mceHeight < minHeight) && mceHeight < 500) {
						mceHeight = minHeight;
					}

					if (mceHeight > 600) {
						mceHeight = 600;
					}

					$(ed.iframeElement).css('height', mceHeight + 'px');
					$(ed.iframeElement).css('min-height', 'initial');
				}
			);
		}

		function setAcfFieldDisabled() {
			var objInputs = $( '.js-acf-field-disabled' );

			objInputs.find('input').each(function(){
				$(this).attr('readonly','readonly');
			})
		}

		setAcfFieldDisabled();

	});
}(jQuery));
