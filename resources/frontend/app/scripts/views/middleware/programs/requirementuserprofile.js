/**
* Class RequirementUserProfileView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.RequirementUserProfileView = Backbone.View.extend({

        template: _.template( ($('#requirement-profile-user').html() || '') ),
        templateMainImg: _.template( ($('#main-image-profile-user-tpl').html() || '') ),
        templateTopDetail: _.template( ($('#info-basic-profile-tpl').html() || '') ),
        templateLocation: _.template( ($('#info-location-profile-tpl').html() || '') ),
        templateSummary: _.template( ($('#info-summary-profile-tpl').html() || '') ),
        templateBasic: _.template( ($('#info-basic-user-profile-tpl').html() || '') ),
        events: {
            'click #change-image-step-profile': 'onChangeImage'
        },
        parameters: {
            'person': ''
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){

            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalImg', 'closeModalImg');

            this.setElement( this.el );

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            //Init Attribute
            this.$modalImageCrop = $('#modal-image-call-profile-user');

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            //Init Attributes
            this.reasonList = new app.UserReasonList();
            this.educationList = new app.UserEducationList();
            this.specialitiesList = new app.UserSpecialitiesList();
            this.interestsList = new app.UserInterestsList();

            // Events Listener
            this.listenTo( this.model, "change:id", this.render );
            this.listenTo( this.model, 'change:imagen_usuario', this.renderMainImage );
            this.listenTo( this.model, 'change:nombre_usuario', this.renderInfoName );
            this.listenTo( this.model, 'change:codigo_ciudad change:nickname_usuario change:profesion_usuario', this.renderInfoLocation );
            this.listenTo( this.model, 'change:biografia_usuario', this.renderInfoSummary );
            this.listenTo( this.model, 'change:pagina_web_usuario change:fecha_nacimiento_usuario change:pagina_web_usuario change:pagina_web_usuario change:pagina_web_usuario change:correo_electronico change:direccion_usuario change:movil_usuario change:telefono_usuario change:genero_persona change:estado_civil_persona change:identificacion_usuario', this.renderInfoBasic );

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
                $(document).foundation('dropdown', 'reflow');
                $(document).foundation('tab', 'reflow');
            }

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'sspinner') )
                window.initComponent.spinnerTrigger();

            if( typeof(window.initComponent.configSticky) == 'function' && _.has($.fn, 'sticky') )
                window.initComponent.configSticky();

        },

        /*
        * Render View Element 
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );
            
            // overwrite model id attribute
            if( this.model.changed.id !== undefined ) { 
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_usuario';
                this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});
                
                // reference to views
                this.renderMainImage();
                this.renderInfoName();
                this.renderInfoLocation();
                this.renderInfoSummary();
                this.renderInfoBasic();
                this.referenceToViews();
            }

            return this;
        },

        /**
        * reference to instande views
        */
        referenceToViews: function () {

            var _this = this;

            // Instance edit profile view
            var editProfile = new app.UserEditProfile({
                el: this.$el,
                model: this.model,
                parameters: {
                    'reasonsList': this.reasonList,
                    'educationList': this.educationList,
                    'specialitiesList': this.specialitiesList,
                    'interestsList': this.interestsList,
                    'user': this.model.get('codigo_usuario')
                }
            });
            if( editProfile )
                editProfile.render();

            // Education
            this.educationList.fetch({
                data: {codigo_persona: this.model.get('codigo_persona')}, 
                reset: true
            });

            // Reason
            this.reasonList.fetch({
                data: {codigo_usuario: this.model.get('codigo_usuario')},
                reset: true
            });

            // Specialities
            this.specialitiesList.fetch({
                data: {codigo_usuario: this.model.get('codigo_usuario')},
                reset: true
            });

            // Interests
            this.interestsList.fetch({
                data: {codigo_usuario: this.model.get('codigo_usuario')},
                reset: true
            });
        },

        /**
        * render main image
        */
        renderMainImage: function (model, value, opts) {

            this.$('#user-profile-main-image').html( this.templateMainImg( this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info basic
        */
        renderInfoName: function (model, value, opts) {

            this.$('#profile-name-container').html( this.templateTopDetail(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info Location
        */
        renderInfoLocation: function (model, value, opts) {

            this.$('#profile-location-container').html( this.templateLocation(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info summary
        */
        renderInfoSummary: function (model, value, opts) {

            this.$('#profile-summary-container').removeClass('editing').html( this.templateSummary(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info summary
        */
        renderInfoBasic: function (model, value, opts) {

            this.$('#profile-basic-container').html( this.templateBasic(this.model.toJSON()) );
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
                formCrop: $('#form-call-profile-user-crop'),
                imgCrop: $('#img-user-call-tocrop'),
                previewImg: $('#user-profile-preview-tocrop'),
                uploaderImg: $('#uploader-image-user-profile'),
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
                extraDropzones: [/*this.$('#project-main-image'),*/ $('#image-crop-user-profile')],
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
                                _this.model.save({'imagen_usuario': resp.file_path}, {patch:true, wait:true});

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
        }
    });

})(jQuery, this, this.document);