/**
* Class WallCommentModel of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.WallCommentModel = Backbone.Model.extend({

        idAttribute: 'codigo_comentario',
        defaults: {
            'codigo_muro': 0,
            'texto_comentario': '',
            'time_ago': '',
            'imagen_usuario': '',
            'nickname_usuario': '',
            'background_body': '',
            'contador_like': 0,
            'sigla_institucion': '',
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
            // console.log( attrs );
        }
    });

})(this, this.document);
