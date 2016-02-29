/**
* Class ProjectListView extends of Backbone View
* @author TuProyecto || Desarrollador: @krobing
* @link http://tuproyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectListView = Backbone.View.extend({
        el: '#project-content',
        template: _.template( ($('#project-list-tpl').html() || '') ),
        events: {
            // 'change .choice-filter-events': 'onFilter'
        },
        parameters: {
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender', 'onLoadMore');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({},this.parameters, opts.parameters);

            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this;

            this.render = _.wrap(this.render, function(render) { 

                _this.trigger('beforeRender');

                render(); 

                _this.trigger('afterRender');

                return _this; 
            });

             //Init Attributes
            this.pageOld = this.collection.state.currentPage;
            this.$spinnerEvents = $('<div>').attr('id','spinner-load-posts'); 

            // Events Listener
            this.listenTo(this.collection, 'add', this.addOne);
            this.listenTo(this.collection, 'reset', this.addAll);
            this.listenTo(this.collection, 'request', this.loadSpinner);
            this.listenTo(this.collection, 'sync', this.responseServer);
            this.on( 'getdata', this.getFirstData );

            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

            $( window ).off("scroll");
            $( window ).on("scroll", this.onLoadMore);
        },

        /**
        * Render View Element
        */
        render: function () {

            var attributes = {}, 
                _this = this;

            if( _.isObject(this.attributes) && this.attributes.viewShow !== undefined ){
                attributes.viewShow = this.attributes.viewShow;
            }
            this.$el.html( this.template(attributes) );

            // Initialize attributes
            this.$noResults = this.$('.content-project-list .no-results-filter');
            this.$wrapperData = this.$('.browse-list-projects');

            this.$blockFiltersMenu = $('.wrapper-side-nav');

            // Instance view Block Filter Menu for project
            if ( this.blockFilterMenu instanceof Backbone.View ){
                this.blockFilterMenu.stopListening();
                this.blockFilterMenu.undelegateEvents();
            }

            // set block filter
            this.$blockFiltersMenu.each(function(index, el) {
                var blockFilterMenu = new app.FilterData({
                    el: el,
                    collection: _this.collection,
                    parameters: {
                        'nameForm': '#form-filters-project',
                        'callBackFilter': function (newDataFilter) {
                            app.AppRouter.navigate( Route.route('proyecto.index', newDataFilter), {trigger: false, replace: true} );
                            _this.trigger('getdata', newDataFilter, true);
                        },
                        'dataFilter': _.extend({

                        }, _this.parameters.dataFilter)
                    }
                });
            });

        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() { 
        }, 

        /**
        * Fires after of run render function
        */
        afterRender: function() { 
            this.ready();
        },

        /**
        * get reset data
        */
        getFirstData: function (dataFilter, replace) {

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
        * Render view event by model
        * @param Object projectModel Model instance
        */
        addOne: function (projectModel) {
            var view = new app.ProjectItemView({
                model: projectModel, 
                attributes: this.dataFilter
            });
            this.$wrapperData.append( view.render().el );
        },

        /**
        * Render all event view of the collection
        */
        addAll: function () {
            this.$wrapperData.html('');
            this.collection.forEach(this.addOne, this);
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            this.$noResults.css('display', 'none');

            if( target instanceof Backbone.Collection ){
                this.$spinnerEvents.appendTo( this.$('.content-project-list') );
            }else{
                this.$spinnerEvents.prependTo( this.$('.content-project-list') );
            }
            window.Misc.setSpinner( this.$spinnerEvents );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            if( target instanceof Backbone.Collection && !target.length ){
                this.$noResults.fadeIn('fast');
            }else {
                this.$noResults.css('display', 'none');
            }

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function ($elSpinner) {
                    return function () {
                        $elSpinner.remove();
                    };
                })(this.$spinnerEvents)
            });
        },

        /**
        * fires libraries js and functions
        */
        ready: function () {

            // trigger functions
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },

        /**
        * load more 
        */
        onLoadMore: function (e) {

            e.preventDefault();

            var _this = this;
            var scrollHeight = $(document).height();
            var scrollPosition = $(window).height() + $(window).scrollTop();

            if ((scrollHeight - scrollPosition) / scrollHeight <= 0.001) {

                // when scroll to bottom of the page
                if( this.collection.state.currentPage < this.collection.state.lastPage && this.pageOld == this.collection.state.currentPage ){
                
                    this.collection.getNextPage({
                        data: _.clone(this.parameters.dataFilter),
                        wait: true,
                        success: function (collection) {
                            _this.pageOld = collection.state.currentPage;
                        }
                    });
                }
            }
        }
    });

})(jQuery, this, this.document);