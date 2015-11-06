/**
* Class ForumThemeView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ForumThemeView = Backbone.View.extend({

        tagName: 'tr',
        template: _.template( ($('#forum-theme-result').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            // Init Attributes
            
            // Events Listener
            this.listenTo( this.model, "change", this.render );
            this.listenTo( this.model, 'destroy', this.remove );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) )
                    .fadeIn('normal');
                    
            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){
            this.$el.fadeOut('normal', function (){
                this.$el.remove();
            });
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        }
   });

})(jQuery, this, this.document);
