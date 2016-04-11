/**
* Class BlogArticleCommentModel extend of Backbone Model
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.BlogArticleCommentModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('blog.comentario.index') );
        },
        idAttribute: 'codigo_comentario',
        defaults: {
            'codigo_contenido': 0,
            'texto_comentario': '',
            'fecha_comentario': '',
            'nickname_usuario': '',
            'imagen_usuario': '',
            'nombre_usuario': '',
            'nombre_institucion': '',
            'time_ago': null,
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
            if( ! attrs.texto_comentario.length ){
                err.message = "No hay un comentario.";
                return err;
            }
        }
    });

})(this, this.document);
