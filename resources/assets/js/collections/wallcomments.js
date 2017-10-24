/**
* Class WallCommentsList of Backbone Collection
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.WallCommentsList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('comunidad.comentario.index') );
        },
        model: app.WallCommentModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
