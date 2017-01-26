/**
* Class MarketPlacePurchaseEvaluationView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.MarketPlaceSaleAgreementView = Backbone.View.extend({

		el: '#marketplace-content',
		template: _.template( ($('#marketplace-sale-agreement-tpl').html() || '') ),
		events: {
            //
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

            //Init attributes
            this.model = new app.MarketPlaceAgreementModel();
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };


            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            // this.listenTo( this.model, 'request', this.loadSpinner );
            // this.listenTo( this.model, 'sync', this.responseServer );
        },

        render: function () {
        	var attributes = {};

        	this.$el.html( this.template(attributes) );

        	return this;
        }
	});

})(jQuery, this, this.document)
