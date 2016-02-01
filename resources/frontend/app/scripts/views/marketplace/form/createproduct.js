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
        events:{
            'submit #form-create-product': 'onStore',
            'click .change-image-produt': 'onChangeImgMain'
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onLoadImg', 'onCompleteLoadImg', 'setCoords', 'submitCropImage', 'onSuccessCrop', 'onErrorCrop', 'openModalImg', 'closeModalImg');

            //Init Attributes
            this.model = new app.MarketPlaceModel();
            this.gallery = new app.AttachmentList();
            this.$modalImageCrop = $('#modal-image-product');
            this.$formImageCrop = $('#form-product-crop');
            this.$imgCropProduct = $('#image-product-tocrop');
            this.$previewImgProduct = $('#product-preview-tocrop');
            this.$uploaderProductImg = $('#uploader-image-product');
            this.jcrop_img = null;
            this.configImgProduct = {
                maxWidthImg : 646 * 2,
                maxHeightImg : 374 * 2,
                minWidthImg : 646,
                minHeightImg : 374
            };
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
                    dataFilter: {
                        'product': this.model.get('codigo_producto')
                    }
                }
            });

            this.gallery.add([
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel(),
                new app.AttachmentModel()
            ]);

            // trigger wysiwyg
            this.wysiwygTrigger();
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {
            // check out if already was assigned the jcrop library
            if( this.$imgCropProduct.data('Jcrop') !== undefined ){
                this.jcrop_img = this.$imgCropProduct.data('Jcrop');
                // this.jcrop_img.destroy();
            }
        },

        /**
        * Fires before of run render function
        */
        afterRender: function() {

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

            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') )
                window.initComponent.spinnerTrigger();

            // trigger functions
            this.renderUploaderProductImg();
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

        //============ Functions and Event handlers for product image ===========

        /**
        * change product image main
        */
        onChangeImgMain: function (e) {

            if(e !== undefined )
                e.preventDefault();

            var _this = this;

            // Events customize
            this.$uploaderProductImg.on('complete', this.onCompleteLoadImg);
            this.$formImageCrop.off('submit');
            this.$formImageCrop.on('submit', this.submitCropImage);
            this.$modalImageCrop.on('opened', this.openModalImg);
            $(document).on('closed.fndtn.reveal', this.$modalImageCrop, this.closeModalImg);

            this.$modalImageCrop.foundation('reveal', 'open');

            if( this.$imgCropProduct.data('Jcrop') !== undefined ){
                // settings image crop
                this.jcrop_img.setImage(this.model.get('imagen_producto'), function () {

                    var dimImg = this.getBounds();

                    _this.changeImageCrop({
                        imgSet: _this.model.get('imagen_producto'),
                        minWidth: _this.configImgProduct.minWidthImg,
                        minHeight: _this.configImgProduct.minHeightImg,
                        imgWidth: dimImg[0],
                        imgHeight: dimImg[1]
                    });

                    // Add values to the crop form
                    _this.$formImageCrop.find('input#crop_type').val( 'url' );
                    _this.$formImageCrop.find('input#file_name').val( _this.model.get('imagen_producto') );
                    _this.$formImageCrop.find('input#file_type').val( (_this.model.get('imagen_producto').split('.').slice(-1)) );
                });
            }
        },

        /**
        * handler event with avatar modal is opened
        */
        openModalImg: function (e) {
            var _this = this;

            if( this.$imgCropProduct.data('Jcrop') !== undefined ){
                // resize crop element
                this.jcrop_img.setOptions({
                    onSelect: this.setCoords,
                    onChange: this.setCoords,
                    boxWidth: $('#image-crop-product').width(),
                    boxHeight: 0
                });

            }else {
                // create crop if does not exist
                this.setProductImgCrop(this.$imgCropProduct, function () {
                    // settings image crop
                    _this.jcrop_img.setImage(_this.model.get('imagen_producto'), function () {

                        var dimImg = this.getBounds();

                        _this.changeImageCrop({
                            imgSet: _this.model.get('imagen_producto'),
                            minWidth: _this.configImgProduct.minWidthImg,
                            minHeight: _this.configImgProduct.minHeightImg,
                            imgWidth: dimImg[0],
                            imgHeight: dimImg[1]
                        });

                        // Add values to the crop form
                        _this.$formImageCrop.find('input#crop_type').val( 'url' );
                        _this.$formImageCrop.find('input#file_name').val( _this.model.get('imagen_producto') );
                        _this.$formImageCrop.find('input#file_type').val( (_this.model.get('imagen_producto').split('.').slice(-1)) );
                    });
                });
            }
        },

        /**
        * handler event with avatar modal is closed
        */
        closeModalImg: function (e) {

            if( e.namespace != 'fndtn.reveal') return;

            // check out if already was assigned the jcrop library
            if( this.$imgCropProduct.data('Jcrop') !== undefined ){
                this.jcrop_img = this.$imgCropProduct.data('Jcrop');
                this.jcrop_img.destroy();
            }

            // detach events
            this.$modalImageCrop.off('opened');
            $(document).off('closed.fndtn.reveal');
            this.$uploaderProductImg.off('complete');
        },

        /**
        * Set select on image crop
        * @param Number imgWidth
        * @param Number imgHeight
        */
        setSquare: function (imgWidth, imgHeight) {
            var minDim = Math.min(imgWidth, imgHeight);

            if( imgWidth == imgHeight ){
                return [imgWidth, imgHeight];
            }

            return [minDim, minDim];
        },


        /**
        * Set select on image crop
        * @param Number imgWidth
        * @param Number imgHeight
        */
        changeImageCrop: function (options, callback) {
            var settings = {
                imgSet: '',
                minWidth: 0,
                minHeight: 0,
                imgWidth: 0,
                imgHeight: 0,
                dimSelect: [0,0],
                ix: 0,
                iy: 0
            };

            _.extend(settings, options);

            // set properties
            settings.dimSelect = this.setSquare(settings.imgWidth, settings.imgHeight);
            settings.ix = (settings.imgWidth - settings.dimSelect[0])/2;

            // refresh options crop
            this.jcrop_img.setOptions({
                trueSize: [ Math.floor(settings.imgWidth), Math.floor(settings.imgHeight) ]
            });
            this.jcrop_img.setSelect( [settings.ix, settings.iy, settings.dimSelect[0], settings.dimSelect[1]] );

            this.$previewImgProduct.attr('src', settings.imgSet);

            //run callback
            if (typeof(callback) === 'function') {
              callback.call();
            }
        },

        /**
        * Render FineUploader plugin for user product image
        */
        renderUploaderProductImg: function () {

            var _this = this;

            this.$uploaderProductImg.fineUploader({
                debug: false,
                template: 'qq-img-product-template',
                // session: {
                //     endpoint: document.url + Route.route('file.temp'),
                //     params: {
                //         'codigo_proyecto': 0
                //     }
                // },
                request: {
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
                thumbnails: {
                    placeholders: {
                        waitingPath: 'img/waiting-generic.png',
                        notAvailablePath: 'img/not_available-generic.png'
                    }
                },
                autoUpload: true,
                multiple: false,
                validation: {
                    // image: {
                    //     // minWidth: _this.configImgProduct.minWidthImg,
                    //     // minHeight: _this.configImgProduct.minHeightImg,
                    //     maxWidth: _this.configImgProduct.maxWidthImg,
                    //     maxHeight: _this.configImgProduct.maxHeightImg
                    // },
                    allowedExtensions: ['jpeg', 'jpg', 'png'],
                    itemLimit: 0
                    // sizeLimit: 51200 // 50 kB = 50 * 1024 bytes
                },
                scaling: {
                    sendOriginal: true, //send images original in true
                    defaultQuality: 100 //quality of the image, range( 1 - 100 )
                },
                // Events handlers
                callbacks: {
                    onUpload: _this.onLoadImg
                    // onComplete: _this.onCompleteLoadImg
                },
                dragAndDrop: {
                    extraDropzones: [_this.$('.image-area-drop'), $('#image-crop-product')]
                }
            });
        },

        /**
        * will upload image
        * @param Number id
        * @param String name
        */
        onLoadImg: function (id, name) {
            var $areaDrop = this.$uploaderProductImg.fineUploader('getDropTarget', id);

            if( $areaDrop !== undefined && $areaDrop.length ){
                if( $areaDrop.hasClass('image-area-drop') ){
                    this.$('.change-image-produt:eq(0)').trigger('click');
                    // this.$modalImageCrop.foundation('reveal', 'open');
                }
            }

            window.Misc.setSpinner( this.$modalImageCrop.find('.content-modal') );
        },

        /**
        * complete event for upload image
        * @param Number id
        * @param String name
        * @param Object res
        * @param Object xhr
        */
        onCompleteLoadImg: function (event, id, name, res) {

            var _this = this;
            if( !res.success )
                return;

            this.$uploaderProductImg.find('.qq-uploader').css( {'border': 'none'} );

            // settings image crop
            if( this.$imgCropProduct.data('Jcrop') !== undefined ) {
                this.jcrop_img.setImage(res.file_path, function () {

                    var dimImg = [res.file_width, res.file_height];

                    _this.changeImageCrop({
                        imgSet: res.file_path,
                        minWidth: _this.configImgProduct.minWidthImg,
                        minHeight: _this.configImgProduct.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height

                    }, function () {
                        window.Misc.removeSpinner({
                            'wrap': _this.$modalImageCrop,
                            'direct': false
                        });
                    });
                });
            }else {
                this.$imgCropProduct.attr('src', res.file_path);

                this.setProductImgCrop( this.$imgCropProduct, function () {

                    _this.changeImageCrop({
                        imgSet: res.file_path,
                        minWidth: _this.configImgProduct.minWidthImg,
                        minHeight: _this.configImgProduct.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height
                    });

                    window.Misc.removeSpinner({
                        'wrap': _this.$modalImageCrop,
                        'direct': false
                    });
                });
            }

            // Add values to the crop form
            this.$formImageCrop.find('input#crop_type').val( 'name' );
            this.$formImageCrop.find('input#file_name').val( res.file_name );
            this.$formImageCrop.find('input#file_type').val( res.file_type );
        },

        /**
        * set image crop plugin
        */
        setProductImgCrop: function ($imgCrop, callback) {
            //images crop
            var _this = this;

            $imgCrop.Jcrop({
                onSelect: this.setCoords,
                onChange: this.setCoords,
                onRelease: function () {
                },
                // minSize: [this.configImgProduct.minWidthImg, this.configImgProduct.minHeightImg],
                // maxSize: [this.configImgProduct.maxWidthImg, this.configImgProduct.maxHeightImg],
                bgColor: 'black',
                bgOpacity: .4,
                setSelect: [ 0, 0, this.configImgProduct.minWidthImg, this.configImgProduct.minHeightImg ],
                aspectRatio:  this.configImgProduct.minWidthImg / this.configImgProduct.minHeightImg,
                boxWidth: $('#image-crop-product').width(),
                boxHeight: 0,
                allowSelect: false,
                allowResize: true
            },function(){
                _this.jcrop_img = this;
                var dimDefault = _this.jcrop_img.getBounds();

                _this.changeImageCrop({
                    imgSet: _this.$imgCropProduct.attr('src'),
                    minWidth: _this.configImgProduct.minWidthImg,
                    minHeight: _this.configImgProduct.minHeightImg,
                    imgWidth: dimDefault[0],
                    imgHeight: dimDefault[1]
                });

                if (typeof(callback) === 'function')
                    callback.call();
            });
        },

        /**
        * handler for set to coords of image crop
        * @param Object coords
        */
        setCoords: function (coords){

            var ratioLesser = this.configImgProduct.minHeightImg / this.configImgProduct.minWidthImg;
            var dimImg = this.jcrop_img !== null ? this.jcrop_img.getBounds() : false,
                rx = $('#preview-img-product').width() / coords.w,
                ry = (ratioLesser * $('#preview-img-product').width()) / coords.h;

            // set content height of content preview
            $('#preview-img-product').height( ratioLesser * $('#preview-img-product').width() );

            this.$formImageCrop.find('input.crop-x').val( coords.x );
            this.$formImageCrop.find('input.crop-y').val( coords.y );
            this.$formImageCrop.find('input.crop-w').val( coords.w );
            this.$formImageCrop.find('input.crop-h').val( coords.h );

            // set preview image
            if( dimImg ){
                this.$previewImgProduct.css({
                    width: Math.round(rx * dimImg[0]) + 'px',
                    height: Math.round(ry * dimImg[1]) + 'px',
                    minWidth: Math.round(rx * dimImg[0]) + 'px',
                    minHeight: Math.round(ry * dimImg[1]) + 'px',
                    marginLeft: '-' + Math.round(rx * coords.x) + 'px',
                    marginTop: '-' + Math.round(ry * coords.y) + 'px'
                });
            }
        },

        /**
        * submit event for image crop
        */
        submitCropImage: function(e) {
            e.preventDefault();

            var _this = this;

            var data = window.Misc.formToJson( e.target );
            data.targ_w = this.configImgProduct.minWidthImg;
            data.targ_h = this.configImgProduct.minHeightImg;

            window.Misc.setSpinner( this.$modalImageCrop.find('.content-modal') );
            this.$formImageCrop.find(':submit').addClass('disabled');

            $.post(document.url + Route.route('file.crop'), data, this.onSuccessCrop)
             .fail(this.onErrorCrop);
        },

        /**
        * success event for crop image
        * @param Object res
        */
        onSuccessCrop: function (resp) {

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
                wrapper: this.$modalImageCrop.find('.content-modal'),
                text: text,
                type: type
            };
            confCrop = $.extend({}, this.configAlert, conf);

            if( resp.success ){
                this.$modalImageCrop.foundation('reveal', 'close');
                this.$('#product-main-image img').attr('src', resp.file_path);
                this.$('#imagen_producto').val( resp.file_path );
                // this.model.set('imagen_producto', resp.file_path, {silent:true});
                // this.model.save({'imagen_producto': resp.file_path}, {patch:true, wait:true});
            }else{
                window.Misc.showAlertBox( confCrop );
            }

            this.$formImageCrop.find(':submit').removeClass('disabled');
            window.Misc.removeSpinner({
                'wrap': this.$modalImageCrop,
                'direct': false
            });
        },

        /**
        * error event for crop image
        * @param Object jqXHR
        * @param String status
        * @param String error
        */
        onErrorCrop: function(jqXHR, status, error) {
            var confCrop = {},
                conf = {
                    wrapper: this.$modalImageCrop.find('.content-modal'),
                    text: 'La imagen no puede ser ajustada.',
                    type: 'alert',
                    close: true
                };

            confCrop = $.extend({}, this.configAlert, conf);

            this.$formImageCrop.find(':submit').removeClass('disabled');
            window.Misc.removeSpinner({
                'wrap': this.$modalImageCrop,
                'direct': false
            });
            window.Misc.showAlertBox( confCrop );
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
        }
   });

})(jQuery, this, this.document);

