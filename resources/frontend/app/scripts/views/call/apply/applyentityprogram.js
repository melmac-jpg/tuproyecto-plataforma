/**
* Class ApplyEntityProgramView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ApplyEntityProgramView = Backbone.View.extend({
		el: '#apply-entity-program',
		template: _.template( ($('#entity-apply-program-tpl').html() || '') ),
		events: {

		},
		parameters: {
			url_convocatoria: '',
			step: ''
		},

		/**
		* Constructor Method
		*/
		initialize: function (opts) {

			// extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attributes

		},

		/*
		* Render View Element
		*/
		render: function () {

			var attributes = this.model.toJSON();
			attributes['url_convocatoria'] = this.parameters.url_convocatoria;
			attributes['step'] = this.parameters.step;

			// Initialize attributes

			this.$el.html( this.template(attributes) );

			return this;
		}
	});

})(jQuery, this, this.document);
