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
            'pageSize': 5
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
            this.$contentQuestions = null;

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

            // overwrite model id attribute
            if( this.model.changed.codigo_encuesta !== undefined ) {

                this.model.idAttribute = 'codigo_encuesta';
                this.model.set( {'codigo_encuesta': this.model.get('codigo_encuesta')}, {'silent':true} );

                this.renderQuestions();
            }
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
        * add questions
        * @param String htmlStr
        */
        addQuestion: function (htmlStr) {

            var _this = this;

            // if element content is a carrousel to do another thing
            if( this.$contentQuestions.hasClass('slick-initialized') ) {

                this.$contentQuestions.slick('slickAdd', $( '<div class="panel-questions-survey"></div>' ).wrapInner(htmlStr) );

                // refresh form slick
                window.setTimeout(function () {
                    _this.$contentQuestions.slick('setPosition');
                }, 100);

            }else {
                this.$contentQuestions.append( $( '<div class="panel-questions-survey"></div>' ).wrapInner(htmlStr) );
            }

            this.ready();
        },

        /**
        * build html of questions
        * @param String htmlStr
        * @param Object question
        */
        buildQuestions: function (htmlStr, question) {

            var renderQuestion = '';

                // tipo_campo_pregunta

            switch(question['tipo_pregunta_encuesta']) {
                case window._tp.typeQuestionSurvey['open']: renderQuestion = 'templateOpenQuestion'; break;
                case window._tp.typeQuestionSurvey['single']: renderQuestion = 'templateSingleQuestion'; break;
                case window._tp.typeQuestionSurvey['multiple']: renderQuestion = 'templateMultipleQuestion'; break;
                default: renderQuestion = 'templateOpenQuestion'; break;
            }

            htmlStr += this[renderQuestion](question);

            return htmlStr;
        },

        /**
        * render survey's questions
        * @param Object model
        * @param Mixin value
        */
        renderQuestions: function (model, value) {

            var _this = this,
                partitionQuestions = [];

            // reset questions content
            if( _.isNull(this.$contentQuestions) || !this.$contentQuestions.length )
                return;

            if( this.$contentQuestions.hasClass('slick-initialized') ) {
                this.$contentQuestions.find('.slick-track').html('');
            }else {
                this.$contentQuestions.html('');
            }

            // set per page size
            if( !!Math.floor(this.model.get('paginacion_encuesta')) )
                this.parameters['pageSize'] = Math.floor(this.model.get('paginacion_encuesta'));

            // partition in custome parts
            partitionQuestions = _.chain(this.model.get('preguntas')).groupBy(function(question, index){

                return Math.floor(index/_this.parameters.pageSize);

            }).toArray().value();

            // add partition questions
            _.each(partitionQuestions, function (list) {

                var htmlStr = _.reduce(list, this.buildQuestions, '', this);

                this.addQuestion(htmlStr);

            }, this);
        }
    });

})(jQuery, this, this.document);
