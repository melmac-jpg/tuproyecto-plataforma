/**
* Class EvaluationItemView extend of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.EvaluationItemView = Backbone.View.extend({

        tagName: 'dd',
        className: 'inner-section-evaluation',
        template: _.template( ($('#evaluation-item-tpl').html() || '') ),
        templateOpenQuestion: _.template( ($('#evaluation-open-question-tpl').html() || '') ),
        templateSingleQuestion: _.template( ($('#evaluation-single-answer-tpl').html() || '') ),
        templateMultipleQuestion: _.template( ($('#evaluation-multiple-answer-tpl').html() || '') ),
        events: {
        	//
        },
        parameters: {
            renderTemplate: '',
            options: [],
            evaluation: false
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // Extend options parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = _.extend({}, this.parameters, opts.parameters);

            //Init Attributes
            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function(){
            var attributes = this.model.toJSON();
            attributes.options = this.parameters['options'];
            attributes.evaluation = this.parameters['evaluation'];

            this.$el.html( this.template(attributes) )
                    .fadeIn('slow');

            this.renderInfoAnswer();
        },

        /**
        * render info answers
        */
        renderInfoAnswer: function (model, value, opts) {

            this.$('#info-answer-question').html( this[this.parameters['renderTemplate']](this.model.toJSON()));
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            // body...
        },

        /**
        * Fires after of run render function
        */
        afterRender: function () {

            var _this = this;
            // reflow foundation plugins
            if( _.has($.fn, 'foundation') ){
                $(document).foundation('abide', 'reflow');
            }

            // reload plugins
            if( typeof window.initComponent.select2Trigger == 'function' && _.has($.fn, 'select2') )
                window.initComponent.select2Trigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();

            if( typeof window.initComponent.validateFormForEdit == 'function' )
                window.initComponent.validateFormForEdit();
        },

        /*
        * Remove View Element
        */
        remove: function(){
            var _this = this;
            this.$el.fadeOut('slow', function (){
                $(this).remove();
            });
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
        responseServer: function ( model, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        }
   });

})(jQuery, this, this.document);
