/**
* Class MarketPlacePurchaseEvaluationView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlacePurchaseEvaluationView = Backbone.View.extend({

        el: '#marketplace-content',
        template: _.template( ($('#marketplace-purchase-evaluation-tpl').html() || '') ),
        events: {
            'submit #form-create-eval-purchase': 'onStore'
        },

        /**
        * Constructor Method
        */
        initialize : function() {

            //Init Attribute

            this.configAlert = {
            'wrapper': '#main-wrap',
            'closeTime': 6000,
            'speedOpen': 500,
            'speedClose': 500
            };

            this.evaluationPurchaseModel = new app.EvaluationPurchaseModel();
            this.$buttonRegistration = this.$('.register-calification');

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.listenTo( this.evaluationPurchaseModel, 'sync', this.responseServerRegistration );

        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();
            
            this.$el.html( this.template(attributes) );

            return this;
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
        },

        /**
        * Event Items Evaluation Purchase
        */
        onStore: function (e) {
            e.preventDefault();
            var data = window.Misc.formToJson( e.target );
            this.evaluationPurchaseModel.save( data, {patch: true, wait:true} );
        },

        /**
        * response of the server model evaluation purchase
        */
        responseServerRegistration: function ( model, resp, opts ) {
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
            
            this.$buttonRegistration.removeClass('disabled');
            if( resp.success ){
                // Redirect to Content 
                Backbone.history.navigate(this.model.get('part') == 'seller' ? Route.route('marketplace.ventas.index') : Route.route('marketplace.compras.index'), { trigger:true })
            }else{
                window.Misc.showAlertBox( this.configAlert );
            }
        }

   });

})(jQuery, this, this.document);
