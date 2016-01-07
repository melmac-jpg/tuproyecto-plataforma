/**
* Class UserMessageView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserMessageView = Backbone.View.extend({

        template: _.template( ($('#discussion-message-user-tpl').html() || '') ),
        events: {
            'submit #form-comment-discussion': 'onStoreComment'
        },
        parameters: {
            // 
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
            this.collectionComments = new window.app.DiscussionCommentsList();
            this.$wrapperPosts = $('#textarea-post-discussion');
            this.$spinnerPosts = $('<div>').attr('id','spinner-load-posts');

            this.$modalBase = $('#modal-base-tp');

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

            var _this = this,
                attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );
            this.$formComment = this.$('#form-comment-discussion');
            this.$commentsList = this.$('.comments-discussion-list');

            //to render view of the comment list
            this.viewComments = new window.app.UserMessageListView({
                el: this.$commentsList,
                collection: this.collectionComments,
                parameters: {
                    'codigo_discucion': this.model.get('codigo_discucion'),
                    dataFilter: {'codigo_discucion': this.model.get('codigo_discucion')}
                }
            });

            this.viewComments.trigger('getdata');
            this.listenTo(this.viewComments, 'readyContent', this.readyComments);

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
        * run when
        */
        ready: function () {
            if( typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();
        },

        /**
        * run when comments have loaded 
        * @param Object contentComments
        */
        readyComments: function (contentComments) {

            this.$commentsList.scrollTop(1000);
            this.$commentsList.perfectScrollbar('update');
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
        * Event for store a comment
        */
        onStoreComment: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

            data.texto_comentario_discucion = window.Misc.stripTags(data.texto_comentario_discucion, 'a');
            data.texto_comentario_discucion = data.texto_comentario_discucion.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
            data.texto_comentario_discucion = window.Misc.urlWrapLink(data.texto_comentario_discucion);
            this.collectionComments.trigger('store', data, e.target);
        }
    });

})(jQuery, this, this.document);
