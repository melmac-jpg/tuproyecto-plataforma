/**
* Class SurveyQuestionView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.SurveyQuestionView = Backbone.View.extend({
        className: 'item-question-survey panel-item',
        templateOpenQuestion: _.template( ($('#survey-open-question-tpl').html() || '') ),
        templateSingleQuestion: _.template( ($('#survey-single-answer-tpl').html() || '') ),
        templateMultipleQuestion: _.template( ($('#surver-multiple-answer-tpl').html() || '') ),
        templateUploadQuestion: _.template( ($('#survey-upload-answer-tpl').html() || '') ),
        events: {
            'click .upload-image-survey-question': 'onChangeImage'
        },
        parameters: {
            renderTemplate: 'templateOpenQuestion',
            review: false
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'openModalImg', 'closeModalImg');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            // Init Attributes
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listeners
            this.listenTo(this.model, 'change', this.render);
            this.listenTo(this.model, 'remove', this.remove);
            this.listenTo(this.model, 'addAfter', this.addAfter);
        },

        /**
        * Render View Element
        */
        render: function () {
            var attributes = this.model.toJSON();
            attributes.review = this.parameters.review;

            this.$el.html( this[this.parameters['renderTemplate']](attributes) ).fadeIn('fast');

            // Initialize renference to elements

            // overwrite model id attribute
            if( this.model.attributes.codigo_pregunta_encuesta ) {

                this.model.idAttribute = 'codigo_pregunta_encuesta';
                this.model.set( {'codigo_pregunta_encuesta': this.model.get('codigo_pregunta_encuesta')}, {'silent':false} );
            }

            if( !this.parameters.review && this.model.get('tipo_campo_pregunta') == window._tp.typeQuestionField['image'] || this.model.get('tipo_campo_pregunta') == window._tp.typeQuestionField['image_multiple'] ){

                this.$modalImageCrop = $('#modal-image-survey');

                // call image uploader crop
                this.setImgUploaderCrop();
            }

            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(model, collection, opts){

            var _this = this;

            if( opts.onAdd )
                return

            this.$el.fadeOut('fast', function (){
                _this.$el.remove();
            });
        },

        /**
        * add element after
        * @param Object|String addEl; Dom element or html strimg or element jQuery
        */
        addAfter: function (addEl) {

            if( addEl ) this.$el.after(addEl);
        },

        // ==============================================
        //           start image uploader and crop
        // ==============================================

        /**
        * set image uploader crop
        */
        setImgUploaderCrop: function () {

            var _this = this,
                configImg = this.model.get('upload_config');

            if( !_.isUndefined(configImg) ){
                this.$modalImageCrop.find('.image-size-real')
                                        .text('('+ (configImg['minWidthImg'] || 770) +'px Por '+ (configImg['minHeightImg'] || 460) +'px)');
            }

            this.$el.imageUploaderCrop({
                formCrop: $('#form-survey-image-crop'),
                imgCrop: $('#image-survey-tocrop'),
                previewImg: $('#survey-preview-tocrop'),
                uploaderImg: $('#uploader-image-survey'),
                templateImgUploader: 'qq-img-uploader-template',
                configImg: {
                    maxWidthImg : (!_.isUndefined(configImg) && configImg['minWidthImg']) ? configImg['minWidthImg'] * 10 : 770 * 4,
                    maxHeightImg : (!_.isUndefined(configImg) && configImg['minHeightImg']) ? configImg['minHeightImg'] * 10 : 460 * 4,
                    minWidthImg : (!_.isUndefined(configImg) && configImg['minWidthImg']) ? configImg['minWidthImg'] : 770,
                    minHeightImg : (!_.isUndefined(configImg) && configImg['minHeightImg']) ? configImg['minHeightImg'] : 460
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
                extraDropzones: [/*this.$('.wrapper-image-survey'),*/ $('#image-crop-survey')],
                // Events handlers
                callbacks: {
                    onLoadImg: function ($uploaderImg, id, name) {

                        var $areaDrop = $uploaderImg.fineUploader('getDropTarget', id);

                        if( $areaDrop !== undefined && $areaDrop.length ) {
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

                                // _this.model.save({'imagen_usuario': resp.file_path}, {
                                //     patch: true,
                                //     wait: true
                                // });
                                _this.$('#image-thumb-'+ _this.model.get('codigo_pregunta_encuesta')).attr('src', resp.file_path);
                                _this.$('#pregunta_'+ _this.model.get('codigo_pregunta_encuesta') +'_opcion_0').val(resp.file_path);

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

            if( this.$el.data('imageUploaderCrop') != undefined )
                this.$el.imageUploaderCrop('changeImage', this.model.get('respuesta'));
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
