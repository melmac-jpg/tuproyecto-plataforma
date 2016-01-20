/**
* Class MarketPlacePurchaseActionsView extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlacePurchaseActionsView = Backbone.View.extend({
        className: 'icons-connect',
        template: _.template( ($('#buttons-purchases-tpl').html() || '') ),
        events: {
            'click .cancel-purchase': 'onCancel',
            'click .confirm-purchase': 'onConfirmed',
            'click .evaluation-purchase': 'onEvaluation'
        },
        parameters: {
            // 
        },
        
        /**
        * Constructor Method
        */
        initialize : function(opts) {

            if ( opts !== undefined && _.isObject(opts.parameters) ) {
                this.parameters = $.extend({},this.parameters, opts.parameters);
            };

            // Init Attributes
            this.confirmHide = new app.UserContactConfirmHideView({
                model:this.model,
                parameters: {
                    // 
                } 
            });
        
            this.$modalBase = $('#modal-base-message-tp');

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Render
            this.render();
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();
            // attributes.type_action = this.parameters['type_action'];

            this.$el.html( this.template(attributes) );
            
            if( _.has($.fn, 'foundation') ) {
                $(document).foundation('dropdown', 'reflow');
            }
            
            return this;
        },

        /*
        * Remove View Element
        */
        remove: function(){

            var _this = this;
            this.$el.fadeOut('normal', function (){
                _this.$el.remove();
            });
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        },

        /**
        * Cancel Purchase
        */
        onCancel: function (e) {
            e.preventDefault();

            var data = { 
                'codigo_compra': this.model.get('codigo_compra'),
                'state_purchase': this.model.get('state_purchase'), 
                'cancel_purchase': true, 
                '_token': $('meta[name="csrf-token"]').attr('content') 
            };

            this.model.save( data, {patch: true, wait:true} );
        },

        /**
        * Event for Confirmed Purchase
        */
        onConfirmed: function (e) {

            e.preventDefault();

            var data = { 
                'codigo_compra': this.model.get('codigo_compra'),
                'state_purchase': this.model.get('state_purchase'), 
                'confirmed_purchase': true, 
                '_token': $('meta[name="csrf-token"]').attr('content') 
            };

            this.model.save( data, {patch: true, wait:true} );
        },

        onEvaluation: function(e){

            e.preventDefault();

            app.AppRouter.navigate( Route.route( 'marketplace.compras.evaluacion.create', { purchase: this.model.get('codigo_compra') }), {trigger: true});
        },

        /**
        * hides products user
        */
        onHide: function (e) {
            e.preventDefault();
            this.confirmHide.render();
        }
    });

})(jQuery, this, this.document);