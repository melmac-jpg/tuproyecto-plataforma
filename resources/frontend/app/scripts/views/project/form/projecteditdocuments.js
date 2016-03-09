/**
* Class ProjectEditDocuments extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectEditDocuments = Backbone.View.extend({

        tagName: 'div',
        className: 'edit-form',
        template: _.template( ($('#edit-project-documents-form-tpl').html() || '') ),
        events: {
            'submit #form-edit-project-documents': 'onEditForm'
        },
        parameters: {
            codigo_proyecto: ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onReadyFile', 'onCompleteLoadFile'
                , 'onCompleteFetchFiles');

             // Extend options parameters
            if( _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 15000,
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

            // Init Attributes
            this.$fieldEditing = this.$('.field-editing');
            this.$wrapperData = this.$('.list-document-project');
            this.$fldEmail = this.$('#email:not([data-reveal] input)');

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );

            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

        },

        /*
        * Render View Element
        */
        render: function() {

            // var attributes = this.model.toJSON();
            var attributes = {},
                _this = this;
            this.$fieldEditing.html( this.template(attributes) ); 

            // Initialize references
            this.$formEdit = this.$('#form-edit-project-documents');
            this.$uploaderFile = this.$('#fnuploader-attach-file');

            return this;
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            // body...
        },

        /**
        * Fires after of run render function
        */
        afterRender: function () {

            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            //trigger functions
            this.renderUploaderFile();
        },

        /**
        * update project fields
        */
        onEditForm: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( this.$formEdit );
            data.codigo_proyecto = this.parameters['codigo_proyecto'];

            this.collection.create(data, {patch:true, wait:true});
            this.$formEdit.find(':submit').addClass('disabled');

            return;

            this.clearForm( this.$formEdit );
        },

        /**
        * Render view theme by model
        * @param Object AttachmentModel Model instance
        */
        addOne: function (AttachmentModel) {

            var view = new app.ProjectDocumentsItemView( {
                model: AttachmentModel,
                parameters: { codigo_proyecto: this.parameters['codigo_proyecto'] }
            } );

            this.$wrapperData.append( view.render().el );

        },

        /**
        * Render all view theme of the collection
        */
        addAll: function () {

            this.$wrapperData.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            
            if( target instanceof Backbone.Collection )
                window.Misc.setSpinner( this.$wrapperData );
        },

        /**
        * response of server
        */
        responseServer: function ( target, resp, opts ) {
            
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            if(resp.requestPost) {
                // response success or error
                var type = resp.success ? 'success' : 'alert',
                    text = resp.success ? 
                        (resp.message !== undefined ? resp.message : '...')
                        : resp.errors;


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
                if( resp.success !== undefined ){
                    if( resp.success ){
                        this.clearForm( this.$formEdit );
                    }
                }

                this.$formEdit.find(':submit').removeClass('disabled');
                window.Misc.showAlertBox( this.configAlert );
            }  
        },

        /**
        * clean form
        * @param Object | jQuery $formReset
        */
        clearForm: function ($formReset) {
            
            $formReset[0].reset();
            $formReset.find('[class*=chosen-select]')
                      .trigger("chosen:updated");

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
                        'codigo_proyecto': _this.parameters['codigo_proyecto']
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
                        'codigo_proyecto': _this.parameters['codigo_proyecto']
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
                        'codigo_proyecto': _this.parameters['codigo_proyecto']
                    },
                    forceConfirm: true
                },
                form: {
                    element: 'form-edit-project-documents',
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
