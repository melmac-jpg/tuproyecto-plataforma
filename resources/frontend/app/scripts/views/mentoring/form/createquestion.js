/**
* Class MentoringCreateQuestionView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MentoringCreateQuestionView = Backbone.View.extend({

        el: '#mentoring-questions',
        template: _.template( ($('#mentoring-create-question-tpl').html() || '') ),
        events:{
            'submit #form-create-mentoring': 'onStore'
            // 'click .close-mentoring': 'onClose',
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            this.model = new app.AdviceModel();

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            //Events Listener
            this.listenTo( this.model, 'change:codigo_asesoria', this.fetchOne );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.model, 'request', this.loadSpinner );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = {};

            this.$el.html( this.template(attributes) );

            // Initialize attributes
            this.$formCreate = this.$('#form-create-mentoring');
            this.$tagsMentoring = this.$('#tags_mentoring');
            this.renderTagsPost();

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }

            // trigger functions
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            return this;
        },

        /**
        * fetch category of the foro theme and reload on collection view
        * @param Object forumModel model instance
        * @param Object options object hash
        */
        fetchOne: function (adviceModel, value, options) {

            if (this.model.changed.codigo_asesoria === undefined)
                return;

            app.AppRouter.navigate( Route.route( 'mentoria.{rol?}.preguntas.show', { rol: 'emprendedor', preguntas: this.model.get('url_asesoria') }), {trigger: true});
        },

        /**
        * Event Create Forum Post
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );

            this.model.save( data, {patch:true, wait:true} );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function (model, xhr, opts) {

            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            // response success or error
            var text = resp.success ? 'La pregunta se creo en mentoria.' : resp.errors,
                type = resp.success ? 'success' : 'alert';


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
                'callback': (function (conf, re, $formReset) {
                    return function () {

                        window.Misc.showAlertBox( conf );
                        if( re.success ){

                            $formReset[0].reset()
                            $formReset.find('.chosen-select')
                                      .trigger("chosen:updated");
                        }
                    }
                })(this.configAlert, resp, this.$formCreate)
            });

            //if success response is true, the model is clean
            if( resp.success ) this.model.clear( {silent: true} );
        },

        /**
        * Init Tags Input
        */
        renderTagsPost: function () {

            this.$tagsMentoring.tagsInput({

                'autocomplete_url': document.url + Route.route('tag.index'),
                'autocomplete': { selectFirst:true, width:'300px', autoFill:true },
                'height': 'auto',
                'width': '100%',
                'interactive': true,
                'defaultText': 'Agrege una etiqueta.',
                // 'onAddTag':callback_function,
                // 'onRemoveTag':callback_function,
                // 'onChange' : callback_function,
                'removeWithBackspace' : true,
                'minChars' : 1,
                // 'maxChars' : 0, //if not provided there is no limit,
                'placeholderColor' : '#666666'
            });
        }
   });

})(jQuery, this, this.document);
