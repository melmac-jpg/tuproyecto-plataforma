/**
* Class UserMessageItemView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserMessageItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#user-message-item-tpl').html() || '') ),
        events: {
           'click .data-message': 'onMessages'
        },
        parameters: {
            usermodel: {}
        },

        /**
        * Constructor Method
        */ 
        initialize : function(opts){

        	// Extend options parameters
            if( _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            //Init Attributes
            this.$wrapperPosts = $('#user-discussion-message-wrap');
            this.userMessageView = new app.UserMessageView({ model:this.model });
            this.$modalBase = $('#modal-base-tp');
            this.modeluser = this.parameters['usermodel'];

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };
            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function () {

            var attributes = this.model.toJSON();

            attributes.nickname_usuario = this.modeluser.get('nickname_usuario');

            this.$el.html( this.template(attributes) )

            this.$containerMore = this.$('.container-more');
            
            // link show more
            window.Misc.showMore({'container': this.$containerMore, 'maxlen': 300});

            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){

            var _this = this;
            this.$el.fadeOut('normal', function (){
                _this.$el.remove();
            });
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {

            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function (target, resp, opts) {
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
                'wrap': this.$wrapperPosts,
                'direct': false,
                'callback': (function (conf, re, $wrap) {
                    return function () {
                        $wrap.find('#spinner-load-posts').remove();
                        
                        if( !re.success )
                            window.Misc.showAlertBox( conf );

                        if( re.success ){
                        $wrap.find('#spinner-load-posts').remove();
                        }
                    }
                })(this.configAlert, resp, this.$wrapperPosts)
            });
        },

        /**
        * view messages user
        */
        onMessages: function (e) {
            e.preventDefault();

            app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.modeluser.get('nickname_usuario'), tab: 'mensajes', 'user': this.model.get('emisor') ? this.model.get('nickname_usuario_receptor') : this.model.get('nickname_usuario_emisor') }), {trigger: false} );

            this.$wrapperPosts.html( this.userMessageView.render().el );

            if( typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();
        }
    });

})(jQuery, this, this.document);
