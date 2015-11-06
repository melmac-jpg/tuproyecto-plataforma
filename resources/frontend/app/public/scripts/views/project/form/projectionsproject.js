/**
* Class ProjectionsFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.ProjectionsFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#projections-formproject-tpl').html() || '') ),
        formCreate: ''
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