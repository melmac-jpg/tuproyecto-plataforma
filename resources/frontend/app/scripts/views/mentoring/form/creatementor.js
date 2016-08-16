/**
* Class MentoringCreateMentorView extends of Backbone View
* @author TuProyecto || Desarrollador: @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MentoringCreateMentorView = Backbone.View.extend({

        el: '#mentor-profile-section',
        template: _.template( ($('#profile-mentor-tpl').html() || '') ),
        // templateEntity: _.template( ($('#step-profile-entity-tpl').html() || '') ),
        // templateMainImg: _.template( ($('#main-image-profile-tpl').html() || '') ),
        // templateDetailClass: _.template( ($('#detail-class-tpl').html() || '') ),
        // templateClassComplementary: _.template( ($('#info-class-complementary-tpl').html() || '') ),
        events: {
        	'submit #form-step-profile': 'onStore',
            'click #change-image-step-profile': 'onChangeImage',
            'change .choice-filter-class': 'onChangeClass'
        },
        parameters: {
           //
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            this.interestsList = new app.UserInterestsList();
            this.specialitiesList = new app.UserSpecialitiesList();

            // , 'openModalImg', 'closeModalImg'

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            //Init Attribute
            // this.$modalImageCrop = $('#modal-image-step-profile');

            this.configAlert = {
                'wrapper': this.$el,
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

            // Events Listener
            this.listenTo( this.model, 'change:codigo_usuario' , this.render );
            // this.listenTo( this.model, 'change:imagen_usuario', this.renderMainImage );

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

            // overwrite model id attribute
            if( this.model.changed.codigo_usuario !== undefined ) {
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_usuario';
                this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});

                // reference to views
                this.referenceViews();
                // this.renderMainImage();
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
            // this.setImgUploaderCrop();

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

            if( _.has($.fn, 'select2') && typeof window.initComponent.select2Trigger == 'function' )
                window.initComponent.select2Trigger();
            
            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();

        },

        /**
        * reference to views
        */
        referenceViews: function () {

            this.interestscontainer = this.$('#mentor-interests-container');
            this.specialitiescontainer = this.$('#mentor-specialities-container');

            // this.projectEditInterests = new app.ProfileEditInterests( {
            //     el: this.interestscontainer,
            //     model: this.model,
            //     collection: this.interestsList,
            //     parameters: {
            //         'interests': this.interestsList,
            //         'codigo_usuario': this.model.get('codigo_usuario')
            //     }
            // } );
            // this.projectEditInterests.render();

            this.mentorEditSpecialities = new app.MentorEditSpecialities( {
                el: this.specialitiescontainer,
                model: this.model,
                collection: this.specialitiesList,
                parameters: {
                    'interests': this.specialitiesList,
                    'codigo_usuario': this.model.get('codigo_usuario')
                }
            } );
            this.mentorEditSpecialities.render();

            // Interests
            // this.interestsList.fetch({
            //     data: {codigo_usuario: this.model.get('codigo_usuario')},
            //     reset: true
            // });

            // Specialities
            this.specialitiesList.fetch({
                data: {codigo_usuario: this.model.get('codigo_usuario')},
                reset: true
            });

            this.ready();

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

            // response success or error
            var text = resp.success ? '' : resp.errors,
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
                'callback': (function (conf, re, _this) {
                    return function () {
                        if(re.success != undefined) {
                            if( re.success ){
                                window.Misc.redirect(re.redirect);
                            }else{
                                window.Misc.showAlertBox( conf );
                            }
                        }
                    }
                })(this.configAlert, resp, this)
            });
        },

        /**
        * render main image
        */
        renderMainImage: function (model, value, opts) {

            this.$('#step-profile-main-image').html( this.templateMainImg( this.model.toJSON()) );
            this.ready();
        },

        // // ===============================================================
        // //              start of image uploader crop
        // // ===============================================================

        // /**
        // * set image uploader crop
        // */
        // setImgUploaderCrop: function () {

        //     var _this = this;

        //     this.$el.imageUploaderCrop({
        //         formCrop: $('#form-step-profile-crop'),
        //         imgCrop: $('#image-step-profile-tocrop'),
        //         previewImg: $('#step-profile-preview-tocrop'),
        //         uploaderImg: $('#uploader-image-step-profile'),
        //         templateImgUploader: 'qq-img-uploader-template',
        //         configImg: {
        //             maxWidthImg : 240 * 5,
	       //          maxHeightImg : 240 * 5,
	       //          minWidthImg : 240,
	       //          minHeightImg : 240
        //         },
        //         uploadding: {
        //             inputName: 'file',
        //             endpoint: document.url + Route.route('file.temp'),
        //             customHeaders: {
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        //                 'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
        //             },
        //             params: {
        //                 '_token': $('meta[name="csrf-token"]').attr('content')
        //             }
        //         },
        //         cropping: {
        //             endpoint: document.url + Route.route('file.crop'),
        //             params: {}
        //         },
        //         extraDropzones: [/*this.$('#project-main-image'),*/ $('#image-crop-step-profile')],
        //         // Events handlers
        //         callbacks: {
        //             onLoadImg: function ($uploaderImg, id, name) {

        //                 var $areaDrop = $uploaderImg.fineUploader('getDropTarget', id);

        //                 if( $areaDrop !== undefined && $areaDrop.length ){
        //                     if( $areaDrop.hasClass('image-area-drop') ){

        //                         $(document).on('closed.fndtn.reveal', _this.$modalImageCrop, _this.closeModalImg);
        //                         _this.$modalImageCrop.foundation('reveal', 'open');
        //                     }
        //                 }

        //                 window.Misc.setSpinner( _this.$modalImageCrop.find('.content-modal') );
        //             },
        //             onCompleteLoad: function ($uploaderImg, id, name, res) {
        //                 $uploaderImg.find('.qq-uploader').css( {'border': 'none'} );

        //                 window.Misc.removeSpinner({
        //                     'wrap': _this.$modalImageCrop,
        //                     'direct': false
        //                 });
        //             },
        //             onCropping: function (jcrop_img) {
        //                 window.Misc.setSpinner( _this.$modalImageCrop.find('.content-modal') );
        //             },
        //             onCropComplete: function (jcrop_img, resp, jqXHR) {
        //                 // response success or error
        //                 var confCrop = {},
        //                     type = resp.success ? 'success' : 'alert',
        //                     text = resp.success ?
        //                         (resp.message !== undefined ? resp.message : '')
        //                         : resp.errors;

        //                 if( _.isObject( resp.errors ) ){

        //                     var listError = '<ul>';

        //                     $.each(resp.errors, function(field, item) {
        //                          listError += '<li>'+ item[0] +'</li>';
        //                     });
        //                     listError += '</ul>';

        //                     text = listError;
        //                 }

        //                 var conf = {
        //                     wrapper: _this.$modalImageCrop.find('.content-modal'),
        //                     text: text,
        //                     type: type
        //                 };
        //                 confCrop = $.extend({}, _this.configAlert, conf);

        //                 if( resp.success !== undefined ) {
        //                     if( resp.success ){
        //                         _this.model.set('imagen_usuario', resp.file_path);

        //                         _this.$modalImageCrop.foundation('reveal', 'close');
        //                     }else{
        //                         window.Misc.showAlertBox( confCrop );
        //                     }
        //                 }

        //                 window.Misc.removeSpinner({
        //                     'wrap': _this.$modalImageCrop,
        //                     'direct': false
        //                 });
        //             },
        //             onCropError: function (jcrop_img, jqXHR, error) {
        //                 var confCrop = {},
        //                     conf = {
        //                         wrapper: _this.$modalImageCrop.find('.content-modal'),
        //                         text: 'La imagen no puede ser ajustada.',
        //                         type: 'alert',
        //                         close: true
        //                     };

        //                 confCrop = $.extend({}, _this.configAlert, conf);

        //                 window.Misc.removeSpinner({
        //                     'wrap': _this.$modalImageCrop,
        //                     'direct': false
        //                 });
        //                 window.Misc.showAlertBox( confCrop );
        //             }
        //         }
        //     });
        // },

        // /**
        // * change project image main
        // */
        // onChangeImage: function (e) {

        //     if( e !== undefined )
        //         e.preventDefault();

        //     this.$modalImageCrop.on('opened', this.openModalImg);
        //     $(document).on('closed.fndtn.reveal', this.$modalImageCrop, this.closeModalImg);

        //     this.$modalImageCrop.foundation('reveal', 'open');
        // },

        // /**
        // * handler event with avatar modal is opened
        // */
        // openModalImg: function (e) {

        //     var _this = this;

        //     if( this.$el.data('imageUploaderCrop') !== undefined )
        //         this.$el.imageUploaderCrop('changeImage', this.model.get('imagen_usuario'));
        // },

        // /**
        // * handler event on crop modal is closed
        // */
        // closeModalImg: function (e) {

        //     if(e.namespace != 'fndtn.reveal') return;

        //     var $imgCrop = this.$el.imageUploaderCrop('getImgCrop'),
        //         jcrop_img = null;

        //     // check out if already was assigned the jcrop library
        //     if( $imgCrop.data('Jcrop') !== undefined ){
        //         jcrop_img = $imgCrop.data('Jcrop');
        //         jcrop_img.destroy();
        //     }

        //     // detach events
        //     this.$modalImageCrop.off('opened');
        //     $(document).off('closed.fndtn.reveal');
        // },

        onStore: function (e) {
             e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            _.extend( data, {'checkaccount': true, 'view': 'rol','fecha_nacimiento_usuario': [data.year, data.month, data.day].join('-')} );

            this.model.save( data, {patch: true, wait: true} );
        },

        onChangeClass: function (e) {
            e.preventDefault();

            var _this = this;       
            // _this.loadSpinner();

            _this.$('#class-detail-container').html( _this.templateDetailClass({'typeclass': parseInt($(e.currentTarget).val()) }) );

            _this.$('#class-complementary-container').html( _this.templateClassComplementary({'typeclass': parseInt($(e.currentTarget).val()) }) );

        }

   });

})(jQuery, this, this.document);
