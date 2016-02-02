/**
* Class MenuFilterView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MenuFilterView = Backbone.View.extend({

    	el: '#side-menu-filter',
        templateMarketplace: _.template( ($('#marketplace-sidemenu-filter-tpl').html() || '') ),
        events: {
           'change .check-filter': 'onChecked',
        },
        parameters: {
        	section: '',
        	dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

	    	// extends parameters
	        if( opts !== undefined && _.isObject(opts.parameters) )
	            this.parameters = $.extend({},this.parameters, opts.parameters);
        },

        /*
        * Render View Element
        */
        render: function(){

            this.switchSection( this.parameters['section'] );

            return this;
        },

        /**
        * change checked option filters
        */
        onChecked: function (e) {

            var $filterclass = e.currentTarget.value;
            this.parameters.dataFilter = { clase: $filterclass }
        },

        /**
        *
        */
        switchSection: function (section) {

        	section || (section = 'default');

        	var _this = this;

        	toSection = {
        		'marketplace': function () {
        			_this.switchAction('marketplace');
        		},
        		'default' : function() {
                    //
                }
        	};

        	if (toSection[section]) {
                toSection[section]();
            } else {
                toSection['default']();
            }
        },

        /**
        *
        */
        switchAction: function (action) {

        	action || (action = 'default');

            var _this = this;

            var toRenderView = {
                'marketplace' : function() {
                	var attributes = {
                        type : '',
                        category: '',
                        class_product: ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);

                    _this.$el.html( _this.templateMarketplace(attributes) );
                },
                'default' : function() {
                    //
                }
            };

            if (toRenderView[action]) {
                toRenderView[action]();
            } else {
                toRenderView['default']();
            }
        }
    });


})(jQuery, this, this.document);
