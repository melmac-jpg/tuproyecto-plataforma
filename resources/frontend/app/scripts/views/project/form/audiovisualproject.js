/**
* Class AudiovisualFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.AudiovisualFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#audiovisual-formproject-tpl').html() || '') ),
        formCreate: '#form-audiovisual-project',
        events: {
            'submit #form-audiovisual-project': 'onStore',
            'keyup #video-project-txt': 'onPreviewVideo'
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onLoadImg', 'onCompleteLoadImg', 'setCoords', 'submitCrop', 'onSuccessCrop', 'onErrorCrop');
            _.extend(this.parameters, opts.parameters);

            this.events[ 'submit '+ this.formCreate ] = 'onStore';
            //Initialize Attributes
            this.$modalForm = this.parameters['modal-form'];
            this.$imgCrop = $('#image-project-tocrop');
            this.$modalCropImg = $('#modal-inside-form');
            this.$formCropProject = $('#form-project-crop');
            this.configAlert = {
                'wrapper': this.parameters['modal-form'],
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };
            this.configImage = {
                maxWidthImg : 770 * 2,
                maxHeightImg : 460 * 2,
                minWidthImg : 770,
                minHeightImg : 460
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

            // Events customize
            this.$formCropProject.on('submit', this.submitCrop);
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$formCreate = this.$( this.formCreate );
            this.$uploaderImage = this.$('#fine-uploader-image');
            // this.$videotxt = this.$('#video-project-txt');
            this.$videoPreview = this.$('#video-project-preview');
            this.$fieldImgProject = this.$('input#imagen_proyecto');
            this.$imgProject = this.$('img#project-image');

            return this.el;
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {

            // check out if already was assigned the jcrop library
            if( this.$imgCrop.data('Jcrop') !== undefined ){
                this.jcrop_pj = this.$imgCrop.data('Jcrop');
                this.jcrop_pj.destroy();
            }
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            //trigger functions
            this.renderUploaderImg();
            this.setImageCrop();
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
            this.jcrop_pj.setOptions({
                trueSize: [ Math.floor(settings.imgWidth), Math.floor(settings.imgHeight) ]
            });
            this.jcrop_pj.setSelect( [settings.ix, settings.iy, settings.dimSelect[0], settings.dimSelect[1]] );

            //run callback
            if (typeof(callback) === 'function') {
                callback.call();
            }
        },

        /**
        * Render FineUploader plugin
        */
        renderUploaderImg: function () {

            var _this = this;

            this.$uploaderImage.fineUploader({
                debug: false,
                template: 'qq-template-image',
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
                form: {
                    element: 'form-audiovisual-project',
                    interceptSubmit: false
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
                    //     // minWidth: _this.configImage.minWidthImg,
                    //     // minHeight: _this.configImage.minHeightImg,
                    //     maxWidth: _this.configImage.maxWidthImg,
                    //     maxHeight: _this.configImage.maxHeightImg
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
                    onUpload: _this.onLoadImg,
                    onComplete: _this.onCompleteLoadImg
                },
                dragAndDrop: {
                    extraDropzones: [_this.$('#project-picture-image'), $('#image-crop-project')]
                }
            });
        },

        /**
        * will upload image
        * @param Number id
        * @param String name
        */
        onLoadImg: function (id, name) {
            var $areaDrop = this.$uploaderImage.fineUploader('getDropTarget', id);

            if( $areaDrop !== undefined && $areaDrop.length ){
                if( $areaDrop.attr('id') == 'project-picture-image' ){
                    //open image modal crop
                    this.$modalCropImg.dialog('open');
                }
            }

            window.Misc.setSpinner( this.$modalCropImg.find('.content-modal') );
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

            // console.log( this.$uploaderImage.fineUploader('getDropTarget', id) );
            this.$uploaderImage.find('.qq-uploader')
                               .css({
                                    'border': 'none'
                               });

            // settings image crop
            this.jcrop_pj.setImage(res.file_path, function () {

                var dimImg = [res.file_width, res.file_height];

                _this.changeImageCrop({
                    imgSet: res.file_path,
                    minWidth: _this.configImage.minWidthImg,
                    minHeight: _this.configImage.minHeightImg,
                    imgWidth: res.file_width,
                    imgHeight: res.file_height
                });

                window.Misc.removeSpinner({
                    'wrap': _this.$modalCropImg,
                    'direct': false
                });

                _this.$modalCropImg.dialog('open');
            });

            // Add values to the crop form
            this.$formCropProject.find('input#crop_type').val( 'name' );
            this.$formCropProject.find('input#file_name').val( res.file_name );
            this.$formCropProject.find('input#file_type').val( res.file_type );

            // Events customize
            $(document).one( "dialogclose", '#modal-inside-form', function( event, ui ) {
                // console.log( 'Close modal inside form' );
                // _this.$uploaderImage.fineUploader('deleteFile', id);
            });

        },

        /**
        * set image crop plugin
        */
        setImageCrop: function () {
            //images crop
            var _this = this;

            this.$imgCrop.Jcrop({
                onSelect: this.setCoords,
                onChange: this.setCoords,
                onRelease: function () {
                },
                // minSize: [this.configImage.minWidthImg, this.configImage.minHeightImg],
                // maxSize: [this.configImage.minWidthImg, this.configImage.minHeightImg],
                bgColor: 'black',
                bgOpacity: .4,
                setSelect: [ 0, 0, this.configImage.minWidthImg, this.configImage.minHeightImg ],
                aspectRatio:  this.configImage.minWidthImg / this.configImage.minHeightImg,
                boxWidth: 510,
                boxHeight: 0,
                allowSelect: false,
                allowResize: true
            },function(){
                _this.jcrop_pj = this;
            });
        },

        /**
        * handler for set to coords of image crop
        * @param Object coords
        */
        setCoords: function (coords){
            // console.log( coords );
            this.$formCropProject.find('input.crop-x').val( coords.x );
            this.$formCropProject.find('input.crop-y').val( coords.y );
            this.$formCropProject.find('input.crop-w').val( coords.w );
            this.$formCropProject.find('input.crop-h').val( coords.h );
        },

        /**
        * submit event for image crop
        */
        submitCrop: function(e) {

            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            data.targ_w = this.configImage.minWidthImg;
            data.targ_h = this.configImage.minHeightImg;

            window.Misc.setSpinner( this.$modalCropImg.find('.content-modal') );
            this.$formCropProject.find(':submit').addClass('disabled');

            $.post(document.url + Route.route('file.crop'), data, this.onSuccessCrop)
             .fail(this.onErrorCrop);
        },

        /**
        * success event for crop image
        * @param Object res
        */
        onSuccessCrop: function (res) {

            if( res.success ){
                this.$modalCropImg.dialog('close');
                this.$fieldImgProject.val(res.file_path);
                this.$imgProject.attr('src', res.file_path);
            }

            this.$formCropProject.find(':submit').removeClass('disabled');
            window.Misc.removeSpinner({
                'wrap': this.$el,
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
                    wrapper: this.$modalCropImg.find('.content-modal'),
                    text: 'La imagen no puede ser ajustada.',
                    type: 'alert',
                    close: true
                };

            confCrop = $.extend({}, this.configAlert, conf);

            this.$formCropProject.find(':submit').removeClass('disabled');
            window.Misc.removeSpinner({
                'wrap': this.$modalCropImg,
                'direct': false
            });
            window.Misc.showAlertBox( confCrop );
         },

        /**
        * Event preview video
        */
        onPreviewVideo: function (e) {

            var $fldVideo = $(e.target),
                urlVideo = $fldVideo.val();


            if( window.Misc.isUrl(urlVideo) ){

                urlVideo = window.Misc.convertVideoEmbed(urlVideo, 'embed');
                console.log( urlVideo );
                if( urlVideo ){
                    this.$videoPreview.attr('src', urlVideo);
                }
            }
        }
    });

})(jQuery, this, this.document);
