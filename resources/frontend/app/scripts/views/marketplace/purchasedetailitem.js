/**
* Class PurchaseDetailItemView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.PurchaseDetailItemView = Backbone.View.extend({

        tagName: 'article',
        className: 'product-detail',
        template: _.template( ($('#detail-purchase-item-tpl').html() || '') ),
        events: {
            // 
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            this.$modalBase = $('#modal-base-tp');

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function () {
            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            //Initialize Reference to elements

            // link show more
            window.Misc.showMore({'container': this.$containerMore, 'maxlen': 150});

            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){
            var _this = this;
            this.$el.fadeOut('normal', function (){
                _this.$el.remove();
            });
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
        responseServer: function (model, resp, opts) {
            
            //complete process
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function ($spinner) {
                    return function () {
                        $spinner.remove();
                    };
                })(this.$el)
            });
        }
    });

})(jQuery, this, this.document);
