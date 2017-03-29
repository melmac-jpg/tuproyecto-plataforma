/**
* Class ConfirmRemoveDiscussionView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ConfirmRemoveDiscussionView = Backbone.View.extend({

        el: '#modal-base-confirm-tp',
        template: _.template( ($('#confirm-remove-discussion-tpl').html() || '') ),
        parameters: {
            'titleConfirm': 'Eliminar Mensaje'
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) { 

        if ( opts !== undefined && _.isObject(opts.parameters) ) {
            _.extend(this.parameters, opts.parameters);
        };
            // Init Attributes
        },

        /*
        * Render View Element
        */
        render: function() {
            var attributes = {};
            this.$el.find('.content-modal').html( this.template(attributes) );
            // Change modal title
            this.$el.find('.inner-title-modal').html( this.parameters['titleConfirm'] );
            this.$el.foundation('reveal', 'open');

            // delegate events
            $(this.el).off();
            this.delegateEvents({
                'click .confirm-action': 'onConfirm'
            });

            return this;
        },

        /**
        * Discussion confirm hide
        */
        onConfirm: function (e) {
            e.preventDefault();
            this.$el.foundation('reveal', 'close');
            this.model.destroy({
            	processData: true,
            	wait: true,
            	data: {
            	    'codigo_discucion': this.model.get('codigo_discucion'),
                	'codigo_comentario': this.model.get('codigo_comentario'), 
            		'_token': $('meta[name="csrf-token"]').attr('content') 
            	}
           	});
        }
   });

})(jQuery, this, this.document);