/**
* Class BusinessFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BusinessFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#businessmodel-formproject-tpl').html() || '') ),
        formCreate: '#form-project-businessmodel',
        events: {
            'submit #form-project-businessmodel': 'onStore',
            'change #chosen-business-model': 'onChangeBusiness'
        },

        parameters: {
            'modal-form': null,
            'carousel-form':null
        },

        /**
        * Constructor Method
        */
        initialize: function (opts) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender'); 

            _.extend(this.parameters, opts.parameters);

            //Initialize Attributes
            this.businessModelView = new window.app.BusinessModelFormView({
                model: this.model,
                parameters: {
                    'modal-form': this.parameters['modal-form'],
                    'carousel-form': this.parameters['carousel-form']
                }
            });
            this.configAlert = {
                'wrapper':  this.parameters['modal-form'],
                'closeTime': 7000,
                'speedOpen': 500,
                'speedClose': 500
            };

            var _this = this; 
            this.render = _.wrap(this.render, function(render) { 
                _this.trigger('beforeRender');

                render(); 

                _this.trigger('afterRender');

                return _this; 
            }); 

            //Events Listener
            this.listenTo( this.model, 'change:codigo_respuesta_modelo_negocio', this.render );
            // this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$formCreate = this.$( this.formCreate );
            this.$wrapperTabs = this.$('.wrapper-tabs-form');
            this.$selectBusiness = this.$('#chosen-business-model');

            this.$wrapperTabs.html( this.businessModelView.render().el );

            // trigger functions
            // this.onChangeBusiness();

            return this.el;
        },

        /**
        * Event for create project
        */
        onStore: function (e) {
            e.preventDefault();

            var data = window.Misc.formToJson( e.target );
            data.codigo_proyecto = this.model.get('codigo_proyecto');

            this.model.save( data, {patch:true, wait:true} );

            this.$formCreate.find(':submit').addClass('disabled');
        },

        /**
        * Event changes business model
        */
        onChangeBusiness: function () {

            var codBusiness = this.$selectBusiness.find('option:selected').val() ;

            this.model.fetch({data:{
                'codigo_proyecto': this.attributes.codigo_proyecto,
                'codigo_modelo_negocio': codBusiness
            }, wait:true});
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                $(document).foundation('tab', 'reflow');
            }
            if( _.has($.fn, 'chosen') ){
                window.initComponent.chosenTrigger();
            }

            // trigger functions
            // window.initComponent.initConfigForm();
        }
    });
    
})(jQuery, this, this.document);