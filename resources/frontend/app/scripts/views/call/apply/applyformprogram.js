/**
* Class ApplyFormProgramView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ApplyFormProgramView = Backbone.View.extend({
		el: '#apply-survey-program',
		template: _.template( ($('#survey-apply-program-tpl').html() || '') ),
		events: {

		},
		parameters: {
			url_convocatoria: '',
			step: ''
		},

		/**
		* Constructor Method
		*/
		initialize: function (opts) {

			// extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attributes
            this.modelApplySurvey = new app.SurveyModel();
		},

		/*
		* Render View Element
		*/
		render: function () {

			var attributes = this.model.toJSON();
			attributes['url_convocatoria'] = this.parameters.url_convocatoria;
			attributes['step'] = this.parameters.step;

			// Initialize attributes

			this.$el.html( this.template(attributes) );
			this.renderForm();

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				this.$el.foundation('abide');
				$(document).foundation('tooltip', 'reflow');
				$(document).foundation('dropdown', 'reflow');
			}

			// reload plugins
			if( typeof window.initComponent.select2Trigger == 'function' && _.has($.fn, 'select2') )
				window.initComponent.select2Trigger();

			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();

			return this;
		},

		/**
		* render form apply
		*/
		renderForm: function () {

			this.modelApplySurvey.idAttribute = 'url_encuesta';
			this.modelApplySurvey.set({'url_encuesta': this.model.get('url_encuesta')}, {'silent':true});


			if( this.surveyView instanceof Backbone.View ) {
				this.surveyView.stopListening();
				this.surveyView.undelegateEvents();
			}

			this.surveyView = new app.SurveyView({
				el: this.$('#survey-content'),
				model: this.modelApplySurvey
			});
			this.modelApplySurvey.fetch();
		}
	});

})(jQuery, this, this.document);
