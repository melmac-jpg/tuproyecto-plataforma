/**
* Class DiscussionCommentModel of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.DiscussionCommentModel = Backbone.Model.extend({

        idAttribute: 'codigo_comentario_discucion',
        defaults: {
            'codigo_discucion': 0,
            'codigo_usuario': 0,
            'cor_codigo_comentario_discucion': 0,
            'texto_comentario_discucion': '',
            'clase_comentario_discucion': 0,
            'time_ago': '',
            'imagen_usuario': '',
            'nickname_usuario': '',
            'contador_respuesta_comentario': 0,
            'like_respuesta_comentario': 0,
            'srcparams': '',
            'fecha_comentario_discucion': '',
            'hora_comentario_discucion': ''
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
            // console.log( attrs );
        }
    });

})(this, this.document);
