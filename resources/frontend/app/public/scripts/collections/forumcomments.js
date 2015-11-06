/**
* Class ForumCommentsList of Backbone Collection
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumCommentsList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('foro.respuesta.index') );
        },
        model: app.ForumCommentModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
