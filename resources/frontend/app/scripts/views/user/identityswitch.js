/**
* Class IdentitySwitchView extends of Backbone View
* @author TuProyecto || Desarrollador : @xidnykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.IdentitySwitchView = Backbone.View.extend({
        el: '#user-opt-menu',
        events: {
            'click .switch-user': 'onSwitchUser' 
        },
        
        /**
        * Constructor Method
        */
        initialize : function() {

            _.bindAll(this, 'onSuccessSwitchUser');

            //Init Attributes
            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };
        },

        /**
        * event Switch session user
        */
        onSwitchUser: function (e) {

            e.preventDefault();

            var data = {},
                _this = this;

            var data = { 
                'srcparams': $(e.currentTarget).data('srcparams'),
                '_token': $('meta[name="csrf-token"]').attr('content') 
            };

            // $.post(window.Misc.urlFull( Route.route('auth.identityswitch')),data, this.onSuccessSwitchUser);
            $.post(document.url + Route.route('auth.identityswitch'), data, this.onSuccessSwitchUser);


        },

        /**
        * success event for Switch User
        * @param Object res
        */
        onSuccessSwitchUser: function (resp) {

            window.Misc.removeSpinner({
               'wrap': this.$el,
               'direct': true
            });     
                   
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
                    window.location.reload();
                }else {
                    window.Misc.showAlertBox( this.configAlert );
                }
            }
        }
    });

})(jQuery, this, this.document);