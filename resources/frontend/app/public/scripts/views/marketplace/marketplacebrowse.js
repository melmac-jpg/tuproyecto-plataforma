/**
* Class MarketplaceBrowseListView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketplaceBrowseListView = Backbone.View.extend({

        el: '#content-marketplace-list',
        events: {
        },
        dataFilter: {},

        /**
        * Constructor Method
        */  
        initialize: function(){

            var _this = this; 
            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner );
            this.listenTo( this.collection, 'sync', this.responseServer );
            this.on('getdata', this.getFirstData);
            
        },

        /*
        * Render View Element
        */
        render: function () {

        	var _this = this;

            //Init Attributes
            this.$noResults = this.$('.no-results-filter');
            this.$wrapperData = this.$('#marketplace-product-list');
            this.$wrapPagination = this.$('.wrap-pagination');

            this.$wrapPagination.each(function(index, el) {
                var pagination = new app.Paginator({
                    className: 'right pagination inner-title-section',
                    collection: _this.collection,
                    attributes: {
                        data: _this.dataFilter || {}
                    }
                });
                $(el).html( pagination.render().el );
            });
            
            return this;
        },

        /**
        * get reset data
        *
        */
        getFirstData: function  () {
            this.collection.getFirstPage( {reset:true, data: this.dataFilter} );
        },

        /**
        * Render view by model
        * @param Object marketPlaceModel Model instance
        */
        addOne: function (marketPlaceModel) {
            
            var view = new app.MarketPlaceProductItemView({
                model: marketPlaceModel,
                attributes: this.dataFilter
            });

            if( marketPlaceModel.isNew() ){
                this.$wrapperData.prepend( view.render().el );
            }else{
                this.$wrapperData.append( view.render().el );
            }
            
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
        loadSpinner: function (target, xhr, opts) {
            window.Misc.setSpinner( this.$wrapperData );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            if( !target.length )
                this.$noResults.fadeIn('fast');
            
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }
    });

})(jQuery, this, this.document);
