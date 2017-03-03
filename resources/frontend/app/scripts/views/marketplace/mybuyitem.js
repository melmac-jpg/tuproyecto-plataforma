/**
* Class MyBuyItemView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MyBuyItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#my-buy-item-list-tpl').html() || '') ),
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
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            // Instance of Buttons Actions Purchase
            this.buttonsActions = this.$('.buttons-purchase-action');

            this.modelPurchase = this.model.clone();

            this.buttonsActions.each(function(index, element) {

	            var buttonsMarketPlace = new app.MarketPlacePurchaseActionsView({
	                el: element,
	                model: this.modelPurchase,
	                parameters: {
	                    tab: 'compras',
	                    index: index
	                }
	            });

            }.bind(this));

            return this;
        }
    });

})(jQuery, this, this.document);
