/**
* Class ProjectTeamList of Backbone Collection
* @author TuProyecto || Desarrolladora : @xidnykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ProjectTeamList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('proyecto.equipo.index') );
        },
        model: app.ProjectTeamModel,
        /**
        * Constructor Method
        */
        initialize : function(){
            //
        }
   });

})(this, this.document);
