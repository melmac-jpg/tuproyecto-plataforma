/**
* Class StagesFormProjectView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.StagesFormProjectView = window.app.StepFormBaseView.extend({

        template: _.template( ($('#stages-formproject-tpl').html() || '') ),
        formCreate: '#form-project-stages'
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
    });
    
})(jQuery, this, this.document);