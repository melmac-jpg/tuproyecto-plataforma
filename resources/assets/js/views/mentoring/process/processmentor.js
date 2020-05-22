/**
* Class ConfirmRemoveMentoringView extends of Backbone View
* @author TuProyecto || Desarrollador : @cindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProcessMentor = Backbone.View.extend({

        el: '#mentoring-content',
        template: _.template( ($('#mentoring-sessions-tpl').html() || '') ),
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

        },

        /*
        * Render View Element
        */
        render: function() {
            
        	this.$el.append(this.template({ nickname: this.parameters.nickname }));
        }
   });

})(jQuery, this, this.document);
