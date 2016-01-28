/**
* Class ProductProjectListView extends of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProductProjectListView = Backbone.View.extend({

        el: '#content-product-project',
        events: {
        },
        parameters: {
            'modal-form': null,
            'carousel-form':null,
            'project': ''
        },

        /**
        * Constructor Method
        */  
        initialize: function(opts){
            //Initialize Attributes

            _.extend(this.parameters, opts.parameters);

            this.$carouselForm = this.parameters['carousel-form'];
            this.added = null;
            this.configAlert = {
                'wrapper': this.parameters['modal-form']+' .content-modal',
                'closeTime': 10000,
                'speedOpen': 500,
                'speedClose': 500
            };

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function () {
            var attributes = {}, 
            _this = this;

            this.$noResults = this.$('.no-results-filter');
            this.$wrapPagination = this.$('.wrap-pagination');
            this.$wrapperData = this.$('.browse-list-project');

            this.$wrapPagination.each(function(index, el) {
                var pagination = new app.Paginator({
                    className: 'right pagination inner-title-section',
                    collection: _this.collection,
                    attributes: {
                        data: { 'project': _this.parameters['project'],
                                'type': 'project'}
                    }
                });

                $(el).html( pagination.render().el );
            }); 

            return this;
        },

        /**
        * Render view article by model
        * @param Object marketPlaceModel Model instance
        */
        addOne: function (marketPlaceModel) {

            var view = new app.ProductProjectItemView({ model: marketPlaceModel });

            if( marketPlaceModel.isNew() ){
                this.$wrapperData.prepend( view.render().el );
                this.added = view.render().el;
            }else{
                this.$wrapperData.append( view.render().el ); 
            }
            
            // this.$wrapperData.append( view.render().el );

            // refresh form slick
            this.$carouselForm.slick('setPosition');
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

            if( this.added !== null ){
                window.Misc.setSpinner( $(this.added) );
                this.added = null;
            }else{
                window.Misc.setSpinner(this.$wrapperData);
            }
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });

            if( target instanceof Backbone.Model ) {
                // response success or error
                var type = resp.success ? 'success' : 'alert',
                    text = resp.success ? 
                        (resp.message !== undefined ? resp.message : '...')
                        : resp.errors;

                if( _.isObject( resp.errors ) ){

                    var listError = '<ul>';

                    $.each(resp.errors, function(field, item) {
                         listError += '<li>'+ item[0] +'</li>';
                    });
                    listError += '</ul>';

                    text = listError;
                }
                 
                var config = {
                    'text': text,
                    'type': type
                };
                _.extend( this.configAlert, config );

                //complete proccess
                if( resp.success !== undefined ){
                    if( resp.success ){
                       // 
                    }else{
                        window.Misc.showAlertBox( this.configAlert );
                    }
                }
            }  
        }
    });

})(jQuery, this, this.document);
