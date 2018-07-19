/**
* Class MentoringQuestionItemView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MentoringQuestionItemView = Backbone.View.extend({

        tagName: 'tr',
        template: _.template( ($('#mentoring-question-tpl').html() || '') ),
        events: {
            'click .tp_link-title': 'onValidateTitle'
        },
        parameters: {
            //
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){

            //Init Attributes
            if( opts !== undefined && _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            if( _.has($.fn, 'foundation') ){
                $(document).foundation('dropdown', 'reflow');
            }

            return this;
        },

        onValidateTitle: function (e) {
            e.preventDefault();

            if(this.model.get('codigo_estado') != window._tp.getState['pending']){
                app.AppRouter.navigate( Route.route('mentoria.preguntas.show', {'preguntas': this.model.get('url_asesoria') }), {trigger: true} );
            }else{
                var conf = {
                    text: 'La solicitud de asesoría no se ha aprobado.',
                    type: 'alert'
                };
                confAlert = $.extend({}, this.configAlert, conf);
                window.Misc.showAlertBox( confAlert );
            }
        }

    });

})(jQuery, this, this.document);
