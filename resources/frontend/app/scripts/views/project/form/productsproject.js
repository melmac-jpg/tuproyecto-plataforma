/**
* Class ProductsFormProjectView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.ProductsFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#products-formproject-tpl').html() || '') ),
        events: {
            // 
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');
            _.extend(this.parameters, opts.parameters);

            //Initialize Attributes
            this.projectProductsList = new app.ProjectProductList();
            this.$carouselForm = this.parameters['carousel-form'];

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            //Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$productsList = this.$('#content-product-project');

            // Instance project products list
            this.productListView = new app.ProductProjectListView({
                el: this.$productsList,
                collection: this.projectProductsList,
                parameters: {
                    'modal-form': this.parameters['modal-form'],
                    'carousel-form': this.parameters['carousel-form'],
                    'project': this.model.get('codigo_proyecto')
                }
            });
            this.productListView.productProjectView = this;
            this.productListView.render();
            // Fetch data
            this.projectProductsList.getFirstPage( {reset: true, data: { 'project': this.model.get('id_proyecto'),
                                'type': 'project', 'srcparams-user': this.model.get('codigo_usuario') } } );
        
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
        * fires libraries js and functions
        */
        ready: function  () {

            // trigger libraries

            // trigger functions
            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        }
    });

})(jQuery, this, this.document);
