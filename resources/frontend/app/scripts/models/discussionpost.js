/**
* Class DiscussionPostModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.DiscussionPostModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('aprende.curso.discusion.index') );
        },
        idAttribute: 'codigo_discucion',
        defaults: {
            'codigo_estado': 0,
            'codigo_usuario': 0,
            'texto_discucion': '',
            'contador_comentarios_discucion': 0,
            'like_discucion': 0,
            'nickname_usuario': '',
            'imagen_usuario': '',
            'nombre_usuario': '',
            'time_ago': '',
            'srcparams': '',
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