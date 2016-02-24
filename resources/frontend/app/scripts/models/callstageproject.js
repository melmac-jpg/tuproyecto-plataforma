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
        idAttribute: 'codigo_proyecto',
        defaults: {
            'imagen_proyecto': '',        
            'nombre_proyecto': '',        
            'url_proyecto': '',  
            'nombre_clase_emprendimiento': '',
            'codigo_convocatoria': '',      
            'nickname_usuario': ''        
        },

        /**
        * Constructor Method
        */
        initialize: function(attrs, opts){
            
        }
    });

})(this, this.document);
