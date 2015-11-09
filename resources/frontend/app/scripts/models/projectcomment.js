/**
* Class ProjectCommentModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ProjectCommentModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('proyecto.comentario.index') );
        },
        idAttribute: 'codigo_comentario',
        defaults: {
            'codigo_proyecto': 0,
            'texto_comentario': '',
            'fecha_comentario': '',
            'nickname_usuario': '',
            'imagen_usuario': '',
            'nombre_usuario': '',
            'nombre_institucion': '',
            'time_ago': null,
            'background_body': null,
            'contador_like': 0,
            'srcparams': ''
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
            if( ! attrs.texto_comentario.length ){
                err.message = "No hay un comentario.";
                return err;
            }
        }
    });

})(this, this.document);
