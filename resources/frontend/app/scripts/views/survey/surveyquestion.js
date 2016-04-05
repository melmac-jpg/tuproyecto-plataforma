/**
* Class SurveyQuestionView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.SurveyQuestionView = Backbone.View.extend({
        className: 'item-question-survey wrapper-multiple-answer panel-item',
        templateOpenQuestion: _.template( ($('#survey-open-question-tpl').html() || '') ),
        templateSingleQuestion: _.template( ($('#survey-single-answer-tpl').html() || '') ),
        templateMultipleQuestion: _.template( ($('#surver-multiple-answer-tpl').html() || '') ),
        events: {
        },
        parameters: {
            renderTemplate: 'templateOpenQuestion'
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            // Init Attributes
            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listeners
            this.listenTo(this.model, 'change', this.render);
            this.listenTo(this.model, 'remove', this.remove);
            this.listenTo(this.model, 'addAfter', this.addAfter);
        },

        /**
        * Render View Element
        */
        render: function () {
            var attributes = this.model.toJSON();

            this.$el.html( this[this.parameters['renderTemplate']](attributes) ).fadeIn('fast');

            // Initialize renference to elements

            // overwrite model id attribute
            if( this.model.attributes.codigo_pregunta_encuesta ) {

                this.model.idAttribute = 'codigo_pregunta_encuesta';
                this.model.set( {'codigo_pregunta_encuesta': this.model.get('codigo_pregunta_encuesta')}, {'silent':false} );
            }

            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(model, collection, opts){

            var _this = this;

            if( opts.onAdd )
                return

            this.$el.fadeOut('fast', function (){
                _this.$el.remove();
            });
        },

        /**
        * add element after
        * @param Object|String addEl; Dom element or html strimg or element jQuery
        */
        addAfter: function (addEl) {

            if( addEl ) this.$el.after(addEl);
        }
    });

})(jQuery, this, this.document);
