/**
* Class MentoringCommentListView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MentoringCommentListView = Backbone.View.extend({

        el: '.comments-mentoring-question',
        events: {

        },
        parameters: {
            'codigo_proyecto': null,
            'codigo_usuario': null,
            'owner': false
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){

            _.extend(this.parameters, opts.parameters);

            //Init Attributes
            this.confCollection = { reset: true, data: {} };

            /* if was passed mentoring code */
            if( !_.isUndefined(this.parameters.mentoring) && !_.isNull(this.parameters.mentoring) )
                 this.confCollection.data.codigo_asesoria = this.parameters.mentoring;
                 this.confCollection.data.codigo_proyecto = this.parameters['codigo_proyecto'];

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

            var view = new app.MentoringCommentView({
                model: commentModel,
                parameters: {
                    'codigo_proyecto': this.parameters['codigo_proyecto'],
                    'codigo_usuario': this.parameters['codigo_usuario'],
                    'owner': this.parameters['owner']
                }
            });
            this.$el.prepend( view.render().el );
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {

            this.$el.find('> .comment-post-box').remove();
            this.collection.forEach( this.addOne, this );
        },

        /**
        * stores a forum comment
        * @param form element
        */
        storeOne: function (form) {

            var data = window.Misc.formToJson( form );
            this.collection.create( data );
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
