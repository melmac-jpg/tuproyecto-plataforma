/**
* Class CompanyCreateView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.CompanyCreateView = Backbone.View.extend({

        el: '#content-company-creating',
        events: {
            'submit #form-create-company': 'onStore'
        },

        /**
        * Constructor Method
        */
        initialize: function () {

            //Init Attributes
            this.stageProjectModel = new app.CallStageProjectModel();
            this.$formCreate = this.$('#form-create-company');
            this.$modalCreateCompany = $('#modal-create-company');

            this.configAlert = {
                'wrapper': this.$formCreate,
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };

            //Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.stageProjectModel, 'sync', this.responseServerCompany );
        },

        /*
        * Render View Element
        */
        render: function(){
            // Init Attributes
            this.companyEditView = app.AppRouter.companyEditView;
            
            return this;
        },

        /**
        * Event for create project
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

            this.model.resetAttrs({silent:true});

            this.model.save( data, {patch: true, wait:true} );
            this.$formCreate.find(':submit').addClass('disabled');
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function (model, xhr, opts) {
            
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response call stage Company of the server
        */
        responseServerCompany: function ( model, resp, opts ) {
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
            this.$modalCreateCompany.foundation('reveal', 'close');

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
                    (resp.message !== undefined ? resp.message : 'La empresa se creo.')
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
                                    var data = { 'codigo_convocatoria': $formReset.data('call'), 'codigo_proyecto': re.codigo_proyecto }

                                    // overwrite model value id attribute and save
                                    _this.stageProjectModel.set({'codigo_proyecto': re.codigo_proyecto},{'silent':true});
                                    _this.stageProjectModel.save( data, {patch: true, wait:true} );

                                    // window.location.reload();
                                }else{
                                    _this.companyEditView.model.set(_this.model.toJSON(), {silent:true});
                                    _this.companyEditView.render();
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