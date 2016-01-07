/**
* Class UserDiscussionItemView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserDiscussionItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#user-message-item-tpl').html() || '') ),
        events: {
           'click .data-message': 'onGetMessages'
        },
        parameters: {
            usermodel: {},
            'userDiscussion': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){

        	// Extend options parameters
            if( opts !== undefined && _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            //Init Attributes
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

            
            this.userEmisor = this.model.get('emisor') ? this.model.get('nickname_usuario_receptor') : this.model.get('nickname_usuario_emisor');

            console.log( 'discussion', this.userEmisor, this.parameters.userDiscussion );
            if( this.userEmisor == this.parameters.userDiscussion ) {
                this.renderMessages();
            }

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
        },

        /**
        * view messages user
        */
        onGetMessages: function (e) {
            e.preventDefault();

            app.AppRouter.navigate( Route.route('usuario.nickname.tab', {nickname: this.modeluser.get('nickname_usuario'), tab: 'mensajes', 'user': this.model.get('emisor') ? this.model.get('nickname_usuario_receptor') : this.model.get('nickname_usuario_emisor') }), {trigger: false} );

            this.renderMessages();
        },

        /**
        * render messages views
        */
        renderMessages: function () {
            // verify if already exist the view
            // if ( this.userMessageView instanceof Backbone.View ){
            //     this.userMessageView.stopListening();
            //     this.userMessageView.undelegateEvents();
            // }

            this.userMessageView.render();
            this.userMessageView.ready();
        }
    });

})(jQuery, this, this.document);
