/**
* Class marketplacePurchaseShippingView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketplacePurchaseShippingView = Backbone.View.extend({

        el: '#shipping-purchase',
        template: _.template( ($('#marketplace-purchase-shipping-tpl').html() || '') ),
        events:{
    		'submit #form-purchase-shipping': 'onStore'
        },
        parameters: {
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){
            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attributes
            this.purchaseDetailList = new app.PurchaseDetailList();

            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };
        },

        /*
        * Render View Element
        */
        render: function(){
            var attributes = {};

            this.$el.html( this.template(attributes) );

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }

            //Init Attributes
            this.$wrapperDetail = this.$('#purchase-shipping-detail');

            this.marketplacePurchaseDetailListView = new app.MarketplacePurchaseDetailListView({
            	collection: this.purchaseDetailList,
            	el: this.$wrapperDetail, 
            	parameters: {
                	'dataFilter': this.parameters.dataFilter
            	}
            });
        	this.marketplacePurchaseDetailListView.trigger('getdata');

            return this;
        },

        /**
        * Event Create Purchase Order
        */
        onStore: function (e) {
            e.preventDefault();
            
 			console.log('onStore MarketplacePurchaseShippingView')
        }
   });

})(jQuery, this, this.document);
