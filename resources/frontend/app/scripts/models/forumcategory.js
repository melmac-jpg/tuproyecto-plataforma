/**
* Class ForumCategoryModel of Backbone Model
* @author TuProyecto || Desarrollador : Robinson Perdomo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function (window, document, undefined) {

    app.ForumCategoryModel = Backbone.Model.extend({

        urlRoot: function () {
           return window.Misc.urlFull( Route.route('foro.categoria.index') );
        },
        idAttribute: 'codigo_categoria_foro',
        defaults: {
            'nombre_categoria_foro': '',
            'url_categoria_foro': '',
            'posts_num': 0,
            'posts': [], 
            'url_profile': ''
        },

        /**
        * Constructor Method
        */
        initialize: function(attrs, opts){
        }
    });

})(this, this.document);
