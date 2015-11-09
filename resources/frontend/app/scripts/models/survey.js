/**
* Class SurveyModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.SurveyModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('usuario.encuestas') );
        },
        idAttribute: 'codigo_encuesta',
        defaults: {
            'nombre_encuesta': '',
            'fecha_encuesta': '',
            'nombre_estado': '',
            'icono_orientacion_encuesta': '',
            'reference_encuesta': '',
            'redirect': ''
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model options
        */
        initialize: function(attrs, opts){
            //Init attributes

            //Events Listener
        },

        /**
        * validate attributes model in the change
        * @param Object attrs. modified attributes model
        */
        validate: function (attrs) {
        }

    });

})(this, this.document);
