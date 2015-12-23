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
            'texto_discucion': '',
            'fecha_discucion_usuario': '',
            'hora_discucion_usuario': '',
            'emisor': false,
            'receptor': false,
            'nombre_usuario_emisor': '',
            'primer_apellido_emisor': '',
            'segundo_apellido_emisor': '',
            'imagen_usuario_emisor': '',
            'nickname_usuario_emisor': '',
            'profesion_usuario_emisor': '',
            'nombre_ciudad_emisor': '',
            'nombre_pais_emisor': '',
            'rol_emisor': '',
            'nombre_usuario_receptor': '',
            'primer_apellido_receptor': '',
            'segundo_apellido_receptor': '',
            'imagen_usuario_receptor': '',
            'nickname_usuario_receptor': '',
            'profesion_usuario_receptor': '',
            'nombre_ciudad_receptor': '',
            'nombre_pais_receptor': '',
            'rol_receptor': ''
        }
    });

})(this, this.document);
