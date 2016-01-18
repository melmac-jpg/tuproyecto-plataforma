/**
* Class MarketplacePurchaseConfirmView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketplacePurchaseConfirmView = Backbone.View.extend({

        el: '#confirm-purchase',
        template: _.template( ($('#marketplace-purchase-confirm-tpl').html() || '') ),
        events:{

        },

        /**
        * Constructor Method
        */
        initialize : function(){

            //Init Attributes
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

            return this;
        }
   });

})(jQuery, this, this.document);
