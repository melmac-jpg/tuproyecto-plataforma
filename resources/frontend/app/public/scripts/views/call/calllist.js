/**
* Class CallListView extend of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.CallListView = Backbone.View.extend({

        el: '#calls-content',
        template: _.template( ($('#list-call-tpl').html() || '') ),
        events: {

        },

        /**
        * Constructor Method
        */  
        initialize: function(){
            // Init attributes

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
            // attributes.viewShow = this.attributes.viewShow;
            this.$el.html( this.template(attributes) );

            //Init Attributes
            this.$noResults = this.$('.no-results-filter');
            this.$wrapPagination = this.$('.wrap-pagination');
            this.$wrapperData = this.$('#browse-list-call');

            this.$wrapPagination.each(function(index, el) {
                var pagination = new app.Paginator({
                    className: 'right pagination inner-title-section',
                    collection: _this.collection,
                    attributes: {
                        // data: _this.attributes.data
                    }
                });

                $(el).html( pagination.render().el );
            });

            return this;
        },

        /**
        * Render view theme by model
        * @param Object themeModel Model instance
        */
        addOne: function (callModel) { 
            var view = new app.CallItemView( {model:callModel} );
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