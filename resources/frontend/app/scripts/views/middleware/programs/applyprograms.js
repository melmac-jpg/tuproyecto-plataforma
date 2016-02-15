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
            'click .program-tabs': 'onRequirement'
        },
        parameters: {
            'nickname': '',
            'project': ''
        },

        /**
        * Constructor Method
        */
        initialize: function(opts){

            if( opts !== undefined && _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters)
            }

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

            // get section
            // this.stuffTab();
        },

        /**
        * fires libraries js
        */
        ready: function () {
            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
                $(document).foundation('dropdown', 'reflow');
            }
        },

        /**
        * Event show view requirement
        */
        onRequirement: function (e) {

            e.preventDefault();

            var _this = this,
                typeRequirement = e.currentTarget.id,
                stuffTab = {
                    1 : function() {
                       // 
                    },

                    2 : function() {

                        _this.userModel = new app.UserModel();
                        _this.userModel.idAttribute = 'nickname_usuario';
                        _this.userModel.set({'nickname_usuario': _this.parameters['nickname']}, {'silent':true});
                        
                        _this.userModel.fetch();
 
                        var requirementUserProfileView = new app.RequirementUserProfileView({model: _this.userModel});

                        _this.$el.find('#requirement_2').html( requirementUserProfileView.render().el);
                    },

                    3 : function() {

                        // 
                    },

                    4 : function() {

                        _this.projectModel = new app.ProjectModel();
                        _this.projectModel.idAttribute = 'url_proyecto';
                        _this.projectModel.set({'url_proyecto': _this.parameters['project']},{'silent':true});

                        _this.projectModel.fetch();

                        var requirementProjectView = new app.RequirementProjectView({model: _this.projectModel});

                        _this.$el.find('#requirement_4').html( requirementProjectView.render().el);
                    },

                    'default' : function() {
                    }
                };

            if (stuffTab[typeRequirement]) {
                stuffTab[typeRequirement]();
            } else {
                stuffTab['default']();
            }
        }
    });
})(jQuery, this, this.document);
