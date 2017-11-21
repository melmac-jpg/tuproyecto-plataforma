/**
* Class MarketPlacePurchaseEvaluationView extends of Backbone View
* @author TuProyecto || Desarrolladores : @xindykatalina, @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.MarketPlacePurchaseEvaluationView = Backbone.View.extend({

		el: '#marketplace-content',
		template: _.template( ($('#marketplace-purchase-evaluation-tpl').html() || '') ),
		events: {
			'submit #form-create-eval-purchase': 'onStore'
		},
		parameters: {
		   tab: ''
		},

		/**
		* Constructor Method
		*/
		initialize : function(opts) {
			_.bindAll(this, 'onReadyFile');

			//Init parameters
			if(!_.isUndefined(opts) && _.isObject(opts.parameters))
				this.parameters = $.extend({},this.parameters, opts.parameters);

			//Init parameters
			this.configAlert = {
				'wrapper': '#main-wrap',
				'closeTime': 6000,
				'speedOpen': 500,
				'speedClose': 500
			};

			this.evaluationPurchaseModel = new app.EvaluationPurchaseModel();
			this.$buttonRegistration = this.$('.register-calification');

			// Events Listener
			this.listenTo( this.model, 'change', this.render );
			this.listenTo( this.model, 'request', this.loadSpinner );
			this.listenTo( this.model, 'sync', this.responseServer );

			this.listenTo( this.evaluationPurchaseModel, 'request', this.loadSpinner );
			this.listenTo( this.evaluationPurchaseModel, 'sync', this.responseServerRegistration );
		},

		/*
		* Render View Element
		*/
		render: function() {

			var attributes = this.model.toJSON();
			attributes.tab = this.parameters.tab;

			this.$el.html( this.template(attributes) );

			// Initialize reference to elements

			// fires plugins and functions
			this.ready();

			// render uploadaers
			this.renderUploaderFile();

			return this;
		},

		/**
		* fires libraries js
		*/
		ready: function () {
			// fires fuctions plugin
			if( _.has($.fn, 'foundation') ) {
				$(document).foundation('abide', 'reflow');
				$(document).foundation('dropdown', 'reflow');
				$(document).foundation('tooltip', 'reflow');
			}

			// reload plugins
			if( _.has($.fn, 'select2') && typeof window.initComponent.select2Trigger == 'function' )
				window.initComponent.select2Trigger();

			if( _.has($.fn, 'dotdotdot') && typeof window.initComponent.configEllipsis == 'function' )
				window.initComponent.configEllipsis();

			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();
		},

		/**
		* Load spinner on the request
		*/
		loadSpinner: function () {
			 window.Misc.setSpinner( this.$el );
		},

		/**
		* response of the server
		*/
		responseServer: function ( model, resp, opts ) {
			window.Misc.removeSpinner({
				'wrap': this.$el,
				'direct': true
			});
		},

		/**
		* Event Items Evaluation Purchase
		*/
		onStore: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson( e.target );
			data.referee = this.parameters.tab;

			this.evaluationPurchaseModel.save( data, {patch: true, wait:true} );
		},

		/**
		* response of the server model evaluation purchase
		*/
		responseServerRegistration: function ( model, resp, opts ) {
			// response success or error
			var type = resp.success ? 'success' : 'alert',
				text = resp.success ?
					(resp.message !== undefined ? resp.message : '...')
					: resp.errors;

			if( _.isObject( resp.errors ) ){

				var listError = '<ul>';

				$.each(resp.errors, function(field, item) {
					 listError += '<li>'+ item[0] +'</li>';
				});
				listError += '</ul>';

				text = listError;
			}

			var config = {
				'text': text,
				'type': type
			};
			_.extend( this.configAlert, config );

			//complete proccess
			window.Misc.removeSpinner({
				'wrap': this.$el,
				'direct': false,
				'callback': (function (conf, re, _this) {
					return function () {
						_this.$buttonRegistration.removeClass('disabled');
						if(!_.isUndefined(re.success)) {
							if( re.success ){
								// Redirect to Content
								Backbone.history.navigate(_this.model.get('part') == 'seller' ? Route.route('marketplace.ventas.index') : Route.route('marketplace.compras.index'), { trigger:true })
							}
							window.Misc.showAlertBox( conf );
						}
					}
				})(this.configAlert, resp, this)
			});
		},

		/**
        * render files uploader
        */
        renderUploaderFile: function () {

            var _this = this;

            this.$('.uploader-attachments-deliverables').each(function(index, element) {

            	var $element = $(element),
            		dataDeliverable = _this.model.get('acuerdos_adjuntos')[index];

	            $element.fineUploader({
	                debug: false,
	                template: 'qq-attachment-uploader-template',
	                request: {
	                    inputName: 'file',
	                    endpoint: window.Misc.urlFull(Route.route('adjunto.entregable.index')),
	                    customHeaders: {
	                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
	                        'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
	                    },
	                    params: {
	                        '_token': $('meta[name="csrf-token"]').attr('content'),
	                        'codigo_entregable_acuerdo': dataDeliverable['codigo_entregable_acuerdo']
	                    }
	                },
	                // form: {
	                //     element: 'form-create-eval-purchase',
	                //     interceptSubmit: true
	                // },
	                thumbnails: {
	                    placeholders: {
	                        waitingPath: window.Misc.urlFull('img/waiting-generic.png'),
	                        notAvailablePath: window.Misc.urlFull('img/not_available-generic.png')
	                    }
	                },
	                autoUpload: true,
	                multiple: false,
	                validation: {
	                    allowedExtensions: ['pdf', 'txt', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'png', 'jpg'],
	                    itemLimit: 0,
						stopOnFirstInvalidFile: false,
	                    sizeLimit: (8 * 1024) * 1024 // 50 kB = 50 * 1024 bytes
	                },
	                // Events handlers
	                callbacks: {
	                    onSubmitted: _this.onReadyFile,
	                    onComplete: function (id, name, resp) {

	                    	_.extend(dataDeliverable, resp);

	                    	var $itemFile = $element.fineUploader('getItemByFileId', id);

				            $element.fineUploader('setUuid', id, dataDeliverable.codigo_entregable_acuerdo);
				            $element.find('.qq-attachment-required').val(dataDeliverable.direccion_adjunto);

				            _this.itemWasLoaded($itemFile, resp);
	                    },
	                    onStatusChange: function (id, oldStatus, newStatus) {

	                    	if(newStatus == qq.status['UPLOAD_SUCCESSFUL']) {

	                    		if( _this.parameters.tab == 'compras') {
		                    		$element.find('.qq-upload-button-selector').addClass('qq-hide');
			                    	$element.find('.qq-download-button')
			                    			.removeClass('qq-hide')
			                    			.attr('href', dataDeliverable.direccion_adjunto);
	                    		}

	                    		$element.find('.qq-attachment-required').val(dataDeliverable.direccion_adjunto);
		                    	window.setTimeout(function () {
		                    		var $itemFile = $element.fineUploader('getItemByFileId', id);
		                    		_this.itemWasLoaded( $itemFile, dataDeliverable );
		                    	}, 500);
	                    	}
	                    }
	                },
	                dragAndDrop: {
	                    extraDropzones: []
	                },
	                text: {
	                	fileInputTitle: 'Carga un archivo',
	                	failUpload: 'La carga falló',
	                	paused: 'Pausado',
	                	waitingForResponse: 'Procesando...'
	                },
					messages: window._tp.messages,
	                showMessage: function (message) {
	                    return alertify.alert(message);
	                },
	                showConfirm: function (message) {
	                    var promise = new qq.Promise();
	                    alertify.confirm(message, function(result) {
	                        if (result) {
	                            return promise.success(result);
	                        } else {
	                            return promise.failure();
	                        }
	                    });
	                    return promise;
	                },
	                showPrompt: function (message, defaultValue) {
	                    var promise = new qq.Promise();

	                    alertify.prompt(message, function(result, inStr) {
	                        if (result) {
	                            return promise.success(inStr);
	                        } else {
	                            return promise.failure(inStr);
	                        }
	                    }, defaultValue);
	                    return promise;
	                }
	            });

				if( _.isObject(dataDeliverable) && dataDeliverable.nombre_adjunto ) {

					$element.fineUploader('addInitialFiles', [{
						name: dataDeliverable.nombre_adjunto,
						uuid: dataDeliverable.codigo_entregable_acuerdo
					}]);

				}else if( _this.parameters.tab == 'compras' ) {
					$element.find('.qq-upload-button-selector').addClass('qq-hide');
					$element.find('.message-no-attachment').removeClass('qq-hide');
					$element.find('.qq-attachment-required').removeAttr('required');
				}
            });
        },

        /**
        * when the file is put over loader
        * @param Number id
        * @param String name
        */
        onReadyFile: function (id, name) {
        	this.ready();
        },

        /**
		* call when item was loaded on list
		* @param $itemFile Element
		* @param fileObj Object
        */
        itemWasLoaded: function ($itemFile, fileObj) {
        	$itemFile.find('.preview-link').attr('href', fileObj.direccion_adjunto);

			if( this.parameters.tab == 'compras' ){
				$itemFile.find(".qq-upload-delete").css('display', 'none');
			}
        }
   });

})(jQuery, this, this.document);
