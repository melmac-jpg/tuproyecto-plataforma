/**
* Class AttachmentsFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.AttachmentsFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#attachments-formproject-tpl').html() || '') ),
        formCreate: '#form-project-attachments',
        events: {
            'submit #form-project-attachments': 'onStore'
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
        },

        // /**
        // * Constructor Method
        // */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onReadyFile', 'onCompleteLoadFile'
                , 'onCompleteFetchFiles');
            _.extend(this.parameters, opts.parameters);

            //Initialize Attributes
            this.$carouselForm = this.parameters['carousel-form'];
            this.configAlert = {
                'wrapper': this.parameters['modal-form'],
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this; 
            this.render = _.wrap(this.render, function(render) { 

                _this.trigger('beforeRender');

                render(); 

                // _this.trigger('afterRender');

                return _this; 
            }); 

            //Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$formCreate = this.$( this.formCreate );
            this.$uploaderFile = this.$('#fnuploader-attach-file');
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
            this.renderUploaderFile();
        },

        /**
        * render files uploader
        */
        renderUploaderFile: function () {
            var _this = this;
            this.$uploaderFile.fineUploader({
                debug: false,
                template: 'qq-attachments-template',
                session: {
                    endpoint: document.url + Route.route('adjunto.proyecto.index'),
                    params: {
                        'codigo_proyecto': _this.model.get('codigo_proyecto')
                    },
                    refreshOnRequest: false
                },
                request: {
                    inputName: 'file',
                    endpoint: document.url + Route.route('adjunto.proyecto.index'),
                    customHeaders: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
                    },
                    params: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'codigo_proyecto': _this.model.get('codigo_proyecto')
                    }
                },
                deleteFile: {
                    enabled: true,
                    endpoint: document.url + Route.route('adjunto.proyecto.index'),
                    customHeaders: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-XSRF-TOKEN': window.Misc.getCsrf().getCookie('XSRF-TOKEN')
                    },
                    params: {
                        '_token': $('meta[name="csrf-token"]').attr('content'),
                        'codigo_proyecto': _this.model.get('codigo_proyecto')
                    },
                    forceConfirm: true
                },
                form: {
                    element: 'form-project-attachments',
                    interceptSubmit: true
                },
                thumbnails: {
                    placeholders: {
                        waitingPath: 'img/waiting-generic.png',
                        notAvailablePath: 'img/not_available-generic.png'
                    }
                },
                autoUpload: false,
                multiple: true,
                validation: {
                    // allowedExtensions: ['pdf', 'txt', 'doc', 'docx', 'xls', 'xlsx'],
                    itemLimit: 0,
                    sizeLimit: (8 * 1024) * 1024 // 50 kB = 50 * 1024 bytes
                },
                // Events handlers
                callbacks: {
                    onSubmitted: _this.onReadyFile,
                    onComplete: _this.onCompleteLoadFile,
                    onSessionRequestComplete: _this.onCompleteFetchFiles
                },
                dragAndDrop: {
                    extraDropzones: []
                },
                showMessage: function (message) {
                    return alertify.alert(message);
                },
                showConfirm: function (message) {
                    var promise = new qq.Promise();
                    alertify.confirm(message, function(result) {
                        if (result) {
                            return promise.success(result);
                        } else {
                            return promise.failure();
                        }
                    });
                    return promise;
                },
                showPrompt: function (message, defaultValue) {
                    var promise = new qq.Promise();

                    alertify.prompt(message, function(result, inStr) {
                        if (result) {
                            return promise.success(inStr);
                        } else {
                            return promise.failure(inStr);
                        }
                    }, defaultValue);
                    return promise;
                }
            });
        },

        /**
        * when the file is put over loader
        * @param Number id
        * @param String name
        */
        onReadyFile: function (id, name) {

            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();
        },

        /**
        * complete upload of file
        * @param Number id
        * @param Strinf name
        * @param Object resp
        */
        onCompleteLoadFile: function (id, name, resp) {

            var $itemFile = this.$uploaderFile.fineUploader('getItemByFileId', id);
            this.$uploaderFile.fineUploader('setUuid', id, resp.uuid);
            this.itemWasLoaded($itemFile, resp);
        },

        /**
        * on complete fetch files
        * @param Array resp | object array
        * @param Boolean succcess
        */
        onCompleteFetchFiles: function (resp, success) {

            var _this = this,
                count = 0;

            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( success ) {
                _.each(resp, function(file) {

                    var $itemFile = this.$uploaderFile.fineUploader('getItemByFileId', count);
                    this.itemWasLoaded($itemFile, file);

                    count++;
                }, this);
            }
        },

        /**
        *
        */
        itemWasLoaded: function ($itemFile, fileObj) {

            $itemFile.find('.preview-link').attr('href', fileObj.direccion_adjunto);
            $itemFile.find('select').addClass('qq-hide')
                                    .filter('[class*=chosen-select]')
                                    .next('.chosen-container').addClass('qq-hide');

            if( fileObj['codigo_documento'] !== undefined ){
                $itemFile.find('#codigo_documento option[value='+ fileObj['codigo_documento'] +']')
                         .attr('selected', true);

                $('.label-codigo-documento').text( fileObj['label_documento'] ).removeClass('qq-hide');
            }

            if ( fileObj['codigo_privacidad_contenido'] !== undefined ){
                $itemFile.find('#codigo_privacidad_contenido option[value='+ fileObj['codigo_privacidad_contenido'] +']')
                         .attr('selected', true);

                $('.label-codigo_privacidad').text( fileObj['label_privacidad_contenido'] ).removeClass('qq-hide');
            }
        },

        /**
        * Event for create project
        */
        onStore: function (e) {
            // e.preventDefault();
        }
    });
    
})(jQuery, this, this.document);