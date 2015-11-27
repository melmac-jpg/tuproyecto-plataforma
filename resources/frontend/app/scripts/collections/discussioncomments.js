/**
* Class DiscussionCommentsList of Backbone Collection
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.DiscussionCommentsList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('aprende.curso.discusion.comentario.index') );
        },
        model: app.DiscussionCommentModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
