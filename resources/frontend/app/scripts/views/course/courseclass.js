/**
* Class CourseClassView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CourseClassView = Backbone.View.extend({

        el: '#course-content',
        template: _.template( ($('#course-course-theme-lecture-tpl').html() || '') ),
        templatePlayer: _.template( ($('#course-lecture-video-tpl').html() || '') ),
        events: {

        },
        parameters: {},
        player: null,

        /**
        * Constructor Method
        */
        initialize : function(opts){
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');
            // extends parameters
            if( _.isObject(opts.parameters) ) {
                _.extend( this.parameters, opts.parameters );
            }

            // Init Attributes
            this.courseThemeList = new app.CourseThemeList();
            this.discussionPostList = new app.DiscussionPostList();

            var _this = this;
            this.render = _.wrap(this.render, function(render) {

                _this.trigger('beforeRender');

                render(); 

                _this.trigger('afterRender');

                return _this; 
            });

            // Events Listener
            this.listenTo(this.courseThemeList, 'changeVideo', this.changeVideo);
            this.listenTo( this.model, "change", this.render );
            this.on( 'beforeRender', this.beforeRender );
            this.on( 'afterRender', this.afterRender );
        },

        /*
        * Render View Element
        */
        render: function() {

            var _this = this,
                attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            // initialize elements
            this.$themesCourse = this.$('#side-course-themes');
            this.$lectureVideo = this.$('#course-lecture-video');

            // instance course themes
            this.courseThemeListView = new app.CourseThemeListView({
                el: this.$themesCourse,
                collection: this.courseThemeList,
                attributes: {
                    'type': this.parameters.type,
                    'viewTheme': 'CourseThemeClassItemView'
                } 
            });

            this.courseThemeList.fetch({
                data: { 'course': this.parameters.course, 'content': true, 'advance': true },
                reset: true,
                success: function (collection, resp, opts) {
                    var lecture = _this.courseThemeList.getLecture( _this.parameters.course, _this.parameters.theme, _this.parameters.lecture );
                    _this.changeVideo(lecture);
                }
            });

            //Init Attributes
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');

            // intance of discussion view
            this.discussionListView = new app.DiscussionListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionPostList,
                parameters: {
                    'course': this.parameters.course,
                    'viewDiscussion': 'DiscussionPostClassView',
                    'viewDiscussionComment': 'DiscussionCommentClasstView'
                }
            });
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() { 
        }, 

        /**
        * Fires after of run render function
        */
        afterRender: function() { 
            this.ready();
        },

        /**
        * fires libraries js and functions
        */
        ready: function () {
            // trigger libraries
            if(_.has($.fn, 'foundation')) {
                $(document).foundation('tab', 'reflow');
            }

            // trigger functions
            if( typeof window.initComponent.configScrollbar == 'function' )
                window.initComponent.configScrollbar();
        },

        /**
        * listener when select video
        * @param Object lecture
        */
        changeVideo: function (lecture) {

            var srcVideo = lecture !== undefined ? lecture.direccion_adjunto + (lecture.includeparams || '') : '';

            var attributes = {
                src: window.Misc.convertVideoEmbed( srcVideo, 'watch' ),
                codigo_tipo_adjunto: lecture.codigo_tipo_adjunto
            };

            console.log(attributes);

            // attributes.src = 'https://www.youtube.com/watch?v=ToWE4stiSC0';
            // attributes.codigo_tipo_adjunto = 2;
            
            this.$lectureVideo.html( this.templatePlayer(attributes) );

            // reference to video player
            this.$playerVideo = this.$('#player-video-lecture');

            // video player object
            if( !(lecture.codigo_tipo_adjunto == window._tp.getTypeAttached['flash'] || lecture.codigo_tipo_adjunto == window._tp.getTypeAttached['flash']) ){

                this.player = new MediaElementPlayer(this.$playerVideo[0], {
                    pluginPath: window.Misc.urlFull('js/vendor/'),
                    alwaysShowControls: true,
                    features: ['playpause','volume','current','duration','progress','fullscreen'],
                    success: this.readyPlayer
                });
            }
        },

        /**
        *
        */
        readyPlayer: function (media, element) {
            // 'https://img.youtube.com/vi/' + this.url.videoId + '/maxresdefault.jpg';
            console.log("player::", media, element);

           /* media.addEventListener('timeupdate', function(e) {
                // console.log(media);
                 
            }, false);*/

            media.play();
        }
   });

})(jQuery, this, this.document);
