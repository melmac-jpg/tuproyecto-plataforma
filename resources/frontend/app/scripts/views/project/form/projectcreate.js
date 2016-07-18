/**
* Class ProjectCreateView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.ProjectCreateView = Backbone.View.extend({

        el: '#content-modal-create-entity',
        templateFormCompany: _.template( ($('#form-create-company-tpl').html() || '') ),
        templateFormEntrepreneurship: _.template( ($('#form-create-entrepreneurship-tpl').html() || '') ),
        templateFormGroup: _.template( ($('#form-create-group-tpl').html() || '') ),
        events: {
            'change .choice-filter-class': 'onChangeClass',
            'submit #form-create-entity': 'onStore'
        },

        /**
        * Constructor Method
        */
        initialize: function () {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            //Init Attributes
            this.stageUserModel = new app.CallStageUserModel();
            this.$formCreate = this.$('#form-create-entity'); 
            this.$modalCreateProject = $('#modal-base-create-entity');        

            this.configAlert = {
                'wrapper': this.$formCreate,
                'closeTime': 8000,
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

            //Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.stageUserModel, 'sync', this.responseServerProject );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

        },

        /*
        * Render View Element
        */
        render: function(){
            //Init Attributes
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
            
            return this;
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


        },

        /**
        * Event for create project
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            this.model.resetAttrs({silent:true});

            this.model.save( data, {patch: true, wait:true} );
            // this.$formCreate.find(':submit').addClass('disabled'); 
        },

        onChangeClass: function (e) {
            e.preventDefault();

            var _this = this; 

            var sendData = {
                'classInstitution': parseInt($(e.currentTarget).val())
            };

            this.validateClass(sendData, function (respState, respAlert, resp) {

                window.Misc.removeSpinner({
                    'wrap': _this.$formCreate,
                    'direct': true
                });
                if( respState ){
                    switch( parseInt(resp.typeclass) ) {
                        case window._tp.getClassEntrepreneurship['company']:
                                _this.$('#class-complementary-container').html( _this.templateFormCompany({'opciones': resp.opciones, 'typeclass': parseInt(resp.typeclass) }) );
                            break;
                        case window._tp.getClassEntrepreneurship['entrepreneurship']:
                                _this.$('#class-complementary-container').html( _this.templateFormEntrepreneurship({'typeclass': parseInt(resp.typeclass)}) );
                            break;
                        case window._tp.getClassEntrepreneurship['group']:
                                _this.$('#class-complementary-container').html( _this.templateFormGroup({'opciones': resp.opciones, 'typeclass': parseInt(resp.typeclass) }) );
                            break;        

                        default:
                            $('#form-purchase-payment').find(':submit').removeClass('disabled');
                        break;     
                    }
                }

                _this.ready();
            });
        },

        /**
        * validate classInstitution of the team entity
        * @param String classInstitution
        * @return Array | [Boolean, Object]
        */
        validateClass: function (sendData, callback) {

            var _this = this,
                respReturn = true,
                configAlert = this.configAlert,
                _data = {
                    'classInstitution': ''
                };

            if( _.isObject(sendData) )
                _.extend(_data, sendData);

            window.Misc.setSpinner( _this.$formCreate);
            $.get(document.url + Route.route('proyecto.clase.espacio'), _data, function (resp) {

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

        /**
        * Load spinner on the request
        */
        loadSpinner: function (model, xhr, opts) {
            
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response call stage Project of the server
        */
        responseServerProject: function ( model, resp, opts ) {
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
             
            // close modal
            this.$modalCreateProject.foundation('reveal', 'close');

            // config alert program apply
            var configAlert = {
                'wrap': '#main-wrap',
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500,                
                'text': text,
                'type': type
            };

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function (conf, re, _this) {
                    return function () {
                        if( re.success ){
                           window.location.reload();

                        }else{
                            window.Misc.showAlertBox( conf );
                        }
                    }
                })(configAlert, resp, this)
            });
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {
            // response success or error
            var type = resp.success ? 'success' : 'alert',
                text = resp.success ? 
                    (resp.message !== undefined ? resp.message : 'El proyecto se creo.')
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
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function (conf, re, _this, $formReset) {
                    return function () {
                        $formReset.find(':submit').removeClass('disabled');

                        if( re.success !== undefined ){
                            if( re.success ){
                                $formReset[0].reset();
                                $formReset.find('.chosen-select')
                                          .trigger("chosen:updated");       
                                if($formReset.data('type')){
                                    var data = { 'codigo_convocatoria': $formReset.data('call'), 'entity': re.codigo_usuario }

                                    _this.stageUserModel.save( data, {patch: true, wait:true} );

                                }else{
                                    window.location = window.Misc.urlFull( Route.route('proyecto.proyecto.tab', {proyecto: _this.model.get('url_nickname'), tab: 'basico'}) );
                                }          
                                
                            }else{
                                window.Misc.showAlertBox( conf );
                            }
                        }
                    };
                })(this.configAlert, resp, this, this.$formCreate)
            });
        }
    });
    
})(jQuery, this, this.document);