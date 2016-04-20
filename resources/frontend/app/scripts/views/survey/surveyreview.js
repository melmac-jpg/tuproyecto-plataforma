/**
* Class SurveyReview extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.SurveyReview = Backbone.View.extend({
        el: '#survey-content',
        template: _.template( ($('#wrapper-main-survey-tpl').html() || '') ),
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
            this.listenTo(this.model, 'request', this.loadSpinner);
            this.listenTo(this.model, 'sync', this.responseServer);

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

            // overwrite model id attribute
            if( this.model.changed.codigo_encuesta !== undefined ) {

                this.model.idAttribute = 'codigo_encuesta';
                this.model.set( {'codigo_encuesta': this.model.get('codigo_encuesta')}, {'silent':true} );

                // redefine the URI
                this.model.returnToUrlRoot();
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
                // this.$formSurvey.foundation('abide');
                // $(document).foundation('tab', 'reflow');
            }

            // reassign plugins
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target ) {

            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            // response success or error
            var text = !resp.success ? resp.errors: resp.message || '',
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
            if( resp.success != undefined ){
                if( !resp.success )
                    window.Misc.showAlertBox( conf );
            }
        }
    });

})(jQuery, this, this.document);
