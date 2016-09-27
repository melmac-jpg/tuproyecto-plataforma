/**
* Class ProjectEvaluationModel extends of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/


//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

     app.ProjectEvaluationModel = app.ProjectModel.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('evaluacion.index') );
        },
        idAttribute: 'seg_codigo_usuario',
        defaults: {
            'codigo_usuario': 0,
            'fecha_asignacion_jurado': '',
            'imagen_usuario': ''
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
            //
        },

        /**
        * validate attributes model in the change
        * @param Object. modified attributes model
        */
        validate: function (attrs) {
            // var err = new Error();
            // err.message = "Complete los campos obligatorios";

            // if( !attrs.resumen_proyecto.length || attrs.codigo_categoria_proyecto < 1 ){
            //     return err;
            // }
        }
    });

})(this, this.document);
