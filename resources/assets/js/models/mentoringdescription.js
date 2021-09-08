/**
* Class MentoringDescriptionModel extend of Backbone Model
* @author TuProyecto || Desarrolladora : @
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.MentoringDescriptionModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('mentoria.sesiones.descripcion') );
        },
        idAttribute: 'codigo_mentoria',
        defaults: {
            'codigo_mentoria': 0,
            'description': '',
            'mentor': false,
            'item': 0
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
            //Init attributes
            console.log('en model description')
        },

        /**
        * validate attributes model in the change
        * @param Object. modified attributes model
        */
        validate: function (attrs) {
            // var err = new Error();
            // if( ! attrs.descripcion_tarea_mentoria.length ){
            //     err.message = "No hay descriccion.";
            //     return err;
            // }
        }
    });

})(this, this.document);
