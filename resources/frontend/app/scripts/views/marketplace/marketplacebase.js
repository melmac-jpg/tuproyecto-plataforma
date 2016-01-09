/**
* Class BasesMarketPlaceView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BaseMarketPlaceView = Backbone.View.extend({

        el: '#marketplace-content',
        template: _.template( ($('#marketplace-list-tpl').html() || '') ),
        events: {
        },
        parameters: {
            tab: 'catalogo',
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize: function ( opts ) {
            _.bindAll(this, 'beforeRender', 'render', 'afterRender');

            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                _.extend(this.parameters, opts.parameters);

            // Init Attributes
            this.marketPlaceTrendingList = new app.MarketPlaceList();
            this.marketPlaceList = new app.MarketPlaceList();

            var _this = this; 
            this.render = _.wrap(this.render, function(render) { 

                _this.trigger('beforeRender');

                render(); 

                _this.trigger('afterRender');

                return _this; 
            });
            
        },

        /*
        * Render View Element
        */
        render: function () {

            // Initialize Attributes
            var attributes = {};
            attributes.tab = this.parameters.tab;

            this.$el.html( this.template(attributes) );
            
            // execute reference to views
            this.referenceToViews();
        },

        /**
        * reference to instance views
        */
        referenceToViews: function () {
            // Intance and get Data of MarketPlace Trending list view
            this.marketplaceTrendingListView = new app.MarketplaceTrendingListView( {collection: this.marketPlaceTrendingList} );
            this.marketplaceTrendingListView.render();
            this.marketplaceTrendingListView.trigger('getdata');
            
            // Intance and get Data of MarketPlace list view
            this.marketplaceBrowseListView = new app.MarketplaceBrowseListView( {collection: this.marketPlaceList} );
            this.marketplaceBrowseListView.render();
            this.marketplaceBrowseListView.trigger('getdata');

            // Instance create seller form for marketplace
            this.marketPlaceCreateSellerView = new app.MarketPlaceCreateSellerView();
            this.marketPlaceCreateSellerView.render();

            // Instance create product form for marketplace
            // this.marketPlaceCreateProductView = new app.MarketPlaceCreateProductView();
            // this.marketPlaceCreateProductView.render();
        },

        /**
        * Fires before of run render function
        */
        beforeRender: function() {

        }, 

        /**
        * Fires before of run render function
        */
        afterRender: function() { 

            // this.ready();
        }
    });

})(jQuery, this, this.document);