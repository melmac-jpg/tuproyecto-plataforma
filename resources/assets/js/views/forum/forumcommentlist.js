/**
* Class ForumCommentListView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumCommentListView = Backbone.View.extend({

        el: '#container-forum-detail',
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            this.confCollection = { reset: true, data: {} };

            /* if was passed forum code */
            if( !_.isUndefined(this.attributes.forum) && !_.isNull(this.attributes.forum) )
                 this.confCollection.data.codigo_foro = this.attributes.forum;

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'store', this.storeOne );
            // this.listenTo( this.collection, 'sync', this.responseServer);
            // this.listenTo( this.collection, 'request', this.loadSpinner);

            this.collection.fetch( this.confCollection );
        },

        /*
        * Render View Element
        */
        render: function(){
        },

        /**
        * Render view comment by model
        * @param Object categoryModel Model instance
        */
        addOne: function (commentModel) {
            
            var view = new app.ForumCommentView( { model: commentModel } );
            this.$el.append( view.render().el );
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {
            
            this.$el.find('> .comment-forum').remove();
            this.collection.forEach( this.addOne, this );
        },

        /**
        * stores a forum comment
        * @param form element
        */
        storeOne: function (form) {

            var data = window.Misc.formToJson( form );
            this.collection.create( data );

            // console.log( this.collection );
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
                'direct': true
            });
        }
   });

})(jQuery, this, this.document);
