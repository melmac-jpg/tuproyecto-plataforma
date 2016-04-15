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
            'click .program-shared-list .show-user-likes': 'onShowUserLikes',
            'click .show-participants-program': 'onShowParticipantsProgram'
        },
        parameters: {
            oldView: null
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            if( this.parameters.oldView instanceof Backbone.View )
                this.stopCountdown( this.parameters.oldView.intervalCount );

            // Init Attributes
            this.stageUserModel = new app.CallStageUserModel();
            this.likeList = new app.LikeList();
            this.discussionProgramList = new app.DiscussionProgramList();
            this.faqProgramList = new app.FaqProgramList();


            this.$modalBase = $('#modal-base-tp');
            this.$modalBase.addClass('not-fixed')
                           .find('.content-modal')
                                .addClass('reset-content');

            this.$modalBaseMaterial = $('#modal-base-material');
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
            this.$wrapperDiscussion = this.$('#wrapper-program-discussion');
            this.$wrapperFaq = this.$('#faq-programs');
            this.$modalLogin = $('#modal-login');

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

            // set countdown
            this.setCountdown();

            return this;
        },

        /**
        * set closing countdown
        */
        setCountdown: function () {
            // Set countdown closed program

            // Countdown close program
            var closingDate = window.moment([this.model.get('fecha_cierre_registro'), '23:59:59'].join(' '), "YYYY-MM-DD HH:mm:ss"),
                currentDate = window.moment(),
                diff = closingDate.diff( currentDate ),
                duration = window.moment.duration( diff ),
                interval = 1000;

            if( !closingDate.isValid() || !this.model.get('opened') ){
                this.$('.countdown-program-closing').html('');
                duration = false;
            }else {
                this.$('.countdown-program-closing').html( this.templateCountdown({countdown:duration}) );
            }

            this.intervalCount = setInterval(function() {

                if( !window.moment.isDuration(duration) || duration.asMilliseconds() <= 0 ){
                    this.stopCountdown(this.intervalCount);
                    return;
                }

                duration = window.moment.duration(duration - interval, 'milliseconds');

                this.$('.countdown-program-closing').html( this.templateCountdown({countdown:duration}) );

            }.bind(this), interval);
        },

        /**
        * stop closing countdown
        */
        stopCountdown: function (countdown) {
            clearInterval(countdown);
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

            if ( this.participantsProgramUserListView instanceof Backbone.View ){
                 this.participantsProgramUserListView.stopListening();
                 this.participantsProgramUserListView.undelegateEvents();

            }
            // to render view participants user
            this.participantsProgramUserListView = new window.app.ParticipantsProgramUserListView({
                parameters: {
                    'program': this.model.get('url_convocatoria')
                }
            });

            this.$modalBaseMaterial.addClass('small');
            this.$modalBaseMaterial.find('.inner-title-modal').html( 'Participantes en esta Convocatoria' );
            this.$modalBaseMaterial.find('.content-modal').html( this.participantsProgramUserListView.render().el );
            this.$modalBaseMaterial.find('.content-modal').append( this.participantsProgramUserListView.$wrapViewMore );

            this.$modalBaseMaterial.foundation('reveal','open');
        },

        /**
        * Event join to call
        */
        onToJoin: function (e) {

            e.preventDefault();

            if( window.Misc.checkSession(false) ) {
                var applyToUser = new app.ApplyToUserView( {
                    model:this.stageUserModel,
                    parameters: {
                        'codigo_convocatoria': this.model.get('codigo_convocatoria'),
                        'orientacion': this.model.get('codigo_orientacion_convocatoria'),
                        'userentitys':this.model.get('userentitys')
                    }

                } );
                applyToUser.codigo_convocatoria = this.model.get('codigo_convocatoria');
                applyToUser.codigo_orientacion_convocatoria = this.model.get('codigo_orientacion_convocatoria');
                this.$modalBase.addClass('small');
                this.$modalBase.find('.inner-title-modal').html( '¡Participa en esta convocatoria!' );

                this.$modalBase.find('.content-modal').html( applyToUser.render().el );
                applyToUser.ready()

                this.$modalBase.foundation('reveal', 'open');
            }else{
                this.$modalLogin.foundation('reveal','open');
            }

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
