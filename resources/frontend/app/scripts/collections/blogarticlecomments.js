/**
* Class BlogArticleCommentList extend of Backbone Collection
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.BlogArticleCommentList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('blog.comentario.index') );
        },
        model: app.BlogArticleCommentModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
