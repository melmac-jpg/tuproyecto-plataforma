/**
* Class SurveyView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.SurveyView = Backbone.View.extend({
        el: '#survey-content',
        template: _.template( ($('#wrapper-main-survey-tpl').html() || '') ),
        templateOpenQuestion: _.template( ($('#survey-open-question-tpl').html() || '') ),
        templateSingleQuestion: _.template( ($('#survey-single-answer-tpl').html() || '') ),
        templateMultipleQuestion: _.template( ($('#surver-multiple-answer-tpl').html() || '') ),
        events: {

        },
        parameters: {

        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            // Init Attributes
            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listeners
            this.listenTo(this.model, 'change', this.render);
            this.listenTo(this.model, 'change:preguntas', this.renderQuestions);

            this.on('beforeRender', this.beforeRender);
            this.on('afterRender', this.afterRender);
        },

        /**
        * Render View Element
        */
        render: function () {
            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            // Initialize renference to elements
            this.$contentQuestions = this.$('#content-asked-questions');
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            // code goes here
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
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                // $(document).foundation('tab', 'reflow');
            }

            // reassign plugins
            if( typeof(window.initComponent.configSlick) == 'function' && _.has($.fn, 'slick') )
                window.initComponent.configSlick();
        },

        /**
        * add question
        * @param Object question
        */
        addQuestion: function (question) {

            var _this = this,
                renderQuestion = '';

            switch(question.tipo_pregunta_encuesta) {
                case window._tp.typeQuestionSurvey['open']: renderQuestion = 'templateOpenQuestion'; break;
                case window._tp.typeQuestionSurvey['single']: renderQuestion = 'templateSingleQuestion'; break;
                case window._tp.typeQuestionSurvey['multiple']: renderQuestion = 'templateMultipleQuestion'; break;
            }

            // if element content is a carrousel to do another thing
            if( this.$contentQuestions.hasClass('slick-initialized') ) {

                this.$contentQuestions.slick('slickAdd', this[renderQuestion](question) );

                // refresh form slick
                window.setTimeout(function () {
                    _this.$contentQuestions.slick('setPosition');
                }, 100);

            }else {
                this.$contentQuestions.append( this[renderQuestion](question) );
            }
        },

        /**
        * render survey's questions
        * @param Object model
        * @param Mixin value
        */
        renderQuestions: function (model, value) {

            if( this.$contentQuestions.hasClass('slick-initialized') ) {
                this.$contentQuestions.find('.slick-track').html('');
            }else {
                this.$contentQuestions.html('');
            }

            _.each(model.get('preguntas'), this.addQuestion, this);
        }
    });

})(jQuery, this, this.document);
