// import dependencies
import $ from 'jquery';
import InitAnimated from './animated';
import Misc from './helpers/misc';

// Function to initialize plugins
module.exports = function initApp () {
	initFoundation();
	initConfigForm();
	(new InitAnimated()).initialize();
}

let document = window.document;

/*
* Initialize foundation
*/
const initFoundation = () => {
	$(document).foundation({
		abide: {
			timeout: 100,
			error_labels: false,
			patterns: {
				'max_char_textarea': /[^\s](.[\n\r]*?){10,}/,
				'min_char_textarea': /[^\s](.[\n\r]*?){10,}/,
				'alpha_numeric_esp': /^[\s\wá-źÁ-Ź]+$/,
				'alpha_dash': /^[a-zA-Z_-]+$/,
				'alpha_num_dash': /^[a-zA-Z0-9_-]+$/,
				'greater_than_zero': /^[1-9]\d*(\.?\d+)?$/,
				'number_positive': /^[0-9]\d*(\.?\d+)?$/,
				'full_year': /[1-9][0-9]{3}/,
				'url_simple': /^(http[s]?:\/\/(www\.)?|ftp:\/\/(www\.)?|www\.){1}([0-9A-Za-z-\.@:%_\+~#=]+)+(\/(.)*)?(\?(.)*)?/i,
				'nickname': /^[a-zA-Z0-9\._-]{0,15}$/,
				'singleText': /[^\s](.|[\n\r])*/i,
				'longText': /[^\s](.[\n\r]*?)*/i,
				'number_format': /^[-+]?\d+((([,.]{1})\d{3})(\3\d{3})*)*([.,]{1}\d+)?$/
			},
			validators: {
				maxLength: function(el, required, parent) {
					// validate required and patterns again
					var el_patterns = this.pattern(el),
						value = el.value.trim(),
						valid_length = (required) ? (el.value.length > 0) : true,
						el_validation = true;
					el_validation = (el_patterns[1].test(value) && valid_length ||
										!required && el.value.length < 1 || $(el).attr('disabled')) ? true : false;

					var $el = $(el),
						textFld = $el.val(),
						maxLength = parseInt( $el.data('maxlen') ) || parseInt( $el.attr('length') ),
						$counter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

					if( $el.data('maxlen') != undefined ) {
						$counter.text( maxLength-textFld.length +' Caracteres' );
						$counter.insertAfter($el);
					}

					return  textFld.length > maxLength || !el_validation ? false : true;
				},
				maxWords: function  (el, required, parent) {
					// validate required and patterns again
					var el_patterns = this.pattern(el),
						value = el.value.trim(),
						valid_length = (required) ? (el.value.length > 0) : true,
						el_validation = true;
					el_validation = (el_patterns[1].test(value) && valid_length ||
										!required && el.value.length < 1 || $(el).attr('disabled')) ? true : false;

					var $el = $(el),
						textFld = $el.val(),
						maxLength = parseInt( $el.data('maxlen') ),
						hasLength = 0,
						$counter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

					hasLength = textFld.length ? Misc.trim(textFld.replace(/\s{2,}|\t/g,' ')).split(' ').length : 0;
					$counter.text( (maxLength-hasLength) +' Palabras' );
					$counter.insertAfter($el);

					return  hasLength > maxLength || !el_validation ? false : true;
				},
				onChecked: function(el, required, parent) {
					var $el = $(el);
					var checked = 0;

					if ( $el.is( ":checkbox" ) ) {

						$( 'input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]:checked' ).each(function(index, el) {
							checked++;
						});

						// validate associated checks
						if( checked ){
							$( 'input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]' ).parent().removeClass('error');
						}else {
							$( 'input[type="checkbox"][data-relchecks="'+ $el.data('relchecks') +'"]' ).parent().addClass('error');
						}
					}

					return checked;
				},
				oneDataMinimun: function (el, required, parent) {
					var $el = $(el),
						quantity = 0;

					$( 'input[data-reldata="'+ $el.data('reldata') +'"]' ).each(function(index, el) {

						if( $(el).val().length && $(el).data('invalid') == undefined )
							quantity++;
					});

					// validate associated checks
					if( quantity ){
						$( 'input[data-reldata="'+ $el.data('reldata') +'"]' ).parent().removeClass('error');
					}else {
						$( 'input[data-reldata="'+ $el.data('reldata') +'"]' ).parent().addClass('error');
					}

					return quantity;
				},
				requiredOf: function(el, required, parent) {
					var $el = $(el);

					var from  = $('#'+ $el.data('requiredof')), //document.getElementById( el.getAttribute(this.add_namespace('data-requiredof')) ).value,
						to    = $el,
						valid = from.length ? (from.val().length || from.is(':checked') ? !!(to.val().length || to.is(':checked')) : true) : true;

					return valid;
				}
			}
		},
		accordion: {
			multi_expand: false,
			toggleable: true
		},
		dropdown: {
			opened: function () {
				// Reposition dropdown using jquery.ui position
				var $dropdown = $(this),
					targetEl = Foundation.libs.dropdown.S(this).data('target');

				var reloadPositions = function ($dropdown, targetEl) {
					var offsetTop = $dropdown.offset().top,
						offsetLeft = $dropdown.offset().left;

					// redefine dropdown arrow
					if( !$dropdown.hasClass('drop-right') && !$dropdown.hasClass('drop-left') ){

						// change arrow direction
						if( Math.round(offsetTop) < Math.round($(targetEl).offset().top) ) {
							$dropdown.removeClass('drop-left drop-right drop-bottom')
									 .addClass('drop-top');
						}else {
							$dropdown.removeClass('drop-left drop-right drop-top')
									 .addClass('drop-bottom');
						}
					}else {
						// change arrow direction
						if( Math.round(offsetLeft) < Math.round($(targetEl).offset().left) ) {
							$dropdown.removeClass('drop-top drop-right drop-bottom')
									 .addClass('drop-left');
						}else {
							$dropdown.removeClass('drop-left drop-right drop-top')
									 .addClass('drop-right');
						}
					}

					// invert arrow
					if( Math.round(offsetLeft) < Math.round($(targetEl).offset().left) ) {
						$dropdown.addClass('arrow-inverted-left');
					}else {
						$dropdown.removeClass('arrow-inverted-left');
					}
					if( Math.round(offsetTop) < Math.round($(targetEl).offset().top) ) {
						$dropdown.addClass('arrow-inverted-top');
					}else {
						$dropdown.removeClass('arrow-inverted-top');
					}

					// calculate pos at target
					var gutterTop = $dropdown.hasClass('drop-top') ? parseFloat($dropdown.css('margin-top')) - $dropdown.outerHeight() : parseFloat($dropdown.css('margin-top')),
						gutterLeft = $dropdown.hasClass('drop-left') ? parseFloat($dropdown.css('margin-left')) - $dropdown.outerWidth() : parseFloat($dropdown.css('margin-left')),
						posAtHorizontal = $dropdown.hasClass('drop-right') ? 'right' : 'left',
						posAtVertical = $dropdown.hasClass('drop-bottom') ? 'bottom' : 'top';

					// set position of the dropdown
					$dropdown.position({
						of: targetEl || $dropdown.offsetParent(),
						my: 'left+'+ gutterLeft +' top+'+ gutterTop,
						at: posAtHorizontal +' '+ posAtVertical,
						collision: 'flip'
					});

					if( typeof callback == 'function' )
						callback.call(null, $dropdown, targetEl);
				}

				// redefine dropdown position
				var cloop = 1;
				do {
					reloadPositions( $dropdown, targetEl );

				}while( ++cloop <= 2 )

				// // redefine dropdown position
				// reloadPositions( $dropdown, targetEl, reloadPositions );
			},
			closed: function () {
				var $dropdown = $(this);

				$dropdown.css('top', '0px');
			}
		}
	});
}

/*
* initialize form config
*/
const initConfigForm = () => {
	// Show maxLength
	$('[data-maxlen]').each(function(index, el) {
		var $el = $(el),
			textFld = $el.val(),
			maxLength = parseInt( $el.data('maxlen') ),
			typeLength = $el.data('abide-validator'),
			hasLength = 0,
			textLen = '',
			$elCounter = $el.next('span.count-field-char').length ? $el.next('span.count-field-char') : $('<span>').addClass('count-field-char');

		switch(typeLength){
			case 'maxLength':
				hasLength = textFld.length;
				textLen = ' Caracteres';
			break;

			case 'maxWords':
				hasLength = textFld.length ? Misc.trim(textFld.replace(/\s{2,}|\t/g,' ')).split(' ').length : 0;
				textLen = ' Palabras';
			break;

			default:
				hasLength = textFld.length; textLen = ' Caracteres';
			break;
		}

		$elCounter.text( (maxLength-hasLength) + textLen );
		$elCounter.insertAfter($el);
	});

	// Initialize Materialize form fields
	Materialize.updateTextFields();
	$('select').material_select();
	$('textarea.materialize-textarea').trigger('autoresize');
	$('input[data-abide-validator*=maxLength], textarea[data-abide-validator*=maxLength], input[length], textarea[length]').characterCounter();
	$('.button-collapse').sideNav();

	// reload plugins
	$('select').trigger('change.select2');

	$(document).off('focus blur', '.tagsinput input');
	$(document).on('focus', '.tagsinput input', function (e) {

		var $inputEl = $(e.target);

		$inputEl.parents('.tagsinput').addClass('is-focused').prev('input').triggerHandler('focus');
	});
	$(document).on('blur', '.tagsinput input', function (e) {

		var $inputEl = $(e.target);

		$inputEl.parents('.tagsinput').removeClass('is-focused');
	});
}
