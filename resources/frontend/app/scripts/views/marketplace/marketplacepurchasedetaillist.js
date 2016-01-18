/**
* Class MarketplacePurchaseDetailListView of Backbone View
* @author TuProyecto || Desarrollador : @dropecamargo
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketplacePurchaseDetailListView = Backbone.View.extend({

        el: '#purchase-shipping-detail',
        events: {
            // 
        },
        parameters: {
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){
            // extends parameters
            if( opts !== undefined && _.isObject(opts.parameters) )
                this.parameters = $.extend({}, this.parameters, opts.parameters);

            //Init Attributes

          	// Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'all', this.render);
            this.on('getdata', this.getFirstData);
        },

        /*
        * Render View Element
        */
        render: function(){
        	// 
        },

        /**
        * get reset data
        *
        */
        getFirstData: function  (dataFilter) {
            _.extend(this.parameters.dataFilter, dataFilter);

            this.collection.getFirstPage( {reset:true, data: this.parameters.dataFilter} );
            this.pageOld = this.collection.state.currentPage;
        },

        /**
        * Render view comment by model
        * @param Object userNetworkModel Model instance
        */
        addOne: function (marketplacePurchaseDetailItemView) {
            var view = new app.MarketplacePurchaseDetailItemView({
                model: marketplacePurchaseDetailItemView
            });
            this.$el.append( view.render().el );
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {
            
            this.$el.html('');
            this.collection.forEach( this.addOne, this );
        }, 

        /**
        * Load spinner on the request
        */
        loadSpinner: function () {
            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function (model, resp, opts) {
            //complete process
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }
    });

})(jQuery, this, this.document);
