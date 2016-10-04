/**
* Class EvaluationDetailView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.EvaluationDetailView = Backbone.View.extend({

        el: '#evaluation-project-content',
        template: _.template( ($('#evaluation-detail-tpl').html() || '') ),
        events: {
            'submit #form-evaluation-project': 'onStore' 
        },
        parameters: {
          // 
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            // Init Attributes
            this.itemEvaluationList = new app.ItemEvaluationList();
            this.evalItemEntrepreneurModel = new app.EvalItemEntrepreneurModel();
            this.$contentQuestions = null;

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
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

            // Events Listener
            this.listenTo( this.model, 'change:id_proyecto', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.itemEvaluationList, 'reset', this.addAll);

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function() {


            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            this.$contentQuestions = this.$('#container-item-evaluation');  
            
            // overwrite model id attribute
            if( this.model.changed.id_proyecto !== undefined ) {
                this.itemEvaluationList.reset(this.model.get('preguntas'), { });
            }
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            //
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

            var _this = this;

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('dropdown', 'reflow');
                $(document).foundation('tab', 'reflow');
            }

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') )
                window.initComponent.spinnerTrigger();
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
        },

        /**
        * Render view question by model
        * @param Object itemEvaluationModel Model instance
        */
        addOne: function (itemEvaluationModel, collection, opts) {

            // Looks through each value in the list, returning an array of all the values that contain all of the key-value
            options = _.where( this.model.get('options'), {codigo_grup_opc_eval_pregunta: itemEvaluationModel.get('codigo_grup_opc_eval_pregunta')} );

            var renderQuestion = '';
            switch( itemEvaluationModel.get('tipo_pregunta_encuesta') ) {
                case window._tp.typeQuestionSurvey['open']: renderQuestion = 'templateOpenQuestion'; break;
                case window._tp.typeQuestionSurvey['single']: renderQuestion = 'templateSingleQuestion'; break;
                case window._tp.typeQuestionSurvey['multiple']: renderQuestion = 'templateMultipleQuestion'; break;
                default: renderQuestion = 'templateOpenQuestion'; break;
            }

            var view = new app.EvaluationItemView({
                model: itemEvaluationModel,
                id: itemEvaluationModel.get('codigo_pregunta_encuesta'),
                parameters: {
                    renderTemplate: renderQuestion,
                    'options': options
                }
            });
            
            this.$contentQuestions.append( view.render().el ); 
        },

        /**
        * Render all view question of the collection
        */
        addAll: function () {

            this.$contentQuestions.html('');
            this.itemEvaluationList.forEach( this.addOne, this );
        },

        /**
        * Event Evaluation Project
        */
        onStore: function (e) {
            e.preventDefault();
            var data = window.Misc.formToJson( e.target );

            data.codigo_evaluacion_emprendimiento = this.model.get('codigo_evaluacion_emprendimiento');
            data.seg_codigo_usuario = this.model.get('seg_codigo_usuario');
            data.codigo_convocatoria = this.model.get('codigo_convocatoria');

            this.evalItemEntrepreneurModel.save( data, {patch: true, wait:true} );
        }
   });

})(jQuery, this, this.document);
