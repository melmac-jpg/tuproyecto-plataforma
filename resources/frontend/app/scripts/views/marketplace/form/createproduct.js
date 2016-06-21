/**
* Class MarketPlaceCreateProductView extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlaceCreateProductView = Backbone.View.extend({

        el: '#create-product-marketplace',
        template: _.template( ($('#marketplace-create-product-tpl').html() || '') ),
        templateMainImg: _.template( ($('#main-image-product-create-tpl').html() || '') ),
        events:{
            'submit #form-create-product': 'onStore',
            'click #change-image-product': 'onChangeImage'
        },

        /**
        * Constructor Method
        */
        initialize : function(){
             _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalImg', 'closeModalImg');

            //Init Attributes
            this.model = new app.MarketPlaceModel();
            this.gallery = new app.AttachmentList();
            this.$modalImageCrop = $('#modal-image-product');

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            //Events Listener
            this.listenTo( this.model, 'change:codigo_producto', this.fetchOne );
            this.listenTo( this.model, 'change:imagen_producto', this.renderMainImage );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

            // Events customize
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = {};

            this.$el.html( this.template(attributes) );

            // Initialize attributes
            this.$formCreate = this.$('#form-create-product');
            this.$galleryEdit = this.$('#product-gallery-edit');
            this.$wysiwygSingle = this.$('.wysiwyg-single');

            if( this.model.changed.codigo_producto !== undefined ){
                // instance gallery view
            }

            this.galleryImages = new app.ProductGallery({
                el: this.$galleryEdit,
                collection: this.gallery,
                parameters: {
                    'codigo_producto': this.model.get('codigo_producto'),
                    thumbs: 9,
                    dataFilter: {
                        'product': this.model.get('codigo_producto')
                    }
                }
            });

            this.gallery.reset();

            // trigger wysiwyg
            this.wysiwygTrigger();
            this.renderMainImage();
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {

        },

        /**
        * Fires before of run render function
        */
        afterRender: function() {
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
                this.$el.foundation('abide');
            }

            // reload plugins
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();

            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'sspinner') )
                window.initComponent.spinnerTrigger();

            if( typeof(window.initComponent.initLightBox) == 'function' && _.has($.fn, 'imageLightbox') )
                window.initComponent.initLightBox();
        },


        /**
        * fetch category of the foro theme and reload on collection view
        * @param Object forumModel model instance
        * @param Object options object hash
        */
        fetchOne: function (MarketPlaceModel) {

            if (this.model.changed.codigo_producto === undefined)
                return;

            app.AppRouter.navigate( Route.route( 'marketplace.show', { marketplace: this.model.get('url_producto') }), {trigger: true});
        },

        /**
        * Event Create Forum Post
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            data['images_gallery'] = this.gallery.toJSON();

            data.descripcion_producto = window.Misc.stripTags( data.descripcion_producto, 'a' );
            data.descripcion_producto = data.descripcion_producto.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
            data.descripcion_producto = window.Misc.urlWrapLink( data.descripcion_producto );

            data.precio_producto = Globalize.numberFormatter({ minimumFractionDigits: 0, maximumFractionDigits: 10 })( Globalize.numberParser()(data.precio_producto) );

            this.model.save( data, {patch:true, wait:true} );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function (model, xhr, opts) {

            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            // response success or error
            var text = resp.success ? 'El Producto se creo con exito.' : resp.errors,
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
                'callback': (function (conf, re, $formReset) {
                    return function () {

                        window.Misc.showAlertBox( conf );
                        if( re.success ){

                            $formReset[0].reset()
                            $formReset.find('.chosen-select')
                                      .trigger("chosen:updated");
                        }
                    }
                })(this.configAlert, resp, this.$formCreate)
            });
        },

        /**
        * Trigger wysiwyg
        */
        wysiwygTrigger:  function () {

            this.$wysiwygSingle.each(function(index, element) {

                $(element).wysiwyg({
                    classes: 'some-more-classes',
                    toolbar: 'bottom-selection',
                    dropfileclick: 'Drop image or click',
                    placeholderUrl: 'www.example.com',
                    maxImageSize: [600,200],
                     // Submit-Button
                    submit: {
                        title: 'Submit',
                        image: '\uf00c' // <img src="path/to/image.png" width="16" height="16" alt="" />
                    },
                    buttons: {
                        // insertimage: {
                        //     title: 'Insertar imagen', //Insert image
                        //     image: '\uf030',
                        //     //showstatic: true,    // wanted on the toolbar
                        //     showselection: false    // wanted on selection
                        // },
                        insertlink: {
                            title: 'Insertar link', //Insert Link
                            image: '\uf08e'
                        },
                        orderedList: {
                            title: 'Lista Ordenada', //Ordered list
                            image: '\uf0cb',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        unorderedList: {
                            title: 'Lista Desordenada', //Unordered list
                            image: '\uf0ca',
                            //showstatic: true,    // wanted on the toolbar
                            showselection: false    // wanted on selection
                        },
                        removeformat: {
                            title: 'Retirar Formato', //Remove format
                            image: '\uf12d'
                        }
                    }
                    // onImageUpload: this.onImageUpload,
                    // onKeyEnter: function (argument) {
                    //     console.log('llega', argument);
                    // }
                })
                .change(function(e){
                    var currentEditor = $(e.target).data('wysiwyg').wysiwygeditor.getElement();
                    var linksEditor = $( currentEditor ).find('a');

                    linksEditor.each(function(index, el) {
                        var hrefLink = $(el).attr('href');

                        if( ! /^http(s)?/.test(hrefLink) )
                            hrefLink = 'http://'+ hrefLink;

                        $(el).attr({
                            'href': hrefLink,
                            'target': '_blank'
                        });
                    });
                });
            });
        },

        /**
        * render main image
        */
        renderMainImage: function (model, value, opts) {
            this.$('#product-main-image').html( this.templateMainImg( this.model.toJSON()) );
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
                    maxWidthImg : 646 * 2,
                    maxHeightImg : 374 * 2,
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
                                _this.model.set('imagen_producto', resp.file_path);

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
        * change project image main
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

