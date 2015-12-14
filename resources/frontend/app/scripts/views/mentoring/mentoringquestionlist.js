/**
* Class MentoringQuestionListView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MentoringQuestionListView = Backbone.View.extend({

        el: '#mentoring-questions',
        template: _.template( ($('#mentoring-viewquestions-tpl').html() || '') ),
        events: {
        },
        parameters: {
            rol: '',
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize: function( opts ){
            _.bindAll(this, 'onLoadMore');

            if( opts !== undefined && _.isObject(opts.parameters) ){
                _.extend( this.parameters, opts.parameters );
            }
            //Init Attributes
            // this.configAlert = {
            //     'wrapper': '#main-wrap',
            //     'closeTime': 6000,
            //     'speedOpen': 500,
            //     'speedClose': 500
            // };

            // Events Listener
            this.listenTo( this.collection, 'change', this.render );
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
            this.on('getData', this.getFirstData);
            
            $( window ).off("scroll");                    
            if(this.parameters.dataFilter.v && this.parameters.dataFilter.v == 'grid'){
                $( window ).on("scroll", this.onLoadMore);        
            }
        },

        /*
        * Render View Element
        */
        render: function () {

            var _this = this,
                attributes = {};

            attributes.rol = this.parameters['rol'];
            attributes.dataFilter = this.parameters['dataFilter'];

            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$wrapPagination = this.$('.wrap-pagination');
            this.$blockFilters = this.$('.block-filters-choice');
            this.$wrapperData = (this.parameters.dataFilter.v && this.parameters.dataFilter.v == 'grid') ?
                                this.$('#list-mentoring-questions') : 
                                this.$('#mentoring-questions-data > tbody');
            this.$spinnerEvents = (this.parameters.dataFilter.v && this.parameters.dataFilter.v == 'grid') ? 
                                $('<div>').attr('id','spinner-load-questions') : 
                                this.$wrapperData;

            if(this.parameters.dataFilter.v && this.parameters.dataFilter.v == 'list') {                
                // set paginations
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
            }

            // set block filter
            this.$blockFilters.each(function(index, el) {
                var blockFilter = new app.FilterData({
                    el: el,
                    collection: _this.collection,
                    parameters: {
                        'nameForm': '#form-filter-questions',
                        'callBackFilter': function (newDataFilter) {
                            app.AppRouter.navigate( Route.route('mentoria.{rol?}.preguntas.index', newDataFilter), {trigger: true, replace: true} );
                        },
                        'dataFilter': _.extend({
                            'rol':_this.parameters.rol
                        }, _this.parameters.dataFilter)
                    }
                });
            });

            // trigger functions
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            return this;
        },

        /**
        * get firsts data
        * @param Object dataFilter
        */
        getFirstData: function (dataFilter) {
            dataFilter || (dataFilter = {});

            _.extend( this.parameters.dataFilter, dataFilter );

            //Fetch data
            this.collection.getFirstPage( {reset:true, data: this.parameters.dataFilter} );
            this.pageOld = this.collection.state.currentPage;
        },

        /**
        * Render view theme by model
        * @param Object themeModel Model instance
        */
        addOne: function (questionModel) {

            var nameViewClass = 'MentoringQuestionItemView';

            if( this.parameters.dataFilter.v !== undefined ){

                if( this.parameters.dataFilter.v == 'grid'){
                    nameViewClass = 'MentoringQuestionItemGridView';
                }
            }

            var view = new app[nameViewClass]({
                model: questionModel,
                parameters: {
                    rol: this.parameters['rol']
                }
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

            if(this.parameters.dataFilter.v && this.parameters.dataFilter.v == 'grid'){
                if( target instanceof Backbone.Collection ) {
                    this.$spinnerEvents.appendTo( this.$('.content-data-list') );
                }else{
                    this.$spinnerEvents.prependTo( this.$('.content-data-list') );
                }
            }
            window.Misc.setSpinner( this.$spinnerEvents );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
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
                        data: this.parameters.dataFilter,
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
