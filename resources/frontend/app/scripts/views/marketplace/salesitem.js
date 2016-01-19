/**
* Class SalesItemView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.SalesItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#my-sales-item-list-tpl').html() || '') ),
        events: {
            'click .show-detail-product': 'onShowDetail'
        },

        /**
        * Constructor Method
        */
        initialize: function(){

            //Init Attributes
            this.collectionSaleDetail = new window.app.SaleDetailList();

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            this.$detailSaleList = this.$('.detail-sale-list');

            //to render view of the detail Product list
            this.viewDetailSale = new window.app.SaleDetailListView({
                el: this.$detailSaleList,
                collection: this.collectionSaleDetail,
                parameters: {
                    dataFilter: {
                        'purchase': this.model.get('codigo_compra')
                    }
                }
            });

            return this;
        },


        /**
        * Show Detail  Purchase
        */
        onShowDetail: function (e) {

        	e.preventDefault();

        	this.$el.find('.detail-box').slideToggle(100);

            if( !this.collectionSaleDetail.length ){
                this.viewDetailSale.render();
                this.viewDetailSale.trigger('getdata');
                return;
            }

            this.viewDetailPurchase.render();
        }
    });

})(jQuery, this, this.document);