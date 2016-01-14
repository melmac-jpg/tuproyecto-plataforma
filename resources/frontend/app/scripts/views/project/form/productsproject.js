/**
* Class ProductsFormProjectView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.ProductsFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#products-formproject-tpl').html() || '') ),
        templateEditProduct: _.template( ($('#edit-product-project-tpl').html() || '') ),
        formCreate: '#form-project-product',
        events: {
            'click .add-product-to-project': 'onEditProduct'
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onCreateProduct', 'onCompleteLoadImg', 'setCoords', 'onSuccessCrop');
            // this.events[ 'submit '+ this.formCreate ] = 'onStore';
            _.extend(this.parameters, opts.parameters);

            //Initialize Attributes
            this.projectProductsList = new app.ProjectProductList();
            this.$carouselForm = this.parameters['carousel-form'];
            this.$modalProduct = $('#modal-inside-form-base');
            this.$uploaderProductImg = null;
            this.$imgCropProduct = null;
            this.$previewImgProduct = null;
            this.jcrop_product = null;
            this.configImgProduct = {
                maxWidthImg : 646 * 2,
                maxHeightImg : 374 * 2,
                minWidthImg : 646,
                minHeightImg : 374
            };
            this.configAlert = {
                'wrapper': this.parameters['modal-form'],
                'closeTime': 7000,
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
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
            this.on( 'openform', this.modalEditProduct );

            $(document).off('submit', this.formCreate);
            $(document).on('submit', this.formCreate, this.onCreateProduct);
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$productsList = this.$('#products-project-list');

            // Instance project products list
            this.productListView = new app.ProductProjectListView({
                el: this.$productsList,
                collection: this.projectProductsList,
                parameters: {
                    'modal-form': this.parameters['modal-form'],
                    'carousel-form': this.parameters['carousel-form']
                }
            });
            this.productListView.productProjectView = this;
            this.productListView.render();
            this.projectProductsList.getFirstPage({
                data: {
                    project: this.model.get('codigo_proyecto'),
                    'type': 'proyectos'
                },
                reset:true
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
        * fires libraries js and functions
        */
        ready: function  () {

            // trigger libraries

            // trigger functions
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * add new product to the project
        */
        onEditProduct: function (e) {
            e.preventDefault();

            // reset edit model prodruct
            this.productListView.modelEdit = {};

            this.modalEditProduct();
        },

        /**
        * open product edit/create form
        */
        modalEditProduct: function (options) {

            var _this = this,
                opts = {
                    'editable': false,
                    'title': 'Crear producto',
                    'imagen_producto': '',
                    'nombre_producto': '',
                    'descripcion_producto': '',
                    'codigo_categoria_producto': 0,
                    'privacidad_producto': 0,
                    'precio_producto': '',
                    'codigo_iva_producto': 0
                };
            _.extend(opts, options);

            this.$modalProduct.dialog( "option", "title", opts.title );
            this.$modalProduct.find('.content-modal').html( this.templateEditProduct(opts) );
            // Reference to the modal's elements
            this.$uploaderProductImg = this.$modalProduct.find('#uploader-image-product');
            this.$imgCropProduct = this.$modalProduct.find('#image-product-tocrop');
            this.$previewImgProduct = this.$modalProduct.find('#product-preview-tocrop');

            // set uploader and crop image
            this.renderUploaderProductImg(this.$uploaderProductImg);
            this.setProductImgCrop(this.$imgCropProduct);

            this.$modalProduct.dialog('open');

            $( this.formCreate ).foundation('abide');

            // to fire puglins
            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();

            if( typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();
        },

        /**
        * trigger event create
        * @param Object form creater
        */
        triggerCreate: function (form) {
            this.productListView.trigger('onCreate', form, {
                codigo_proyecto: this.model.get('codigo_proyecto'),
                codigo_clase_producto: window._tp.product.class['product']
            });
        },

        /**
        * event create or edit product
        */
        onCreateProduct: function (e) {
            e.preventDefault();

            var dataCrop = window.Misc.formToJson( e.target );
            dataCrop.targ_w = this.configImgProduct.minWidthImg;
            dataCrop.targ_h = this.configImgProduct.minHeightImg;

            $(e.target).find(':submit').addClass('disabled');

            // save image cropped
            if( _.isString(dataCrop['file_name']) && dataCrop['file_name'].length ){
                $.post(document.url + Route.route('file.crop'), dataCrop, this.onSuccessCrop);
                 // .fail(this.onErrorCrop);
            }else {
                this.triggerCreate(e.target);
            }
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
                wrapper: this.$modalProduct.find('.content-modal'),
                text: text,
                type: type
            };
            confCrop = $.extend({}, this.configAlert, conf);

            if( resp.success ){

                this.$modalProduct.find('input#imagen_producto').val(resp.file_path);
                this.triggerCreate( $(this.formCreate)[0] );

            }else{
                window.Misc.showAlertBox( confCrop );
                $(this.formCreate).find(':submit').removeClass('disabled');
            }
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
            this.jcrop_product.setOptions({
                trueSize: [ Math.floor(settings.imgWidth), Math.floor(settings.imgHeight) ]
            });
            this.jcrop_product.setSelect( [settings.ix, settings.iy, settings.dimSelect[0], settings.dimSelect[1]] );

            this.$previewImgProduct.attr('src', settings.imgSet);

            //run callback
            if (typeof(callback) === 'function') {
              callback.call();
            }
        },

        /**
        * Render FineUploader plugin for user avatar
        */
        renderUploaderProductImg: function ( $uploaderImg ) {

            var _this = this;

            $uploaderImg.fineUploader({
                debug: false,
                template: 'qq-product-img-template',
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
                    // onUpload: _this.onLoadImg,
                    onComplete: _this.onCompleteLoadImg
                },
                dragAndDrop: {
                    extraDropzones: [$('#image-crop-product')]
                }
            });
        },

        /**
        * complete event for upload image
        * @param Number id
        * @param String name
        * @param Object res
        * @param Object xhr
        */
        onCompleteLoadImg: function (id, name, res, xhr) {

            var _this = this;
            if( !res.success )
                return;

            var $formCrop = $( this.formCreate );

            this.$uploaderProductImg.find('.qq-uploader').css( {'border': 'none'} );

            // settings image crop
            if(this.jcrop_product != null) {
                this.jcrop_product.setImage(res.file_path, function () {

                    var dimImg = [res.file_width, res.file_height];

                    _this.changeImageCrop({
                        imgSet: res.file_path,
                        minWidth: _this.configImgProduct.minWidthImg,
                        minHeight: _this.configImgProduct.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height
                    });
                });
            }else {
                this.$imgCropProduct.attr('src', res.file_path);
                this.setProductImgCrop( this.$imgCropProduct );
            }

            // Add values to the crop form
            $formCrop.find('input#crop_type').val( 'name' );
            $formCrop.find('input#file_name').val( res.file_name );
            $formCrop.find('input#file_type').val( res.file_type );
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
                boxWidth: 235,
                boxHeight: 0,
                allowSelect: false,
                allowResize: true
            },function(){
                _this.jcrop_product = this;
                if (typeof(callback) === 'function') {
                  callback.call();
                }
            });
        },

        /**
        * handler for set to coords of image crop
        * @param Object coords
        */
        setCoords: function (coords){
            var dimImg = this.jcrop_product !== null ? this.jcrop_product.getBounds() : false,
                rx = 235 / coords.w,
                ry = 136 / coords.h;

            var $formCrop = $( this.formCreate );

            $formCrop.find('input.crop-x').val( coords.x );
            $formCrop.find('input.crop-y').val( coords.y );
            $formCrop.find('input.crop-w').val( coords.w );
            $formCrop.find('input.crop-h').val( coords.h );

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
        }
    });

})(jQuery, this, this.document);
