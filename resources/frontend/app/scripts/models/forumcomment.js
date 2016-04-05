/**
* Class ForumCommentModel of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumCommentModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('foro.respuesta.index') );
        },
        idAttribute: 'codigo_respuesta_foro',
        defaults: {
            'codigo_foro': 0,
            'texto_respuesta_foro': '',
            'fecha_respuesta_foro': '',
            'nombre_usuario': '',
            'nickname': '',
            'nickname_usuario': '',
            'ciudad_usuario': '',
            'comentarios_usuario': 0,
            'nombre_institucion': '',
            'imagen_usuario': '',
            'background_body': null,
            'contador_like': 0,
            'srcparams': '',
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
            if( ! attrs.texto_respuesta_foro.length ){
                err.message = "No hay un comentario";
                return err;
            }
        }
    });

})(this, this.document);
