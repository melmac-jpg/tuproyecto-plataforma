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
        template: _.template( ($('#course-course-thema-class-tpl').html() || '') ),
        events: {

        },
        player: null,

        /**
        * Constructor Method
        */
        initialize : function(){
            //Init Attributes
            var _this = this;

            this.courseThemeList = new app.CourseThemeList();

            this.courseThemeListView = new app.CourseThemeListView( { 
                el: _this.el,
                collection: this.courseThemeList, 
                attributes: {
                    'type': this.attributes.type, 
                    'viewTheme': 'CourseThemeClassItemView'
                } 
            });
        },

        /*
        * Render View Element
        */
        render: function() {
            var _this = this,
                attributes = {};
            
            this.$el.html(this.template(attributes) );
            this.$playerVideo = this.$('#player-video-lecture');
            // video player
            // this.player = new MediaElementPlayer(this.$playerVideo[0], {success: function(media, element) {
            //     // do things
            //     console.log("player::", media, element);
            // }});

            this.courseThemeList.fetch({
                data: { 'course': this.attributes.course, 'content': true, 'advance': true }, 
                reset: true, 
                success: function () {
                    var lecture = _this.courseThemeList.getLecture(_this.attributes.course, _this.attributes.theme, _this.attributes.lecture);
                    if(lecture !== undefined) {
                        var src = lecture.direccion_adjunto + (lecture.includeparams || '');
                        _this.$playerVideo.attr('src', src);

                        // console.log( _this.player );
                        
                        // _this.player.setSrc( 'http://techslides.com/demos/sample-videos/small.mp4' );
                        // _this.player.src({type:'flash/swf', src:'http://dagobah.net/flash/whatislove-mega-collection.swf'});
                        // _this.player.src( "https://vimeo.com/63186969" );
                    }
                }
            });

            return this;
        }
   });

})(jQuery, this, this.document);
