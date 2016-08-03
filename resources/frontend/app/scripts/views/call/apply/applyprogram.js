/**
* Class ApplyProgramView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ApplyProgramView = Backbone.View.extend({
		el: '#calls-content',
		template: _.template( ($('#wrapper-apply-program-tpl').html() || '') ),
		events: {

		},
		parameters: {
			url_convocatoria: '',
			step: '',
			dataFilter: {}
		},

		/**
		* Constructor Method
		*/
		initialize: function (opts) {
			_.bindAll(this, 'beforeRender', 'render', 'afterRender');

			// extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

			//Init Attributes
			this.programModel = new app.CallModel();
			this.programModel.idAttribute = 'url_convocatoria';
			this.programModel.set({'url_convocatoria': this.parameters.url_convocatoria}, {'silent':true});

			var _this = this;
			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

			// Events Listener custome
			this.on( 'beforeRender', this.beforeRender );
			this.on( 'afterRender', this.afterRender );
		},

		/*
		* Render View Element
		*/
		render: function () {

			var attributes = {};
			attributes['url_convocatoria'] = this.parameters.url_convocatoria;
			attributes['step'] = this.parameters.step;

			// Initialize attributes

			this.$el.html( this.template(attributes) );

			// reference to views
			this.referenceToViews();
		},

		/**
		* Fires before of run render function
		*/
		beforeRender: function () {

			this.programModel.fetch();
		},

		/**
		* Fires before of run render function
		*/
		afterRender: function () {

			// to check apply program step
            if( this.parameters.step.length ){
                this.switchStep( this.parameters.step );
            }

			this.ready();
		},

		/**
		* fires libraries js
		*/
		ready: function () {
			var _this = this;

			// trigger libraries
			if( _.has($.fn, 'foundation') ){
				this.$el.foundation('abide');
				$(document).foundation('tab', 'reflow');
			}

			// reload plugins
			if( typeof window.initComponent.select2Trigger == 'function' && _.has($.fn, 'select2') )
				window.initComponent.select2Trigger();

			if( typeof window.initComponent.configScrollbar == 'function' && _.has($.fn, 'perfectScrollbar') )
				window.initComponent.configScrollbar();

			if( typeof window.initComponent.initConfigForm == 'function' )
				window.initComponent.initConfigForm();
		},

		/**
        * reference to instance views
        */
		referenceToViews: function () {

			// terms apply program view
			this.applyTermsView = new app.ApplyTermsProgramView({
				el: this.$('#apply-terms-program'),
				model: this.programModel,
				parameters: this.parameters
			});

			// entity apply program view
			this.applyEntityView = new app.ApplyEntityProgramView({
				el: this.$('#apply-entity-program'),
				model: this.programModel,
				parameters: this.parameters
			});

			// form apply program view
			this.applyFormView = new app.ApplyFormProgramView({
				el: this.$('#apply-survey-program'),
				model: this.programModel,
				parameters: this.parameters
			});
		},

		/**
		* render step apply program
		* @param String step
		*/
		switchStep: function (step) {
			var _this = this,
                switchStep = {
                    'terminos' : function() {
                        _this.getTerms();
                    },
                    'entidad' : function() {
                        _this.getEntity();
                    },
                    'formulario' : function() {
                        _this.getForm();
                    },
                    'default': function () {
                        _this.getTerms();
                    }
                };

            if (switchStep[step]) {
                switchStep[step]();
                this.isDefault = false;

            } else {
                switchStep['default']();
                this.isDefault = true;
            }
		},
		// ----------------------------------------------------------//
		//-------------Get apply program steps content---------------//
		// ----------------------------------------------------------//
		/**
        * get results of mentoring questions
        */
        getTerms: function () {
            this.applyTermsView.render();
            // this.mentoringQuestions.trigger('getData');
        },

        /**
        * get results of mentoring questions
        */
        getEntity: function () {
            this.applyEntityView.render();
            // this.mentoringQuestions.trigger('getData');
        },

        /**
        * get results of mentoring questions
        */
        getForm: function () {
            this.applyFormView.render();
            // this.mentoringQuestions.trigger('getData');
        }
	});

})(jQuery, this, this.document);
