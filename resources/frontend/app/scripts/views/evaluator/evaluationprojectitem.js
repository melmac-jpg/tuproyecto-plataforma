/**
* Class EvaluationProjectItemView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.EvaluationProjectItemView = Backbone.View.extend({

		tagName: 'li',
		template: _.template( ($('#evaluation-item-project-tpl').html() || '') ),
		events: {

		},
		parameters: {
			//
		},

		/**
		* Constructor Method
		*/
		initialize: function(opts){

			if( opts !== undefined && _.isObject(opts.parameters) )
				this.parameters = _.extend({}, this.parameters, opts.parameters);

			//Init Attributes

			// Events Listener
			this.listenTo( this.model, "change", this.render );
		},

		/*
		* Render View Element
		*/
		render: function(){

			var attributes = this.model.toJSON();

			this.$el.html( this.template(attributes) );

			return this;
		}

	});

})(jQuery, this, this.document);
