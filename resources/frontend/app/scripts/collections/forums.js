/**
* Class ForumList of Backbone Collection
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumList = Backbone.Collection.extend({

        url: function () {
        	return window.Misc.urlFull( Route.route('foro.index') );
        },
        model: app.ForumModel,

        /**
        * Constructor Method
        */
        initialize : function(){
        }
   });

})(this, this.document);
