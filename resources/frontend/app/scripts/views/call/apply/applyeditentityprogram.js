/**
* Class ApplyEditEntityProgramView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ApplyEditEntityProgramView = Backbone.View.extend({
		el: '#content-data-entity-program',
		template: _.template( ($('#entity-edit-program-tpl').html() || '') ),
		templateFormCompany: _.template( ($('#form-create-company-tpl').html() || '') ),
		templateFormEntrepreneurship: _.template( ($('#form-create-entrepreneurship-tpl').html() || '') ),
		templateFormGroup: _.template( ($('#form-create-group-tpl').html() || '') ),
		events: {
			'submit #form-edit-entity-program': 'onEditEntity'
		},
		parameters: {
			url_convocatoria: '',
			step: '',
			dataFilter: {}
		},

		/**
		* Constructor Method
		*/
		initialize: function (opts) {
			_.bindAll(this, 'beforeRender', 'render', 'afterRender');

			// extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attributes
            this.configAlert = {
				'wrapper': this.$el,
				'closeTime': 8000,
				'speedOpen': 500,
				'speedClose': 500
			};

            var _this = this;
			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

			// Events Listener
			this.listenTo( this.model, 'change', this.render );
			this.listenTo( this.model, 'request', this.loadSpinner );
			this.listenTo( this.model, 'sync', this.responseServer );

			// Events Listener custome
			this.on( 'beforeRender', this.beforeRender );
			this.on( 'afterRender', this.afterRender );
			this.on( 'getdata', this.getFirstData );
		},

		/*
		* Render View Element
		*/
		render: function () {

			var attributes = this.model.toJSON();
			attributes['url_convocatoria'] = this.parameters.url_convocatoria;
			attributes['step'] = this.parameters.step;

			// Initialize attributes
			this.$wrapEditEntity = this.$('#wrap-edit-entity-program');

			this.$el.html( this.template(attributes) );
		},

		/**
		* Fires before of run render function
		*/
		beforeRender: function () {
			//
		},

		/**
		* Fires before of run render function
		*/
		afterRender: function () {

			// to check apply program step
            if( this.parameters.step.length ){
                this.switchStep( this.parameters.step );
            }

			this.ready();
		},

		/**
		* fires libraries js
		*/
		ready: function () {
			var _this = this;

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				this.$el.foundation('abide');
			}

			// reload plugins
			if( typeof window.initComponent.select2Trigger == 'function' && _.has($.fn, 'select2') )
				window.initComponent.select2Trigger();

			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();
		},

		/**
        * get reset data
        * @param dataFilter Object
        * @param replace Boolean
        */
        getFirstData: function  (dataFilter, replace) {

            dataFilter || (dataFilter = {});
            replace || (replace = false);

            if(replace) {
                this.parameters.dataFilter = dataFilter;
            }else{
                _.extend( this.parameters.dataFilter, dataFilter );
            }

            this.model.fetch( {data:_.clone(this.parameters.dataFilter)} );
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
			// response success or error
			var type = resp.success ? 'success' : 'alert',
				text = resp.success ? (resp.message !== undefined ? resp.message : '') : resp.errors;

			if( _.isObject( resp.errors ) ) {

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

			window.Misc.removeSpinner({
				'wrap': this.$el,
				'direct': true,
				'callback': (function (conf, re, _this) {
					return function () {

						if( re.success !== undefined ) {
							if( re.success ){
								// $formReset[0].reset();
								// $formReset.find('.chosen-select')
								// 		  .trigger("chosen:updated");

								_this.renderEditEntity();

							}else{
								window.Misc.showAlertBox( conf );
							}
						}
					}
				})(this.configAlert, resp, this)
			});
		},

		/**
		* render entity edit form
		*/
		renderEditEntity: function () {

			switch( parseInt(this.model.get('codigo_clase_emprendimiento')) ) {
				case window._tp.getClassEntrepreneurship['company']:
						this.$wrapEditEntity.html( this.templateFormCompany(this.model) );
					break;

				case window._tp.getClassEntrepreneurship['entrepreneurship']:
						this.$wrapEditEntity.html( this.templateFormEntrepreneurship(this.model) );
					break;

				case window._tp.getClassEntrepreneurship['group']:
						this.$wrapEditEntity.html( this.templateFormGroup(this.model) );
					break;

				default:
					this.$wrapEditEntity.html('');
					// $('#form-purchase-payment').find(':submit').removeClass('disabled');
				break;
			}

			_this.ready();
		},

		/**
		* on edit entity
		*/
		onEditEntity: function (e) {
			e.preventDefault();

			var data = window.Misc.formToJson(e.target);
		}
	});

})(jQuery, this, this.document);
