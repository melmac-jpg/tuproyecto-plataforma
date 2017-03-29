/**
* Class ForumListCategoryView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumListCategoryView = Backbone.View.extend({

        el: '#forum-posts',
        template: _.template( ($('#list-categories').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            this.$categoriesData = this.$('#forum-categories-data');
            this.settings = {
            };
            if( _.isObject(this.attributes) )
                _.extend( this.settings, this.attributes );

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'pull', this.pullOne);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'change:nombre_categoria_foro', this.refreshTitle);
            // this.listenTo( this.collection, 'all', this.render );

        },

        /*
        * Render View Element
        */
        render: function(){

            this.$el.html( this.template(this.settings) );
            this.$categoriesData = this.$('#forum-categories-data');

            return this;
        },

        /**
        * Render view category per model
        * @param Object categoryModel Model instance
        */
        addOne: function (categoryModel) {

            var view = new app.ForumCategoryView( { model: categoryModel } );
            this.$categoriesData.append( view.render().el );
            window.Misc.setSpinner( view.$el );
        },

        /**
        * Render all view category of the collection
        */
        addAll: function () {
            this.$categoriesData.find('tbody').remove();
            this.collection.forEach( this.addOne, this );
        },

        /**
        * get to consult for a category
        * @param String category
        */
        pullOne: function (category) {
            var modelCategory = new app.ForumCategoryModel( {'url_categoria_foro': category} );
            modelCategory.url = window.Misc.urlFull( Route.route('foro.categoria', {category: category}) );
            modelCategory.fetch();

            this.collection.reset( modelCategory );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$categoriesData );
        },

        /**
        * response of the server
        */
        responseServer: function ( collection, resp, opts ) {
            window.Misc.removeSpinner( {'wrap': this.$categoriesData} );
        },

        /**
        * Refresh forum title
        */
        refreshTitle: function (model) {
            app.AppRouter.sectionTitleView.trigger('title:subtitle', model.get('nombre_categoria_foro'));
        }
   });

})(jQuery, this, this.document);
