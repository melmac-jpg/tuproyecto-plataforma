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
        templateMainImg: _.template( ($('#main-image-product-tpl').html() || '') ),
        templateTopDetail: _.template( ($('#info-basic-product-tpl').html() || '') ),
        templateClassification: _.template( ($('#info-classification-product-tpl').html() || '') ),
        templateDescription: _.template( ($('#info-description-product-tpl').html() || '') ),
        templateEntity: _.template( ($('#info-entity-product-tpl').html() || '') ),
        events: {
            'submit #form-buy-product': 'onBuyProduct',
            'click .product-shared-list .show-user-likes': 'onShowUserLikes',
            'click #change-image-product': 'onChangeImage'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalImg', 'closeModalImg');

            //Init Attribute
            this.discussionProductList = new app.DiscussionProductList();
            this.likeList = new app.LikeList();
            this.gallery = new app.AttachmentList();
            this.$modalBase = $('#modal-base-tp');
            this.$modalImageCrop = $('#modal-image-product');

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
            this.listenTo( this.model, 'change:imagen_producto', this.renderMainImage );
            this.listenTo( this.model, 'change:nombre_producto change:resumen_producto', this.renderInfoBasic );
            this.listenTo( this.model, 'change:entidad_usuario', this.renderInfoEntity );
            this.listenTo( this.model, 'change:codigo_proyecto change:codigo_categoria_prod_insti change:codigo_clase_producto change:precio_producto change:cantidad_producto change:domicilio_producto', this.renderInfoClassification );
            this.listenTo( this.model, 'change:descripcion_producto', this.renderInfoDescription );
            // this.listenTo( this.model, 'request', this.loadSpinner );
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

                // reference to views
                this.referenceViews();
                this.renderMainImage();
                this.renderInfoBasic();
                this.renderInfoEntity();
                this.renderInfoClassification();
                this.renderInfoDescription();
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

            // call image uploader crop
            this.setImgUploaderCrop();
            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {

            var _this = this;

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.find('#form-buy-product').foundation('abide');
                $(document).foundation('dropdown', 'reflow');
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

            if( typeof(window.initComponent.initLightBox) == 'function' && _.has($.fn, 'imageLightbox') )
                window.initComponent.initLightBox();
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
                    viewItemImage: 'ProductDetailGalleryImage',
                    'codigo_producto': this.model.get('codigo_producto'),
                    thumbs: 9,
                    dataFilter: {
                        'product': this.model.get('codigo_producto')
                    }
                }
            });
            this.galleryImages.trigger('getdata');

            // likes
            if( window.Misc.checkSession(false) ) {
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

            app.AppRouter.navigate( Route.route( 'marketplace.compras.create', queries), { trigger: true} );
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
        * render main image
        */
        renderMainImage: function (model, value, opts) {
            this.$('#product-main-image').html( this.templateMainImg( this.model.toJSON()) );
            this.ready();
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
        * render info entity
        */
        renderInfoEntity: function (model, value, opts) {
            this.$('#product-infoentity-container').html( this.templateEntity(this.model.toJSON()) );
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
        },

        // ===============================================================
        //              start of image uploader crop
        // ===============================================================

        /**
        * set image uploader crop
        */
        setImgUploaderCrop: function () {

            var _this = this;

            this.$el.imageUploaderCrop({
                formCrop: $('#form-product-crop'),
                imgCrop: $('#image-product-tocrop'),
                previewImg: $('#product-preview-tocrop'),
                uploaderImg: $('#uploader-image-product'),
                templateImgUploader: 'qq-img-uploader-template',
                configImg: {
                    maxWidthImg : 646 * 4,
                    maxHeightImg : 374 * 4,
                    minWidthImg : 646,
                    minHeightImg : 374
                },
                uploadding: {
                    inputName: 'file',
                    endpoint: document.url + Route.route('file.temp'),
                    customHeaders: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
                    },
                    params: {
                        '_token': $('meta[name="csrf-token"]').attr('content')
                    }
                },
                cropping: {
                    endpoint: document.url + Route.route('file.crop'),
                    params: {}
                },
                extraDropzones: [/*this.$('#project-main-image'),*/ $('#image-crop-product')],
                // Events handlers
                callbacks: {
                    onLoadImg: function ($uploaderImg, id, name) {

                        var $areaDrop = $uploaderImg.fineUploader('getDropTarget', id);

                        if( $areaDrop !== undefined && $areaDrop.length ){
                            if( $areaDrop.hasClass('image-area-drop') ){

                                $(document).on('closed.fndtn.reveal', _this.$modalImageCrop, _this.closeModalImg);
                                _this.$modalImageCrop.foundation('reveal', 'open');
                            }
                        }

                        window.Misc.setSpinner( _this.$modalImageCrop.find('.content-modal') );
                    },
                    onCompleteLoad: function ($uploaderImg, id, name, res) {
                        $uploaderImg.find('.qq-uploader').css( {'border': 'none'} );

                        window.Misc.removeSpinner({
                            'wrap': _this.$modalImageCrop,
                            'direct': false
                        });
                    },
                    onCropping: function (jcrop_img) {
                        window.Misc.setSpinner( _this.$modalImageCrop.find('.content-modal') );
                    },
                    onCropComplete: function (jcrop_img, resp, jqXHR) {
                        // response success or error
                        var confCrop = {},
                            type = resp.success ? 'success' : 'alert',
                            text = resp.success ?
                                (resp.message !== undefined ? resp.message : '')
                                : resp.errors;

                        if( _.isObject( resp.errors ) ){

                            var listError = '<ul>';

                            $.each(resp.errors, function(field, item) {
                                 listError += '<li>'+ item[0] +'</li>';
                            });
                            listError += '</ul>';

                            text = listError;
                        }

                        var conf = {
                            wrapper: _this.$modalImageCrop.find('.content-modal'),
                            text: text,
                            type: type
                        };
                        confCrop = $.extend({}, _this.configAlert, conf);

                        if( resp.success !== undefined ) {
                            if( resp.success ){
                                _this.model.save({'imagen_producto': resp.file_path}, {
                                    patch: true,
                                    wait: true,
                                    success: function (model, resp, opts) {
                                        // body...
                                    }
                                });

                                _this.$modalImageCrop.foundation('reveal', 'close');
                            }else{
                                window.Misc.showAlertBox( confCrop );
                            }
                        }

                        window.Misc.removeSpinner({
                            'wrap': _this.$modalImageCrop,
                            'direct': false
                        });
                    },
                    onCropError: function (jcrop_img, jqXHR, error) {
                        var confCrop = {},
                            conf = {
                                wrapper: _this.$modalImageCrop.find('.content-modal'),
                                text: 'La imagen no puede ser ajustada.',
                                type: 'alert',
                                close: true
                            };

                        confCrop = $.extend({}, _this.configAlert, conf);

                        window.Misc.removeSpinner({
                            'wrap': _this.$modalImageCrop,
                            'direct': false
                        });
                        window.Misc.showAlertBox( confCrop );
                    }
                }
            });
        },

        /**
        * change product image main
        */
        onChangeImage: function (e) {

            if( e !== undefined )
                e.preventDefault();

            this.$modalImageCrop.on('opened', this.openModalImg);
            $(document).on('closed.fndtn.reveal', this.$modalImageCrop, this.closeModalImg);

            this.$modalImageCrop.foundation('reveal', 'open');
        },

        /**
        * handler event with avatar modal is opened
        */
        openModalImg: function (e) {

            var _this = this;

            if( this.$el.data('imageUploaderCrop') !== undefined )
                this.$el.imageUploaderCrop('changeImage', this.model.get('imagen_producto'));
        },

        /**
        * handler event on crop modal is closed
        */
        closeModalImg: function (e) {

            if(e.namespace != 'fndtn.reveal') return;

            var $imgCrop = this.$el.imageUploaderCrop('getImgCrop'),
                jcrop_img = null;

            // check out if already was assigned the jcrop library
            if( $imgCrop.data('Jcrop') !== undefined ){
                jcrop_img = $imgCrop.data('Jcrop');
                jcrop_img.destroy();
            }

            // detach events
            this.$modalImageCrop.off('opened');
            $(document).off('closed.fndtn.reveal');
        }
   });

})(jQuery, this, this.document);
