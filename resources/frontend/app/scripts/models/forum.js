/**
* Class ForumModel of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('foro.index') );
        },
        idAttribute: 'codigo_foro',
        defaults: {
            'titulo_foro': '',
            'descripcion_foro': '',
            'codigo_categoria_foro': 0,
            'nombre_categoria_foro': 0,
            'tags_foro': '',
            'tags': '',
            'url_foro': '',
            'url_categoria_foro': '',
            'nombre_usuario': '',
            'nickname': '',
            'nickname_usuario': '',
            'nombre_institucion': '',
            'imagen_usuario': '',
            'ciudad_usuario': '',
            'time_ago': null,
            'background_body': null,
            'contador_comentario': 0,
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
            // console.log( attrs );
        }
    });

})(this, this.document);
