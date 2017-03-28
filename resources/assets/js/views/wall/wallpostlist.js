/**
* Class WallPostListView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.WallPostListView = Backbone.View.extend({

        el: '#wrapper-posts-wall',
        events: {
            'click .top-sub-nav a': 'onFilterPosts'
            // 'click .load-posts': 'onLoadMore'
        },

        /**
        * Constructor Method
        */
        initialize : function(){
            _.bindAll(this,
                'onFilterWall', 'onLoadMore');

            //Init Attributes
            this.$postsWrap = this.$('#wall-posts-wrap');
            this.$noResults = this.$('.no-results-filter');
            this.$searchForm = $('#search-form-wall');
            this.$spinnerPosts = $('<div>').attr('id','spinner-load-posts');
            this.pageOld = this.collection.state.currentPage;

            this.filterOld = 'all';
            this.dataFilter = {};

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'store', this.storeOne );
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'all', this.render);
            this.on('getdata', this.getFirstData);

            this.$searchForm.on('submit', this.onFilterWall);
            $( window ).on("scroll", this.onLoadMore);

            this.trigger('getdata');
        },

        /*
        * Render View Element
        */
        render: function(){

            if( this.collection.length )
                this.$noResults.css('display', 'none');
        },

        /**
        * Render view comment by model
        * @param Object categoryModel Model instance
        */
        addOne: function (postModel) {

            var view = new app.WallPostView( {model: postModel} );

            if( postModel.isNew() ){
                this.$postsWrap.prepend( view.render().el );
            }else{
                this.$postsWrap.append( view.render().el );
            }
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {

            this.$postsWrap.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * stores a forum comment
        * @param form element
        */
        storeOne: function ( data ) {

           this.collection.create( data, {patch: true} );
           window.Misc.setSpinner( '#form-post-wall' );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            this.$noResults.css('display', 'none');

            if( Backbone.Collection.prototype.isPrototypeOf(target) ){
                this.$spinnerPosts.appendTo( this.$postsWrap );
            }else{
                this.$spinnerPosts.prependTo( this.$postsWrap );
            }
            window.Misc.setSpinner( this.$spinnerPosts );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            if( !target.length )
                this.$noResults.fadeIn('fast');

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false,
                'callback': (function ($elSpinner) {
                    return function () {
                        $elSpinner.remove();
                    };
                })(this.$spinnerPosts)
            });

            window.Misc.removeSpinner({'wrap': '#form-post-wall'})
        },

        /**
        * Filter posts
        */
        onFilterPosts: function (e) {
            e.preventDefault();

            this.pageOld = this.collection.state.currentPage;
            this.$searchForm[0].reset();
            this.dataFilter.filter = '';

            var $linkFilter = $(e.currentTarget);
            this.dataFilter.wall = $linkFilter.attr('href').replace(/^#/,'');
            this.filterOld = this.dataFilter.wall;

            this.collection.getFirstPage( {reset: true, data: this.dataFilter} );
        },

        /**
        * Filter Wall
        */
        onFilterWall: function (e) {
            e.preventDefault();

            this.pageOld = this.collection.state.currentPage;
            this.dataFilter = window.Misc.formToJson( e.target );
            this.dataFilter.wall = this.filterOld;

            this.collection.getFirstPage( {reset: true, data: this.dataFilter} );
        },

        /**
        * get reset data
        *
        */
        getFirstData: function  () {
            this.collection.getFirstPage( {reset:true, data: this.dataFilter} );
        },

        /**
        * load more posts
        */
        onLoadMore: function (e) {

            e.preventDefault();
            var _this = this;

            var scrollHeight = $(document).height();
            var scrollPosition = $(window).height() + $(window).scrollTop();

            if ((scrollHeight - scrollPosition) / scrollHeight <= 0.001) {
                // when scroll to bottom of the page
                
                if( this.collection.state.currentPage < this.collection.state.lastPage && this.pageOld == this.collection.state.currentPage ){

                    this.collection.getNextPage({
                        data: this.dataFilter,
                        wait: true,
                        success: function (collection) {
                            _this.pageOld = collection.state.currentPage;
                        }
                    });
                }
            }
        }
   });

})(jQuery, this, this.document);
