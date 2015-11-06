/**
* Class AdditionalFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.AdditionalFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#additional-formproject-tpl').html() || '') ),
        formCreate: '#form-project-additional',

        /**
        * Constructor Method
        */
        // initialize: function () {
            //Initialize Attributes

            //Events Listener
        // },

        /*
        * Render View Element
        */
        render: function () {
            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$formCreate = this.$( this.formCreate );
            return this.el;
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
            }

            if( _.has($.fn, 'chosen') && typeof window.initComponent.chosenTrigger == 'function' )
                window.initComponent.chosenTrigger();

            if( typeof window.initComponent.initConfigForm == 'function' )
                window.initComponent.initConfigForm();
        },
    });
    
})(jQuery, this, this.document);