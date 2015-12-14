/**
* Class UserButtonsFriendly extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.UserButtonsFriendlyView = Backbone.View.extend({
        className: 'icons-connect',
        template: _.template( ($('#buttons-friendly-user-tpl').html() || '') ),
        events: {
            'click #network-user': 'onNetworkUser'
        },
        parameters: {

        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            if ( opts !== undefined && _.isObject(opts.parameters) ) {
                _.extend(this.parameters, opts.parameters);
            };
            // Init Attributes

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
                    
            this.model.set({'seg_codigo_usuario': this.parameters['srcparams-user'], 'state_friendship' : this.parameters['state_friendship']});
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();            
            attributes.owner = this.parameters['owner'];

            console.log(attributes)

            this.$el.html( this.template(attributes) );

            return this;
        },

        /**
        * Event for register User Network
        */
        onNetworkUser: function (e) {

            e.preventDefault();

            var data = { 
                'srcparams-user': this.parameters['srcparams-user'], 
                '_token': $('meta[name="csrf-token"]').attr('content') 
            };

            this.model.save( data, {patch: true, wait:true} );
            // $(e.currenTarget).addClass('disabled');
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

            // $(e.currenTarget).removeClass('disabled');

            //complete proccess
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }
    });

})(jQuery, this, this.document);