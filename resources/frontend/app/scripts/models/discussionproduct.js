/**
* Class DiscussionProductModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.DiscussionProductModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('marketplace.discusion.index') );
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
            'fecha_discucion_curso': '',
            'hora_discucion_curso': '',
            'srcparams': ''
        }
    });

})(this, this.document);