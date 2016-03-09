/**
* Class ProjectView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProjectView = Backbone.View.extend({

        el: '#project-content',
        template: _.template( ($('#project-detail-tpl').html() || '') ),
        templateTopDetail: _.template( ($('#info-basic-project-tpl').html() || '') ),
        templateLocation: _.template( ($('#info-location-project-tpl').html() || '') ),
        templateTag: _.template( ($('#info-tag-project-tpl').html() || '') ),
        templateVideo: _.template( ($('#info-video-project-tpl').html() || '') ),
        templateDescription: _.template( ($('#info-description-project-tpl').html() || '') ),
        templateSummary: _.template( ($('#info-summary-project-tpl').html() || '') ),
        templateSocials: _.template( ($('#info-socials-project-tpl').html() || '') ),
        events: {
            'click .program-shared-list .show-user-likes': 'onShowUserLikes',
            'click .get-product-project': 'onGetProduct',
            'click .get-members-project': 'onGetMembers',
            'click .get-discussion-project': 'onGetDiscussion',
            'click .get-program-project': 'onGetProgram',
            'click .link-edit-project': 'onShowEditProject',
            'click .get-basic-project': 'onGetBasic',
            'click .get-documents-project': 'onGetDocument'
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
            this.marketPlaceList = new app.MarketPlaceList();
            this.callList = new app.CallList();
            this.discussionProjectList = new app.DiscussionProjectList();
            this.interestsList = new app.ProjectInterestsList();
            this.projectTeamList = new app.ProjectTeamList();
            this.projectSponsorList = new app.ProjectSponsorList();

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
            this.$wrapperProduct = this.$('#project-product');
            this.$buttonsActions = this.$('#buttons-project-privacy-action');
            this.$wrapperDocuments = this.$('#wrap-documents');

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

            // Instance edit project view
            this.editProject = new app.EditProject({
                el: this.$el,
                model: this.model,
                parameters: {
                    'interests': this.interestsList,
                    'members': this.projectTeamList,
                    'sponsors': this.projectSponsorList,
                    'project': this.model.get('id_proyecto')
                }
            });

            if( this.editProject )
                this.editProject.render();

            // Instance of Buttons Actions Project
            this.buttonsPrivacyProject = new app.ProjectPrivacyActionsView({
                el: this.$buttonsActions,
                model: this.model,
                parameters: {
                    'type_action': ''
                }
            });

            // Instance of Documents of Project
            this.projectEditDocuments = new app.ProjectEditDocuments({
                el: this.$wrapperDocuments,
                model: this.model,
                parameters: {
                    // 
                }
            });

            this.projectProductListView = new app.ProjectProductListView( {
                    el: this.$wrapperProduct,
                    collection: this.marketPlaceList,
                    parameters: {
                        dataFilter: {
                            type: 'project',
                            'project': this.model.get('id_proyecto'),
                            'srcparams-user': this.model.get('codigo_usuario')
                        }
                   } 
            } );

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

            // Members
            this.projectTeamList.fetch({
                data: {codigo_proyecto: this.model.get('codigo_proyecto')},
                reset: true
            });

            // Sponsors
            this.projectSponsorList.fetch({
                data: {codigo_proyecto: this.model.get('codigo_proyecto')},
                reset: true
            });

            // this.projectProgramListView = new app.ProjectProgramListView( {
            //         collection: this.callList,
            //         parameters: {
            //             dataFilter: {}
            //        }

            // } );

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
                    'productos' : function() {
                        _this.onGetProduct();
                    },
                    'discusiones' : function() {
                        _this.onGetDiscussion();
                    },
                    'convocatorias' : function() {
                        _this.onGetProgram();
                    },
                    'documentos' : function() {
                        _this.onGetDocument();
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
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'basico'}), {trigger: false} );
            }

            this.parameters.tab = 'basico';
        },

        onGetMembers: function (e) {

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'integrantes'}), {trigger: false} );
            }

            this.parameters.tab = 'integrantes';
        },

        onGetProduct: function (e) {

            // Render product list view
            this.projectProductListView.render();
            this.projectProductListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'productos'}), {trigger: false} );
            }

            this.parameters.tab = 'productos';
        },

        onGetDiscussion: function (e) {

            // Render discussion product list view
            this.discussionProjectListView.render();
            this.discussionProjectListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'discusiones'}), {trigger: false} );
            }

            this.parameters.tab = 'discusiones';
        },

        onGetProgram: function (e) {

            // Render list program
            this.projectProgramListView.render();
            this.projectProgramListView.trigger('getdata');

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'convocatorias'}), {trigger: false} );
            }
 
            this.parameters.tab = 'convocatorias';
            
        },

        onGetDocument: function (e) {

            // set route
            if(!this.isDefault){
                app.AppRouter.navigate( Route.route('proyecto.proyecto.tab', {proyecto: this.model.get('url_proyecto'), tab: 'documentos'}), {trigger: false} );
            }

            this.parameters.tab = 'documentos';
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

            this.$('#project-name-container').html( this.templateTopDetail(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info Location
        */
        renderInfoLocation: function (model, value, opts) {

            this.$('#project-location-container').html( this.templateLocation(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info tag
        */
        renderInfoTag: function (model, value, opts) {

            this.$('#project-tag-container').html( this.templateTag(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info video
        */
        renderInfovideo: function (model, value, opts) {
            
            this.$('#project-video-container').html( this.templateVideo(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info description
        */
        renderInfoDescription: function (model, value, opts) {

            this.$('#project-description-container').html( this.templateDescription(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info summary
        */
        renderInfoSummary: function (model, value, opts) {

            this.$('#project-summary-container').html( this.templateSummary(this.model.toJSON()) );
            this.ready();
        },

        /**
        * render info socials
        */
        renderInfoSocials: function (model, value, opts) {

            this.$('#project-socials-container').html( this.templateSocials(this.model.toJSON()) );
            this.ready();
        }
   });

})(jQuery, this, this.document);
