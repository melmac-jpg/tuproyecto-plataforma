/**
* Class ConfirmRemoveProjectView extends of Backbone View
* @author TuProyecto || Desarrolladora : @cindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ConfirmRemoveProjectView = Backbone.View.extend({

        el: '#modal-base-confirm-tp',
        template: _.template( ($('#project-confirm-remove-tpl').html() || '') ),
        parameters: {
        	'titleConfirm': ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {	
        	// extends attributtes
        	_.extend( this.parameters, opts.parameters );

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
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
        * Project Close Confirm
        */
        onConfirm: function (e) {

            e.preventDefault();
            this.$el.foundation('reveal', 'close');
            this.model.destroy({
                processData: true,
                wait: true,
                data: { '_token': $('meta[name="csrf-token"]').attr('content'), 'codigo_usuario': this.parameters['codigo_usuario']},
                success: function(model, resp) {

                     // response success or error
                    var type = resp.success ? 'success' : 'alert',
                        text = resp.success ?
                            (resp.message !== undefined ? resp.message : '...')
                            : resp.errors;

                    if( _.isObject( resp.errors ) ){

                        var listError = '<ul>';

                        $.each(resp.errors, function(field, item) {
                             listError += '<li>'+ item[0] +'</li>';
                        });
                        listError += '</ul>';

                        text = listError;
                    }

                    var config = {
                        'text': text,
                        'type': type
                    };
                    _.extend( this.configAlert, config );

                    if( resp.success ){
                        // Redirect to List Content Owner Entity
                        window.location = window.Misc.urlFull( Route.route('proyecto.index')+'?v=list&type=owner');
                    }else{
                        window.Misc.showAlertBox( this.configAlert );
                    }
                }
            });
        }
   });

})(jQuery, this, this.document);
