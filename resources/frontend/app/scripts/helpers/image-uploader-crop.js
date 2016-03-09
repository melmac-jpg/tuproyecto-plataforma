// image-uploader-crop v1.0 for jQuery, fine-uploader, jcrop
// =======================
// Dependencies: jQuery, fine-uploader, jcrop
// Author: TuProyecto.co
// Developer: @krobing
// Created: 04/03/2016
// Website: tuproyecto.co
// Description: cropping and uploader of images

(function (factory) {
    if (typeof define === 'function' && define.amd) {
        // AMD. Register as an anonymous module.
        define(['jquery'], factory);
    } else if (typeof module === 'object' && module.exports) {
        // Node/CommonJS
        module.exports = factory(require('jquery'));
    } else {
        // Browser globals
        factory(jQuery);
    }
}(function ($) {
    var slice = Array.prototype.slice; // save ref to original slice()
    var splice = Array.prototype.splice; // save ref to original slice()

    var defaults = {
            formCrop: null,
            imgCrop: null,
            previewImg: null,
            uploaderImg: null,
            templateImgUploader: '',
            configImg: {
                maxWidthImg : 0, // 646 * 2
                maxHeightImg : 0, // 374 * 2
                minWidthImg : 0,
                minHeightImg : 0
            },
            uploadding: {
                inputName: 'file',
                endpoint: ''
            },
            cropping: {
                endpoint: '',
                params: {}
            },
            extraDropzones: [$('.image-area-drop'), $('#image-crop-product')],
            // Events handlers
            callbacks: {
                onCropping: function (jcrop_img) {},
                onCropComplete: function (resp, jqXHR) {},
                onCropError: function (jqXHR, error) {},
                onLoadImg: function ($uploaderImg) {},
                onCompleteLoad: function ($uploaderImg, id, name, res) {}
            },
            onChangeImg: function () {}
        };

     /**
     *  Serialize form into json format
     *  @param { string } name class or id of the html element to embed the loader
     *  @return { object } form into json
     */
    function formToJson ( selector ){

        var o = {}, a = [];
        if( $.prototype.isPrototypeOf(selector) ){
            a = selector.serializeArray();
        }
        else{
            a = $(selector).serializeArray();
        }

        $.each( a, function() {
            if ( o[ this.name ] !== undefined ) {
                if ( ! o[this.name].push ) {
                    o[ this.name ] = [ o[ this.name ] ];
                }

                o[ this.name ].push( this.value || '' );

            } else {
                o[ this.name ] = this.value || '';
            }
        });

        return o;
    }

    /**
    * privates methods
    */
    var helpers = {
        reassignActions: function() {
            this.settings.uploaderImg.on('complete', this.onCompleteLoadImg.bind(this));
            this.settings.formCrop.off('submit');
            this.settings.formCrop.on('submit', this.submitCropImage.bind(this));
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

        // check out if exits jQuery plugin fineuploader
        exitsUploaderPlugin: function () {

            if( ({}).hasOwnProperty.call($.fn, 'fineUploader') ){
                return true;
            }else {
                return false;
            }
        },

        // check out if exits jQuery plugin jcrop
        exitsCropPlugin: function () {

            if( ({}).hasOwnProperty.call($.fn, 'Jcrop') ){
                return true;
            }else {
                return false;
            }
        },

        /**
        * set image
        * @param urlImage
        */
        setImage: function (urlImage) {

            var _this = this;

            if( this.settings.imgCrop.data('Jcrop') !== undefined ){
                // settings image crop
                this.jcrop_img.setImage(urlImage, function () {

                    var dimImg = this.getBounds();

                    helpers.changeOptsCrop.call(_this, {
                        imgSet: urlImage,
                        minWidth: _this.settings.configImg.minWidthImg,
                        minHeight: _this.settings.configImg.minHeightImg,
                        imgWidth: dimImg[0],
                        imgHeight: dimImg[1]
                    });

                    // Add values to the crop form
                    _this.settings.formCrop.find('input#crop_type').val( 'url' );
                    _this.settings.formCrop.find('input#file_name').val( urlImage );
                    _this.settings.formCrop.find('input#file_type').val( urlImage.split('.').slice(-1) );

                });
            }
        }

        /**
        * Render FineUploader plugin for user product image
        */
        renderUploaderImg: function ($uploaderImg) {

            if( !helpers.exitsUploaderPlugin() )
                return false;

            var _this = this;

            $uploaderImg.fineUploader({
                debug: false,
                template: this.settings.templateImgUploader,
                // session: {
                //     endpoint: document.url + Route.route('file.temp'),
                //     params: {
                //         'codigo_proyecto': 0
                //     }
                // },
                request: this.settings.uploadding,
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
                    onUpload: helpers.onLoadImg.bind(this)
                    // onComplete: _this.onCompleteLoadImg
                },
                dragAndDrop: {
                    extraDropzones: this.settings.extraDropzones
                }
            });
        },

        /**
        * set image crop plugin
        */
        renderImageCrop: function ($imgCrop, callback) {

            if( !helpers.exitsCropPlugin() )
                return false;

            //images crop
            var _this = this;

            $imgCrop.Jcrop({
                onSelect: helpers.setCoords.bind(this),
                onChange: helpers.setCoords.bind(this),
                onRelease: function () {
                },
                // minSize: [this.settings.configImg.minWidthImg, this.settings.configImg.minHeightImg],
                // maxSize: [this.settings.configImg.maxWidthImg, this.settings.configImg.maxHeightImg],
                bgColor: 'black',
                bgOpacity: .4,
                setSelect: [ 0, 0, this.settings.configImg.minWidthImg, this.settings.configImg.minHeightImg ],
                aspectRatio:  this.settings.configImg.minWidthImg / this.settings.configImg.minHeightImg,
                boxWidth: $('#image-crop-product').width(),
                boxHeight: 0,
                allowSelect: false,
                allowResize: true

            },function(){
                _this.jcrop_img = this;

                var dimDefault = _this.jcrop_img.getBounds();

                helpers.changeOptsCrop.call(_this, {
                    imgSet: _this.settings.imgCrop.attr('src'),
                    minWidth: _this.settings.configImg.minWidthImg,
                    minHeight: _this.settings.configImg.minHeightImg,
                    imgWidth: dimDefault[0],
                    imgHeight: dimDefault[1]
                });

                if (typeof(callback) === 'function')
                    callback.call();
            });
        },

        /**
        * Set select on image crop
        * @param Number imgWidth
        * @param Number imgHeight
        */
        changeOptsCrop: function (options, callback) {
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

            $.extend(settings, options);

            // set properties
            settings.dimSelect = helpers.setSquare.call(null, settings.imgWidth, settings.imgHeight);
            settings.ix = (settings.imgWidth - settings.dimSelect[0])/2;

            // refresh options crop
            this.jcrop_img.setOptions({
                trueSize: [ Math.floor(settings.imgWidth), Math.floor(settings.imgHeight) ]
            });
            this.jcrop_img.setSelect( [settings.ix, settings.iy, settings.dimSelect[0], settings.dimSelect[1]] );

            this.settings.previewImg.attr('src', settings.imgSet);

            //run callback
            if (typeof callback == 'function') {
                callback.call();
            }
        },

        /**
        * submit event for image crop
        */
        submitCropImage: function(e) {
            e.preventDefault();

            var _this = this;

            var data = formToJson( e.target );
            data.targ_w = this.settings.configImg.minWidthImg;
            data.targ_h = this.settings.configImg.minHeightImg;

            $.extend(data, this.settings.cropping.params);

            if( $.isFunction(this.settings.callbacks['onCropping']) )
                this.settings.callbacks['onCropping'].call(this, this.jcrop_img);

            // window.Misc.setSpinner( $(e.target).find('.content-modal') );
            this.settings.formCrop.find(':submit').addClass('disabled');

            $.post(this.settings.cropping.endpoint, data, helpers.onSuccessCrop.bind(this))
             .fail(helpers.onErrorCrop.bind(this));
        },

        // --------------
        // events handler
        // --------------
        /**
        * handler for set to coords of image crop
        * @param Object coords
        */
        setCoords: function (coords){

            var ratioLesser = this.settings.configImg.minHeightImg / this.settings.configImg.minWidthImg;
            var dimImg = this.jcrop_img !== null ? this.jcrop_img.getBounds() : false,
                rx = $('#preview-img-product').width() / coords.w,
                ry = (ratioLesser * $('#preview-img-product').width()) / coords.h;


            // set content height of content preview
            $('#preview-img-product').height( ratioLesser * $('#preview-img-product').width() );

            this.settings.formCrop.find('input.crop-x').val( coords.x );
            this.settings.formCrop.find('input.crop-y').val( coords.y );
            this.settings.formCrop.find('input.crop-w').val( coords.w );
            this.settings.formCrop.find('input.crop-h').val( coords.h );

            // set preview image
            if( dimImg ){
                this.settings.previewImg.css({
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
        * will upload image
        * @param Number id
        * @param String name
        */
        onLoadImg: function (id, name) {
            var $areaDrop = this.settings.uploaderImg.fineUploader('getDropTarget', id);

            if( $areaDrop !== undefined && $areaDrop.length ){
                if( $areaDrop.hasClass('image-area-drop') ){

                    helpers.reassignActions.call(this);
                    // this.$('.change-image-gallery:eq(0)').trigger('click');
                    // this.$modalImageCrop.foundation('reveal', 'open');
                }
            }

            if( $.isFunction(this.settings.callbacks['onLoadImg']) )
                this.settings.callbacks['onLoadImg'].call(this, this.settings.uploaderImg);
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

            // settings image crop
            if( this.settings.imgCrop.data('Jcrop') !== undefined ) {

                this.jcrop_img.setImage(res.file_path, function () {

                    var dimImg = [res.file_width, res.file_height];

                    helpers.changeOptsCrop.call(this, {
                        imgSet: res.file_path,
                        minWidth: this.configImgProduct.minWidthImg,
                        minHeight: this.configImgProduct.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height

                    }, function () {
                        // window.Misc.removeSpinner({
                        //     'wrap': this.$modalImageCrop,
                        //     'direct': false
                        // });
                    });
                }.bind(this));

            }else {

                this.settings.imgCrop.attr('src', res.file_path);

                helpers.renderImageCrop.call(this, this.settings.imgCrop, function () {

                    helpers.changeOptsCrop.call(this, {
                        imgSet: res.file_path,
                        minWidth: this.configImgProduct.minWidthImg,
                        minHeight: this.configImgProduct.minHeightImg,
                        imgWidth: res.file_width,
                        imgHeight: res.file_height
                    });

                    // window.Misc.removeSpinner({
                    //     'wrap': this.$modalImageCrop,
                    //     'direct': false
                    // });
                }.bind(this));
            }

            // Add values to the crop form
            this.settings.formCrop.find('input#crop_type').val( 'name' );
            this.settings.formCrop.find('input#file_name').val( res.file_name );
            this.settings.formCrop.find('input#file_type').val( res.file_type );

            if( $.isFunction(this.settings.callbacks['onCompleteLoad']) )
                this.settings.callbacks['onCompleteLoad'].call(this, this.settings.uploaderImg, id, name, res);
        },

        /**
        * success event for crop image
        * @param Object res
        * @param String status
        * @param Object jqXHR
        */
        onSuccessCrop: function (resp, status, jqXHR) {

            this.settings.formCrop.find(':submit').removeClass('disabled');

            // call crop complete
            if( $.isFunction(this.settings.callbacks['onCropComplete']) )
                this.settings.callbacks['onCropComplete'].call(this, resp, jqXHR);

        },

        /**
        * error event for crop image
        * @param Object jqXHR
        * @param String status
        * @param String error
        */
        onErrorCrop: function(jqXHR, status, error) {

            this.settings.formCrop.find(':submit').removeClass('disabled');

            // call crop error
            if( $.isFunction(this.settings.callbacks['onCropError']) )
                this.settings.callbacks['onCropError'].call(this, jqXHR, error);

        }
    }

    // plugin class
    // instance the plugin
    // -------------------
    $.imageUploaderCrop = function (element, options) {
        options || (options = {});

        // parameters
        var plugin = this;

        // set attributes
        this.jcrop_img = null;
        this.element = element;
        this.$element = $(element);


        // initialize plugin
        if( ({}).hasOwnProperty.call(this, 'init') )
            plugin.init(element, options);
    }

    // extends prototype of plugin
    $.imageUploaderCrop.prototype = {

        // plugin's settings
        settings : {},

        /**
        * Constructor method
        */
        init : function(element, options) {

            this.settings = $.extend({}, defaults, options);

            // check out if already was assigned the jcrop library
            if( this.settings.imgCrop && this.settings.imgCrop.data('Jcrop') !== undefined ){
                this.jcrop_img = this.settings.imgCrop.data('Jcrop');
                // this.jcrop_img.destroy();
            }
        },

        /**
        * -----------
        * Api methods
        * -----------
        */
        changeImg : function(urlImage) {


            if( $.isFunction(this.settings.onChangeImg) ) this.settings.onChangeImg.call();
        }
    };

    $.fn.imageUploaderCrop = function(optsOrCmd) {
        var self = this, selfArgs = arguments, retVals = [];

        if ( $(this).data('imageUploaderCrop') !== undefined && ({}).hasOwnProperty.call($(this).data('imageUploaderCrop'), optsOrCmd)  ) {

            return $(this).data('imageUploaderCrop')[optsOrCmd]( slice.call(selfArgs, 1) );

        } else if (typeof optsOrCmd === 'object' || !optsOrCmd) {

            return this.each(function() {
                if (undefined == $(this).data('imageUploaderCrop')) {

                    var plugin = new $.imageUploaderCrop(this, optsOrCmd);
                    $(this).data('imageUploaderCrop', plugin);
                }
            });

        } else {
            $.error( 'Method "' +  optsOrCmd + '" does not exist in imageUploaderCrop - (krobing) plugin!');
        }
    }

}));
