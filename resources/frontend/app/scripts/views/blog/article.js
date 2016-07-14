/**
* Class ArticleView extend of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ArticleView = Backbone.View.extend({

        el: '#blog-content',
        template: _.template( ($('#article-detail-tpl').html() || '') ),
        events: {
            // 'submit #form-comment-article': 'onStore',
            'click .article-shared-list .show-user-likes': 'onShowUserLikes'
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attribute
            // this.commentsList = new app.BlogArticleCommentList();
            this.mostViewedArticlesList = new app.MostViewedArticlesList();
            this.likeList = new window.app.LikeList();
            this.$modalBase = $('#modal-base-material');
            this.discussionBlogList = new app.DiscussionBlogList();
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

            if( _.isObject(this.attributes) && this.attributes.category !== undefined ){
                attributes.category = this.attributes.category;
            }

            this.$el.html( this.template(attributes) );
            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');

            //Initialize Reference to elements
            this.$likeLink = this.$('.data-post-share.TPlikelink');
            this.$countLikes = this.$('.data-count-likes');
            this.$wrapperMostviewed = this.$('#content-mostviewed-list');

             // overwrite attribute id of the model
            if( this.model.changed.codigo_contenido ){
                this.model.idAttribute = 'codigo_contenido';
                this.model.set({'codigo_contenido':this.model.get('codigo_contenido')}, {'silent':true});

               $(window).scrollTop(0);
            }

            if( _.has($.fn, 'foundation') ){
                this.$el.foundation('abide');
                $(document).foundation('tab', 'reflow');
            }

            // instance of discussion view
            this.discussionListView = new app.ArticleDiscussionListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionBlogList,
                parameters: {
                    'article': this.model.get('url_contenido')
                }
            });

            if(window.Misc.checkSession(false)) {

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

            // to fire plugins
            if( typeof window.initComponent.configSticky == 'function' )
                window.initComponent.configSticky();

            // reload social share buttons
            window.Misc.renderSocialBtns();

            // intance of most view
            this.mostViewedArticleListView = new app.MostViewedArticleListView( {
                el: this.$wrapperMostviewed,
                collection: this.mostViewedArticlesList,
                parameters: {
                    'mostView': 'MostViewInternalArticleView',
                    'category': this.model.get('url_tipo_contenido')
                }
            } );
            this.mostViewedArticleListView.render();
            this.mostViewedArticleListView.trigger('getdata');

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
                parameters: {
                    'data-srcparams': this.model.get('srcparams')
                }
            });
            this.$modalBase.find('.content-modal').html( this.viewUserLikes.render().el );
            this.$modalBase.find('.content-modal').append( this.viewUserLikes.$wrapViewMore );

            this.$modalBase.foundation('reveal','open');
        }
   });

})(jQuery, this, this.document);
