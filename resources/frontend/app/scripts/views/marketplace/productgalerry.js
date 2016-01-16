/**
* Class DiscussionProductListView of Backbone View
* @author TuProyecto || Desarrollador : @krobing
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.ProductGallery = Backbone.View.extend({

        el: '#product-gallery-edit',
        events: {
        },
        parameters: {
            codigo_producto,
            dataFilter: {}
        },

        /**
        * Constructor Method
        */
        initialize : function(opts){

            _.bindAll(this, 'showMore');

            // Extend options parameters
            if( opts !== undefined && _.isObject(opts.parameters) ){
                this.parameters = $.extend({},this.parameters, opts.parameters);
            }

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
        getFirstData: function  (dataFilter, replace) {

            dataFilter || (dataFilter = {});
            replace || (replace = false);

            if(replace) {
                this.parameters.dataFilter = dataFilter;
            }else{
                _.extend( this.parameters.dataFilter, dataFilter );
            }

            this.collection.getFirstPage( {reset:true, data:_.clone(this.parameters.dataFilter)} );
        },

        /**
        * Render view comment by model
        * @param Object discussionModel Model instance
        */
        addOne: function (galleryImageModel) {

            var view = new app.ProductGalleryImage({
                model: galleryImageModel,
                parameters: {
                    cod_involved: this.parameters.codigo_producto
                }
            });

            this.$el.append( view.render().el );
        },

        /**
        * Render all view comment of the collection
        */
        addAll: function () {

            this.$el.html('');
            this.collection.forEach( this.addOne, this );
        }

        /**
        * Load spinner on the request
        */
        loadSpinner: function ( target, xhr, opts ) {

            window.Misc.setSpinner( this.$el );
        },

        /**
        * response of the server
        */
        responseServer: function ( target, resp, opts ) {

            // complete process
            window.Misc.removeSpinner({
                'wrap': this.$el,
                'direct': false
            });
        }
   });

})(jQuery, this, this.document);
