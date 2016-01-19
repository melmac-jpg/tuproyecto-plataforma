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

        	// Events Listener
        	this.listenTo( this.model, 'change', this.render );
        	this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            console.log(attributes);
            this.$el.html( this.template(attributes) );

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }

            //Init Attributes
            this.$wrapperDetail = this.$('#purchase-shipping-detail');
            this.$formShipping = this.$('#form-purchase-shipping');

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
        * Load spinner on the request
        */
        loadSpinner: function () {
 			window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {
            // response success or error
			var text = resp.success ? '' : resp.errors,
			type = resp.success ? 'success' : 'alert';

			if( _.isObject( resp.errors ) ){
                var listError = '<ul>';
                $.each(resp.errors, function(field, item) {
                     listError += '<li>'+ item[0] +'</li>';
                });
                listError += '</ul>';
                text = listError;
            }
             
            var config = {
                'text': text,
                'type': type
            };
            _.extend( this.configAlert, config );

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function (conf, re, $formReset, parameters) {
                    return function () {
                    	if(!_.isUndefined(re.success)) {
	                        if( re.success ){
	                            // rediret continue purchase shipping
                                app.AppRouter.navigate( Route.route( 'marketplace.compras.complete', { action: 'payment', compra: parameters.dataFilter.purchase }), {trigger: true} );
                                return;
	                        }
	                   		window.Misc.showAlertBox( conf );
	                   	}
            			$formReset.find(':submit').removeClass('disabled');
                    }
                })(this.configAlert, resp, this.$formShipping, this.parameters)
            });
        },

        /**
        * Event Create Purchase Order
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            data.purchase = this.parameters.dataFilter.purchase;
            data.step = 'shipping';
            
            this.$formShipping.find(':submit').addClass('disabled');
            this.model.save( data, {wait:true} );
        },
   });

})(jQuery, this, this.document);
