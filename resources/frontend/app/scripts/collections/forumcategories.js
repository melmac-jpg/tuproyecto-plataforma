/**
* Class ForumCategoryList of Backbone Collection
* @author TuProyecto || Desarrollador : Robinson Perdomo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumCategoryList = Backbone.Collection.extend({

        url: function() {
            return window.Misc.urlFull( Route.route('foro.categoria.index') );
        },
        model: app.ForumCategoryModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
