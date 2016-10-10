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
            this.listenTo( this.model, 'change:evaluation', this.render );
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
                // Overwrite id attribute of the model                
                this.model.idAttribute = 'nickname_usuario';
                this.model.set({'nickname_usuario': this.model.get('nickname_usuario_proyecto')}, {'silent':true});
            }
            this.itemEvaluationList.reset(this.model.get('preguntas'), { });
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
            }

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') )
                window.initComponent.spinnerTrigger();

            // reload plugins
            if( typeof window.initComponent.chosenTrigger == 'function' && _.has($.fn, 'chosen') )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.select2Trigger == 'function' && _.has($.fn, 'select2') )
                window.initComponent.select2Trigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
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

            // response success or error
            var type = resp.success ? 'success' : 'alert',
                text = resp.success ? 
                    (resp.message !== undefined ? resp.message : '...')
                    : resp.errors;

            if( _.isObject( resp.errors ) ){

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
            };
            _.extend( this.configAlert, config );

             //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function (conf, re, _this) {
                    return function () {
                        if(re.success != undefined) {
                            if( re.success ){
                                window.Misc.showAlertBox( conf );
                            }else{
                                window.Misc.showAlertBox( conf );
                            }
                        }
                    }
                })(this.configAlert, resp, this)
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
        * Event Evaluation Entrepreneurship
        */
        onStore: function (e) {
            e.preventDefault();
            var _this = this;
            var data = window.Misc.formToJson( e.target );

            data.codigo_evaluacion_emprendimiento = this.model.get('codigo_evaluacion_emprendimiento');
            data.seg_codigo_usuario = this.model.get('seg_codigo_usuario');
            data.codigo_convocatoria = this.model.get('codigo_convocatoria');

            this.model.save( data, {patch: true, wait:true} );
        }
   });

})(jQuery, this, this.document);
