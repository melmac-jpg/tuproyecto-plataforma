/**
* Class VerifyAccountView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.VerifyAccountView = Backbone.View.extend({

        el: '#modal-basic-register',
        events: {
            'submit #form-basic-register': 'onUpdateDatas',
            'submit #form-forward-confirm': 'onFordwardConfirm'
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            _.bindAll(this, 'onSuccessFordwardConfirm' );
            //Init Attributes
            this.$form = this.$('#form-basic-register');
            this.$contentModal = this.$('.content-modal');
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
            window.Misc.setSpinner( this.$contentModal );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            // response success or error
            var text = !resp.success ? resp.errors: '',
                type = resp.success ? 'success' : 'alert';

            if( _.isObject(resp.errors) ){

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
                'callback': (function (conf, re, $formReset, $modal) {
                    return function () {

                        if( !re.success )
                            window.Misc.showAlertBox( conf );

                        if( re.success ){
                            $modal.foundation('reveal', 'close');
                            window.location.reload();
                        }
                    }
                })(this.configAlert, resp, this.$form, this.$el)
            });
        },

        /**
        * update data by user
        */
        onUpdateDatas: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            _.extend( data, {'checkaccount': true} );

            this.model.save( data, {patch: true} );
        },

        /**
        * post data by user confirm
        */
        onFordwardConfirm: function (e) {
            
            e.preventDefault();
            var data = window.Misc.formToJson( e.target );

            window.Misc.setSpinner( this.$contentModal.find('.content-modal') );

            $.post(document.url + Route.route('usuario.confirmacion.email'), data, this.onSuccessFordwardConfirm);
        },

        /**
        * success event for fordward confirm
        * @param Object res
        */
        onSuccessFordwardConfirm: function (resp) {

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
            var confAlert = {
                'text': text,
                'type': type
            };
            _.extend( this.configAlert, confAlert );

            if( resp.success !== undefined ){
                if( resp.success ){
                    window.Misc.showAlertBox( this.configAlert );
                }else {
                    window.Misc.showAlertBox( this.configAlert );
                }
            }
        }
    });
})(jQuery, this, this.document);
