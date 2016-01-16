/**
* Class BasesMarketPlaceView extends of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BasePurchaseView = Backbone.View.extend({

        el: '#marketplace-content',
        template: _.template( ($('#marketplace-base-purchase-tpl').html() || '') ),
        events: {
        },
        parameters: {
        },

        /**
        * Constructor Method
        */
        initialize: function ( opts ) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            // Init Attributes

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
        },

        /*
        * Render View Element
        */
        render: function () {
            // Initialize Attributes
            var attributes = {};
            attributes.tab = this.parameters.tab;
            attributes.purchase = this.parameters.purchase;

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

            // get section
            this.stuffTab( this.parameters.tab );
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                $(document).foundation('tab', 'reflow');
            }
        },

        /**
        * switch tabs mentoring
        */
        stuffTab: function ( tab ) {
            console.log(tab)
      	
            // action = (action = '');

            var _this = this,
                stuffTab = {
                    'browse' : function() {
                        _.each(['trending','browse'], function (value, index) {
                            _this.stuffAction(value);
                        });
                    },

                    'createSeller': function () {
                        _.each(['trending','browse','createSeller'], function (value, index) {
                            _this.stuffAction(value);
                        });
                    },

                    'createProduct': function () {
                        _.each(['createProduct'], function (value, index) {
                            _this.stuffAction(value);
                        });
                    },

                    'myBuys': function () {
                        _.each(['myBuys'], function (value, index) {
                            _this.stuffAction(value);
                        });
                    },

                    'default': function () {
                        _.each(['trending','browse'], function (value, index) {
                            _this.stuffAction(value);
                        });
                    }
                };

            // if (stuffTab[tab]) {
            //     stuffTab[tab]();
            // } else {
            //     stuffTab['default']();
            // }

            // runs actions
            // if( action.length ){
            //      if( _.isArray(action) ) {
            //         _.each(action, function (value, index) {
            //             _this.stuffAction(value);
            //         });
            //     }else {
            //         this.stuffAction(action);
            //     }
            // }
      	}
    });

})(jQuery, this, this.document);
