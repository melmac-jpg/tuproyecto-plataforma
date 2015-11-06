/**
* Class ProjectCommentList extend of Backbone Collection
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ProjectCommentList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('proyecto.comentario.index') );
        },
        model: app.ProjectCommentModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
