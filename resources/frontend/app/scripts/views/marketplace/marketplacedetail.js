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
        templateTopDetail: _.template( ($('#info-basic-product-tpl').html() || '') ),
        templateClassification: _.template( ($('#info-classification-product-tpl').html() || '') ),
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
            this.listenTo( this.model, 'change:codigo_producto', this.render );
            this.listenTo( this.model, 'change:nombre_producto change:resumen_producto', this.renderInfoBasic );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );
            this.$('#top-product-detail').html( this.templateTopDetail(attributes) );
            this.$('#classification-product-detail').html( this.templateClassification(attributes) );

            // Initialize attributes
            this.$fldQuantity = this.$('#quantity-buy');
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');

             // overwrite model id attribute
            if( this.model.changed.codigo_producto !== undefined ) {
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_producto';
                this.model.set({'codigo_producto': this.model.get('codigo_producto')},{'silent':true});
            }


            // Instance of Buttons Actions Product
            this.$buttonsActions = this.$('#buttons-marketplace-product-action');
            this.modelProduct = this.model.clone();
            this.buttonsMarketPlace = new app.MarketPlaceProductActionsView({
                el: this.$buttonsActions,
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

            this.marketplaceEdit = new app.MarketplaceEdit({
                model: this.model,
                parameters: {
                   // 
                }
            });

            // reassign plugins
            if( _.has($.fn, 'foundation') ){
                this.$el.find('#form-buy-product').foundation('abide');
            }

            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') ){
                window.initComponent.spinnerTrigger();

                // validate product quantity
                this.$fldQuantity.spinner('option', 'max', this.model.get('cantidad_producto') );

                // if( parseInt(this.model.get('cantidad_producto')) <= 0 )
                //     this.$fldQuantity.spinner('option', 'disabled', true );
            }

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

        /**
        * render info basic
        */
        renderInfoBasic: function (model, value, opts) {

            this.$('#top-product-detail').html( this.templateTopDetail(this.model.toJSON()) );
        }
   });

})(jQuery, this, this.document);
