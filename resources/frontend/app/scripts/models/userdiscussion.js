/**
* Class UserDiscussionModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.UserDiscussionModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('usuario.discusion.index') );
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
            'fecha_discucion_usuario': '',
            'hora_discucion_usuario': '',
            'asunto_discusion': '',
            'profesion_usuario': '',
            'nombre_ciudad': '',
            'nombre_pais': '',
            'rol_usuario_institucion': '',
            'srcparams': ''
        }
    });

})(this, this.document);