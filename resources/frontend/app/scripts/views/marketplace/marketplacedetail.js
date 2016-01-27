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
        templateDescription: _.template( ($('#info-description-product-tpl').html() || '') ),
        events: {
            'submit #form-buy-product': 'onBuyProduct',
            'click .show-user-likes-product': 'onShowUserLikes'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attribute
            this.discussionProductList = new app.DiscussionProductList();
            this.likeList = new window.app.LikeList();
            this.$modalBase = $('#modal-base-tp');

            // Events Listener
            this.listenTo( this.model, 'change:id_producto', this.render );
            this.listenTo( this.model, 'change:state_product', this.toggleEditForm );
            this.listenTo( this.model, 'change:nombre_producto change:resumen_producto', this.renderInfoBasic );
            this.listenTo( this.model, 'change:codigo_proyecto change:codigo_categoria_producto change:codigo_clase_producto change:precio_producto change:cantidad_producto', this.renderInfoClassification );
            this.listenTo( this.model, 'change:descripcion_producto', this.renderInfoDescription );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );
            this.$('#product-infobasic-container').html( this.templateTopDetail(attributes) );
            this.$('#product-infoclasification-container').html( this.templateClassification(attributes) );
            this.$('#product-infodescription-container').html( this.templateDescription(attributes) );

            // Initialize attributes
            this.$fldQuantity = this.$('#quantity-buy');
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');
            this.$buttonsActions = this.$('#buttons-marketplace-product-action');
            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');

            // Instance of Buttons Actions Product
            this.buttonsMarketPlace = new app.MarketPlaceProductActionsView({
                el: this.$buttonsActions,
                model: this.model,
                parameters: {
                    'type_action': ''
                }
            });

            // overwrite model id attribute
            if( this.model.changed.id_producto !== undefined ) {

                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_producto';
                this.model.set({'codigo_producto': this.model.get('codigo_producto')},{'silent':true});

                this.referenceViews();
            }

            // reassign plugin
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') ){
                window.initComponent.spinnerTrigger();

                // validate product quantity
                // this.$fldQuantity.spinner('option', 'max', this.model.get('cantidad_producto') );

                // if( parseInt(this.model.get('cantidad_producto')) <= 0 )
                //     this.$fldQuantity.spinner('option', 'disabled', true );
            }

            if(window.Misc.checkSession(false)) {
                //to render like link for post
                this.likeLinkView = new window.app.LikeView({
                    el: this.$likeLink,
                    collection: this.likeList,
                    attributes: {
                        'data-srcparams': this.model.get('srcparams')
                    }
                });
                this.likeLinkView.$countLikes = this.$countLikes;
            }

            return this;
        },

        /**
        * reference to views
        */
        referenceViews: function () {

            // instance of discussion view
            this.discussionListView = new app.DiscussionProductListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionProductList,
                parameters: {
                    'product': this.model.get('url_producto')
                }
            });

            // instance of edit view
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
                // this.$fldQuantity.spinner('option', 'max', this.model.get('cantidad_producto') );

                // if( parseInt(this.model.get('cantidad_producto')) <= 0 )
                //     this.$fldQuantity.spinner('option', 'disabled', true );
            }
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
        * show user likes
        */
        onShowUserLikes: function (e) {
            e.preventDefault();

            // to render view user likes
            this.viewUserLikes = new window.app.UserLikesListView({
                attributes: {
                    'data-srcparams': this.model.get('srcparams')
                }
            });
            this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            this.$modalBase.foundation('reveal','open');
        },

        /**
        * render info toggleEditForm
        */
        toggleEditForm: function (model, value, opts) {

            var validate = (this.model.get('owner') && this.model.get('state_product') == 'pending') ? true : false;
            this.$('#top-product-detail').toggleClass('editable', validate);
            this.$('#product-infodescription-container').toggleClass('editable', validate);
        },

        /**
        * render info basic
        */
        renderInfoBasic: function (model, value, opts) {
            this.$('#product-infobasic-container').html( this.templateTopDetail(this.model.toJSON()) );
        },

        /**
        * render info classification
        */
        renderInfoClassification: function (model, value, opts) {
            this.$('#product-infoclasification-container').html( this.templateClassification(this.model.toJSON()) );
        },

        /**
        * render info description
        */
        renderInfoDescription: function (model, value, opts) {
            this.$('#product-infodescription-container').html( this.templateDescription(this.model.toJSON()) );
        }
   });

})(jQuery, this, this.document);
