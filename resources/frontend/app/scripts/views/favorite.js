/**
* Class FavoriteView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

	app.FavoriteView = Backbone.View.extend({

		tagName: 'a',
		className: 'TPfavoritelink',
		parameters: {
			'codAttribute': null
		},
		events: {
			'click': 'onChangeState'
		},

		/**
		* Constructor method
		*/
		initialize: function (opts) {

			// Extend parameters custome
			if( opts !== undefined && _.isObject(opts.parameters) )
				this.parameters = _.extend({}, this.parameters, opts.parameters);

			// Events Listener
			this.listenTo( this.model, 'change:favorito_auth', this.render );
			this.listenTo( this.model, 'request', this.requestFavorite );
            this.listenTo( this.model, 'sync', this.responseFavorite );

            if( this.model.get('favorito_auth') ) {
           		this.$el.attr('title', 'Quitar de favoritos');
           	}else {
           		this.$el.attr('title', 'Añadir a favoritos');
           	}
		},

		/**
		* Render view element
		*/
		render: function () {

			// overwrite id attribute of model
           	if( this.model.changed.id !== undefined && this.parameters.codAttribute) {

           		this.model.idAttribute = this.parameters.codAttribute;
        		this.model.set( {codigo_like: this.model.get(this.parameters.codAttribute)}, {'silent':true} );
           	}

           	if( this.model.get('favorito_auth') ) {
           		this.$el.attr('title', 'Quitar de favoritos');
           	}else {
           		this.$el.attr('title', 'Añadir a favoritos');
           	}

           	// switch favorite state
           	this.$el.toggleClass('on-favorite', this.model.get('favorito_auth') );
		},

		/**
		* on change favorite state
		*/
		onChangeState: function (e) {

			e.preventDefault();

			this.model.save({
				'favorito_auth': this.model('favorito_auth'),
                '_token': $('meta[name="csrf-token"]').attr('content'),
                'srcparams': this.model.get('srcparams')
            }, {patch: true});
		},

		/**
		* request favorite of server
		*/
		requestFavorite: function (target, xhr, opts) {

			if( !this.model.changed.favorito_auth )
				return;

			this.$el.addClass('disabled');
			window.Misc.setSpinner(this.$el);
		},

		/**
        * response favorite of server
        */
		responseFavorite: function (target, resp, opts) {

			if( !this.model.changed.favorito_auth )
				return;

			window.Misc.removeSpinner({
				'wrap': this.$el,
				'direct': true
			});

			this.$el.removeClass('disabled');
		}
	});

})(jQuery, this, this.document);
