/**
* Class ArticleCommentListView extend of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ArticleCommentListView = Backbone.View.extend({

        el: '#container-article-comments',
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            this.$formCreate = null;
            this.confCollection = { reset: true, data: {} };
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            /* if was passed article code */
            if( !_.isUndefined(this.attributes.article) && !_.isNull(this.attributes.article) )
                 this.confCollection.data.codigo_contenido = this.attributes.article;

            // // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'store', this.storeOne );
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.collection.fetch( this.confCollection );
        },

        /*
        * Render View Element
        */
        render: function(){
        },

        /**
        * Render view comment by model
        * @param Object articleModel Model instance
        */
        addOne: function (commentModel) {
            var view = new app.ArticleCommentView( { model: commentModel } );
            this.$el.prepend( view.render().el );
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {
            this.$el.find('> .comment-post').remove();
            this.collection.forEach( this.addOne, this );
        },

        /**
        * stores a forum comment
        * @param form element
        */
        storeOne: function (form) {
            var data = window.Misc.formToJson( form );
            this.collection.create( data, {wait: true} );

            this.$formCreate = $(form);
            this.$formCreate.find(':submit').addClass('disabled');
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
        responseServer: function ( collection, resp, opts ) {  
            
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            if(resp.requestPost) {
            
                // response success or error
                var text = !resp.success ? resp.errors: '',
                    type = resp.success ? 'success' : 'alert';


                if( _.isObject(resp.errors) ) {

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

                // complete proccess
                if( !resp.success )
                    window.Misc.showAlertBox( conf );

                if( this.$formCreate !== null )
                    this.$formCreate.find(':submit').removeClass('disabled');
            }
        }
   });

})(jQuery, this, this.document);
