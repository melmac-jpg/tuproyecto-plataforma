/**
* Class GroupView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.GroupView = Backbone.View.extend({

        el: '#group-content',
        template: _.template( ($('#group-detail-tpl').html() || '') ),
        templateTopDetail: _.template( ($('#info-basic-group-tpl').html() || '') ),
        templateLocation: _.template( ($('#info-location-group-tpl').html() || '') ),
        templateTag: _.template( ($('#info-tag-group-tpl').html() || '') ),
        templateVideo: _.template( ($('#info-video-group-tpl').html() || '') ),
        templateSummary: _.template( ($('#info-summary-group-tpl').html() || '') ),
        templateDescription: _.template( ($('#info-description-group-tpl').html() || '') ),
        templateSocials: _.template( ($('#info-socials-group-tpl').html() || '') ),
        events: {
            'click .program-shared-list .show-user-likes': 'onShowUserLikes',
            'click .get-basic-group': 'onGetBasic',
            'click .link-edit-project': 'onShowEditProject',
            'click .get-members-group': 'onGetMembers',
            'click .get-discussion-group': 'onGetDiscussion',
        },    
        parameters: {
            tab: 'basico'
        },
        isDefault: true,

        /**
        * Constructor Method
        */
        initialize : function(opts) {
            // extends parameters
            if( opts.parameters !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);


            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            //Init Attribute
            this.likeList = new app.LikeList();

            this.discussionProjectList = new app.DiscussionProjectList();
            this.interestsList = new app.ProjectInterestsList();
            this.projectTeamList = new app.ProjectTeamList();

            this.$modalBase = $('#modal-base-tp');

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render();

                _this.trigger('afterRender');

                return _this;
            });

            // Events Listener
            this.listenTo( this.model, 'change:id_proyecto' , this.render );
            this.listenTo( this.model, 'change:nombre_proyecto', this.renderInfoBasic );
            this.listenTo( this.model, 'change:codigo_ciudad change:codigo_categoria_proyecto', this.renderInfoLocation );
            this.listenTo( this.model, 'change:tags', this.renderInfoTag );
            this.listenTo( this.model, 'change:video_proyecto', this.renderInfovideo );
            this.listenTo( this.model, 'change:descripcion_proyecto', this.renderInfoDescription );
            this.listenTo( this.model, 'change:resumen_proyecto', this.renderInfoSummary );
            this.listenTo( this.model, 'change:facebook_proyecto change:twitter_proyecto change:linkedin_proyecto', this.renderInfoSocials );
            // this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );

            // Events Listener custome
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
            $( window ).off("scroll");
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();
            attributes.tab = this.parameters.tab;
            this.$el.html( this.template(attributes) );

            // Initialize attributes
            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');
            this.$buttonsActions = this.$('#buttons-project-privacy-action');
            this.$buttonsJoinActions = this.$('#buttons-group-join-action');
            this.$wrapperTeamGroup = this.$('#group-members');


            // overwrite model id attribute
            if( this.model.changed.id_proyecto !== undefined ) {

                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_proyecto';
                this.model.set( {'codigo_proyecto': this.model.get('codigo_proyecto')}, {'silent':true} );
                
                // reference to views
                this.referenceViews();
                this.renderInfoBasic();
                this.renderInfovideo();
                this.renderInfoSocials();

            } 
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function () {
            //
        },

        /**
        * Fires before of run render function
        */
        afterRender: function () {

            this.ready();
        },

        /**
        * fires libraries js
        */
        ready: function () {

            var _this = this;

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('dropdown', 'reflow');
            }

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
            } 

            // reload plugins
            if( typeof(window.initComponent.spinnerTrigger) == 'function' && _.has($.fn, 'spinner') ){
                window.initComponent.spinnerTrigger();
            }

        },

        /**
        * reference to views
        */
        referenceViews: function () {

            var _this = this,
                typeApply = this.model.get('orientacion_clase_espacio'),
                stuffToDo = {
                    '1' : function() { 
                        
                        _this.groupProjectModel = new app.GroupProjectModel();

                        _this.groupProjectModel.set({'codigo_proyecto': _this.model.get('codigo_proyecto'), 'statejoin' : _this.model.get('statejoin') }); 

                        // Instance of Buttons Actions Join Group
                        _this.buttonsJoinGroup = new app.GroupButtonActionsView({
                            el: _this.$buttonsJoinActions,
                            model: _this.groupProjectModel,
                            parameters: {
                                'codigo_proyecto': _this.model.get('codigo_proyecto'),
                                'statejoin': _this.model.get('statejoin'),
                                'url_proyecto': _this.model.get('url_proyecto'),
                                'orientacion_clase_espacio': _this.model.get('orientacion_clase_espacio'),
                                'nombre_categoria_clase_espacio':  _this.model.get('nombre_categoria_clase_espacio'),
                                'wrapperTeamGroup': _this.$wrapperTeamGroup,
                                'projectTeamList': _this.projectTeamList
                            }
                        });
                    },
                    '2' : function() {
                       // 
                    },

                    'default' : function() {
                    }
                };

            if (stuffToDo[typeApply]) {
                stuffToDo[typeApply]();
            } else {
                stuffToDo['default'](); 
            }

            // Instance edit project view
            this.editGroup = new app.EditGroup({
                el: this.$el,
                model: this.model,
                parameters: {
                    'interests': this.interestsList,
                    'project': this.model.get('id_proyecto')
                }
            });

            if( this.editGroup )
                this.editGroup.render();

            // Instance of Buttons Actions Group
            this.buttonsPrivacyProject = new app.ProjectPrivacyActionsView({
                el: this.$buttonsActions,
                model: this.model,
                parameters: {
                    'model': ''
                }
            });

            this.discussionProjectListView = new app.DiscussionProjectListView( {
                    collection: this.discussionProjectList,
                    parameters: {
                        'project': this.model.get('url_proyecto')
                    }

            } );

            // Interests
            this.interestsList.fetch({
                data: {codigo_proyecto: this.model.get('codigo_proyecto')},
                reset: true
            });

            
            this.groupTeamListView = new app.GroupTeamListView( {
                    el: this.$wrapperTeamGroup,
                    collection: this.projectTeamList,
                    parameters: {
                        dataFilter: {
                            type: 'project',
                            'codigo_proyecto': this.model.get('codigo_proyecto')
                        }
                   } 
            } );

            // to check project tabs
            if( this.parameters.tab.length ){
                this.stuffTab( this.parameters.tab );
            }


            // likes
            this.likeLinkView = new window.app.LikeView({
                el: this.$likeLink,
                collection: this.likeList,
                attributes: {
                    'data-srcparams': this.model.get('srcparams')
                }
            });

            this.likeLinkView.$countLikes = this.$countLikes;

        },

        stuffTab: function ( tab ) {
            var _this = this,
                stuffTab = {
                    'basico' : function() {
                        _this.onGetBasic();
                    },
                    'integrantes' : function() {
                        _this.onGetMembers();
                    },
                    'discusiones' : function() {
                        _this.onGetDiscussion();
                    },
                    'default': function () {
                        _this.onGetBasic();
                    }
                };

            if (stuffTab[tab]) {
                stuffTab[tab]();
                this.isDefault = false;

            } else {
                stuffTab['default']();
                this.isDefault = true;
            }
        },

        onGetBasic: function (e) {

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('grupo.grupo.tab', {grupo: this.model.get('url_proyecto'), tab: 'basico'}), {trigger: false} );
            }

            this.parameters.tab = 'basico';
        },

        onGetMembers: function (e) {

            // Render team group list view
            this.groupTeamListView.render();
            this.groupTeamListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('grupo.grupo.tab', {grupo: this.model.get('url_proyecto'), tab: 'integrantes'}), {trigger: false} );
            }

            this.parameters.tab = 'integrantes';
        },

        onGetDiscussion: function (e) {

            // Render discussion group list view
            this.discussionProjectListView.render();
            this.discussionProjectListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('grupo.grupo.tab', {grupo: this.model.get('url_proyecto'), tab: 'discusiones'}), {trigger: false} );
            }

            this.parameters.tab = 'discusiones';
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
             window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( model, resp, opts ) {

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            }); 
        },

        /**
        * show form edit project
        */
        onShowEditProject: function (e) {
            e.preventDefault();

            var clase = this.model.get('codigo_clase_emprendimiento');
           
             switch (clase) {
                case window._tp.getClassEntrepreneurship['idea']:
                    //Init Attributes Idea
                    this.ideaEditView = app.AppRouter.ideaEditView;

                    this.ideaEditView.model.set(this.model.toJSON(), {silent:true});
                    this.ideaEditView.render();
                break;
                case window._tp.getClassEntrepreneurship['entrepreneurship']:
                     //Init Attributes Entrepreneurship
                    this.projectEditView = app.AppRouter.projectEditView;          

                    this.projectEditView.model.set(this.model.toJSON(), {silent:true});
                    this.projectEditView.render();
                break;
                case window._tp.getClassEntrepreneurship['group']:
                     //Init Attributes Group;
                    this.groupEditView = app.AppRouter.groupEditView;          

                    this.groupEditView.model.set(this.model.toJSON(), {silent:true});
                    this.groupEditView.render();
                break;
                case window._tp.getClassEntrepreneurship['company']:
                     //Init Attributes Company
                    this.companyEditView = app.AppRouter.companyEditView;
                    this.companyEditView.model.set(this.model.toJSON(), {silent:true});
                    this.companyEditView.render();
                break;
            }
        },

        /**
        * show user likes
        */
        onShowUserLikes: function (e) {
            e.preventDefault();

            // to render view user likes
            this.viewUserLikes = new window.app.UserLikesListView({
                attributes: {
                    'data-srcparams': this.model.get('srcparams')
                }
            });
            this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            this.$modalBase.foundation('reveal','open');
        },

        /**
        * render info basic
        */
        renderInfoBasic: function (model, value, opts) {

            this.$('#group-name-container').html( this.templateTopDetail(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info Location
        */
        renderInfoLocation: function (model, value, opts) {

            this.$('#group-location-container').html( this.templateLocation(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info tag
        */
        renderInfoTag: function (model, value, opts) {

            this.$('#group-tag-container').html( this.templateTag(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info video
        */
        renderInfovideo: function (model, value, opts) {
            
            this.$('#group-video-container').html( this.templateVideo(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info description
        */
        renderInfoDescription: function (model, value, opts) {

            this.$('#group-description-container').html( this.templateDescription(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info summary
        */
        renderInfoSummary: function (model, value, opts) {

            this.$('#group-summary-container').html( this.templateSummary(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info socials
        */
        renderInfoSocials: function (model, value, opts) {

            this.$('#group-socials-container').html( this.templateSocials(this.model.toJSON()) );
            this.ready();
        }
   });

})(jQuery, this, this.document);
