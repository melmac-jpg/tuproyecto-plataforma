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
            'click .page-prev-survey': 'onPrevPage',
            // 'click .page-next-survey': 'onNextPage',
            'submit #form-survey-base': 'onStore'
        },
        parameters: {
            'pageSize': 5,
            'typeSurvey': 'pageable'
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
            this.surveyQuestions = new app.surveyQuestionsList();
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listeners
            this.listenTo(this.model, 'change:codigo_encuesta', this.render);
            this.listenTo(this.model, 'change:preguntas', this.renderQuestions);
            this.listenTo( this.model, 'request', this.loadSpinner);
            this.listenTo( this.model, 'sync', this.responseServer);
            this.listenTo(this.surveyQuestions, 'add', this.addOne);
            this.listenTo(this.surveyQuestions, 'reset', this.addAll);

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
            this.$btnsActions = this.$('.buttons-action-survey');
            this.$formSurvey = this.$('#form-survey-base');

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
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( collection, resp, opts ) {

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            // response success or error
            var text = !resp.success ? resp.errors: '',
                type = resp.success ? 'success' : 'alert';


            if( _.isObject(resp.errors) ) {

                var listError = '<ul>';

                $.each(resp.errors, function(field, item) {
                     listError += '<li>'+ item[0] +'</li>';
                });
                listError += '</ul>';

                text = listError;
            }

            var config = {
                'text': text,
                'type': type

            }, conf = $.extend({}, this.configAlert, config );

            // complete proccess
            if( !resp.success )
                window.Misc.showAlertBox( conf );


            // remove spinner on submit button
            window.Misc.removeSpinner({
                'wrap': _this.$formSurvey.find(':submit'),
                'direct': true
            });
            if( this.$formSurvey !== null )
                this.$formSurvey.find(':submit').removeClass('disabled');
        },

        /**
        * Render view question by model
        * @param Object question Model instance
        */
        addOne: function (question) {
            var renderQuestion = '',
                question = question.toJSON();

            switch(question['tipo_pregunta_encuesta']) {
                case window._tp.typeQuestionSurvey['open']: renderQuestion = 'templateOpenQuestion'; break;
                case window._tp.typeQuestionSurvey['single']: renderQuestion = 'templateSingleQuestion'; break;
                case window._tp.typeQuestionSurvey['multiple']: renderQuestion = 'templateMultipleQuestion'; break;
                default: renderQuestion = 'templateOpenQuestion'; break;
            }

            this.$contentQuestions.append( this[renderQuestion](question) );

            this.ready();
        },

        /**
        * Render all view question of the collection
        */
        addAll: function () {

            if( this.surveyQuestions.length )
                this.$btnsActions.removeClass('hidesoft');

            // $( '<div class="panel-questions-survey"></div>' ).wrapInner();

            this.$contentQuestions.html('');

            this.surveyQuestions.forEach( this.addOne, this );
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

            this.$btnsActions.addClass('hidesoft');

            var _this = this,
                partitionQuestions = [];

            // reset questions content
            if( _.isNull(this.$contentQuestions) || !this.$contentQuestions.length )
                return;

            // set per page size
            if( !!Math.floor(this.model.get('paginacion_encuesta')) )
                this.parameters['pageSize'] = Math.floor(this.model.get('paginacion_encuesta'));

            if( this.parameters.typeSurvey.toLowerCase() == 'pageable' ) {

                var visibleQuestions = _.filter(this.model.get('preguntas'), function (item) {
                    return !(item.clase_pregunta_encuesta == window._tp.classQuestionSurvey['hidden']);
                });

                this.surveyQuestions.switchMode('client', {fetch:false, resetState:true});
                this.surveyQuestions.state.totalRecords = this.model.get('preguntas').length;
                this.surveyQuestions.setPageSize(this.parameters['pageSize'], {first:true, fetch:false, silent:true});
                this.surveyQuestions.reset(this.model.get('preguntas'));
                this.surveyQuestions.getFirstPage();

            }else {

                // if used slick plugin
                if( this.$contentQuestions.hasClass('slick-initialized') ) {
                    this.$contentQuestions.find('.slick-track').html('');
                }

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

        },

        /**
        * event to fetch the previous page
        */
        onPrevPage: function (e) {
            e.preventDefault();
            e.stopPropagation();

            if( this.surveyQuestions.hasPreviousPage() ){
                this.surveyQuestions.getPreviousPage();
            }
        },

        /**
        * event to fetch the next page
        */
        onNextPage: function (e) {

            if(e !== undefined )
                e.preventDefault();
                e.stopPropagation();

            if( this.surveyQuestions.hasNextPage() ){
                this.surveyQuestions.getNextPage();
            }
        },

        /**
        * store survey questions
        */
        onStore: function (e) {
            e.preventDefault();

            console.log( e.target );

            var _this = this;

            var data = window.Misc.formToJson(e.target);

            this.model.save(data, {patch:true, wait:true, success: function (model, resp, opts) {

                if(resp.success)
                    _this.onNextPage();
            }});

            this.$formSurvey.find(':submit').addClass('disabled');
            window.Misc.setSpinner( this.$formSurvey.find(':submit') );
        }
    });

})(jQuery, this, this.document);
