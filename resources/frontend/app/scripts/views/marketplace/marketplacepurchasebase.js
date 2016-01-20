/**
* Class BasesMarketPlaceView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BasePurchaseView = Backbone.View.extend({

        el: '#marketplace-content',
        template: _.template( ($('#marketplace-base-purchase-tpl').html() || '') ),
        events: {
        },
        parameters: {
        },

        /**
        * Constructor Method
        */
        initialize: function ( opts ) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            // Init Attributes
            this.purchaseConfirmModel = new app.PurchaseConfirmModel();
            
            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listeners
            this.on('beforeRender', this.beforeRender);
            this.on('afterRender', this.afterRender);
        },

        /*
        * Render View Element
        */
        render: function () {
            // Initialize Attributes
            var attributes = {};
            attributes.tab = this.parameters.tab;
            attributes.purchase = this.parameters.purchase;

            this.$el.html( this.template(attributes) );
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {
            // code goes here
        },

        /**
        * Fires before of run render function
        */
        afterRender: function() {

            this.ready();

            // get section
            this.stuffTab( this.parameters.tab );
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                $(document).foundation('tab', 'reflow');
            }
        },

        /**
        * switch tabs mentoring
        */
        stuffTab: function ( tab ) {

            var _this = this,
                stuffTab = {
                    'shipping' : function() {
                    	_this.getShipping();
                    },

                    'payment': function () {
                    	_this.getPayment();
                    },

                    'confirm': function () {
                    	_this.getConfirm();
                    },

                    'default': function () {
                    	// 
                    }
                };

            if (stuffTab[tab]) {
                stuffTab[tab]();
            } else {
                stuffTab['default']();
            }
      	},

        /**
        * get results of marketplace shipping
        */
        getShipping: function () {

            if( this.marketplacePurchaseShippingView instanceof Backbone.View ) {
                this.marketplacePurchaseShippingView.stopListening();
                this.marketplacePurchaseShippingView.undelegateEvents();
            }

            this.marketplacePurchaseShippingView = new app.MarketplacePurchaseShippingView({
            	model: this.purchaseConfirmModel,
            	parameters: {
                	dataFilter: { purchase: this.parameters.purchase }
            	}
            });
            this.purchaseConfirmModel.set({ 'codigo_compra': this.parameters.purchase }, {'silent':true});
           	this.purchaseConfirmModel.fetch();
        },

        /**
        * get results of marketplace payment
        */
        getPayment: function () {

            if( this.marketplacePurchasePaymentView instanceof Backbone.View ) {
                this.marketplacePurchasePaymentView.stopListening();
                this.marketplacePurchasePaymentView.undelegateEvents();
            }

            this.marketplacePurchasePaymentView = new app.MarketplacePurchasePaymentView({
            	model: this.purchaseConfirmModel,
            	parameters: {
                	dataFilter: { purchase: this.parameters.purchase }
            	}
            });
            this.purchaseConfirmModel.set({ 'codigo_compra': this.parameters.purchase }, {'silent':true});
           	this.purchaseConfirmModel.fetch();
        },

        /**
        * get results of marketplace confirm
        */
        getConfirm: function () {

            if( this.marketplacePurchaseConfirmView instanceof Backbone.View ) {
                this.marketplacePurchaseConfirmView.stopListening();
                this.marketplacePurchaseConfirmView.undelegateEvents();
            }

            this.marketplacePurchaseConfirmView = new app.MarketplacePurchaseConfirmView({
            	model: this.purchaseConfirmModel,
            	parameters: {
                	dataFilter: { purchase: this.parameters.purchase }
            	}
            });
            this.purchaseConfirmModel.set({ 'codigo_compra': this.parameters.purchase }, {'silent':true});
           	this.purchaseConfirmModel.fetch();
        }
    });

})(jQuery, this, this.document);
