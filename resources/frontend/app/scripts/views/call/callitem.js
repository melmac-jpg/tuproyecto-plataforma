/**
* Class CallItemView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CallItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#item-call-list-tpl').html() || '') ),
        events: {
           'click .show-user-likes': 'onShowUserLikes',
           'click .show-participants-program': 'onShowParticipantsProgram'
        },

        /**
        * Constructor Method
        */
        initialize: function(){


            //Init Attributes
            this.$modalBase = $('#modal-base-tp');
            this.$modalBaseMaterial = $('#modal-base-material');
            this.$modalBase.find('.content-modal').addClass('reset-content');

            this.likeList = new app.LikeList();

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            // attributes.viewShow = this.attributes.viewShow;

            this.$likeLink = this.$('.data-post-share.TPlikelink');
            console.log( 'this.$likeLink::', this.$likeLink );
            console.log( 'el::', this.$el );

            
            this.$countLikes = this.$('.data-count-likes');

            
            this.$el.html( this.template(attributes) );

            if( _.has($.fn, 'foundation') )
                $(document).foundation('dropdown', 'reflow');

            this.$modalBaseMaterial.find('.content-modal').addClass('scroll-user-likes');

            if( typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();

            

            // likes
            if( window.Misc.checkSession(false) ) {
                //to render like link for post
                this.likeLinkView = new window.app.LikeView({
                    el: this.$likeLink,
                    collection: this.likeList,
                    attributes: {
                        'data-srcparams': this.model.get('srcparams')
                    }
                });

                this.likeLinkView.$countLikes = this.$countLikes;
            }

            return this;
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
                        // to render view participants
                        _this.participantsProgramProjectListView = new window.app.ParticipantsProgramProjectListView({
                            parameters: {
                                'program': _this.model.get('url_convocatoria')
                            }
                        });
                        _this.$modalBaseMaterial.find('.inner-title-modal').html( 'Participantes en esta Convocatoria' );
                        _this.$modalBaseMaterial.find('.content-modal').html( _this.participantsProgramProjectListView.render().el );
                        _this.$modalBaseMaterial.find('.content-modal').append( _this.participantsProgramProjectListView.$wrapViewMore );

                        _this.$modalBaseMaterial.foundation('reveal','open');
                    },

                    2 : function() {
                        
                        _this.participantsProgramUserListView = new window.app.ParticipantsProgramUserListView({
                            parameters: {
                                'program': _this.model.get('url_convocatoria')
                            }
                        });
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
        * show user likes
        */
        onShowUserLikes: function (e) {


            console.log( 'entro' );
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
        }
    });

})(jQuery, this, this.document);