/**
* Class RequirementProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.RequirementProjectView = Backbone.View.extend({

        el: '#call-content',
        template: _.template( ($('#requirement-project').html() || '') ),
        templateMainImg: _.template( ($('#main-image-project-tpl').html() || '') ),
        templateTopDetail: _.template( ($('#info-basic-project-tpl').html() || '') ),
        templateLocation: _.template( ($('#info-location-project-tpl').html() || '') ),
        templateTag: _.template( ($('#info-tag-project-tpl').html() || '') ),
        templateSummary: _.template( ($('#info-summary-project-tpl').html() || '') ),
        templateVideo: _.template( ($('#info-video-project-tpl').html() || '') ),
        templateDescription: _.template( ($('#info-description-project-tpl').html() || '') ),
        events: {
            'click #change-image-project': 'onChangeImage'
        },

        /**
        * Constructor Method
        */
        initialize: function(){

            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalImg', 'closeModalImg');

            // this.setElement( this.el );

            //Init Attribute
            this.$modalImageCrop = $('#modal-image-project');

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listener
            this.listenTo( this.model, 'change:id_entidad', this.render );
            this.listenTo( this.model, 'change:imagen_usuario', this.renderMainImage );
            this.listenTo( this.model, 'change:nombre_usuario', this.renderInfoBasic );
            this.listenTo( this.model, 'change:codigo_ciudad change:codigo_categoria_proyecto', this.renderInfoLocation );
            this.listenTo( this.model, 'change:tags', this.renderInfoTag );
            this.listenTo( this.model, 'change:video_entidad', this.renderInfovideo );
            this.listenTo( this.model, 'change:descripcion_entidad', this.renderInfoDescription );
            this.listenTo( this.model, 'change:biografia_usuario', this.renderInfoSummary );

            // this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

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

            if(window.Misc.checkSession(false)) {
                // call image uploader crop
                this.setImgUploaderCrop();
            }

            this.ready();
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            // overwrite model id attribute
            if( this.model.changed.id_entidad !== undefined ) {

                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_entidad';
                this.model.set( {'codigo_entidad': this.model.get('codigo_entidad')}, {'silent':true} );

                // reference to views
                this.renderMainImage();
                this.referenceToViews();
                this.renderInfoBasic();
                this.renderInfovideo();
                this.renderInfoLocation();
                this.renderInfoTag();
                this.renderInfoDescription();
                this.renderInfoSummary();
            }

            return this;
        },

        /**
        * fires libraries js
        */
        ready: function () {

            var _this = this;

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('dropdown', 'reflow');
                $(document).foundation('tab', 'reflow');
            }

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') )
                window.initComponent.spinnerTrigger();


            if( typeof(window.initComponent.configSticky) == 'function' && _.has($.fn, 'sticky') )
                window.initComponent.configSticky();

            // summary project for view more
            window.Misc.showMore({'container': this.$('.text-summary-project'), 'maxlen': 180});

        },

        referenceToViews: function(){

            var _this = this;

            if(window.Misc.checkSession(false)) {
               
                // Instance edit profile view
                this.editProject = new app.EditProject({
                    el: this.$el,
                    model: this.model,
                    parameters: {
                        // 
                    }
                });
                if( this.editProject )
                    this.editProject.render();
            }
        },

        // ==============================================
        //           start image uploader and crop
        // ==============================================

        /**
        * set image uploader crop
        */
        setImgUploaderCrop: function () {

            var _this = this;

            this.$el.imageUploaderCrop({
                formCrop: $('#form-project-upload-crop'),
                imgCrop: $('#img-project-tocrop'),
                previewImg: $('#project-preview-tocrop'),
                uploaderImg: $('#uploader-image-project'),
                templateImgUploader: 'qq-img-uploader-template',
                configImg: {
                    maxWidthImg : 770 * 4,
                    maxHeightImg : 460 * 4,
                    minWidthImg : 770,
                    minHeightImg : 460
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
                extraDropzones: [/*this.$('#project-main-image'),*/ $('#image-crop-project')],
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
                                _this.model.save({'imagen_usuario': resp.file_path}, {
                                    patch: true,
                                    wait: true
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
                this.$el.imageUploaderCrop('changeImage', this.model.get('imagen_usuario'));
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
        },

        /**
        * render main image
        */
        renderMainImage: function (model, value, opts) {

            this.$('#project-main-image').html( this.templateMainImg(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info basic
        */
        renderInfoBasic: function (model, value, opts) {

            this.$('#project-name-container').html( this.templateTopDetail(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info Location
        */
        renderInfoLocation: function (model, value, opts) {

            this.$('#project-location-container').html( this.templateLocation(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info tag
        */
        renderInfoTag: function (model, value, opts) {

            this.$('#project-tag-container').removeClass('editing').html( this.templateTag(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info summary
        */
        renderInfoSummary: function (model, value, opts) {

            this.$('#project-summary-container').removeClass('editing').html( this.templateSummary(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info video
        */
        renderInfovideo: function (model, value, opts) {

            this.$('#project-video-container').html( this.templateVideo(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info description
        */
        renderInfoDescription: function (model, value, opts) {

            this.$('#project-description-container').removeClass('editing').html( this.templateDescription(this.model.toJSON()) );
            this.ready();
        }
    });

})(jQuery, this, this.document);