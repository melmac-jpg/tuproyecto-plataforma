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
            this.$formCreate = this.$('#form-create-company');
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
                'callback': (function (conf, re, $formReset) {
                    return function () {
                        $formReset.find(':submit').removeClass('disabled');

                        if( re.success !== undefined ){
                            if( re.success ){

                                $formReset[0].reset();
                                $formReset.find('.chosen-select')
                                          .trigger("chosen:updated");
                            }else{
                                window.Misc.showAlertBox( conf );
                            }
                        }
                    };
                })(this.configAlert, resp, this.$formCreate)
            });

            if( resp.success ){
                this.companyEditView.model.set(this.model.toJSON(), {silent:true});
                this.companyEditView.render();
            }
        }
    });
    
})(jQuery, this, this.document);