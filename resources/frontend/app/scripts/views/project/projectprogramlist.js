/**
* Class ProjectProgramListView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina, @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ProjectProgramListView = Backbone.View.extend({

		el: '#project-programs',
		template: _.template( ($('#project-section-programs-tpl').html() || '') ),
		events: {
			'click .to-open-preview': 'onOpenPreview'
		},
		parameters: {
			entityModel: null,
			dataFilter: {}
		},

		/**
		* Constructor Method
		*/
		initialize : function(opts){

			// extends parameters
			if( opts !== undefined && _.isObject(opts.parameters) )
				this.parameters = $.extend({},this.parameters, opts.parameters);

			//Init Attributes
			this.modelReviewSurvey = new app.SurveyModel();
			this.pageOld = this.collection.state.currentPage;

			// Events Listeners
			// this.listenTo( this.collection, 'add', this.addOne );
			// this.listenTo( this.collection, 'reset', this.addAll );
			this.listenTo( this.collection, 'reset', this.render);
			this.listenTo( this.collection, 'request', this.loadSpinner);
			this.listenTo( this.collection, 'sync', this.responseServer);
			this.on('getdata', this.getFirstData);
		},

		/*
		* Render View Element
		*/
		render: function(){

			var attributes = {},
				_this = this;

			attributes['programs'] = this.collection.models;
			// attributes['programs'] = this.collection.map(function(program) {

			// 	return {
			// 		'id_convocatoria': program.get('id_convocatoria'),
			// 		'codigo_convocatoria': program.get('codigo_convocatoria'),
			// 		'nombre_convocatoria': program.get('nombre_convocatoria'),
			// 		'nombre_fase': program.get('nombre_fase')
			// 	};
			// });

			this.$el.html( this.template(attributes) );

			// initialize reference
			this.$postsWrap = this.$('#project-program-list');
			this.$noResults = this.$('.no-results-filter');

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
		* Render view comment by model
		* @param Object callModel Model instance
		*/
		addOne: function (callModel) {

		   var view = new app.ProjectProgramItemView({
				model: callModel,
				attributes: this.dataFilter
			});

			this.$postsWrap.append( view.render().el );
		},

		/**
		* Render all view Calls of the collection
		*/
		addAll: function () {

			this.$postsWrap.html('');
			this.collection.forEach( this.addOne, this );
		},

		/**
		* Load spinner on the request
		*/
		loadSpinner: function ( target, xhr, opts ) {

			window.Misc.setSpinner( this.$el );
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
				'direct': false
			});

			window.Misc.removeSpinner({'wrap': this.$postsWrap})
		},

		/**
		*
		*/
		onOpenPreview: function (e) {
			e.preventDefault();

			var $elProgram = $(e.currentTarget);

			var sendParams = {
				'codigo_usuario': this.parameters.entityModel ? this.parameters.entityModel.get('codigo_usuario') : 0,
				'codigo_convocatoria': $elProgram.data('program')
			};

			this.renderForm(sendParams)
		},

		/**
		* render review apply
		*/
		renderForm: function (sendParams) {

			this.modelReviewSurvey.idAttribute = 'url_encuesta';
			this.modelReviewSurvey.set({'url_encuesta': this.model.get('url_encuesta')}, {'silent':true});

			if( this.surveyView instanceof Backbone.View ) {
				this.surveyView.stopListening();
				this.surveyView.undelegateEvents();
			}

			this.surveyView = new app.SurveyView({
				el: this.$('#content-review-program-project'),
				model: this.modelReviewSurvey,
				parameters: {
					params: sendParams
				}
			});
			this.modelReviewSurvey.fetch({data: sendParams});
		}
   });

})(jQuery, this, this.document);
