/**
* Class DiscussionProductListView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.DiscussionProductListView = Backbone.View.extend({

        el: '#wrapper-posts-discussion',
        templateBtnMore: _.template( ($('#btn-view-more-tpl').html() || '') ),
        events: {
            'submit #form-discussion-product': 'onStore'
        },
        parameters: {
            product: ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){
            // _.bindAll(this, 'onLoadMore');

            _.bindAll(this, 'showMore');

            // Extend options parameters
            if( _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            //Init Attributes
            this.$wrapViewMore = $( this.templateBtnMore() );
            this.$postsWrap = this.$('#discussion-posts-wrap');

            this.$textDiscussion = this.$('#texto_discucion');
            this.$noResults = this.$('.no-results-filter');
            this.$spinnerPosts = $('<div>').attr('id','spinner-load-posts');
            this.pageOld = this.collection.state.currentPage;

            this.dataFilter = {'product': this.parameters['product']};

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'store', this.storeOne );
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'all', this.render);

            this.$wrapViewMore.on( 'click', '.btn-view-more', this.showMore);

            this.on('getdata', this.getFirstData);

            this.trigger('getdata');
        },

        /*
        * Render View Element
        */
        render: function(){
            if( this.collection.length )
                this.$noResults.css('display', 'none');

            this.$el.append( this.$wrapViewMore );

            // trigger libraries
            if( _.has($.fn, 'foundation') ){
				this.$('#form-discussion-product').foundation('abide');
			}

			// reload plugins
			if( typeof window.initComponent.initConfigForm == 'function' )
				typeof window.initComponent.initConfigForm();
        },

        /**
        * Render view comment by model
        * @param Object discussionModel Model instance
        */
        addOne: function (discussionModel) {

            var view = new app.DiscussionProductView({
                model: discussionModel,
                parameters: {
                	//
                }
            });

            if( discussionModel.isNew() ) {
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

            this.collection.create( data, {patch:true, wait:false} );
            window.Misc.setSpinner( '#form-discussion-product' );
        },

        /**
        * Store posts
        */
        onStore: function (e) {

            e.preventDefault();
            var data = window.Misc.formToJson( e.target );

            data.texto_discucion = window.Misc.stripTags( data.texto_discucion, 'a' );
            data.texto_discucion = data.texto_discucion.replace(/(\&nbsp;|<[a-z\?\!\/]([a-z0-9\_\:\.])*(\s[^>]*)?(>|$))/gi, ' $&');
            data.texto_discucion = window.Misc.urlWrapLink( data.texto_discucion );

            this.collection.trigger('store', data);
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            this.$noResults.css('display', 'none');

            this.$elmSpinner = this.$wrapViewMore;

            if( target instanceof Backbone.Collection ){

                this.$spinnerPosts.appendTo( this.$elmSpinner );
            }else{

                this.$spinnerPosts.prependTo( this.$elmSpinner );
            }

            window.Misc.setSpinner( this.$elmSpinner );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            if( !target.length )
                this.$noResults.fadeIn('fast');

            // complete process
            window.Misc.removeSpinner({
                'wrap': this.$elmSpinner,
                'direct': false,
                'callback': (function ($elSpinner) {
                    return function () {
                        $( '#form-discussion-product [name="texto_discucion"]' ).val('');
                        $elSpinner.remove();
                    };
                })(this.$spinnerPosts)
            });

            if( this.collection.state.currentPage >= this.collection.state.lastPage){
                this.$wrapViewMore.hide();
            }else{
                this.$wrapViewMore.show();
            }
        },

        /**
        * get reset data
        *
        */
        getFirstData: function  () {

            this.$wrapViewMore.hide();
            this.collection.getFirstPage( {reset:true, data: this.dataFilter} );
        },

        /**
        * Show more discussion product
        */
        showMore: function (e) {
            e.preventDefault();

            if( this.collection.hasNextPage() ){
                this.collection.getNextPage( {wait:true, data: this.dataFilter} );
            }
        }
   });

})(jQuery, this, this.document);
