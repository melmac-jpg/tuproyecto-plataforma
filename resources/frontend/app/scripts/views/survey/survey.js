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
        },

        /**
        * render survey's questions
        */
        renderQuestions: function (model, value) {

            // if element content is a carrousel to do another thing
            if( this.$el.hasClass('slick-initialized') ) {

                this.$el.slick('slickAdd', view.render().el.outerHTML );

                // refresh form slick
                window.setTimeout(function () {
                    _this.$el.slick('setPosition');
                }, 100);

            }else {
                this.$el.append( view.render().el );
            }
        }
    });

})(jQuery, this, this.document);
