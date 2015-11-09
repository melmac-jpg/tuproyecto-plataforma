/**
* Class ForumResultsList of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumResultsView = Backbone.View.extend({

        el: '#forum-posts',
        template: _.template( ($('#forum-search-results').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            _.bindAll(this, 'filterForum');
            
            //Init Attributes
            this.$searchForm = $('#search-form-forum');

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'filter', this.render );

            this.$searchForm.on('submit', this.filterForum);
        },

        /*
        * Render View Element
        */
        render: function( filter ){

            this.$el.html( this.template(this.attributes) );
            this.$resultsData = this.$('#forum-results-data');
            this.$contentResult = this.$resultsData.find('tbody');
            this.$noResults = this.$('.no-results-filter');

            //get results of theme
            this.collection.fetch( {reset:true, data: filter} );
        },

        /**
        * Render view result by model
        * @param Object categoryModel Model instance
        */
        addOne: function (resultModel) {
            
            var view = new app.ForumThemeView( { model: resultModel } );
            this.$contentResult.append( view.render().el );
        },

        /**
        * Render all view results of the collection
        */
        addAll: function () {
            this.$contentResult.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * load spinner on the request
        */
        loadSpinner: function () {

            window.Misc.setSpinner( this.$contentResult );
        },

        /**
        * response of the server    
        */
        responseServer: function ( collection, resp, opts ) {

            if( !collection.length )
                this.$noResults.fadeIn('fast');
            
            window.Misc.removeSpinner({
                'wrap': this.$contentResult,
                'direct': true
            });
        },

        /**
        * Filter Forum
        */
        filterForum: function (e) {
            e.preventDefault();

            var dataFilter = window.Misc.formToJson( e.target );

            this.collection.trigger('filter', dataFilter);
        }
   });

})(jQuery, this, this.document);
