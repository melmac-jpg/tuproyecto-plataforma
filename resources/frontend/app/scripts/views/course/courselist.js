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
        parameters: {
            dataFilter: {},
            type: 'cursos'
        }
        ,

        /**
        * Constructor Method
        */
        initialize: function(opts){

            // extends parameters

            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $extend({}, this.parameters, opts.parameters);


            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
            this.on('getData', this.getFirstData);

        },

        /*
        * Render View Element
        */
        render: function () {
            var attributes = {},
                _this = this;

            attributes.type = this.parameters['type'];
            attributes.dataFilter = this.parameters['dataFilter'];

            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$noResults = this.$('.no-results-filter');
            this.$wrapPagination = this.$('.wrap-pagination');
            this.$wrapperData = this.$('.browse-list-courses');
            // this.$blockFiltersMenu = $('.wrapper-side-nav');

            this.$wrapPagination.each(function(index, el) {
                var pagination = new app.Paginator({
                    className: 'right pagination inner-title-section',
                    collection: _this.collection,
                    attributes: {
                        data: _this.parameters.dataFilter
                    }
                });

                $(el).html( pagination.render().el );
            });


            // set block filter
            // this.$blockFiltersMenu.each(function(index, el) {
            //     var blockFilterMenu = new app.FilterData({
            //         el: el,
            //         collection: _this.collection,
            //         parameters: {
            //             'nameForm': '#form-filters-learn',
            //             'callBackFilter': function (newDataFilter) {

            //                 app.AppRouter.navigate( Route.route('aprende.index', newDataFilter), {trigger: false, replace: true} );
            //                 _this.trigger('getdata', newDataFilter, true);
            //             },
            //             'dataFilter': _.extend({

            //             }, _this.parameters.dataFilter)
            //         }
            //     });
            // });

            return this;
        },

        /**
        * get reset data
        * @param dataFilter Object
        * @param replace Boolean
        */
        getFirstData: function  (dataFilter, replace) {

            dataFilter || (dataFilter = {});
            replace || (replace = false);

            if(replace) {
                this.parameters.dataFilter = dataFilter;
            }else{
                _.extend( this.parameters.dataFilter, dataFilter );
            }

            this.collection.getFirstPage( {reset:true, data:_.clone(this.parameters.dataFilter)} );
            this.pageOld = this.collection.state.currentPage;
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
