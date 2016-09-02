/**
* Class ProfileMentorView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProfileMentorView = Backbone.View.extend({

        el: '#mentoring-content',
        template: _.template( ($('#mentor-detail-tpl').html() || '') ),
        templateAsisstance: _.template( ($('#info-assistance-mentor-tpl').html() || '') ),
        templateExperience: _.template( ($('#info-experience-mentor-tpl').html() || '') ),
        templateExpertise: _.template( ($('#info-expertise-mentor-tpl').html() || '') ),
        templateMainImg: _.template( ($('#main-image-profile-mentor-tpl').html() || '') ),
        events: {
            'click #change-image-mentor-profile': 'onChangeImage',
            'click #request-mentoring': 'onRequestMentoring',
            'click #recommendation-mentor': 'onRecommendationMentor'
        },
        parameters: {
           // 
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalImg', 'closeModalImg');

            this.setElement( this.el );

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attribute
            this.$modalImageCrop = $('#modal-image-mentor-profile');
            this.economicsList = new app.PersonEconomicSectorList();
            this.specialitiesList = new app.UserSpecialitiesList();

            this.userProfileModel = new app.UserModel();
            this.recommendationModel = new app.RecommendationModel();

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            this.$modalBase = $('#modal-base-tp');
            this.$modalBaseMaterial = $('#modal-base-material');


            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listener
            this.listenTo( this.model, 'change:id_usuario', this.render );
            this.listenTo( this.model, 'change:forma_ayuda_mentoria', this.renderInfoAsisstance );
            this.listenTo( this.model, 'change:experiencia_usuario', this.renderInfoExperience );
            this.listenTo( this.model, 'change:codigo_especialidad', this.renderInfoExpertise );
            this.listenTo( this.model, 'change:imagen_usuario', this.renderMainImage );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

            // Change modal title
            this.$modalBase.find('.inner-title-modal').html('Solicitud Mentoria').attr('area-title');
            this.$modalBaseMaterial.find('.inner-title-modal').html('Recomendar Mentor').attr('area-title');
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            // Initialize attributes

            // overwrite model id attribute
            if( this.model.changed.id_usuario !== undefined ) {

                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_usuario';
                this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});

                // reference to views
                this.referenceViews();
                this.renderMainImage();
                this.renderInfoAsisstance();
                this.renderInfoExperience();
                this.renderInfoExpertise();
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

            if(window.Misc.checkSession(false)) {
                // call image uploader crop
                this.setImgUploaderCrop();
            }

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
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') )
                window.initComponent.spinnerTrigger();

            if( typeof(window.initComponent.configSticky) == 'function' && _.has($.fn, 'sticky') )
                window.initComponent.configSticky();

            // reload plugins
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( _.has($.fn, 'select2') && typeof window.initComponent.select2Trigger == 'function' )
                window.initComponent.select2Trigger();
            
            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * reference to views
        */
        referenceViews: function () {

            // Instance edit project view
            this.editMentor = new app.EditMentor({
                el: this.$el,
                model: this.model,
                parameters: {
                    'economics': this.economicsList,
                    'specialities': this.specialitiesList,
                    'user': this.model.get('codigo_usuario'),
                    'person': this.model.get('codigo_persona'),
                    'owner': this.model.get('owner')
                }
            });

            // EconomicSector
            this.economicsList.fetch({
                data: {codigo_persona: this.model.get('codigo_persona')},
                reset: true
            });

            // Specialities
            this.specialitiesList.fetch({
                data: {codigo_usuario: this.model.get('codigo_usuario')},
                reset: true
            });

            if( this.editMentor )
                this.editMentor.render(); 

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
                formCrop: $('#form-mentor-profile-crop'),
                imgCrop: $('#image-mentor-profile-tocrop'),
                previewImg: $('#mentor-profile-preview-tocrop'),
                uploaderImg: $('#uploader-image-mentor-profile'),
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
                extraDropzones: [/*this.$('#project-main-image'),*/ $('#image-crop-mentor-profile')],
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
        * render main image
        */
        renderMainImage: function (model, value, opts) {

            this.$('#mentor-profile-main-image').html( this.templateMainImg( this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info asisstance
        */
        renderInfoAsisstance: function (model, value, opts) {

            this.$('#mentor-asisstance-container').removeClass('editing').html( this.templateAsisstance(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info experience
        */
        renderInfoExperience: function (model, value, opts) {

            this.$('#mentor-experience-container').removeClass('editing').html( this.templateExperience(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info Expertise
        */
        renderInfoExpertise: function (model, value, opts) {

            this.$('#mentor-expertise-container').html( this.templateExpertise(this.model.toJSON()) );
            this.ready();
        },

        /**
        * Event request mentoring
        */
        onRequestMentoring: function (e) {

            if( e !== undefined)
                e.preventDefault();

             // Reference to view requestMentoring
            if ( this.requestMentoring instanceof Backbone.View ){
                this.requestMentoring.stopListening();
                this.requestMentoring.undelegateEvents();
                this.requestMentoring.remove();
            }

            this.requestMentoring = new app.RequestMentoringView({
                model: this.model,
                parameters: {
                   // 
                }
            });
            this.$modalBase.find('.content-modal').html( this.requestMentoring.render().el );
            this.requestMentoring.renderTagsPost();
            this.requestMentoring.ready();
            this.$modalBase.foundation('reveal', 'open');

        },
 
        /**
        * Event request mentoring
        */
        onRecommendationMentor: function (e) {

            if( e !== undefined)
                e.preventDefault();

            // Reference to view recommendation mentor
            if ( this.recommendationMentorView instanceof Backbone.View ){
                this.recommendationMentorView.stopListening();
                this.recommendationMentorView.undelegateEvents();
                this.recommendationMentorView.remove();
            }

            this.recommendationMentorView = new app.RecommendationMentorView({
                model: this.recommendationModel,
                parameters: {
                    type: 'mentor',
                    institution: this.model.get('institucion')
                }
            });

            this.$modalBaseMaterial.find('.content-modal').html( this.recommendationMentorView.render().el );
            
            this.$modalBaseMaterial.foundation('reveal', 'open');

        }
   });

})(jQuery, this, this.document);
