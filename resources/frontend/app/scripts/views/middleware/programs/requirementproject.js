/**
* Class RequirementProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.RequirementProjectView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#requirement-project').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes

            // Events Listener

        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = {};
            
            this.$el.html( this.template(attributes) );
            return this;
        }
    });

})(jQuery, this, this.document);