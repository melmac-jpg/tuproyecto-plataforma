/**
* Class SalesItemView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.SalesItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#my-sales-item-list-tpl').html() || '') ),
        events: {
            //
        },

        /**
        * Constructor Method
        */
        initialize: function(){

            //Init Attributes

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function() {

        	console.log( 'item purchase::', this.model.changed );

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            // Instance of Buttons Actions Purchase
            this.buttonsActions = this.$('.buttons-sale-action');

            this.buttonsActions.each(function(index, element) {

	            var buttonsMarketPlace = new app.MarketPlaceSaleActionsView({
	                el: element,
	                model: this.model,
	                parameters: {
	                    tab: 'ventas',
	                    index: index
	                }
	            });
            }.bind(this));

            return this;
        }
    });

})(jQuery, this, this.document);
