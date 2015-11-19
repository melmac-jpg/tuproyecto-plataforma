/**
* Class VerifyAccountView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.VerifyAccountView = Backbone.View.extend({

        el: '#confirm-profile-content',
        events: {
            'submit #form-basic-register': 'onUpdateDatas'
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes
            this.$form = this.$('#form-basic-register');
            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){

            return this;
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * update data by user
        */
        onUpdateDatas: function (e) {

            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            _.extend( data, {'checkaccount': true, 'view': 'rol','fecha_nacimiento_usuario': [data.year, data.month, data.day].join('-')} );

            this.model.save( data, {patch: true} );
        },

        /**
        * response of the server
        */

        responseServer: function (target, resp, opts) {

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
                'wrap': '#profile-form',
                'direct': false,
                'callback': (function (conf, re, _this) {
                    return function () {
                        if( re.success ){
                            window.location = window.Misc.urlFull( Route.route('muro.index') );
                        }else{
                            window.Misc.showAlertBox( conf );
                        }
                    }
                })(this.configAlert, resp, this)
            });
        }
    });
})(jQuery, this, this.document);
