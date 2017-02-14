/**
* Class ProductConfirmOfferView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.ProductConfirmOfferView = Backbone.View.extend({

		el: '#modal-base-confirm-tp',
		template: _.template( ($('#product-confirm-offer-tpl').html() || '') ),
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
			this.offerModel = new app.OfferModel();

			 // Events Listener
            this.listenTo( this.model, 'sync', this.responseServer );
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
		* Product offer Confirm
		*/
		onConfirm: function (e) {

			var _this = this;

			e.preventDefault();
			this.$el.foundation('reveal', 'close');
			this.offerModel.save(this.model, {
				processData: true,
				wait: true,
				data: {'codigo_producto': this.model.get('codigo_producto'), '_token': $('meta[name="csrf-token"]').attr('content'), 'product_offer': this.parameters['product_offer']},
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
					_.extend( _this.configAlert, config );

					if( resp.success ){
						window.Misc.redirect( window.Misc.urlFull(Route.route( 'marketplace.compras.success', {purchase: resp.codigo_compra} )) );
                                return;
					}else{
						window.Misc.showAlertBox( _this.configAlert );
					}
				}
			});
		}
   });

})(jQuery, this, this.document);
