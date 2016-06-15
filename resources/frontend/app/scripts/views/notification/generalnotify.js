/**
* Class GeneralNotifyView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
window.app || (window.app = {});

(function (factory) {
	if (typeof define === 'function' && define.amd) {
		// AMD. Register as an anonymous module.
		define(['jquery', 'underscore', 'backbone'], factory);
	} else if (typeof module === 'object' && module.exports) {
		// Node/CommonJS
		exports = module.exports = factory(jQuery, window._, window.Backbone);
	} else {
		// Browser globals
		factory(jQuery, window._, window.Backbone);
	}
}(function ($, _, Backbone) {

	window.app.GeneralNotifyView = Backbone.View.extend({
		tagName: 'li',
		className: '',
		template: _.template( ($('#general-notification-tpl').html() || '') ),
		events: {
			'click .toNotifyLink': 'onToLink',
			'click .remove-notify': 'onRemove'
		},
		parameters: {

		},

		/**
		* Constructor Method
		*/
		initialize : function(opts){

			// Extend parameters options
			if(opts != undefined && _.isObject(opts.parameters) )
				this.parameters = _.extend({}, this.parameters, opts.parameters);

			//Init Attributes
			this.configAlert = {
				'wrapper': '#main-wrap',
				'closeTime': 6000,
				'speedOpen': 500,
				'speedClose': 500
			};

			// Events Listener
			this.listenTo( this.model, "change", this.render );
			this.listenTo( this.model, 'destroy', this.remove );
		},

		/**
		* Render View Element
		*/
		render: function () {
			var attributes = this.model.toJSON();

			this.$el.html( this.template(attributes) ).fadeIn('fast');

			// Initialize renference to elements

			// overwrite model id attribute
			// if( this.model.attributes.codigo_pregunta_encuesta ) {

			//     this.model.idAttribute = 'codigo_pregunta_encuesta';
			//     this.model.set( {'codigo_pregunta_encuesta': this.model.get('codigo_pregunta_encuesta')}, {'silent':false} );
			// }

			return this;
		},

		/**
		* go to notification link
		*/
		onToLink: function (e) {
			e.preventDefault();

			console.log( this.model );

			this.model.save({}, {patch:true});
		},

		/**
		* remove notification
		*/
		onRemove: function (e) {
			e.preventDefault();

			var removeConfirm = new window.app.ConfirmWindow({
                parameters: {
                    // template: _.template( ($('#survey-cancel-message-tpl').html() || '') ),
                    titleConfirm: '¿Quitar notificación?',
                    onConfirm: function () {
                        window.Misc.redirect( window.Misc.urlFull( Route.route( 'encuesta.cancelar', {'encuesta': _this.model.get('codigo_encuesta'), 'program': _this.parameters['dataFilter'].program ? _this.parameters['dataFilter'].program : '' }) ) );
                    }
                }
            });

            removeConfirm.render();
		}
	});

	return window.app.GeneralNotifyView;
}));
