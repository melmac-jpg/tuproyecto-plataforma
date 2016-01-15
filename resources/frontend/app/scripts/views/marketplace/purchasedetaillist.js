/**
* Class PurchaseDetailListView of Backbone View
* @author TuProyecto || Desarrollador : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.PurchaseDetailListView = Backbone.View.extend({

        className: 'detail-purchase-list',
        templateBtnMore: _.template( ($('#btn-view-more-tpl').html() || '') ),
        events: {
        },
        parameters: {
           dataFilter: {
            codigo_compra: '',
           }
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){

            _.bindAll(this, 'showMore');

            // Extend options parameters
            if( opts !== undefined && _.isObject(opts.parameters) ){
                this.parameters = _.extend({},this.parameters, opts.parameters);
            }
            
            //Init Attributes
            this.$wrapViewMore = $( this.templateBtnMore() );
            this.$spinnerDetail = $('<div>').attr('id','spinner-load-detail');

            // Events Listener
            this.listenTo( this.collection, 'add', this.addOne );
            this.listenTo( this.collection, 'reset', this.addAll );
            this.listenTo( this.collection, 'store', this.storeOne );
            this.listenTo( this.collection, 'request', this.loadSpinner);
            this.listenTo( this.collection, 'sync', this.responseServer);
            this.listenTo( this.collection, 'update', this.render);

            this.$wrapViewMore.on( 'click', '.btn-view-more', this.showMore);

            this.on('getdata', this.getFirstData);
        },

        /*
        * Render View Element
        */
        render: function(){
            this.$el.slideToggle('normal');
            this.$el.parent().append( this.$wrapViewMore );
        },

        /**
        * Render view detail by model
        * @param Object purchaseDetailModel Model instance
        */
        addOne: function (purchaseDetailModel) {
            
            var view = new app.PurchaseDetailItemView({
            	model: purchaseDetailModel
           	});

            if( purchaseDetailModel.isNew() ) {
                this.$el.prepend( view.render().el );    
            }else{
                this.$el.append( view.render().el );
            }
             
        },

        /**
        * Render all view detail of the collection
        */
        addAll: function () {

            this.$el.html('');
            this.collection.forEach( this.addOne, this );
        },

        /**
        * @param form element
        */
        storeOne: function ( data, form ) {

            this.collection.create( data, {patch:true, wait:false} );
            $(form).find(':submit').addClass('disabled');
        },

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            this.$elmSpinner = this.$wrapViewMore;

            if( target instanceof Backbone.Collection ){
                this.$spinnerDetail.appendTo( this.$elmSpinner );
            }else{
                this.$spinnerDetail.prependTo( this.$elmSpinner );
            }

            window.Misc.setSpinner( this.$elmSpinner );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {
            //complete process
            window.Misc.removeSpinner({
                'wrap': this.$elmSpinner,
                'direct': false,
                'callback': (function ($spinner) {
                    return function () {
                        $spinner.remove();
                    };
                })(this.$spinnerDetail)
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
        getFirstData: function  (dataFilter) {

            dataFilter || (dataFilter = {});

            _.extend(this.parameters.dataFilter, dataFilter);

            this.$wrapViewMore.hide();
            this.collection.getFirstPage( {reset:true, data: this.parameters.dataFilter} );
        },

        /**
        * Show more detail purchase
        */
        showMore: function (e) {
            e.preventDefault();

            if( this.collection.hasNextPage() ){
                this.collection.getNextPage( {wait:true, data: this.parameters.dataFilter} );   
            }
        }
   });

})(jQuery, this, this.document);