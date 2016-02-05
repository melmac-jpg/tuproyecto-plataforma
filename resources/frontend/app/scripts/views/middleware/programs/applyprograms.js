/**
* Class ApplyProgramsView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ApplyProgramsView = Backbone.View.extend({

        el: '#calls-content',
        template: _.template( ($('#apply-programs-tpl').html() || '') ),
        events: {
            // 
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');
            //Init Attributes
            
            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();
 
                _this.trigger('afterRender');

                return _this;
            });

            // Events Listeners
            this.on('beforeRender', this.beforeRender);
            this.on('afterRender', this.afterRender);

            return this.render();    
        },

        /*
        * Render View Element
        */
        render: function(){

        	var attributes = {};
            this.$el.html( this.template(attributes) );

           
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {
            // code goes here
        },

        /**
        * Fires before of run render function
        */
        afterRender: function() {

            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {

            console.log( 'entro' );
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                $(document).foundation('tab', 'reflow');
            }
        }
    });
})(jQuery, this, this.document);
