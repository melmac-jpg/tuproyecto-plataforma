/**
* Class StepChannelsView extends of Backbone View
* @author TuProyecto || Desarrolladora : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.StepChannelsView = Backbone.View.extend({

        el: '#general-user-info',
        events: {
            //
        },
        parameters: {
           //
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            console.log( 'initialize StepChannelsView' );
        }
   });

})(jQuery, this, this.document);
