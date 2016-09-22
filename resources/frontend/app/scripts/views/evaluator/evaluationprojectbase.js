/**
* Class EvaluationProjectBaseView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

	app.EvaluationProjectBaseView = Backbone.View.extend({
		el: '#evaluation-project-content',
		template: _.template( ($('#evaluation-project-base-tpl').html() || '') ),
		events: {
		  //
		},
		parameters: {
			section: '',
			dataFilter: {}
		},

		/**
		* Constructor Method
		*/
		initialize : function(opts) {

			// extends parameters
			if( opts !== undefined && _.isObject(opts.parameters) )
				this.parameters = $.extend({}, this.parameters, opts.parameters);

			// Init attributes
			this.evaluationList = new app.ProjectEvaluationList();
		},

		/**
		* Render view element
		*/
		render: function () {
			var attributes = {};

			this.$el.html( this.template(attributes) );

			// to switch section
			this.switchSection( this.parameters.section );

			return this;
		},

		/**
        * reference to sections views mentoring
        */
        referenceToSections: function () {

        },

        /**
		* switch sections
        */
        switchSection: function (toSection) {

        	var _this = this;

        	var switchSection = {
        		'evaluationList': function (params) {
        			_this.getEvaluationList();
        		},

        		'default': function (params) {
        			_this.getEvaluationList();
        		}
        	}

        	if( switchSection[toSection] ) {
        		switchSection[toSection]();
        	}else {
        		switchSection['default']();
        	}
        },

        /**
		* get evaluations list
        */
        getEvaluationList: function () {

        	if( this.evaluationListView instanceof Backbone.View ) {
        		this.evaluationListView.stopListening();
        		this.evaluationListView.undelegateEvents();
        	}

        	this.evaluationListView = new app.EvaluationProjectListView({
        		el: this.$('#evaluation-inner-content'),
        		collection: this.evaluationList,
        		parameters: {}
        	});
        	this.evaluationListView.trigger('getData');
        }

	});

})(jQuery, this, this.document);
