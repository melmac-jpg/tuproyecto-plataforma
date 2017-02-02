/**
* Class SaleAgreementActivityView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.SaleAgreementActivityView = Backbone.View.extend({

		tagName: 'tr',
		template: _.template( ($('#item-agreement-purchase-activity-tpl').html() || '') ),
		events: {
			'click .remove-dev-activity': 'onRemove'
		},
		parameters: {
		   tab: ''
		},

		/**
		* Constructor Method
		*/
		initialize : function(opts) {

			// extend parameters
			if(!_.isUndefined(opts) && _.isObject(opts.parameters))
				this.parameters = $.extend({}, this.parameters, opts.parameters);

			// Events Listener
			this.listenTo( this.model, 'change', this.render );
			this.listenTo( this.model, 'invalid', this.validateErrors );
		},

		// view render
		render : function () {
			var attributes = this.model.toJSON();

			this.$el.html( this.template(attributes) );

			return this;
		},

		onRemove: function (e) {
			e.preventDefault();

			this.$el.fadeOut('fast', function() {
			   this.remove();
			}.bind(this));
		},

		validateErrors: function (model, error, opts) {
			console.log( 'validate errors::', model, error, opts );
		}
	});

})(jQuery, this, this.document);
