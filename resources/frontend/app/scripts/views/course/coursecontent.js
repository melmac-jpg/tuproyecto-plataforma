/**
* Class CourseContentView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CourseContentView = Backbone.View.extend({

        el: '#course-content',
        template: _.template( ($('#course-contentcourse-tpl').html() || '') ),
        events: {

        },

        /**
        * Constructor Method
        */
        initialize : function(){
            // Init Attributes 
            this.courseThemeList = new app.CourseThemeList();
            this.discussionPostList = new app.DiscussionPostList();

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function(){
            var attributes = this.model.toJSON(),
                _this = this;

            if( _.isObject(this.attributes) && this.attributes.type !== undefined ){
                attributes.type = this.attributes.type;
            }
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');

            // instance of themes view
            this.courseThemeListView = new app.CourseThemeListView({
                el: this.$('.content-themes-course'),
                collection: this.courseThemeList, 
                attributes: {
                    'type': this.attributes.type, 
                    'viewTheme': 'CourseThemeItemView',
                } 
            });

            // intance of discussion view
            this.discussionListView = new app.DiscussionListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionPostList,
                parameters: {
                    'course': this.model.get('url_curso'),
                    'viewDiscussion': 'DiscussionPostView',
                    'viewDiscussionComment': 'DiscussionCommentView'
                }
            });

            this.courseThemeList.fetch( {data: {'course': this.model.get('url_curso'), 'content': true}, reset:true} );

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

   });

})(jQuery, this, this.document);
