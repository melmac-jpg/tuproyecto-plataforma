/**
* Class LikeView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.LikeView = Backbone.View.extend({

        tagName: 'a',
        className: 'TPlikelink inst-color-invert',
        attributes: {
            'href': '#',
            'data-srcparams': {}
        },
        events: {
            'click': 'onILike'
        },

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes
            this.model = new window.app.LikeModel();
            this.$countLikes || (this.$countLikes = null);
            this.$modalLogin = $('#modal-login');
            this.$modalBase = $('#modal-base-tp');
            this.counterLikes = 0;

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'destroy', this.unLike );
            this.listenTo( this.model, 'request', this.requestLike );
            this.listenTo( this.model, 'sync', this.responseLike );
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'remove', this.removeOne );

            this.listenTo( this.collection, 'request', this.requestServer);
            this.listenTo( this.collection, 'sync', this.responseServer );

			if( window.Misc.checkSession(false) ) {
	            // fetch one like
	            this.fetchOneLike();
           	}
            // fetch likes collection
            // this.fetchLikes();
        },


        /*
        * Render View Element
        */
        render: function () {

            var attributes = this.model.toJSON();

           	// overwrite id attribute of model
           	if( this.model.changed.success !== undefined ) {
           		this.model.idAttribute = 'codigo_like';
        		this.model.set( {codigo_like: this.model.get('codigo_like')}, {'silent':true} );
           	}

            if( !this.$el.hasClass('no-text-like') ){
                this.$el.html( attributes.value_txt );
            }else{
                this.$el.toggleClass('ilike', attributes.auth_like);
            }

            this.$el.attr('title', attributes.value_txt);

            if( this.model.id !== undefined ){
                this.$el.data('srcparams', attributes.srcparams);
            }else{
                this.$el.data('srcparams', this.attributes['data-srcparams']);
            }

            return this;
        },

        /**
        * to render view like per model
        * @param Object categoryModel Model instance
        */
        addOne: function (model) {

            this.model.set( model.toJSON() );
        },

        /**
        * to render all view likes of the collection
        */
        addAll: function (collection) {

            // count likes in element
            this.refreshCountLikes();

            // add model to the view if it was liked it by authenticated user
            if( this.collection.getModelLikeAuth() !== undefined )
                this.model.set( this.collection.getModelLikeAuth().toJSON() );

            // console.log( this.model );
        },

        /**
        * remove like of the collection
        * @param Object model
        * @param Object collection
        * @param Object opts
        */
        removeOne: function (model, collection, opts) {

            this.model.destroy( {wait:true} );
        },

        /**
        * refresh count likes
        */
        refreshCountLikes: function () {

            // count likes in element
            if( this.$countLikes.length && this.collection.length ) {
                this.$countLikes.html( this.collection.length );

            }else if(this.$countLikes.length) {

            	this.$countLikes.html( this.counterLikes || 0 );
            }
        },

        /**
        * I Like or Unlike event
        */
        onILike: function (e) {
            e.preventDefault();

            if( window.Misc.checkSession(false) ) {
                var data = {},
                    _this = this;

                data.srcparams = this.$el.data('srcparams');
                data._token = this.$el.data('csrf-token');

                if( !this.$el.hasClass('disabled') ){

                    if( this.model.changed.codigo_like !== undefined && this.model.get('auth_like') === true ){

                    	// remove like
                    	if(this.collection.length){
                        	this.collection.remove( this.model );
                    	}else {
                    		this.model.destroy({
                    			wait: true,
                    			processData: true,
                    			data: _.extend({ '_token': this.$el.data('csrf-token')}),
                    			success: function (model, resp) {
                    				_this.counterLikes = resp.contador_like;
                    				_this.refreshCountLikes();
                    			}
                    		});
                    	}

                    }else{

                        // this.collection.create( data, {
                        //     patch: true,
                        //     wait: true,
                        //     'success': function (collection) {
                        //        // _this.fetchLikes();
                        //     }
                        // });

						this.model.save(data);
                    }
                }
            }else if(this.$el.hasClass('vote-system')){

                // to render view vote system
                this.voteView = new app.VoteView( {
                    parameters: {
                        'data-srcparams': this.$el.data('srcparams')
                    }
                } );

                // Change modal title
                this.$modalBase.find('.inner-title-modal').html('Votación para elegir un proyecto destacado').attr('area-title');
                this.$modalBase.find('.content-modal').html( this.voteView.render().el );

                this.$modalBase.foundation('reveal','open');

            }else{
                this.$modalLogin.foundation('reveal','open');
            }
        },

        /**
        * Unlike
        */
        unLike: function (model, collection, opts) {
            // console.log('Unlike::', model, collection, opts);

            this.model.clear({silent:true});
            this.model.set( 'value_txt', opts.xhr.responseJSON['value_txt'] );

            this.$el.removeClass('disabled');
        },

        /**
		* fetch one like
        */
        fetchOneLike: function () {

        	this.model.idAttribute = 'srcparams';
        	this.model.set( {srcparams: this.attributes['data-srcparams']}, {'silent':true} );
        	this.model.fetch();
        },

        /**
        * request one like of server
        */
        requestLike: function (target, xhr, opts) {
        	 this.$el.addClass('disabled');
        },

        /**
        * response one like of server
        */
        responseLike: function (target, resp, opts) {

        	if(resp.success) {
        		this.counterLikes = parseInt(this.model.get('contador_like'));
        		this.refreshCountLikes();
        	}

            this.$el.removeClass('disabled');
        },

        /**
        * fetch likes
        */
        fetchLikes: function () {
            if(this.attributes['data-srcparams'] !== undefined && this.attributes['data-srcparams'].length) {
                this.collection.fetch( {data:{'srcparams':this.attributes['data-srcparams']}, reset:true} );
            }
        },

        /**
        * request of server
        */
        requestServer: function (target, xhr, opts) {
            // console.log('Like Request::', opts);

            this.$el.addClass('disabled');
        },

        /**
        * response of server
        */
        responseServer: function (collection, resp, opts) {

            this.$el.removeClass('disabled');
        }
    });

})(jQuery, this, this.document);
