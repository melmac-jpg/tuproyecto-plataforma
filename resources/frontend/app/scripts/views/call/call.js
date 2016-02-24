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
        templateCountdown: _.template( ($('#countdown-program-detail-tpl').html() || '') ),
        events: {
            'click #link-join-call': 'onToJoin',
            'click .call-edit-project': 'onShowEditProject',
            'click .program-shared-list .show-user-likes': 'onShowUserLikes',
            'click .show-participants-program': 'onShowParticipantsProgram'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            // Init Attributes
            this.stageUserModel = new app.CallStageUserModel();
            this.likeList = new app.LikeList();
            this.stageProjectModel = new app.CallStageProjectModel();
            this.discussionProgramList = new app.DiscussionProgramList();
            this.faqProgramList = new app.FaqProgramList();


            this.$modalBase = $('#modal-base-tp');
            this.$modalBase.find('.content-modal').addClass('reset-content');
            this.$modalBaseMaterial = $('#modal-base-material');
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

            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');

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
                $(document).foundation('dropdown', 'reflow');
            }

            // Change modal title
            this.$modalBase.find('.inner-title-modal').html( this.$('#link-join-call').attr('area-title') );
            this.$modalBaseMaterial.find('.content-modal').addClass('scroll-user-likes');

            if( typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();

            var diff = window.moment([this.model.get('fecha_cierre_registro'), '23:59:59'].join(' ')).unix() - window.moment().unix();
            
            // var eventTime = ;
            // var currentTime = ;
            // var diffTime = eventTime - currentTime;
            var duration = moment.duration(diff*1000, 'milliseconds');
            var interval = 1000;

            setInterval(function(){
                duration = moment.duration(duration - interval, 'milliseconds');                
                console.log( window.moment().unix() + duration.asMilliseconds() )

                // var countdown = window.moment( duration.milliseconds() );
                // this.$('.countdown-program-closing').html( this.templateCountdown({countdown:countdown}) );

                console.log(duration.months() + " " + duration.days() + " " + duration.hours() + ":" + duration.minutes() + ":" + duration.seconds())
            }.bind(this), interval);

            // var diff = window.moment('2016-02-25 23:58:59').diff(window.moment()),
                // duration = window.moment.duration( diff );

                // console.log( moment().utcOffset() );

            // setInterval(function(){
            //     duration = window.moment.duration(duration.asSeconds() - 1, 'seconds');
            //     var countdown = window.moment( duration.asMilliseconds() );
            //     this.$('.countdown-program-closing').html( this.templateCountdown({countdown:countdown}) );
            // }.bind(this), 1000);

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

            this.$modalBase.find('.inner-title-modal').html( 'Personas a las que les gusta esto' );
            this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            this.$modalBase.foundation('reveal','open');
        },

        /**
        * show participants Program
        */
        onShowParticipantsProgram: function (e) {

            e.preventDefault();

            var _this = this,
                typeApply = this.model.get('codigo_orientacion_convocatoria'),
                stuffToDo = {
                    1 : function() {

                        if ( _this.participantsProgramProjectListView instanceof Backbone.View ){
                            _this.participantsProgramProjectListView.stopListening();
                            _this.participantsProgramProjectListView.undelegateEvents();

                        }
                        // to render view participants project
                        _this.participantsProgramProjectListView = new window.app.ParticipantsProgramProjectListView({
                            parameters: {
                                'program': _this.model.get('url_convocatoria')
                            }
                        });

                        _this.$modalBaseMaterial.addClass('small');
                        _this.$modalBaseMaterial.find('.inner-title-modal').html( 'Participantes en esta Convocatoria' );
                        _this.$modalBaseMaterial.find('.content-modal').html( _this.participantsProgramProjectListView.render().el );
                        _this.$modalBaseMaterial.find('.content-modal').append( _this.participantsProgramProjectListView.$wrapViewMore );

                        _this.$modalBaseMaterial.foundation('reveal','open');
                    },

                    2 : function() {

                        if ( _this.participantsProgramUserListView instanceof Backbone.View ){
                            _this.participantsProgramUserListView.stopListening();
                            _this.participantsProgramUserListView.undelegateEvents();

                        }
                        // to render view participants user
                        _this.participantsProgramUserListView = new window.app.ParticipantsProgramUserListView({
                            parameters: {
                                'program': _this.model.get('url_convocatoria')
                            }
                        });

                        _this.$modalBaseMaterial.addClass('small');
                        _this.$modalBaseMaterial.find('.inner-title-modal').html( 'Participantes en esta Convocatoria' );
                        _this.$modalBaseMaterial.find('.content-modal').html( _this.participantsProgramUserListView.render().el );
                        _this.$modalBaseMaterial.find('.content-modal').append( _this.participantsProgramUserListView.$wrapViewMore );

                        _this.$modalBaseMaterial.foundation('reveal','open');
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

                        _this.$modalBase.addClass('small');
                        _this.$modalBase.find('.inner-title-modal').html( 'Participa en esta convocatoria' );

                        _this.$modalBase.find('.content-modal').html( applyToProject.render().el );
                        applyToProject.ready();

                        _this.$modalBase.foundation('reveal', 'open');
                    },

                    2 : function() {
                        var applyToUser = new app.ApplyToUserView( {model:_this.stageUserModel} );
                        _this.$modalBase.addClass('small');
                        _this.$modalBase.find('.inner-title-modal').html( 'Participa en esta convocatoria' );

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

            // intance of faqProgram view
            this.faqProgramListView = new app.FaqProgramListView({
                el: this.$wrapperFaq,
                collection: this.faqProgramList,
                parameters: {
                    'program': this.model.get('url_convocatoria')
                }
            });

            if( this.model.get('tipo_convocatoria') === window._tp.typeProgram.internal) {
                // likes
                this.likeLinkView = new window.app.LikeView({
                    el: this.$likeLink,
                    collection: this.likeList,
                    attributes: {
                        'data-srcparams': this.model.get('srcparams')
                    }
                });

                this.likeLinkView.$countLikes = this.$countLikes;
            }
        }
   });

})(jQuery, this, this.document);
