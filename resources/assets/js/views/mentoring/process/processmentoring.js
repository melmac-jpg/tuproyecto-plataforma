/**
* Class ConfirmRemoveMentoringView extends of Backbone View
* @author TuProyecto || Desarrollador : @cindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProcessMentoringList = Backbone.View.extend({

        el: '#prueba',
        template: _.template( ($('#rol-switch-mentoring-tpl').html() || '') ),
        parameters: {
        	'titleConfirm': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {	
        	// extends attributtes
        	_.extend( this.parameters, opts.parameters );

        	// Init Attributes
        },

        /*
        * Render View Element
        */
        render: function() {
        	this.$el.html('Prueba de render');
        }
   });

})(jQuery, this, this.document);
