/**
* Class MyBuyItemView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MyBuyItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#my-buy-item-list-tpl').html() || '') ),
        events: {
            'click .show-detail-product': 'onShowDetail'
        },

        /**
        * Constructor Method
        */
        initialize: function(){

            //Init Attributes
            this.collectionPurchaseDetail = new window.app.PurchaseDetailList();

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){

            var attributes = this.model.toJSON();
            this.$el.html( this.template(attributes) );

            this.$detailPurchaseList = this.$('.detail-purchase-list');

            //to render view of the detail Product list
            this.viewDetailPurchase = new window.app.PurchaseDetailListView({
                el: this.$detailPurchaseList,
                collection: this.collectionPurchaseDetail,
                parameters: {
                    dataFilter: {
                        'codigo_compra': this.model.get('codigo_compra')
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

            if( !this.collectionPurchaseDetail.length ){
                this.viewDetailPurchase.render();
                this.viewDetailPurchase.trigger('getdata');
                return;
            }

            this.viewDetailPurchase.render();
        }
    });

})(jQuery, this, this.document);