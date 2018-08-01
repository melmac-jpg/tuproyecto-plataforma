/**
* Class UserEventView extends of Backbone View
* @author TuProyecto || Desarrollador : @dortegon
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserEventView = Backbone.View.extend({

        template: _.template( ($('#participate-event-tpl').html() || '') ),
        templateRemove: _.template( ($('#registered-event-tpl').html() || '') ),
        events: {
            'click #button-participate-event': 'onRegisterToEvent',
            'click #button-remove-participate-event': 'onRemoveRegisterToEvent'
        },
        parameters: {
            data: {}
        },

        /**
        * Constructor Method
        */
        initialize: function(opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            if ( opts !== undefined && _.isObject(opts.parameters) ) {
                this.parameters = $.extend({},this.parameters, opts.parameters);
            };

            var _this = this;

			this.render = _.wrap(this.render, function(render) {

				_this.trigger('beforeRender');

				render();

				_this.trigger('afterRender');

				return _this;
			});

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
			this.on( 'beforeRender', this.beforeRender );
			this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function () {
console.log('vuelve y entra');

            var attributes = this.model.toJSON();

            if(this.model.get('register')){
                this.$el.html( this.templateRemove(attributes) );
            }else {
                this.$el.html( this.template(attributes) );
            }

            return this;
        },

        /**
		* Fires before of run render function
		*/
		beforeRender: function () {
			//
		},

		/**
		* Fires before of run render function
		*/
		afterRender: function () {
            //
		},

        /**
		* fires libraries js
		*/
		ready: function () {
			//
		},

        // Resiter to event
        onRegisterToEvent: function (e) {
            e.preventDefault();

            var _this = this,
                data = {
                    codigo_evento: this.parameters.data['codigo_evento']
                };

            this.acceptSendConfirm = new app.ConfirmWindow({
                model: _this.model,
                parameters: {
                    template: _.template($("#modal-participate-event-tpl").html() || ""),
                    titleConfirm: "¡Participar!",
                    onConfirm: function () {

                        _this.model.save(data, {patch: true, wait:true});
                    }
                }
            });

            this.acceptSendConfirm.render();
        },

        /**
        * Remove element
        */
        onRemoveRegisterToEvent: function (e) {
            e.preventDefault();

            this.model.destroy({
                'processData': true,
                wait: true,
                // data: { '_token': $('meta[name="csrf-token"]').attr('content'), codigo_usuario: this.parameters['codigo_usuario'] }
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
                'direct': false
            });
        }
    });

})(jQuery, this, this.document);
