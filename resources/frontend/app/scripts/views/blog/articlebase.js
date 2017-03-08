/**
* Class BasesArticleView extend of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BasesArticleView = Backbone.View.extend({

    	el: '#blog-content',
        template: _.template( ($('#blog-list-tpl').html() || '') ),
        templateLastArticle: _.template( ($('#last-article-blog-tpl').html() || '') ),
        events: {

        },
        dataArticle: {},

        /**
        * Constructor Method
        */
        initialize: function () {

            // Init Attributes
            this.blogArticleList = new app.BlogArticlesList();
            this.mostViewedArticlesList = new app.MostViewedArticlesList();

            //Events Listener
            this.listenTo(this.blogArticleList, 'reset', this.renderLastArticle);
        },

        /*
        * Render View Element
        */
        render: function () {

        	this.$el.html( this.template({}) );

        	// Initialize Attributes
        	this.$articlesList = this.$('#article-list');
        	this.$mostViewedArticleList = this.$('#most-viewed-articles');
            this.$lastArticle = this.$('.last-article-blog');

            // Intance and get Data of Article list view
            this.blogArticleListView = new app.ArticleListView( {collection: this.blogArticleList} );
            _.extend( this.blogArticleListView.dataFilter, this.dataArticle );
            this.blogArticleListView.render();
            this.blogArticleListView.trigger('getdata');

            // Intance and get Data of Most Viewed Article list view
            this.mostViewedArticleListView = new app.MostViewedArticleListView({
                collection: this.mostViewedArticlesList,
                parameters: {
                    'mostView': 'MostViewedArticleItemView',
                    'category': this.dataArticle.category
                }
            } );
            _.extend( this.blogArticleListView.dataFilter, this.dataArticle );
            this.mostViewedArticleListView.render();
            this.mostViewedArticleListView.trigger('getdata'); 

        },

        /**
        * render last article view
        * @param Object collection
        */
        renderLastArticle: function (collection) {

            if ( this.blogArticleList.length > 0 ) {

                var lastArticle = this.blogArticleList.first(),
                	viewUserLikes = null,
                	$modalBase = $('#modal-base-material');

                this.$lastArticle.html( this.templateLastArticle(lastArticle.toJSON()) );

                this.$lastArticle.off('click', '.show-user-likes');
                this.$lastArticle.on('click', '.show-user-likes', function (e) {

		            e.preventDefault();

		            // to render view user likes
		            viewUserLikes = new window.app.UserLikesListView({
		                parameters: {
		                    'data-srcparams': lastArticle.get('srcparams')
		                }
		            });
		            $modalBase.find('.content-modal').html( viewUserLikes.render().el );
		            $modalBase.find('.content-modal').append( viewUserLikes.$wrapViewMore );

		            $modalBase.foundation('reveal','open');
		        });
            }
        }
    });

})(jQuery, this, this.document);
