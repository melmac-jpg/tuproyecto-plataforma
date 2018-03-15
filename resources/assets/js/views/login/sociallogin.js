/**
* Class SocialLoginView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.SocialLoginView = Backbone.View.extend({

        el: '.content-form-login',
        events:{
            'click .login_facebook': 'onLoginFacebook',
            'click .login_linkedin': 'onLoginLinkedin',
            'click .login_twitter': 'onLoginTwitter',
            'submit #form-login-email': 'onLogin'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attributes
            this.configAlert = {
                'wrapper': '.login-alert-display',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Google recaptcha
            this.widgetGRecaptcha = [];
            if( this.$('.widget-login-recaptcha').length ) 
            {
                this.$('.widget-login-recaptcha').each(function(index, el) {
                    this.widgetGRecaptcha.push(
                        grecaptcha.render(el, {
                            'sitekey' : '6Lct-UkUAAAAAKbVBgsaq4qXMmFC_WkkANNdrqxN'
                        })
                    );
                }.bind(this));

            }

            // Listener events
            this.listenTo(this.model, 'request', this.loadSpinner);
            this.listenTo(this.model, 'sync', this.responseServer);
            this.listenTo(this.model, 'invalid', this.validate);
        },

        /*
        * Render View Element
        */
        render: function() {
            //
        },

        /*  
        * Event onLogin
        */
        onLogin: function(e) {   
            // Google recaptcha
            if( this.widgetGRecaptcha.length ) {
                var response = false;
                _.each(this.widgetGRecaptcha, function (captcha) {
                    if(!response || !response.length) {
                        response = grecaptcha.getResponse(captcha);
                    }
                });

                if(!response || !response.length) {
                    e.preventDefault(); 

                    var config = {
                        'wrapper': '.content-form-login',
                        'text': 'Debes validar este elemento para ingresar a nuestro sitio.',
                        'type': 'alert'
                    };
                    window.Misc.showNoticeBox( config );
                }
            }
        },

        /**
        * Validate ckeck terms
        */
        validateTerms: function() {
            var $checkTerms = null;

            $checkTerms = $(this.el).parents('.wrapper-signin').find('#aceptacion_terminos, #aceptacion_terminos_login');
            if( $checkTerms.is(":checkbox") ) {
                if( !$checkTerms.is(':checked') ) {
                    $checkTerms.attr('data-invalid', '').parent().addClass('error');
                    return false;
                }
            }
            return true;
        },

        /**
        * Event login with Facebook
        */
        onLoginFacebook: function (e) {
            e.preventDefault();
            var _this = this;

            if(this.validateTerms()) {
                FB.login(function(response) {
                    if (response.status === 'connected') {
                        FB.api('/me', {fields: 'id,email,first_name,last_name'}, function(response) {
                            if (!response || response.error) {
                                _.extend( _this.configAlert, {'text': response.error, 'type': 'alert'} );
                                window.Misc.showAlertBox(_this.configAlert);
                            } else {
                                _this.buildDataFacebook(response, 'facebook')
                            }
                        });
                    } else if (response.status === 'not_authorized') {
                        _.extend( _this.configAlert, {'text': 'not_authorized API', 'type': 'alert'} );
                        window.Misc.showAlertBox(_this.configAlert);
                        // The person is logged into Facebook, but not your app.
                    }
                },{scope: 'email,public_profile'});
            }
        },

        /**
        * Event login with Linkedin
        */
        onLoginLinkedin: function (e) {
            e.preventDefault();
            var _this = this;

            if(this.validateTerms()) {
                IN.User.authorize(function () {
                    IN.API.Profile('me')
                        .fields("id", "firstName", "lastName", "industry", "picture-url", "headline", "summary", "num-connections", "public-profile-url", "distance", "positions", "email-address", "educations", "date-of-birth")
                        .result(function (me) {
                            member = me.values[0];
                            _this.buildDataLinkedin(member, 'linkedin');
                        })
                        .error(function (error) {
                            _.extend( _this.configAlert, {'text': error.message, 'type': 'alert'} );
                            window.Misc.showAlertBox(_this.configAlert);
                        });
                });
            }
        },

        /**
        * Event login with Twitter
        */
        onLoginTwitter: function (e) {
            e.preventDefault();

            if(this.validateTerms()) {
                window.location = $(e.currentTarget).attr('href');
            }
        },

        /**
        * Event build data facebook
        */
        buildDataFacebook: function (data, credencial) {

            var obj = {};
            obj.tipo_credencial = credencial;
            obj.credencial = data.id;
            obj.correo_electronico = data.email;
            obj.nombre_usuario = data.first_name;
            obj.primer_apellido_persona =  data.last_name || '';
            obj.imagen_usuario = 'http://graph.facebook.com/'+data.id+'/picture?type=large';
            obj.biografia_usuario =  '';
            obj.typeuser = $(this.el).parents('.wrapper-signin').find('#typeuser').val();
            this.sendUser(obj);
        },

        /**
        * Event build data Linkedin
        */
        buildDataLinkedin: function (data, credencial) {
            var obj = {};
            // Linkedin || Facebook
            obj.tipo_credencial = credencial;
            obj.credencial = data.id;
            obj.correo_electronico = data.emailAddress;
            obj.nombre_usuario =  data.firstName;
            obj.primer_apellido_persona =  data.lastName || '';
            obj.imagen_usuario = data.pictureUrl || '';
            obj.biografia_usuario =  data.summary || '';
            obj.typeuser = $(this.el).parents('.wrapper-signin').find('#typeuser').val();
            this.sendUser(obj);
        },

        /**
        * Send login social data to the server
        * @param Object data
        */
        sendUser: function(data) {
            this.model.save(data);
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$el );
        },

        validate: function (model, error, opts) {
            _.extend( this.configAlert, {'text': error.message, 'type': 'alert'} );
            window.Misc.showAlertBox(this.configAlert);
        },

        /**
        * response of the server
        */
        responseServer: function(model, resp, opts) {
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
                'callback': (function (conf, re) {
                    return function () {

                        if( !re.success ) {
                            window.Misc.showAlertBox( conf );
                        }else{
                            window.location.href = re.redirect;
                        }

                    }
                })(this.configAlert, resp)
            });
        }
    });


})(jQuery, this, this.document);
