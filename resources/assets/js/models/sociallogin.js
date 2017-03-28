/**
* Class SocialLoginmodel of Backbone Model
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.SocialLoginModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('auth.social') );
        },
        idAttribute: 'codigo_credencial',
        defaults: {
            'credencial': '',
            'correo_electronico': '',
            'tipo_credencial': '',
            'nombre_usuario': '',
            'primer_apellido_persona': '',
            'biografia_usuario': '',
            'imagen_usuario': ''
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
            //
        }
    });

})(this, this.document);
