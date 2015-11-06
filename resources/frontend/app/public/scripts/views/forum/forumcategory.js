/**
* Class ForumCategoryView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumCategoryView = Backbone.View.extend({

        tagName: 'tbody',
        template: _.template( ($('#category-posts').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes           

            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'hide', this.remove );
        },

        /*
        * Render View Element
        */
        render: function(){

            if(this.model.id === undefined)
                return this;

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){
            this.$el.remove();
        }
   });

})(jQuery, this, this.document);
