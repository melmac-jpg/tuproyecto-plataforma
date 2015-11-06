/**
* Class ForumTitleView of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumTitleView = Backbone.View.extend({

        el: '.section-title',
        template: _.template( ($('#forum-title').html() || '') ),

        /**
        * Constructor Method
        */
        initialize : function() {
            this.attributes = { category: undefined };

            this.on('title:category', this.buildTitle);
        },

        /*
        * Render View Element
        */
        render : function(){

            this.$el.html( this.template(this.attributes) );
            return this;
        },

        /**
        * get posts most recent
        */
        buildTitle : function (category) {
            this.attributes.category = category;
            this.render();
        }
    });


})(jQuery, this, this.document);
