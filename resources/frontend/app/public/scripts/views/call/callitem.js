/**
* Class CallItemView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CallItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#item-call-list-tpl').html() || '') ),
        events: {
            // 'click .show-user-likes': 'onShowUserLikes',
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            // attributes.viewShow = this.attributes.viewShow;
            
            this.$el.html( this.template(attributes) );

            if( _.has($.fn, 'foundation') )
                $(document).foundation('dropdown', 'reflow');

            return this;
        }
    });

})(jQuery, this, this.document);