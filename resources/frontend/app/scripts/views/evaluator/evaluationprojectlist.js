/**
* Class EvaluationProjectListView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.EvaluationProjectListView = Backbone.View.extend({
		el: '#evaluation-inner-content',
		template: _.template( ($('#evaluation-project-list-tpl').html() || '') ),
		events: {
			//
		},
		parameters: {
			dataFilter: {}
		},

		/**
		* Contructor method
		* @param opts Object
		*/
		initialize: function (opts) {
			_.bindAll(this, 'beforeRender', 'render', 'afterRender');

			// extends parameters
			if( opts !== undefined && _.isObject(opts.parameters) )
				this.parameters = $.extend({}, this.parameters, opts.parameters);

			// Init atributtes

			var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

			// Events listener
			this.listenTo( this.collection, 'change', this.render );
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            // this.listenTo( this.collection, 'request', this.loadSpinner );
            // this.listenTo( this.collection, 'sync', this.responseServer );
            this.on('getData', this.getFirstData);

			// Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );

            this.render();
		},

		/**
		* Render view element
		*/
		render: function () {
			var attributes = {};

			this.$el.html( this.template(attributes) );

			// Initialize attributes
			this.$wrapperData = this.$('.browse-list-evaluation-project');
			this.$wrapPagination = this.$('.wrap-pagination');

			// set paginations
            this.$wrapPagination.each(function(index, el) {

                var pagination = new app.Paginator({
                    className: 'right pagination inner-title-section',
                    collection: this.collection,
                    attributes: {
						data: this.parameters.dataFilter
                    }
                });

                $(el).html( pagination.render().el );

            }.bind(this));

			return this;
		},

		/**
        * Fires before of run render function
        */
        beforeRender: function () {
            //
        },

        /**
        * Fires before of run render function
        */
        afterRender: function () {

            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            // if( _.has($.fn, 'foundation') ){
            //     this.$el.foundation('abide');
            // }

            // reload plugins
        },

        /**
        * get firsts data
        * @param Object dataFilter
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
            // this.pageOld = this.collection.state.currentPage;
        },

        /**
        * Render view theme by model
        * @param Object themeModel Model instance
        */
        addOne: function (evaluationModel) {

            var view = new app.EvaluationProjectItemView({
                model: evaluationModel,
                parameters: {
                    //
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
        }
	});

})(jQuery, this, this.document);
