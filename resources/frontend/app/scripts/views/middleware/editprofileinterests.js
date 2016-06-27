/**
* Class ProfileEditInterests extends of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProfileEditInterests = Backbone.View.extend({

        tagName: 'div',
        // className: 'edit-form',
        template: _.template( ($('#add-entity-interests-form-tpl').html() || '') ),
        events: {
            'click #add-entity-interests': 'onEditForm'
        }, 
        parameters: {
            codigo_usuario: ''
        },

        /**
        * Constructor Method
        */
        initialize : function(opts) {

        	 // Extend options parameters
            if( _.isObject(opts.parameters) ){
                _.extend(this.parameters, opts.parameters);
            }

            // Init Attributes
            this.$noResults = this.$('.no-results-filter');
            this.$fieldEditing = this.$('.select-interest-entity'); 
            this.$wrapperData = this.$('.list-interests-profile');

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            if( this.collection.length )
                this.$noResults.css('display', 'none');

            var attributes = this.model.toJSON();
            this.$fieldEditing.html( this.template(attributes) );

            // Initialize references
            this.$formEdit = this.$('#form-edit-profile-interests');

            return this;
        },

        /**
        * update project fields
        */
        onEditForm: function (e) {
            e.preventDefault();
            data = {
        	    'codigo_sector_interes': this.$('#codigo_sector_interes').find('option:selected').val(),
            	'codigo_usuario': this.parameters['codigo_usuario'], 
        		'_token': $('meta[name="csrf-token"]').attr('content') 
        	}
            if( _.isUndefined(this.collection.findWhere( {'codigo_sector_interes': parseInt(data['codigo_sector_interes']) } )) ){

                this.collection.create(data, {patch:true, wait:true});
                this.$formEdit.find('#add-entity-interests').addClass('disabled');

                return;
            }

            this.clearForm( this.$formEdit );
        },

        /**
        * Render view theme by model
        * @param Object themeModel Model instance
        */
        addOne: function (interestModel) {

            var view = new app.ProfileInterestItemView( {
                model: interestModel,
                parameters: { codigo_usuario: this.parameters['codigo_usuario'] }
            } );
            this.$wrapperData.append( view.render().el );
        },

        /**
        * Render all view theme of the collection
        */
        addAll: function () {

            this.$wrapperData.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            this.$noResults.css('display', 'none');

            if( target instanceof Backbone.Collection )
                window.Misc.setSpinner( this.$wrapperData );
        },

        /**
        * response of server
        */
        responseServer: function ( target, resp, opts ) {

            if( target instanceof Backbone.Collection && !target.length )
                this.$noResults.fadeIn('fast');

            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            if( this.$formEdit ){
                this.$formEdit.find('#add-entity-interests').removeClass('disabled');

                this.clearForm( this.$formEdit );
            }
        },

        /**
        * clean form
        * @param Object | jQuery $formReset
        */
        clearForm: function ($formReset) {

        	console.log( '$formReset', $formReset );

            $formReset[0].reset();
            $formReset.find('[class*=chosen-select]')
                      .trigger("chosen:updated");
        }
    });

})(jQuery, this, this.document);
