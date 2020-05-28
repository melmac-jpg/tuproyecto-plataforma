/**
* Class ConfirmRemoveMentoringView extends of Backbone View
* @author TuProyecto || Desarrollador : @cindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProcessMentoringList = Backbone.View.extend({
        el: '#mentoring-process-main',
        template: _.template( ($('#mentoring-process').html() || '') ),
        parameters: {
        	'titleConfirm': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
        	// extends attributtes
        	// _.extend( this.parameters, opts.parameters );

            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

			 // Extend options parameters
			if( _.isObject(opts.parameters) ){
				_.extend(this.parameters, opts.parameters);
			}

            var _this = this;
			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
            });
            
            // Initialize

            this.mentoringQuestionList = new app.MentoringQuestionList();

        	// Init Attributes

            this.listenTo( this.collection, 'reset', this.onReset );
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );

            this.listenTo( this.mentoringQuestionList, 'reset', this.onResetMentoring );

            this.on('getData', this.getFirstData);
            this.on('getDataMentoringPending', this.getFirstDataMentoringPending);
            this.on('getDataMentoringFinish', this.getFirstDataMentoringFinish);
        },

        /*
        * Render View Element
        */
        render: function() {
            this.$el.html(this.template()); 

            this.$wrapperData = this.$('#mentoring-process-main');
            this.$wrapperSessions = this.$('#container-sessions-proccess');
            this.$wrapperMentoringPending = this.$('#container-mentoring-pending-proccess');
            this.$wrapperMentoringFinish = this.$('#container-mentoring-finish-proccess');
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

        ready: function () {
			var _this = this;

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				this.$el.foundation('abide');
			}

			// reload plugins
			if( typeof(window.initComponent.select2Trigger) == 'function' && _.has($.fn, 'select2') )
				window.initComponent.select2Trigger();

			if( typeof(window.initComponent.chosenTrigger) == 'function' && _.has($.fn, 'chosen') )
				window.initComponent.chosenTrigger();

			if( typeof(window.initComponent.initConfigForm) == 'function' )
				window.initComponent.initConfigForm();
        },
        
        getFirstData: function(dataFilter, replace) {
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

        getFirstDataMentoringPending: function(dataFilter, replace) {
            dataFilter || (dataFilter = {});
            replace || (replace = false);

            if(replace) {
                this.parameters.dataFilter = dataFilter;
            }else{
                _.extend( this.parameters.dataFilter, dataFilter );
            }

            this.parameters.dataFilter.state = window._tp.getState['pending'];

            this.mentoringQuestionList.getFirstPage( {reset:true, data:_.clone(this.parameters.dataFilter)} );
            this.pageOld = this.mentoringQuestionList.state.currentPage;
        },

        getFirstDataMentoringFinish: function(dataFilter, replace) {
            dataFilter || (dataFilter = {});
            replace || (replace = false);

            if(replace) {
                this.parameters.dataFilter = dataFilter;
            }else{
                _.extend( this.parameters.dataFilter, dataFilter );
            }

            this.parameters.dataFilter.state = window._tp.getState['finalized'];

            this.mentoringQuestionList.getFirstPage( {reset:true, data:_.clone(this.parameters.dataFilter)} );
            this.pageOld = this.mentoringQuestionList.state.currentPage;
        },


        addOne: function(model) {

            var view = new app.MentoringItemSessionList({
                model: model,
                parameters: {
                    //
                }
            });

            this.$wrapperSessions.append( view.render().el );

            // refresh plugins
            this.ready();
        },

        onReset: function(collection) {
            this.$wrapperData.html('');
            this.collection.forEach( this.addOne, this );
        },

        addOneMentoring: function(model) {
            var attributes = model.toJSON();

            if (attributes.codigo_estado === window._tp.getState['pending']) {
                var view = new app.MentoringQuestionItemView({
                    model: model,
                    parameters: {
                        template: 'templateMentoringPending'
                    }
                });

                this.$wrapperMentoringPending.append( view.render().el );
            }

            if (attributes.codigo_estado === window._tp.getState['finalized']) {
                var view = new app.MentoringQuestionItemView({
                    model: model,
                    parameters: {
                        template: 'templateMentoringFinish'
                    }
                });

                this.$wrapperMentoringFinish.append( view.render().el );
            }

            // refresh plugins
            this.ready();
        },

        onResetMentoring: function(collection) {
            this.$wrapperData.html('');
            this.mentoringQuestionList.forEach( this.addOneMentoring, this );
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
        responseServer: function ( model, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        },
   });

})(jQuery, this, this.document);
