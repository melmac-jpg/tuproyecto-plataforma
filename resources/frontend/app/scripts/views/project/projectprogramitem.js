/**
* Class ProjectProgramItemView extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina, @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectProgramItemView = Backbone.View.extend({

        tagName: 'li',
        className: 'tab-title',
        template: _.template( ($('#item-program-preview-list-tpl').html() || '') ),
        events: {
        	'click .to-open-review': 'onOpenReview'
        },
        parameters: {
        	dataFilter: {},
        	'content-review': null,
			'codigo_usuario': 0
        },

        /**
        * Constructor Method
        */
        initialize: function(opts) {

        	this.setElement(this.el);

        	// extends parameters
			if( opts !== undefined && _.isObject(opts.parameters) )
				this.parameters = $.extend({},this.parameters, opts.parameters);

            //Init Attributes
            this.modelReviewSurvey = new app.SurveyModel();

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){


            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            // reference to elements

            return this;
        },

        /**
		* fire libraries js
		*/
        ready: function () {
        	// reload plugin
			if( _.has($.fn, 'foundation') ) {
				$(document).foundation('tab', 'reflow');
			}
        },

        /**
		* on open review program
		*/
		onOpenReview: function (e) {
			e.preventDefault();

			var $elProgram = $(e.currentTarget),
				$elToRender = this.parameters['content-review'] && this.parameters['content-review'].length ? this.parameters['content-review'] : $('#content-review-program-project');

			$(document).foundation('tab', 'toggle_active_tab', $elProgram.parent());

			if( $('#project-program-preview-'+ this.model.get('id_convocatoria') +'-tpl').length ) {

				$.get( window.Misc.urlFull( Route.route('encuesta.informe') ), {
					'codigo_usuario': this.parameters['codigo_usuario'],
					'codigo_encuesta': this.model.get('codigo_encuesta')
				}, function(resp) {

					var templateReview = _.template( ($('#project-program-preview-'+ this.model.get('id_convocatoria') +'-tpl').html() || '') );
					$elToRender.html( templateReview(resp) );

				}.bind(this));


				this.ready();

			}else {
				// render program review form
				this.renderForm()
			}
		},

		/**
		* render review apply
		*/
		renderForm: function () {

			var sendParams = {
				'codigo_usuario': this.parameters['codigo_usuario']
			};

			this.modelReviewSurvey.idAttribute = 'url_encuesta';
			this.modelReviewSurvey.set({'url_encuesta': this.model.get('url_encuesta')}, {'silent':true});

			if( this.surveyReviewView instanceof Backbone.View ) {
				this.surveyReviewView.stopListening();
				this.surveyReviewView.undelegateEvents();
			}

			this.surveyReviewView = new app.SurveyReview({
				el: this.parameters['content-review'] && this.parameters['content-review'].length ? this.parameters['content-review'] : $('#content-review-program-project'),
				model: this.modelReviewSurvey,
				parameters: {
					params: sendParams,
					review: true
				}
			});
			this.modelReviewSurvey.fetch({data: sendParams});
		}
    });

})(jQuery, this, this.document);
