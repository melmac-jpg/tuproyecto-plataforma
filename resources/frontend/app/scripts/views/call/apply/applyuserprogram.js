/**
* Class ApplyUserProgramView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ApplyUserProgramView = Backbone.View.extend({
		el: '#apply-entity-program',
		template: _.template( ($('#user-apply-program-tpl').html() || '') ),
		events: {
			//
		},
		parameters: {
			url_convocatoria: '',
			step: '',
			userModel: null
		},

		/**
		* Constructor Method
		*/
		initialize: function (opts) {

			// extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attributes
            this.configAlert = {
				'wrapper': '#main-wrap',
				'closeTime': 8000,
				'speedOpen': 500,
				'speedClose': 500
			};

            // Events Listener
		},

		/*
		* Render View Element
		*/
		render: function () {

			var attributes = this.model.toJSON();
			attributes['url_convocatoria'] = this.parameters.url_convocatoria;
			attributes['step'] = this.parameters.step;

			this.$el.html( this.template(attributes) );

			// Initialize attributes

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				$(document).foundation('tooltip', 'reflow');
			}

			return this;
		},

		/**
		* validate application user
		*/
		validateUser: function () {

			window.Misc.setSpinner( this.$('#content-data-entity-program') );
			$.get(window.Misc.urlFull( Route.route('convocatoria.aplicar.validacion', {codigo_convocatoria: this.model.get('codigo_convocatoria'), codigo_usuario: codEntity}) ), this.responseValidateProgram);
		},

		/**
		* Handler responsive validate user
		* @param Object resp
		*/
		responseValidateProgram: function (resp) {

			if( resp.success !== undefined ) {

				var type = resp.success ? 'success' : 'alert',
					text = resp.success ?
						   (resp.message !== undefined ? resp.message : '')
						   : resp.errors;

				if( _.isObject(resp.errors) ){
					var listError = '<ul>';

					$.each(resp.errors, function(field, item) {
						 listError += '<li>'+ item[0] +'</li>';
					});
					listError += '</ul>';
					text = listError;
				}

				var conf = {
					'text': text,
					'type': type
				};

				_.extend(this.configAlert, conf);

				// validate responsive success
				if( resp.success ) {

					// if entity was applied
					if( resp.applied ) {
						this.$('#content-data-entity-program').html( this.templateInvalid(_.extend({nombre_usuario: (resp.nombre_usuario || '')}, this.model.toJSON())) );

					}else {

						if( this.editEntityProgram instanceof Backbone.View ) {
							this.editEntityProgram.stopListening();
							this.editEntityProgram.undelegateEvents();
						}

						// Render and fetch new entity
						if( this.parameters.userModel instanceof Backbone.Model ){

							this.parameters.userModel.idAttribute = 'url_nickname';
							this.parameters.userModel.set({'url_nickname': resp.url_nickname}, {'silent':true});

							this.editEntityProgram = new app.ApplyEditEntityProgramView({
								el: this.$('#content-data-entity-program'),
								model: this.parameters.userModel,
								parameters: this.parameters
							});
							this.editEntityProgram.trigger('getdata');
						}
					}

				}else {
					window.Misc.showAlertBox(this.configAlert);
				}

				window.Misc.removeSpinner({
					'wrap': this.$('#content-data-entity-program'),
					'direct': true
				});
			}
		}
	});

})(jQuery, this, this.document);
