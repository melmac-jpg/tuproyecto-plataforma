/**
* Class ForumTagCloudModel of Backbone Model
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumTagCloudModel = Backbone.Model.extend({

        urlRoot: function () {
            return window.Misc.urlFull( Route.route('foro.tag.index') );
        },
        
        defaults: {
            'tags': []
        },

        /**
        * Constructor Method
        * @param Object attrs, model attributes
        * @param Object opts, model Options
        */
        initialize: function(attrs, opts){
            //Init attributes
        }
    });

})(this, this.document);
