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
            'click #button-stop-participating-event': 'onStopParticipatingToEvent'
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

            this.configAlert = {
                'wrapper': '#main-wrap',
                'closeTime': 6000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, 'change:register', this.render );
            this.listenTo( this.model, 'destroy', this.remove );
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

            var attributes = this.model.toJSON();

            if(attributes.register){
                this.$el.html( this.templateRemove() );
            }else {
                this.$el.html( this.template() );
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
        onStopParticipatingToEvent: function (e) {
            e.preventDefault();

            this.model.destroy({
                'processData': true,
                wait: true
            });
        },

        /*
        * Remove View Element
        */
        remove: function(){
            this.$el.html( this.template() );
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

            // response success or error
            var text = resp.success ? resp.message : resp.errors,
                type = resp.success ? 'success' : 'alert';


            if( _.isObject(resp.errors) ){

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
                window.Misc.showAlertBox( this.configAlert );
            }
        }
    });

})(jQuery, this, this.document);
