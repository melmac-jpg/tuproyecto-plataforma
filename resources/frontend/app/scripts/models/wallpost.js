/**
* Class WallPostModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.WallPostModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('muro.index') );
        },
        idAttribute: 'codigo_muro',
        defaults: {
            'texto_muro': '',
            'metadatos_muro': '',
            'time_ago': '',
            'puntos_usuario': 0,
            'medallas_usuario': 0,
            'ranking_usuario': 0,
            'imagen_usuario': '',
            'nickname_usuario': '',
            'nombre_institucion': '',
            'background_body': '',
            'contador_comentario': 0,
            'contador_like': 0,
            'nickname_reference': '',
            'nombre_usuario': '',
            'nombre_reference': '',
            'srcparams': '',
            'owner': false,
            'url_profile': ''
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
            
            // var error = new Error();

            // if( !attrs.texto_muro.length ){
            //     error.message = "campo vació";
            //     return error;
            // }
        }

    });

})(this, this.document);