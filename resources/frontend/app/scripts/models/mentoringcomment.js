/**
* Class MentoringCommentModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.MentoringCommentModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('mentoria.preguntas.respuesta.index') );
        },
        idAttribute: 'codigo_retroalimentacion',
        defaults: {
            'codigo_asesoria': 0,
            'retroalimentacion': '',
            'fecha_retroalimentacion': '',
            'hora_retroalimentacion': '',
            'nickname_usuario': '',
            'imagen_usuario': '',
            'nombre_usuario': '',
            'time_ago': null,
            'contador_like': 0,
            'srcparams': '',
            'codigo_usuario': 0,
            'estado_solicitud': 0,
            'user_comment': 0,
            'owner': false,
            'mentor': false,
            'url_profile': ''
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
            //Init attributes
        },

        /**
        * validate attributes model in the change
        * @param Object. modified attributes model
        */
        validate: function (attrs) {
            var err = new Error();
            if( ! attrs.retroalimentacion.length ){
                err.message = "No hay un comentario.";
                return err;
            }
        }
    });

})(this, this.document);
