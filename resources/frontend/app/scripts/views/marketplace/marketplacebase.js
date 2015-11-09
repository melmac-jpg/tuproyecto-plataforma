/**
* Class BasesMarketPlaceView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function  ($, window, document, undefined) {

    app.BasesMarketPlaceView = Backbone.View.extend({

    	el: '#marketplace-content',
        template: _.template( ($('#marketplace-list-tpl').html() || '') ),
        events: {
        },
        dataType: {},

        /**
        * Constructor Method
        */
        initialize: function () {
            // Init Attributes
            this.marketPlacetrendingList = new app.MarketPlaceList();
            this.marketPlaceList = new app.MarketPlaceList();
            
        },

        /*
        * Render View Element
        */
        render: function () {

        	// Initialize Attributes
        	var attributes = this.dataType;

            if( _.isObject(this.attributes) && this.attributes.type !== undefined ){
                attributes.type = this.attributes.type;
            }
            this.$el.html( this.template(attributes) );
            
            // Intance and get Data of MarketPlace Trending list view
            this.marketplaceTrendingListView = new app.MarketplaceTrendingListView( {collection: this.marketPlacetrendingList} );
            _.extend( this.marketplaceTrendingListView.dataFilter, this.dataType );
            this.marketplaceTrendingListView.render();
            this.marketplaceTrendingListView.trigger('getdata');
        	
            // Intance and get Data of MarketPlace list view
            this.marketplaceBrowseListView = new app.MarketplaceBrowseListView( {collection: this.marketPlaceList} );
            _.extend( this.marketplaceBrowseListView.dataFilter, this.dataType );
            this.marketplaceBrowseListView.render();
            this.marketplaceBrowseListView.trigger('getdata');

        }
    });

})(jQuery, this, this.document);