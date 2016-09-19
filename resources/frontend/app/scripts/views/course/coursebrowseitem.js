/**
* Class CourseBrowseItemView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CourseBrowseItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#browse-course-item-tpl').html() || '') ),
        events: {
        },
        parameters: {
            // 
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){

        	// Extend options parameters
            if( _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            //Init Attributes

            // Events Listener
            this.listenTo( this.model, "change", this.render ); 
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            attributes.type = this.parameters['type'];
            this.$el.html( this.template(attributes) );

            return this;
        }
    });

})(jQuery, this, this.document);
