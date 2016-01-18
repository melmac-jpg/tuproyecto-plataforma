/**
* Class MarketPlaceDetailView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlaceDetailView = Backbone.View.extend({

        el: '#marketplace-content',
        template: _.template( ($('#product-detail-tpl').html() || '') ),
        events: {
            'submit #form-buy-product': 'onBuyProduct'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attribute

            this.discussionProductList = new app.DiscussionProductList();

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');

            // Instance of Buttons Actions Product

            this.marketPlaceModel = new app.MarketPlaceModel();

            this.buttonsActions = this.$('#buttons-marketplace-product-action');

            this.modelProduct = this.model.clone();

            this.buttonsMarketPlace = new app.MarketPlaceProductActionsView({
                el: this.buttonsActions,
                model: this.modelProduct,
                parameters: {
                    'type_action': ''
                }
            });
            // instance of discussion view
            this.discussionListView = new app.DiscussionProductListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionProductList,
                parameters: {
                    'product': this.model.get('url_producto')
                }
            });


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
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        },

        /**
        * Event Buy Product
        */
        onBuyProduct: function (e) {
            e.preventDefault();
            
            var data = window.Misc.formToJson( e.target );
            
            var queries = { product: this.model.get('url_producto') } ;
            if(this.model.get('manejo_unidades')) {
                queries.quantity = data.unidades;   
            }

            app.AppRouter.navigate( 
                Route.route( 'marketplace.compras.create', queries), 
                { trigger: true}
            );
        },
   });

})(jQuery, this, this.document);
