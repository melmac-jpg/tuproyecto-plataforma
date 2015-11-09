/**
* Class MarketPlaceProductItemView extends of Backbone View
* @author TuProyecto || Desarrolladora : @xindykatalina
* @link http://TuProyecto.com
*/

//Global App Backbone
app || (app = {});

(function ($, window, document, undefined) {

    app.MarketPlaceProductItemView = Backbone.View.extend({

        tagName: 'li',
        template: _.template( ($('#product-item-list-tpl').html() || '') ),
        events: {  
        },
        dataFilter: {},

        /**
        * Constructor Method
        */
        initialize: function(){
            //Init Attributes

            // Events Listener
            this.listenTo( this.model, "change", this.render );
        },

        /*
        * Render View Element
        */
        render: function(){
            
            var attributes = this.model.toJSON();
            if( _.isObject(this.attributes) && this.attributes.type !== undefined ){
                attributes.type = this.attributes.type;
            }
            this.$el.html( this.template(attributes) );

            return this;
        }
    });

})(jQuery, this, this.document);