/**
* Class MarketPlacePurchaseEvaluationView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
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

			this.deliveries = [
				{name: 'Primer elemento', uuid: 'p1', nameDeliver: 'deliver 1'},
				{name: 'Segundo elemento', uuid: 'p2', nameDeliver: 'deliver 1'},
				{name: 'Tercero elemento', uuid: 'p3', nameDeliver: 'deliver 1'},
				{name: 'Cuarto elemento', uuid: 'p4', nameDeliver: 'deliver 1'}
			];
		},

		/*
		* Render View Element
		*/
		render: function() {

			var attributes = this.model.toJSON();
			attributes.tab = this.parameters.tab;
			attributes['deliverables'] = this.deliveries;

			this.$el.html( this.template(attributes) );

			// Initialize reference to elements
			this.$uploaderFile = this.$('#uploader-attachments-deliverables');

			// fires fuctions plugin
			if( _.has($.fn, 'foundation') ) {
				this.$el.foundation('abide');
				$(document).foundation('dropdown', 'reflow');
			}

			// reload plugins
			if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
				window.initComponent.chosenTrigger();

			if( _.has($.fn, 'select2') && typeof window.initComponent.select2Trigger == 'function' )
				window.initComponent.select2Trigger();

			if( _.has($.fn, 'dotdotdot') && typeof window.initComponent.configEllipsis == 'function' )
				window.initComponent.configEllipsis();

			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();

			this.renderUploaderFile();

			return this;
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

            this.$('.uploader-attachments-deliverables').each(function(index, el) {

	            $(el).fineUploader({
	                debug: true,
	                template: 'qq-attachment-uploader-template',
	                // session: {
	                //     endpoint: window.Misc.urlFull(Route.route('adjunto.usuario.index')),
	                //     params: {
	                //         'codigo_usuario': _this.model.get('codigo_usuario')
	                //     },
	                //     refreshOnRequest: false
	                // },
	                request: {
	                    inputName: 'file',
	                    endpoint: window.Misc.urlFull(Route.route('adjunto.usuario.index')),
	                    customHeaders: {
	                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
	                        'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
	                    },
	                    params: {
	                        '_token': $('meta[name="csrf-token"]').attr('content')
	                        // 'codigo_usuario': _this.model.get('codigo_usuario')
	                    }
	                },
	                // deleteFile: {
	                //     enabled: true,
	                //     endpoint: window.Misc.urlFull(Route.route('adjunto.usuario.index')),
	                //     customHeaders: {
	                //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
	                //         'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
	                //     },
	                //     params: {
	                //         '_token': $('meta[name="csrf-token"]').attr('content'),
	                //         'codigo_usuario': _this.model.get('codigo_usuario')
	                //     },
	                //     forceConfirm: true
	                // },
	                // form: {
	                //     element: 'form-create-eval-purchase',
	                //     interceptSubmit: true
	                // },
	                thumbnails: {
	                    placeholders: {
	                        waitingPath: 'img/waiting-generic.png',
	                        notAvailablePath: 'img/not_available-generic.png'
	                    }
	                },
	                autoUpload: true,
	                multiple: false,
	                validation: {
	                    allowedExtensions: ['pdf', 'txt', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'png', 'jpg'],
	                    itemLimit: 1,
	                    sizeLimit: (8 * 1024) * 1024 // 50 kB = 50 * 1024 bytes
	                },
	                // Events handlers
	                callbacks: {
	                    // onSubmitted: _this.onReadyFile,
	                    // onComplete: _this.onCompleteLoadFile
	                    // onSessionRequestComplete: _this.onCompleteFetchFiles
	                    onStatusChange: function (id, oldStatus, newStatus) {

	                    	// var fileItem = _this.$uploaderFile.fineUploader('getItemByFileId', id);
	                    	console.log( _this.$uploaderFile.fineUploader('getButton', id) );
	                    	// console.log( _this.$uploaderFile.fineUploader('getUuid', id) );
	                    }
	                },
	                dragAndDrop: {
	                    extraDropzones: []
	                },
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
            });
        }
   });

})(jQuery, this, this.document);
