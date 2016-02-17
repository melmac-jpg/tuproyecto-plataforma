/**
* Class CallView extend of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CallView = Backbone.View.extend({

        el: '#calls-content',
        template: _.template( ($('#call-detail-tpl').html() || '') ),
        events: {
            'click #link-join-call': 'onToJoin',
            'click .call-edit-project': 'onShowEditProject'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            // Init Attributes
            this.stageUserModel = new app.CallStageUserModel();
            this.stageProjectModel = new app.CallStageProjectModel();
            this.discussionProgramList = new app.DiscussionProgramList();
            this.faqProgramList = new app.FaqProgramList();

            this.$modalBase = $('#modal-base-tp');
            this.$modalBase.find('.content-modal').addClass('reset-content');
            this.projectEditView = app.AppRouter.projectEditView;
            this.configAlert = {
                'wrapper': this.$el,
                'closeTime': 8000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            // Initialize attributes
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');
            this.$wrapperFaq = this.$('#faq-programs');

             // redefine id attribute model
            if( this.model.changed.codigo_convocatoria !== undefined ) {
                // Overwrite id attribute of the model
                this.model.idAttribute = 'codigo_convocatoria';
                this.model.set({'codigo_convocatoria': this.model.get('codigo_convocatoria')},{'silent':true});
                 // reference to views
                this.referenceViews();
            }

         	if( _.has($.fn, 'foundation') ){
        	    this.$el.foundation('abide');
        	    $(document).foundation('tab', 'reflow');
            }

            // Change modal title
            this.$modalBase.find('.inner-title-modal').html( this.$('#link-join-call').attr('area-title') );

            return this;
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
        * Event join to call
        */
        onToJoin: function (e) {

            e.preventDefault();

            var _this = this,
                typeApply = this.model.get('codigo_orientacion_convocatoria'),
                stuffToDo = {
                    1 : function() {
                        var applyToProject = new app.ApplyToProjectView( {model:_this.stageProjectModel} );
                        applyToProject.codigo_convocatoria = _this.model.get('codigo_convocatoria');

                        _this.$modalBase.addClass('xmedium');
                        _this.$modalBase.find('.content-modal').html( applyToProject.render().el );
                        applyToProject.ready();

                        _this.$modalBase.foundation('reveal', 'open');
                    },

                    2 : function() {
                        var applyToUser = new app.ApplyToUserView( {model:_this.stageUserModel} );

                        _this.$modalBase.find('.content-modal').html( applyToUser.render().el );
                        applyToUser.ready()

                        _this.$modalBase.foundation('reveal', 'open');
                    },

                    'default' : function() {
                    }
                };

            if (stuffToDo[typeApply]) {
                stuffToDo[typeApply]();
            } else {
                stuffToDo['default']();
            }
        },

        /**
        * show form edit project
        */
        onShowEditProject: function (e) {
            e.preventDefault();
            
            this.projectModel = new app.ProjectModel();
            this.projectModel.set({'url_proyecto': $(e.target).data('project')}, {'silent':true});

            this.projectEditView.model.set(this.projectModel.toJSON(), {silent:true});
            this.projectEditView.render();
        },

        /**
        * reference to views
        */
        referenceViews: function () {

            // instance of discussion view
            this.discussionListView = new app.DiscussionProgramListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionProgramList,
                parameters: {
                    'program': this.model.get('url_convocatoria')
                }
            });

            // intance of attached view
            this.faqProgramListView = new app.FaqProgramListView({
                el: this.$wrapperFaq,
                collection: this.faqProgramList,
                parameters: {
                    'program': this.model.get('url_convocatoria')
                }
            });

        }
   });

})(jQuery, this, this.document);
