/**
* Class ConfirmRemoveMentoringView extends of Backbone View
* @author TuProyecto || Desarrollador : @cindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProcessMentor = Backbone.View.extend({

        el: '#prueba',
        template: _.template( ($('#rol-switch-mentoring-tpl').html() || '') ),
        parameters: {
        	'nickname': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {	
        	// extends attributtes
        	_.extend( this.parameters, opts.parameters );

        	// Init Attributes

            this.listenTo( this.model, "change:codigo_usuario", this.render );
        },

        /*
        * Render View Element
        */
        render: function() {
        	this.$el.html(`Prueba de render ${this.parameters.nickname}`);
        }
   });

})(jQuery, this, this.document);
