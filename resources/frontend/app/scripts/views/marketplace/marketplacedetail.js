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
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            //Init Attribute
            this.discussionProductList = new app.DiscussionProductList();
            this.likeList = new app.LikeList();
            this.gallery = new app.AttachmentList();
            this.$modalBase = $('#modal-base-tp');

            var _this = this;

            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listener
            this.listenTo( this.model, 'change:id_producto', this.render );
            this.listenTo( this.model, 'change:state_product', this.toggleEditForm );
            this.listenTo( this.model, 'change:nombre_producto change:resumen_producto', this.renderInfoBasic );
            this.listenTo( this.model, 'change:codigo_proyecto change:codigo_categoria_producto change:codigo_clase_producto change:precio_producto change:cantidad_producto', this.renderInfoClassification );
            this.listenTo( this.model, 'change:descripcion_producto', this.renderInfoDescription );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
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
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');
            this.$buttonsActions = this.$('#buttons-marketplace-product-action');
            this.$galleryEdit = this.$('#product-gallery-marketplace');
            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');

            // overwrite model id attribute
            if( this.model.changed.id_producto !== undefined ) {

                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_producto';
                this.model.set( {'codigo_producto': this.model.get('codigo_producto')}, {'silent':true} );
            }
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            //
        },

        /**
        * Fires before of run render function
        */
        afterRender: function () {

            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {

            var _this = this;

            // trigger functions
            if( this.model.changed.id_producto !== undefined ) {
                this.referenceViews();
            }

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.find('#form-buy-product').foundation('abide');
            }

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') ){
                window.initComponent.spinnerTrigger();

                // validate product quantity
                this.$('#quantity-buy').spinner('option', 'max', this.model.get('cantidad_producto') );

                // if( parseInt(this.model.get('cantidad_producto')) <= 0 )
                //     this.$('#quantity-buy').spinner('option', 'disabled', true );
            }

            if( typeof(window.initComponent.configSlick) == 'function' && _.has($.fn, 'slick') )
                window.initComponent.configSlick();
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

            // Instance of Buttons Actions Product
            this.buttonsMarketPlace = new app.MarketPlaceProductActionsView({
                el: this.$buttonsActions,
                model: this.model,
                parameters: {
                    'type_action': ''
                }
            });

            this.galleryImages = new app.ProductGallery({
                el: this.$galleryEdit,
                collection: this.gallery,
                parameters: {
                    'codigo_producto': this.model.get('codigo_producto'),
                    dataFilter: {
                        'product': this.model.get('codigo_producto')
                    }
                }
            });

            // this.gallery.add([
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel(),
            //     new app.AttachmentModel()
            // ]);

            // likes
            // if(window.Misc.checkSession(false)) {
            //     //to render like link for post
            //     this.likeLinkView = new window.app.LikeView({
            //         el: this.$likeLink,
            //         collection: this.likeList,
            //         attributes: {
            //             'data-srcparams': this.model.get('srcparams')
            //         }
            //     });

            //     this.likeLinkView.$countLikes = this.$countLikes;
            // }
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
            // this.viewUserLikes = new window.app.UserLikesListView({
            //     attributes: {
            //         'data-srcparams': this.model.get('srcparams')
            //     }
            // });
            // this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            // this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            // this.$modalBase.foundation('reveal','open');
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
            this.ready();
        },

        /**
        * render info classification
        */
        renderInfoClassification: function (model, value, opts) {
            this.$('#product-infoclasification-container').html( this.templateClassification(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info description
        */
        renderInfoDescription: function (model, value, opts) {
            this.$('#product-infodescription-container').html( this.templateDescription(this.model.toJSON()) );
            this.ready();
        }
   });

})(jQuery, this, this.document);
