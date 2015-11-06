/**
* Class CourseListView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CourseListView = Backbone.View.extend({

        el: '#course-content',
        template: _.template( ($('#course-list-tpl').html() || '') ),
        events: {

        },

        /**
        * Constructor Method
        */  
        initialize: function(){
            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function () {
            var attributes = {}, 
                _this = this;

            if( _.isObject(this.attributes) && this.attributes.type !== undefined ){
                attributes.type = this.attributes.type;
            }
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$noResults = this.$('.no-results-filter');
            this.$wrapPagination = this.$('.wrap-pagination');
            this.$wrapperData = this.$('.browse-list-courses');

            this.$wrapPagination.each(function(index, el) {
                var pagination = new app.Paginator({
                    className: 'right pagination inner-title-section',
                    collection: _this.collection,
                    attributes: {
                        data: _this.attributes.data || {}
                    }
                });

                $(el).html( pagination.render().el );
            });
            
            return this;
        },

        /**
        * Render view theme by model
        * @param Object themeModel Model instance
        */
        addOne: function (courseModel) {
            var view = new app.CourseItemView({
                model: courseModel, 
                attributes: (_.isObject(this.attributes) && this.attributes.type !== undefined) ? {type: this.attributes.type} : {}
            });
            this.$wrapperData.append( view.render().el );
        },

        /**
        * Render all view theme of the collection
        */
        addAll: function () {
            this.$wrapperData.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function (target, xhr, opts) {
            window.Misc.setSpinner( this.$wrapperData );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            if( !target.length )
                this.$noResults.fadeIn('fast');
            
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }
    });

})(jQuery, this, this.document);