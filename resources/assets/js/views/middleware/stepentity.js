/**
* Class StepEntityView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.StepEntityView = Backbone.View.extend({

        el: '#general-user-info',
        // template: _.template( ($('#step-profile-tpl').html() || '') ),
        events: {
            // 'submit #form-step-profile': 'onStore',
            // 'click #change-image-step-profile': 'onChangeImage',
            // 'change .change-nickname-profile': 'onChangeNickname'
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

            //Init Attribute
            this.$modalImageCrop = $('#modal-chage-avatar');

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

            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function() {
            console.log( 'render' );
            // var attributes = this.model.toJSON();
            // this.$el.html( this.template(attributes) );

            // // Initialize attributes
            // this.$usernameMessage = this.$('.nickname-field-message');
            // this.$usernamePath = this.$('.nickname-field-path');

            // // Overwrite model id attribute
            // if( this.model.changed.codigo_usuario !== undefined ) {
            //     // Overwrite id attribute of the model
            //     this.model.idAttribute = 'codigo_usuario';
            //     this.model.set({'codigo_usuario': this.model.get('codigo_usuario')},{'silent':true});

            //     // return to url initial of model
            //     this.model.returnToUrlRoot();

            //     // reference to views
            //     this.renderMainImage();
            // }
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
            // if( _.has($.fn, 'foundation') ){
            //     $(document).foundation('abide', 'reflow');
            // }

            // // reload plugins
            // if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
            //     window.initComponent.chosenTrigger();

            // if( _.has($.fn, 'select2') && typeof window.initComponent.select2Trigger == 'function' )
            //     window.initComponent.select2Trigger();

            // if( typeof window.initComponent.initConfigForm == 'function' )
            //     window.initComponent.initConfigForm();
             console.log( 'ready' );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
             // window.Misc.setSpinner( this.$el );
             console.log( 'loadSpinner' );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {
            console.log( 'responseServer' );
            // // response success or error
            // var text = resp.success ? '' : resp.errors,
            //     type = resp.success ? 'success' : 'alert';

            // if( _.isObject( resp.errors ) ){

            //     var listError = '<ul>';

            //     $.each(resp.errors, function(field, item) {
            //          listError += '<li>'+ item[0] +'</li>';
            //     });
            //     listError += '</ul>';

            //     text = listError;
            // }

            // var config = {
            //     'text': text,
            //     'type': type
            // };
            // _.extend( this.configAlert, config );

            // //complete proccess
            // window.Misc.removeSpinner({
            //     'wrap': this.$el,
            //     'direct': false,
            //     'callback': (function (conf, re, _this) {
            //         return function () {
            //             if(re.success != undefined) {
            //                 if( re.success ){
            //                     window.Misc.redirect(re.redirect);
            //                 }else{
            //                     window.Misc.showAlertBox( conf );
            //                 }
            //             }
            //         }
            //     })(this.configAlert, resp, this)
            // });
        }
   });

})(jQuery, this, this.document);
