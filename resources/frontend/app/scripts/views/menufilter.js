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
        templateLearn: _.template( ($('#learn-sidemenu-filter-tpl').html() || '') ),
        templateBlog: _.template( ($('#blog-sidemenu-filter-tpl').html() || '') ),
        templateSearch: _.template( ($('#search-sidemenu-filter-tpl').html() || '') ),
        templatePrograms: _.template( ($('#programs-sidemenu-filter-tpl').html() || '') ),
        templateProjects: _.template( ($('#project-sidemenu-filter-tpl').html() || '') ),
        templateGroups: _.template( ($('#group-sidemenu-filter-tpl').html() || '') ),
        events: {
           //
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

            if( /^aprende\//.test(this.parameters['section']) ){
                section = 'aprende';
            }else if( /^blog\//.test(this.parameters['section']) ) {
                section = 'blog';
            }else{
                section = this.parameters['section'];
            }

            this.switchSection( section );

            // fires plugins
            if( _.has($.fn, 'sticky') && typeof window.initComponent.configSticky == 'function' )
                window.initComponent.configSticky();

            if( _.has($.fn, 'perfectScrollbar') && typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();

            return this;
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
                'aprende': function () {
                    _this.switchAction('aprende');
                },
                'blog': function () {
                    _this.switchAction('blog');
                },
                'search': function () {
                    _this.switchAction('search');
                },
                'convocatoria': function () {
                    _this.switchAction('convocatoria');
                },
                'proyecto': function () {
                    _this.switchAction('proyecto');
                },
                'grupo': function () {
                    _this.switchAction('grupo');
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
                'aprende' : function(){

                    var attributes = {
                        type : _.isString(_this.parameters.params[0]) ? _this.parameters.params[0] : 'cursos',
                        category: _.isString(_this.parameters.params[1]) ? _this.parameters.params[1] : ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);

                    _this.$el.html( _this.templateLearn(attributes) );

                },
                'blog': function () {

                    var attributes = {
                        category: _.isString(_this.parameters.params[0]) ? _this.parameters.params[0] : '',
                        article: _.isString(_this.parameters.params[1]) ? _this.parameters.params[1] : ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);

                    _this.$el.html( _this.templateBlog(attributes) );
                },
                'search': function () {
                    var attributes = {
                        search: '',
                        type: ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);

                    _this.$el.html( _this.templateSearch(attributes) );
                },
                'convocatoria': function () {
                    var attributes = {
                        type: '',
                        category: ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);

                    _this.$el.html( _this.templatePrograms(attributes) );
                },
                'proyecto' : function() {
                    var attributes = {
                        type : '',
                        category: '',
                        grade: '',
                        dataFilter: ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);
                    _this.$el.html( _this.templateProjects(attributes) );
                },
                'grupo' : function() {
                    var attributes = {
                        type : '',
                        category: '',
                        grade: '',
                        dataFilter: ''
                    };

                    _.extend(attributes, _this.parameters.dataFilter);
                    _this.$el.html( _this.templateGroups(attributes) );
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
