/**
* Class MarketPlaceDetailView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlaceDetailView = Backbone.View.extend({

        el: '#marketplace-content',
        template: _.template( ($('#product-detail-tpl').html() || '') ),
        events: {
        },

        /**
        * Constructor Method
        */
        initialize : function() {
            //Init Attribute

            this.discussionProductList = new app.DiscussionProductList();

            // Events Listener
            this.listenTo( this.model, 'change', this.render );
            this.listenTo( this.model, 'request', this.loadSpinner );
            this.listenTo( this.model, 'sync', this.responseServer );
        },

        /*
        * Render View Element
        */
        render: function() {

            var attributes = this.model.toJSON();

            this.$el.html( this.template(attributes) );

            this.$wrapperDiscussion = this.$('#wrapper-posts-discussion');

            // instance of discussion view
            this.discussionListView = new app.DiscussionProductListView({
                el: this.$wrapperDiscussion,
                collection: this.discussionProductList,
                parameters: {
                    'product': this.model.get('url_producto')
                }
            });

            return this;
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
        responseServer: function ( model, resp, opts ) {
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': true
            });
        }
   });

})(jQuery, this, this.document);
