/**
* Class BaseProjectView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BaseProjectView = Backbone.View.extend({

        el: '#project-content',
        template: _.template( ($('#project-list-tpl').html() || '') ),
        events: {
        },
        parameters: {
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize: function ( opts ) {

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            // Init Attributes
            this.projectTrendingList = new app.ProjectList();
            this.projectLastList = new app.ProjectList();
            this.projectList = new app.ProjectList();

        },

        /*
        * Render View Element
        */
        render: function () {

            // Initialize Attributes
            var attributes = {};
            this.$el.html( this.template(attributes) );

            $( window ).off("scroll");
            
            this.renderViewToProject();
        },

        /*
        * Render View Project 
        */
        renderViewToProject: function () {

        	// get results of project browse

            if( this.projectListView instanceof Backbone.View ) {
                this.projectListView.stopListening();
                this.projectListView.undelegateEvents();
            }

            // Intance and get Data of Project list view
            this.projectListView = new app.ProjectListView( {
                collection: this.projectList,
                parameters: {
                    dataFilter: this.parameters.dataFilter
               }
            } );
            this.projectListView.render();
            this.projectListView.trigger('getdata');


            // get results of project trending

            if( this.marketplaceTrendingListView instanceof Backbone.View ) {
                this.marketplaceTrendingListView.stopListening();
                this.marketplaceTrendingListView.undelegateEvents();
            }

            // Intance and get Data of Project Trending list view
            this.projectTrendingListView = new app.ProjectTrendingListView( {collection: this.projectTrendingList} );
            this.projectTrendingListView.render();
            this.projectTrendingListView.trigger('getdata');


            //  get results of project last

            if( this.projectLastListView instanceof Backbone.View ) {
                this.projectLastListView.stopListening();
                this.projectLastListView.undelegateEvents();
            }
            // Intance and get Data of Project Last list view
            this.projectLastListView = new app.ProjectLastListView( {collection: this.projectLastList} );
            this.projectLastListView.render();
            this.projectLastListView.trigger('getdata');

        }

    });

})(jQuery, this, this.document);
