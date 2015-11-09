/**
* Class FinancingFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.FinancingFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#financing-formproject-tpl').html() || '') ),
        formCreate: '#form-project-financing'
        // events: {
        //     'submit #form-project-stages': 'onStore'
        // },

        // /**
        // * Constructor Method
        // */
        // initialize: function () {
        //     //Initialize Attributes

        //     //Events Listener
        // },

        /*
        * Render View Element
        */
    });
    
})(jQuery, this, this.document);