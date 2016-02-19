/**
* Class CallStageProjectModel extend of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.CallStageProjectModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('convocatoria.proyecto.index') );
        },
        idAttribute: 'codigo_fase',
        defaults: {
            'codigo_usuario': 0,
            'nombre_usuario': '',
            'primer_apellido_usuario': '',
            'segundo_apellido_usuario': '',
            'imagen_usuario': '',
            'nickname_usuario': '',
            'profesion_usuario': '',
            'nombre_ciudad': '',
            'nombre_pais': '',
            'rol_usuario_institucion': '',
            'contador_inscritos': 0,
            'srcparams': '',
            'state_friendship': '',
            'seg_codigo_usuario': 0
        },

        /**
        * Constructor Method
        */
        initialize: function(attrs, opts){
            
        }
    });

})(this, this.document);
