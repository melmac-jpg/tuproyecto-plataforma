/**
* Class ConfirmProfileEntityView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ConfirmProfileEntityView = Backbone.View.extend({

        el: '#confirm-profile-entity-section',
        templateEntity: _.template( ($('#step-profile-entity-tpl').html() || '') ),
        templateFormCompany: _.template( ($('#complementary-company-tpl').html() || '') ),
        templateFormEntrepreneurship: _.template( ($('#complementary-entrepreneurship-tpl').html() || '') ),
        templateFormGroup: _.template( ($('#complementary-group-tpl').html() || '') ),
        templateMainImg: _.template( ($('#main-image-profile-tpl').html() || '') ),
        templateDetailClass: _.template( ($('#detail-class-tpl').html() || '') ),
        templateClassComplementary: _.template( ($('#info-class-complementary-tpl').html() || '') ),
        templateNewContact: _.template( ($('#info-new-contact-tpl').html() || '') ),
        templateExistContact: _.template( ($('#info-exist-contact-tpl').html() || '') ),
        events: {
        	'submit #form-step-profile-entity': 'onStore',
            'click #change-image-step-profile': 'onChangeImage',
            'change .filter-class': 'onChangeClass',
            'blur #email': 'onValidateEmail'
        },
        parameters: {
           //
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'openModalImg', 'closeModalImg');

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            this.interestsList = new app.UserInterestsList();

            //Init Attribute
            this.$modalImageCrop = $('#modal-image-step-profile');
            this.$fldEmail = this.$('#email:not([data-reveal] input)');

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
            this.listenTo( this.model, 'change:imagen_usuario', this.renderMainImage );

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

            this.$el.html( this.templateEntity(attributes) );

            // Initialize references
            this.$formEdit = this.$('#form-step-profile-entity');

            // Initialize attributes

            // overwrite model id attribute
            if( this.model.changed.codigo_usuario !== undefined ) {
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_usuario';
                this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});

                // reference to views
                this.renderMainImage();
                this.referenceViews();
                this.renderInfoBasic();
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

            if( typeof(window.initComponent.select2Trigger) == 'function' && _.has($.fn, 'select2') )
                window.initComponent.select2Trigger();

            if( typeof(window.initComponent.chosenTrigger) == 'function' && _.has($.fn, 'chosen') )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * reference to views
        */
        referenceViews: function () {

            this.interestscontainer = this.$('#profile-interests-container');

            this.projectEditInterests = new app.ProfileEditInterests( {
                el: this.interestscontainer,
                model: this.model,
                collection: this.interestsList,
                parameters: {
                    'interests': this.interestsList,
                    'codigo_usuario': this.model.get('codigo_usuario')
                }
            } );
            this.projectEditInterests.render();

            // Interests
            this.interestsList.fetch({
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

        // ===============================================================
        //              start of image uploader crop
        // ===============================================================

        /**
        * set image uploader crop
        */
        setImgUploaderCrop: function () {

            var _this = this;

            this.$el.imageUploaderCrop({
                formCrop: $('#form-step-profile-crop'),
                imgCrop: $('#image-step-profile-tocrop'),
                previewImg: $('#step-profile-preview-tocrop'),
                uploaderImg: $('#uploader-image-step-profile'),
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
                extraDropzones: [/*this.$('#project-main-image'),*/ $('#image-crop-step-profile')],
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
                                _this.model.set('imagen_usuario', resp.file_path);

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

        onStore: function (e) {
             e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            if(!_.isUndefined(data.year) && !_.isNull(data.year)){
                data.fecha_nacimiento_usuario = [data.year, data.month, data.day].join('-');
            }
            _.extend( data, {
                'checkaccount': true, 
                'view': 'rol',
                '_token': $('meta[name="csrf-token"]').attr('content') 
            } );

            this.model.save( data, {patch: true, wait: true} );
        },

        onChangeClass: function (e) {
            e.preventDefault();

            var _this = this;

            var projectEmpty = new app.ProjectModel();

            this.validateClass($(e.currentTarget).val(), function (respState, respAlert, resp) {

                window.Misc.removeSpinner({
                    'wrap': _this.$('#class-complementary-container'),
                    'direct': true
                });

                if( respState ){
                    switch( parseInt(resp.codigo_clase_emprendimiento) ) {
                        case window._tp.getClassEntrepreneurship['company']:
                                _this.$('#class-complementary-container').html( _this.templateFormCompany(projectEmpty.toJSON()) );
                            break;
                        case window._tp.getClassEntrepreneurship['entrepreneurship']:
                                _this.$('#class-complementary-container').html( _this.templateFormEntrepreneurship(projectEmpty.toJSON()) );
                            break;
                        case window._tp.getClassEntrepreneurship['group']:
                                _this.$('#class-complementary-container').html( _this.templateFormGroup(projectEmpty.toJSON()) );
                            break;

                        default:
                            _this.$('#class-complementary-container').html('');
                            // $('#form-purchase-payment').find(':submit').removeClass('disabled');
                        break;
                    }

                    _this.ready();
                }
            });
        },

        /**
        * validate classInstitution of the team entity
        * @param String classInstitution
        * @return Array | [Boolean, Object]
        */
        validateClass: function (classEntity, callback) {

            var _this = this,
                respReturn = true,
                configAlert = this.configAlert;
            window.Misc.setSpinner( _this.$('#class-complementary-container') );

            $.get( window.Misc.urlFull(Route.route('proyecto.categoriaclase.show', {categoriaclase: classEntity})), function (resp) {

                if( resp.success !== undefined ){

                    var type = resp.success ? 'success' : 'alert',
                        text = resp.success ?
                               (resp.message !== undefined ? resp.message : '')
                               : resp.errors;

                    if( _.isObject(resp.errors) ){
                        var listError = '<ul>';

                        $.each(resp.errors, function(field, item) {
                             listError += '<li>'+ item[0] +'</li>';
                        });
                        listError += '</ul>';
                        text = listError;
                    }

                    var conf = {
                        'text': text,
                        'type': type
                    };

                    _.extend(configAlert, conf);

                    if (!resp.success) {
                        respReturn = false;
                    }
                }

                if( typeof callback == 'function' ){
                    callback.call(null, respReturn, configAlert, resp);
                }
            });
        },


        renderInfoBasic: function (model, value, opts) {
            this.$('#contact-entity-container').html( this.templateNewContact() );
            this.ready(); 
        },

        /**
        * validate email new user contact
        */
        onValidateEmail: function (e) {

            console.log( 'entro' );

            var _this = this,
                email = (e !== undefined && e.type != 'opened' && $(e.currentTarget).length) ? 
                            $(e.currentTarget).val() : 
                                (!this.$fldEmail.length && e !== undefined ) ? 
                                        this.$('#email').val() : this.$fldEmail.val(),
                sendData = {
                    'email': email
                };

            this.validateEmail(sendData, function (respState, respAlert, resp) {

                window.Misc.removeSpinner({
                    'wrap': _this.$formEdit,
                    'direct': true
                });
                
                if( respState ){

                    var data = { 'name': resp.labelname, 'labellastname': resp.labellastname };

                    _this.$('#contact-entity-container').html( _this.templateExistContact({'data': data}));
                    _this.$formEdit.find('#email').val(email);

                }else{
                    _this.$('#contact-entity-container').html( _this.templateNewContact() );
                    _this.$formEdit.find('#email').val(email);

                }
                _this.ready();

            });
        },

        /**
        * validate E-mail of the team project
        * @param String email
        * @return Array | [Boolean, Object]
        */
        validateEmail: function (sendData, callback) { 

            var _this = this,
                respReturn = true,
                configAlert = this.configAlert,
                _data = {
                    'email': ''
                };

            if( _.isObject(sendData) )
                _.extend(_data, sendData);


            if( window.Misc.isEmail(_data['email']) ) {

                window.Misc.setSpinner( _this.$formEdit);
                $.get(document.url + Route.route('usuario.valid.email'), _data, function (resp) {

                    if( resp.success !== undefined ){

                        var type = resp.success ? 'success' : 'alert',
                            text = resp.success ? 
                                   (resp.message !== undefined ? resp.message : '')
                                   : resp.errors;

                        if( _.isObject(resp.errors) ){

                            var listError = '<ul>';

                            $.each(resp.errors, function(field, item) {
                                 listError += '<li>'+ item[0] +'</li>';
                            });
                            listError += '</ul>';

                            text = listError;
                        }
                        
                        var conf = {
                            'text': text,
                            'type': type
                        };

                        _.extend(configAlert, conf);

                        if (!resp.success) {

                            respReturn = false;

                        }
                    }

                    if( typeof callback == 'function' ){
                        callback.call(null, respReturn, configAlert, resp);
                    }
                });
            }
            _this.$('#contact-entity-container').html( _this.templateNewContact() );
            _this.ready();
        }

   });

})(jQuery, this, this.document);
